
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

$staffName = $_SESSION["staff_name"] ?? "Kitchen Staff";

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Allergen Management | Bella Vista Dining</title>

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


.section-box {
    background: white;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 22px;
    border: 1px solid #e8dfd3;
    box-shadow: 0 3px 12px rgba(0,0,0,.05);
}

.section-box h2 {
    color: #513729;
    margin: 0 0 10px;
    font-size: 21px;
}

.section-description {
    color: #88786c;
    font-size: 13px;
    margin-bottom: 20px;
    line-height: 1.6;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: bold;
}

input[type="text"],
select {
    width: 100%;
    padding: 12px;
    border: 1px solid #d8cec3;
    border-radius: 6px;
    margin-bottom: 17px;
    background: white;
    font-size: 14px;
}

input:focus,
select:focus {
    outline: none;
    border-color: #8b684b;
}

.option-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 10px;
    margin: 12px 0 20px;
}

.option {
    display: flex;
    align-items: center;
    gap: 9px;
    background: #faf8f5;
    border: 1px solid #e8dfd5;
    border-radius: 7px;
    padding: 11px;
    font-size: 13px;
    font-weight: normal;
    margin: 0;
}

.option input {
    accent-color: #765238;
    width: 16px;
    height: 16px;
}

.helper-text {
    color: #88786c;
    font-size: 12px;
    line-height: 1.5;
}

.action-button {
    background: #765238;
    color: white;
    border: none;
    padding: 12px 22px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: bold;
}

.action-button:hover {
    background: #543923;
}

