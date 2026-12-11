
<?php

date_default_timezone_set("Asia/Manila");

require_once "../bellavista_backend/config/session.php";
startCustomerSession();

$isCustomerLoggedIn = isset($_SESSION["customer_id"])
    && (int) $_SESSION["customer_id"] > 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reserve a Table | Bella Vista Dining</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f7f4ee;
    color: #493a30;
    font-family: Arial, sans-serif;
    line-height: 1.6;
}


.navbar {
    position: sticky;
    top: 0;
    z-index: 100;
    background: #fffdf9;
    border-bottom: 1px solid #eee5da;
}

.navbar .container {
    width: 90%;
    max-width: 1180px;
    margin: auto;
}

.nav-content {
    min-height: 88px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

.logo h2 {
    margin: 0;
    color: #513729;
    font: normal 28px Georgia, serif;
}

.logo span {
    display: block;
    margin-top: 2px;
    color: #a1846b;
    font-size: 10px;
    letter-spacing: 3px;
}

.nav-links {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 22px;
}

.nav-links a {
    color: #5e4b3e;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
    transition: color .2s;
}

.nav-links a:hover,
.nav-links a.active {
    color: #a1846b;
}

.nav-links .staff-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 17px;
    border: 0;
    border-radius: 5px;
    background: #513729;
    color: #fff;
    font: 600 13px Arial, sans-serif;
    line-height: 1.2;
    text-decoration: none;
    cursor: pointer;
}

.nav-links .staff-link:hover {
    background: #78543a;
    color: #fff;
}


.logout-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 3000;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(35, 25, 18, .65);
}

.logout-box {
    width: 100%;
    max-width: 400px;
    padding: 35px 30px;
    border: 1px solid #e9dfd2;
    border-radius: 9px;
    background: #fffdf9;
    box-shadow: 0 15px 50px rgba(0,0,0,.2);
    text-align: center;
}

.logout-box h2 {
    margin: 0 0 12px;
    color: #513729;
    font: normal 28px Georgia, serif;
}

.logout-box p {
    margin: 0 0 25px;
    color: #877667;
    font-size: 13px;
    line-height: 1.8;
}

.logout-buttons {
    display: flex;
    justify-content: center;
    gap: 12px;
}

.cancel-logout,
.confirm-logout {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    padding: 10px 18px;
    border: 1px solid #513729;
    border-radius: 5px;
    font: bold 12px Arial, sans-serif;
    text-decoration: none;
    cursor: pointer;
}

.cancel-logout {
    background: transparent;
    color: #513729;
}

.cancel-logout:hover {
    background: #f3ece3;
}

.confirm-logout {
    background: #513729;
    color: white;
}

.confirm-logout:hover {
    background: #78543a;
}


.hero {
    min-height: 300px;
    padding: 65px 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    background:
        linear-gradient(rgba(42,29,21,.65),rgba(42,29,21,.65)),
        url("https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=2000&q=85") center/cover;
}

.hero .eyebrow {
    margin: 0 0 10px;
    font-size: 11px;
    letter-spacing: 4px;
}

.hero h1 {
    margin: 0;
    font: normal 48px Georgia, serif;
}

.hero p:last-child {
    margin: 12px 0 0;
    font-size: 14px;
}


.page {
    width: 92%;
    max-width: 950px;
    margin: 55px auto 70px;
}

.page-heading {
    margin-bottom: 25px;
    text-align: center;
}

.page-heading h2 {
    margin: 0 0 8px;
    color: #513729;
    font: normal 32px Georgia, serif;
}

.page-heading p {
    margin: 0;
    color: #877667;
    font-size: 14px;
}

.panel {
    padding: 38px;
    border: 1px solid #e9dfd2;
    border-radius: 9px;
    background: #fffdf9;
    box-shadow: 0 8px 25px rgba(67,48,34,.05);
}

