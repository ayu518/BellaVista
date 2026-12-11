
<?php
require_once "../bellavista_backend/config/session.php";

startCustomerSession();

if (
    !isset($_SESSION["customer_id"]) ||
    (int) $_SESSION["customer_id"] <= 0
) {
    header("Location: customer_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Reservations | Bella Vista Dining</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    background: #f7f5f0;
    color: #44362d;
    font-family: Arial, sans-serif;
    line-height: 1.6;
}

a { text-decoration: none; }

.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: #fffdf9;
    border-bottom: 1px solid #eee5da;
    box-shadow: 0 2px 12px rgba(50,35,20,.04);
}

.container {
    width: 90%;
    max-width: 1180px;
    margin: 0 auto;
}

.nav-content {
    min-height: 88px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
}

.logo { flex-shrink: 0; }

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
.nav-links button:hover { color: #a4774e; }

.nav-links a.active { color: #a4774e; }

.nav-links .logout-button {
    padding: 10px 17px;
    background: #513729;
    color: white;
    border-radius: 5px;
    border: none;
    cursor: pointer;
    font-family: inherit;
}

.nav-links .logout-button:hover {
    background: #805b40;
    color: white;
}

.hero {
    padding: 58px 20px;
    background:
        linear-gradient(110deg,rgba(40,27,19,.88),rgba(72,48,31,.68)),
        url("https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=2000&q=85")
        center/cover;
    color: white;
    text-align: center;
}

.hero .eyebrow {
    margin: 0 0 9px;
    color: #e1c9ad;
    font-size: 10px;
    letter-spacing: 4px;
}

.hero h1 {
    margin: 0;
    font: normal 43px Georgia,serif;
}

.hero p:last-child {
    margin: 12px 0 0;
    color: #f0e8df;
    font-size: 13px;
}

.main {
    width: 92%;
    max-width: 1100px;
    margin: 42px auto 75px;
}

.intro {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 20px;
    margin-bottom: 25px;
}

.intro h2 {
    margin: 0;
    color: #513729;
    font: normal 30px Georgia,serif;
}

.intro p {
    margin: 5px 0 0;
    color: #8b7767;
    font-size: 13px;
}

.welcome {
    color: #8b7767;
    font-size: 12px;
}

.notice {
    margin-bottom: 20px;
    padding: 13px 16px;
    border-radius: 6px;
    font-size: 13px;
    line-height: 1.7;
}

.notice.success {
    border: 1px solid #d5e4d0;
    background: #eaf2e7;
    color: #385a35;
}

.notice.error {
    border: 1px solid #e8c9c2;
    background: #f8e9e5;
    color: #8a4035;
}

.toolbar {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
    padding: 15px;
    border: 1px solid #e9dfd2;
    border-radius: 8px;
    background: #fffdf9;
}

.search-wrap { flex: 1; }

.toolbar input,
.toolbar select {
    height: 42px;
    border: 1px solid #e4d8ca;
    border-radius: 5px;
    background: white;
    color: #493a32;
    font: 13px Arial,sans-serif;
}

.toolbar input {
    width: 100%;
    padding: 10px 13px;
}

.toolbar select {
    width: 220px;
    padding: 10px 12px;
}

.list-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 0 2px 12px;
}

.list-heading h3 {
    margin: 0;
    color: #513729;
    font: normal 19px Georgia,serif;
}

.list-heading span {
    color: #9a8777;
    font-size: 11px;
}

.reservation-card {
    margin-bottom: 13px;
    border: 1px solid #e8dfd5;
    border-radius: 8px;
    background: #fffdf9;
    box-shadow: 0 3px 12px rgba(67,48,34,.035);
    overflow: hidden;
}

.reservation-card[hidden] { display: none; }

.reservation-summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 18px 21px;
    cursor: pointer;
    list-style: none;
}

.reservation-summary::-webkit-details-marker { display: none; }

.card-main {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
}

.date-tile {
    width: 55px;
    min-width: 55px;
    padding: 7px 4px;
    border-radius: 6px;
    background: #f3ece3;
    text-align: center;
}

