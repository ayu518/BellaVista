
<?php

require_once "../../bellavista_backend/config/session.php";

startStaffSession();

if (
    !isset($_SESSION["staff_id"], $_SESSION["staff_role"]) ||
    !in_array($_SESSION["staff_role"], ["admin", "manager"], true)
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

    <title>Admin Dashboard | Bella Vista Dining</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>

        * {
            box-sizing: border-box;
        }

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
            padding: 35px;
        }


        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
        }

        .dashboard-header h1 {
            font-family: Georgia, serif;
            color: #513729;
            font-size: 30px;
            margin: 0 0 8px;
        }

        .dashboard-header p {
            color: #89796c;
            margin: 0;
            font-size: 14px;
        }

        .dashboard-date {
            background: #fffdf9;
            border: 1px solid #eee5da;
            border-radius: 8px;
            padding: 11px 16px;
            color: #78543a;
            font-size: 13px;
        }


        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #fffdf9;
            border: 1px solid #eee5da;
            border-radius: 10px;
            padding: 21px;
            box-shadow: 0 3px 12px rgba(75, 53, 40, 0.04);
            min-width: 0;
        }

        .stat-card h3 {
            color: #89796c;
            font-size: 12px;
            font-weight: 600;
            margin: 0 0 13px;
        }

        .stat-card h2 {
            color: #513729;
            font-family: Georgia, serif;
            font-size: 27px;
            margin: 0;
            overflow-wrap: anywhere;
        }

        .stat-card .stat-note {
            color: #a1846b;
            font-size: 11px;
            margin-top: 8px;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        .dashboard-card {
            background: #fffdf9;
            border: 1px solid #eee5da;
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(75, 53, 40, 0.04);
            min-width: 0;
        }

        .card-heading {
            margin-bottom: 20px;
        }

        .card-heading h2 {
            font-family: Georgia, serif;
            color: #513729;
            font-size: 19px;
            margin: 0 0 6px;
        }

        .card-heading p {
            color: #9a897b;
            font-size: 12px;
            margin: 0;
        }

        .chart-container {
            position: relative;
            height: 280px;
            width: 100%;
        }

        .recent-orders {
            margin-bottom: 25px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .recent-orders table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .recent-orders th {
            background: #f5efe7;
            color: #6b5140;
            font-size: 12px;
            font-weight: 600;
            text-align: left;
            padding: 15px;
            border-bottom: 1px solid #e8ded2;
        }

        .recent-orders td {
            color: #65564b;
            font-size: 13px;
            padding: 15px;
            border-bottom: 1px solid #f0e9e0;
        }

        .recent-orders tbody tr:hover {
            background: #faf6f0;
        }

        .order-id {
            color: #78543a;
            font-weight: bold;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            background: #eee5da;
            color: #78543a;
        }

        .status.pending {
            background: #f6ecd8;
            color: #98713b;
        }

        .status.preparing {
            background: #e8eee1;
            color: #5e754d;
        }

        .status.served {
            background: #e4eee7;
            color: #54745c;
        }

        .status.cancelled {
            background: #f1e3df;
            color: #9b6558;
        }

        .status.scheduled {
            background: #e9e7f0;
            color: #70658d;
        }

        .empty-orders {
            color: #89796c;
            text-align: center;
            padding: 30px;
            font-size: 14px;
        }

        .loading,
        .error-message {
            color: #89796c;
            text-align: center;
            padding: 25px;
            font-size: 14px;
        }

        .error-message {
            color: #a33d32;
        }


        @media (max-width: 1200px) {

            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

        }

        @media (max-width: 950px) {

            .charts-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 768px) {

            .admin-main {
                margin-left: 180px;
                width: calc(100% - 180px);
                padding: 20px 12px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-card h2 {
                font-size: 22px;
            }

            .dashboard-header h1 {
                font-size: 25px;
            }

            .dashboard-card {
                padding: 17px;
            }

            .chart-container {
                height: 250px;
            }

        }

        @media (max-width: 480px) {

            .admin-main {
                margin-left: 0;
                width: 100%;
                padding: 18px 12px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

        }

    </style>

</head>

<body>

<?php include "sidebar.php"; ?>

<main class="admin-main">


    <div class="dashboard-header">

        <div>

            <h1>Admin Dashboard</h1>

            <p id="welcomeMessage">
                Loading dashboard...
            </p>

        </div>

        <div class="dashboard-date" id="dashboardDate">
            Loading date...
        </div>

    </div>


    <div class="stats-grid">

        <div class="stat-card">

            <h3>Total Orders</h3>

            <h2 id="totalOrders">0</h2>

            <div class="stat-note">
                All recorded orders
            </div>

        </div>

        <div class="stat-card">

            <h3>Pending Orders</h3>

            <h2 id="pendingOrders">0</h2>

            <div class="stat-note">
                Orders awaiting action
            </div>

        </div>

        <div class="stat-card">

            <h3>Pending Reservations</h3>

            <h2 id="pendingReservations">0</h2>

            <div class="stat-note">
                Reservations awaiting review
            </div>

        </div>

        <div class="stat-card">

            <h3>Available Menu Items</h3>

            <h2 id="totalMenuItems">0</h2>

            <div class="stat-note">
                Currently available items
            </div>

        </div>

        <div class="stat-card">

            <h3>Total Paid Sales</h3>

            <h2 id="totalSales">₱0.00</h2>

            <div class="stat-note">
                Orders with Paid status
            </div>

        </div>

    </div>


    <div class="charts-grid">

        <div class="dashboard-card">

            <div class="card-heading">

                <h2>Daily Sales</h2>

                <p>Paid order sales over the last 7 days</p>

            </div>

            <div class="chart-container">

                <canvas id="salesChart"></canvas>

            </div>

        </div>

        <div class="dashboard-card">

            <div class="card-heading">

                <h2>Order Status</h2>

                <p>Overview of all recorded orders</p>

            </div>

            <div class="chart-container">

                <canvas id="statusChart"></canvas>

            </div>

        </div>

    </div>


    <div class="dashboard-card recent-orders">

        <div class="card-heading">

            <h2>Recent Orders</h2>

            <p>The latest 5 orders received by the restaurant</p>

        </div>

        <div class="table-wrapper" id="recentOrdersContainer">

            <div class="loading">
                Loading recent orders...
            </div>

        </div>

    </div>

</main>

<script>

const API = "../../bellavista_backend/api/";

let salesChart = null;
let statusChart = null;

function escapeHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);

}

function formatPeso(value) {

    return "₱" + Number(value || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

}

function formatDate(value) {

    if (!value) {
        return "—";
    }

    const date = new Date(value.replace(" ", "T"));

    if (isNaN(date.getTime())) {
        return escapeHTML(value);
    }

    return date.toLocaleDateString("en-PH", {
        year: "numeric",
        month: "short",
        day: "2-digit"
    });

}

function renderRecentOrders(orders) {

    const container = document.getElementById(
        "recentOrdersContainer"
    );

    if (!orders.length) {

        container.innerHTML = `
            <div class="empty-orders">
                No orders have been placed yet.
            </div>
        `;

        return;

    }

    container.innerHTML = `

        <table>

            <thead>

                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>

            </thead>

            <tbody>

                ${orders.map(order => {

                    const status = String(
                        order.order_status || ""
                    );

                    const statusClass = status
                        .toLowerCase()
                        .replace(/[^a-z0-9_-]/g, "");

                    return `

                        <tr>

                            <td class="order-id">
                                #${Number(order.id)}
                            </td>

                            <td>
                                ${escapeHTML(order.customer_name || "Walk-in")}
                            </td>

                            <td>
                                ${formatPeso(order.total_amount)}
                            </td>

                            <td>
                                <span class="status ${statusClass}">
                                    ${escapeHTML(status)}
                                </span>
                            </td>

                            <td>
                                ${formatDate(order.created_at)}
                            </td>

                        </tr>

                    `;

                }).join("")}

            </tbody>

        </table>

    `;

}

function renderCharts(data) {

    if (typeof Chart === "undefined") {
        throw new Error("Chart.js could not be loaded.");
    }

    if (salesChart) {
        salesChart.destroy();
    }

    if (statusChart) {
        statusChart.destroy();
    }

    salesChart = new Chart(
        document.getElementById("salesChart"),
        {
            type: "line",

            data: {

                labels: data.daily_labels,

                datasets: [{

                    label: "Paid Sales",

                    data: data.daily_sales,

                    borderColor: "#78543a",

                    backgroundColor: "rgba(120, 84, 58, 0.12)",

                    borderWidth: 3,

                    fill: true,

                    tension: 0.35,

                    pointBackgroundColor: "#78543a",

                    pointRadius: 4,

                    pointHoverRadius: 6

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {

                        callbacks: {

                            label: function(context) {

                                return " " + formatPeso(context.raw);

                            }

                        }

                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {

                            callback: function(value) {
                                return "₱" + Number(value).toLocaleString("en-PH");
                            }

                        },

                        grid: {
                            color: "#f0e9e0"
                        }

                    },

                    x: {

                        grid: {
                            display: false
                        }

                    }

                }

            }

        }
    );

    const statuses = data.order_statuses;

    statusChart = new Chart(
        document.getElementById("statusChart"),
        {
            type: "doughnut",

            data: {

                labels: Object.keys(statuses),

                datasets: [{

                    data: Object.values(statuses),

                    backgroundColor: [
                        "#c49a58",
                        "#8b7969",
                        "#71805d",
                        "#54745c",
                        "#a96b5e"
                    ],

                    borderWidth: 2,

                    borderColor: "#fffdf9",

                    hoverOffset: 6

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                cutout: "65%",

                plugins: {

                    legend: {

                        position: "bottom",

                        labels: {

                            padding: 16,

                            usePointStyle: true,

                            pointStyle: "circle",

                            font: {
                                size: 11
                            }

                        }

                    }

                }

            }

        }
    );

}

async function loadDashboard() {

    const container = document.getElementById(
        "recentOrdersContainer"
    );

    try {

        const response = await fetch(
            API + "admin_dashboard.php",
            {
                method: "GET",
                credentials: "include",
                cache: "no-store"
            }
        );

        const result = await response.json();

        if (response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || "Unable to load dashboard."
            );
        }

        const data = result.data;
        const stats = data.stats;

        document.getElementById("welcomeMessage").textContent =
            "Welcome, " + data.staff_name + "! Here's an overview of your restaurant.";

        document.getElementById("dashboardDate").textContent =
            data.current_date;

        document.getElementById("totalOrders").textContent =
            Number(stats.total_orders).toLocaleString("en-PH");

        document.getElementById("pendingOrders").textContent =
            Number(stats.pending_orders).toLocaleString("en-PH");

        document.getElementById("pendingReservations").textContent =
            Number(stats.pending_reservations).toLocaleString("en-PH");

        document.getElementById("totalMenuItems").textContent =
            Number(stats.total_menu_items).toLocaleString("en-PH");

        document.getElementById("totalSales").textContent =
            formatPeso(stats.total_sales);

        renderCharts(data);
        renderRecentOrders(data.recent_orders || []);

    } catch (error) {

        console.error("Dashboard error:", error);

        container.innerHTML = `
            <div class="error-message">
                ${escapeHTML(error.message)}
            </div>
        `;

        document.getElementById("welcomeMessage").textContent =
            "Unable to load dashboard information.";

    }

}

loadDashboard();

</script>

</body>
</html>