.panel-heading {
    margin-bottom: 28px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee5da;
}

.panel-heading h2 {
    margin: 0 0 5px;
    color: #513729;
    font: normal 25px Georgia, serif;
}

.panel-heading p {
    margin: 0;
    color: #88796c;
    font-size: 13px;
}

.section-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 30px 0 17px;
    color: #513729;
    font: normal 20px Georgia, serif;
}

.section-number {
    width: 29px;
    height: 29px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #eee5da;
    color: #684b35;
    font: bold 13px Arial, sans-serif;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px 22px;
}

.form-group {
    min-width: 0;
    margin-bottom: 17px;
}

.form-group.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    margin-bottom: 7px;
    color: #5e4b3e;
    font-size: 13px;
    font-weight: bold;
}

input,
select,
textarea {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #ded4c8;
    border-radius: 5px;
    outline: none;
    background: #fff;
    color: #493a30;
    font: 14px Arial, sans-serif;
    transition: border-color .2s, box-shadow .2s;
}

input:focus,
select:focus,
textarea:focus {
    border-color: #98775d;
    box-shadow: 0 0 0 3px rgba(152,119,93,.12);
}

textarea {
    min-height: 95px;
    resize: vertical;
}

input[type="checkbox"],
input[type="radio"] {
    width: auto;
}

.notice {
    margin-top: 25px;
    padding: 18px 20px;
    border: 1px solid #e6d8c8;
    border-radius: 6px;
    background: #f6f0e8;
    color: #695747;
    font-size: 12px;
    line-height: 1.9;
}

.notice strong {
    color: #513729;
    font-size: 13px;
}

.notice p {
    margin: 5px 0 0;
}

.sample {
    padding: 10px 15px;
    border: 1px solid #d8c8b7;
    border-radius: 5px;
    background: #f3ece3;
    color: #684b35;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
}

.sample:hover {
    background: #e9ddcf;
}


.view-times,
.primary-btn {
    width: 100%;
    padding: 14px 18px;
    border: 0;
    border-radius: 5px;
    background: #78543a;
    color: white;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: .7px;
    cursor: pointer;
}

.view-times:hover,
.primary-btn:hover {
    background: #513729;
}

.view-times:disabled,
.primary-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.availability-panel {
    margin-top: 18px;
    padding: 22px;
    border: 1px solid #e9dfd2;
    border-radius: 7px;
    background: #faf7f1;
}

.dropdown-heading {
    margin: 0 0 17px;
    color: #513729;
    font: normal 20px Georgia, serif;
}

.dropdown-group {
    margin-bottom: 18px;
}

.dropdown-group:last-child {
    margin-bottom: 0;
}

.dropdown-group label {
    margin-bottom: 8px;
}

.dropdown-group select {
    background: #fff;
    cursor: pointer;
}

.availability-note,
.selected-time-note {
    margin: 7px 0 0;
    color: #8a7868;
    font-size: 12px;
    line-height: 1.7;
}

.selection-summary {
    margin-top: 18px;
    padding: 15px;
    border-radius: 6px;
    background: #f1e8dc;
    color: #695747;
    font-size: 13px;
    line-height: 1.9;
}

.selection-summary strong {
    color: #513729;
}

.hidden {
    display: none !important;
}

.error-text {
    color: #963b30;
}

.message {
    display: none;
    margin-bottom: 20px;
    padding: 14px 17px;
    border-radius: 5px;
    font-size: 13px;
}

.message.error {
    display: block;
    border: 1px solid #e8b8b2;
    background: #fdf0ed;
    color: #963b30;
}

.message.success {
    display: block;
    border: 1px solid #d2e2d0;
    background: #f0f7ef;
    color: #38633d;
}

.policy-check,
.ack {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 25px;
    color: #695747;
    font-size: 12px;
    line-height: 1.7;
}

.policy-check input,
.ack input {
    margin: 3px 0 0;
    accent-color: #78543a;
}

