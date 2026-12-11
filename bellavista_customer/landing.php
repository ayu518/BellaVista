
<?php
require_once "../bellavista_backend/config/session.php";
require_once "../bellavista_backend/config/database.php";

startCustomerSession();


if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    ($_POST["action"] ?? "") === "acknowledge_terms"
) {
    $_SESSION["bella_vista_terms_acknowledged"] = true;

    header("Location: landing.php");
    exit;
}

$showTermsModal = empty($_SESSION["bella_vista_terms_acknowledged"]);

$isCustomerLoggedIn = isset($_SESSION["customer_id"]);

$featuredItems = [
    "Caesar Salad",
    "Beef Kare-Kare",
    "Sinigang na Hipon"
];

$foodImages = [
    "caesar salad" => "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/recipe_pics_v2/medium/easy_mostly_traditional_caesar_salad.jpg",
    "beef kare-kare" => "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/beef_kare-kare.jpg",
    "sinigang na hipon" => "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/shrimp_sinigang.jpg"
];

$menuItems = [];

$sql = "SELECT item_name, description, price, image
        FROM menu_items
        WHERE item_name IN (
            'Caesar Salad',
            'Beef Kare-Kare',
            'Sinigang na Hipon'
        )";

$result = $conn->query($sql);

if ($result) {
    $fetchedItems = [];

    while ($row = $result->fetch_assoc()) {
        $fetchedItems[strtolower(trim($row["item_name"]))] = $row;
    }

    foreach ($featuredItems as $name) {
        $key = strtolower(trim($name));

        if (isset($fetchedItems[$key])) {
            $menuItems[] = $fetchedItems[$key];
        }
    }
}

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Bella Vista Dining | Farm · Table · Soul</title>

<style>
* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    color: #44352b;
    background: #fbf9f5;
    font-family: Arial, sans-serif;
    line-height: 1.7;
}

body.terms-open {
    overflow: hidden;
}

.container {
    width: 90%;
    max-width: 1180px;
    margin: 0 auto;
}



.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: #fffdf9;
    border-bottom: 1px solid #eee5da;
    box-shadow: 0 2px 12px rgba(50,35,20,.04);
}

.nav-content {
    min-height: 88px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
}

.logo {
    flex-shrink: 0;
}

.logo h2 {
    margin: 0;
    color: #513729;
    font: 27px Georgia, serif;
    line-height: 1.2;
}

.logo span {
    display: block;
    margin-top: 5px;
    color: #a1846b;
    font-size: 10px;
    letter-spacing: 3px;
}

.nav-links {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 24px;
}

.nav-links a,
.nav-links button {
    color: #5e4b3e;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
}

.nav-links a:hover,
.nav-links button:hover {
    color: #a4774e;
}

.nav-links .staff-link {
    padding: 10px 17px;
    background: #513729;
    color: white;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    font-family: inherit;
}

.nav-links .staff-link:hover {
    background: #805b40;
    color: white;
}



.hero {
    min-height: 590px;
    display: flex;
    align-items: center;
    text-align: center;
    color: white;
    background:
        linear-gradient(rgba(34,25,18,.50), rgba(34,25,18,.60)),
        url("https://images.pexels.com/photos/5425820/pexels-photo-5425820.jpeg?auto=compress&cs=tinysrgb&w=2400")
        center/cover no-repeat;
}

.hero-content {
    max-width: 850px;
    padding: 85px 0;
}

.hero small {
    display: block;
    margin-bottom: 20px;
    color: #e8c9a5;
    font-size: 12px;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.hero h1 {
    max-width: 800px;
    margin: 0 auto 22px;
    font: normal clamp(42px, 6vw, 68px) Georgia, serif;
    line-height: 1.15;
}

.hero p {
    max-width: 620px;
    margin: 0 auto 30px;
    color: #f1e9df;
    font-size: 16px;
    line-height: 1.9;
}

.hero-buttons {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 13px;
}

.button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 47px;
    padding: 12px 25px;
    background: #78543a;
    color: white;
    border: 1px solid #78543a;
    border-radius: 4px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
}

.button:hover {
    background: #513729;
    border-color: #513729;
}

.button-light {
    background: transparent;
    color: white;
    border-color: white;
}

.button-light:hover {
    background: white;
    color: #513729;
}

.hero-hours {
    margin-top: 35px !important;
    font-size: 12px !important;
    letter-spacing: 1px;
}



