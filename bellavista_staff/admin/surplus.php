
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
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Food Surplus | Bella Vista Dining</title>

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

button {
    cursor: pointer;
    font-family: inherit;
}

.admin-main {
    margin-left: 230px;
    min-height: 100vh;
    padding: 35px;
}

.container {
    max-width: 1150px;
    margin: auto;
}

h1, h2, h3, h4 {
    color: #4b3528;
}

.page-title {
    margin: 0 0 8px;
    font-size: 29px;
}

.subtitle {
    color: #82756a;
    margin: 0 0 28px;
    font-size: 14px;
}

.message {
    display: none;
    padding: 13px 16px;
    border-radius: 7px;
    margin-bottom: 20px;
}

.message.success {
    display: block;
    background: #e6f3e7;
    color: #315c35;
}

.message.error {
    display: block;
    background: #f8e5e2;
    color: #a33d32;
}


.panel {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 3px 12px rgba(0,0,0,.05);
}

.panel h2 {
    font-size: 20px;
    margin: 0 0 8px;
}

.panel-description {
    color: #887b70;
    font-size: 13px;
    margin: 0 0 22px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0 20px;
}

.field {
    margin-bottom: 14px;
}

.field.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 8px;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ded5cb;
    border-radius: 6px;
    background: #fff;
    color: #493a32;
    font: 14px Arial, sans-serif;
}

textarea {
    min-height: 85px;
    resize: vertical;
}

input:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: #8b684b;
}

.primary-button {
    background: #684b35;
    color: white;
    border: 0;
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: bold;
}

.primary-button:hover {
    background: #4b3528;
}

.primary-button:disabled,
.delete-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}


.records-heading {
    margin: 30px 0 16px;
    font-size: 21px;
}

.records-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.record {
    background: white;
    padding: 22px;
    border: 1px solid #e9e0d6;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,.04);
    min-width: 0;
}

.record h3 {
    margin: 0 0 15px;
    font-size: 18px;
    overflow-wrap: anywhere;
}

.record p {
    color: #65594f;
    font-size: 13px;
    line-height: 1.6;
    margin: 8px 0;
    overflow-wrap: anywhere;
}

.record hr {
    border: 0;
    border-top: 1px solid #eee7df;
    margin: 18px 0;
}

.record h4 {
    margin: 0 0 15px;
}

.status {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
    background: #eee8df;
    color: #684b35;
}

.status.safe {
    background: #e5f1e5;
    color: #347143;
}

.status.unsafe,
.status.expired {
    background: #f8e5e2;
    color: #a33d32;
}

.status.pending {
    background: #fff1df;
    color: #80501c;
}

.delete-button {
    width: 100%;
    margin-top: 10px;
    padding: 12px 20px;
    background: #a33d32;
    color: white;
    border: 0;
    border-radius: 6px;
    font-size: 13px;
    font-weight: bold;
}

.delete-button:hover {
    background: #842e26;
}

.empty {
    background: white;
    padding: 25px;
    border-radius: 9px;
    color: #82756a;
    grid-column: 1 / -1;
    text-align: center;
}

.loading {
    color: #82756a;
    text-align: center;
    padding: 25px;
    grid-column: 1 / -1;
}


@media(max-width: 1000px) {
    .records-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 768px) {
    .admin-main {
        margin-left: 180px;
        padding: 22px 15px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .field.full {
        grid-column: auto;
    }
}

@media(max-width: 520px) {
    .admin-main {
        margin-left: 0;
        padding: 20px 14px;
    }

    .panel {
        padding: 18px;
    }
}

</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<main class="admin-main">

<div class="container">

    <h1 class="page-title">Food Surplus Tracking</h1>

    <p class="subtitle">
        Record leftover food, assess its safety, and manage its allocation.
    </p>

    <div id="message" class="message"></div>


    <section class="panel">

        <h2>Record Food Surplus</h2>

        <p class="panel-description">
            Enter the details of leftover food after preparation.
        </p>

        <form id="addForm">

            <div class="form-grid">

                <div class="field">
                    <label for="itemName">Food Item Name</label>

                    <input
                        type="text"
                        id="itemName"
                        maxlength="150"
                        required
                    >
                </div>

                <div class="field">
                    <label for="menuItem">Related Menu Item</label>

                    <select id="menuItem">
                        <option value="">
                            Not linked to a menu item
                        </option>
                    </select>
                </div>

                <div class="field">
                    <label for="quantity">Quantity</label>

                    <input
                        type="number"
                        id="quantity"
                        min="1"
                        required
                    >
                </div>

                <div class="field">
                    <label for="preparationTime">
                        Preparation Date and Time
                    </label>

                    <input
                        type="datetime-local"
                        id="preparationTime"
                        required
                    >
                </div>

                <div class="field">
                    <label for="safeUntil">Safe Until</label>

                    <input
                        type="datetime-local"
                        id="safeUntil"
                    >
                </div>

                <div class="field full">
                    <label for="notes">Notes</label>

                    <textarea
                        id="notes"
                        maxlength="5000"
                        placeholder="Additional information..."
                    ></textarea>
                </div>

            </div>

            <button type="submit" class="primary-button" id="addButton">
                Record Surplus
            </button>

        </form>

    </section>


    <h2 class="records-heading">Surplus Records</h2>

    <div id="recordsGrid" class="records-grid">

        <div class="loading">
            Loading surplus records...
        </div>

    </div>

</div>

</main>

<script>

const API_URL = "../../bellavista_backend/api/admin_surplus.php";
const CSRF_URL = "../../bellavista_backend/api/staff_csrf.php";

const messageBox = document.getElementById("message");
const recordsGrid = document.getElementById("recordsGrid");
const menuSelect = document.getElementById("menuItem");

let csrfToken = "";

function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}

