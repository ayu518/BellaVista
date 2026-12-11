
<?php

require_once "../../bellavista_backend/config/session.php";

startStaffSession();

if (
    !isset($_SESSION["staff_id"]) ||
    ($_SESSION["staff_role"] ?? "") !== "kitchen"
) {
    header("Location: ../index.php");
    exit;
}

$staffName = $_SESSION["staff_name"] ?? "Kitchen Staff";

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Kitchen Dashboard | Bella Vista Dining</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f7f4ef;
    color: #403126;
    font-family: Arial, sans-serif;
}

button, select {
    font-family: inherit;
    cursor: pointer;
}


.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 230px;
    height: 100vh;
    background: #4b3528;
    padding: 25px 15px;
    display: flex;
    flex-direction: column;
    z-index: 1000;
}

.sidebar-logo {
    color: white;
    font-size: 19px;
    font-weight: bold;
    text-align: center;
    padding: 10px 5px 30px;
    border-bottom: 1px solid #705b4b;
    margin-bottom: 25px;
}

.sidebar-logo span {
    font-size: 12px;
    letter-spacing: 3px;
}

.sidebar-label {
    color: #cbb9a6;
    font-size: 11px;
    letter-spacing: 2px;
    margin: 0 10px 12px;
}

.sidebar-links {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.sidebar-links a {
    color: #f5eee7;
    text-decoration: none;
    padding: 13px 15px;
    border-radius: 7px;
    font-size: 14px;
    transition: 0.2s;
}

.sidebar-links a:hover,
.sidebar-links a.active {
    background: #8b684b;
    color: white;
}


.sidebar-logout {
    margin-top: auto;
    border-top: 1px solid #705b4b;
    padding-top: 15px;
}

.sidebar-logout button {
    display: block;
    width: 100%;
    background: transparent;
    border: none;
    color: #f5eee7;
    text-align: left;
    padding: 13px 15px;
    border-radius: 7px;
    font-size: 14px;
}

.sidebar-logout button:hover {
    background: #8b684b;
}


.main {
    margin-left: 230px;
    padding: 30px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.welcome {
    color: #78685e;
    font-size: 13px;
}

.heading h1 {
    margin: 0 0 7px;
    color: #513729;
    font: 32px Georgia, serif;
}

.heading p {
    margin: 0;
    color: #8a796e;
    font-size: 14px;
}

.refresh {
    padding: 11px 16px;
    background: white;
    color: #68452f;
    border: 1px solid #dfd2c4;
    border-radius: 6px;
}

.refresh:hover {
    background: #f5eee7;
}

.message {
    display: none;
    margin-bottom: 20px;
    padding: 13px;
    border-radius: 7px;
    font-size: 13px;
}

.message.show {
    display: block;
}

.message.success {
    background: #e7f2e5;
    color: #315c35;
}

.message.error {
    background: #fbe8e6;
    color: #8b2923;
}


.board {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    align-items: start;
}

.column {
    min-height: 350px;
    padding: 15px;
    background: #eee9e2;
    border-radius: 10px;
}

.column-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 3px 15px;
    margin-bottom: 15px;
    border-bottom: 1px solid #d9cdbf;
}

.column-header h2 {
    margin: 0;
    color: #513729;
    font-size: 16px;
}

.count {
    padding: 5px 10px;
    background: white;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}


.card {
    padding: 16px;
    margin-bottom: 14px;
    background: white;
    border: 1px solid #e8dfd3;
    border-radius: 9px;
}

.card-top {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 13px;
}

.card h3 {
    margin: 0;
    color: #68452f;
    font-size: 17px;
}

.date {
    color: #9a8b7e;
    font-size: 11px;
    text-align: right;
}

.details {
    padding-bottom: 12px;
    margin-bottom: 12px;
    border-bottom: 1px solid #eee8e1;
}

.details p {
    margin: 7px 0;
    color: #76675c;
    font-size: 13px;
    line-height: 1.5;
}

.details strong {
    color: #493a32;
}

.table-name {
    color: #68452f !important;
    font-weight: bold;
}

.food-heading {
    color: #513729;
    font-size: 13px;
}

.food-list {
    padding-left: 20px;
    color: #76675c;
    font-size: 13px;
    line-height: 1.8;
}

.notes {
    padding: 10px;
    margin-top: 12px;
    background: #faf6ef;
    border-radius: 6px;
    color: #80684f;
    font-size: 12px;
    line-height: 1.5;
}


.status-form {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 15px;
}

.status-form label {
    color: #6f5a49;
    font-size: 12px;
    font-weight: bold;
}

.status-form select {
    padding: 10px;
    background: white;
    border: 1px solid #ded2c5;
    border-radius: 6px;
}

.status-form button,
.claim-button {
    width: 100%;
    padding: 11px;
    background: #765238;
    color: white;
    border: 0;
    border-radius: 6px;
}

.status-form button:hover {
    background: #503725;
}

.status-form button:disabled,
.claim-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.claim-button {
    margin-top: 15px;
    background: #879b76;
}

.claim-button:hover {
    background: #718661;
}

.empty {
    padding: 25px 12px;
    background: rgba(255,255,255,.7);
    border-radius: 7px;
    color: #96877a;
    text-align: center;
    font-size: 13px;
}


.logout-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.55);
    z-index: 9999;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.logout-overlay.show {
    display: flex;
}