.booking-choice {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 12px;
    padding: 15px;
    border: 1px solid #e7ded2;
    border-radius: 7px;
    cursor: pointer;
}

.booking-choice input {
    margin-top: 4px;
    accent-color: #78543a;
}

.booking-choice strong {
    display: block;
    margin-bottom: 5px;
    color: #513729;
}

.booking-choice small {
    color: #887667;
    line-height: 1.6;
}

.reservation-actions {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 25px;
}

.reservation-actions .primary-btn {
    margin-top: 0;
    padding: 16px;
    background: #513729;
    font-size: 13px;
    letter-spacing: 1px;
}

.reservation-actions .primary-btn:hover {
    background: #78543a;
}

.footer {
    padding: 25px 15px;
    background: #3d3025;
    color: #eee4d8;
    text-align: center;
    font-size: 12px;
    line-height: 1.8;
}


.auth-overlay {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 5000;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(35,25,18,.78);
}

.auth-overlay.show {
    display: flex;
}

.auth-box {
    width: 100%;
    max-width: 450px;
    padding: 40px 32px;
    border: 1px solid #e9dfd2;
    border-radius: 9px;
    background: #fffdf9;
    box-shadow: 0 15px 50px rgba(0,0,0,.25);
    text-align: center;
}

.auth-eyebrow {
    margin: 0 0 12px;
    color: #a1846b;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 3px;
}

.auth-box h2 {
    margin: 0 0 12px;
    color: #60452f;
    font: normal 30px Georgia, serif;
}

.auth-box p {
    margin: 0 0 25px;
    color: #887b6d;
    font-size: 13px;
    line-height: 1.8;
}

.auth-button {
    display: block;
    width: 100%;
    margin-top: 12px;
    padding: 14px 18px;
    border: 1px solid #60452f;
    border-radius: 6px;
    background: #60452f;
    color: #fff;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 1px;
}

.auth-button:hover {
    background: #795a3d;
}

.auth-button.register {
    background: transparent;
    color: #60452f;
}

.auth-button.register:hover {
    background: #f3ece3;
}

.auth-home {
    display: inline-block;
    margin-top: 20px;
    color: #887b6d;
    font-size: 12px;
    text-decoration: none;
}

.auth-home:hover {
    color: #60452f;
    text-decoration: underline;
}


@media (max-width: 900px) {
    .nav-content {
        align-items: flex-start;
        flex-direction: column;
        justify-content: center;
        padding: 15px 0;
        gap: 12px;
    }

    .nav-links {
        gap: 14px;
    }
}

@media (max-width: 650px) {
    .nav-content {
        align-items: center;
    }

    .nav-links {
        justify-content: center;
        gap: 12px 15px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }

    .panel {
        padding: 22px 18px;
    }

    .availability-panel {
        padding: 17px;
    }

    .hero {
        min-height: 250px;
    }

    .hero h1 {
        font-size: 34px;
    }

    .page-heading h2 {
        font-size: 27px;
    }

    .auth-box {
        padding: 32px 22px;
    }

    .auth-box h2 {
        font-size: 26px;
    }
}
</style>
</head>

<body>


<nav class="navbar">
    <div class="container nav-content">

        <div class="logo">
            <h2>Bella Vista</h2>
            <span>FARM · TABLE · SOUL</span>
        </div>

        <div class="nav-links">

            <a href="landing.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="menu.php">Menu</a>
            <a href="reservation.php" class="active">Reserve</a>
            <a href="tables.php">Our Tables</a>

            <?php if ($isCustomerLoggedIn): ?>

                <a href="my_reservations.php">My Reservations</a>
                <a href="my_account.php">My Account</a>

                <button
                    type="button"
                    class="staff-link"
                    id="logoutButton">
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
    <p class="eyebrow">FARM · TABLE · SOUL</p>
    <h1>A Table Worth Gathering Around.</h1>
    <p>We look forward to welcoming you.</p>