.date-tile strong {
    display: block;
    color: #513729;
    font: normal 21px Georgia,serif;
    line-height: 1.2;
}

.date-tile span {
    display: block;
    color: #987b62;
    font-size: 9px;
    font-weight: bold;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.card-title { min-width: 0; }

.card-title h3 {
    margin: 0 0 3px;
    color: #513729;
    font: normal 19px Georgia,serif;
}

.card-title p {
    margin: 0;
    color: #8b7767;
    font-size: 11px;
}

.card-side {
    display: flex;
    align-items: center;
    gap: 13px;
}

.status {
    display: inline-block;
    padding: 5px 11px;
    border-radius: 20px;
    background: #f2e9df;
    color: #78543a;
    font-size: 10px;
    font-weight: bold;
    white-space: nowrap;
}

.status.confirmed,
.status.completed,
.status.refunded {
    background: #e8f1e5;
    color: #42633d;
}

.status.cancelled,
.status.rejected,
.status.not-eligible {
    background: #f8e9e5;
    color: #8a4035;
}

.status.pending,
.status.processing,
.status.seated,
.status.eligible {
    background: #f9efd9;
    color: #87652d;
}

.status.not-applicable {
    background: #eeeae5;
    color: #786b60;
}

.expand-icon {
    color: #a1846b;
    font-size: 18px;
}

.reservation-content {
    padding: 0 21px 21px;
    border-top: 1px solid #eee5da;
}

.section-label {
    margin: 19px 0 10px;
    color: #a1846b;
    font-size: 9px;
    font-weight: bold;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.details {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 10px;
}

.detail {
    min-width: 0;
    padding: 12px 13px;
    border: 1px solid #f0e9e0;
    border-radius: 6px;
    background: #faf8f3;
}

.detail small,
.payment-box small {
    display: block;
    margin-bottom: 4px;
    color: #8b7767;
    font-size: 10px;
}

.detail strong {
    display: block;
    color: #493a32;
    font-size: 12px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.payment-details {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 10px;
}

.payment-box {
    padding: 14px;
    border: 1px solid #e9dfd2;
    border-radius: 6px;
    background: #faf8f3;
}

.payment-box strong {
    display: block;
    color: #513729;
    font-size: 17px;
}

.payment-box p {
    margin: 4px 0 0;
    color: #8b7767;
    font-size: 10px;
    line-height: 1.6;
}

.payment-box.refund {
    border-color: #d5e4d0;
    background: #f1f6ef;
}

.payment-box.refund strong { color: #42633d; }

.refund-note {
    margin-top: 12px;
    padding: 12px 14px;
    border-left: 3px solid #a1846b;
    background: #f7f1e9;
    color: #6e5848;
    font-size: 11px;
    line-height: 1.7;
}

.refund-note.success {
    border-left-color: #72936b;
    background: #eef5eb;
    color: #42633d;
}

.refund-note.warning {
    border-left-color: #c28c45;
    background: #fbf3e4;
    color: #87652d;
}

.refund-status-panel {
    margin-top: 14px;
    padding: 16px;
    border: 1px solid #e9dfd2;
    border-radius: 7px;
    background: #faf8f3;
}

.refund-status-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 9px;
}

.refund-status-heading strong {
    color: #513729;
    font-size: 13px;
}

.refund-status-panel p {
    margin: 5px 0;
    color: #78675a;
    font-size: 11px;
    line-height: 1.7;
}

.refund-status-panel .refund-amount {
    margin: 8px 0;
    color: #42633d;
    font-size: 22px;
    font-weight: bold;
}

.cancel-section {
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid #eee5da;
}

.cancel-section p {
    margin: 0 0 11px;
    color: #8b7767;
    font-size: 11px;
    line-height: 1.7;
}

.cancel-section .cancellation-warning {
    color: #a34a35;
    font-weight: bold;
}

.cancel-button {
    padding: 10px 16px;
    border: 0;
    border-radius: 5px;
    background: #78543a;
    color: white;
    font-size: 11px;
    font-weight: bold;
    cursor: pointer;
}

.cancel-button:hover { background: #513729; }

.cancel-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.empty,
.no-results {
    padding: 45px 22px;
    border: 1px solid #e9dfd2;
    border-radius: 8px;
    background: #fffdf9;
    text-align: center;
}

.empty h3 {
    margin: 0;
    color: #513729;
    font: normal 25px Georgia,serif;
}

.empty p,
.no-results {
    color: #8b7767;
    font-size: 12px;
}

.empty p { margin: 10px 0 20px; }

.button {
    display: inline-block;
    padding: 11px 19px;
    border-radius: 5px;
    background: #78543a;
    color: white;
    font-size: 11px;
    font-weight: bold;
}

.no-results { display: none; }

.loading {
    padding: 40px;
    color: #8b7767;
    text-align: center;
}

.footer {
    padding: 28px 15px;
    background: #30231c;
    color: #eee2d4;
    text-align: center;
    font-size: 11px;
    line-height: 1.9;
}

.modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 3000;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(35,25,18,.65);
}

.modal-box {
    width: 100%;
    max-width: 390px;
    padding: 32px 27px;
    border: 1px solid #e9dfd2;
    border-radius: 9px;
    background: #fffdf9;
    text-align: center;
}

.modal-box h2 {
    margin: 0 0 10px;
    color: #513729;
    font: normal 27px Georgia,serif;
}

.modal-box p {
    margin: 0 0 22px;
    color: #877667;
    font-size: 12px;
    line-height: 1.8;
}

.modal-buttons {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.modal-buttons button {
    min-height: 39px;
    padding: 9px 17px;
    border: 1px solid #513729;
    border-radius: 5px;
    font-size: 11px;
    font-weight: bold;
    cursor: pointer;
}

.modal-cancel {
    background: transparent;
    color: #513729;
}

.modal-confirm {
    background: #513729;
    color: white;
}

@media(max-width:900px) {
    .nav-content {
        padding: 15px 0;
        flex-direction: column;
        gap: 15px;
    }

    .nav-links {
        justify-content: center;
        gap: 15px 20px;
    }
}

@media(max-width:760px) {
    .intro {
        align-items: flex-start;
        flex-direction: column;
        gap: 5px;
    }

    .details { grid-template-columns: repeat(2,minmax(0,1fr)); }
}

@media(max-width:560px) {
    .hero { padding: 43px 15px; }
    .hero h1 { font-size: 32px; }

    .main { margin: 30px auto 50px; }
    .intro h2 { font-size: 26px; }

    .toolbar {
        align-items: stretch;
        flex-direction: column;
        padding: 12px;
    }

    .toolbar select { width: 100%; }

    .reservation-summary { padding: 14px; }
    .reservation-content { padding: 0 14px 16px; }

    .card-main { gap: 10px; }

    .date-tile {
        width: 46px;
        min-width: 46px;
    }

    .date-tile strong { font-size: 18px; }
    .card-title h3 { font-size: 16px; }
    .card-title p { font-size: 10px; }
    .card-side { gap: 6px; }

    .status {
        padding: 5px 8px;
        font-size: 9px;
    }

    .details,
    .payment-details {
        grid-template-columns: 1fr;
    }

    .modal-buttons { flex-direction: column; }

    .refund-status-heading {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media(max-width:450px) {
    .nav-links { gap: 12px; }

    .nav-links a,
    .nav-links button {
        font-size: 12px;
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
            <a href="reservation.php">Reserve</a>
            <a href="tables.php">Our Tables</a>
            <a href="my_reservations.php" class="active">My Reservations</a>
            <a href="my_account.php">My Account</a>

            <button type="button" class="logout-button" id="logoutButton">
                Log Out
            </button>
        </div>

    </div>
</nav>

<section class="hero">
    <p class="eyebrow">BELLA VISTA · FARM · TABLE · SOUL</p>
    <h1>My Reservations</h1>
    <p>Your upcoming dining plans, all in one place.</p>
</section>

<main class="main">

    <div class="intro">
        <div>
            <h2>Your Reservations</h2>
            <p>View your booking details, payment information, and refund updates.</p>
        </div>

        <div class="welcome" id="welcomeMessage">Welcome!</div>
    </div>

    <div id="notice"></div>

    <div id="reservationArea">
        <div class="loading">Loading your reservations...</div>
    </div>

</main>

<div class="modal" id="logoutModal">
    <div class="modal-box">
        <h2>Log Out?</h2>
        <p>Are you sure you want to log out of your Bella Vista account?</p>

        <div class="modal-buttons">
            <button type="button" class="modal-cancel" id="cancelLogout">
                Cancel
            </button>

            <button type="button" class="modal-confirm" id="confirmLogout">
                Yes, Log Out
            </button>
        </div>
    </div>
</div>

<div class="modal" id="cancelModal">
    <div class="modal-box">
        <h2>Cancel Reservation?</h2>
        <p id="cancelMessage">
            Are you sure you want to cancel this reservation?
        </p>

        <div class="modal-buttons">
            <button type="button" class="modal-cancel" id="keepReservation">
                Keep Reservation
            </button>

            <button type="button" class="modal-confirm" id="confirmCancel">
                Confirm Cancellation
            </button>
        </div>
    </div>
</div>

<footer class="footer">
    Bella Vista Dining · FARM · TABLE · SOUL<br>
    Tuesday–Sunday · 10:00 AM–10:00 PM · Closed Mondays<br>
    © <span id="year"></span> Bella Vista Dining. All Rights Reserved.
</footer>

<script>
const API = "../bellavista_backend/api/";

let csrfToken = "";
let selectedReservationId = null;

const area = document.getElementById("reservationArea");
const notice = document.getElementById("notice");

const peso = amount =>
    "₱" + Number(amount || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

function showNotice(message, type = "success") {
    notice.innerHTML = `
        <div class="notice ${type}">
            ${escapeHTML(message)}
        </div>
    `;

    window.scrollTo({top: 0, behavior: "smooth"});
}

function formatDate(value) {
    if (!value) return "Not available";

    const date = new Date(value + "T00:00:00");

    if (Number.isNaN(date.getTime())) return "Not available";

    return date.toLocaleDateString("en-PH", {
        year: "numeric",
        month: "long",
        day: "2-digit"
    });
}

function formatDateTime(value) {
    if (!value) return "";

    const date = new Date(String(value).replace(" ", "T"));

    if (Number.isNaN(date.getTime())) return "";

    return date.toLocaleString("en-PH", {
        year: "numeric",
        month: "long",
        day: "2-digit",
        hour: "2-digit",
        minute: "2-digit"
    });
}

function formatTime(value) {
    const parts = String(value || "").split(":");

    if (parts.length < 2) return "Not available";

    const date = new Date();

    date.setHours(Number(parts[0]), Number(parts[1]), 0, 0);

    return date.toLocaleTimeString("en-PH", {
        hour: "2-digit",
        minute: "2-digit",
        hour12: true
    });
}

function statusClass(value) {
    return String(value || "")
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, "-")
        .replace(/^-|-$/g, "");
}

function detail(label, value) {
    return `
        <div class="detail">
            <small>${escapeHTML(label)}</small>
            <strong>${escapeHTML(value)}</strong>
        </div>
    `;
}

function paymentBox(label, amount, lines = [], refund = false) {
    return `
        <div class="payment-box ${refund ? "refund" : ""}">
            <small>${escapeHTML(label)}</small>
            <strong>${peso(amount)}</strong>
            ${lines.filter(Boolean).map(line => `
                <p>${escapeHTML(line)}</p>
            `).join("")}
        </div>
    `;
}

async function getCsrfToken() {
    const response = await fetch(API + "customer_csrf.php", {
        credentials: "include"
    });

    const data = await response.json();

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Unable to obtain security token.");
    }

    csrfToken = data.csrf_token;
}

async function loadReservations() {
    try {
        await getCsrfToken();

        const response = await fetch(API + "customer_my_reservations.php", {
            credentials: "include"
        });

        const data = await response.json();

        if (response.status === 401) {
            window.location.href = "customer_login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to load reservations.");
        }

        const customer = data.data || {};

        document.getElementById("welcomeMessage").textContent =
            "Welcome, " + (customer.customer_name || "Customer") + "!";

        renderReservations(customer.reservations || []);

    } catch (error) {
        area.innerHTML = `
            <div class="empty">
                <h3>Unable to Load Reservations</h3>
                <p>${escapeHTML(error.message)}</p>
                <button class="cancel-button" onclick="loadReservations()">
                    Try Again
                </button>
            </div>
        `;
    }
}

function renderReservations(reservations) {
    if (!reservations.length) {
        area.innerHTML = `
            <div class="empty">
                <h3>No Reservations Yet</h3>
                <p>Your account does not have any linked reservations yet. Start by booking a table with us.</p>
                <a href="reservation.php" class="button">Make a Reservation</a>
            </div>
        `;
        return;
    }

    area.innerHTML = `
        <div class="toolbar">
            <div class="search-wrap">
                <input
                    type="search"
                    id="reservationSearch"
                    placeholder="Search by reservation number, date, or table..."
                    aria-label="Search reservations"
                >
            </div>

            <select id="reservationFilter" aria-label="Filter reservations">
                <option value="active" selected>Pending &amp; Confirmed</option>
                <option value="Pending">Pending</option>
                <option value="Confirmed">Confirmed</option>
                <option value="Cancelled">Cancelled</option>
                <option value="Seated">Seated</option>
                <option value="Completed">Completed</option>
                <option value="No-show">No-show</option>
            </select>
        </div>

        <div class="list-heading">
            <h3 id="listHeading">Pending &amp; Confirmed Reservations</h3>
            <span>Select a reservation to view its details</span>
        </div>

        <div id="reservationList">
            ${reservations.map(renderReservation).join("")}
        </div>

        <div class="no-results" id="noResults">
            No reservations match your search or selected filter.
        </div>
    `;

    setupFilters();
}

function renderReservation(r) {
    const status = r.status || "Unknown";

    const foodRefundStatus = r.food_refund_status || "Not Applicable";
    const feeRefundStatus = r.reservation_fee_refund_status || "Not Applicable";

    const reservationFee = Number(r.reservation_fee || 0);
    const feePaid = Number(r.reservation_fee_paid_amount || 0);
    const feeRefundAmount = Number(r.reservation_fee_refund_amount || 0);

    const foodTotal = Number(r.food_total || 0);
    const foodPaid = Number(r.food_amount_paid || 0);
    const foodRefundAmount = Number(r.food_refund_amount || 0);

    const tableName = r.table_name || "Not available";
    const tableType = r.table_type || "N/A";

    const within24Hours = Boolean(r.within_24_hours);

    const searchText = [
        "reservation",
        r.id,
        r.reservation_date,
        tableName,
        tableType,
        status
    ].join(" ").toLowerCase();

    // FOOD REFUND INFORMATION

    let foodRefundNote = "";

    if (foodRefundStatus === "Pending") {
        foodRefundNote = `
            <div class="refund-note success">
                Your food payment refund is eligible and is awaiting staff processing.
                Your reservation fee refund is handled separately.
            </div>
        `;
    } else if (foodRefundStatus === "Processing") {
        foodRefundNote = `
            <div class="refund-note warning">
                Your food refund is currently being processed by Bella Vista Dining staff.
            </div>
        `;
    } else if (foodRefundStatus === "Refunded") {
        foodRefundNote = `
            <div class="refund-note success">
                Your food payment refund has been marked as completed by Bella Vista Dining staff.
            </div>
        `;
    }

    // RESERVATION FEE REFUND INFORMATION

    let feeRefundPanel = "";

    if (status === "Cancelled") {

        let feeRefundMessage = "";
        let feeRefundClass = "";

        if (feeRefundStatus === "Eligible") {
            feeRefundMessage =
                "Your paid reservation fee is eligible for a refund because you cancelled at least 24 hours before your reservation. It is separate from your food payment refund and is awaiting staff processing.";
            feeRefundClass = "success";

        } else if (feeRefundStatus === "Processing") {
            feeRefundMessage =
                "Your reservation fee refund is currently being processed by Bella Vista Dining staff.";

        } else if (feeRefundStatus === "Refunded") {
            feeRefundMessage =
                "Your reservation fee refund has been completed by Bella Vista Dining staff. The amount shown below has been marked as refunded.";
            feeRefundClass = "success";

        } else if (feeRefundStatus === "Not Eligible" ||
                   r.cancellation_fee_status === "Non-Refundable") {
            feeRefundMessage =
                "Your reservation fee is non-refundable because you cancelled less than 24 hours before your reservation.";
            feeRefundClass = "warning";

        } else if (r.cancellation_fee_status === "Unpaid - No Refund Due") {
            feeRefundMessage =
                "No reservation fee refund is due because the reservation fee was not paid.";

        } else if (r.cancellation_fee_status === "No Fee") {
            feeRefundMessage =
                "No reservation fee was charged for this reservation.";
        }

        if (feeRefundMessage) {
            const feeRefundDate = feeRefundStatus === "Refunded"
                ? formatDateTime(r.reservation_fee_refunded_at)
                : "";

            const processingDate = formatDateTime(
                r.reservation_fee_refund_started_at
            );

            feeRefundPanel = `
                <div class="refund-status-panel">
                    <div class="refund-status-heading">
                        <strong>Reservation Fee Refund</strong>
                        <span class="status ${statusClass(feeRefundStatus)}">
                            ${escapeHTML(feeRefundStatus)}
                        </span>
                    </div>

                    <div class="refund-amount">
                        ${peso(feeRefundAmount)}
                    </div>

                    <p>
                        Reservation fee paid:
                        <strong>${peso(feePaid)}</strong>
                    </p>

                    <p>
                        ${escapeHTML(feeRefundMessage)}
                    </p>

                    ${processingDate ? `
                        <p>
                            Refund processing started:
                            <strong>${escapeHTML(processingDate)}</strong>
                        </p>
                    ` : ""}

                    ${feeRefundDate ? `
                        <p>
                            Refund completed:
                            <strong>${escapeHTML(feeRefundDate)}</strong>
                        </p>
                    ` : ""}
                </div>
            `;
        }
    }

    // RESERVATION FEE DESCRIPTION

    let reservationFeeDescription = "";

    if (status === "Cancelled") {
        if (r.cancellation_fee_status === "Refundable") {
            reservationFeeDescription = "Eligible for refund";
        } else if (r.cancellation_fee_status === "Non-Refundable") {
            reservationFeeDescription = "Non-refundable: cancelled less than 24 hours before booking";
        } else if (r.cancellation_fee_status === "Unpaid - No Refund Due") {
            reservationFeeDescription = "No fee was paid";
        } else if (r.cancellation_fee_status === "No Fee") {
            reservationFeeDescription = "No reservation fee charged";
        } else {
            reservationFeeDescription = r.cancellation_fee_status || "See refund information";
        }
    } else if (r.can_cancel && within24Hours) {
        reservationFeeDescription = "Non-refundable if cancelled now";
    } else if (r.can_cancel) {
        reservationFeeDescription = "Eligible for refund if cancelled now";
    } else {
        reservationFeeDescription = "Subject to cancellation policy";
    }

    // CANCELLATION BUTTON

    let cancelSection = "";

    if (r.can_cancel) {
        let warning = "";

        if (foodPaid > 0) {
            warning += `
                <p>
                    If you cancel, your food payment of ${peso(foodPaid)}
                    will be eligible for a refund and submitted for staff processing.
                </p>
            `;
        }

        if (within24Hours) {
            warning += `
                <p class="cancellation-warning">
                    Your reservation is within 24 hours of its scheduled time.
                    Any reservation fee already paid will not be refunded.
                </p>
            `;
        } else {
            warning += `
                <p>
                    Your reservation is at least 24 hours away.
                    Any reservation fee already paid will also be eligible for a refund.
                </p>
            `;
        }

        cancelSection = `
            <div class="cancel-section">
                ${warning}

                <button
                    type="button"
                    class="cancel-button"
                    onclick="openCancelModal(${Number(r.id)}, ${within24Hours}, ${foodPaid}, ${feePaid})"
                >
                    Cancel Reservation
                </button>
            </div>
        `;

    } else if (["Pending", "Confirmed"].includes(status)) {
        cancelSection = `
            <div class="cancel-section">
                <p>This reservation has already passed and can no longer be cancelled.</p>
            </div>
        `;
    }

    const foodRefundedAt = r.food_refunded_at
        ? "Refunded on: " + formatDateTime(r.food_refunded_at)
        : "";

    const date = new Date(r.reservation_date + "T00:00:00");

    return `
        <details
            class="reservation-card"
            data-status="${escapeHTML(status)}"
            data-search="${escapeHTML(searchText)}"
        >
            <summary class="reservation-summary">
                <div class="card-main">
                    <div class="date-tile">
                        <strong>${date.getDate()}</strong>
                        <span>${date.toLocaleDateString("en-PH", {month:"short"})}</span>
                    </div>

                    <div class="card-title">
                        <h3>Reservation #${escapeHTML(r.id)}</h3>
                        <p>
                            ${formatDate(r.reservation_date)}
                            · ${formatTime(r.reservation_time)}
                            · ${escapeHTML(tableName)}
                        </p>
                    </div>
                </div>

                <div class="card-side">
                    <span class="status ${statusClass(status)}">
                        ${escapeHTML(status)}
                    </span>
                    <span class="expand-icon">⌄</span>
                </div>
            </summary>

            <div class="reservation-content">

                <p class="section-label">Reservation Details</p>

                <div class="details">
                    ${detail("Reservation Date", formatDate(r.reservation_date))}
                    ${detail("Reservation Time", formatTime(r.reservation_time))}
                    ${detail("Table", tableName + " (" + tableType + ")")}
                    ${detail("Number of Guests", r.guest_count)}
                    ${detail("Booking Type", r.booking_type || "Not available")}
                    ${detail("Reservation Status", status)}
                </div>

                <p class="section-label">Payment &amp; Refund Information</p>

                <div class="payment-details">
                    ${paymentBox(
                        "Reservation Fee",
                        reservationFee,
                        [
                            "Paid: " + peso(feePaid),
                            "Payment status: " + (r.reservation_fee_payment_status || "Not Required"),
                            reservationFeeDescription
                        ]
                    )}

                    ${paymentBox(
                        "Total Food Order",
                        foodTotal,
                        [
                            "Food payment verification: " + (r.payment_verification_status || "No Food Order"),
                            "Reservation fee credit is excluded from food payments."
                        ]
                    )}

                    ${paymentBox(
                        "Actual Food Amount Paid",
                        foodPaid,
                        ["This amount excludes the reservation fee."]
                    )}

                    ${paymentBox(
                        "Food Refund Amount",
                        foodRefundAmount,
                        [
                            "Refund status: " + foodRefundStatus,
                            foodRefundedAt
                        ],
                        true
                    )}
                </div>

                ${foodRefundNote}
                ${feeRefundPanel}
                ${cancelSection}

            </div>
        </details>
    `;
}

function setupFilters() {
    const search = document.getElementById("reservationSearch");
    const filter = document.getElementById("reservationFilter");
    const cards = document.querySelectorAll(".reservation-card");
    const noResults = document.getElementById("noResults");
    const heading = document.getElementById("listHeading");

    const headings = {
        active: "Pending & Confirmed Reservations",
        Pending: "Pending Reservations",
        Confirmed: "Confirmed Reservations",
        Cancelled: "Cancelled Reservations",
        Seated: "Seated Reservations",
        Completed: "Completed Reservations",
        "No-show": "No-show Reservations"
    };

    function applyFilters() {
        const searchValue = search.value.toLowerCase().trim();
        const filterValue = filter.value;

        let visibleCount = 0;

        cards.forEach(card => {
            const matchesSearch =
                (card.dataset.search || "").includes(searchValue);

            const status = card.dataset.status || "";

            const matchesFilter = filterValue === "active"
                ? ["Pending", "Confirmed"].includes(status)
                : status === filterValue;

            const visible = matchesSearch && matchesFilter;

            card.hidden = !visible;

            if (visible) visibleCount++;
        });

        noResults.style.display =
            visibleCount === 0 ? "block" : "none";

        heading.textContent =
            headings[filterValue] || "Reservations";
    }

    search.addEventListener("input", applyFilters);
    filter.addEventListener("change", applyFilters);

    applyFilters();
}

// =====================================
// CANCEL RESERVATION
// =====================================

function openCancelModal(id, within24Hours, foodPaid, feePaid) {
    selectedReservationId = id;

    const message = document.getElementById("cancelMessage");

    let cancellationMessage =
        "Are you sure you want to cancel reservation #" + id + "? ";

    if (foodPaid > 0) {
        cancellationMessage +=
            "Your food payment of " + peso(foodPaid) +
            " will be eligible for a refund and submitted for staff processing. ";
    }

    if (feePaid > 0 && within24Hours) {
        cancellationMessage +=
            "Your reservation fee of " + peso(feePaid) +
            " will not be refunded because cancellation is less than 24 hours before your booking.";
    } else if (feePaid > 0) {
        cancellationMessage +=
            "Your reservation fee of " + peso(feePaid) +
            " will also be eligible for a refund because cancellation is at least 24 hours before your booking.";
    } else {
        cancellationMessage +=
            "No reservation fee refund is due because no reservation fee was paid.";
    }

    message.textContent = cancellationMessage;

    document.getElementById("cancelModal").style.display = "flex";
}

document.getElementById("keepReservation").addEventListener("click", () => {
    document.getElementById("cancelModal").style.display = "none";
    selectedReservationId = null;
});

document.getElementById("confirmCancel").addEventListener("click", async () => {
    if (!selectedReservationId) return;

    const button = document.getElementById("confirmCancel");
    button.disabled = true;
    button.textContent = "Cancelling...";

    try {
        const response = await fetch(API + "customer_my_reservations.php", {
            method: "POST",
            credentials: "include",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify({
                action: "cancel",
                reservation_id: selectedReservationId
            })
        });

        const data = await response.json();

        if (response.status === 401) {
            window.location.href = "customer_login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to cancel reservation.");
        }

        document.getElementById("cancelModal").style.display = "none";

        showNotice(data.message, "success");

        selectedReservationId = null;

        await loadReservations();

        // Show cancelled reservations after cancellation.
        const filter = document.getElementById("reservationFilter");

        if (filter) {
            filter.value = "Cancelled";
            filter.dispatchEvent(new Event("change"));
        }

    } catch (error) {
        document.getElementById("cancelModal").style.display = "none";
        showNotice(error.message, "error");

    } finally {
        button.disabled = false;
        button.textContent = "Confirm Cancellation";
    }
});

// =====================================
// LOGOUT
// =====================================

const logoutModal = document.getElementById("logoutModal");

document.getElementById("logoutButton").addEventListener("click", () => {
    logoutModal.style.display = "flex";
});

document.getElementById("cancelLogout").addEventListener("click", () => {
    logoutModal.style.display = "none";
});

document.getElementById("confirmLogout").addEventListener("click", async () => {
    const button = document.getElementById("confirmLogout");

    button.disabled = true;
    button.textContent = "Logging out...";

    try {
        const response = await fetch(API + "customer_logout.php", {
            method: "POST",
            credentials: "include",
            headers: {
                "X-CSRF-TOKEN": csrfToken
            }
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to log out.");
        }

        window.location.href = "customer_login.php";

    } catch (error) {
        showNotice(error.message, "error");

        button.disabled = false;
        button.textContent = "Yes, Log Out";
        logoutModal.style.display = "none";
    }
});

document.querySelectorAll(".modal").forEach(modal => {
    modal.addEventListener("click", event => {
        if (event.target === modal) {
            modal.style.display = "none";
        }
    });
});

document.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        document.querySelectorAll(".modal").forEach(modal => {
            modal.style.display = "none";
        });
    }
});

document.getElementById("year").textContent = new Date().getFullYear();

loadReservations();
</script>

</body>
</html>