.logout-modal {
    background: #fffdf9;
    width: 100%;
    max-width: 400px;
    padding: 35px;
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 10px 35px rgba(0,0,0,0.2);
    animation: modalAppear 0.2s ease;
}

@keyframes modalAppear {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.logout-icon {
    font-size: 35px;
    margin-bottom: 15px;
}

.logout-modal h2 {
    color: #4b3528;
    font-size: 21px;
    margin: 0 0 12px;
}

.logout-modal p {
    color: #786b60;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 25px;
}

.logout-actions {
    display: flex;
    gap: 12px;
}

.logout-actions button {
    flex: 1;
    padding: 12px;
    border-radius: 7px;
    font-size: 14px;
    font-weight: bold;
}

.cancel-logout {
    background: #eee8df;
    color: #594333;
    border: 1px solid #ddd1c4;
}

.confirm-logout {
    background: #684a36;
    color: white;
    border: 1px solid #684a36;
}

.cancel-logout:hover {
    background: #e4dace;
}

.confirm-logout:hover {
    background: #503725;
}

.confirm-logout:disabled {
    opacity: .6;
    cursor: not-allowed;
}


@media(max-width: 1100px) {
    .board {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 768px) {
    .sidebar {
        width: 180px;
        padding: 15px 10px;
    }

    .main {
        margin-left: 180px;
        padding: 20px 15px;
    }

    .board {
        grid-template-columns: 1fr;
    }

    .heading h1 {
        font-size: 27px;
    }
}

@media(max-width: 520px) {
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
        padding: 15px;
    }

    .sidebar-logo {
        padding-bottom: 15px;
    }

    .sidebar-logout {
        margin-top: 15px;
    }

    .main {
        margin-left: 0;
        padding: 20px 15px;
    }

    .topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .board {
        grid-template-columns: 1fr;
    }
}
</style>

</head>

<body>


<aside class="sidebar">

    <div class="sidebar-logo">
        BELLA VISTA<br>
        <span>DINING</span>
    </div>

    <p class="sidebar-label">MAIN MENU</p>

    <div class="sidebar-links">

        <a href="dashboard.php" class="active">
            Order Dashboard
        </a>

        <a href="menu_availability.php">
            Menu Availability
        </a>

        <a href="allergen_detector.php">
            Allergen Management
        </a>

    </div>

    <div class="sidebar-logout">

        <button type="button" onclick="openLogoutModal()">
            ↪ Logout
        </button>

    </div>

</aside>


<main class="main">

    <div class="topbar">

        <div class="heading">
            <h1>Kitchen Order Board</h1>
            <p>Monitor incoming orders and manage food preparation.</p>
        </div>

        <div>
            <div class="welcome">
                Welcome, <?= htmlspecialchars($staffName, ENT_QUOTES, 'UTF-8') ?>
            </div>

            <br>

            <button class="refresh" type="button" onclick="loadOrders()">
                ↻ Refresh Orders
            </button>
        </div>

    </div>

    <div id="kitchenMessage" class="message"></div>

    <div id="ordersContainer">
        <p class="empty">Loading kitchen orders...</p>
    </div>

</main>


<div class="logout-overlay" id="logoutModal">

    <div class="logout-modal">

        <div class="logout-icon">↪</div>

        <h2>Are You Sure You Want to Log Out?</h2>

        <p>
            You will need to log in again to access your
            Bella Vista Dining account.
        </p>

        <div class="logout-actions">

            <button
                type="button"
                class="cancel-logout"
                onclick="closeLogoutModal()"
            >
                Cancel
            </button>

            <button
                type="button"
                class="confirm-logout"
                id="confirmLogout"
            >
                Yes, Log Out
            </button>

        </div>

    </div>

</div>

<script>

const API = "../../bellavista_backend/api/";

let csrfToken = "";
let isLoading = false;
let isUpdating = false;

const ordersContainer =
    document.getElementById("ordersContainer");

const messageBox =
    document.getElementById("kitchenMessage");

function escapeHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);

}