.section {
    padding: 85px 0;
}

.section-heading {
    margin-bottom: 45px;
    text-align: center;
}

.section-heading small,
.about-text small {
    color: #a47d5c;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 3px;
}

.section-title {
    margin: 10px 0 12px;
    color: #513729;
    font: normal clamp(30px, 4vw, 40px) Georgia, serif;
    line-height: 1.25;
}

.section-subtitle {
    max-width: 600px;
    margin: 0 auto;
    color: #85766b;
    font-size: 14px;
}



.about-section {
    background: #fffdf9;
}

.about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: 65px;
}

.about-image {
    display: block;
    width: 100%;
    height: 430px;
    object-fit: cover;
    border-radius: 5px;
}

.about-text {
    max-width: 500px;
}

.about-text .section-title {
    margin-top: 13px;
    margin-bottom: 20px;
}

.about-text p {
    margin-bottom: 17px;
    color: #77685d;
    font-size: 14px;
    line-height: 1.9;
}

.about-text .button {
    margin-top: 10px;
}



.featured-section {
    background: #f7f3ed;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
}

.menu-card {
    position: relative;
    overflow: hidden;
    background: white;
    border-radius: 6px;
    box-shadow: 0 4px 15px rgba(60,40,20,.06);
}

.menu-card img {
    display: block;
    width: 100%;
    height: 230px;
    object-fit: cover;
}

.menu-info {
    padding: 23px;
}

.menu-info h3 {
    margin: 0 0 10px;
    color: #513729;
    font: 21px Georgia, serif;
    line-height: 1.35;
}

.menu-info p {
    min-height: 55px;
    margin: 0 0 17px;
    color: #85766b;
    font-size: 13px;
    line-height: 1.7;
}

.price {
    color: #906744;
    font-size: 16px;
    font-weight: bold;
}

.menu-action {
    margin-top: 40px;
    text-align: center;
}



.features-section {
    background: #fffdf9;
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.feature-card {
    padding: 35px 27px;
    background: #f8f4ee;
    border: 1px solid #eee5da;
    border-radius: 5px;
    text-align: center;
}

.feature-number {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 43px;
    height: 43px;
    margin: 0 auto 18px;
    border: 1px solid #c7a98b;
    border-radius: 50%;
    color: #896447;
    font: 17px Georgia, serif;
}

.feature-card h3 {
    margin: 0 0 12px;
    color: #513729;
    font: 20px Georgia, serif;
}

.feature-card p {
    margin: 0;
    color: #85766b;
    font-size: 13px;
    line-height: 1.8;
}



.cta {
    padding: 75px 0;
    background: #513729;
    color: white;
    text-align: center;
}

.cta h2 {
    margin: 0 0 25px;
    font: normal clamp(28px, 4vw, 38px) Georgia, serif;
    line-height: 1.3;
}

.cta .button {
    background: #e5c9a9;
    border-color: #e5c9a9;
    color: #513729;
}

.cta .button:hover {
    background: white;
    border-color: white;
}



.footer {
    padding: 40px 0;
    background: #30231c;
    color: #e7dcd1;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 30px;
}

.footer .logo h2 {
    color: white;
}

.footer .logo span {
    color: #c5a789;
}

.footer p {
    margin: 0;
    color: #c9b9aa;
    font-size: 12px;
    line-height: 2;
    text-align: right;
}



.logout-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 3000;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background: rgba(0, 0, 0, 0.55);
}

.logout-box {
    width: 100%;
    max-width: 400px;
    padding: 35px;
    background: #fffdf9;
    border-radius: 7px;
    text-align: center;
}

.logout-box h2 {
    margin-top: 0;
    color: #513729;
    font: 27px Georgia, serif;
}

.logout-box p {
    color: #77685d;
    font-size: 14px;
}

.logout-buttons {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}

.cancel-logout,
.confirm-logout {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 4px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
}

.cancel-logout {
    background: #e9e1d8;
    color: #513729;
}

.confirm-logout {
    background: #513729;
    color: white;
}

.confirm-logout:hover {
    background: #805b40;
}



.terms-modal {
    position: fixed;
    inset: 0;
    z-index: 5000;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    background: rgba(25, 18, 13, 0.82);
}

.terms-box {
    width: 100%;
    max-width: 760px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #fffdf9;
    border-radius: 8px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3);
}

.terms-header {
    flex-shrink: 0;
    padding: 27px 35px 22px;
    background: #513729;
    color: white;
    text-align: center;
}

