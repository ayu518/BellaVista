<?php
require_once "../bellavista_backend/config/session.php";

startCustomerSession();

$isCustomerLoggedIn = (
    isset($_SESSION["customer_id"]) &&
    (int) $_SESSION["customer_id"] > 0
);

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

<title>Our Menu | Bella Vista Dining</title>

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

button, input {
    font: inherit;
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
    box-shadow: 0 2px 12px rgba(50, 35, 20, 0.04);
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
.nav-links a.active,
.nav-links button:hover {
    color: #a4774e;
}

.nav-links .staff-link {
    background: #513729;
    color: white;
    padding: 10px 17px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.nav-links .staff-link:hover {
    background: #805b40;
    color: white;
}



.page-intro {
    padding: 75px 0 65px;
    background: #f7f3ed;
    text-align: center;
    border-bottom: 1px solid #eee5da;
}

.page-intro small {
    color: #a47d5c;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 3px;
}

.page-intro h1 {
    margin: 12px 0;
    color: #513729;
    font: normal clamp(35px, 5vw, 48px) Georgia, serif;
    line-height: 1.2;
}

.page-intro p {
    max-width: 620px;
    margin: 0 auto;
    color: #85766b;
    font-size: 14px;
    line-height: 1.9;
}



.category-nav {
    position: sticky;
    top: 88px;
    z-index: 900;
    padding: 15px 0;
    background: #fffdf9;
    border-bottom: 1px solid #eee5da;
}

.category-links {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.category-links a {
    padding: 8px 16px;
    color: #705746;
    background: #f7f3ed;
    border: 1px solid #e5d9cb;
    border-radius: 20px;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
    transition: 0.2s;
}

.category-links a:hover {
    background: #78543a;
    border-color: #78543a;
    color: white;
}



.menu-section {
    padding: 65px 0 90px;
}

.menu-category {
    margin-bottom: 65px;
    scroll-margin-top: 165px;
}

.category-heading {
    display: flex;
    align-items: center;
    gap: 18px;
    margin-bottom: 28px;
}

.category-heading h2 {
    margin: 0;
    color: #513729;
    font: normal 27px Georgia, serif;
    white-space: nowrap;
}

.category-heading span {
    width: 100%;
    height: 1px;
    background: #e5d9cb;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 27px;
}

.menu-card {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 6px;
    box-shadow: 0 4px 15px rgba(60, 40, 20, 0.05);
    transition: 0.2s;
}

.menu-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 9px 23px rgba(60, 40, 20, 0.10);
}

.menu-card.unavailable {
    border-color: #e5d9cb;
}

.menu-card-image {
    display: block;
    width: 100%;
    height: 220px;
    object-fit: cover;
    background: #eee5da;
}

.menu-info {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 22px;
}

.menu-info h3 {
    margin: 0 0 9px;
    color: #513729;
    font: 21px Georgia, serif;
    line-height: 1.4;
}

.menu-description {
    flex: 1;
    min-height: 65px;
    margin: 0 0 20px;
    color: #85766b;
    font-size: 13px;
    line-height: 1.8;
}

.out-of-stock-badge {
    display: inline-block;
    align-self: flex-start;
    margin-bottom: 12px;
    padding: 5px 10px;
    color: #9b3d32;
    background: #f9e9e6;
    border: 1px solid #edcbc5;
    border-radius: 3px;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1px;
}

.menu-card-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    padding-top: 16px;
    border-top: 1px solid #eee5da;
}

.menu-price {
    color: #906744;
    font-size: 17px;
    font-weight: bold;
}

.add-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
    padding: 9px 16px;
    color: white;
    background: #78543a;
    border: 1px solid #78543a;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.add-button:hover {
    background: #513729;
    border-color: #513729;
}

.add-button:disabled {
    color: #77685d;
    background: #e9e1d8;
    border-color: #e9e1d8;
    cursor: not-allowed;
    opacity: 1;
}

.add-button:disabled:hover {
    color: #77685d;
    background: #e9e1d8;
    border-color: #e9e1d8;
}

.empty-menu,
.loading-menu,
.error-menu {
    padding: 55px 20px;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 6px;
    color: #85766b;
    text-align: center;
}

