
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Your Food | Bella Vista Dining</title>
<link rel="stylesheet" href="assets/style.css">

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    background: #fbf9f5;
    color: #44352b;
    font-family: Arial, sans-serif;
    line-height: 1.6;
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: auto;
}


.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: #fffdf9;
    border-bottom: 1px solid #eee5da;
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
    font: 27px Georgia, serif;
}

.logo span {
    display: block;
    color: #a1846b;
    font-size: 10px;
    letter-spacing: 3px;
}

.nav-links {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.nav-links a {
    color: #5e4b3e;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.nav-links a:hover,
.nav-links .active {
    color: #a4774e;
}

.staff-link {
    padding: 10px 15px;
    background: #513729;
    border-radius: 4px;
    color: white !important;
}


.page-intro {
    padding: 55px 0;
    background: #f7f3ed;
    text-align: center;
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
    font: normal clamp(34px, 5vw, 46px) Georgia, serif;
}

.page-intro p {
    max-width: 650px;
    margin: auto;
    color: #85766b;
    font-size: 14px;
}


.menu-section {
    padding: 35px 0 70px;
}

.reservation-info {
    margin-bottom: 35px;
    padding: 22px;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 7px;
}

.reservation-info h3 {
    margin: 0 0 15px;
    color: #513729;
    font: 22px Georgia, serif;
}

.reservation-details {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px 20px;
}

.reservation-details p {
    margin: 0;
    color: #77685d;
    font-size: 13px;
}

.reservation-details strong {
    color: #513729;
}


.category-nav {
    position: sticky;
    top: 88px;
    z-index: 900;
    background: #fffdf9;
    border-bottom: 1px solid #eee5da;
}

.category-links {
    display: flex;
    gap: 10px;
    padding: 13px 0;
    overflow-x: auto;
}

.category-links a {
    flex-shrink: 0;
    padding: 8px 16px;
    background: #f7f3ed;
    border: 1px solid #e9dfd3;
    border-radius: 25px;
    color: #705746;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
}

.category-links a:hover {
    background: #78543a;
    color: white;
}


.menu-category {
    margin: 40px 0 55px;
    scroll-margin-top: 165px;
}

.category-heading {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
}

.category-heading h2 {
    margin: 0;
    color: #513729;
    font: 28px Georgia, serif;
}

.category-heading span {
    flex: 1;
    height: 1px;
    background: #e5d9cb;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.menu-card {
    position: relative;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 7px;
    box-shadow: 0 4px 14px rgba(60,40,20,.05);
}

.menu-card img {
    width: 100%;
    height: 210px;
    display: block;
    object-fit: cover;
    background: #eee5da;
}

.menu-info {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 18px;
}

.menu-info h3 {
    margin: 0 0 8px;
    color: #513729;
    font: 21px Georgia, serif;
}

.menu-description {
    flex: 1;
    margin: 0 0 15px;
    color: #85766b;
    font-size: 13px;
}


.allergen-box {
    margin: 5px 0 15px;
    padding: 11px 13px;
    background: #f7f3ed;
    border-left: 3px solid #b18b67;
    border-radius: 3px;
}

.allergen-box strong {
    display: block;
    margin-bottom: 4px;
    color: #513729;
    font-size: 10px;
    letter-spacing: .7px;
}

.allergen-box p {
    margin: 0;
    color: #77685d;
    font-size: 12px;
}

.no-allergen {
    color: #85766b;
    font-size: 11px;
    font-style: italic;
}


.menu-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding-top: 15px;
    border-top: 1px solid #eee5da;
}

.menu-price {
    color: #906744;
    font-size: 17px;
    font-weight: bold;
}

.add-button {
    padding: 10px 15px;
    background: #78543a;
    border: 1px solid #78543a;
    border-radius: 4px;
    color: white;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.add-button:hover {
    background: #513729;
}


.menu-card.out-of-stock img {
    filter: grayscale(100%);
}

.menu-card.out-of-stock .menu-info {
    background: #f0eeeb;
}

.stock-label {
    display: inline-block;
    width: fit-content;
    margin-bottom: 12px;
    padding: 7px 12px;
    background: #777;
    border-radius: 3px;
    color: white;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1px;
}

.out-of-stock .add-button {
    background: #aaa;
    border-color: #aaa;
    cursor: not-allowed;
}


.bottom-actions {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 35px;
    padding: 22px;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 7px;
}

.button {
    display: inline-block;
    padding: 12px 20px;
    background: #78543a;
    border: 1px solid #78543a;
    border-radius: 4px;
    color: white;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
}

.secondary-button {
    background: transparent;
    color: #705746;
    border-color: #cdbba8;
}


.allergen-reminder {
    margin-top: 25px;
    padding: 17px 20px;
    background: #f7f3ed;
    border-left: 3px solid #b18b67;
    color: #77685d;
    font-size: 12px;
}


.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 2000;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(35,25,18,.55);
}

.modal-overlay.show {
    display: flex;
}

.quantity-modal {
    width: 100%;
    max-width: 400px;
    padding: 25px;
    background: #fffdf9;
    border-radius: 8px;
}

.modal-header,
.modal-total,
.modal-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.modal-header h2 {
    margin: 0;
    color: #513729;
    font: 24px Georgia, serif;
}

.close-modal {
    background: none;
    border: none;
    font-size: 25px;
    cursor: pointer;
}

.modal-item-name {
    margin: 15px 0 3px;
    font-weight: bold;
}

.modal-item-price {
    color: #906744;
}

.quantity-label {
    display: block;
    margin: 15px 0 8px;
    font-size: 13px;
    font-weight: bold;
}

.quantity-control {
    display: flex;
    align-items: center;
    gap: 12px;
}

.quantity-control button {
    width: 38px;
    height: 38px;
    background: #f7f3ed;
    border: 1px solid #e5d9cb;
    border-radius: 4px;
    font-size: 19px;
    cursor: pointer;
}

.quantity-control input {
    width: 75px;
    height: 38px;
    text-align: center;
    border: 1px solid #d9cabb;
    border-radius: 4px;
}

.modal-total {
    padding: 15px 0;
    margin-top: 15px;
    border-top: 1px solid #eee5da;
    font-weight: bold;
}

.modal-actions button {
    flex: 1;
    padding: 11px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
}

.cancel-button {
    background: white;
    border: 1px solid #cdbba8;
    color: #705746;
}

.confirm-button {
    background: #78543a;
    border: 1px solid #78543a;
    color: white;
}

.confirm-button:disabled {
    opacity: .6;
    cursor: wait;
}


.toast {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 3000;
    padding: 13px 18px;
    background: #513729;
    border-radius: 5px;
    color: white;
    opacity: 0;
    visibility: hidden;
    transition: .2s;
}

.toast.show {
    opacity: 1;
    visibility: visible;
}

.toast.error {
    background: #8b3f32;
}


.footer {
    padding: 35px 0;
    background: #30231c;
    color: #e7dcd1;
}

.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
}