.terms-header small {
    color: #e5c9a9;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 3px;
}

.terms-header h2 {
    margin: 8px 0 5px;
    font: normal 30px Georgia, serif;
}

.terms-header p {
    margin: 0;
    color: #e7dcd1;
    font-size: 12px;
}

.terms-content {
    overflow-y: auto;
    padding: 25px 35px;
    color: #655448;
    font-size: 13px;
    line-height: 1.8;
}

.terms-intro {
    margin-top: 0;
    color: #77685d;
}

.terms-section {
    margin-top: 22px;
}

.terms-section h3 {
    margin: 0 0 9px;
    color: #513729;
    font: 20px Georgia, serif;
}

.terms-section p {
    margin: 7px 0;
}

.terms-section ul {
    margin: 7px 0;
    padding-left: 22px;
}

.terms-section li {
    margin-bottom: 5px;
}

.terms-table-wrapper {
    width: 100%;
    overflow-x: auto;
    margin-top: 12px;
}

.terms-table {
    width: 100%;
    min-width: 510px;
    border-collapse: collapse;
    background: white;
    font-size: 12px;
}

.terms-table th,
.terms-table td {
    padding: 11px 12px;
    border: 1px solid #e8ded2;
    text-align: left;
    vertical-align: top;
}

.terms-table th {
    background: #f0e8de;
    color: #513729;
}

.terms-note {
    margin-top: 20px !important;
    padding: 13px 15px;
    background: #f7f3ed;
    border-left: 3px solid #a47d5c;
    color: #655448;
}

.terms-footer {
    flex-shrink: 0;
    padding: 18px 35px 23px;
    background: #fffdf9;
    border-top: 1px solid #eee5da;
    text-align: center;
}

.terms-footer p {
    margin: 0 0 13px;
    color: #85766b;
    font-size: 11px;
}

.terms-acknowledge {
    width: 100%;
    max-width: 400px;
    min-height: 48px;
    padding: 13px 20px;
    background: #513729;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
}

.terms-acknowledge:hover {
    background: #805b40;
}

.terms-acknowledge:focus-visible {
    outline: 3px solid #c7a98b;
    outline-offset: 3px;
}



@media(max-width: 900px) {
    .nav-content {
        padding: 15px 0;
        flex-direction: column;
        gap: 15px;
    }

    .nav-links {
        justify-content: center;
        gap: 15px 20px;
    }

    .about-grid {
        gap: 35px;
    }

    .about-image {
        height: 360px;
    }
}

@media(max-width: 700px) {
    .section {
        padding: 60px 0;
    }

    .about-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .about-image {
        height: 300px;
    }

    .about-text {
        max-width: none;
    }

    .menu-grid,
    .feature-grid {
        grid-template-columns: 1fr;
    }

    .menu-card img {
        height: 240px;
    }

    .menu-info p {
        min-height: auto;
    }

    .hero {
        min-height: 540px;
    }

    .footer-content {
        flex-direction: column;
        align-items: flex-start;
    }

    .footer p {
        text-align: left;
    }

    .logout-buttons {
        flex-direction: column;
    }

    .terms-modal {
        padding: 10px;
    }

    .terms-box {
        max-height: 95vh;
    }

    .terms-header {
        padding: 22px 18px;
    }

    .terms-header h2 {
        font-size: 25px;
    }

    .terms-content {
        padding: 20px 18px;
    }

    .terms-footer {
        padding: 15px 18px 18px;
    }
}

@media(max-width: 450px) {
    .nav-links {
        gap: 12px;
    }

    .nav-links a,
    .nav-links button {
        font-size: 12px;
    }

    .hero-buttons {
        flex-direction: column;
        align-items: center;
    }

    .hero-buttons .button {
        width: 210px;
    }
}
</style>
</head>

<body class="<?= $showTermsModal ? 'terms-open' : '' ?>">



<?php if ($showTermsModal): ?>

<div
    class="terms-modal"
    id="termsModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="termsTitle"
    aria-describedby="termsDescription"