.empty-menu h2,
.loading-menu h2,
.error-menu h2 {
    color: #513729;
    font: normal 25px Georgia, serif;
}

.error-menu button {
    margin-top: 12px;
    padding: 11px 20px;
    background: #78543a;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.allergen-reminder {
    margin-top: 20px;
    padding: 17px 20px;
    background: #f7f3ed;
    border-left: 3px solid #b18b67;
    color: #77685d;
    font-size: 12px;
    line-height: 1.8;
}



.toast {
    position: fixed;
    right: 25px;
    bottom: 25px;
    z-index: 2500;
    max-width: 350px;
    padding: 14px 20px;
    background: #513729;
    color: white;
    border-radius: 5px;
    font-size: 13px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(15px);
    transition: 0.25s;
}

.toast.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}



.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 2000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(35, 25, 18, 0.65);
}

.modal-overlay.show {
    display: flex;
}

.modal {
    position: relative;
    width: 100%;
    max-width: 490px;
    max-height: 90vh;
    overflow-y: auto;
    padding: 30px;
    background: #fffdf9;
    border-radius: 7px;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
}

.modal-close {
    position: absolute;
    top: 12px;
    right: 16px;
    width: 35px;
    height: 35px;
    border: none;
    background: transparent;
    color: #806b5c;
    cursor: pointer;
    font-size: 25px;
}

.modal-label {
    display: block;
    margin-bottom: 7px;
    color: #a47d5c;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 2px;
}

.modal h2 {
    margin: 0 30px 5px 0;
    color: #513729;
    font: normal 27px Georgia, serif;
}

.modal-price {
    margin: 0 0 22px;
    color: #906744;
    font-size: 16px;
    font-weight: bold;
}

.modal-divider {
    height: 1px;
    margin: 20px 0;
    background: #eee5da;
}

.allergen-box {
    padding: 16px;
    background: #f7f3ed;
    border-radius: 5px;
}

.allergen-box h3 {
    margin: 0 0 8px;
    color: #513729;
    font-size: 13px;
}

.allergen-box p {
    margin: 0;
    color: #77685d;
    font-size: 12px;
    line-height: 1.8;
}

.allergen-warning {
    margin-top: 10px !important;
    color: #9a6944 !important;
    font-size: 11px !important;
}

.quantity-section {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.quantity-section label {
    color: #513729;
    font-size: 13px;
    font-weight: bold;
}

.quantity-control {
    display: flex;
    align-items: center;
    border: 1px solid #e5d9cb;
    border-radius: 4px;
    overflow: hidden;
}

.quantity-control button {
    width: 39px;
    height: 38px;
    border: none;
    background: #f7f3ed;
    color: #513729;
    cursor: pointer;
    font-size: 18px;
}

.quantity-control button:hover {
    background: #eee5da;
}

.quantity-control input {
    width: 48px;
    height: 38px;
    padding: 0;
    border: none;
    border-left: 1px solid #e5d9cb;
    border-right: 1px solid #e5d9cb;
    background: white;
    color: #513729;
    text-align: center;
    font-size: 14px;
    font-weight: bold;
}

.subtotal-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 22px;
    color: #513729;
    font-size: 14px;
}

.subtotal-row strong {
    color: #906744;
    font-size: 19px;
}

.modal-actions {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}

