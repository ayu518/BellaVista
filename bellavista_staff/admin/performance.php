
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

<title>Menu Performance | Bella Vista Dining</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f7f4ef;
    color: #493a32;
    font-family: Arial, sans-serif;
}

main.admin-main {
    margin-left: 230px;
    width: calc(100% - 230px);
    min-height: 100vh;
    padding: 32px;
}

.dashboard {
    max-width: 1250px;
    margin: auto;
}

.page-header {
    margin-bottom: 25px;
}

.page-header h1 {
    margin: 0 0 8px;
    color: #513729;
    font: 30px Georgia, serif;
}

.page-header p {
    margin: 0;
    color: #89796d;
    font-size: 14px;
}

.card {
    background: white;
    padding: 22px;
    border: 1px solid #eee5dc;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(70, 50, 35, .04);
}

.filter-card {
    margin-bottom: 25px;
}

.section-title {
    margin: 0 0 18px;
    color: #513729;
    font: 20px Georgia, serif;
}

.filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: end;
    gap: 15px;
}

.filter-form label {
    display: block;
    margin-bottom: 7px;
    color: #6f5a49;
    font-size: 13px;
    font-weight: bold;
}

.filter-form select,
.filter-form input {
    min-width: 160px;
    padding: 11px;
    border: 1px solid #ded2c5;
    border-radius: 6px;
    background: white;
    color: #493a32;
}

#customDates {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.primary-button,
.print-button {
    padding: 11px 18px;
    border: none;
    border-radius: 6px;
    background: #684b35;
    color: white;
    cursor: pointer;
    font-size: 13px;
}

.primary-button:hover,
.print-button:hover {
    background: #4b3528;
}

.primary-button:disabled {
    opacity: .6;
    cursor: wait;
}

.report-date {
    margin: 18px 0 0;
    color: #89796d;
    font-size: 13px;
}

.summary-grid {
    display: flex;
    gap: 12px;
    width: 100%;
    margin: 0 0 28px;
    align-items: stretch;
}

.summary-card {
    position: relative;
    flex: 1;
    min-width: 0;
    min-height: 180px;
    padding: 32px 25px;
    overflow: hidden;
    background: #fff;
    border: 1px solid #eee5dc;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(70, 50, 35, .06);
}

.summary-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: #9b795b;
}

.summary-card.revenue::before {
    background: #879b76;
}

.summary-card.profit::before {
    background: #c2a477;
}

.summary-card p {
    margin: 0 0 20px;
    color: #89796d;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: .5px;
}

.summary-card h2 {
    margin: 0;
    color: #513729;
    font-size: 34px;
    font-weight: 700;
    overflow-wrap: anywhere;
}

.summary-card .summary-description {
    margin: 12px 0 0;
    color: #aa9b8e;
    font-size: 13px;
    font-weight: normal;
    letter-spacing: 0;
}

.highlights {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    margin-bottom: 22px;
}

.highlight-card h3 {
    margin: 0 0 12px;
    color: #89796d;
    font-size: 13px;
    font-weight: normal;
}

.highlight-card h2 {
    margin: 0 0 8px;
    color: #513729;
    font: 23px Georgia, serif;
}

.highlight-card p {
    margin: 0;
    color: #89796d;
    font-size: 13px;
}

.chart-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 22px;
}

.chart-card h2 {
    margin: 0 0 5px;
    color: #513729;
    font: 19px Georgia, serif;
}

.chart-card p {
    margin: 0 0 20px;
    color: #89796d;
    font-size: 12px;
}

.chart-container {
    position: relative;
    height: 300px;
    width: 100%;
}

.table-card {
    margin-bottom: 22px;
}

.table-header {
    margin-bottom: 15px;
}

.table-header h2 {
    margin: 0;
    color: #513729;
    font: 20px Georgia, serif;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

th, td {
    padding: 14px 12px;
    border-bottom: 1px solid #eee8e1;
    text-align: left;
    font-size: 13px;
}

th {
    background: #f5f0e9;
    color: #684b35;
    font-size: 12px;
}

td {
    color: #65564c;
}

tbody tr:hover {
    background: #faf8f4;
}

.profit {
    color: #58734d;
    font-weight: bold;
}

.no-data {
    padding: 25px;
    text-align: center;
    color: #89796d;
}

.report-note {
    color: #89796d;
    font-size: 12px;
    line-height: 1.6;
}

.print-button {
    margin-top: 10px;
}

.message {
    display: none;
    padding: 13px 16px;
    margin-bottom: 20px;
    border-radius: 7px;
    font-size: 14px;
}

.message.error {
    display: block;
    background: #f8e5e2;
    color: #a33d32;
}

.message.loading {
    display: block;
    background: #eee8df;
    color: #684b35;
}

@media (max-width: 1100px) {
    main.admin-main {
        padding: 25px 18px;
    }

    .chart-grid {
        grid-template-columns: 1fr;
    }

    .summary-card {
        padding: 20px;
    }

    .summary-card h2 {
        font-size: 25px;
    }
}

@media (max-width: 768px) {
    main.admin-main {
        margin-left: 180px;
        width: calc(100% - 180px);
        padding: 20px 12px;
    }

    .summary-grid {
        gap: 10px;
    }

    .summary-card {
        padding: 16px 12px;
        min-height: 125px;
    }

    .summary-card h2 {
        font-size: 19px;
    }

    .summary-card p {
        font-size: 11px;
    }

    .chart-container {
        height: 260px;
    }
}

@media (max-width: 550px) {
    .summary-grid,
    .highlights {
        flex-direction: column;
        display: flex;
    }

    .page-header h1 {
        font-size: 25px;
    }

    .filter-form {
        flex-direction: column;
        align-items: stretch;
    }

    .filter-form select,
    .filter-form input {
        width: 100%;
    }

    #customDates {
        flex-direction: column;
    }
}

