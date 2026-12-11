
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

<title>Table Management | Bella Vista Dining</title>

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

.admin-main {
    display: block;
    margin-left: 230px;
    width: calc(100% - 230px);
    min-height: 100vh;
    padding: 35px;
    background: #f7f3ed;
}

.table-container {
    max-width: 1100px;
    margin: 0 auto;
}

.page-title {
    color: #4b3528;
    margin-top: 0;
}

.page-subtitle {
    color: #777;
    margin-bottom: 30px;
}

.admin-table-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 22px;
}

.admin-table-card {
    background: white;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

.admin-table-card h2 {
    color: #4b3528;
    margin-top: 0;
    margin-bottom: 15px;
}

.admin-table-card p {
    color: #555;
    line-height: 1.5;
    margin: 10px 0;
    font-size: 14px;
}

.admin-table-card select {
    width: 100%;
    padding: 10px;
    margin: 12px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    background: white;
}

.admin-table-card button {
    width: 100%;
}

.table-status {
    font-weight: bold;
    color: #684b35 !important;
}

.message {
    padding: 12px;
    margin-bottom: 20px;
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

.button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.empty-message {
    background: white;
    padding: 25px;
    border-radius: 10px;
    color: #777;
    text-align: center;
}

@media (max-width: 1000px) {
    .admin-table-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .admin-main {
        margin-left: 180px;
        width: calc(100% - 180px);
        padding: 20px 12px;
    }

    .admin-table-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 520px) {
    .admin-main {
        margin-left: 0;
        width: 100%;
        padding: 20px 12px;
    }
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<main class="admin-main">

    <div class="table-container">

        <h1 class="page-title">Table Management</h1>

        <p class="page-subtitle">
            Monitor and manage restaurant table availability.
        </p>

        <div id="messageBox"></div>

        <div class="admin-table-grid" id="tableGrid">
            <p class="empty-message">Loading restaurant tables...</p>
        </div>

    </div>

</main>

<script>
const API = "../../bellavista_backend/api/";

let csrfToken = "";
let tables = [];

const tableGrid = document.getElementById("tableGrid");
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

function showMessage(message, type = "success") {
    messageBox.innerHTML = `
        <div class="message ${type}">
            ${escapeHTML(message)}
        </div>
    `;

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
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

async function loadTables() {
    tableGrid.innerHTML = `
        <p class="empty-message">Loading restaurant tables...</p>
    `;

    try {
        const response = await fetch(API + "admin_tables.php", {
            credentials: "include"
        });

        const data = await response.json();

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to load tables.");
        }

        tables = data.data.tables || [];

        renderTables();

    } catch (error) {
        tableGrid.innerHTML = `
            <p class="empty-message">
                ${escapeHTML(error.message)}
            </p>
        `;
    }
}

function renderTables() {
    if (tables.length === 0) {
        tableGrid.innerHTML = `
            <p class="empty-message">No restaurant tables found.</p>
        `;
        return;
    }

    const statuses = [
        "Available",
        "Reserved",
        "Occupied",
        "Clean-up"
    ];

    tableGrid.innerHTML = tables.map(table => `
        <div class="admin-table-card">

            <h2>${escapeHTML(table.table_name)}</h2>

            <p>
                <strong>Type:</strong>
                ${escapeHTML(table.table_type)}
            </p>

            <p>
                <strong>Capacity:</strong>
                ${Number(table.min_capacity)}
                -
                ${Number(table.max_capacity)} guests
            </p>

            <p>
                <strong>Reservation Fee:</strong>
                ${peso(table.reservation_fee)}
            </p>

            <p class="table-status">
                Current Status:
                <span id="current-status-${Number(table.id)}">
                    ${escapeHTML(table.status)}
                </span>
            </p>

            <form onsubmit="updateTableStatus(event, ${Number(table.id)})">

                <select id="status-${Number(table.id)}" required>
                    ${statuses.map(status => `
                        <option
                            value="${status}"
                            ${table.status === status ? "selected" : ""}
                        >
                            ${status}
                        </option>
                    `).join("")}
                </select>

                <button
                    type="submit"
                    class="button"
                    id="update-${Number(table.id)}"
                >
                    Update Table
                </button>

            </form>

        </div>
    `).join("");
}

async function updateTableStatus(event, tableId) {
    event.preventDefault();

    const select = document.getElementById(`status-${tableId}`);
    const button = document.getElementById(`update-${tableId}`);

    const status = select.value;

    const currentTable = tables.find(
        table => Number(table.id) === Number(tableId)
    );

    if (!currentTable) {
        showMessage("Table not found.", "error");
        return;
    }

    if (currentTable.status === status) {
        showMessage("The table already has this status.", "error");
        return;
    }

    if (!confirm(`Change ${currentTable.table_name} status to ${status}?`)) {
        return;
    }

    button.disabled = true;
    button.textContent = "Updating...";

    try {
        const response = await fetch(API + "admin_tables.php", {
            method: "POST",
            credentials: "include",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify({
                table_id: tableId,
                status: status
            })
        });

        const data = await response.json();

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to update table.");
        }

        if (data.data && data.data.csrf_token) {
            csrfToken = data.data.csrf_token;
        }

        showMessage(data.message || "Table status updated successfully.");

        await loadTables();

    } catch (error) {
        showMessage(error.message, "error");

        button.disabled = false;
        button.textContent = "Update Table";
    }
}

async function initializePage() {
    try {
        await loadCsrfToken();
        await loadTables();

    } catch (error) {
        tableGrid.innerHTML = `
            <p class="empty-message">
                ${escapeHTML(error.message)}
            </p>
        `;
    }
}

initializePage();
</script>

</body>
</html>
