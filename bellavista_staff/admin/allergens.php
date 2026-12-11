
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

<title>Allergen Management | Bella Vista Dining</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: #f7f3ed;
    color: #493a32;
    font-family: Arial, sans-serif;
}

.admin-main {
    margin-left: 230px;
    width: calc(100% - 230px);
    min-height: 100vh;
    padding: 35px;
}

.container {
    max-width: 1150px;
    margin: auto;
}

.page-heading {
    margin-bottom: 25px;
}

.page-heading h1 {
    margin: 0 0 10px;
    color: #4b3528;
    font: normal 28px Georgia, serif;
}

.page-heading p {
    margin: 0;
    color: #6b625b;
    font-size: 14px;
}

.section-box {
    padding: 25px;
    margin-bottom: 25px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.06);
}

.section-box h2 {
    margin: 0 0 10px;
    color: #4b3528;
    font: normal 22px Georgia, serif;
}

.section-description {
    margin-bottom: 20px;
    color: #756b63;
    font-size: 14px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    font-weight: bold;
}

input[type="text"],
select {
    width: 100%;
    padding: 12px;
    margin-bottom: 17px;
    border: 1px solid #d8cec3;
    border-radius: 6px;
    background: white;
    color: #493a32;
    font-size: 14px;
}

input:focus,
select:focus {
    outline: none;
    border-color: #8b684b;
}

.options-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 10px;
    margin: 12px 0 20px;
}

.option {
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 11px;
    margin: 0;
    border: 1px solid #e8dfd5;
    border-radius: 7px;
    background: #faf8f5;
    font-size: 14px;
    font-weight: normal;
    cursor: pointer;
}

.option input {
    width: 16px;
    height: 16px;
    accent-color: #765238;
}

.button {
    padding: 12px 22px;
    border: none;
    border-radius: 6px;
    background: #765238;
    color: white;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
}

.button:hover {
    background: #543923;
}

.button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.helper-text {
    margin-top: -8px;
    margin-bottom: 18px;
    color: #81766e;
    font-size: 13px;
}

.divider {
    margin: 25px 0;
    border: none;
    border-top: 1px solid #eee5dc;
}

.message {
    padding: 14px 17px;
    margin-bottom: 20px;
    border-radius: 7px;
    font-size: 14px;
}

.message.success {
    background: #e6f3e7;
    color: #315c35;
}

.message.error {
    background: #fff0ed;
    color: #923c30;
}

.warning {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    background: #fff1df;
    color: #80501c;
    font-size: 14px;
    line-height: 1.5;
}

.result-card {
    padding: 22px;
    margin-bottom: 15px;
    border-left: 5px solid #a65b43;
    border-radius: 10px;
    background: white;
    box-shadow: 0 3px 10px rgba(0,0,0,.06);
}

.result-card h3 {
    margin-top: 0;
    color: #4b3528;
}

.result-card p {
    font-size: 14px;
    line-height: 1.5;
}

.contains-warning {
    color: #a34d36;
    font-weight: bold;
}