</section>


<main class="page">

    <div class="page-heading">
        <h2>Reserve Your Experience</h2>
        <p>Choose your date, find an available table, and reserve your seat.</p>
    </div>

    <div id="message" class="message"></div>

    <div class="panel">

        <div class="panel-heading">
            <h2>Your Reservation Details</h2>
            <p>Please provide your information to continue to food selection.</p>
        </div>

        <?php if ($isCustomerLoggedIn): ?>
            <div class="notice" style="margin-top:0; margin-bottom:20px;">
                <strong>Welcome!</strong><br>
                Your reservation will be saved to your customer account.
            </div>
        <?php endif; ?>

        <form id="reservationForm">

            <button
                type="button"
                class="sample"
                id="sampleDataButton">
                Fill In Using Sample Data
            </button>

            <h3 class="section-title">
                <span class="section-number">1</span>
                Your Information
            </h3>

            <div class="form-grid">

                <div class="form-group">
                    <label for="last_name">Last Name</label>
                    <input
                        type="text"
                        id="last_name"
                        name="last_name"
                        maxlength="50"
                        autocomplete="family-name"
                        required>
                </div>

                <div class="form-group">
                    <label for="first_name">First Name</label>
                    <input
                        type="text"
                        id="first_name"
                        name="first_name"
                        maxlength="50"
                        autocomplete="given-name"
                        required>
                </div>

                <div class="form-group">
                    <label for="middle_initial">Middle Initial</label>
                    <input
                        type="text"
                        id="middle_initial"
                        name="middle_initial"
                        maxlength="5"
                        placeholder="Optional">
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="100"
                        autocomplete="email"
                        required>
                </div>

                <div class="form-group">
                    <label for="phone">Contact Number</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        maxlength="30"
                        autocomplete="tel"
                        required>
                </div>

            </div>

            <h3 class="section-title">
                <span class="section-number">2</span>
                Date and Guests
            </h3>

            <div class="form-grid">

                <div class="form-group">
                    <label for="date">Reservation Date</label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        min="<?= date('Y-m-d') ?>"
                        required>
                </div>

                <div class="form-group">
                    <label for="guest_count">Number of Guests</label>
                    <select id="guest_count" name="guest_count" required>
                        <?php for ($i = 1; $i <= 20; $i++): ?>
                            <option
                                value="<?= $i ?>"
                                <?= $i === 2 ? 'selected' : '' ?>>
                                <?= $i ?> <?= $i === 1 ? 'Guest' : 'Guests' ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

            </div>

            <div class="notice">
                <strong>Restaurant Operating Hours</strong><br>
                Tuesday to Sunday · 10:00 AM to 10:00 PM<br>
                Closed every Monday.<br>
                Reservations must be made at least one hour ahead.<br>
                Each booking includes 2 hours of dining and 10 minutes for table cleaning.
                <p>Latest reservation time: 7:50 PM.</p>
            </div>

            <h3 class="section-title">
                <span class="section-number">3</span>
                Choose Your Table and Time
            </h3>

            <div class="form-group">
                <button
                    type="button"
                    class="view-times"
                    id="checkAvailability">
                    CHOOSE TABLE AND TIME
                </button>

                <p class="selected-time-note">
                    Select your date and number of guests first. Then click the button to view available tables and times.
                </p>
            </div>

            
            <section class="availability-panel hidden" id="availabilityPanel">

                <h3 class="dropdown-heading">Select Your Table and Time</h3>

                <div class="dropdown-group">
                    <label for="tableSelect">Available Table</label>

                    <select id="tableSelect">
                        <option value="">Select a table</option>
                    </select>

                    <p class="availability-note">
                        Only tables that can accommodate your selected guests are displayed.
                    </p>
                </div>

                <div class="dropdown-group hidden" id="timeSection">
                    <label for="timeSelect">Available Booking Time</label>

                    <select id="timeSelect">
                        <option value="">Select a booking time</option>
                    </select>

                    <p class="availability-note">
                        Unavailable times cannot be selected.
                    </p>
                </div>

                <div id="selectionSummary" class="selection-summary hidden">
                    <strong>Selected Table:</strong>
                    <span id="selectedTableText">-</span>
                    <br>

                    <strong>Selected Time:</strong>
                    <span id="selectedTimeText">-</span>
                </div>

            </section>

            <h3 class="section-title">
                <span class="section-number">4</span>
                Additional Requests
            </h3>

            <div class="form-group">
                <label for="special_request">Special Requests (Optional)</label>

                <textarea
                    id="special_request"
                    name="special_request"
                    maxlength="1000"
                    placeholder="Let us know if you have any special requests..."></textarea>
            </div>

            <label class="policy-check">
                <input
                    type="checkbox"
                    id="outside_food_acknowledged"
                    name="outside_food_acknowledged"
                    value="1"
                    required>

                <span>
                    I understand that bringing outside food and beverages is prohibited inside Bella Vista Dining.
                </span>
            </label>

            <h3 class="section-title">
                <span class="section-number">5</span>
                Choose Your Booking Option
            </h3>

            <label class="booking-choice">
                <input
                    type="radio"
                    name="booking_choice"
                    value="reservation_only"
                    checked>

                <span>
                    <strong>Reservation Only</strong>
                    <small>
                        Reserve your table without ordering food in advance. You can order at the restaurant.
                    </small>
                </span>
            </label>

            <label class="booking-choice">
                <input
                    type="radio"
                    name="booking_choice"
                    value="preorder">

                <span>
                    <strong>Reservation with Dine-in Pre-order</strong>
                    <small>
                        Reserve your table and select your food in advance.
                    </small>
                </span>
            </label>

            <div class="reservation-actions">
                <button
                    type="submit"
                    class="primary-btn"
                    id="continueButton">
                    CONTINUE
                </button>
            </div>

        </form>
    </div>
