```php
<?php



require_once "../bellavista_backend/config/session.php";
startCustomerSession();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout | Bella Vista Dining</title>

<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: Arial, sans-serif;
    background: #fbf9f5;
    color: #44352b;
    line-height: 1.6;
}

:root {
    --brown: #513729;
    --brown-light: #78543a;
    --gold: #a47d5c;
    --cream: #f7f3ed;
    --border: #eee5da;
    --muted: #85766b;
    --white: #fffdf9;
}

.container {
    width: 90%;
    max-width: 1150px;
    margin: auto;
}


.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: var(--white);
    border-bottom: 1px solid var(--border);
}

.nav-content {
    min-height: 85px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
}

.logo h2 {
    color: var(--brown);
    font: 27px Georgia, serif;
}

.logo span {
    display: block;
    color: var(--gold);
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
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
    transition: .2s;
}

.nav-links a:hover,
.nav-links a.active {
    color: var(--gold);
}


.page-intro {
    padding: 45px 20px 40px;
    text-align: center;
    background: var(--cream);
    border-bottom: 1px solid var(--border);
}

.page-intro small {
    color: var(--gold);
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 3px;
}

.page-intro h1 {
    margin: 10px 0;
    color: var(--brown);
    font: normal clamp(32px, 5vw, 43px) Georgia, serif;
}

.page-intro p {
    color: var(--muted);
    font-size: 14px;
}


.checkout-container {
    width: 90%;
    max-width: 1150px;
    margin: 35px auto 75px;
}

.checkout-progress {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    margin-bottom: 30px;
    color: var(--muted);
    font-size: 12px;
}

.progress-step {
    display: flex;
    align-items: center;
    gap: 8px;
}

.progress-number {
    width: 27px;
    height: 27px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #e9e0d5;
    color: #806c5b;
    font-weight: bold;
}

.progress-step.active .progress-number {
    background: var(--brown);
    color: white;
}

.progress-step.active {
    color: var(--brown);
    font-weight: bold;
}

.progress-line {
    width: 45px;
    height: 1px;
    background: #d9cbbb;
}

.checkout-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 390px;
    gap: 25px;
    align-items: start;
}

.checkout-left,
.checkout-right {
    min-width: 0;
}

.panel {
    padding: 25px;
    margin-bottom: 20px;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 8px;
    box-shadow: 0 3px 12px rgba(75, 53, 35, .035);
}

.panel-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border);
}

.panel-heading h2 {
    color: var(--brown);
    font: 23px Georgia, serif;
}

.panel-heading small {
    color: var(--gold);
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1px;
}


.reservation-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 17px;
}

.info-item {
    min-width: 0;
}

.info-item.full {
    grid-column: 1 / -1;
}

.info-label {
    display: block;
    margin-bottom: 4px;
    color: var(--muted);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .7px;
}

.info-value {
    display: block;
    color: var(--brown);
    font-size: 14px;
    font-weight: bold;
    overflow-wrap: anywhere;
}

.booking-badge {
    display: inline-block;
    padding: 5px 10px;
    background: var(--cream);
    border-radius: 4px;
    color: var(--brown-light);
    font-size: 11px;
}


.food-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}

.food-item:last-child {
    border-bottom: none;
}

.food-item strong {
    color: var(--brown);
}

.food-item small {
    display: block;
    margin-top: 4px;
    color: var(--muted);
    font-size: 11px;
}

.food-total {
    display: flex;
    justify-content: space-between;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #d9cbbb;
    color: var(--brown);
    font-size: 17px;
    font-weight: bold;
}


.cost-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 11px 0;
    border-bottom: 1px solid var(--border);
    font-size: 13px;
}

.cost-row span {
    color: var(--muted);
}

.cost-row strong {
    color: var(--brown);
    text-align: right;
}

.payment-total {
    margin-top: 18px;
    padding: 19px;
    background: var(--brown);
    border-radius: 6px;
    color: white;
}

.payment-total span {
    display: block;
    color: #e4d5c6;
    font-size: 12px;
}

.payment-total strong {
    display: block;
    margin-top: 5px;
    font: 30px Georgia, serif;
}

.cost-note {
    margin-top: 15px;
    padding: 13px;
    background: var(--cream);
    border-radius: 5px;
    color: #756354;
    font-size: 11px;
    line-height: 1.7;
}


.payment-option {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px;
    margin-bottom: 10px;
    background: #fff;
    border: 1px solid #e7ded2;
    border-radius: 6px;
    cursor: pointer;
    transition: .2s;
}

.payment-option:hover {
    border-color: #b69b80;
    background: #fcfaf6;
}

.payment-option:has(input:checked) {
    border-color: var(--brown-light);
    background: #faf6f0;
}

.payment-option input {
    margin-top: 4px;
    accent-color: var(--brown);
}

.payment-option strong {
    display: block;
    margin-bottom: 3px;
    color: var(--brown);
    font-size: 13px;
}

.payment-option small {
    display: block;
    color: var(--muted);
    font-size: 11px;
    line-height: 1.5;
}


.form-group {
    margin-top: 17px;
}

.form-group label {
    display: block;
    margin-bottom: 7px;
    color: var(--brown);
    font-size: 12px;
    font-weight: bold;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px 13px;
    background: white;
    border: 1px solid #d9cbbb;
    border-radius: 5px;
    color: #44352b;
    font-family: Arial, sans-serif;
    font-size: 13px;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: var(--brown-light);
    box-shadow: 0 0 0 2px rgba(120, 84, 58, .08);
}

.form-group input[type="file"] {
    padding: 10px;
}

.field-note {
    display: block;
    margin-top: 6px;
    color: var(--muted);
    font-size: 11px;
}

.payment-instructions {
    margin-top: 15px;
    padding: 14px;
    background: var(--cream);
    border-left: 3px solid var(--gold);
    border-radius: 4px;
    color: #665544;
    font-size: 12px;
    line-height: 1.7;
}


.acknowledgment {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 20px;
    color: #756354;
    font-size: 11px;
    line-height: 1.7;
}

.acknowledgment input {
    margin-top: 4px;
    accent-color: var(--brown);
}


.submit-btn {
    width: 100%;
    padding: 15px;
    margin-top: 20px;
    background: var(--brown);
    border: 1px solid var(--brown);
    border-radius: 5px;
    color: white;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 1px;
    cursor: pointer;
    transition: .2s;
}

.submit-btn:hover {
    background: var(--brown-light);
}

.submit-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}


.message {
    display: none;
    padding: 14px 16px;
    margin-bottom: 20px;
    border-radius: 5px;
    font-size: 13px;
    line-height: 1.6;
}

.message.error {
    display: block;
    background: #fbe9e7;
    color: #a12d24;
    border: 1px solid #f0c9c4;
}

.message.success {
    display: block;
    background: #e8f3e8;
    color: #28633a;
    border: 1px solid #c9e2cb;
}

.loading {
    padding: 70px 20px;
    color: var(--muted);
    text-align: center;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 8px;
}

.hidden {
    display: none !important;
}


.receipt {
    max-width: 800px;
    margin: 0 auto;
    padding: 35px;
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 8px;
}

.receipt-header {
    padding-bottom: 25px;
    margin-bottom: 25px;
    border-bottom: 1px solid var(--border);
    text-align: center;
}

.receipt-header h2 {
    color: var(--brown);
    font: 32px Georgia, serif;
    margin-bottom: 8px;
}

.receipt-header p {
    color: var(--muted);
    font-size: 12px;
}

.receipt-section {
    margin-bottom: 25px;
}

.receipt-section h3 {
    margin-bottom: 12px;
    color: var(--brown);
    font: 20px Georgia, serif;
}

.receipt-note {
    padding: 16px;
    background: var(--cream);
    border-radius: 5px;
    color: #665544;
    font-size: 12px;
    line-height: 1.7;
}

.back-btn {
    display: inline-block;
    margin-top: 22px;
    padding: 13px 22px;
    background: var(--brown);
    border-radius: 5px;
    color: white;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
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

.footer .logo h2 {
    color: white;
    font: 27px Georgia, serif;
}

.footer .logo span {
    display: block;
    color: #c5a789;
    font-size: 10px;
    letter-spacing: 3px;
}

.footer p {
    color: #c9b9aa;
    font-size: 11px;
    line-height: 2;
    text-align: right;
}


@media(max-width: 900px) {
    .checkout-grid {
        grid-template-columns: 1fr;
    }

    .checkout-right {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        align-items: start;
    }

    .checkout-right .panel {
        margin-bottom: 0;
    }
}

@media(max-width: 650px) {
    .nav-content {
        padding: 15px 0;
        flex-direction: column;
    }

    .nav-links {
        justify-content: center;
        gap: 13px;
    }

    .checkout-container {
        width: 94%;
        margin-top: 25px;
    }

    .checkout-right {
        display: block;
    }

    .checkout-right .panel {
        margin-bottom: 20px;
    }

    .panel {
        padding: 19px;
    }

    .reservation-details {
        gap: 15px 10px;
    }

    .checkout-progress {
        font-size: 10px;
        gap: 7px;
    }

    .progress-line {
        width: 20px;
    }

    .footer-content {
        flex-direction: column;
        align-items: flex-start;
    }

    .footer p {
        text-align: left;
    }

    .receipt {
        padding: 22px;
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
            <a href="dinein_cart.php">My Order</a>
        </div>
    </div>
</nav>

<section class="page-intro">
    <div class="container">
        <small>FINAL STEP</small>
        <h1>Complete Your Booking</h1>
        <p>Review your reservation and food order before submitting.</p>
    </div>
</section>

<main class="checkout-container">

    <div id="loading" class="loading">
        Loading your checkout details...
    </div>

    <div id="checkoutContent" class="hidden">

        <div class="checkout-progress">
            <div class="progress-step">
                <span class="progress-number">1</span>
                <span>Reservation</span>
            </div>

            <div class="progress-line"></div>

            <div class="progress-step">
                <span class="progress-number">2</span>
                <span>Food Order</span>
            </div>

            <div class="progress-line"></div>

            <div class="progress-step active">
                <span class="progress-number">3</span>
                <span>Checkout</span>
            </div>
        </div>

        <div id="message" class="message"></div>

        <form id="checkoutForm" enctype="multipart/form-data">

            <div class="checkout-grid">

                <div class="checkout-left">

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Reservation Details</h2>
                            <small>YOUR BOOKING</small>
                        </div>

                        <div class="reservation-details">

                            <div class="info-item full">
                                <span class="info-label">Customer Name</span>
                                <strong class="info-value" id="customerName">-</strong>
                            </div>

                            <div class="info-item">
                                <span class="info-label">Email Address</span>
                                <strong class="info-value" id="customerEmail">-</strong>
                            </div>

                            <div class="info-item">
                                <span class="info-label">Phone Number</span>
                                <strong class="info-value" id="customerPhone">-</strong>
                            </div>

                            <div class="info-item">
                                <span class="info-label">Reservation Date</span>
                                <strong class="info-value" id="reservationDate">-</strong>
                            </div>

                            <div class="info-item">
                                <span class="info-label">Reservation Time</span>
                                <strong class="info-value" id="reservationTime">-</strong>
                            </div>

                            <div class="info-item">
                                <span class="info-label">Selected Table</span>
                                <strong class="info-value" id="tableName">-</strong>
                            </div>

                            <div class="info-item">
                                <span class="info-label">Table Type</span>
                                <strong class="info-value" id="tableType">-</strong>
                            </div>

                            <div class="info-item">
                                <span class="info-label">Number of Guests</span>
                                <strong class="info-value" id="guestCount">-</strong>
                            </div>

                            <div class="info-item">
                                <span class="info-label">Booking Type</span>
                                <strong class="info-value">
                                    <span class="booking-badge" id="bookingType">-</span>
                                </strong>
                            </div>

                        </div>
                    </section>

                    <section class="panel" id="foodPanel">
                        <div class="panel-heading">
                            <h2>Your Food Order</h2>
                            <small>ORDER SUMMARY</small>
                        </div>

                        <div id="foodItems"></div>

                        <div class="food-total">
                            <span>Food Total</span>
                            <span id="foodTotal">₱0.00</span>
                        </div>

                        <p id="minimumOrderNote" class="payment-instructions hidden"></p>
                    </section>

                </div>

                <div class="checkout-right">

                    <section class="panel">
                        <div class="panel-heading">
                            <h2>Cost Breakdown</h2>
                            <small>PAYMENT SUMMARY</small>
                        </div>

                        <div class="cost-row">
                            <span>Base Reservation Fee</span>
                            <strong id="baseFee">₱0.00</strong>
                        </div>

                        <div class="cost-row" id="extraFeeRow">
                            <span>Additional Guest Fee</span>
                            <strong id="extraFee">₱0.00</strong>
                        </div>

                        <div class="cost-row">
                            <span>Total Reservation Fee</span>
                            <strong id="reservationFee">₱0.00</strong>
                        </div>

                        <div class="cost-row" id="foodBalanceRow">
                            <span>Food Balance After Fee Credit</span>
                            <strong id="foodBalance">₱0.00</strong>
                        </div>

                        <div class="cost-row" id="depositRow">
                            <span>Food Deposit</span>
                            <strong id="foodDeposit">₱0.00</strong>
                        </div>

                        <div class="payment-total">
                            <span>Online Payment Due</span>
                            <strong id="paymentDue">₱0.00</strong>
                        </div>

                        <p class="cost-note">
                            Reservation fees are subject to staff verification.
                            Any applicable reservation fee credit will be applied
                            to your food order according to the restaurant's policy.
                        </p>
                    </section>

                    <section class="panel" id="paymentPanel">
                        <div class="panel-heading">
                            <h2>Payment Options</h2>
                            <small>SELECT PAYMENT</small>
                        </div>

                        <div id="foodPaymentOptions">

                            <label class="payment-option">
                                <input type="radio" name="payment_choice"
                                       value="online_downpayment" checked>
                                <span>
                                    <strong>Online Downpayment (30%)</strong>
                                    <small>Pay the required reservation fee and 30% of the remaining food balance.</small>
                                </span>
                            </label>

                            <label class="payment-option">
                                <input type="radio" name="payment_choice"
                                       value="online_full">
                                <span>
                                    <strong>Online Full Payment</strong>
                                    <small>Pay the reservation fee and full remaining food balance.</small>
                                </span>
                            </label>

                            <label class="payment-option">
                                <input type="radio" name="payment_choice"
                                       value="onsite_cash">
                                <span>
                                    <strong>Pay Food Balance On-site (Cash)</strong>
                                    <small>Pay your food balance after your meal.</small>
                                </span>
                            </label>

                            <label class="payment-option">
                                <input type="radio" name="payment_choice"
                                       value="onsite_card">
                                <span>
                                    <strong>Pay Food Balance On-site (Card)</strong>
                                    <small>Pay your food balance after your meal.</small>
                                </span>
                            </label>

                        </div>

                        <div id="reservationOnlyNote" class="payment-instructions hidden">
                            This is a reservation-only booking. No food order is included.
                            Any required reservation fee must be paid online.
                        </div>

                        <div id="onlinePaymentFields">

                            <div class="form-group">
                                <label for="payment_method">Online Payment Method</label>
                                <select name="payment_method" id="payment_method">
                                    <option value="GCash">GCash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                </select>
                            </div>

                            <div class="payment-instructions" id="paymentInstructions">
                                <strong>GCash Payment</strong><br>
                                Please follow the restaurant's provided GCash payment instructions.
                                Enter your payment reference number and upload your proof below.
                            </div>

                            <div class="form-group">
                                <label for="payment_reference">Payment Reference Number</label>
                                <input type="text" name="payment_reference"
                                       id="payment_reference"
                                       maxlength="100"
                                       placeholder="Enter your reference number">
                            </div>

                            <div class="form-group">
                                <label for="payment_proof">Upload Payment Proof</label>
                                <input type="file" name="payment_proof"
                                       id="payment_proof"
                                       accept=".jpg,.jpeg,.png,.pdf">
                                <small class="field-note">
                                    Accepted formats: JPG, PNG, PDF. Maximum size: 5 MB.
                                </small>
                            </div>

                        </div>

                        <label class="acknowledgment">
                            <input type="checkbox" name="policy_acknowledged"
                                   id="policy_acknowledged" value="1">
                            <span>
                                I have reviewed my reservation and order details.
                                I understand that online payments require staff verification
                                and that any remaining food balance must be settled according
                                to the selected payment option.
                            </span>
                        </label>

                        <button type="submit" class="submit-btn" id="submitBtn">
                            SUBMIT BOOKING
                        </button>

                    </section>

                </div>

            </div>

        </form>
    </div>

    <div id="receiptContainer" class="hidden"></div>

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
            © <span id="year"></span> Bella Vista Dining
        </p>
    </div>
</footer>

<script>
const API = "../bellavista_backend/api/";

let csrfToken = "";
let reservation = null;
let cart = null;

const peso = amount =>
    "₱" + Number(amount || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

const escapeHTML = value =>
    String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);

function showMessage(message, type = "error") {
    const box = document.getElementById("message");
    box.textContent = message;
    box.className = "message " + type;
    box.scrollIntoView({ behavior: "smooth", block: "center" });
}

function hideMessage() {
    const box = document.getElementById("message");
    box.textContent = "";
    box.className = "message";
}

async function getJSON(url) {
    const response = await fetch(url, {
        method: "GET",
        credentials: "include",
        cache: "no-store"
    });

    const data = await response.json();

    if (response.status === 401) {
        window.location.href = "customer_login.php";
        throw new Error("Please log in first.");
    }

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Unable to load checkout details.");
    }

    return data;
}

function calculateFees() {
    const type = String(reservation.table_type || "").toLowerCase();
    const guests = Number(reservation.guests || 0);

    let baseFee = 0;
    let extraCount = 0;
    let extraFee = 0;

    if (type === "family") {
        baseFee = 500;
    } else if (type === "vip") {
        baseFee = 2500;
        extraCount = Math.max(0, guests - 15);
        extraFee = extraCount * 300;
    }

    return {
        baseFee,
        extraCount,
        extraFee,
        totalFee: baseFee + extraFee
    };
}

function renderReservation() {
    const fullName = [
        reservation.first_name,
        reservation.middle_initial
            ? reservation.middle_initial.replace(/\.$/, "") + "."
            : "",
        reservation.last_name
    ].filter(Boolean).join(" ");

    document.getElementById("customerName").textContent =
        fullName || reservation.name || "-";

    document.getElementById("customerEmail").textContent =
        reservation.email || "-";

    document.getElementById("customerPhone").textContent =
        reservation.phone || "-";

    document.getElementById("reservationDate").textContent =
        reservation.date || "-";

    document.getElementById("reservationTime").textContent =
        reservation.time || "-";

    document.getElementById("tableName").textContent =
        reservation.table_name || "-";

    document.getElementById("tableType").textContent =
        reservation.table_type || "-";

    document.getElementById("guestCount").textContent =
        reservation.guests || "-";

    document.getElementById("bookingType").textContent =
        reservation.booking_type || "Dine-in Pre-order";
}

function renderCart() {
    const isReservationOnly =
        reservation.booking_type === "Reservation Only";

    const foodPanel = document.getElementById("foodPanel");

    if (isReservationOnly) {
        foodPanel.classList.add("hidden");
        return;
    }

    foodPanel.classList.remove("hidden");

    const itemsContainer = document.getElementById("foodItems");

    if (!cart || !Array.isArray(cart.items) || cart.items.length === 0) {
        throw new Error("Your food order is empty. Please return to the food menu.");
    }

    itemsContainer.innerHTML = cart.items.map(item => `
        <div class="food-item">
            <div>
                <strong>${escapeHTML(item.item_name)}</strong>
                <small>
                    ${Number(item.quantity)} × ${peso(item.price)}
                </small>
            </div>
            <strong>${peso(item.subtotal)}</strong>
        </div>
    `).join("");

    document.getElementById("foodTotal").textContent = peso(cart.total);
}

function updatePaymentDisplay() {
    const isReservationOnly =
        reservation.booking_type === "Reservation Only";

    const fees = calculateFees();
    const foodTotal = isReservationOnly ? 0 : Number(cart.total || 0);

    const projectedCredit = Math.min(fees.totalFee, foodTotal);
    const foodBalance = Math.max(0, foodTotal - projectedCredit);

    const choice = isReservationOnly
        ? "reservation_only"
        : document.querySelector('input[name="payment_choice"]:checked')?.value;

    let foodDeposit = 0;

    if (choice === "online_downpayment") {
        foodDeposit = foodBalance * 0.30;
    } else if (choice === "online_full") {
        foodDeposit = foodBalance;
    }

    const feeDue = fees.totalFee;
    const onlineDue = feeDue + foodDeposit;

    document.getElementById("baseFee").textContent = peso(fees.baseFee);
    document.getElementById("extraFee").textContent = peso(fees.extraFee);
    document.getElementById("reservationFee").textContent = peso(fees.totalFee);
    document.getElementById("foodBalance").textContent = peso(foodBalance);
    document.getElementById("foodDeposit").textContent = peso(foodDeposit);
    document.getElementById("paymentDue").textContent = peso(onlineDue);

    document.getElementById("extraFeeRow").classList.toggle(
        "hidden",
        fees.extraFee <= 0
    );

    document.getElementById("foodBalanceRow").classList.toggle(
        "hidden",
        isReservationOnly
    );

    document.getElementById("depositRow").classList.toggle(
        "hidden",
        isReservationOnly
    );

    document.getElementById("foodPaymentOptions").classList.toggle(
        "hidden",
        isReservationOnly
    );

    document.getElementById("reservationOnlyNote").classList.toggle(
        "hidden",
        !isReservationOnly
    );

    document.getElementById("onlinePaymentFields").classList.toggle(
        "hidden",
        onlineDue <= 0
    );

    document.getElementById("minimumOrderNote").classList.toggle(
        "hidden",
        isReservationOnly ||
        String(reservation.table_type).toLowerCase() !== "standard"
    );

    if (!isReservationOnly &&
        String(reservation.table_type).toLowerCase() === "standard") {
        document.getElementById("minimumOrderNote").textContent =
            "Standard tables require a minimum food order of ₱1,000.";
    }

    document.getElementById("payment_reference").required = onlineDue > 0;
    document.getElementById("payment_proof").required = onlineDue > 0;
    document.getElementById("payment_method").required = onlineDue > 0;
}

function renderReceipt(receipt) {
    const container = document.getElementById("receiptContainer");

    const foodItems = receipt.has_food_order
        ? (receipt.items || []).map(item => `
            <div class="cost-row">
                <span>
                    ${escapeHTML(item.name)}
                    × ${Number(item.quantity)}
                </span>
                <strong>${peso(item.subtotal)}</strong>
            </div>
        `).join("")
        : `<p>No food order was included in this booking.</p>`;

    container.innerHTML = `
        <div class="receipt">
            <div class="receipt-header">
                <h2>Booking Submitted!</h2>
                <p>Your booking has been received by Bella Vista Dining.</p>
                <p>Receipt date: ${escapeHTML(receipt.receipt_date)}</p>
            </div>

            <div class="receipt-section">
                <h3>Booking Information</h3>
                <div class="cost-row">
                    <span>Reservation Number</span>
                    <strong>#${escapeHTML(receipt.reservation_id)}</strong>
                </div>
                ${receipt.order_id ? `
                    <div class="cost-row">
                        <span>Food Order Number</span>
                        <strong>#${escapeHTML(receipt.order_id)}</strong>
                    </div>
                ` : ""}
                <div class="cost-row">
                    <span>Booking Type</span>
                    <strong>${escapeHTML(receipt.booking_type)}</strong>
                </div>
                <div class="cost-row">
                    <span>Customer</span>
                    <strong>${escapeHTML(receipt.customer_name)}</strong>
                </div>
                <div class="cost-row">
                    <span>Date</span>
                    <strong>${escapeHTML(receipt.date)}</strong>
                </div>
                <div class="cost-row">
                    <span>Time</span>
                    <strong>${escapeHTML(receipt.time)}</strong>
                </div>
                <div class="cost-row">
                    <span>Table</span>
                    <strong>${escapeHTML(receipt.table)} (${escapeHTML(receipt.table_type)})</strong>
                </div>
                <div class="cost-row">
                    <span>Guests</span>
                    <strong>${escapeHTML(receipt.guests)}</strong>
                </div>
            </div>

            <div class="receipt-section">
                <h3>Food Order</h3>
                ${foodItems}
                ${receipt.has_food_order ? `
                    <div class="cost-row">
                        <span>Food Total</span>
                        <strong>${peso(receipt.food_total)}</strong>
                    </div>
                ` : ""}
            </div>

            <div class="receipt-section">
                <h3>Payment Summary</h3>
                <div class="cost-row">
                    <span>Reservation Fee</span>
                    <strong>${peso(receipt.reservation_fee)}</strong>
                </div>
                <div class="cost-row">
                    <span>Food Deposit</span>
                    <strong>${peso(receipt.food_deposit)}</strong>
                </div>
                <div class="cost-row">
                    <span>Online Payment Submitted</span>
                    <strong>${peso(receipt.combined_amount)}</strong>
                </div>
                <div class="cost-row">
                    <span>Payment Method</span>
                    <strong>${escapeHTML(receipt.payment_method)}</strong>
                </div>
                <div class="cost-row">
                    <span>Payment Verification</span>
                    <strong>${escapeHTML(receipt.verification)}</strong>
                </div>
                <div class="cost-row">
                    <span>Reservation Fee Verification</span>
                    <strong>${escapeHTML(receipt.reservation_verification)}</strong>
                </div>
                ${receipt.payment_reference ? `
                    <div class="cost-row">
                        <span>Payment Reference</span>
                        <strong>${escapeHTML(receipt.payment_reference)}</strong>
                    </div>
                ` : ""}
                <div class="cost-row">
                    <span>Remaining Food Balance</span>
                    <strong>${peso(receipt.food_balance)}</strong>
                </div>
            </div>

            <div class="receipt-note">
                <strong>Important Reminder</strong><br>
                Your reservation and any submitted payment proof are subject to staff
                verification. Please keep your reservation number for reference.
                ${receipt.food_balance > 0
                    ? " Any remaining food balance must be settled according to your selected payment option."
                    : ""}
            </div>

            <a href="landing.php" class="back-btn">RETURN TO HOME</a>
        </div>
    `;

    document.getElementById("checkoutContent").classList.add("hidden");
    container.classList.remove("hidden");
    window.scrollTo({ top: 0, behavior: "smooth" });
}

async function loadCheckout() {
    try {
        const csrfData = await getJSON(API + "customer_csrf.php");
        csrfToken = csrfData.csrf_token;

        const draftData = await getJSON(API + "customer_reservation_draft.php");
        reservation = draftData.reservation || draftData;

        if (!reservation || !reservation.table_id) {
            throw new Error("Your reservation details could not be loaded. Please start again.");
        }

        const isReservationOnly =
            reservation.booking_type === "Reservation Only";

        if (!isReservationOnly) {
            const cartData = await getJSON(API + "dinein_cart.php");
            cart = cartData;
        } else {
            cart = { items: [], total: 0 };
        }

        renderReservation();
        renderCart();
        updatePaymentDisplay();

        document.getElementById("loading").classList.add("hidden");
        document.getElementById("checkoutContent").classList.remove("hidden");

    } catch (error) {
        document.getElementById("loading").textContent = error.message;
    }
}

document.querySelectorAll('input[name="payment_choice"]').forEach(input => {
    input.addEventListener("change", updatePaymentDisplay);
});

document.getElementById("payment_method").addEventListener("change", function () {
    const instructions = document.getElementById("paymentInstructions");

    if (this.value === "GCash") {
        instructions.innerHTML = `
            <strong>GCash Payment</strong><br>
            Please follow the restaurant's provided GCash payment instructions.
            Enter your payment reference number and upload your proof below.
        `;
    } else {
        instructions.innerHTML = `
            <strong>Bank Transfer</strong><br>
            Please follow the restaurant's provided bank transfer instructions.
            Enter your payment reference number and upload your proof below.
        `;
    }
});

document.getElementById("checkoutForm").addEventListener("submit", async function (event) {
    event.preventDefault();
    hideMessage();

    const form = this;
    const submitButton = document.getElementById("submitBtn");

    if (!document.getElementById("policy_acknowledged").checked) {
        showMessage("Please acknowledge the payment policy before submitting.");
        return;
    }

    const fees = calculateFees();
    const isReservationOnly =
        reservation.booking_type === "Reservation Only";

    const foodTotal = isReservationOnly ? 0 : Number(cart.total || 0);
    const foodBalance = Math.max(
        0,
        foodTotal - Math.min(fees.totalFee, foodTotal)
    );

    const choice = isReservationOnly
        ? "reservation_only"
        : document.querySelector('input[name="payment_choice"]:checked')?.value;

    let foodDeposit = 0;

    if (choice === "online_downpayment") {
        foodDeposit = foodBalance * 0.30;
    } else if (choice === "online_full") {
        foodDeposit = foodBalance;
    }

    const onlineDue = fees.totalFee + foodDeposit;

    if (onlineDue > 0) {
        if (!document.getElementById("payment_reference").value.trim()) {
            showMessage("Please enter your payment reference number.");
            return;
        }

        if (!document.getElementById("payment_proof").files.length) {
            showMessage("Please upload your payment proof.");
            return;
        }
    }

    const formData = new FormData(form);

    if (isReservationOnly) {
        formData.set("policy_acknowledged", "1");
    }

    submitButton.disabled = true;
    submitButton.textContent = "SUBMITTING BOOKING...";

    try {
        const response = await fetch(API + "customer_submit_booking.php", {
            method: "POST",
            credentials: "include",
            headers: {
                "X-CSRF-TOKEN": csrfToken
            },
            body: formData
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to submit your booking.");
        }

        renderReceipt(data.receipt);

    } catch (error) {
        showMessage(error.message);
        submitButton.disabled = false;
        submitButton.textContent = "SUBMIT BOOKING";
    }
});

document.getElementById("year").textContent = new Date().getFullYear();

loadCheckout();
</script>

</body>
</html>
```