>
    <div class="terms-box">

        <div class="terms-header">

            <small>BELLA VISTA DINING</small>

            <h2 id="termsTitle">
                Terms and Conditions
            </h2>

            <p>
                Please read our restaurant policies before continuing.
            </p>

        </div>

        <div class="terms-content">

            <p class="terms-intro" id="termsDescription">
                Welcome to Bella Vista Dining. Before browsing our website
                and making a reservation, please review the following
                table policies, operating schedule, and terms and conditions.
                By clicking the acknowledgment button, you confirm that
                you have read and understood these policies.
            </p>

            

            <div class="terms-section">

                <h3>1. Operating Hours and Schedule</h3>

                <ul>
                    <li>
                        <strong>Operating Days:</strong>
                        Tuesday to Sunday.
                    </li>

                    <li>
                        <strong>Operating Hours:</strong>
                        10:00 AM to 10:00 PM.
                    </li>

                    <li>
                        <strong>Monday:</strong>
                        Closed for maintenance.
                    </li>

                    <li>
                        <strong>Reservation Duration:</strong>
                        Table reservations follow 2-hour dining blocks.
                    </li>
                </ul>

            </div>

            

            <div class="terms-section">

                <h3>2. Table Categories, Capacity, and Fees</h3>

                <p>
                    Please review the available table categories and
                    their corresponding reservation requirements.
                </p>

                <div class="terms-table-wrapper">

                    <table class="terms-table">

                        <thead>
                            <tr>
                                <th>Table Category</th>
                                <th>Capacity</th>
                                <th>Reservation Fee / Requirement</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>
                                    <strong>Standard Table</strong>
                                    <br>
                                    S1, S2, S3, S4
                                </td>

                                <td>2 to 4 persons</td>

                                <td>
                                    No reservation fee.
                                    A minimum order amount of
                                    <strong>₱1,000</strong>
                                    is required upon seating.
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>Family Table</strong>
                                    <br>
                                    F1, F2, F3
                                </td>

                                <td>5 to 8 persons</td>

                                <td>
                                    <strong>₱500</strong>
                                    consumable reservation fee.
                                    The fee is applied toward the
                                    final food bill.
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <strong>VIP Function Room</strong>
                                    <br>
                                    VIP Room 1 and VIP Room 2
                                </td>

                                <td>
                                    Up to 15 persons.
                                    Maximum of 20 persons.
                                </td>

                                <td>
                                    <strong>₱2,500</strong>
                                    fully consumable reservation fee.
                                    An additional
                                    <strong>₱300 per person</strong>
                                    applies to each guest exceeding
                                    15 persons, up to the maximum
                                    capacity of 20.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                <p class="terms-note">
                    Reservation fees for Family and VIP tables are
                    consumable and applied toward the final food bill,
                    subject to the applicable reservation and payment
                    policies.
                </p>

            </div>

            

            <div class="terms-section">

                <h3>3. Reservation and Grace Period</h3>

                <ul>
                    <li>
                        Customers are expected to arrive at their
                        scheduled reservation time.
                    </li>

                    <li>
                        Reserved tables will be held for a maximum
                        of <strong>15 minutes</strong> after the
                        scheduled reservation time.
                    </li>

                    <li>
                        After the 15-minute grace period, the restaurant
                        may release the reserved table to walk-in guests.
                    </li>

                    <li>
                        Reservations follow the restaurant's
                        2-hour dining block policy.
                    </li>
                </ul>

            </div>

            

            <div class="terms-section">

                <h3>4. Cancellation Policy</h3>

                <ul>
                    <li>
                        Customers must cancel their table reservations
                        at least <strong>24 hours before</strong>
                        the scheduled reservation time.
                    </li>

                    <li>
                        Reservation fees for Family and VIP tables
                        are <strong>non-refundable for same-day
                        cancellations</strong>.
                    </li>
                </ul>

            </div>

            

            <div class="terms-section">

                <h3>5. Outside Food and Beverages</h3>

                <p>
                    Bringing outside food and beverages is strictly
                    prohibited inside the Bella Vista Dining premises.
                </p>

            </div>

            

            <div class="terms-section">

                <h3>6. Billing and Payment</h3>

                <p>
                    Customers may settle their payments using the
                    following methods:
                </p>

                <ul>
                    <li>
                        <strong>Online Payment:</strong>
                        Customers may choose to pay through a
                        downpayment or full payment.
                    </li>

                    <li>
                        <strong>Onsite Payment:</strong>
                        Customers may pay through cash or card
                        upon finishing their meal.
                    </li>
                </ul>

            </div>

            

            <div class="terms-section">

                <h3>7. Menu and Allergen Information</h3>

                <p>
                    Customers are encouraged to review the available
                    menu descriptions, ingredients, and allergen
                    information before placing a food order.
                </p>

                <p>
                    Customers with food allergies or dietary concerns
                    should inform the restaurant staff before ordering.
                </p>

            </div>

            

            <div class="terms-section">

                <h3>8. Customer Acknowledgment</h3>

                <p>
                    By continuing to the Bella Vista Dining website,
                    you acknowledge that you have read and understood
                    the restaurant's operating schedule, table categories,
                    reservation fees, grace period, cancellation policy,
                    outside food policy, and payment conditions.
                </p>

            </div>

        </div>

        <div class="terms-footer">

            <p>
                Please scroll through and read the policies before
                acknowledging.
            </p>

            <form method="POST" action="landing.php">

                <input
                    type="hidden"
                    name="action"
                    value="acknowledge_terms"
                >

                <button
                    type="submit"
                    class="terms-acknowledge"
                >
                    I Acknowledge and Agree
                </button>

            </form>

        </div>

    </div>