</main>


<div
    class="auth-overlay<?= $isCustomerLoggedIn ? '' : ' show' ?>"
    id="authRequiredModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="authRequiredTitle">

    <div class="auth-box">

        <p class="auth-eyebrow">BELLA VISTA · FARM · TABLE · SOUL</p>

        <h2 id="authRequiredTitle">Welcome to Bella Vista</h2>

        <p>
            Please sign in to your customer account or create a new account before making a reservation.
        </p>

        <a href="customer_login.php" class="auth-button">
            SIGN IN
        </a>

        <a href="customer_register.php" class="auth-button register">
            CREATE AN ACCOUNT
        </a>

        <a href="landing.php" class="auth-home">
            Return to Homepage
        </a>

    </div>
</div>

<?php if ($isCustomerLoggedIn): ?>
<div
    class="logout-modal"
    id="logoutModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="logoutTitle">

    <div class="logout-box">

        <h2 id="logoutTitle">Log Out?</h2>

        <p>
            Are you sure you want to log out of your Bella Vista account?
        </p>

        <div class="logout-buttons">
            <button
                type="button"
                class="cancel-logout"
                id="cancelLogout">
                Cancel
            </button>

            <a href="customer_logout.php" class="confirm-logout">
                Yes, Log Out
            </a>
        </div>

    </div>
</div>
<?php endif; ?>

<footer class="footer">
    Bella Vista Dining · FARM · TABLE · SOUL<br>
    Tuesday–Sunday · 10:00 AM–10:00 PM · Closed Mondays<br>
    © <span id="year"></span> Bella Vista Dining
</footer>

<script>
const API = "../bellavista_backend/api/";
const customerLoggedIn = <?= $isCustomerLoggedIn ? "true" : "false" ?>;

const authRequiredModal = document.getElementById("authRequiredModal");

