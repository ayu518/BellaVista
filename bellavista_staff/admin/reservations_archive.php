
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
<title>Reservation Archive | Bella Vista Dining</title>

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

.container {
    max-width: 1250px;
    margin: auto;
}

.heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.heading h1 {
    margin: 0 0 7px;
    color: #513729;
    font: 30px Georgia, serif;
}

.heading p {
    margin: 0;
    color: #89796d;
    font-size: 13px;
}

.button {
    display: inline-block;
    padding: 10px 15px;
    border-radius: 6px;
    background: #765238;
    color: white;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
}

.button:hover {
    background: #543923;
}

.filters {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    padding: 16px;
    margin-bottom: 20px;
    background: white;
    border: 1px solid #eee5dc;
    border-radius: 9px;
}

.filters input,
.filters select {
    padding: 11px 12px;
    border: 1px solid #ded4c9;
    border-radius: 6px;
    font-size: 13px;
    background: white;
    color: #493a32;
}

.filters input {
    flex: 1;
    min-width: 200px;
}

.filters select {
    min-width: 180px;
}

.archive-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.archive-card {
    background: white;
    border: 1px solid #eee5dc;
    border-radius: 9px;
    overflow: hidden;
}

.archive-summary {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 17px 20px;
    cursor: pointer;
    list-style: none;
}

.archive-summary::-webkit-details-marker {
    display: none;
}

.archive-summary:hover {
    background: #fcfaf7;
}

.archive-info h2 {
    margin: 0 0 5px;
    color: #513729;
    font-size: 15px;
}

.archive-info p {
    margin: 0;
    color: #89796d;
    font-size: 12px;
}

.status-badge {
    padding: 6px 11px;
    border-radius: 20px;
    background: #eee9df;
    color: #684b35;
    font-size: 11px;
    font-weight: bold;
    white-space: nowrap;
}

.status-badge.completed {
    background: #e4f3e5;
    color: #347143;
}

.status-badge.cancelled,
.status-badge.no-show {
    background: #fbe8e6;
    color: #a33d32;
}

.card-content {
    padding: 18px 20px;
    border-top: 1px solid #eee5dc;
    background: #fffdf9;
}

.details {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px 25px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    padding: 7px 0;
    font-size: 12px;
    line-height: 1.5;
}

.detail-row span {
    color: #89796d;
}

.detail-row strong {
    text-align: right;
    overflow-wrap: anywhere;
}

.empty {
    padding: 35px;
    background: white;
    border: 1px solid #eee5dc;
    border-radius: 9px;
    color: #89796d;
    text-align: center;
    font-size: 13px;
}

.no-results {
    display: none;
}

.message {
    padding: 13px 16px;
    margin-bottom: 18px;
    border-radius: 7px;
    background: #fbe8e6;
    color: #a12b20;
    font-size: 13px;
}

@media(max-width:768px) {
    .admin-main {
        margin-left: 180px;
        width: calc(100% - 180px);
        padding: 20px 12px;
    }
}