.availability {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.available {
    background: #e6f3e7;
    color: #315c35;
}

.unavailable {
    background: #fbe7e4;
    color: #923c30;
}

.empty-state {
    padding: 18px;
    border-radius: 8px;
    background: #f7f3ed;
    color: #756b63;
    font-size: 14px;
}

@media(max-width: 768px) {
    .admin-main {
        margin-left: 180px;
        width: calc(100% - 180px);
        padding: 20px 12px;
    }

    .section-box {
        padding: 18px;
    }
}

@media(max-width: 520px) {
    .admin-main {
        margin-left: 0;
        width: 100%;
    }
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<main class="admin-main">

<div class="container">

    <div class="page-heading">
        <h1>Allergen Management</h1>

        <p>
            Manage ingredients, connect allergens to ingredients,
            and identify menu items that contain them.
        </p>
    </div>

    <div id="messageBox"></div>


    <section class="section-box">

        <h2>1. Add a New Ingredient</h2>

        <p class="section-description">
            Register an ingredient and identify which allergens it contains.
        </p>

        <form id="addIngredientForm">

            <label for="ingredientName">Ingredient Name</label>

            <input
                type="text"
                id="ingredientName"
                name="ingredient_name"
                placeholder="Example: Peanut Butter"
                maxlength="100"
                required
            >

            <label>Allergens Associated With This Ingredient</label>

            <p class="helper-text">
                Select all applicable allergens. You may leave them unchecked
                if the ingredient has no registered allergens.
            </p>

            <div class="options-grid" id="addAllergenOptions">
                <div class="empty-state">Loading allergens...</div>
            </div>

            <button type="submit" class="button" id="addIngredientButton">
                Add Ingredient
            </button>

        </form>

    </section>


    <section class="section-box">

        <h2>2. Manage Ingredient Allergens</h2>

        <p class="section-description">
            Select an existing ingredient and update its associated allergens.
        </p>

        <form id="selectIngredientForm">

            <label for="ingredientSelect">Select Ingredient</label>

            <select id="ingredientSelect" required>
                <option value="">Loading ingredients...</option>
            </select>

            <button type="submit" class="button">
                Load Ingredient
            </button>

        </form>

        <div id="ingredientEditor"></div>

    </section>


    <section class="section-box">

        <h2>3. Assign Ingredients to a Menu Item</h2>

        <p class="section-description">
            Select a menu item and check all ingredients used to prepare it.
        </p>

        <form id="selectMenuForm">

            <label for="menuSelect">Select Menu Item</label>

            <select id="menuSelect" required>
                <option value="">Loading menu items...</option>
            </select>

            <button type="submit" class="button">
                Load Menu Item
            </button>

        </form>

        <div id="menuEditor"></div>

    </section>


    <section class="section-box">

        <h2>4. Detect Allergens in Menu Items</h2>

        <p class="section-description">
            Select an allergen to find all menu items containing ingredients
            associated with it.
        </p>

        <form id="detectAllergenForm">

            <label for="allergenSelect">Select an Allergen</label>

            <select id="allergenSelect" required>
                <option value="">Loading allergens...</option>
            </select>

            <button type="submit" class="button">
                Detect Allergen
            </button>

        </form>

        <div id="detectorResults"></div>

    </section>

</div>

</main>

<script>

const API = "../../bellavista_backend/api/";

let csrfToken = "";

let allergens = [];
let ingredients = [];
let menuItems = [];

let assignedAllergens = [];
let assignedIngredients = [];

let selectedIngredientId = 0;
let selectedMenuItemId = 0;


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

    const box = document.getElementById("messageBox");

    box.innerHTML = `
        <div class="message ${type}">
            ${escapeHTML(message)}
        </div>
    `;

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}

function clearMessage() {
    document.getElementById("messageBox").innerHTML = "";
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


async function loadData(params = {}) {

    const query = new URLSearchParams();

    Object.entries(params).forEach(([key, value]) => {
        if (value) {
            query.set(key, value);
        }
    });

    const url = API + "admin_allergens.php" +
        (query.toString() ? "?" + query.toString() : "");

    const response = await fetch(url, {
        credentials: "include"
    });

    const result = await response.json();

    if (response.status === 401 || response.status === 403) {
        window.location.href = "../login.php";
        throw new Error("Access denied.");
    }

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Unable to load allergen data.");
    }

    return result.data;
}


async function sendAction(payload) {

    const response = await fetch(API + "admin_allergens.php", {
        method: "POST",
        credentials: "include",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken
        },
        body: JSON.stringify(payload)
    });

    const result = await response.json();

    if (response.status === 401 || response.status === 403) {
        window.location.href = "../login.php";
        throw new Error("Access denied.");
    }

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Unable to save information.");
    }

    if (result.data?.csrf_token) {
        csrfToken = result.data.csrf_token;
    }

    return result;
}

function renderCheckboxes(containerId, items, name, selectedIds = [], labelField = "") {

    const container = document.getElementById(containerId);

    if (!items.length) {
        container.innerHTML = `
            <div class="empty-state">
                No options are currently available.
            </div>
        `;
        return;
    }

    container.innerHTML = items.map(item => {

        const id = Number(item.id);
        const checked = selectedIds.includes(id);

        return `
            <label class="option">
                <input
                    type="checkbox"
                    name="${name}"
                    value="${id}"
                    ${checked ? "checked" : ""}
                >
                ${escapeHTML(item[labelField])}
            </label>
        `;

    }).join("");
}

function getCheckedValues(form, name) {

    return Array.from(
        form.querySelectorAll(`input[name="${name}"]:checked`)
    ).map(input => Number(input.value));
}

function renderSelect(selectId, items, placeholder, labelField, selectedId = 0) {

    const select = document.getElementById(selectId);

    select.innerHTML = `
        <option value="">${escapeHTML(placeholder)}</option>

        ${items.map(item => `
            <option
                value="${Number(item.id)}"
                ${Number(item.id) === Number(selectedId) ? "selected" : ""}
            >
                ${escapeHTML(item[labelField])}
            </option>
        `).join("")}
    `;
}