.action-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.message {
    display: none;
    padding: 13px 16px;
    margin-bottom: 20px;
    border-radius: 7px;
    font-size: 14px;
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

.divider {
    border: none;
    border-top: 1px solid #eee5dc;
    margin: 24px 0;
}

.warning {
    background: #fff1df;
    color: #80501c;
    padding: 15px;
    border-radius: 8px;
    margin: 18px 0;
    font-size: 13px;
    line-height: 1.6;
}

.result-card {
    background: white;
    border: 1px solid #e8dfd3;
    border-left: 5px solid #a65b43;
    padding: 20px;
    border-radius: 9px;
    margin-bottom: 14px;
}

.result-card h3 {
    color: #704b32;
    margin: 0 0 12px;
}

.result-card p {
    font-size: 13px;
    line-height: 1.6;
}

.contains-warning {
    color: #a34d36;
    font-weight: bold;
}

.status {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.available {
    background: #e5f1e5;
    color: #347143;
}

.unavailable {
    background: #f8e5e2;
    color: #a33d32;
}

.no-results {
    background: #e7f2e5;
    color: #315c35;
    padding: 17px;
    border-radius: 8px;
    font-size: 14px;
}

.loading {
    color: #88786c;
    font-size: 14px;
    padding: 12px 0;
}


.logout-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.55);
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
    box-shadow: 0 10px 35px rgba(0,0,0,.2);
    animation: modalAppear .2s ease;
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


@media(max-width: 768px) {

    .sidebar {
        width: 180px;
        padding: 15px 10px;
    }

    .main {
        margin-left: 180px;
        padding: 20px 15px;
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

        <a href="menu_availability.php">Menu Availability</a>

        <a href="allergen_detector.php" class="active">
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

        <h1>Allergen Management</h1>

        <p>
            Manage ingredients and identify allergens in menu items.
        </p>

    </div>

    <div id="message" class="message"></div>


    <section class="section-box">

        <h2>1. Add a New Ingredient</h2>

        <p class="section-description">
            Register an ingredient and identify the allergens associated with it.
        </p>

        <form id="addIngredientForm">

            <label>Ingredient Name</label>

            <input
                type="text"
                name="ingredient_name"
                placeholder="Example: Peanut Butter"
                maxlength="100"
                required
            >

            <label>Associated Allergens</label>

            <div class="option-grid" id="addAllergenOptions">
                <p class="loading">Loading allergens...</p>
            </div>

            <button type="submit" class="action-button">
                Add Ingredient
            </button>

        </form>

    </section>


    <section class="section-box">

        <h2>2. Manage Ingredient Allergens</h2>

        <p class="section-description">
            Update the allergens associated with an existing ingredient.
        </p>

        <form id="selectIngredientForm">

            <label>Select Ingredient</label>

            <select id="ingredientSelect" required>
                <option value="">Choose an ingredient</option>
            </select>

            <button type="submit" class="action-button">
                Load Ingredient
            </button>

        </form>

        <div id="ingredientEditor"></div>

    </section>


    <section class="section-box">

        <h2>3. Assign Ingredients to a Menu Item</h2>

        <p class="section-description">
            Choose a menu item and select all ingredients used to prepare it.
        </p>

        <form id="selectMenuForm">

            <label>Select Menu Item</label>

            <select id="menuSelect" required>
                <option value="">Choose a menu item</option>
            </select>

            <button type="submit" class="action-button">
                Load Menu Item
            </button>

        </form>

        <div id="menuEditor"></div>

    </section>


    <section class="section-box">

        <h2>4. Detect Allergens in Menu Items</h2>

        <p class="section-description">
            Search for an allergen to identify menu items containing it.
        </p>

        <form id="detectAllergenForm">

            <label>Select Allergen</label>

            <select id="allergenSelect" required>
                <option value="">Choose an allergen</option>
            </select>

            <button type="submit" class="action-button">
                Detect Allergen
            </button>

        </form>

        <div id="detectorResults"></div>

    </section>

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

let allergens = [];
let ingredients = [];
let menuItems = [];

let assignedAllergens = [];
let assignedIngredients = [];

let selectedIngredient = 0;
let selectedMenuItem = 0;

let selectedAllergen = 0;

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

async function loadAllergenData() {

    const response = await fetch(
        API + "kitchen_allergen.php",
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
            data.message || "Unable to load allergen information."
        );
    }

    allergens = data.allergens || [];
    ingredients = data.ingredients || [];
    menuItems = data.menu_items || [];

    renderAllergenOptions();
    renderIngredientOptions();
    renderMenuOptions();
    renderDetectorOptions();

    const params = new URLSearchParams(window.location.search);

    const ingredientId = Number(params.get("ingredient_id") || 0);
    const menuItemId = Number(params.get("menu_item_id") || 0);
    const allergenId = Number(params.get("allergen_id") || 0);

    if (ingredientId) {
        await loadIngredientEditor(ingredientId);
    }

    if (menuItemId) {
        await loadMenuEditor(menuItemId);
    }

    if (allergenId) {
        await loadDetectorResults(allergenId);
    }

}

function renderAllergenOptions() {

    const container = document.getElementById("addAllergenOptions");

    if (!allergens.length) {
        container.innerHTML = `
            <p class="helper-text">
                No allergens have been registered.
            </p>
        `;
        return;
    }

    container.innerHTML = allergens.map(allergen => `

        <label class="option">

            <input
                type="checkbox"
                name="allergens"
                value="${Number(allergen.id)}"
            >

            ${escapeHTML(allergen.allergen_name)}

        </label>

    `).join("");

}

function renderIngredientOptions() {

    const select = document.getElementById("ingredientSelect");

    select.innerHTML = `
        <option value="">Choose an ingredient</option>
        ${ingredients.map(ingredient => `
            <option value="${Number(ingredient.id)}">
                ${escapeHTML(ingredient.ingredient_name)}
            </option>
        `).join("")}
    `;

}

function renderMenuOptions() {

    const select = document.getElementById("menuSelect");

    select.innerHTML = `
        <option value="">Choose a menu item</option>
        ${menuItems.map(item => `
            <option value="${Number(item.id)}">
                ${escapeHTML(item.item_name)}
            </option>
        `).join("")}
    `;

}

function renderDetectorOptions() {

    const select = document.getElementById("allergenSelect");

    select.innerHTML = `
        <option value="">Choose an allergen</option>
        ${allergens.map(allergen => `
            <option value="${Number(allergen.id)}">
                ${escapeHTML(allergen.allergen_name)}
            </option>
        `).join("")}
    `;

}

function getCheckedIds(container) {

    return Array.from(
        container.querySelectorAll('input[type="checkbox"]:checked')
    ).map(input => Number(input.value));

}

async function loadIngredientEditor(ingredientId) {

    selectedIngredient = ingredientId;

    document.getElementById("ingredientSelect").value = ingredientId;

    const response = await fetch(
        API + "kitchen_allergen.php?ingredient_id=" + ingredientId,
        {
            credentials: "include",
            cache: "no-store"
        }
    );

    const data = await response.json();

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Unable to load ingredient.");
    }

    assignedAllergens = data.assigned_allergens || [];

    const ingredient = ingredients.find(
        item => Number(item.id) === ingredientId
    );

    document.getElementById("ingredientEditor").innerHTML = `

        <hr class="divider">

        <form id="saveIngredientAllergensForm">

            <label>
                Allergens associated with
                ${escapeHTML(ingredient?.ingredient_name || "this ingredient")}
            </label>

            <div class="option-grid">

                ${allergens.map(allergen => `

                    <label class="option">

                        <input
                            type="checkbox"
                            name="allergens"
                            value="${Number(allergen.id)}"
                            ${assignedAllergens.includes(Number(allergen.id)) ? "checked" : ""}
                        >

                        ${escapeHTML(allergen.allergen_name)}

                    </label>

                `).join("")}

            </div>

            <button type="submit" class="action-button">
                Save Ingredient Allergens
            </button>

        </form>

    `;

}

async function loadMenuEditor(menuItemId) {

    selectedMenuItem = menuItemId;

    document.getElementById("menuSelect").value = menuItemId;

    const response = await fetch(
        API + "kitchen_allergen.php?menu_item_id=" + menuItemId,
        {
            credentials: "include",
            cache: "no-store"
        }
    );

    const data = await response.json();

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Unable to load menu item.");
    }

    assignedIngredients = data.assigned_ingredients || [];

    const menuItem = menuItems.find(
        item => Number(item.id) === menuItemId
    );

    document.getElementById("menuEditor").innerHTML = `

        <hr class="divider">

        <form id="saveMenuIngredientsForm">

            <label>
                Ingredients used in
                ${escapeHTML(menuItem?.item_name || "this menu item")}
            </label>

            ${
                ingredients.length
                    ? `
                        <div class="option-grid">

                            ${ingredients.map(ingredient => `

                                <label class="option">

                                    <input
                                        type="checkbox"
                                        name="ingredients"
                                        value="${Number(ingredient.id)}"
                                        ${assignedIngredients.includes(Number(ingredient.id)) ? "checked" : ""}
                                    >

                                    ${escapeHTML(ingredient.ingredient_name)}

                                </label>

                            `).join("")}

                        </div>

                        <p class="helper-text">
                            Saving replaces the previous ingredient list for this menu item.
                        </p>

                        <button type="submit" class="action-button">
                            Save Menu Item Ingredients
                        </button>
                    `
                    : `
                        <div class="no-results">
                            No ingredients registered yet. Add ingredients in Section 1 first.
                        </div>
                    `
            }

        </form>

    `;

}