function showMessage(message, type = "success") {

    messageBox.textContent = message;
    messageBox.className = "message " + type;

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}

function formatDate(value) {

    if (!value) {
        return "Not specified";
    }

    const date = new Date(String(value).replace(" ", "T"));

    if (Number.isNaN(date.getTime())) {
        return escapeHTML(value);
    }

    return date.toLocaleString("en-PH", {
        year: "numeric",
        month: "short",
        day: "numeric",
        hour: "numeric",
        minute: "2-digit"
    });
}

function getSafetyClass(status) {

    if (status === "Approved safe") {
        return "safe";
    }

    if (status === "Unsafe") {
        return "unsafe";
    }

    if (status === "Expired") {
        return "expired";
    }

    return "pending";
}

function updateCsrfToken(token) {

    if (token) {
        csrfToken = token;
    }
}

async function loadCsrfToken() {

    const response = await fetch(CSRF_URL, {
        credentials: "include"
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error("Unable to initialize security token.");
    }

    updateCsrfToken(result.csrf_token);
}

async function postAction(data) {

    const response = await fetch(API_URL, {
        method: "POST",
        credentials: "include",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken
        },
        body: JSON.stringify(data)
    });

    const result = await response.json();

    if (response.status === 401 || response.status === 403) {
        window.location.href = "../login.php";
        throw new Error("Your session has expired. Please log in again.");
    }

    if (result.csrf_token) {
        updateCsrfToken(result.csrf_token);
    }

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Request failed.");
    }

    return result;
}

async function loadRecords() {

    try {

        const response = await fetch(API_URL, {
            method: "GET",
            credentials: "include",
            headers: {
                "Accept": "application/json"
            }
        });

        const result = await response.json();

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        if (!response.ok || !result.success) {
            throw new Error(result.message || "Unable to load surplus records.");
        }

        renderMenus(result.data.menus || []);
        renderRecords(result.data.records || []);

    } catch (error) {

        recordsGrid.innerHTML = `
            <div class="empty">
                ${escapeHTML(error.message)}
            </div>
        `;
    }
}

function renderMenus(menus) {

    const currentValue = menuSelect.value;

    menuSelect.innerHTML = `
        <option value="">Not linked to a menu item</option>
    `;

    menus.forEach(menu => {

        const option = document.createElement("option");

        option.value = menu.id;
        option.textContent = menu.item_name;

        menuSelect.appendChild(option);
    });

    if (menus.some(menu => String(menu.id) === currentValue)) {
        menuSelect.value = currentValue;
    }
}