function showAuthRequired() {
    if (authRequiredModal) {
        authRequiredModal.classList.add("show");
    }
}

let csrfToken = "";
let availableSlots = [];
let availableTables = [];
let selectedTable = null;
let selectedTime = null;

const dateInput = document.getElementById("date");
const guestInput = document.getElementById("guest_count");
const availabilityPanel = document.getElementById("availabilityPanel");
const tableSelect = document.getElementById("tableSelect");
const timeSelect = document.getElementById("timeSelect");
const timeSection = document.getElementById("timeSection");
const selectionSummary = document.getElementById("selectionSummary");

function showMessage(message, type = "error") {
    const box = document.getElementById("message");
    box.textContent = message;
    box.className = "message " + type;

    box.scrollIntoView({
        behavior: "smooth",
        block: "center"
    });
}

function clearMessage() {
    const box = document.getElementById("message");
    box.textContent = "";
    box.className = "message";
}

async function getJSON(url) {
    const response = await fetch(url, {
        credentials: "include",
        cache: "no-store"
    });

    const data = await response.json();

    if (response.status === 401) {
        showAuthRequired();

        throw new Error(
            "Please sign in or create an account before making a reservation."
        );
    }

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Unable to load information.");
    }

    return data;
}

function formatTime(time) {
    const parts = time.split(":");
    const hour = Number(parts[0]);
    const minute = parts[1];

    const suffix = hour >= 12 ? "PM" : "AM";
    const displayHour = hour % 12 || 12;

    return `${displayHour}:${minute} ${suffix}`;
}

/*
 * LOAD CUSTOMER ACCOUNT DETAILS
 * Uses the account API to retrieve the saved name fields.
 */
async function loadCustomer() {
    const data = await getJSON(API + "customer_account.php");
    const customer = data.customer || data;

    document.getElementById("last_name").value =
        customer.last_name || "";

    document.getElementById("first_name").value =
        customer.first_name || "";

    document.getElementById("middle_initial").value =
        customer.middle_initial || "";

    document.getElementById("email").value =
        customer.email || "";
}

async function loadCsrf() {
    const data = await getJSON(API + "customer_csrf.php");
    csrfToken = data.csrf_token;
}

function resetSelection() {
    selectedTable = null;
    selectedTime = null;
    availableSlots = [];
    availableTables = [];

    availabilityPanel.classList.add("hidden");
    timeSection.classList.add("hidden");
    selectionSummary.classList.add("hidden");

    tableSelect.innerHTML =
        '<option value="">Select a table</option>';

    timeSelect.innerHTML =
        '<option value="">Select a booking time</option>';

    document.getElementById("checkAvailability").textContent =
        "CHOOSE TABLE AND TIME";
}

async function checkAvailability() {
    if (!customerLoggedIn) {
        showAuthRequired();
        return;
    }

    clearMessage();

    const date = dateInput.value;
    const guestCount = Number(guestInput.value);

    if (!date) {
        showMessage("Please select a reservation date.");
        return;
    }

    const button = document.getElementById("checkAvailability");

    button.disabled = true;
    button.textContent = "CHECKING AVAILABILITY...";

    try {
        const response = await fetch(
            API + "reservation_availability.php",
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    date: date,
                    guest_count: guestCount
                })
            }
        );

        const data = await response.json();

        if (response.status === 401) {
            showAuthRequired();
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || "Unable to check availability."
            );
        }

        availableSlots = data.slots || [];
        availableTables = data.tables || [];

        renderTables(availableTables);

        availabilityPanel.classList.remove("hidden");

        if (availableTables.length === 0) {
            showMessage(
                "No tables can accommodate the selected number of guests."
            );
        } else {
            showMessage(
                "Availability loaded. Please select a table and time.",
                "success"
            );
        }

        availabilityPanel.scrollIntoView({
            behavior: "smooth",
            block: "start"
        });

    } catch (error) {
        showMessage(error.message);

    } finally {
        button.disabled = false;
        button.textContent = "CHOOSE TABLE AND TIME";
    }
}