async function loadDetectorResults(allergenId) {

    selectedAllergen = allergenId;

    document.getElementById("allergenSelect").value = allergenId;

    const response = await fetch(
        API + "kitchen_allergen.php?allergen_id=" + allergenId,
        {
            credentials: "include",
            cache: "no-store"
        }
    );

    const data = await response.json();

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Unable to detect allergen.");
    }

    const detectedItems = data.detected_items || [];
    const allergenName = data.selected_allergen_name;

    let html = `

        <hr class="divider">

        <h3>Results for: ${escapeHTML(allergenName)}</h3>

        <div class="warning">

            <strong>Important:</strong>

            Results are based on registered ingredient information.
            They do not guarantee that other items are allergen-free or
            prevent cross-contact during food preparation. Always verify
            ingredients and preparation procedures before serving.

        </div>

    `;

    if (!detectedItems.length) {

        html += `
            <div class="no-results">
                No menu items are currently recorded as containing this allergen.
            </div>
        `;

    } else {

        html += detectedItems.map(item => `

            <div class="result-card">

                <h3>${escapeHTML(item.item_name)}</h3>

                <p>
                    <strong>Category:</strong>
                    ${escapeHTML(item.category_name || "Uncategorized")}
                </p>

                <p>
                    <strong>Price:</strong>
                    ₱${Number(item.price).toLocaleString("en-PH", {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })}
                </p>

                <p>
                    <strong>Ingredients:</strong>
                    ${escapeHTML(item.ingredients || "No ingredients recorded")}
                </p>

                <p>
                    <strong>Availability:</strong>

                    ${
                        Number(item.is_available) === 1
                            ? '<span class="status available">AVAILABLE</span>'
                            : '<span class="status unavailable">OUT OF STOCK</span>'
                    }

                </p>

                <p class="contains-warning">
                    Contains registered allergen: ${escapeHTML(allergenName)}
                </p>

            </div>

        `).join("");

    }

    document.getElementById("detectorResults").innerHTML = html;

}