function showMessage(message, type = "success") {

    messageBox.textContent = message;
    messageBox.className = "message show " + type;

    window.setTimeout(() => {
        messageBox.className = "message";
    }, 5000);

}

async function getCsrfToken() {

    const response = await fetch(
        API + "staff_csrf.php",
        {
            credentials: "include"
        }
    );

    const data = await response.json();

    if (!response.ok || !data.csrf_token) {
        throw new Error("Unable to initialize security token.");
    }

    csrfToken = data.csrf_token;

}

function formatDate(value) {

    if (!value) return "N/A";

    const date = new Date(String(value).replace(" ", "T"));

    if (Number.isNaN(date.getTime())) {
        return escapeHTML(value);
    }

    return date.toLocaleString("en-PH", {
        month: "short",
        day: "2-digit",
        hour: "2-digit",
        minute: "2-digit"
    });

}

function renderOrder(order) {

    const items = Array.isArray(order.items)
        ? order.items
        : [];

    const foodItems = items.length
        ? items.map(item => `
            <li>
                ${escapeHTML(item.item_name)}
                × ${Number(item.quantity)}
            </li>
        `).join("")
        : "<li>No food items found.</li>";

    const isDineIn = order.order_type === "Dine-in";

    const reservationDetails = isDineIn ? `
        <p>
            <strong>Reservation:</strong>
            #${Number(order.reservation_id || 0)}
        </p>

        <p class="table-name">
            <strong>Table:</strong>
            ${escapeHTML(order.table_name || "Not assigned")}
        </p>
    ` : "";

    const notes = order.order_notes
        ? `
            <div class="notes">
                <strong>Special Notes:</strong><br>
                ${escapeHTML(order.order_notes).replace(/\n/g, "<br>")}
            </div>
        `
        : "";

    const isServed = order.order_status === "Served";

    const actionForm = isServed
        ? `
            <button
                type="button"
                class="claim-button"
                data-action="claim_order"
                data-order-id="${Number(order.id)}"
            >
                Mark as Claimed
            </button>
        `
        : `
            <form class="status-form" data-order-id="${Number(order.id)}">

                <label>Update Order Status</label>

                <select name="order_status" required>
                    ${["Pending", "Preparing", "Served", "Cancelled"].map(status => `
                        <option
                            value="${status}"
                            ${order.order_status === status ? "selected" : ""}
                        >
                            ${status}
                        </option>
                    `).join("")}
                </select>

                <button type="submit">
                    Update Status
                </button>

            </form>
        `;

    return `
        <article class="card">

            <div class="card-top">

                <h3>Order #${Number(order.id)}</h3>

                <span class="date">
                    ${formatDate(order.created_at)}
                </span>

            </div>

            <div class="details">

                <p>
                    <strong>Customer:</strong>
                    ${escapeHTML(order.customer_name || "Walk-in")}
                </p>

                <p>
                    <strong>Order Type:</strong>
                    ${escapeHTML(order.order_type || "N/A")}
                </p>

                ${reservationDetails}

            </div>

            <strong class="food-heading">Food Items</strong>

            <ul class="food-list">
                ${foodItems}
            </ul>

            ${notes}

            ${actionForm}

        </article>
    `;

}

