
<?php
require_once "../../bellavista_backend/config/session.php";

startStaffSession();

if (
    !isset($_SESSION["staff_id"]) ||
    !in_array($_SESSION["staff_role"] ?? "", ["admin", "manager"], true)
) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders Management | Bella Vista Dining</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    background: #f7f3ed;
    color: #44352b;
    font-family: Arial, sans-serif;
}

.admin-main {
    margin-left: 230px;
    width: calc(100% - 230px);
    min-height: 100vh;
    padding: 28px;
}

.orders-container {
    max-width: 1250px;
    margin: auto;
}

.page-heading { margin-bottom: 22px; }

.page-heading h1 {
    margin: 0 0 6px;
    color: #513729;
    font: 28px Georgia, serif;
}

.page-heading p {
    margin: 0;
    color: #89796c;
    font-size: 13px;
}

.message {
    padding: 12px 16px;
    margin-bottom: 18px;
    border-radius: 6px;
    font-size: 13px;
}

.message.success {
    background: #e6f3e7;
    color: #285b30;
}

.message.error {
    background: #fbe8e6;
    color: #a12b20;
}

.filter-panel {
    padding: 17px;
    margin-bottom: 18px;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 8px;
}

.filter-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 12px;
    align-items: end;
}

.filter-group label {
    display: block;
    margin-bottom: 7px;
    color: #78543a;
    font-size: 11px;
    font-weight: bold;
}

.filter-group input,
.filter-group select {
    width: 100%;
    height: 40px;
    padding: 0 10px;
    border: 1px solid #ded4c9;
    border-radius: 5px;
    background: white;
    color: #44352b;
    font-size: 12px;
}

.clear-button {
    height: 40px;
    padding: 0 15px;
    border: 1px solid #ded4c9;
    border-radius: 5px;
    background: #f5efe7;
    color: #684b35;
    cursor: pointer;
}

.order-count {
    display: flex;
    justify-content: space-between;
    margin: 18px 2px 10px;
    color: #89796c;
    font-size: 12px;
}

.order-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.order-card {
    overflow: hidden;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 8px;
}