async function submitAction(payload) {

    const response = await fetch(
        API + "kitchen_allergen.php",
        {
            method: "POST",
            credentials: "include",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken
            },
            body: JSON.stringify(payload)
        }
    );

    const data = await response.json();

    if (response.status === 403) {
        throw new Error(
            data.message || "Your session or security token is invalid."
        );
    }

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Unable to save changes.");
    }

    csrfToken = data.csrf_token || csrfToken;

    return data;

}

document.getElementById("addIngredientForm").addEventListener(
    "submit",
    async function(event) {

        event.preventDefault();

        const form = this;
        const button = form.querySelector("button");

        const ingredientName = form.querySelector(
            '[name="ingredient_name"]'
        ).value.trim();

        const selectedAllergens = getCheckedIds(form);

        button.disabled = true;
        button.textContent = "Adding...";

        try {

            const data = await submitAction({
                action: "add_ingredient",
                ingredient_name: ingredientName,
                allergens: selectedAllergens
            });

            showMessage(data.message, "success");

            form.reset();

            await loadAllergenData();

        } catch (error) {

            showMessage(error.message, "error");

        } finally {

            button.disabled = false;
            button.textContent = "Add Ingredient";

        }

    }
);

document.getElementById("selectIngredientForm").addEventListener(
    "submit",
    async function(event) {

        event.preventDefault();

        const ingredientId = Number(
            document.getElementById("ingredientSelect").value
        );

        if (!ingredientId) {
            return;
        }

        try {

            await loadIngredientEditor(ingredientId);

        } catch (error) {

            showMessage(error.message, "error");

        }

    }
);

document.getElementById("ingredientEditor").addEventListener(
    "submit",
    async function(event) {

        if (event.target.id !== "saveIngredientAllergensForm") {
            return;
        }

        event.preventDefault();

        const form = event.target;
        const button = form.querySelector("button");

        button.disabled = true;
        button.textContent = "Saving...";

        try {

            const data = await submitAction({
                action: "save_ingredient_allergens",
                ingredient_id: selectedIngredient,
                allergens: getCheckedIds(form)
            });

            showMessage(data.message, "success");

            await loadAllergenData();

            await loadIngredientEditor(selectedIngredient);

        } catch (error) {

            showMessage(error.message, "error");

        } finally {

            button.disabled = false;
            button.textContent = "Save Ingredient Allergens";

        }

    }
);

document.getElementById("selectMenuForm").addEventListener(
    "submit",
    async function(event) {

        event.preventDefault();

        const menuItemId = Number(
            document.getElementById("menuSelect").value
        );

        if (!menuItemId) {
            return;
        }

        try {

            await loadMenuEditor(menuItemId);

        } catch (error) {

            showMessage(error.message, "error");

        }

    }
);

document.getElementById("menuEditor").addEventListener(
    "submit",
    async function(event) {

        if (event.target.id !== "saveMenuIngredientsForm") {
            return;
        }

        event.preventDefault();

        const form = event.target;
        const button = form.querySelector("button");

        button.disabled = true;
        button.textContent = "Saving...";

        try {

            const data = await submitAction({
                action: "save_menu_ingredients",
                menu_item_id: selectedMenuItem,
                ingredients: getCheckedIds(form)
            });

            showMessage(data.message, "success");

            await loadAllergenData();

            await loadMenuEditor(selectedMenuItem);

        } catch (error) {

            showMessage(error.message, "error");

        } finally {

            button.disabled = false;
            button.textContent = "Save Menu Item Ingredients";

        }

    }
);

document.getElementById("detectAllergenForm").addEventListener(
    "submit",
    async function(event) {

        event.preventDefault();

        const allergenId = Number(
            document.getElementById("allergenSelect").value
        );

        if (!allergenId) {
            return;
        }

        try {

            await loadDetectorResults(allergenId);

        } catch (error) {

            showMessage(error.message, "error");

        }

    }
);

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

        await loadAllergenData();

    } catch (error) {

        showMessage(error.message, "error");

    }

}

initializePage();

</script>

</body>
</html>