@media(max-width:520px) {
    .admin-main {
        margin: 0;
        width: 100%;
        padding: 15px 10px;
    }

    .archive-summary {
        align-items: flex-start;
        flex-direction: column;
    }

    .details {
        grid-template-columns: 1fr;
    }

    .filters {
        flex-direction: column;
    }

    .filters input,
    .filters select {
        width: 100%;
    }
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<main class="admin-main">
<div class="container">

    <header class="heading">
        <div>
            <h1>Reservation Archive</h1>
            <p>Past reservations, including completed, cancelled, and no-show bookings.</p>
        </div>

        <a href="reservations.php" class="button">
            Back to Active Reservations
        </a>
    </header>

    <div id="messageBox"></div>

    <section class="filters">

        <input
            type="search"
            id="archiveSearch"
            placeholder="Search reservation ID, customer, email, or phone..."
        >

        <select id="archiveStatus">
            <option value="">All Archived Statuses</option>
            <option value="Completed">Completed</option>
            <option value="Cancelled">Cancelled</option>
            <option value="No-show">No-show</option>
        </select>

    </section>

    <div id="resultCount"
         style="margin:15px 2px;color:#89796d;font-size:12px;">
        Loading archived reservations...
    </div>

    <div class="archive-list" id="archiveList">
        <div class="empty">Loading archived reservations...</div>
    </div>

    <div class="empty no-results" id="noResults">
        No archived reservations match your search.
    </div>

</div>
</main>

<script>
const API = "../../bellavista_backend/api/";

let reservations = [];

const search = document.getElementById("archiveSearch");
const status = document.getElementById("archiveStatus");
const archiveList = document.getElementById("archiveList");
const noResults = document.getElementById("noResults");
const resultCount = document.getElementById("resultCount");
const messageBox = document.getElementById("messageBox");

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

function statusClass(value) {
    return String(value || "")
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

    if (parts.length < 2) {
        return escapeHTML(value);
    }

    let hour = Number(parts[0]);
    const minute = parts[1];
    const period = hour >= 12 ? "PM" : "AM";

    hour = hour % 12 || 12;

    return `${hour}:${minute} ${period}`;
}

async function loadArchive() {
    archiveList.innerHTML = `
        <div class="empty">Loading archived reservations...</div>
    `;

    try {
        const response = await fetch(
            API + "admin_reservations_archive.php",
            {
                credentials: "include"
            }
        );

        const data = await response.json();

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || "Unable to load reservation archive."
            );
        }

        reservations = data.data.reservations || [];

        renderArchive();

    } catch (error) {
        archiveList.innerHTML = `
            <div class="empty">
                ${escapeHTML(error.message)}
            </div>
        `;

        resultCount.textContent = "Unable to load archived reservations.";
    }
}

function renderReservation(reservation) {
    const id = Number(reservation.id);
    const name = reservation.customer_name || "Customer";
    const status = reservation.status || "-";

    return `
        <details class="archive-card"
            data-search="${escapeHTML([
                id,
                name,
                reservation.customer_email,
                reservation.customer_phone
            ].join(" ").toLowerCase())}"
            data-status="${escapeHTML(status)}">

            <summary class="archive-summary">

                <div class="archive-info">
                    <h2>
                        #${id} · ${escapeHTML(name)}
                    </h2>

                    <p>
                        ${formatDate(reservation.reservation_date)}
                        · ${formatTime(reservation.reservation_time)}
                        · ${Number(reservation.guest_count)} guests
                    </p>
                </div>

                <span class="status-badge ${statusClass(status)}">
                    ${escapeHTML(status)}
                </span>

            </summary>

            <div class="card-content">

                <div class="details">

                    <div class="detail-row">
                        <span>Email</span>
                        <strong>
                            ${escapeHTML(reservation.customer_email || "-")}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Phone</span>
                        <strong>
                            ${escapeHTML(reservation.customer_phone || "-")}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Table</span>
                        <strong>
                            ${escapeHTML(reservation.table_name || "Not assigned")}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Table Type</span>
                        <strong>
                            ${escapeHTML(reservation.table_type || "-")}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Reservation Fee</span>
                        <strong>
                            ${peso(reservation.reservation_fee)}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Fee Payment</span>
                        <strong>
                            ${escapeHTML(reservation.reservation_fee_payment_status || "-")}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Amount Paid</span>
                        <strong>
                            ${peso(reservation.reservation_fee_paid_amount)}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Payment Method</span>
                        <strong>
                            ${escapeHTML(reservation.reservation_fee_payment_method || "-")}
                        </strong>
                    </div>

                    <div class="detail-row">
                        <span>Special Request</span>
                        <strong>
                            ${escapeHTML(reservation.special_request || "None")}
                        </strong>
                    </div>

                </div>

            </div>

        </details>
    `;
}

function renderArchive() {
    const query = search.value.toLowerCase().trim();

    const filtered = reservations.filter(reservation => {
        const searchText = [
            reservation.id,
            reservation.customer_name,
            reservation.customer_email,
            reservation.customer_phone
        ].join(" ").toLowerCase();

        return (
            searchText.includes(query) &&
            (!status.value || reservation.status === status.value)
        );
    });

    archiveList.innerHTML = filtered.length
        ? filtered.map(renderReservation).join("")
        : "";

    resultCount.textContent =
        `Showing ${filtered.length} of ${reservations.length} archived reservations`;

    noResults.style.display = filtered.length ? "none" : "block";
}

search.addEventListener("input", renderArchive);
status.addEventListener("change", renderArchive);

loadArchive();
</script>

</body>
</html>