.footer p {
    margin: 0;
    color: #c9b9aa;
    font-size: 12px;
    line-height: 2;
    text-align: right;
}

.footer .logo h2 {
    color: white;
}

.footer .logo span {
    color: #c5a789;
}


@media(max-width: 900px) {
    .nav-content {
        padding: 15px 0;
        flex-direction: column;
    }

    .nav-links {
        justify-content: center;
    }

    .menu-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 600px) {
    .menu-grid,
    .reservation-details {
        grid-template-columns: 1fr;
    }

    .footer-content {
        align-items: flex-start;
        flex-direction: column;
    }

    .footer p {
        text-align: left;
    }

    .bottom-actions {
        flex-direction: column;
    }

    .bottom-actions a {
        text-align: center;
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
            <a href="index.php">Home</a>
            <a href="index.php#about">Our Story</a>
            <a href="menu.php">Menu</a>
            <a href="reservation.php">Reserve</a>
            <a href="tables.php">Our Tables</a>
            <a href="dinein_cart.php" class="active">
                My Order (<span id="navCartCount">0</span>)
            </a>
            <a href="login.php" class="staff-link">Staff Portal</a>
        </div>
    </div>
</nav>

<section class="page-intro">
    <div class="container">
        <small>FRESH FROM OUR KITCHEN</small>
        <h1>Choose Your Food</h1>
        <p>Explore our freshly prepared dishes and add your favorites to your reservation.</p>
    </div>
</section>

<main class="menu-section">
<div class="container">

    <div class="reservation-info">
        <h3>Your Reservation</h3>

        <div class="reservation-details">
            <p><strong>Booking:</strong> <span id="bookingType">Loading...</span></p>
            <p><strong>Name:</strong> <span id="reservationName">Loading...</span></p>
            <p><strong>Date:</strong> <span id="reservationDate">Loading...</span></p>
            <p><strong>Time:</strong> <span id="reservationTime">Loading...</span></p>
            <p><strong>Table:</strong> <span id="reservationTable">Loading...</span></p>
            <p><strong>Guests:</strong> <span id="reservationGuests">Loading...</span></p>
        </div>
    </div>

    <nav class="category-nav" id="categoryNavigation" style="display:none;">
        <div class="container category-links" id="categoryLinks"></div>
    </nav>

    <div id="menuContainer">
        <div class="reservation-info">
            <h3>Loading Our Menu...</h3>
            <p>Please wait while we retrieve our menu items.</p>
        </div>
    </div>

    <div class="allergen-reminder">
        <strong>Food Allergy Reminder:</strong>
        Allergen information is based on the ingredient records currently
        available in our database. Items without recorded allergens are
        not guaranteed to be allergen-free. Cross-contact may occur during
        food preparation. Please inform our staff about any food allergies.
    </div>

    <div class="bottom-actions">
        <a href="reservation.php" class="button secondary-button">Back to Reservation</a>

        <a href="dinein_cart.php" class="button">
            Review My Order (<span id="bottomCartCount">0</span>)
        </a>
    </div>

</div>
</main>


<div class="modal-overlay" id="quantityModal">
    <div class="quantity-modal">

        <div class="modal-header">
            <h2>Add to Your Order</h2>
            <button type="button" class="close-modal" id="closeModalButton">&times;</button>
        </div>

        <p class="modal-item-name" id="modalItemName"></p>
        <p class="modal-item-price" id="modalItemPrice"></p>

        <label class="quantity-label" for="modalQuantity">Quantity</label>

        <div class="quantity-control">
            <button type="button" id="decreaseQuantity">−</button>
            <input type="number" id="modalQuantity" value="1" min="1" max="99">
            <button type="button" id="increaseQuantity">+</button>
        </div>

        <div class="modal-total">
            <span>Subtotal</span>
            <span id="modalSubtotal">₱0.00</span>
        </div>

        <div class="modal-actions">
            <button type="button" class="cancel-button" id="cancelModalButton">Cancel</button>
            <button type="button" class="confirm-button" id="confirmAddButton">Add to Cart</button>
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
            Tuesday–Sunday · 10:00 AM–10:00 PM<br>
            Closed every Monday<br>
            Bella Vista Estate<br>
            © <span id="footerYear"></span> Bella Vista Dining
        </p>
    </div>
</footer>

<script>
const API = "../bellavista_backend/api/";

const modal = document.getElementById("quantityModal");
const quantityInput = document.getElementById("modalQuantity");
const confirmButton = document.getElementById("confirmAddButton");

let selectedItemId = 0;
let selectedItemPrice = 0;
let csrfToken = "";
let toastTimer;


const foodImages = {
    "crispy pata": "https://www.foxyfolksy.com/wp-content/uploads/2019/12/crispy-pata-640-500x500.jpg",
    "beef kare-kare": "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/beef_kare-kare.jpg",
    "grilled salmon": "https://cdn.prod.website-files.com/697085dbdcc21b73dfd7abcf/69d7502adcd4f3ad36db56d1_grilling%20av%20fisk%20laks%20filet.png",
    "caesar salad": "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/recipe_pics_v2/medium/easy_mostly_traditional_caesar_salad.jpg",
    "sinigang na hipon": "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/shrimp_sinigang.jpg",
    "mushroom soup": "https://itsonly.recipes/images/recipeimages/velvety-thyme-mushroom-soup.webp",
    "halo-halo cheesecake": "https://nolisoli.ph/wp-content/uploads/2020/09/118864591_119280789900498_967849344868413172_n.jpg",
    "fresh fruit shakes": "https://nebula.wsimg.com/2a71252e74586175c77a4fd781585e3b?AccessKeyId=8ED8CF7A975A528D273F&alloworigin=1&disposition=0",
    "iced tea": "https://s3.amazonaws.com/grocery-project/product_images/iced-tea-1493481-1.jpeg"
};

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}

function showToast(message, isError = false) {
    const toast = document.getElementById("toastMessage");

    toast.textContent = message;
    toast.classList.toggle("error", isError);
    toast.classList.add("show");

    clearTimeout(toastTimer);

    toastTimer = setTimeout(() => {
        toast.classList.remove("show");
    }, 3000);
}

function updateCartCount(count) {
    document.getElementById("navCartCount").textContent = count;
    document.getElementById("bottomCartCount").textContent = count;
}

async function apiRequest(url, options = {}) {
    const response = await fetch(API + url, {
        credentials: "include",
        ...options
    });

    let data;

    try {
        data = await response.json();
    } catch {
        throw new Error("The server returned an invalid response.");
    }

    if (response.status === 401) {
        window.location.href = "customer_login.php";
        throw new Error("Please log in to continue.");
    }

    if (!response.ok || data.success === false) {
        throw new Error(data.message || "The request could not be completed.");
    }

    return data;
}

// Get a CSRF token for secure cart requests.
async function loadCsrfToken() {
    const data = await apiRequest("customer_csrf.php");
    csrfToken = data.csrf_token || "";

    if (!csrfToken) {
        throw new Error("Unable to retrieve the security token.");
    }
}

// Load the temporary reservation details.
async function loadReservation() {
    const data = await apiRequest("customer_reservation_draft.php");
    const reservation = data.reservation;

    if (!reservation) {
        throw new Error("Reservation details were not found.");
    }

    document.getElementById("bookingType").textContent =
        reservation.booking_type || "Dine-in Pre-order";

    document.getElementById("reservationName").textContent =
        reservation.name || "";

    document.getElementById("reservationDate").textContent =
        reservation.date || "";

    document.getElementById("reservationTime").textContent =
        reservation.time || "";

    document.getElementById("reservationTable").textContent =
        `${reservation.table_name} (${reservation.table_type})`;

    document.getElementById("reservationGuests").textContent =
        reservation.guests;
}

// Load menu items and display them by category.
async function loadMenu() {
    const data = await apiRequest("menu_items.php");

    const items = Array.isArray(data.items) ? data.items : [];
    const groupedItems = {};

    items.forEach(item => {
        const category = item.category_name || "Our Menu";

        if (!groupedItems[category]) {
            groupedItems[category] = [];
        }

        groupedItems[category].push(item);
    });

    renderMenu(groupedItems);
}

function renderMenu(categories) {
    const menuContainer = document.getElementById("menuContainer");
    const categoryLinks = document.getElementById("categoryLinks");
    const categoryNavigation = document.getElementById("categoryNavigation");

    menuContainer.innerHTML = "";
    categoryLinks.innerHTML = "";

    const categoryNames = Object.keys(categories);

    if (categoryNames.length === 0) {
        menuContainer.innerHTML = `
            <div class="reservation-info">
                <h3>Our Menu Is Being Prepared</h3>
                <p>There are currently no menu items to display.</p>
            </div>
        `;

        categoryNavigation.style.display = "none";
        return;
    }

    categoryNavigation.style.display = "block";

    categoryNames.forEach((category, index) => {
        const categoryId = `category-${index}`;

        const link = document.createElement("a");
        link.href = `#${categoryId}`;
        link.textContent = category;
        categoryLinks.appendChild(link);

        const section = document.createElement("section");
        section.className = "menu-category";
        section.id = categoryId;

        section.innerHTML = `
            <div class="category-heading">
                <h2>${escapeHTML(category)}</h2>
                <span></span>
            </div>
            <div class="menu-grid"></div>
        `;

        const grid = section.querySelector(".menu-grid");

        categories[category].forEach(item => {
            grid.appendChild(createMenuCard(item));
        });

        menuContainer.appendChild(section);
    });
}

function createMenuCard(item) {
    const available = Number(item.is_available) === 1;
    const itemName = item.item_name || "Menu Item";
    const key = itemName.trim().toLowerCase();

    const image = item.image || foodImages[key] ||
        "https:

    const allergens = String(item.allergens || "").trim();

    const card = document.createElement("article");
    card.className = `menu-card ${available ? "" : "out-of-stock"}`;

    card.innerHTML = `
        <img
            src="${escapeHTML(image)}"
            alt="${escapeHTML(itemName)}"
            loading="lazy"
        >

        <div class="menu-info">

            ${available ? "" : '<span class="stock-label">OUT OF STOCK</span>'}

            <h3>${escapeHTML(itemName)}</h3>

            <p class="menu-description">
                ${escapeHTML(item.description || "Freshly prepared at Bella Vista Dining.")}
            </p>

            <div class="allergen-box">
                <strong>ALLERGEN INFORMATION</strong>
                ${
                    allergens
                        ? `<p>${escapeHTML(allergens)}</p>`
                        : '<p class="no-allergen">No allergen information recorded.</p>'
                }
            </div>

            <div class="menu-bottom">
                <span class="menu-price">
                    ₱${Number(item.price || 0).toLocaleString("en-PH", {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })}
                </span>

                <button
                    type="button"
                    class="add-button"
                    ${available ? "" : "disabled"}
                >
                    ${available ? "Add to Cart" : "Unavailable"}
                </button>
            </div>
        </div>
    `;

    const imageElement = card.querySelector("img");

    imageElement.addEventListener("error", function () {
        this.onerror = null;
        this.src = "https://placehold.co/800x500/f7f3ed/78543a?text=Image+Unavailable";
    });

    if (available) {
        card.querySelector(".add-button").addEventListener("click", () => {
            openQuantityModal(
                Number(item.id),
                itemName,
                Number(item.price)
            );
        });
    }

    return card;
}


async function loadCartCount() {
    const data = await apiRequest("dinein_cart.php");

    updateCartCount(Number(data.item_count || 0));
}


function openQuantityModal(id, name, price) {
    selectedItemId = id;
    selectedItemPrice = price;

    document.getElementById("modalItemName").textContent = name;

    document.getElementById("modalItemPrice").textContent =
        "Price: ₱" + selectedItemPrice.toFixed(2);

    quantityInput.value = 1;

    updateSubtotal();

    modal.classList.add("show");
    document.body.style.overflow = "hidden";
}

function closeQuantityModal() {
    modal.classList.remove("show");
    document.body.style.overflow = "";
}

function changeQuantity(amount) {
    const current = parseInt(quantityInput.value) || 1;

    quantityInput.value = Math.max(1, Math.min(99, current + amount));

    updateSubtotal();
}

function updateSubtotal() {
    let quantity = parseInt(quantityInput.value) || 1;

    quantity = Math.max(1, Math.min(99, quantity));

    document.getElementById("modalSubtotal").textContent =
        "₱" + (selectedItemPrice * quantity).toFixed(2);
}


async function addItemToCart() {
    const quantity = Number(quantityInput.value);

    if (!Number.isInteger(quantity) || quantity < 1 || quantity > 99) {
        showToast("Enter a quantity between 1 and 99.", true);
        return;
    }

    confirmButton.disabled = true;
    confirmButton.textContent = "Adding...";

    try {
        if (!csrfToken) {
            await loadCsrfToken();
        }

        const data = await apiRequest("dinein_cart.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify({
                action: "add",
                item_id: selectedItemId,
                quantity: quantity
            })
        });

        updateCartCount(Number(data.cart_count || 0));

        closeQuantityModal();
        showToast(data.message || "Item added to your order.");

    } catch (error) {
        showToast(error.message || "Unable to add item.", true);
    } finally {
        confirmButton.disabled = false;
        confirmButton.textContent = "Add to Cart";
    }
}