function renderTables(tables) {
    tableSelect.innerHTML =
        '<option value="">Select a table</option>';

    if (!tables.length) {
        tableSelect.innerHTML =
            '<option value="">No suitable tables available</option>';

        return;
    }

    tables.forEach(table => {
        const option = document.createElement("option");

        option.value = table.id;

        option.textContent =
            `${table.table_name} - ${table.table_type} ` +
            `(Capacity: ${table.min_capacity}–${table.max_capacity})`;

        tableSelect.appendChild(option);
    });
}

function selectTable(table) {
    selectedTable = table;
    selectedTime = null;

    timeSelect.innerHTML =
        '<option value="">Select a booking time</option>';

    renderTimes();

    timeSection.classList.remove("hidden");
    selectionSummary.classList.add("hidden");

    document.getElementById("selectedTableText").textContent =
        `${table.table_name} (${table.table_type})`;

    document.getElementById("selectedTimeText").textContent =
        "Not selected";
}

function renderTimes() {
    timeSelect.innerHTML =
        '<option value="">Select a booking time</option>';

    const tableHasSlots = availableSlots.some(slot =>
        (slot.tables || []).some(
            table => Number(table.id) === Number(selectedTable.id)
        )
    );

    if (!tableHasSlots) {
        const option = document.createElement("option");
        option.value = "";
        option.textContent = "No available times for this table";
        option.disabled = true;
        timeSelect.appendChild(option);
        return;
    }

    availableSlots.forEach(slot => {
        const tableAvailable = (slot.tables || []).some(
            table => Number(table.id) === Number(selectedTable.id)
        );

        if (!tableAvailable) {
            return;
        }

        const option = document.createElement("option");

        option.value = slot.time;
        option.textContent = formatTime(slot.time);

        timeSelect.appendChild(option);
    });
}

function selectTime(time) {
    selectedTime = time;

    document.getElementById("selectedTableText").textContent =
        `${selectedTable.table_name} (${selectedTable.table_type})`;

    document.getElementById("selectedTimeText").textContent =
        formatTime(time);

    selectionSummary.classList.remove("hidden");
}

document.getElementById("checkAvailability").addEventListener(
    "click",
    checkAvailability
);

tableSelect.addEventListener("change", function() {
    const tableId = Number(this.value);

    selectedTable = availableTables.find(
        table => Number(table.id) === tableId
    ) || null;

    selectedTime = null;

    timeSelect.innerHTML =
        '<option value="">Select a booking time</option>';

    timeSection.classList.add("hidden");
    selectionSummary.classList.add("hidden");

    if (selectedTable) {
        selectTable(selectedTable);
    }
});

timeSelect.addEventListener("change", function() {
    if (!this.value) {
        selectedTime = null;
        selectionSummary.classList.add("hidden");
        return;
    }

    selectTime(this.value);
});

dateInput.addEventListener("change", () => {
    resetSelection();
    clearMessage();
});

guestInput.addEventListener("change", () => {
    resetSelection();
    clearMessage();
});