.order-card[open] { border-color: #cbb8a5; }

.order-summary {
    display: grid;
    grid-template-columns: .65fr 1.3fr .9fr .9fr 1fr 1fr 20px;
    gap: 10px;
    align-items: center;
    padding: 15px;
    cursor: pointer;
    list-style: none;
}

.order-summary::-webkit-details-marker { display: none; }
.order-summary:hover { background: #faf6f0; }
.order-summary > div { min-width: 0; }

.summary-label {
    display: block;
    margin-bottom: 5px;
    color: #a08e7f;
    font-size: 10px;
}

.summary-value {
    display: block;
    overflow-wrap: anywhere;
    color: #4b3528;
    font-size: 12px;
    font-weight: bold;
}

.order-number {
    color: #78543a;
    font-size: 13px;
    font-weight: bold;
}

.expand-icon {
    color: #78543a;
    text-align: center;
}

.order-card[open] .expand-icon {
    transform: rotate(180deg);
}

.status-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    background: #eee9df;
    color: #684b35;
    font-size: 10px;
    font-weight: bold;
    white-space: nowrap;
}

.status-badge.pending {
    background: #fff1d6;
    color: #93651c;
}

.status-badge.scheduled {
    background: #eee8f7;
    color: #70528e;
}

.status-badge.preparing,
.status-badge.processing {
    background: #e5effa;
    color: #315d8b;
}

.status-badge.served,
.status-badge.paid,
.status-badge.verified,
.status-badge.refunded {
    background: #e4f3e5;
    color: #347143;
}

.status-badge.cancelled,
.status-badge.rejected,
.status-badge.not-eligible {
    background: #fbe8e6;
    color: #a33d32;
}

.order-details {
    padding: 20px;
    border-top: 1px solid #eee5da;
    background: white;
}

.details-grid,
.payment-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.detail-section h3,
.items-section h3,
.payment-section h3,
.refund-section h3 {
    margin: 0 0 12px;
    padding-bottom: 9px;
    border-bottom: 1px solid #eee5da;
    color: #684b35;
    font-size: 14px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 7px 0;
    font-size: 12px;
}

.detail-row span:first-child { color: #89796c; }

.detail-row strong {
    color: #4b4038;
    text-align: right;
    overflow-wrap: anywhere;
}

.items-section,
.payment-section {
    padding: 17px;
    margin-top: 20px;
    background: #faf7f2;
    border: 1px solid #eee5da;
    border-radius: 7px;
}

.item-row,
.order-total {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 9px 0;
    border-bottom: 1px solid #e9e2d9;
    font-size: 12px;
}

.item-price {
    font-weight: bold;
    white-space: nowrap;
}

.order-total {
    margin-top: 10px;
    padding-top: 12px;
    border-top: 1px solid #ded4c9;
    border-bottom: none;
    font-size: 14px;
    font-weight: bold;
}

.proof-link {
    display: inline-block;
    margin-top: 10px;
    color: #765238;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
}

.proof-link:hover { text-decoration: underline; }

.payment-actions,
.refund-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 14px;
}

.button {
    padding: 9px 14px;
    border: 0;
    border-radius: 5px;
    background: #765238;
    color: white;
    font-size: 11px;
    font-weight: bold;
    cursor: pointer;
}

.button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.verify-button,
.refund-complete-button { background: #357444; }

.reject-button { background: #a33d32; }
.refund-process-button { background: #426b91; }

.onsite-form {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: end;
    margin-top: 16px;
    padding-top: 15px;
    border-top: 1px solid #e9e2d9;
}

.onsite-form label {
    display: block;
    margin-bottom: 6px;
    color: #684b35;
    font-size: 11px;
    font-weight: bold;
}

.onsite-form input,
.onsite-form select {
    min-width: 140px;
    padding: 9px;
    border: 1px solid #ded4c9;
    border-radius: 5px;
    background: white;
    color: #44352b;
}

.order-note {
    padding: 11px 14px;
    margin-top: 15px;
    background: #fff5df;
    border: 1px solid #ead5a5;
    border-radius: 5px;
    color: #755c2f;
    font-size: 12px;
    line-height: 1.6;
}

.status-control {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-top: 18px;
    padding-top: 17px;
    border-top: 1px solid #eee5da;
}

.status-control label {
    color: #684b35;
    font-size: 12px;
    font-weight: bold;
}

.status-control select {
    min-width: 150px;
    padding: 9px;
    border: 1px solid #ded4c9;
    border-radius: 5px;
    background: white;
}

.refund-section {
    padding: 17px;
    margin-top: 20px;
    background: #f8f5fb;
    border: 1px solid #e7deed;
    border-radius: 7px;
}

.refund-section .detail-row span:first-child {
    color: #776b80;
}

.refund-note {
    padding: 11px 13px;
    margin-top: 12px;
    background: white;
    border: 1px solid #e7deed;
    border-radius: 5px;
    color: #65566f;
    font-size: 12px;
    line-height: 1.6;
}

.empty-message {
    padding: 30px;
    background: #fffdf9;
    border: 1px solid #eee5da;
    border-radius: 7px;
    color: #89796c;
    text-align: center;
    font-size: 13px;
}

.loading-message {
    padding: 30px;
    color: #89796c;
    text-align: center;
    font-size: 13px;
}

@media(max-width:1100px) {
    .order-summary {
        grid-template-columns: .7fr 1.3fr .9fr 1fr 1fr 20px;
    }

    .summary-date { display: none; }
}

@media(max-width:850px) {
    .order-summary {
        grid-template-columns: .7fr 1.3fr 1fr 1fr 20px;
    }

    .summary-date,
    .summary-payment { display: none; }

    .filter-grid { grid-template-columns: 1fr 1fr; }
}

@media(max-width:768px) {
    .admin-main {
        margin-left: 180px;
        width: calc(100% - 180px);
        padding: 20px 12px;
    }

    .details-grid,
    .payment-grid { grid-template-columns: 1fr; }
}

@media(max-width:520px) {
    .admin-main {
        margin-left: 0;
        width: 100%;
        padding: 15px 10px;
    }

    .filter-grid { grid-template-columns: 1fr; }

    .order-summary {
        grid-template-columns: 1fr 1fr 20px;
    }

    .summary-date,
    .summary-payment,
    .summary-total { display: none; }

    .status-control {
        align-items: stretch;
        flex-direction: column;
    }

    .status-control select,
    .status-control button { width: 100%; }

    .onsite-form {
        align-items: stretch;
        flex-direction: column;
    }

    .onsite-form input,
    .onsite-form select,
    .onsite-form button { width: 100%; }
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<main class="admin-main">
<div class="orders-container">

    <header class="page-heading">
        <h1>Orders Management</h1>
        <p>Review online payments, record onsite payments, manage food orders, and process food refunds.</p>
    </header>

    <div id="messageBox"></div>

    <section class="filter-panel">
        <div class="filter-grid">

            <div class="filter-group">
                <label for="orderSearch">Search Orders</label>
                <input type="search" id="orderSearch"
                       placeholder="Order ID, customer, email, or phone">
            </div>

            <div class="filter-group">
                <label for="orderStatusFilter">Order Status</label>
                <select id="orderStatusFilter">
                    <option value="">All Statuses</option>
                    <option>Scheduled</option>
                    <option>Pending</option>
                    <option>Preparing</option>
                    <option>Served</option>
                    <option>Cancelled</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="paymentFilter">Payment Verification</label>
                <select id="paymentFilter">
                    <option value="">All Payments</option>
                    <option>Pending</option>
                    <option>Verified</option>
                    <option>Rejected</option>
                    <option>Not Submitted</option>
                </select>
            </div>

            <button type="button" class="clear-button" id="clearFilters">
                Clear Filters
            </button>

        </div>
    </section>

    <div class="order-count">
        <span id="resultCount">Loading orders...</span>
        <span>Click an order to view details</span>
    </div>

    <div class="order-list" id="orderList">
        <div class="loading-message">Loading dine-in orders...</div>
    </div>

    <div class="empty-message" id="noResults" style="display:none;">
        No orders match your search or filters.
    </div>

</div>
</main>

<script>
const API = "../../bellavista_backend/api/";

let csrfToken = "";
let orders = [];
let isLoading = false;

const orderList = document.getElementById("orderList");
const messageBox = document.getElementById("messageBox");
const searchInput = document.getElementById("orderSearch");
const statusFilter = document.getElementById("orderStatusFilter");
const paymentFilter = document.getElementById("paymentFilter");
const resultCount = document.getElementById("resultCount");
const noResults = document.getElementById("noResults");

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

function peso(amount) {
    return "₱" + Number(amount || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function statusClass(status) {
    return String(status || "")
        .toLowerCase()
        .replace(/[ -]/g, "-");
}

function formatDate(value, includeTime = false) {
    if (!value) return "-";

    const date = new Date(String(value).replace(" ", "T"));

    if (Number.isNaN(date.getTime())) {
        return escapeHTML(value);
    }

    const options = includeTime
        ? {
            month: "short",
            day: "2-digit",
            year: "numeric",
            hour: "2-digit",
            minute: "2-digit"
        }
        : {
            month: "short",
            day: "2-digit",
            year: "numeric"
        };

    return date.toLocaleString("en-PH", options);
}

function showMessage(message, type = "success") {
    messageBox.innerHTML = `
        <div class="message ${type}">
            ${escapeHTML(message)}
        </div>
    `;

    window.scrollTo({ top: 0, behavior: "smooth" });
}

function getVerification(order) {
    return order.payment_verification_status || "Not Submitted";
}

function getRefundStatus(order) {
    return order.food_refund_status || "Not Requested";
}

async function loadCsrfToken() {
    const response = await fetch(API + "staff_csrf.php", {
        credentials: "include"
    });

    const data = await response.json();

    if (!response.ok || !data.csrf_token) {
        throw new Error("Unable to obtain security token.");
    }

    csrfToken = data.csrf_token;
}

async function loadOrders() {
    if (isLoading) return;

    isLoading = true;

    orderList.innerHTML = `
        <div class="loading-message">Loading dine-in orders...</div>
    `;

    try {
        const response = await fetch(API + "admin_orders.php", {
            credentials: "include"
        });

        const data = await response.json();

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to load orders.");
        }

        orders = data.data.orders || [];

        renderOrders();

    } catch (error) {
        orderList.innerHTML = `
            <div class="empty-message">
                ${escapeHTML(error.message)}
            </div>
        `;

        resultCount.textContent = "Unable to load orders.";

    } finally {
        isLoading = false;
    }
}

function renderItems(order) {
    const items = order.items || [];

    if (!items.length) {
        return "<p>No items found for this order.</p>";
    }

    return items.map(item => `
        <div class="item-row">
            <span>
                ${escapeHTML(item.item_name || "Menu item")}
                × ${Number(item.quantity)}
            </span>

            <strong class="item-price">
                ${peso(Number(item.item_price) * Number(item.quantity))}
            </strong>
        </div>
    `).join("");
}

function renderPaymentActions(order) {
    const verification = getVerification(order);

    if (
        verification !== "Pending" ||
        !order.has_payment_proof
    ) {
        return "";
    }

    return `
        <div class="payment-actions">

            <button type="button"
                    class="button verify-button"
                    onclick="performAction(${order.id}, 'verify_payment',
                        'Verify this combined online payment?')">
                Verify Payment
            </button>

            <button type="button"
                    class="button reject-button"
                    onclick="performAction(${order.id}, 'reject_payment',
                        'Reject this combined online payment?')">
                Reject Payment
            </button>

        </div>
    `;
}

function renderRefund(order) {
    const status = getRefundStatus(order);
    const amount = Number(order.food_refund_amount || 0);
    const refundedAt = order.food_refunded_at;

    let content = "";

    if (status === "Pending") {

        content = `
            <div class="refund-note">
                The customer has a pending food refund request.
                Review the amount and begin processing the refund.
                The reservation fee is excluded from this amount.
            </div>

            <div class="refund-actions">
                <button type="button"
                        class="button refund-process-button"
                        onclick="performAction(${order.id}, 'start_food_refund',
                            'Move this food refund to Processing?')">
                    Start Refund Processing
                </button>
            </div>
        `;

    } else if (status === "Processing") {

        content = `
            <div class="refund-note">
                This refund is being processed. Only mark it as Refunded
                after the money has actually been returned to the customer.
            </div>

            <div class="refund-actions">
                <button type="button"
                        class="button refund-complete-button"
                        onclick="performAction(${order.id}, 'complete_food_refund',
                            'Confirm that the refund money has actually been returned to the customer?')">
                    Mark as Refunded
                </button>
            </div>
        `;

    } else if (status === "Refunded") {

        content = `
            <div class="refund-note">
                This food refund has been marked as completed.
                ${refundedAt
                    ? `<br><strong>Refund completion date:</strong>
                       ${formatDate(refundedAt, true)}`
                    : ""}
            </div>
        `;

    } else if (status === "Not Eligible") {

        content = `
            <div class="refund-note">
                This order is not eligible for a food refund.
            </div>
        `;

    } else {

        content = `
            <div class="refund-note">
                No food refund request has been recorded for this order.
            </div>
        `;
    }

    return `
        <section class="refund-section">
            <h3>Food Refund Management</h3>

            <div class="detail-row">
                <span>Refund Status</span>
                <strong>
                    <span class="status-badge ${statusClass(status)}">
                        ${escapeHTML(status)}
                    </span>
                </strong>
            </div>

            <div class="detail-row">
                <span>Refund Amount</span>
                <strong>${peso(amount)}</strong>
            </div>

            ${content}
        </section>
    `;
}

function renderOnsitePayment(order) {
    const remaining = Number(order.remaining_balance || 0);

    if (remaining <= 0) {
        return `
            <div class="order-note">
                This order has been fully paid.
            </div>
        `;
    }

    return `
        <form class="onsite-form"
              onsubmit="recordOnsitePayment(event, ${order.id}, ${remaining})">

            <div>
                <label for="amount-${order.id}">
                    Onsite Amount Received
                </label>

                <input
                    type="number"
                    id="amount-${order.id}"
                    min="0.01"
                    max="${remaining.toFixed(2)}"
                    step="0.01"
                    placeholder="Amount in pesos"
                    required
                >
            </div>

            <div>
                <label for="method-${order.id}">
                    Payment Method
                </label>

                <select id="method-${order.id}" required>
                    <option value="">Select method</option>
                    <option value="Cash">Cash</option>
                    <option value="Card">Card</option>
                </select>
            </div>

            <button type="submit" class="button">
                Record Onsite Payment
            </button>

        </form>
    `;
}

function renderStatusControl(order) {
    const statuses = [
        "Scheduled",
        "Pending",
        "Preparing",
        "Served",
        "Cancelled"
    ];

    return `
        <form class="status-control"
              onsubmit="updateOrderStatus(event, ${order.id})">

            <label for="status-${order.id}">
                Update Order Status:
            </label>

            <select id="status-${order.id}" required>
                ${statuses.map(status => `
                    <option value="${status}"
                        ${order.order_status === status ? "selected" : ""}>
                        ${status}
                    </option>
                `).join("")}
            </select>

            <button type="submit" class="button">
                Save Status
            </button>

        </form>
    `;
}

function renderOrder(order) {
    const verification = getVerification(order);
    const fee = Number(order.reservation_fee || 0);
    const remaining = Number(order.remaining_balance || 0);

    let paymentNotice = "";

    if (
        fee > 0 &&
        order.reservation_fee_payment_status !== "Verified"
    ) {
        paymentNotice += `
            <div class="order-note">
                The reservation fee must be verified before the customer
                can be seated and the order released to the kitchen.
            </div>
        `;
    }

    if (verification === "Pending") {

        paymentNotice += `
            <div class="order-note">
                The online payment is awaiting staff verification.
                The submitted amount has not been credited yet.
            </div>
        `;

    } else if (verification === "Rejected") {

        paymentNotice += `
            <div class="order-note">
                The submitted online payment was rejected.
                No amount from that submission has been credited.
            </div>
        `;
    }

    const proofLink = order.has_payment_proof
        ? `
            <a class="proof-link"
               href="../../bellavista_backend/api/admin_order_proof.php?id=${Number(order.id)}"
               target="_blank"
               rel="noopener">
                View Uploaded Online Payment Proof →
            </a>
        `
        : "";

    return `
        <details class="order-card"
                 data-search="${escapeHTML([
                     order.id,
                     order.customer_name,
                     order.customer_email,
                     order.customer_phone
                 ].join(" "))}"
                 data-order-status="${escapeHTML(order.order_status)}"
                 data-payment-status="${escapeHTML(verification)}">

            <summary class="order-summary">

                <div>
                    <span class="summary-label">ORDER ID</span>
                    <span class="order-number">#${Number(order.id)}</span>
                </div>

                <div>
                    <span class="summary-label">CUSTOMER</span>
                    <span class="summary-value">
                        ${escapeHTML(order.customer_name || "Customer")}
                    </span>
                </div>

                <div class="summary-date">
                    <span class="summary-label">DATE</span>
                    <span class="summary-value">
                        ${formatDate(order.created_at)}
                    </span>
                </div>

                <div class="summary-total">
                    <span class="summary-label">FOOD TOTAL</span>
                    <span class="summary-value">
                        ${peso(order.total_amount)}
                    </span>
                </div>

                <div>
                    <span class="summary-label">ORDER STATUS</span>
                    <span class="status-badge ${statusClass(order.order_status)}">
                        ${escapeHTML(order.order_status)}
                    </span>
                </div>

                <div class="summary-payment">
                    <span class="summary-label">PAYMENT</span>
                    <span class="status-badge ${statusClass(verification)}">
                        ${escapeHTML(verification)}
                    </span>
                </div>

                <span class="expand-icon">⌄</span>

            </summary>

            <div class="order-details">

                <div class="details-grid">

                    <section class="detail-section">
                        <h3>Customer Information</h3>

                        <div class="detail-row">
                            <span>Name</span>
                            <strong>${escapeHTML(order.customer_name || "Customer")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Email</span>
                            <strong>${escapeHTML(order.customer_email || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Phone</span>
                            <strong>${escapeHTML(order.customer_phone || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Order Date</span>
                            <strong>${formatDate(order.created_at, true)}</strong>
                        </div>
                    </section>

                    <section class="detail-section">
                        <h3>Reservation Information</h3>

                        <div class="detail-row">
                            <span>Reservation ID</span>
                            <strong>${escapeHTML(order.reservation_id || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Reservation Status</span>
                            <strong>${escapeHTML(order.reservation_status || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Reservation Date</span>
                            <strong>${formatDate(order.reservation_date)}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Reservation Time</span>
                            <strong>${escapeHTML(order.reservation_time || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Table</span>
                            <strong>${escapeHTML(order.table_name || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Reservation Fee</span>
                            <strong>${peso(fee)}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Fee Payment Status</span>
                            <strong>${escapeHTML(order.reservation_fee_payment_status || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Payment Method</span>
                            <strong>${escapeHTML(order.payment_method || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Food Payment Status</span>
                            <strong>${escapeHTML(order.payment_status || "-")}</strong>
                        </div>
                    </section>

                </div>

                <section class="items-section">
                    <h3>Ordered Items</h3>

                    ${renderItems(order)}

                    <div class="order-total">
                        <span>Food Total</span>
                        <span>${peso(order.total_amount)}</span>
                    </div>
                </section>

                <section class="payment-section">
                    <h3>Payment Information</h3>

                    <div class="payment-grid">

                        <div class="detail-row">
                            <span>Reservation Fee Credit</span>
                            <strong>${peso(order.reservation_fee_credit)}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Amount Paid</span>
                            <strong>${peso(order.amount_paid)}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Remaining Balance</span>
                            <strong>${peso(remaining)}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Required Deposit</span>
                            <strong>${peso(order.required_deposit)}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Payment Reference</span>
                            <strong>${escapeHTML(order.payment_reference || "Not provided")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Verification Status</span>
                            <strong>${escapeHTML(verification)}</strong>
                        </div>

                    </div>

                    ${proofLink}
                    ${renderPaymentActions(order)}
                    ${paymentNotice}
                    ${renderOnsitePayment(order)}

                </section>

                ${renderRefund(order)}
                ${renderStatusControl(order)}

            </div>
        </details>
    `;
}

function renderOrders() {
    const search = searchInput.value.toLowerCase().trim();
    const selectedStatus = statusFilter.value;
    const selectedPayment = paymentFilter.value;

    const filtered = orders.filter(order => {

        const searchText = [
            order.id,
            order.customer_name,
            order.customer_email,
            order.customer_phone
        ].join(" ").toLowerCase();

        return (
            searchText.includes(search) &&
            (!selectedStatus || order.order_status === selectedStatus) &&
            (!selectedPayment || getVerification(order) === selectedPayment)
        );
    });

    orderList.innerHTML = filtered.length
        ? filtered.map(renderOrder).join("")
        : "";

    resultCount.textContent =
        `Showing ${filtered.length} of ${orders.length} orders`;

    noResults.style.display = filtered.length ? "none" : "block";
}

async function sendAction(payload) {
    const response = await fetch(API + "admin_orders.php", {
        method: "POST",
        credentials: "include",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken
        },
        body: JSON.stringify(payload)
    });

    const data = await response.json();

    if (response.status === 401 || response.status === 403) {
        if (response.status === 403) {
            throw new Error(
                data.message ||
                "Your session or security token may have expired. Refresh the page and try again."
            );
        }

        window.location.href = "../login.php";
        return null;
    }

    if (!response.ok || !data.success) {
        throw new Error(data.message || "The action could not be completed.");
    }

    if (data.data && data.data.csrf_token) {
        csrfToken = data.data.csrf_token;
    }

    return data;
}

async function performAction(orderId, action, confirmation) {
    if (!confirm(confirmation)) return;

    try {
        const data = await sendAction({
            action,
            order_id: orderId
        });

        if (!data) return;

        showMessage(data.message || "Action completed.");

        await loadOrders();

    } catch (error) {
        showMessage(error.message, "error");
    }
}

async function recordOnsitePayment(event, orderId, remaining) {
    event.preventDefault();

    const amount = Number(
        document.getElementById(`amount-${orderId}`).value
    );

    const method = document.getElementById(`method-${orderId}`).value;

    if (
        !Number.isFinite(amount) ||
        amount <= 0 ||
        amount > remaining + 0.009 ||
        !["Cash", "Card"].includes(method)
    ) {
        showMessage(
            "Enter a valid amount and select Cash or Card.",
            "error"
        );

        return;
    }

    try {
        const data = await sendAction({
            action: "record_onsite_payment",
            order_id: orderId,
            amount_received: amount,
            onsite_method: method
        });

        if (!data) return;

        showMessage(data.message);

        await loadOrders();

    } catch (error) {
        showMessage(error.message, "error");
    }
}

async function updateOrderStatus(event, orderId) {
    event.preventDefault();

    const status =
        document.getElementById(`status-${orderId}`).value;

    try {
        const data = await sendAction({
            action: "update_status",
            order_id: orderId,
            order_status: status
        });

        if (!data) return;

        showMessage(data.message);

        await loadOrders();

    } catch (error) {
        showMessage(error.message, "error");
    }
}

searchInput.addEventListener("input", renderOrders);
statusFilter.addEventListener("change", renderOrders);
paymentFilter.addEventListener("change", renderOrders);

document.getElementById("clearFilters").addEventListener("click", () => {
    searchInput.value = "";
    statusFilter.value = "";
    paymentFilter.value = "";

    renderOrders();
});

async function initializePage() {
    try {
        await loadCsrfToken();
        await loadOrders();

    } catch (error) {

        orderList.innerHTML = `
            <div class="empty-message">
                ${escapeHTML(error.message)}
            </div>
        `;

        resultCount.textContent = "Unable to initialize page.";
    }
}

initializePage();
</script>

</body>
</html>