function renderOrders(orders) {

    const panels = [
        { status: "Pending", title: "Pending" },
        { status: "Preparing", title: "Preparing" },
        { status: "Served", title: "Now Serving" }
    ];

    const html = `
        <div class="board">

            ${panels.map(panel => {

                const filtered = orders.filter(
                    order => order.order_status === panel.status
                );

                return `
                    <section class="column">

                        <div class="column-header">
                            <h2>${panel.title}</h2>
                            <span class="count">${filtered.length}</span>
                        </div>

                        ${
                            filtered.length
                                ? filtered.map(renderOrder).join("")
                                : `
                                    <div class="empty">
                                        No ${panel.title.toLowerCase()} orders right now.
                                    </div>
                                `
                        }

                    </section>
                `;

            }).join("")}

        </div>
    `;

    ordersContainer.innerHTML = html;

}

async function loadOrders() {

    if (isLoading || isUpdating) return;

    isLoading = true;

    try {

        const response = await fetch(
            API + "kitchen_orders.php",
            {
                method: "GET",
                credentials: "include",
                cache: "no-store"
            }
        );

        const data = await response.json();

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../index.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to load orders.");
        }

        renderOrders(data.orders || []);

    } catch (error) {

        ordersContainer.innerHTML = `
            <div class="empty">
                ${escapeHTML(error.message)}
            </div>
        `;

    } finally {

        isLoading = false;

    }

}

async function submitOrderAction(action, orderId, orderStatus = "") {

    if (isUpdating) return;

    isUpdating = true;

    try {

        const response = await fetch(
            API + "kitchen_update_order.php",
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({
                    action: action,
                    order_id: orderId,
                    order_status: orderStatus
                })
            }
        );

        const data = await response.json();

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../index.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to process order.");
        }

        if (data.csrf_token) {
            csrfToken = data.csrf_token;
        }

        showMessage(data.message || "Order updated successfully.");

    } catch (error) {

        showMessage(error.message, "error");

    } finally {

        isUpdating = false;

        await loadOrders();

    }

}

ordersContainer.addEventListener("submit", function(event) {

    const form = event.target.closest(".status-form");

    if (!form) return;

    event.preventDefault();

    const orderId = Number(form.dataset.orderId);

    const status = form.querySelector(
        '[name="order_status"]'
    ).value;

    submitOrderAction("update_status", orderId, status);

});

ordersContainer.addEventListener("click", function(event) {

    const button = event.target.closest(
        '[data-action="claim_order"]'
    );

    if (!button) return;

    const orderId = Number(button.dataset.orderId);

    if (!confirm("Mark this order as claimed?")) {
        return;
    }

    submitOrderAction("claim_order", orderId);

});

function openLogoutModal() {

    document.getElementById("logoutModal").classList.add("show");

}

function closeLogoutModal() {

    document.getElementById("logoutModal").classList.remove("show");

}

document.getElementById("logoutModal").addEventListener(
    "click",
    function(event) {

        if (event.target === this) {
            closeLogoutModal();
        }

    }
);

document.addEventListener("keydown", function(event) {

    if (event.key === "Escape") {
        closeLogoutModal();
    }

});

document.getElementById("confirmLogout").addEventListener(
    "click",
    async function() {

        const button = this;

        button.disabled = true;
        button.textContent = "Logging out...";

        try {

            const response = await fetch(
                API + "staff_logout.php",
                {
                    method: "POST",
                    credentials: "include",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken
                    }
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || "Unable to log out."
                );
            }

            window.location.href = "../index.php";

        } catch (error) {

            showMessage(error.message, "error");

            button.disabled = false;
            button.textContent = "Yes, Log Out";

        }

    }
);

async function initializeDashboard() {

    try {

        await getCsrfToken();
        await loadOrders();

    } catch (error) {

        ordersContainer.innerHTML = `
            <div class="empty">
                ${escapeHTML(error.message)}
            </div>
        `;

    }

}

initializeDashboard();

setInterval(() => {

    if (!document.hidden && !isUpdating) {
        loadOrders();
    }

}, 15000);

</script>

</body>
</html>