async function initializePage() {

    try {

        await loadCsrfToken();

        const data = await loadData();

        allergens = data.allergens || [];
        ingredients = data.ingredients || [];
        menuItems = data.menu_items || [];

        renderCheckboxes(
            "addAllergenOptions",
            allergens,
            "allergens",
            [],
            "allergen_name"
        );

        renderSelect(
            "ingredientSelect",
            ingredients,
            "Choose an ingredient",
            "ingredient_name"
        );

        renderSelect(
            "menuSelect",
            menuItems,
            "Choose a menu item",
            "item_name"
        );

        renderSelect(
            "allergenSelect",
            allergens,
            "Choose an allergen",
            "allergen_name"
        );

    } catch (error) {

        showMessage(error.message, "error");

        document.getElementById("addAllergenOptions").innerHTML = `
            <div class="empty-state">Unable to load allergen options.</div>
        `;
    }
}


document.getElementById("addIngredientForm").addEventListener(
    "submit",
    async function(event) {

        event.preventDefault();
        clearMessage();

        const form = event.target;
        const button = document.getElementById("addIngredientButton");

        const ingredientName = document.getElementById("ingredientName").value.trim();

        const selected = getCheckedValues(form, "allergens");

        button.disabled = true;
        button.textContent = "Adding...";

        try {

            const result = await sendAction({
                action: "add_ingredient",
                ingredient_name: ingredientName,
                allergens: selected
            });

            form.reset();

            showMessage(result.message);

            await refreshAllData();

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
        clearMessage();

        const ingredientId = Number(
            document.getElementById("ingredientSelect").value
        );

        if (!ingredientId) {
            showMessage("Please select an ingredient.", "error");
            return;
        }

        try {

            const data = await loadData({
                ingredient_id: ingredientId
            });

            selectedIngredientId = ingredientId;
            assignedAllergens = data.assigned_allergens || [];

            const ingredient = ingredients.find(
                item => Number(item.id) === ingredientId
            );

            document.getElementById("ingredientEditor").innerHTML = `
                <hr class="divider">

                <form id="saveIngredientAllergensForm">

                    <h3>
                        Allergens for ${escapeHTML(ingredient?.ingredient_name || "Selected Ingredient")}
                    </h3>

                    <p class="helper-text">
                        Select all allergens associated with this ingredient.
                    </p>

                    <div class="options-grid" id="editAllergenOptions"></div>

                    <button type="submit" class="button" id="saveIngredientButton">
                        Save Ingredient Allergens
                    </button>

                </form>
            `;

            renderCheckboxes(
                "editAllergenOptions",
                allergens,
                "allergens",
                assignedAllergens,
                "allergen_name"
            );

            document.getElementById("saveIngredientAllergensForm")
                .addEventListener("submit", saveIngredientAllergens);

        } catch (error) {

            showMessage(error.message, "error");
        }
    }
);


async function saveIngredientAllergens(event) {

    event.preventDefault();
    clearMessage();

    const form = event.target;
    const button = document.getElementById("saveIngredientButton");

    const selected = getCheckedValues(form, "allergens");

    button.disabled = true;
    button.textContent = "Saving...";

    try {

        const result = await sendAction({
            action: "save_ingredient_allergens",
            ingredient_id: selectedIngredientId,
            allergens: selected
        });

        showMessage(result.message);

        const data = await loadData({
            ingredient_id: selectedIngredientId
        });

        assignedAllergens = data.assigned_allergens || [];

        renderCheckboxes(
            "editAllergenOptions",
            allergens,
            "allergens",
            assignedAllergens,
            "allergen_name"
        );

    } catch (error) {

        showMessage(error.message, "error");

    } finally {

        button.disabled = false;
        button.textContent = "Save Ingredient Allergens";
    }
}


document.getElementById("selectMenuForm").addEventListener(
    "submit",
    async function(event) {

        event.preventDefault();
        clearMessage();

        const menuItemId = Number(
            document.getElementById("menuSelect").value
        );

        if (!menuItemId) {
            showMessage("Please select a menu item.", "error");
            return;
        }

        try {

            const data = await loadData({
                menu_item_id: menuItemId
            });

            selectedMenuItemId = menuItemId;
            assignedIngredients = data.assigned_ingredients || [];

            const menuItem = menuItems.find(
                item => Number(item.id) === menuItemId
            );

            document.getElementById("menuEditor").innerHTML = `
                <hr class="divider">

                <form id="saveMenuIngredientsForm">

                    <h3>
                        Ingredients for ${escapeHTML(menuItem?.item_name || "Selected Menu Item")}
                    </h3>

                    <p class="helper-text">
                        Check every ingredient used in preparing this dish.
                        Saving will replace its previous ingredient list.
                    </p>

                    <div class="options-grid" id="menuIngredientOptions"></div>

                    <button type="submit" class="button" id="saveMenuButton">
                        Save Menu Item Ingredients
                    </button>

                </form>
            `;

            renderCheckboxes(
                "menuIngredientOptions",
                ingredients,
                "ingredients",
                assignedIngredients,
                "ingredient_name"
            );

            document.getElementById("saveMenuIngredientsForm")
                .addEventListener("submit", saveMenuIngredients);

        } catch (error) {

            showMessage(error.message, "error");
        }
    }
);

async function saveMenuIngredients(event) {

    event.preventDefault();
    clearMessage();

    const form = event.target;
    const button = document.getElementById("saveMenuButton");

    const selected = getCheckedValues(form, "ingredients");

    button.disabled = true;
    button.textContent = "Saving...";

    try {

        const result = await sendAction({
            action: "save_menu_ingredients",
            menu_item_id: selectedMenuItemId,
            ingredients: selected
        });

        showMessage(result.message);

        const data = await loadData({
            menu_item_id: selectedMenuItemId
        });

        assignedIngredients = data.assigned_ingredients || [];

        renderCheckboxes(
            "menuIngredientOptions",
            ingredients,
            "ingredients",
            assignedIngredients,
            "ingredient_name"
        );

    } catch (error) {

        showMessage(error.message, "error");

    } finally {

        button.disabled = false;
        button.textContent = "Save Menu Item Ingredients";
    }
}


document.getElementById("detectAllergenForm").addEventListener(
    "submit",
    async function(event) {

        event.preventDefault();
        clearMessage();

        const allergenId = Number(
            document.getElementById("allergenSelect").value
        );

        if (!allergenId) {
            showMessage("Please select an allergen.", "error");
            return;
        }

        const results = document.getElementById("detectorResults");

        results.innerHTML = `
            <div class="empty-state">Checking menu items...</div>
        `;

        try {

            const data = await loadData({
                allergen_id: allergenId
            });

            renderDetectedItems(data);

        } catch (error) {

            results.innerHTML = `
                <div class="message error">
                    ${escapeHTML(error.message)}
                </div>
            `;
        }
    }
);


function renderDetectedItems(data) {

    const results = document.getElementById("detectorResults");

    const detectedItems = data.detected_items || [];
    const allergenName = data.selected_allergen_name || "";

    let html = `
        <hr class="divider">

        <h3>Results for: ${escapeHTML(allergenName)}</h3>

        <div class="warning">
            <strong>Important:</strong>
            These results are based on registered ingredient information.
            They do not guarantee that other items are allergen-free or
            prevent cross-contact during food preparation. Customers should
            inform restaurant staff about their allergies.
        </div>
    `;

    if (detectedItems.length === 0) {

        html += `
            <div class="empty-state">
                No menu items are currently recorded as containing this allergen.
            </div>
        `;

        results.innerHTML = html;
        return;
    }

    detectedItems.forEach(item => {

        const available = Number(item.is_available) === 1;

        html += `
            <div class="result-card">

                <h3>${escapeHTML(item.item_name)}</h3>

                <p>
                    <strong>Category:</strong>
                    ${escapeHTML(item.category_name || "Uncategorized")}
                </p>

                <p>
                    <strong>Price:</strong>
                    ₱${Number(item.price || 0).toLocaleString("en-PH", {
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

                    <span class="availability ${available ? "available" : "unavailable"}">
                        ${available ? "Available" : "Out of Stock"}
                    </span>
                </p>

                <p class="contains-warning">
                    Contains registered allergen: ${escapeHTML(allergenName)}
                </p>

            </div>
        `;
    });

    results.innerHTML = html;
}

async function refreshAllData() {

    const data = await loadData();

    allergens = data.allergens || [];
    ingredients = data.ingredients || [];
    menuItems = data.menu_items || [];

    renderCheckboxes(
        "addAllergenOptions",
        allergens,
        "allergens",
        [],
        "allergen_name"
    );

    renderSelect(
        "ingredientSelect",
        ingredients,
        "Choose an ingredient",
        "ingredient_name"
    );

    renderSelect(
        "menuSelect",
        menuItems,
        "Choose a menu item",
        "item_name"
    );

    renderSelect(
        "allergenSelect",
        allergens,
        "Choose an allergen",
        "allergen_name"
    );

    document.getElementById("ingredientEditor").innerHTML = "";
    document.getElementById("menuEditor").innerHTML = "";
    document.getElementById("detectorResults").innerHTML = "";

    selectedIngredientId = 0;
    selectedMenuItemId = 0;
}


initializePage();

</script>

</body>
</html>
