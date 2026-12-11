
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
<title>Reservations Management | Bella Vista Dining</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    background: #f7f4ef;
    color: #493a32;
    font-family: Arial, sans-serif;
}

.admin-main {
    margin-left: 230px;
    width: calc(100% - 230px);
    min-height: 100vh;
    padding: 30px;
}

.page-container {
    max-width: 1250px;
    margin: auto;
}

.page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.page-heading h1 {
    margin: 0 0 7px;
    color: #513729;
    font: 30px Georgia, serif;
}

.page-heading p {
    margin: 0;
    color: #89796d;
    font-size: 13px;
}

.message {
    padding: 13px 16px;
    margin-bottom: 18px;
    border-radius: 7px;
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

.button {
    display: inline-block;
    padding: 10px 15px;
    border: 0;
    border-radius: 6px;
    background: #765238;
    color: white;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
    cursor: pointer;
}

.button:hover { background: #543923; }
.button:disabled { opacity: .6; cursor: not-allowed; }

.verify-button { background: #357444; }
.reject-button { background: #a33d32; }
.refund-button { background: #765238; }
.complete-refund-button { background: #357444; }

.filter-card {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    padding: 16px;
    margin-bottom: 20px;
    background: #fff;
    border: 1px solid #eee5dc;
    border-radius: 9px;
}

.search-box {
    flex: 1;
    min-width: 200px;
}

.search-box input,
.filter-card select,
.status-control select {
    width: 100%;
    padding: 11px 12px;
    border: 1px solid #ded4c9;
    border-radius: 6px;
    background: #fff;
    color: #493a32;
    font-size: 13px;
}

.filter-card select { width: 190px; }

.reservation-list {
    display: flex;
    flex-direction: column;
    gap: 13px;
}

.reservation-card {
    background: #fff;
    border: 1px solid #eee5dc;
    border-radius: 10px;
    overflow: hidden;
}

.reservation-card[open] {
    border-color: #cbb8a5;
}

.card-summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 20px;
    cursor: pointer;
    list-style: none;
}

.card-summary::-webkit-details-marker { display: none; }
.card-summary:hover { background: #fcfaf7; }

.summary-left {
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
}

.reservation-number {
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    flex-shrink: 0;
    border-radius: 8px;
    background: #f3ece3;
    color: #684b35;
    font-size: 13px;
    font-weight: bold;
}

.reservation-heading h2 {
    margin: 0 0 5px;
    color: #513729;
    font-size: 15px;
}

.reservation-heading p {
    margin: 0;
    color: #89796d;
    font-size: 12px;
}

.summary-right {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.status-badge {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    background: #eee9df;
    color: #684b35;
    font-size: 11px;
    font-weight: bold;
    white-space: nowrap;
}

.status-badge.pending,
.status-badge.eligible {
    background: #fff1d6;
    color: #93651c;
}

.status-badge.confirmed,
.status-badge.verified,
.status-badge.refunded {
    background: #e4f3e5;
    color: #347143;
}

.status-badge.seated,
.status-badge.processing {
    background: #e5effa;
    color: #315d8b;
}

.status-badge.rejected,
.status-badge.not-eligible,
.status-badge.non-refundable {
    background: #fbe8e6;
    color: #a33d32;
}

.card-content {
    padding: 20px;
    border-top: 1px solid #eee5dc;
}

.details-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.detail-section {
    padding: 17px;
    border: 1px solid #eee8e0;
    border-radius: 8px;
    background: #fff;
    min-width: 0;
}

.detail-section h3,
.payment-section h3,
.refund-section h3 {
    margin: 0 0 12px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee8e0;
    color: #684b35;
    font-size: 13px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 7px 0;
    font-size: 12px;
    line-height: 1.5;
}

.detail-row span { color: #89796d; }

.detail-row strong {
    color: #493a32;
    text-align: right;
    overflow-wrap: anywhere;
}

.full-width { grid-column: 1 / -1; }

.payment-section {
    margin-top: 18px;
    padding: 18px;
    background: #faf7f2;
    border: 1px solid #eee5da;
    border-radius: 8px;
}

.payment-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0 25px;
}

.payment-proof {
    display: inline-block;
    margin-top: 10px;
    color: #765238;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
}

.payment-proof:hover { text-decoration: underline; }

.payment-actions,
.refund-actions {
    display: flex;
    gap: 9px;
    flex-wrap: wrap;
    margin-top: 15px;
}

.reviewed-info {
    margin-top: 12px;
    color: #89796d;
    font-size: 11px;
}

.workflow-note {
    padding: 12px 14px;
    margin-top: 15px;
    background: #f8f1e5;
    border: 1px solid #e9d9bd;
    border-radius: 7px;
    color: #755c2f;
    font-size: 12px;
    line-height: 1.6;
}

.refund-section {
    margin-top: 18px;
    padding: 18px;
    background: #faf7f2;
    border: 1px solid #eee5da;
    border-radius: 8px;
}

.refund-section h3 {
    border-bottom-color: #eee5da;
}

.refund-section .detail-row {
    border-bottom: 1px solid #f0e9e0;
}

.refund-section .detail-row:last-of-type {
    border-bottom: 0;
}

.refund-note {
    padding: 12px 14px;
    margin-top: 14px;
    background: #f8f1e5;
    border: 1px solid #e9d9bd;
    border-radius: 7px;
    color: #755c2f;
    font-size: 12px;
    line-height: 1.6;
}

.status-control {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 18px;
    padding-top: 16px;
    border-top: 1px solid #eee5dc;
}

.status-control label {
    color: #684b35;
    font-size: 12px;
    font-weight: bold;
}

.status-control select {
    width: auto;
    min-width: 170px;
}

.empty-message,
.loading-message {
    padding: 35px;
    background: #fff;
    border: 1px solid #eee5dc;
    border-radius: 9px;
    color: #89796d;
    text-align: center;
    font-size: 13px;
}

.no-results {
    display: none;
    padding: 35px;
    background: #fff;
    border: 1px solid #eee5dc;
    border-radius: 9px;
    color: #89796d;
    text-align: center;
    font-size: 13px;
}

@media(max-width:900px) {
    .admin-main { padding: 25px 18px; }
    .details-grid,
    .payment-grid { grid-template-columns: 1fr; }
}

@media(max-width:768px) {
    .admin-main {
        margin-left: 180px;
        width: calc(100% - 180px);
        padding: 20px 12px;
    }

    .card-content { padding: 14px; }
}

@media(max-width:520px) {
    .admin-main {
        margin-left: 0;
        width: 100%;
        padding: 15px 10px;
    }

    .card-summary {
        align-items: flex-start;
        flex-direction: column;
    }

    .summary-right {
        width: 100%;
        justify-content: space-between;
    }

    .filter-card {
        align-items: stretch;
        flex-direction: column;
    }

    .filter-card select,
    .search-box { width: 100%; }

    .status-control {
        align-items: stretch;
        flex-direction: column;
    }

    .status-control select,
    .status-control button { width: 100%; }

    .payment-actions,
    .refund-actions { flex-direction: column; }

    .payment-actions button,
    .refund-actions button { width: 100%; }
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<main class="admin-main">
<div class="page-container">

    <header class="page-heading">
        <div>
            <h1>Reservations Management</h1>
            <p>Manage bookings, review reservation-fee payments, and process eligible refunds.</p>
        </div>

        <a class="button" href="reservations_archive.php">
            View Reservation Archive
        </a>
    </header>

    <div id="messageBox"></div>

    <section class="filter-card">

        <div class="search-box">
            <input type="search"
                   id="reservationSearch"
                   placeholder="Search ID, customer, email, or phone...">
        </div>

        <select id="statusFilter">
            <option value="">All Reservation Statuses</option>
            <option>Pending</option>
            <option>Confirmed</option>
            <option>Seated</option>
            <option>Cancelled</option>
        </select>

        <select id="paymentFilter">
            <option value="">All Payment Statuses</option>
            <option>Not Required</option>
            <option>Unpaid</option>
            <option>Pending</option>
            <option>Verified</option>
            <option>Rejected</option>
        </select>

    </section>

    <div id="resultCount"
         style="margin:15px 2px;color:#89796d;font-size:12px;">
        Loading reservations...
    </div>

    <div class="reservation-list" id="reservationList">
        <div class="loading-message">Loading reservations...</div>
    </div>

    <div class="no-results" id="noResults">
        No reservations match your search or selected filters.
    </div>

</div>
</main>

<script>
const API = "../../bellavista_backend/api/";

let csrfToken = "";
let reservations = [];
let isLoading = false;

const reservationList = document.getElementById("reservationList");
const messageBox = document.getElementById("messageBox");
const searchInput = document.getElementById("reservationSearch");
const statusFilter = document.getElementById("statusFilter");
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

function formatDate(value) {
    if (!value) return "-";

    const date = new Date(String(value).replace(" ", "T"));

    if (Number.isNaN(date.getTime())) {
        return escapeHTML(value);
    }

    return date.toLocaleDateString("en-PH", {
        month: "short",
        day: "2-digit",
        year: "numeric"
    });
}

function formatTime(value) {
    if (!value) return "-";

    const parts = String(value).split(":");
    if (parts.length < 2) return escapeHTML(value);

    let hour = Number(parts[0]);
    const minute = parts[1];
    const period = hour >= 12 ? "PM" : "AM";

    hour = hour % 12 || 12;

    return `${hour}:${minute} ${period}`;
}

function formatDateTime(value) {
    if (!value) return "-";

    const date = new Date(String(value).replace(" ", "T"));

    if (Number.isNaN(date.getTime())) {
        return escapeHTML(value);
    }

    return date.toLocaleString("en-PH");
}

function getPaymentStatus(reservation) {
    if (Number(reservation.reservation_fee || 0) <= 0) {
        return "Not Required";
    }

    return reservation.reservation_fee_payment_status || "Unpaid";
}

function showMessage(message, type = "success") {
    messageBox.innerHTML = `
        <div class="message ${type}">
            ${escapeHTML(message)}
        </div>
    `;

    window.scrollTo({ top: 0, behavior: "smooth" });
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

async function loadReservations() {
    if (isLoading) return;

    isLoading = true;

    reservationList.innerHTML = `
        <div class="loading-message">Loading reservations...</div>
    `;

    try {
        const response = await fetch(API + "admin_reservations.php", {
            credentials: "include"
        });

        const data = await response.json();

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to load reservations.");
        }

        reservations = data.data.reservations || [];

        renderReservations();

    } catch (error) {
        reservationList.innerHTML = `
            <div class="empty-message">
                ${escapeHTML(error.message)}
            </div>
        `;

        resultCount.textContent = "Unable to load reservations.";

    } finally {
        isLoading = false;
    }
}

function renderPaymentProof(reservation) {
    if (!reservation.reservation_fee_payment_proof) {
        return `
            <p style="color:#89796d;font-size:12px;">
                No reservation-fee receipt uploaded.
            </p>
        `;
    }

    return `
        <a class="payment-proof"
           href="${API}admin_reservation_proof.php?id=${Number(reservation.id)}"
           target="_blank"
           rel="noopener">
            View Uploaded Reservation Fee Receipt →
        </a>
    `;
}

function renderPaymentActions(reservation) {
    const fee = Number(reservation.reservation_fee || 0);
    const status = getPaymentStatus(reservation);

    if (
        fee <= 0 ||
        status !== "Pending" ||
        !reservation.reservation_fee_payment_proof
    ) {
        return "";
    }

    return `
        <div class="payment-actions">

            <button type="button"
                    class="button verify-button"
                    onclick="updatePayment(${Number(reservation.id)}, 'Verified')">
                Verify Reservation Fee
            </button>

            <button type="button"
                    class="button reject-button"
                    onclick="updatePayment(${Number(reservation.id)}, 'Rejected')">
                Reject Payment
            </button>

        </div>
    `;
}

function renderPaymentSection(reservation) {
    const fee = Number(reservation.reservation_fee || 0);
    const status = getPaymentStatus(reservation);

    let note = "";

    if (fee <= 0) {
        note = "This table has no reservation fee. No reservation-fee payment is needed.";
    } else if (status === "Verified") {
        note = "The reservation fee is verified. Its amount is credited toward the linked food order. Food-payment verification is handled separately in Orders Management.";
    } else if (status === "Rejected") {
        note = "The reservation fee was rejected and has not been credited toward the food bill.";
    } else {
        note = "The reservation fee is awaiting verification. It cannot be credited until staff verifies the receipt.";
    }

    let reviewedInfo = "";

    if (reservation.reservation_fee_verified_at) {
        reviewedInfo = `
            <div class="reviewed-info">
                Reviewed at:
                ${formatDateTime(reservation.reservation_fee_verified_at)}
                · Staff ID:
                ${Number(reservation.reservation_fee_verified_by || 0)}
            </div>
        `;
    }

    return `
        <section class="payment-section">

            <h3>Reservation Fee Payment</h3>

            <div class="payment-grid">

                <div class="detail-row">
                    <span>Required Fee</span>
                    <strong>${peso(fee)}</strong>
                </div>

                <div class="detail-row">
                    <span>Amount Paid</span>
                    <strong>${peso(reservation.reservation_fee_paid_amount)}</strong>
                </div>

                <div class="detail-row">
                    <span>Payment Method</span>
                    <strong>
                        ${escapeHTML(reservation.reservation_fee_payment_method || "Not submitted")}
                    </strong>
                </div>

                <div class="detail-row">
                    <span>Payment Status</span>
                    <strong>
                        <span class="status-badge ${statusClass(status)}">
                            ${escapeHTML(status)}
                        </span>
                    </strong>
                </div>

                <div class="detail-row">
                    <span>Reference Number</span>
                    <strong>
                        ${escapeHTML(reservation.reservation_fee_payment_reference || "Not provided")}
                    </strong>
                </div>

            </div>

            ${renderPaymentProof(reservation)}
            ${renderPaymentActions(reservation)}
            ${reviewedInfo}

            <div class="workflow-note">
                ${escapeHTML(note)}
            </div>

        </section>
    `;
}

function getRefundInformation(reservation) {
    const fee = Number(reservation.reservation_fee || 0);
    const paid = Number(reservation.reservation_fee_paid_amount || 0);

    const cancellationStatus =
        reservation.cancellation_fee_status || "";

    let refundStatus =
        reservation.reservation_fee_refund_status || "Not Applicable";

    let refundAmount =
        Number(reservation.reservation_fee_refund_amount || 0);

    if (
        reservation.status === "Cancelled" &&
        cancellationStatus === "Refundable" &&
        paid > 0 &&
        ["Not Applicable", "", "null"].includes(String(refundStatus))
    ) {
        refundStatus = "Eligible";
    }

    if (
        ["Eligible", "Processing", "Refunded"].includes(refundStatus) &&
        refundAmount <= 0
    ) {
        refundAmount = paid;
    }

    return {
        fee,
        paid,
        cancellationStatus,
        refundStatus,
        refundAmount
    };
}

function renderReservationFeeRefund(reservation) {
    const info = getRefundInformation(reservation);

    const {
        fee,
        paid,
        cancellationStatus,
        refundStatus,
        refundAmount
    } = info;

    const isCancelled = reservation.status === "Cancelled";

    let eligibility = "";
    let note = "";

    if (!isCancelled) {
        eligibility = "Not yet applicable";
        note = "Reservation fee refund eligibility is determined after the reservation is cancelled.";
    } else if (fee <= 0) {
        eligibility = "No reservation fee";
        note = "This reservation has no reservation fee, so no reservation-fee refund is due.";
    } else if (paid <= 0) {
        eligibility = "No refund due";
        note = "The reservation fee was not paid. There is no reservation-fee amount to refund.";
    } else if (cancellationStatus === "Non-Refundable") {
        eligibility = "Not eligible";
        note = "The reservation was cancelled less than 24 hours before its scheduled time. The paid reservation fee is non-refundable.";
    } else if (cancellationStatus === "Unpaid - No Refund Due") {
        eligibility = "No refund due";
        note = "The reservation fee was unpaid, so there is no reservation-fee refund due.";
    } else if (cancellationStatus === "Refundable") {
        eligibility = "Eligible";
        note = "The reservation was cancelled at least 24 hours before its scheduled time. The verified reservation fee is eligible for a refund.";
    } else {
        eligibility = "Not determined";
        note = "The cancellation refund eligibility has not been determined by the system.";
    }

    let actionButtons = "";

    if (
        isCancelled &&
        cancellationStatus === "Refundable" &&
        paid > 0 &&
        reservation.reservation_fee_payment_status === "Verified" &&
        refundStatus === "Eligible"
    ) {
        actionButtons = `
            <div class="refund-actions">
                <button type="button"
                        class="button refund-button"
                        onclick="startReservationFeeRefund(${Number(reservation.id)})">
                    Start Refund Processing
                </button>
            </div>
        `;
    } else if (
        isCancelled &&
        cancellationStatus === "Refundable" &&
        paid > 0 &&
        reservation.reservation_fee_payment_status === "Verified" &&
        refundStatus === "Processing"
    ) {
        actionButtons = `
            <div class="refund-actions">
                <button type="button"
                        class="button complete-refund-button"
                        onclick="completeReservationFeeRefund(${Number(reservation.id)})">
                    Mark as Refunded
                </button>
            </div>
        `;
    }

    let processingInfo = "";

    if (reservation.reservation_fee_refund_started_at) {
        processingInfo += `
            <div class="reviewed-info">
                Refund processing started:
                ${formatDateTime(reservation.reservation_fee_refund_started_at)}
                · Staff ID:
                ${Number(reservation.reservation_fee_refund_started_by || 0)}
            </div>
        `;
    }

    if (reservation.reservation_fee_refunded_at) {
        processingInfo += `
            <div class="reviewed-info">
                Refund completed:
                ${formatDateTime(reservation.reservation_fee_refunded_at)}
                · Staff ID:
                ${Number(reservation.reservation_fee_refunded_by || 0)}
            </div>
        `;
    }

    return `
        <section class="refund-section">

            <h3>Reservation Fee Refund</h3>

            <div class="detail-row">
                <span>Refund Eligibility</span>
                <strong>${escapeHTML(eligibility)}</strong>
            </div>

            <div class="detail-row">
                <span>Cancellation Policy</span>
                <strong>${escapeHTML(cancellationStatus || "Not determined")}</strong>
            </div>

            <div class="detail-row">
                <span>Refund Status</span>
                <strong>
                    <span class="status-badge ${statusClass(refundStatus)}">
                        ${escapeHTML(refundStatus)}
                    </span>
                </strong>
            </div>

            <div class="detail-row">
                <span>Verified Reservation Fee Paid</span>
                <strong>${peso(paid)}</strong>
            </div>

            <div class="detail-row">
                <span>Reservation Fee Refund Amount</span>
                <strong>${peso(refundAmount)}</strong>
            </div>

            <div class="refund-note">
                ${escapeHTML(note)}
            </div>

            ${processingInfo}
            ${actionButtons}

        </section>
    `;
}

function getNoShowInfo(reservation) {
    const status = reservation.status;

    if (!["Pending", "Confirmed"].includes(status)) {
        return {
            allowed: false,
            message: "The grace-period No-show option is not available for this reservation status."
        };
    }

    const date = String(reservation.reservation_date || "");
    const time = String(reservation.reservation_time || "");
    const scheduled = new Date(`${date}T${time}`);

    if (Number.isNaN(scheduled.getTime())) {
        return {
            allowed: false,
            message: "Unable to determine the reservation's grace period."
        };
    }

    const deadline = new Date(scheduled.getTime() + 15 * 60 * 1000);
    const now = new Date();

    return {
        allowed: now >= deadline,
        message: now >= deadline
            ? "The 15-minute grace period has ended. This reservation can now be marked as No-show."
            : `The customer has until ${deadline.toLocaleTimeString("en-PH", {
                hour: "2-digit",
                minute: "2-digit"
            })} to arrive before staff can mark this reservation as No-show.`
    };
}

function renderStatusControl(reservation) {
    const statuses = [
        "Pending",
        "Confirmed",
        "Seated",
        "Cancelled",
        "No-show",
        "Completed"
    ];

    const noShow = getNoShowInfo(reservation);

    return `
        <div class="workflow-note">
            <strong>15-Minute Grace Period:</strong>
            ${escapeHTML(noShow.message)}
        </div>

        <form class="status-control"
              onsubmit="updateReservationStatus(event, ${Number(reservation.id)})">

            <label for="status-${Number(reservation.id)}">
                Reservation Status
            </label>

            <select id="status-${Number(reservation.id)}" required>
                ${statuses.map(status => {
                    const disabled =
                        status === "No-show" &&
                        !noShow.allowed &&
                        reservation.status !== "No-show";

                    return `
                        <option value="${status}"
                            ${reservation.status === status ? "selected" : ""}
                            ${disabled ? "disabled" : ""}>
                            ${status}
                        </option>
                    `;
                }).join("")}
            </select>

            <button type="submit" class="button">
                Update Reservation
            </button>

        </form>
    `;
}

function renderReservation(reservation) {
    const id = Number(reservation.id);
    const fee = Number(reservation.reservation_fee || 0);
    const paymentStatus = getPaymentStatus(reservation);
    const reservationStatus = reservation.status || "Pending";

    const bookingType = reservation.booking_type || "Reservation Only";

    let preorderNote = "";

    if (bookingType === "Dine-in Pre-order") {
        preorderNote = `
            <div class="workflow-note">
                The food order is released to the kitchen after the customer is marked Seated.
                Reservations with a fee also require verified reservation-fee payment.
                Food downpayment verification does not control kitchen release.
            </div>
        `;
    }

    return `
        <details class="reservation-card"
            data-search="${escapeHTML([
                id,
                reservation.customer_name,
                reservation.customer_email,
                reservation.customer_phone
            ].join(" ").toLowerCase())}"
            data-status="${escapeHTML(reservationStatus)}"
            data-payment="${escapeHTML(paymentStatus)}">

            <summary class="card-summary">

                <div class="summary-left">

                    <div class="reservation-number">
                        #${id}
                    </div>

                    <div class="reservation-heading">
                        <h2>
                            ${escapeHTML(reservation.customer_name || "Customer")}
                        </h2>

                        <p>
                            ${formatDate(reservation.reservation_date)}
                            · ${formatTime(reservation.reservation_time)}
                            · ${Number(reservation.guest_count)} guests
                        </p>
                    </div>

                </div>

                <div class="summary-right">

                    <span class="status-badge ${statusClass(reservationStatus)}">
                        ${escapeHTML(reservationStatus)}
                    </span>

                    <span style="color:#9a897b;font-size:12px;">
                        View details ▾
                    </span>

                </div>

            </summary>

            <div class="card-content">

                <div class="details-grid">

                    <section class="detail-section">
                        <h3>Customer Information</h3>

                        <div class="detail-row">
                            <span>Name</span>
                            <strong>${escapeHTML(reservation.customer_name || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Email</span>
                            <strong>${escapeHTML(reservation.customer_email || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Phone</span>
                            <strong>${escapeHTML(reservation.customer_phone || "-")}</strong>
                        </div>
                    </section>

                    <section class="detail-section">
                        <h3>Reservation Details</h3>

                        <div class="detail-row">
                            <span>Reservation Date</span>
                            <strong>${formatDate(reservation.reservation_date)}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Reservation Time</span>
                            <strong>${formatTime(reservation.reservation_time)}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Table</span>
                            <strong>${escapeHTML(reservation.table_name || "Not assigned")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Table Type</span>
                            <strong>${escapeHTML(reservation.table_type || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Table Status</span>
                            <strong>${escapeHTML(reservation.table_status || "-")}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Guests</span>
                            <strong>${Number(reservation.guest_count)}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Booking Type</span>
                            <strong>${escapeHTML(bookingType)}</strong>
                        </div>

                        <div class="detail-row">
                            <span>Reservation Fee</span>
                            <strong>${peso(fee)}</strong>
                        </div>
                    </section>

                    <section class="detail-section full-width">
                        <h3>Additional Information</h3>

                        <div class="detail-row">
                            <span>Special Request</span>
                            <strong>
                                ${escapeHTML(reservation.special_request || "None")}
                            </strong>
                        </div>

                        <div class="detail-row">
                            <span>Outside Food Policy</span>
                            <strong>
                                ${Number(reservation.outside_food_acknowledged) === 1
                                    ? "Acknowledged"
                                    : "Not acknowledged"}
                            </strong>
                        </div>
                    </section>

                </div>

                ${renderPaymentSection(reservation)}

                ${renderReservationFeeRefund(reservation)}

                ${preorderNote}

                ${renderStatusControl(reservation)}

            </div>

        </details>
    `;
}

function renderReservations() {
    const query = searchInput.value.toLowerCase().trim();
    const selectedStatus = statusFilter.value;
    const selectedPayment = paymentFilter.value;

    const filtered = reservations.filter(reservation => {
        const searchText = [
            reservation.id,
            reservation.customer_name,
            reservation.customer_email,
            reservation.customer_phone
        ].join(" ").toLowerCase();

        return (
            searchText.includes(query) &&
            (!selectedStatus || reservation.status === selectedStatus) &&
            (!selectedPayment || getPaymentStatus(reservation) === selectedPayment)
        );
    });

    reservationList.innerHTML = filtered.length
        ? filtered.map(renderReservation).join("")
        : "";

    resultCount.textContent =
        `Showing ${filtered.length} of ${reservations.length} reservations`;

    noResults.style.display = filtered.length ? "none" : "block";
}

async function sendAction(payload) {
    const response = await fetch(API + "admin_reservations.php", {
        method: "POST",
        credentials: "include",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken
        },
        body: JSON.stringify(payload)
    });

    const data = await response.json();

    if (response.status === 401) {
        window.location.href = "../login.php";
        return null;
    }

    if (response.status === 403) {
        throw new Error(
            data.message ||
            "Your session or security token may have expired. Refresh the page and try again."
        );
    }

    if (!response.ok || !data.success) {
        throw new Error(data.message || "The action could not be completed.");
    }

    if (data.data && data.data.csrf_token) {
        csrfToken = data.data.csrf_token;
    }

    return data;
}

async function updatePayment(reservationId, decision) {
    const confirmation = decision === "Verified"
        ? "Verify this reservation fee? Its amount will be credited toward the linked food order."
        : "Reject this reservation fee payment?";

    if (!confirm(confirmation)) return;

    try {
        const data = await sendAction({
            action: "update_payment",
            reservation_id: reservationId,
            decision: decision
        });

        if (!data) return;

        showMessage(data.message || "Payment updated successfully.");
        await loadReservations();

    } catch (error) {
        showMessage(error.message, "error");
    }
}

async function startReservationFeeRefund(reservationId) {
    const confirmed = confirm(
        "Start processing the reservation fee refund?\n\n" +
        "Make sure the reservation is eligible and the verified amount is correct."
    );

    if (!confirmed) return;

    try {
        const data = await sendAction({
            action: "start_reservation_fee_refund",
            reservation_id: reservationId
        });

        if (!data) return;

        showMessage(data.message || "Refund processing started.");
        await loadReservations();

    } catch (error) {
        showMessage(error.message, "error");
    }
}

async function completeReservationFeeRefund(reservationId) {
    const confirmed = confirm(
        "Have you actually returned the reservation fee to the customer?\n\n" +
        "Only continue if the money has already been refunded."
    );

    if (!confirmed) return;

    try {
        const data = await sendAction({
            action: "complete_reservation_fee_refund",
            reservation_id: reservationId
        });

        if (!data) return;

        showMessage(data.message || "Reservation fee refund completed.");
        await loadReservations();

    } catch (error) {
        showMessage(error.message, "error");
    }
}

async function updateReservationStatus(event, reservationId) {
    event.preventDefault();

    const status = document.getElementById(
        `status-${reservationId}`
    ).value;

    if (!confirm(`Change reservation #${reservationId} to ${status}?`)) {
        return;
    }

    try {
        const data = await sendAction({
            action: "update_status",
            reservation_id: reservationId,
            status: status
        });

        if (!data) return;

        showMessage(data.message || "Reservation status updated.");
        await loadReservations();

    } catch (error) {
        showMessage(error.message, "error");
    }
}

searchInput.addEventListener("input", renderReservations);
statusFilter.addEventListener("change", renderReservations);
paymentFilter.addEventListener("change", renderReservations);

async function initializePage() {
    try {
        await loadCsrfToken();
        await loadReservations();

    } catch (error) {
        reservationList.innerHTML = `
            <div class="empty-message">
                ${escapeHTML(error.message)}
            </div>
        `;

        resultCount.textContent = "Unable to initialize reservations.";
    }
}

initializePage();
</script>

</body>
</html>