function renderRecords(records) {

    if (!records.length) {

        recordsGrid.innerHTML = `
            <div class="empty">
                No surplus records available yet.
            </div>
        `;

        return;
    }

    recordsGrid.innerHTML = records.map(item => {

        const safety = item.safety_status || "Pending";
        const allocation = item.allocation || "Available";

        const safetyOptions = [
            "Pending",
            "Approved safe",
            "Unsafe",
            "Expired"
        ];

        const allocationOptions = [
            "Available",
            "Donation",
            "Staff Meal",
            "Disposed"
        ];

        return `
            <article class="record">

                <h3>${escapeHTML(item.item_name)}</h3>

                <p>
                    <strong>Quantity:</strong>
                    ${Number(item.quantity)}
                </p>

                <p>
                    <strong>Prepared:</strong>
                    ${formatDate(item.preparation_time)}
                </p>

                <p>
                    <strong>Safe Until:</strong>
                    ${formatDate(item.safe_until)}
                </p>

                <p>
                    <strong>Safety:</strong>
                    <span class="status ${getSafetyClass(safety)}">
                        ${escapeHTML(safety)}
                    </span>
                </p>

                <p>
                    <strong>Allocation:</strong>
                    ${escapeHTML(allocation)}
                </p>

                <p>
                    <strong>Recipient:</strong>
                    ${escapeHTML(item.recipient || "None")}
                </p>

                <p>
                    <strong>Notes:</strong>
                    ${escapeHTML(item.notes || "None")}
                </p>

                <hr>

                <h4>Update Record</h4>

                <form class="updateForm" data-id="${Number(item.id)}">

                    <div class="field">

                        <label>Safety Assessment</label>

                        <select name="safety_status" required>

                            ${safetyOptions.map(option => `
                                <option
                                    value="${escapeHTML(option)}"
                                    ${safety === option ? "selected" : ""}
                                >
                                    ${escapeHTML(option)}
                                </option>
                            `).join("")}

                        </select>

                    </div>

                    <div class="field">

                        <label>Food Allocation</label>

                        <select name="allocation" required>

                            ${allocationOptions.map(option => `
                                <option
                                    value="${escapeHTML(option)}"
                                    ${allocation === option ? "selected" : ""}
                                >
                                    ${escapeHTML(option)}
                                </option>
                            `).join("")}

                        </select>

                    </div>

                    <div class="field">

                        <label>Recipient</label>

                        <input
                            type="text"
                            name="recipient"
                            maxlength="150"
                            value="${escapeHTML(item.recipient || "")}"
                            placeholder="Recipient or organization"
                        >

                    </div>

                    <button type="submit" class="primary-button">
                        Update Record
                    </button>

                </form>

                <button
                    type="button"
                    class="delete-button"
                    data-delete-id="${Number(item.id)}"
                >
                    Remove Record
                </button>

            </article>
        `;

    }).join("");
}

document.getElementById("addForm").addEventListener("submit", async function(event) {

    event.preventDefault();

    const button = document.getElementById("addButton");

    button.disabled = true;
    button.textContent = "Saving...";

    try {

        const data = {
            action: "add_surplus",
            item_name: document.getElementById("itemName").value.trim(),
            menu_item_id: menuSelect.value,
            quantity: document.getElementById("quantity").value,
            preparation_time: document.getElementById("preparationTime").value,
            safe_until: document.getElementById("safeUntil").value,
            notes: document.getElementById("notes").value.trim()
        };

        const result = await postAction(data);

        this.reset();

        await loadRecords();

        showMessage(result.message);

    } catch (error) {

        showMessage(error.message, "error");

    } finally {

        button.disabled = false;
        button.textContent = "Record Surplus";
    }
});

recordsGrid.addEventListener("submit", async function(event) {

    const form = event.target.closest(".updateForm");

    if (!form) {
        return;
    }

    event.preventDefault();

    const button = form.querySelector("button[type='submit']");

    button.disabled = true;
    button.textContent = "Updating...";

    try {

        const formData = new FormData(form);

        const result = await postAction({
            action: "update_surplus",
            id: form.dataset.id,
            safety_status: formData.get("safety_status"),
            allocation: formData.get("allocation"),
            recipient: formData.get("recipient")
        });

        await loadRecords();

        showMessage(result.message);

    } catch (error) {

        showMessage(error.message, "error");

        button.disabled = false;
        button.textContent = "Update Record";
    }
});

recordsGrid.addEventListener("click", async function(event) {

    const button = event.target.closest("[data-delete-id]");

    if (!button) {
        return;
    }

    const id = Number(button.dataset.deleteId);

    if (!confirm("Are you sure you want to permanently remove this surplus record? This action cannot be undone.")) {
        return;
    }

    button.disabled = true;
    button.textContent = "Removing...";

    try {

        const result = await postAction({
            action: "delete_surplus",
            id: id
        });

        await loadRecords();

        showMessage(result.message);

    } catch (error) {

        showMessage(error.message, "error");

        button.disabled = false;
        button.textContent = "Remove Record";
    }
});

async function initializePage() {

    try {

        await loadCsrfToken();
        await loadRecords();

    } catch (error) {

        showMessage(error.message, "error");
    }
}

initializePage();

</script>

</body>
</html>
