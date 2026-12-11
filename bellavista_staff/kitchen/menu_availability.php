
<?php

require_once "../../bellavista_backend/config/session.php";

startStaffSession();

if (
    !isset($_SESSION["staff_id"]) ||
    ($_SESSION["staff_role"] ?? "") !== "kitchen"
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

<title>Menu Availability | Bella Vista Dining</title>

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

button {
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
    padding: 35px;
}

.heading {
    margin-bottom: 25px;
}

.heading h1 {
    margin: 0 0 8px;
    color: #513729;
    font: 32px Georgia, serif;
}

.heading p {
    margin: 0;
    color: #8a796e;
    font-size: 14px;
}


.message {
    display: none;
    padding: 13px;
    margin-bottom: 20px;
    border-radius: 7px;
}

.message.show {
    display: block;
}

.message.success {
    background: #e7f2e5;
    color: #315c35;
}

.message.error {
    background: #f8e5e2;
    color: #a33d32;
}


.menu-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
}

.menu-card {
    overflow: hidden;
    background: white;
    border: 1px solid #e8dfd3;
    border-radius: 10px;
}

.menu-card img {
    display: block;
    width: 100%;
    height: 175px;
    object-fit: cover;
    background: #eee8df;
}

.menu-info {
    padding: 17px;
}

.menu-info h3 {
    margin: 0 0 8px;
    color: #513729;
    font-size: 17px;
}

.description {
    min-height: 35px;
    margin: 0 0 10px;
    color: #88786c;
    font-size: 12px;
    line-height: 1.5;
}

.price {
    margin-bottom: 12px;
    color: #68452f;
    font-size: 14px;
    font-weight: bold;
}

.status {
    display: inline-block;
    padding: 6px 10px;
    margin-bottom: 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: bold;
}

.status.available {
    background: #e5f1e5;
    color: #347143;
}

.status.unavailable {
    background: #f8e5e2;
    color: #a33d32;
}

.stock-button {
    width: 100%;
    padding: 11px;
    border: 0;
    border-radius: 6px;
    background: #a33d32;
    color: white;
    font-weight: bold;
}

.stock-button.make-available {
    background: #357444;
}

.stock-button:hover {
    opacity: .85;
}

.stock-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.loading,
.empty-menu {
    background: white;
    padding: 20px;
    border: 1px solid #e8dfd3;
    border-radius: 10px;
    color: #88786c;
    grid-column: 1 / -1;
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
    .menu-grid {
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

    .menu-grid {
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

    .menu-grid {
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

        <a href="dashboard.php">Order Dashboard</a>

        <a href="menu_availability.php" class="active">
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

    <div class="heading">

        <h1>Menu Availability</h1>

        <p>
            Manage which food items are available for customers to order.
        </p>

    </div>

    <div id="message" class="message"></div>

    <div class="menu-grid" id="menuGrid">

        <p class="loading">Loading menu items...</p>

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

const menuGrid = document.getElementById("menuGrid");
const messageBox = document.getElementById("message");

function escapeHTML(value) {

    return String(value ?? "").replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);

}

function formatPrice(value) {

    return Number(value).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

}

function showMessage(message, type = "success") {

    messageBox.textContent = message;
    messageBox.className = "message show " + type;

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });

}

async function loadCsrfToken() {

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

function renderMenuItems(items) {

    if (!items.length) {

        menuGrid.innerHTML = `
            <p class="empty-menu">
                No menu items found.
            </p>
        `;

        return;
    }

    menuGrid.innerHTML = items.map(item => {

        const available = Number(item.is_available) === 1;

        const image = item.image
            ? item.image
            : "../../bellavista_customer/assets/placeholder.png";

        return `

            <article class="menu-card">

                <img
                    src="${escapeHTML(image)}"
                    alt="${escapeHTML(item.item_name)}"
                    onerror="this.onerror=null;this.src='../../bellavista_customer/assets/placeholder.png';"
                >

                <div class="menu-info">

                    <h3>${escapeHTML(item.item_name)}</h3>

                    <p class="description">
                        ${escapeHTML(
                            item.description || "No description available."
                        )}
                    </p>

                    <div class="price">
                        ₱${formatPrice(item.price)}
                    </div>

                    <div>
                        <span class="status ${
                            available ? "available" : "unavailable"
                        }">
                            ${available ? "AVAILABLE" : "OUT OF STOCK"}
                        </span>
                    </div>

                    <button
                        type="button"
                        class="stock-button ${
                            available ? "" : "make-available"
                        }"
                        data-item-id="${Number(item.id)}"
                        data-availability="${available ? 0 : 1}"
                    >
                        ${
                            available
                                ? "Mark as Out of Stock"
                                : "Make Available"
                        }
                    </button>

                </div>

            </article>

        `;

    }).join("");

}

async function loadMenuItems() {

    try {

        const response = await fetch(
            API + "kitchen_menu_items.php",
            {
                method: "GET",
                credentials: "include",
                cache: "no-store"
            }
        );

        const data = await response.json();

        if (response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || "Unable to load menu items."
            );
        }

        renderMenuItems(data.items || []);

    } catch (error) {

        menuGrid.innerHTML = `
            <p class="empty-menu">
                ${escapeHTML(error.message)}
            </p>
        `;

    }

}

menuGrid.addEventListener("click", async function(event) {

    const button = event.target.closest(".stock-button");

    if (!button || button.disabled) {
        return;
    }

    const itemId = Number(button.dataset.itemId);
    const availability = Number(button.dataset.availability);

    const confirmation = availability === 1
        ? "Make this menu item available?"
        : "Mark this menu item as out of stock?";

    if (!confirm(confirmation)) {
        return;
    }

    button.disabled = true;
    button.textContent = "Updating...";

    try {

        const response = await fetch(
            API + "kitchen_update_availability.php",
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({
                    item_id: itemId,
                    availability: availability
                })
            }
        );

        const data = await response.json();

        if (response.status === 403) {
            throw new Error(
                data.message || "Your session or security token is invalid."
            );
        }

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || "Unable to update availability."
            );
        }

        csrfToken = data.csrf_token || csrfToken;

        showMessage(data.message, "success");

        await loadMenuItems();

    } catch (error) {

        showMessage(error.message, "error");

        button.disabled = false;
        button.textContent = availability === 1
            ? "Make Available"
            : "Mark as Out of Stock";

    }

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

            window.location.href = "../login.php";

        } catch (error) {

            showMessage(error.message, "error");

            button.disabled = false;
            button.textContent = "Yes, Log Out";

        }

    }
);


async function initializePage() {

    try {

        await loadCsrfToken();

        await loadMenuItems();

    } catch (error) {

        menuGrid.innerHTML = `
            <p class="empty-menu">
                ${escapeHTML(error.message)}
            </p>
        `;

    }

}

initializePage();

</script>

</body>
</html>