document.getElementById("closeModalButton").addEventListener("click", closeQuantityModal);
document.getElementById("cancelModalButton").addEventListener("click", closeQuantityModal);

document.getElementById("decreaseQuantity").addEventListener("click", () => {
    changeQuantity(-1);
});

document.getElementById("increaseQuantity").addEventListener("click", () => {
    changeQuantity(1);
});

confirmButton.addEventListener("click", addItemToCart);

quantityInput.addEventListener("input", updateSubtotal);

modal.addEventListener("click", event => {
    if (event.target === modal) {
        closeQuantityModal();
    }
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        closeQuantityModal();
    }
});


async function initializePage() {
    document.getElementById("footerYear").textContent = new Date().getFullYear();

    try {
        await loadReservation();
        await loadCsrfToken();
        await loadMenu();
        await loadCartCount();

    } catch (error) {
        showToast(error.message || "Unable to load the page.", true);

        document.getElementById("menuContainer").innerHTML = `
            <div class="reservation-info">
                <h3>Unable to Load Your Order</h3>
                <p>${escapeHTML(error.message || "Please try again.")}</p>
                <a href="reservation.php" class="button secondary-button">
                    Return to Reservation
                </a>
            </div>
        `;
    }
}

initializePage();
</script>

</body>
</html>