.modal-actions button {
    flex: 1;
    min-width: 0;
    min-height: 45px;
    padding: 10px 12px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.cancel-button {
    background: transparent;
    border: 1px solid #cdbba8;
    color: #705746;
}

.cancel-button:hover {
    background: #f7f3ed;
}

.confirm-button {
    background: #78543a;
    border: 1px solid #78543a;
    color: white;
}

.confirm-button:hover {
    background: #513729;
    border-color: #513729;
}

.confirm-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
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
    background: rgba(0,0,0,.55);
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

.logout-buttons button {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 4px;
    font-weight: bold;
    cursor: pointer;
}

.cancel-logout {
    background: #e9e1d8;
    color: #513729;
}

.confirm-logout {
    background: #513729;
    color: white;
}



@media (max-width: 900px) {
    .nav-content {
        padding: 15px 0;
        flex-direction: column;
        gap: 15px;
    }

    .nav-links {
        justify-content: center;
        gap: 15px 20px;
    }

    .menu-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .category-nav {
        top: 130px;
    }
}

@media (max-width: 700px) {
    .menu-section {
        padding: 45px 0 65px;
    }

    .page-intro {
        padding: 55px 0 45px;
    }

    .menu-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .menu-card-image {
        height: 240px;
    }

    .menu-description {
        min-height: auto;
    }

    .category-heading h2 {
        font-size: 23px;
    }

    .footer-content {
        flex-direction: column;
        align-items: flex-start;
    }

    .footer p {
        text-align: left;
    }

    .category-nav {
        position: static;
    }

    .logout-buttons {
        flex-direction: column;
    }
}

@media (max-width: 450px) {
    .nav-links {
        gap: 12px;
    }

    .nav-links a,
    .nav-links button {
        font-size: 12px;
    }

    .modal {
        padding: 24px 20px;
    }

    .modal-actions {
        gap: 8px;
    }

    .modal-actions button {
        font-size: 11px;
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
            <a href="menu.php" class="active">Menu</a>
            <a href="reservation.php">Reserve</a>
            <a href="tables.php">Our Tables</a>

            <?php if ($isCustomerLoggedIn): ?>

                <a href="my_reservations.php">My Reservations</a>
                <a href="my_account.php">My Account</a>

                <button type="button" class="staff-link" id="logoutButton">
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



<section class="page-intro">

    <div class="container">

        <small>FRESHLY PREPARED · THOUGHTFULLY SERVED</small>

        <h1>Our Menu</h1>

        <p>
            Discover dishes made with fresh ingredients, thoughtful
            preparation, and flavors worth sharing. Find your next
            favorite at Bella Vista Dining.
        </p>

    </div>

</section>



<div class="category-nav" id="categoryNav" style="display:none;">

    <div class="container category-links" id="categoryLinks"></div>

</div>



<main class="menu-section">

    <div class="container">

        <div id="menuContent">

            <div class="loading-menu">
                <h2>Loading Our Menu</h2>
                <p>Please wait while we retrieve our menu items.</p>
            </div>

        </div>

        <div class="allergen-reminder" id="allergenReminder" style="display:none;">

            <strong>Food allergy reminder:</strong>

            Please inform our staff about any food allergies or
            dietary restrictions. Allergen information is based
            on the ingredient records currently available.
            Cross-contact may still occur during food preparation.

        </div>

    </div>

</main>



<div class="modal-overlay" id="menuModal">

    <div class="modal">

        <button
            type="button"
            class="modal-close"
            onclick="closeMenuModal()"
            aria-label="Close popup"
        >
            &times;
        </button>

        <span class="modal-label">BELLA VISTA DINING</span>

        <h2 id="modalItemName">Menu Item</h2>

        <p class="modal-price" id="modalItemPrice">₱0.00</p>

        <div class="modal-divider"></div>

        <div class="allergen-box">

            <h3>Allergen Information</h3>

            <p id="modalAllergens"></p>

            <p class="allergen-warning">
                Please confirm any allergy concerns with our staff.
                Missing allergen records do not guarantee that a dish
                is allergen-free.
            </p>

        </div>

        <div class="modal-divider"></div>

        <div class="quantity-section">

            <label for="itemQuantity">Quantity</label>

            <div class="quantity-control">

                <button type="button" onclick="changeQuantity(-1)">−</button>

                <input
                    type="number"
                    id="itemQuantity"
                    value="1"
                    min="1"
                    max="99"
                    readonly
                >

                <button type="button" onclick="changeQuantity(1)">+</button>

            </div>

        </div>

        <div class="subtotal-row">
            <span>Estimated Subtotal</span>
            <strong id="modalSubtotal">₱0.00</strong>
        </div>

        <div class="modal-actions">

            <button
                type="button"
                class="cancel-button"
                onclick="closeMenuModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="confirm-button"
                id="confirmAddButton"
                onclick="addItemToCart()"
            >
                Confirm Add to Cart
            </button>

        </div>

    </div>

</div>



<div class="toast" id="toastMessage"></div>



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

            <button type="button" class="cancel-logout" id="cancelLogout">
                Cancel
            </button>

            <button type="button" class="confirm-logout" id="confirmLogout">
                Yes, Log Out
            </button>

        </div>

    </div>

</div>

<?php endif; ?>

<script>
const API = "../bellavista_backend/api/";

const menuContent = document.getElementById("menuContent");
const categoryNav = document.getElementById("categoryNav");
const categoryLinks = document.getElementById("categoryLinks");

const modal = document.getElementById("menuModal");
const quantityInput = document.getElementById("itemQuantity");
const confirmButton = document.getElementById("confirmAddButton");

let csrfToken = "";
let selectedItemId = 0;
let selectedItemPrice = 0;
let toastTimer = null;

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, function(character) {
        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        }[character];
    });
}