@media print {
    .admin-sidebar,
    .filter-card,
    .print-button {
        display: none !important;
    }

    main.admin-main {
        margin: 0;
        width: 100%;
        padding: 0;
    }

    body {
        background: white;
    }

    .card {
        box-shadow: none;
        break-inside: avoid;
    }

    .chart-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<main class="admin-main">
<div class="dashboard">

    <div class="page-header">
        <h1>Menu Performance</h1>
        <p>Analyze menu sales, revenue, and estimated profit.</p>
    </div>

    <div id="message" class="message"></div>

    <section class="card filter-card">

        <h2 class="section-title">Report Filters</h2>

        <form id="filterForm" class="filter-form">

            <div>
                <label>Report Period</label>

                <select name="period" id="period">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly" selected>Monthly</option>
                    <option value="custom">Custom Date Range</option>
                </select>
            </div>

            <div id="customDates" style="display:none;">

                <div>
                    <label>Start Date</label>
                    <input type="date" name="start_date" id="startDate">
                </div>

                <div>
                    <label>End Date</label>
                    <input type="date" name="end_date" id="endDate">
                </div>

            </div>

            <button type="submit" class="primary-button" id="generateButton">
                Generate Report
            </button>

        </form>

        <p class="report-date">
            Report period:
            <strong id="reportStart">Loading...</strong>
            to
            <strong id="reportEnd">Loading...</strong>
        </p>

    </section>

    <section class="summary-grid">

        <div class="summary-card">
            <p>TOTAL PORTIONS SOLD</p>
            <h2 id="totalQuantity">0</h2>
            <p class="summary-description">Total portions from served orders</p>
        </div>

        <div class="summary-card revenue">
            <p>TOTAL REVENUE</p>
            <h2 id="totalRevenue">₱0.00</h2>
            <p class="summary-description">Sales from completed orders</p>
        </div>

        <div class="summary-card profit">
            <p>ESTIMATED PROFIT</p>
            <h2 id="totalProfit">₱0.00</h2>
            <p class="summary-description">Revenue minus recorded food costs</p>
        </div>

    </section>

    <section class="highlights">

        <div class="card highlight-card">
            <h3>Best-Selling Menu Item</h3>
            <h2 id="bestItem">No sales yet</h2>
            <p id="bestQuantity">No completed sales for this period.</p>
        </div>

        <div class="card highlight-card">
            <h3>Least-Selling Menu Item</h3>
            <h2 id="leastItem">No sales yet</h2>
            <p id="leastQuantity">No completed sales for this period.</p>
        </div>

    </section>

    <section class="chart-grid">

        <div class="card chart-card">
            <h2>Best-Selling Items</h2>
            <p>Top menu items based on portions sold</p>

            <div class="chart-container">
                <canvas id="quantityChart"></canvas>
            </div>
        </div>

        <div class="card chart-card">
            <h2>Revenue and Profit</h2>
            <p>Financial performance of the top-selling items</p>

            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

    </section>

    <section class="card table-card">

        <div class="table-header">
            <h2>Menu Item Performance</h2>
        </div>

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>Menu Item</th>
                        <th>Price</th>
                        <th>Cost</th>
                        <th>Quantity Sold</th>
                        <th>Revenue</th>
                        <th>Estimated Profit</th>
                    </tr>
                </thead>

                <tbody id="performanceTable">
                    <tr>
                        <td colspan="6" class="no-data">Loading report...</td>
                    </tr>
                </tbody>
            </table>

        </div>

        <p class="report-note">
            Estimated profit is calculated using selling prices minus recorded
            menu item costs. It does not include other restaurant expenses.
        </p>

        <button class="print-button" onclick="window.print()">
            Print Report
        </button>

    </section>

</div>
</main>

<script>
const API = "../../bellavista_backend/api/";

let quantityChart = null;
let revenueChart = null;

const peso = value =>
    "₱" + Number(value || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

const number = value =>
    Number(value || 0).toLocaleString("en-PH");

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

function showMessage(message, type = "error") {
    const box = document.getElementById("message");

    box.textContent = message;
    box.className = "message " + type;
}

function hideMessage() {
    const box = document.getElementById("message");

    box.textContent = "";
    box.className = "message";
}

function toggleDates() {
    const period = document.getElementById("period").value;

    document.getElementById("customDates").style.display =
        period === "custom" ? "flex" : "none";
}

document.getElementById("period").addEventListener("change", toggleDates);

function renderSummary(data) {

    const summary = data.summary;

    document.getElementById("totalQuantity").textContent =
        number(summary.total_quantity);

    document.getElementById("totalRevenue").textContent =
        peso(summary.total_revenue);

    document.getElementById("totalProfit").textContent =
        peso(summary.total_profit);

    document.getElementById("reportStart").textContent =
        data.start_date;

    document.getElementById("reportEnd").textContent =
        data.end_date;

    if (data.best_item) {

        document.getElementById("bestItem").textContent =
            data.best_item.item_name;

        document.getElementById("bestQuantity").textContent =
            number(data.best_item.quantity_sold) + " portions sold";

    } else {

        document.getElementById("bestItem").textContent = "No sales yet";

        document.getElementById("bestQuantity").textContent =
            "No completed sales for this period.";
    }

    if (data.least_item) {

        document.getElementById("leastItem").textContent =
            data.least_item.item_name;

        document.getElementById("leastQuantity").textContent =
            number(data.least_item.quantity_sold) + " portions sold";

    } else {

        document.getElementById("leastItem").textContent = "No sales yet";

        document.getElementById("leastQuantity").textContent =
            "No completed sales for this period.";
    }
}

function renderTable(items) {

    const table = document.getElementById("performanceTable");

    if (!items.length) {

        table.innerHTML = `
            <tr>
                <td colspan="6" class="no-data">
                    No menu items found.
                </td>
            </tr>
        `;

        return;
    }

    table.innerHTML = items.map(item => `
        <tr>
            <td>${escapeHTML(item.item_name)}</td>
            <td>${peso(item.price)}</td>
            <td>${peso(item.production_cost)}</td>
            <td>${number(item.quantity_sold)}</td>
            <td>${peso(item.revenue)}</td>
            <td class="profit">${peso(item.profit)}</td>
        </tr>
    `).join("");
}

function renderCharts(chartData) {

    if (quantityChart) {
        quantityChart.destroy();
    }

    if (revenueChart) {
        revenueChart.destroy();
    }

    Chart.defaults.font.family = "Arial";
    Chart.defaults.color = "#76675c";

    quantityChart = new Chart(
        document.getElementById("quantityChart"),
        {
            type: "bar",

            data: {
                labels: chartData.labels,

                datasets: [{
                    label: "Portions Sold",
                    data: chartData.quantities,
                    backgroundColor: "#9b795b",
                    borderRadius: 5,
                    maxBarThickness: 35
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: "y",

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        }
    );

    revenueChart = new Chart(
        document.getElementById("revenueChart"),
        {
            type: "bar",

            data: {
                labels: chartData.labels,

                datasets: [
                    {
                        label: "Revenue",
                        data: chartData.revenues,
                        backgroundColor: "#9b795b",
                        borderRadius: 4
                    },
                    {
                        label: "Estimated Profit",
                        data: chartData.profits,
                        backgroundColor: "#879b76",
                        borderRadius: 4
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: "bottom"
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            callback: value =>
                                "₱" + Number(value).toLocaleString("en-PH")
                        }
                    }
                }
            }
        }
    );
}

async function loadReport(formData = null) {

    const button = document.getElementById("generateButton");

    button.disabled = true;
    button.textContent = "Generating...";

    showMessage("Loading menu performance report...", "loading");

    try {

        const params = new URLSearchParams();

        if (formData) {

            for (const [key, value] of formData.entries()) {

                if (value !== "") {
                    params.append(key, value);
                }
            }

        } else {

            params.append("period", "monthly");
        }

        const response = await fetch(
            API + "admin_performance.php?" + params.toString(),
            {
                method: "GET",
                credentials: "include"
            }
        );

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Unable to generate report.");
        }

        const data = result.data;

        renderSummary(data);
        renderTable(data.items);
        renderCharts(data.chart);

        hideMessage();

    } catch (error) {

        console.error(error);

        showMessage(
            error.message || "Unable to load the performance report."
        );

    } finally {

        button.disabled = false;
        button.textContent = "Generate Report";
    }
}

document.getElementById("filterForm").addEventListener("submit", function(event) {

    event.preventDefault();

    const formData = new FormData(this);

    if (formData.get("period") === "custom") {

        const start = formData.get("start_date");
        const end = formData.get("end_date");

        if (!start || !end) {
            showMessage("Please select both start and end dates.");
            return;
        }

        if (start > end) {
            showMessage("Start date cannot be later than end date.");
            return;
        }
    }

    loadReport(formData);
});

loadReport();
</script>

</body>
</html>
