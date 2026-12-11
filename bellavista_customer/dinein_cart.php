```php
<?php
require_once "../bellavista_backend/config/session.php";

startCustomerSession();
?>
```

```html
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Order | Bella Vista Dining</title>
<link rel="stylesheet" href="assets/style.css">

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #fbf9f5;
    color: #44352b;
    font-family: Arial, sans-serif;
    line-height: 1.6;
}

.container {
    width: 90%;
    max-width: 1100px;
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
    padding: 50px 0;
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
    color: #85766b;
    font-size: 14px;
}

.cart-section {
    padding: 45px 0 75px;
}

.cart-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 320px;
    gap: 25px;
    align-items: start;
}

.cart-items {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.cart-item {
    display: grid;
    grid-template-columns: 125px minmax(0, 1fr);
    gap: 20px;
    padding: 18px;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 7px;
}

.cart-item img {
    width: 125px;
    height: 125px;
    object-fit: cover;
    background: #eee5da;
    border-radius: 4px;
}

.item-details {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 12px;
}

.item-details h3 {
    margin: 0 0 5px;
    color: #513729;
    font: 22px Georgia, serif;
}

.item-description {
    margin: 0;
    color: #85766b;
    font-size: 12px;
}

.item-price {
    color: #906744;
    font-size: 14px;
    font-weight: bold;
}

.item-controls {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}

.quantity-control {
    display: flex;
    align-items: center;
    gap: 9px;
}

.quantity-control button {
    width: 33px;
    height: 33px;
    background: #f7f3ed;
    border: 1px solid #e5d9cb;
    border-radius: 4px;
    cursor: pointer;
    font-size: 17px;
}

.quantity-control span {
    min-width: 25px;
    text-align: center;
    font-weight: bold;
}

.remove-button {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: transparent;
    border: 1px solid #cdbba8;
    border-radius: 4px;
    color: #8b3f32;
    cursor: pointer;
    transition: .2s;
}

.remove-button:hover {
    background: #f7ece8;
    border-color: #8b3f32;
}

.remove-button svg {
    display: block;
}

.item-subtotal {
    color: #513729;
    font-size: 14px;
    font-weight: bold;
}

.order-summary {
    position: sticky;
    top: 110px;
    padding: 23px;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 7px;
}

.order-summary h2 {
    margin: 0 0 20px;
    color: #513729;
    font: 25px Georgia, serif;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    margin: 12px 0;
    color: #77685d;
    font-size: 13px;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding-top: 17px;
    margin-top: 17px;
    border-top: 1px solid #eee5da;
    color: #513729;
    font-size: 18px;
    font-weight: bold;
}

.checkout-button {
    display: block;
    width: 100%;
    margin-top: 22px;
    padding: 13px;
    background: #78543a;
    border: 1px solid #78543a;
    border-radius: 4px;
    color: white;
    text-align: center;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
}

.checkout-button:hover {
    background: #513729;
}

.continue-link {
    display: block;
    margin-top: 15px;
    color: #705746;
    text-align: center;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
}

.empty-cart {
    padding: 55px 25px;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 7px;
    text-align: center;
}

.empty-cart h2 {
    margin: 0 0 10px;
    color: #513729;
    font: 27px Georgia, serif;
}

.empty-cart p {
    color: #85766b;
    font-size: 13px;
}

.empty-cart a {
    display: inline-block;
    margin-top: 15px;
    padding: 12px 20px;
    background: #78543a;
    border-radius: 4px;
    color: white;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
}

.message-box {
    padding: 25px;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 7px;
    color: #77685d;
    text-align: center;
}

.message-box.error {
    color: #8b3f32;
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

.toast {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 2000;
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

@media(max-width: 850px) {
    .nav-content {
        padding: 15px 0;
        flex-direction: column;
    }

    .nav-links {
        justify-content: center;
    }

    .cart-layout {
        grid-template-columns: 1fr;
    }

    .order-summary {
        position: static;
    }
}

@media(max-width: 550px) {
    .cart-item {
        grid-template-columns: 90px minmax(0, 1fr);
        gap: 13px;
        padding: 12px;
    }

    .cart-item img {
        width: 90px;
        height: 100px;
    }

    .item-details h3 {
        font-size: 18px;
    }

    .item-controls {
        align-items: flex-start;
        flex-direction: column;
    }

    .footer-content {
        align-items: flex-start;
        flex-direction: column;
    }

    .footer p {
        text-align: left;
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
            <a href="dinein_cart.php" class="active">My Order</a>
            <a href="login.php" class="staff-link">Staff Portal</a>
        </div>
    </div>
</nav>

<section class="page-intro">
    <div class="container">
        <small>YOUR BELLA VISTA ORDER</small>
        <h1>Review Your Order</h1>
        <p>Check your selected dishes before completing your reservation.</p>
    </div>
</section>

<main class="cart-section">
    <div class="container">
        <div id="cartContent">
            <div class="message-box">
                Loading your order...
            </div>
        </div>
    </div>
</main>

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

<div class="toast" id="toastMessage"></div>

<script>
const API = "../bellavista_backend/api/";

let csrfToken = "";
let cartItems = [];
let toastTimer;

const cartContent = document.getElementById("cartContent");

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}

function peso(amount) {
    return "₱" + Number(amount || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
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

async function loadCsrfToken() {
    const data = await apiRequest("customer_csrf.php");

    csrfToken = data.csrf_token || "";

    if (!csrfToken) {
        throw new Error("Unable to retrieve the security token.");
    }
}

async function loadCart() {
    const data = await apiRequest("dinein_cart.php");

    cartItems = Array.isArray(data.items) ? data.items : [];

    renderCart(data);
}

function renderCart(data) {
    if (cartItems.length === 0) {
        cartContent.innerHTML = `
            <div class="empty-cart">
                <h2>Your Order Is Empty</h2>
                <p>You have not added any food to your reservation yet.</p>
                <a href="dinein_menu.php">Browse Our Menu</a>
            </div>
        `;

        return;
    }

    const itemsHTML = cartItems.map(item => {
        const image = item.image ||
            "https:

        return `
            <article class="cart-item">
                <img
                    src="${escapeHTML(image)}"
                    alt="${escapeHTML(item.item_name)}"
                    onerror="this.onerror=null;this.src='https://placehold.co/400x300/f7f3ed/78543a?text=Image+Unavailable';"
                >

                <div class="item-details">
                    <div>
                        <h3>${escapeHTML(item.item_name)}</h3>
                        <p class="item-description">
                            ${escapeHTML(item.description || "")}
                        </p>
                        <p class="item-price">${peso(item.price)} each</p>
                    </div>

                    <div class="item-controls">
                        <div class="quantity-control">
                            <button
                                type="button"
                                data-action="decrease"
                                data-id="${Number(item.id)}"
                                aria-label="Decrease quantity"
                            >−</button>

                            <span>${Number(item.quantity)}</span>

                            <button
                                type="button"
                                data-action="increase"
                                data-id="${Number(item.id)}"
                                aria-label="Increase quantity"
                            >+</button>
                        </div>

                        <span class="item-subtotal">
                            ${peso(item.subtotal)}
                        </span>

                        <button
                            type="button"
                            class="remove-button"
                            data-action="remove"
                            data-id="${Number(item.id)}"
                            aria-label="Remove ${escapeHTML(item.item_name)}"
                            title="Remove item"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M3 6h18"/>
                                <path d="M8 6V4h8v2"/>
                                <path d="M19 6l-1 14H6L5 6"/>
                                <path d="M10 11v5"/>
                                <path d="M14 11v5"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </article>
        `;
    }).join("");

    cartContent.innerHTML = `
        <div class="cart-layout">

            <div class="cart-items">
                ${itemsHTML}

                <a href="dinein_menu.php" class="continue-link">
                    ← Continue Choosing Food
                </a>
            </div>

            <aside class="order-summary">
                <h2>Order Summary</h2>

                <div class="summary-row">
                    <span>Total Items</span>
                    <strong>${Number(data.item_count || 0)}</strong>
                </div>

                <div class="summary-total">
                    <span>Food Total</span>
                    <span>${peso(data.total)}</span>
                </div>

                <a href="dinein_checkout.php" class="checkout-button">
                    PROCEED TO CHECKOUT
                </a>

                <a href="reservation.php" class="continue-link">
                    Back to Reservation
                </a>
            </aside>

        </div>
    `;

    cartContent.querySelectorAll("[data-action]").forEach(button => {
        button.addEventListener("click", () => {
            handleCartAction(
                button.dataset.action,
                Number(button.dataset.id)
            );
        });
    });
}

async function handleCartAction(action, itemId) {
    const item = cartItems.find(item => Number(item.id) === itemId);

    if (!item) {
        showToast("Cart item not found.", true);
        return;
    }

    let quantity = Number(item.quantity);

    if (action === "increase") {
        quantity++;
    } else if (action === "decrease") {
        quantity--;
    }

    if (action !== "remove" && (quantity < 1 || quantity > 99)) {
        showToast("Quantity must be between 1 and 99.", true);
        return;
    }

    const request = {
        action: action === "remove" ? "remove" : "update",
        item_id: itemId
    };

    if (action !== "remove") {
        request.quantity = quantity;
    }

    try {
        const data = await apiRequest("dinein_cart.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify(request)
        });

        showToast(data.message || "Cart updated.");

        await loadCart();

    } catch (error) {
        showToast(error.message || "Unable to update your cart.", true);
    }
}

async function initializePage() {
    document.getElementById("footerYear").textContent =
        new Date().getFullYear();

    try {
        await loadCsrfToken();
        await loadCart();

    } catch (error) {
        cartContent.innerHTML = `
            <div class="message-box error">
                ${escapeHTML(error.message || "Unable to load your order.")}
            </div>
        `;
    }
}

initializePage();
</script>

</body>
</html>
```