/* RESERVATION SUBMISSION */
document.getElementById("reservationForm").addEventListener(
    "submit",
    async function(event) {
        event.preventDefault();

        if (!customerLoggedIn) {
            showAuthRequired();
            return;
        }

        clearMessage();

        if (!selectedTable || !selectedTime) {
            showMessage(
                "Please check availability and select a table and time."
            );
            return;
        }

        const submitButton =
            document.getElementById("continueButton");

        const bookingChoice = document.querySelector(
            'input[name="booking_choice"]:checked'
        )?.value;

        const lastName =
            document.getElementById("last_name").value.trim();

        const firstName =
            document.getElementById("first_name").value.trim();

        const middleInitial =
            document.getElementById("middle_initial").value.trim();

        // Build the combined name for compatibility with existing code.
        const fullName = [
            firstName,
            middleInitial,
            lastName
        ].filter(Boolean).join(" ");

        const payload = {
            last_name: lastName,
            first_name: firstName,
            middle_initial: middleInitial,

            // Retained for existing reservation API compatibility.
            name: fullName,

            email: document.getElementById("email").value.trim(),
            phone: document.getElementById("phone").value.trim(),
            date: dateInput.value,
            time: selectedTime.substring(0, 5),
            guest_count: Number(guestInput.value),
            table_id: Number(selectedTable.id),
            special_request: document.getElementById("special_request").value.trim(),
            outside_food_acknowledged:
                document.getElementById("outside_food_acknowledged").checked ? 1 : 0,
            booking_choice: bookingChoice
        };

        if (
            !payload.last_name ||
            !payload.first_name ||
            !payload.email ||
            !payload.phone
        ) {
            showMessage(
                "Please complete your last name, first name, email address, and contact number."
            );
            return;
        }

        if (!payload.outside_food_acknowledged) {
            showMessage("Please acknowledge the outside food policy.");
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = "SAVING RESERVATION...";

        try {
            const response = await fetch(
                API + "customer_create_reservation_draft.php",
                {
                    method: "POST",
                    credentials: "include",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken
                    },
                    body: JSON.stringify(payload)
                }
            );

            const data = await response.json();

            if (response.status === 401) {
                showAuthRequired();
                return;
            }

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || "Unable to save reservation."
                );
            }

            window.location.href = data.next_page;

        } catch (error) {
            showMessage(error.message);

            submitButton.disabled = false;
            submitButton.textContent = "CONTINUE";
        }
    }
);

/* LOG OUT CONFIRMATION POPUP */
const logoutButton = document.getElementById("logoutButton");
const logoutModal = document.getElementById("logoutModal");
const cancelLogout = document.getElementById("cancelLogout");

if (logoutButton && logoutModal && cancelLogout) {

    logoutButton.addEventListener("click", () => {
        logoutModal.style.display = "flex";
    });

    cancelLogout.addEventListener("click", () => {
        logoutModal.style.display = "none";
    });

    logoutModal.addEventListener("click", event => {
        if (event.target === logoutModal) {
            logoutModal.style.display = "none";
        }
    });

    document.addEventListener("keydown", event => {
        if (event.key === "Escape") {
            logoutModal.style.display = "none";
        }
    });
}

/* SAMPLE DATA */
const sampleDataButton =
    document.getElementById("sampleDataButton");

if (sampleDataButton) {
    sampleDataButton.addEventListener("click", () => {

        if (!customerLoggedIn) {
            return;
        }

        document.getElementById("last_name").value =
            "Dela Cruz";

        document.getElementById("first_name").value =
            "Juan";

        document.getElementById("middle_initial").value =
            "S.";

        document.getElementById("email").value =
            "juan.delacruz@example.com";

        document.getElementById("phone").value =
            "09171234567";

        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);

        const y = tomorrow.getFullYear();
        const m = String(tomorrow.getMonth() + 1).padStart(2, "0");
        const d = String(tomorrow.getDate()).padStart(2, "0");

        dateInput.value = `${y}-${m}-${d}`;
        guestInput.value = "2";

        document.getElementById("special_request").value =
            "Window-side seating, if available.";

        document.getElementById("outside_food_acknowledged").checked =
            true;

        resetSelection();
        clearMessage();
    });
}

document.getElementById("year").textContent =
    new Date().getFullYear();

/* INITIALIZE PAGE */
async function initializePage() {

    if (!customerLoggedIn) {
        showAuthRequired();
        return;
    }

    try {
        await loadCsrf();
        await loadCustomer();

    } catch (error) {
        showMessage(error.message);
    }
}

initializePage();
</script>

</body>
</html>