</div>

<?php endif; ?>



<nav class="navbar">
    <div class="container nav-content">

        <div class="logo">
            <h2>Bella Vista</h2>
            <span>FARM · TABLE · SOUL</span>
        </div>

        <div class="nav-links">

            <a href="landing.php" class="active">Home</a>
            <a href="about.php">About Us</a>
            <a href="menu.php">Menu</a>
            <a href="reservation.php">Reserve</a>
            <a href="tables.php">Our Tables</a>

            <?php if ($isCustomerLoggedIn): ?>

                <a href="my_reservations.php">My Reservations</a>
                <a href="my_account.php">My Account</a>

                <button
                    type="button"
                    class="staff-link"
                    id="logoutButton"
                >
                    Log Out
                </button>

            <?php else: ?>

                <a href="customer_login.php" class="staff-link">
                    Sign In
                </a>

            <?php endif; ?>

        </div>
    </div>
</nav>



<section class="hero">

    <div class="container hero-content">

        <small>Rooted locally · Served beautifully</small>

        <h1>A Table Worth Gathering Around.</h1>

        <p>
            Enjoy thoughtfully prepared dishes made with fresh local
            ingredients. Experience good food, warm hospitality,
            and memorable moments at Bella Vista Dining.
        </p>

        <div class="hero-buttons">

            <a href="reservation.php" class="button">
                Reserve a Table
            </a>

            <a href="menu.php" class="button button-light">
                Explore Our Menu
            </a>

        </div>

        <p class="hero-hours">
            TUESDAY–SUNDAY · 10:00 AM–10:00 PM
            <br>
            Bella Vista Estate
        </p>

    </div>

</section>



<section class="section about-section" id="about">

    <div class="container about-grid">

        <div>
            <img
                src="https://www.aciar.gov.au/sites/default/files/2023-02/Vegetables%20-%20Philippines.jpg"
                class="about-image"
                alt="Local Filipino farmers harvesting fresh vegetables"
            >
        </div>

        <div class="about-text">

            <small>OUR STORY</small>

            <h2 class="section-title">
                Inspired by Nature. Made for Sharing.
            </h2>

            <p>
                Founded in 2021, Bella Vista Dining brings together
                fresh local ingredients and thoughtful cooking.
                We celebrate Filipino comfort food and continental
                specialties in a welcoming dining space.
            </p>

            <p>
                By working with local growers, we bring fresh
                ingredients from the farm straight to your table.
            </p>

            <a href="about.php" class="button">
                Discover Our Story
            </a>

        </div>

    </div>

</section>



<section class="section featured-section">

    <div class="container">

        <div class="section-heading">

            <small>FRESHLY PREPARED</small>

            <h2 class="section-title">
                From Our Kitchen
            </h2>

            <p class="section-subtitle">
                A selection of dishes prepared with care
                and made to be enjoyed.
            </p>

        </div>

        <div class="menu-grid">

            <?php if (count($menuItems) > 0): ?>

                <?php foreach ($menuItems as $item): ?>

                    <?php
                    $key = strtolower(trim($item["item_name"]));

                    $image = !empty($item["image"])
                        ? $item["image"]
                        : ($foodImages[$key] ?? "https://placehold.co/600x400/f7f3ed/78543a?text=Food+Image");
                    ?>

                    <div class="menu-card">

                        <img
                            src="<?= e($image) ?>"
                            alt="<?= e($item["item_name"]) ?>"
                        >

                        <div class="menu-info">

                            <h3>
                                <?= e($item["item_name"]) ?>
                            </h3>

                            <p>
                                <?= e(
                                    $item["description"]
                                    ?: "Freshly prepared at Bella Vista Dining."
                                ) ?>
                            </p>

                            <span class="price">
                                ₱<?= number_format((float)$item["price"], 2) ?>
                            </span>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No featured menu items available yet.</p>

            <?php endif; ?>

        </div>

        <div class="menu-action">
            <a href="menu.php" class="button">
                View Full Menu
            </a>
        </div>

    </div>

