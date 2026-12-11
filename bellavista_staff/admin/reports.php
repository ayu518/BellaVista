```php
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

<title>Reports | Bella Vista Dining</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 0;
    background: #f7f3ed;
    font-family: Arial, sans-serif;
    color: #493a32;
}


.admin-sidebar {
    display: block !important;
    visibility: visible !important;
}

.sidebar-logo {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    margin-bottom: 30px;
    text-align: center;
}

.sidebar-logo h2 {
    display: block !important;
    visibility: visible !important;
    color: white !important;
    margin: 0;
    font-family: Georgia, serif;
    font-size: 22px;
}

.sidebar-logo p {
    display: block !important;
    visibility: visible !important;
    color: #d7c4ae !important;
    margin: 6px 0 0;
    font-size: 10px;
    letter-spacing: 2px;
}

main.admin-main {
    display: block;
    margin-left: 230px;
    width: calc(100% - 230px);
    min-height: 100vh;
    padding: 35px;
    background: #f7f3ed;
}

.report-container {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
}

h1, h2 {
    color: #4b3528;
}

h1 {
    margin-top: 0;
}

.page-description {
    color: #6b625b;
}

.report-filters {
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin: 25px 0;
    box-shadow: 0 3px 12px rgba(0,0,0,.07);
}

.report-filters form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
}

.report-filters label {
    color: #4b3528;
    font-weight: bold;
    font-size: 14px;
}

.report-filters input {
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.report-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.report-card {
    background: white;
    padding: 22px;
    border-radius: 10px;
    box-shadow: 0 3px 12px rgba(0,0,0,.07);
}

.report-card h3 {
    font-size: 15px;
    color: #777;
    margin-bottom: 10px;
}

.report-card p {
    font-size: 25px;
    font-weight: bold;
    color: #684b35;
    margin-bottom: 0;
}

.report-table-container {
    overflow-x: auto;
    border-radius: 8px;
}

.report-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.report-table th,
.report-table td {
    padding: 13px;
    text-align: left;
    border-bottom: 1px solid #eee;
    white-space: nowrap;
}

.report-table th {
    background: #eee9df;
    color: #4b3528;
}

.button {
    background: #765238;
    color: white;
    border: none;
    padding: 11px 18px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.button:hover {
    background: #543923;
}

.message {
    padding: 14px;
    border-radius: 7px;
    margin-bottom: 20px;
    display: none;
}

.message.error {
    display: block;
    background: #fff0ed;
    color: #923c30;
}

.empty-row {
    text-align: center !important;
    padding: 25px !important;
    color: #777;
}

@media(max-width: 900px) {
    .report-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 768px) {
    main.admin-main {
        margin-left: 180px;
        width: calc(100% - 180px);
        padding: 20px 12px;
    }

    .report-grid {
        grid-template-columns: 1fr;
    }

    .report-filters form {
        align-items: stretch;
        flex-direction: column;
    }

    .report-filters input {
        width: 100%;
    }
}

@media(max-width: 520px) {
    main.admin-main {
        margin-left: 0;
        width: 100%;
    }
}

@media print {

    .admin-sidebar,
    .report-filters,
    .no-print {
        display: none !important;
    }

    body {
        background: white;
    }

    main.admin-main {
        margin: 0;
        width: 100%;
        padding: 0;
    }

    .report-container {
        margin: 0;
        max-width: 100%;
    }
}

</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<main class="admin-main">

<div class="report-container">

    <h1>Restaurant Reports</h1>

    <p class="page-description">
        Monitor restaurant sales, orders, and reservations.
    </p>

    <div id="errorMessage" class="message"></div>

    <div class="report-filters">

        <form id="reportForm">

            <label for="startDate">Start Date:</label>

            <input
                type="date"
                id="startDate"
                name="start_date"
                required
            >

            <label for="endDate">End Date:</label>

            <input
                type="date"
                id="endDate"
                name="end_date"
                required
            >

            <button type="submit" class="button">
                Generate Report
            </button>

        </form>

    </div>

    <h2>Order Summary</h2>

    <div class="report-grid">

        <div class="report-card">
            <h3>Total Orders</h3>
            <p id="totalOrders">0</p>
        </div>

        <div class="report-card">
            <h3>Completed Orders</h3>
            <p id="completedOrders">0</p>
        </div>

        <div class="report-card">
            <h3>Pending Orders</h3>
            <p id="pendingOrders">0</p>
        </div>

        <div class="report-card">
            <h3>Cancelled Orders</h3>
            <p id="cancelledOrders">0</p>
        </div>

        <div class="report-card">
            <h3>Total Paid Sales</h3>
            <p id="totalSales">₱0.00</p>
        </div>

    </div>

    <h2>Reservation Summary</h2>

    <div class="report-grid">

        <div class="report-card">
            <h3>Total Reservations</h3>
            <p id="totalReservations">0</p>
        </div>

        <div class="report-card">
            <h3>Confirmed Reservations</h3>
            <p id="confirmedReservations">0</p>
        </div>

        <div class="report-card">
            <h3>Pending Reservations</h3>
            <p id="pendingReservations">0</p>
        </div>

    </div>

    <h2>Recent Orders</h2>

    <div class="report-table-container">

        <table class="report-table">

            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Order Status</th>
                    <th>Payment Status</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody id="recentOrders">

                <tr>
                    <td colspan="6" class="empty-row">
                        Loading report...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

    <br>

    <button onclick="window.print()" class="button no-print">
        Print Report
    </button>

</div>

</main>

<script>

const API_BASE = "../../bellavista_backend/api/";

const reportForm = document.getElementById("reportForm");
const errorMessage = document.getElementById("errorMessage");

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}

function peso(value) {
    return "₱" + Number(value || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function formatDate(value) {

    if (!value) {
        return "—";
    }

    const date = new Date(String(value).replace(" ", "T"));

    if (Number.isNaN(date.getTime())) {
        return "—";
    }

    return date.toLocaleDateString("en-PH", {
        year: "numeric",
        month: "short",
        day: "numeric"
    });
}

function showError(message) {
    errorMessage.textContent = message;
    errorMessage.className = "message error";
}

function clearError() {
    errorMessage.textContent = "";
    errorMessage.className = "message";
}

function renderReport(data) {

    const orders = data.order_stats;
    const reservations = data.reservation_stats;

    document.getElementById("totalOrders").textContent =
        orders.total_orders;

    document.getElementById("completedOrders").textContent =
        orders.completed_orders;

    document.getElementById("pendingOrders").textContent =
        orders.pending_orders;

    document.getElementById("cancelledOrders").textContent =
        orders.cancelled_orders;

    document.getElementById("totalSales").textContent =
        peso(orders.total_sales);

    document.getElementById("totalReservations").textContent =
        reservations.total_reservations;

    document.getElementById("confirmedReservations").textContent =
        reservations.confirmed_reservations;

    document.getElementById("pendingReservations").textContent =
        reservations.pending_reservations;

    const tbody = document.getElementById("recentOrders");

    if (!data.recent_orders || data.recent_orders.length === 0) {

        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="empty-row">
                    No orders found for this period.
                </td>
            </tr>
        `;

        return;
    }

    tbody.innerHTML = data.recent_orders.map(order => `
        <tr>
            <td>#${Number(order.id)}</td>
            <td>${escapeHTML(order.customer_name || "Guest")}</td>
            <td>${peso(order.total_amount)}</td>
            <td>${escapeHTML(order.order_status)}</td>
            <td>${escapeHTML(order.payment_status)}</td>
            <td>${formatDate(order.created_at)}</td>
        </tr>
    `).join("");
}