function formatPeso(amount) {
    return "₱" + Number(amount).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

async function getJSON(url) {

    const response = await fetch(url, {
        method: "GET",
        credentials: "include",
        headers: {
            "Accept": "application/json"
        }
    });

    const data = await response.json();

    if (!response.ok || data.success === false) {
        throw new Error(data.message || "Unable to load the requested information.");
    }

    return data;
}

function showToast(message) {

    const toast = document.getElementById("toastMessage");

    toast.textContent = message;
    toast.classList.add("show");

    clearTimeout(toastTimer);

    toastTimer = setTimeout(function() {
        toast.classList.remove("show");
    }, 3000);
}

function getFoodImage(item) {

    if (item.image) {
        return item.image;
    }

    const images = {
        "caesar salad": "https:
        "beef kare-kare": "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/beef_kare-kare.jpg",
        "sinigang na hipon": "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/shrimp_sinigang.jpg",
        "crispy pata": "https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?auto=format&fit=crop&w=800&q=80",
        "grilled salmon": "https://images.unsplash.com/photo-1467003909585-2f8a72700288?auto=format&fit=crop&w=800&q=80"
    };

    const key = String(item.item_name || "").toLowerCase().trim();

    return images[key] ||
        "https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=800&q=80";
}

function renderMenu(data) {

    const items = Array.isArray(data.items) ? data.items : [];

    if (items.length === 0) {

        menuContent.innerHTML = `
            <div class="empty-menu">
                <h2>Our Menu Is Being Prepared</h2>
                <p>There are currently no menu items. Please check back again soon.</p>
            </div>
        `;

        categoryNav.style.display = "none";
        document.getElementById("allergenReminder").style.display = "none";

        return;
    }

    const categories = {};

    items.forEach(function(item) {

        const category = item.category_name || "Our Menu";

        if (!categories[category]) {
            categories[category] = [];
        }

        categories[category].push(item);

    });

    const categoryNames = Object.keys(categories);

    categoryLinks.innerHTML = categoryNames.map(function(category, index) {

        return `
            <a href="#category-${index}">
                ${escapeHTML(category)}
            </a>
        `;

    }).join("");

    categoryNav.style.display = "block";

    let html = "";

    categoryNames.forEach(function(category, index) {

        html += `
            <section class="menu-category" id="category-${index}">

                <div class="category-heading">
                    <h2>${escapeHTML(category)}</h2>
                    <span></span>
                </div>

                <div class="menu-grid">
        `;

        categories[category].forEach(function(item) {

            const allergens = item.allergens ||
                "No registered allergens found in the current ingredient records.";

            const image = getFoodImage(item);

            
            const isAvailable = Number(item.is_available) === 1;

            html += `
                <article class="menu-card ${isAvailable ? "" : "unavailable"}">

                    <img
                        class="menu-card-image"
                        src="${escapeHTML(image)}"
                        alt="${escapeHTML(item.item_name)}"
                        loading="lazy"
                    >

                    <div class="menu-info">

                        ${!isAvailable ? `
                            <span class="out-of-stock-badge">
                                OUT OF STOCK
                            </span>
                        ` : ""}

                        <h3>${escapeHTML(item.item_name)}</h3>

                        <p class="menu-description">
                            ${escapeHTML(item.description || "Freshly prepared at Bella Vista Dining.")}
                        </p>

                        <div class="menu-card-bottom">

                            <span class="menu-price">
                                ${formatPeso(item.price)}
                            </span>

                            ${isAvailable ? `
                                <button
                                    type="button"
                                    class="add-button"
                                    data-id="${Number(item.id)}"
                                    data-name="${escapeHTML(item.item_name)}"
                                    data-price="${Number(item.price)}"
                                    data-allergens="${escapeHTML(allergens)}"
                                >
                                    Add to Cart
                                </button>
                            ` : `
                                <button
                                    type="button"
                                    class="add-button"
                                    disabled
                                    aria-label="${escapeHTML(item.item_name)} is out of stock"
                                >
                                    Out of Stock
                                </button>
                            `}

                        </div>

                    </div>

                </article>
            `;

        });

        html += `
                </div>
            </section>
        `;

    });

    menuContent.innerHTML = html;

    document.getElementById("allergenReminder").style.display = "block";

    document.querySelectorAll(".add-button:not(:disabled)").forEach(function(button) {

        button.addEventListener("click", function() {
            openMenuModal(button);
        });

    });
}

function openMenuModal(button) {

    selectedItemId = Number(button.dataset.id);
    selectedItemPrice = Number(button.dataset.price);

    document.getElementById("modalItemName").textContent =
        button.dataset.name;

    document.getElementById("modalItemPrice").textContent =
        formatPeso(selectedItemPrice);

    document.getElementById("modalAllergens").textContent =
        button.dataset.allergens;

    quantityInput.value = 1;

    updateSubtotal();

    modal.classList.add("show");
    document.body.style.overflow = "hidden";
}

function closeMenuModal() {

    modal.classList.remove("show");
    document.body.style.overflow = "";

    selectedItemId = 0;
    selectedItemPrice = 0;
}

function changeQuantity(amount) {

    let quantity = Number(quantityInput.value) || 1;

    quantity += amount;
    quantity = Math.max(1, Math.min(99, quantity));

    quantityInput.value = quantity;

    updateSubtotal();
}

function updateSubtotal() {

    const quantity = Number(quantityInput.value) || 1;

    document.getElementById("modalSubtotal").textContent =
        formatPeso(selectedItemPrice * quantity);
}

async function initializeMenu() {

    try {

        const data = await getJSON(API + "menu_items.php");

        if (!data.success) {
            throw new Error(data.message || "Unable to load menu items.");
        }

        renderMenu(data);

    } catch (error) {

        menuContent.innerHTML = `
            <div class="error-menu">
                <h2>Unable to Load Our Menu</h2>
                <p>${escapeHTML(error.message)}</p>
                <button type="button" onclick="initializeMenu()">Try Again</button>
            </div>
        `;

    }
}

async function addItemToCart() {

    if (!selectedItemId) {
        showToast("Please select a menu item.");
        return;
    }

    confirmButton.disabled = true;
    confirmButton.textContent = "Adding...";

    try {

        if (!csrfToken) {

            const csrfData = await getJSON(API + "customer_csrf.php");

            csrfToken = csrfData.csrf_token || "";

        }

        if (!csrfToken) {
            throw new Error("Unable to verify your request. Please refresh the page.");
        }

        const response = await fetch(API + "customer_cart.php", {
            method: "POST",
            credentials: "include",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify({
                action: "add",
                item_id: selectedItemId,
                quantity: Number(quantityInput.value)
            })
        });

        const data = await response.json();

        if (response.status === 401) {
            window.location.href = "customer_login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to add this item to your cart.");
        }

        closeMenuModal();

        showToast("Item successfully added to your cart.");

    } catch (error) {

        showToast(error.message);

    } finally {

        confirmButton.disabled = false;
        confirmButton.textContent = "Confirm Add to Cart";

    }
}

modal.addEventListener("click", function(event) {

    if (event.target === modal) {
        closeMenuModal();
    }

});

document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {
        closeMenuModal();
    }

});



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

            const csrfData = await getJSON(API + "customer_csrf.php");

            const response = await fetch(API + "customer_logout.php", {
                method: "POST",
                credentials: "include",
                headers: {
                    "X-CSRF-TOKEN": csrfData.csrf_token,
                    "Accept": "application/json"
                }
            });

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

initializeMenu();
</script>

</body>
</html>