</section>



<section class="section features-section">

    <div class="container">

        <div class="section-heading">

            <small>WHAT WE OFFER</small>

            <h2 class="section-title">
                A Better Dining Experience
            </h2>

            <p class="section-subtitle">
                Everything you need to plan your next visit
                and enjoy your favorite meals.
            </p>

        </div>

        <div class="feature-grid">

            <div class="feature-card">

                <div class="feature-number">01</div>

                <h3>Table Reservations</h3>

                <p>
                    Choose your preferred date, time, number of guests,
                    and dining table before your visit.
                </p>

            </div>

            <div class="feature-card">

                <div class="feature-number">02</div>

                <h3>Online Food Ordering</h3>

                <p>
                    Browse our menu, select your favorite dishes,
                    and arrange your dine-in food order.
                </p>

            </div>

            <div class="feature-card">

                <div class="feature-number">03</div>

                <h3>Allergen Information</h3>

                <p>
                    Review dish ingredients and check allergen
                    information before choosing your meal.
                </p>

            </div>

        </div>

    </div>

</section>



<section class="cta">

    <div class="container">

        <h2>
            Come for the Meal. Stay for the Memory.
        </h2>

        <a href="reservation.php" class="button">
            Book Your Table
        </a>

    </div>

</section>



<footer class="footer">

    <div class="container footer-content">

        <div class="logo">
            <h2>Bella Vista</h2>
            <span>FARM · TABLE · SOUL</span>
        </div>

        <p>
            Tuesday–Sunday · 10:00 AM–10:00 PM
            <br>
            Closed every Monday
            <br>
            Bella Vista Estate
            <br>
            © <?= date("Y") ?> Bella Vista Dining
        </p>

    </div>

</footer>



<?php if ($isCustomerLoggedIn): ?>

<div class="logout-modal" id="logoutModal">

    <div class="logout-box">

        <h2>Log Out?</h2>

        <p>
            Are you sure you want to log out of your Bella Vista account?
        </p>

        <div class="logout-buttons">

            <button
                type="button"
                class="cancel-logout"
                id="cancelLogout"
            >
                Cancel
            </button>

            <button
                type="button"
                class="confirm-logout"
                id="confirmLogout"
            >
                Yes, Log Out
            </button>

        </div>

    </div>

</div>

<?php endif; ?>

<script>
const API = "../bellavista_backend/api/";

const logoutButton = document.getElementById("logoutButton");
const logoutModal = document.getElementById("logoutModal");
const cancelLogout = document.getElementById("cancelLogout");
const confirmLogout = document.getElementById("confirmLogout");

if (logoutButton && logoutModal) {

    logoutButton.addEventListener("click", function() {
        logoutModal.style.display = "flex";
    });

    cancelLogout.addEventListener("click", function() {
        logoutModal.style.display = "none";
    });

    logoutModal.addEventListener("click", function(event) {
        if (event.target === logoutModal) {
            logoutModal.style.display = "none";
        }
    });

    confirmLogout.addEventListener("click", async function() {

        confirmLogout.disabled = true;
        confirmLogout.textContent = "Logging Out...";

        try {

            const csrfResponse = await fetch(
                API + "customer_csrf.php",
                {
                    credentials: "include"
                }
            );

            const csrfData = await csrfResponse.json();

            if (!csrfResponse.ok || !csrfData.csrf_token) {
                throw new Error("Unable to verify the logout request.");
            }

            const response = await fetch(
                API + "customer_logout.php",
                {
                    method: "POST",
                    credentials: "include",
                    headers: {
                        "X-CSRF-TOKEN": csrfData.csrf_token,
                        "Accept": "application/json"
                    }
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || "Logout failed.");
            }

            window.location.href = "landing.php";

        } catch (error) {

            alert(error.message);

            confirmLogout.disabled = false;
            confirmLogout.textContent = "Yes, Log Out";

        }

    });

}
</script>

</body>
</html>