async function loadReport(startDate, endDate) {

    clearError();

    const tbody = document.getElementById("recentOrders");

    tbody.innerHTML = `
        <tr>
            <td colspan="6" class="empty-row">
                Loading report...
            </td>
        </tr>
    `;

    try {

        const params = new URLSearchParams({
            start_date: startDate,
            end_date: endDate
        });

        const response = await fetch(
            API_BASE + "admin_reports.php?" + params.toString(),
            {
                method: "GET",
                credentials: "include",
                headers: {
                    "Accept": "application/json"
                }
            }
        );

        const result = await response.json();

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to generate report."
            );
        }

        renderReport(result.data);

    } catch (error) {

        showError(error.message);

        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="empty-row">
                    Unable to load report.
                </td>
            </tr>
        `;
    }
}

function getLocalDate(date) {

    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");

    return `${year}-${month}-${day}`;
}

const today = new Date();

const firstDay = new Date(
    today.getFullYear(),
    today.getMonth(),
    1
);

const startDateInput = document.getElementById("startDate");
const endDateInput = document.getElementById("endDate");

startDateInput.value = getLocalDate(firstDay);
endDateInput.value = getLocalDate(today);

reportForm.addEventListener("submit", function(event) {

    event.preventDefault();

    const startDate = startDateInput.value;
    const endDate = endDateInput.value;

    if (!startDate || !endDate) {
        showError("Please select both dates.");
        return;
    }

    if (startDate > endDate) {
        showError("Start date cannot be later than end date.");
        return;
    }

    loadReport(startDate, endDate);
});

loadReport(startDateInput.value, endDateInput.value);

</script>

</body>
</html>
```