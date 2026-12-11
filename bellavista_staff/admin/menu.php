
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
<title>Menu Management | Bella Vista Dining</title>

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
    padding: 30px;
}

.menu-container {
    max-width: 1350px;
    margin: auto;
}

.page-heading {
    margin-bottom: 25px;
}

.page-heading h1 {
    margin: 0 0 6px;
    color: #513729;
    font: normal 30px Georgia, serif;
}

.page-heading p {
    margin: 0;
    color: #89796d;
    font-size: 13px;
}

.message {
    padding: 13px 16px;
    margin-bottom: 20px;
    border-radius: 7px;
    font-size: 13px;
}

.message.success {
    background: #eaf3e7;
    border: 1px solid #d2e3ca;
    color: #42633a;
}

.message.error {
    background: #fbe8e6;
    border: 1px solid #eac9c5;
    color: #a33d32;
}

.panel {
    padding: 23px;
    margin-bottom: 30px;
    background: #fff;
    border: 1px solid #eee5da;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(60,40,20,.04);
}

.panel h2,
.section-title {
    margin: 0 0 18px;
    color: #513729;
    font: normal 22px Georgia, serif;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px 18px;
}

.form-group {
    min-width: 0;
    margin-bottom: 12px;
}

.form-group.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    margin-bottom: 6px;
    color: #665346;
    font-size: 12px;
    font-weight: bold;
}

input,
select,
textarea {
    width: 100%;
    padding: 10px 11px;
    border: 1px solid #ded4c9;
    border-radius: 5px;
    background: white;
    color: #493a32;
    font: 13px Arial, sans-serif;
}

textarea {
    resize: vertical;
}

input:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: #9b795b;
}

small {
    display: block;
    margin-top: 6px;
    color: #89796d;
    font-size: 11px;
}

.image-preview {
    display: none;
    width: 150px;
    height: 105px;
    object-fit: cover;
    margin-top: 10px;
    border: 1px solid #eee5da;
    border-radius: 6px;
    background: #f7f3ed;
}

.button {
    padding: 10px 16px;
    border: 0;
    border-radius: 5px;
    background: #78543a;
    color: white;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
}

.button:hover {
    background: #513729;
}

.button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.menu-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 17px;
    align-items: start;
}

.menu-card {
    min-width: 0;
    overflow: hidden;
    background: white;
    border: 1px solid #eee5da;
    border-radius: 9px;
    box-shadow: 0 3px 10px rgba(60,40,20,.04);
    transition: .2s;
}

.menu-card:hover {
    box-shadow: 0 5px 15px rgba(60,40,20,.09);
}

.card-top {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 13px;
}

.card-top img {
    flex-shrink: 0;
    width: 95px;
    height: 95px;
    object-fit: cover;
    border-radius: 6px;
    background: #f7f3ed;
}

.card-info {
    min-width: 0;
    flex: 1;
}

.card-info h3 {
    margin: 0 0 5px;
    color: #513729;
    font: normal 17px Georgia, serif;
    overflow-wrap: anywhere;
}

.card-info p {
    margin: 0 0 5px;
    color: #89796d;
    font-size: 11px;
}

.price {
    color: #896447;
    font-size: 13px;
    font-weight: bold;
}

.cost-display {
    margin-top: 4px !important;
    font-size: 11px !important;
}

.status {
    display: inline-block;
    margin-top: 5px;
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: bold;
}

.available {
    background: #eaf3e7;
    color: #42633a;
}

.out-stock {
    background: #fbe8e6;
    color: #a33d32;
}

.card-actions {
    display: flex;
    gap: 8px;
    padding: 0 13px 13px;
}

.card-actions button {
    flex: 1;
    padding: 9px 7px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: bold;
    cursor: pointer;
}

.edit-toggle {
    border: 1px solid #78543a;
    background: #78543a;
    color: white;
}

.edit-toggle:hover {
    background: #513729;
}

.remove-button {
    border: 1px solid #d9aaa5;
    background: #fff2f0;
    color: #a33d32;
}

.remove-button:hover {
    background: #a33d32;
    color: white;
}

.card-actions button:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.edit-form {
    display: none;
    padding: 16px;
    border-top: 1px solid #eee5da;
    background: #fffdf9;
}

.edit-form.open {
    display: block;
}

.edit-form .form-grid {
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.edit-form .form-group {
    margin-bottom: 11px;
}

.edit-form .form-group.full {
    grid-column: 1 / -1;
}

.edit-form .button {
    width: 100%;
    margin-top: 5px;
}

.empty-state {
    grid-column: 1 / -1;
    padding: 35px;
    background: white;
    border: 1px solid #eee5da;
    border-radius: 8px;
    color: #89796d;
    text-align: center;
}

@media(max-width: 1250px) {
    .menu-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width: 768px) {
    .admin-main {
        margin-left: 180px;
        width: calc(100% - 180px);
        padding: 20px 12px;
    }

    .menu-grid {
        grid-template-columns: 1fr;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }
}

@media(max-width: 520px) {
    .admin-main {
        margin-left: 0;
        width: 100%;
        padding: 20px 12px;
    }

    .panel {
        padding: 16px;
    }

    .card-top img {
        width: 85px;
        height: 85px;
    }

    .edit-form .form-grid {
        grid-template-columns: 1fr;
    }

    .edit-form .form-group.full {
        grid-column: auto;
    }
}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<main class="admin-main">
<div class="menu-container">

    <div class="page-heading">
        <h1>Menu Management</h1>
        <p>Add menu items, update prices, and manage item availability.</p>
    </div>

    <div id="messageBox"></div>

    <section class="panel">
        <h2>Add New Menu Item</h2>

        <form id="addItemForm" enctype="multipart/form-data">

            <div class="form-grid">

                <div class="form-group">
                    <label>Food Name</label>
                    <input type="text" name="item_name"
                        placeholder="Example: Crispy Pata" required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" id="addCategory" required>
                        <option value="">Loading categories...</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description" rows="2"
                        placeholder="Describe the menu item"></textarea>
                </div>

                <div class="form-group">
                    <label>Selling Price (₱)</label>
                    <input type="number" name="price"
                        min="0.01" step="0.01" required>
                </div>

                <div class="form-group">
                    <label>Production Cost (₱)</label>
                    <input type="number" name="production_cost"
                        min="0" step="0.01" value="0.00" required>
                </div>

                <div class="form-group full">
                    <label>Food Image</label>
                    <input type="file" name="image" id="addImage"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <small>JPG, PNG, or WEBP. Maximum 5 MB.</small>
                    <img id="addImagePreview" class="image-preview"
                        alt="Selected food image preview">
                </div>

            </div>

            <button type="submit" class="button" id="addButton">
                Add Menu Item
            </button>

        </form>
    </section>

    <h2 class="section-title">Existing Menu Items</h2>

    <div class="menu-grid" id="menuGrid">
        <div class="empty-state">Loading menu items...</div>
    </div>

</div>
</main>

<script>
const API = "../../bellavista_backend/api/";

let csrfToken = "";
let categories = [];
let menuItems = [];

const messageBox = document.getElementById("messageBox");
const menuGrid = document.getElementById("menuGrid");
const addCategory = document.getElementById("addCategory");

const foodImages = {
    "crispy pata": "https://www.foxyfolksy.com/wp-content/uploads/2019/12/crispy-pata-640-500x500.jpg",
    "beef kare-kare": "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/beef_kare-kare.jpg",
    "grilled salmon": "https://cdn.prod.website-files.com/697085dbdcc21b73dfd7abcf/69d7502adcd4f3ad36db56d1_grilling%20av%20fisk%20laks%20filet.png",
    "caesar salad": "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/recipe_pics_v2/medium/easy_mostly_traditional_caesar_salad.jpg",
    "sinigang na hipon": "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/shrimp_sinigang.jpg",
    "mushroom soup": "https://itsonly.recipes/images/recipeimages/velvety-thyme-mushroom-soup.webp",
    "halo-halo cheesecake": "https://nolisoli.ph/wp-content/uploads/2020/09/118864591_119280789900498_967849344868413172_n.jpg",
    "fresh fruit shakes": "https://nebula.wsimg.com/2a71252e74586175c77a4fd781585e3b?AccessKeyId=8ED8CF7A975A528D273F&alloworigin=1&disposition=0",
    "iced teas": "https://s3.amazonaws.com/grocery-project/product_images/iced-tea-1493481-1.jpeg"
};

const fallbackImage =
    "https://placehold.co/400x300/f7f3ed/78543a?text=No+Image";

const allowedImageTypes = [
    "image/jpeg",
    "image/png",
    "image/webp"
];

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

    window.scrollTo({ top: 0, behavior: "smooth" });
}

function getFoodImage(item) {
    const name = String(item.item_name || "").toLowerCase().trim();
    return item.image || foodImages[name] || fallbackImage;
}

function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);

    if (!input.files || !input.files[0]) {
        return true;
    }

    const file = input.files[0];

    if (!allowedImageTypes.includes(file.type)) {
        alert("Only JPG, JPEG, PNG, and WEBP images are allowed.");
        input.value = "";
        return false;
    }

    if (file.size > 5 * 1024 * 1024) {
        alert("The image must not exceed 5 MB.");
        input.value = "";
        return false;
    }

    if (preview.dataset.objectUrl) {
        URL.revokeObjectURL(preview.dataset.objectUrl);
    }

    const objectUrl = URL.createObjectURL(file);

    preview.src = objectUrl;
    preview.dataset.objectUrl = objectUrl;
    preview.style.display = "block";

    return true;
}

document.getElementById("addImage").addEventListener("change", function() {
    previewImage(this, "addImagePreview");
});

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

async function loadMenu() {
    menuGrid.innerHTML = `
        <div class="empty-state">Loading menu items...</div>
    `;

    try {
        const response = await fetch(API + "admin_menu.php", {
            credentials: "include"
        });

        const data = await response.json();

        if (response.status === 401 || response.status === 403) {
            window.location.href = "../login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to load menu.");
        }

        categories = data.data.categories || [];
        menuItems = data.data.items || [];

        renderCategories();
        renderMenu();

    } catch (error) {
        menuGrid.innerHTML = `
            <div class="empty-state">${escapeHTML(error.message)}</div>
        `;
    }
}

function renderCategories() {
    addCategory.innerHTML = `
        <option value="">Select Category</option>
        ${categories.map(category => `
            <option value="${Number(category.id)}">
                ${escapeHTML(category.category_name)}
            </option>
        `).join("")}
    `;
}

function renderMenu() {
    if (menuItems.length === 0) {
        menuGrid.innerHTML = `
            <div class="empty-state">
                No menu items have been added yet.
            </div>
        `;
        return;
    }

    menuGrid.innerHTML = menuItems.map(item => {
        const id = Number(item.id);
        const available = Number(item.is_available) === 1;

        return `
            <article class="menu-card">

                <div class="card-top">

                    <img
                        src="${escapeHTML(getFoodImage(item))}"
                        alt="${escapeHTML(item.item_name)}"
                        onerror="this.onerror=null;this.src='${fallbackImage}'"
                    >

                    <div class="card-info">

                        <h3>${escapeHTML(item.item_name)}</h3>

                        <p>${escapeHTML(item.category_name || "Uncategorized")}</p>

                        <div class="price">
                            ${peso(item.price)}
                        </div>

                        <p class="cost-display">
                            Cost: ${peso(item.production_cost)}
                        </p>

                        <span class="status ${available ? "available" : "out-stock"}">
                            ${available ? "Available" : "Out of Stock"}
                        </span>

                    </div>
                </div>

                <div class="card-actions">

                    <button
                        type="button"
                        class="edit-toggle"
                        onclick="toggleEdit(${id})"
                        id="toggle-${id}"
                    >
                        Edit Item
                    </button>

                    <button
                        type="button"
                        class="remove-button"
                        id="remove-${id}"
                        onclick="removeItemById(${id})"
                    >
                        Remove
                    </button>

                </div>

                <form
                    class="edit-form"
                    id="editForm-${id}"
                    enctype="multipart/form-data"
                    onsubmit="editItem(event, ${id})"
                >

                    <div class="form-group">
                        <label>Food Name</label>
                        <input
                            type="text"
                            name="item_name"
                            value="${escapeHTML(item.item_name)}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="2">${escapeHTML(item.description || "")}</textarea>
                    </div>

                    <div class="form-grid">

                        <div class="form-group">
                            <label>Category</label>
                            <select name="category_id" required>
                                ${categories.map(category => `
                                    <option
                                        value="${Number(category.id)}"
                                        ${Number(item.category_id) === Number(category.id) ? "selected" : ""}
                                    >
                                        ${escapeHTML(category.category_name)}
                                    </option>
                                `).join("")}
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Selling Price (₱)</label>
                            <input
                                type="number"
                                name="price"
                                min="0.01"
                                step="0.01"
                                value="${Number(item.price)}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Production Cost (₱)</label>
                            <input
                                type="number"
                                name="production_cost"
                                min="0"
                                step="0.01"
                                value="${Number(item.production_cost)}"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Availability</label>
                            <select name="is_available">
                                <option value="1" ${available ? "selected" : ""}>Available</option>
                                <option value="0" ${!available ? "selected" : ""}>Out of Stock</option>
                            </select>
                        </div>

                    </div>

                    <div class="form-group">
                        <label>Food Image</label>

                        <input
                            type="file"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            onchange="previewImage(this, 'editPreview-${id}')"
                        >

                        <small>
                            Choose a new image only if you want to replace the current one.
                            Maximum 5 MB.
                        </small>

                        <img
                            id="editPreview-${id}"
                            class="image-preview"
                            src="${escapeHTML(getFoodImage(item))}"
                            alt="Food image preview"
                            style="display:block;"
                            onerror="this.onerror=null;this.src='${fallbackImage}'"
                        >
                    </div>

                    <button
                        type="submit"
                        class="button"
                        id="edit-${id}"
                    >
                        Save Changes
                    </button>

                </form>

            </article>
        `;
    }).join("");
}

function toggleEdit(id) {
    const form = document.getElementById(`editForm-${id}`);
    const button = document.getElementById(`toggle-${id}`);

    if (!form || !button) return;

    const isOpen = form.classList.toggle("open");

    button.textContent = isOpen ? "Close Editor" : "Edit Item";

    if (isOpen) {
        form.scrollIntoView({
            behavior: "smooth",
            block: "nearest"
        });
    }
}

async function sendMenuAction(formData) {
    const response = await fetch(API + "admin_menu.php", {
        method: "POST",
        credentials: "include",
        headers: {
            "X-CSRF-TOKEN": csrfToken
        },
        body: formData
    });

    const data = await response.json();

    if (response.status === 401 || response.status === 403) {
        window.location.href = "../login.php";
        throw new Error("Access denied.");
    }

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Menu request failed.");
    }

    if (data.data && data.data.csrf_token) {
        csrfToken = data.data.csrf_token;
    }

    return data;
}

document.getElementById("addItemForm").addEventListener("submit", async function(event) {
    event.preventDefault();

    const form = event.target;
    const button = document.getElementById("addButton");
    const selectedImage = document.getElementById("addImage");

    if (selectedImage.files.length > 0) {
        if (!previewImage(selectedImage, "addImagePreview")) {
            return;
        }
    }

    const formData = new FormData(form);
    formData.append("action", "add_item");

    button.disabled = true;
    button.textContent = "Adding...";

    try {
        const data = await sendMenuAction(formData);

        form.reset();

        const preview = document.getElementById("addImagePreview");
        preview.style.display = "none";
        preview.removeAttribute("src");

        showMessage(data.message);

        await loadMenu();

    } catch (error) {
        showMessage(error.message, "error");

    } finally {
        button.disabled = false;
        button.textContent = "Add Menu Item";
    }
});

async function editItem(event, id) {
    event.preventDefault();

    const form = event.target;
    const button = document.getElementById(`edit-${id}`);
    const imageInput = form.querySelector('input[name="image"]');

    if (imageInput.files.length > 0) {
        if (!previewImage(imageInput, `editPreview-${id}`)) {
            return;
        }
    }

    const formData = new FormData(form);

    formData.append("action", "edit_item");
    formData.append("item_id", id);

    button.disabled = true;
    button.textContent = "Saving...";

    try {
        const data = await sendMenuAction(formData);

        showMessage(data.message);

        await loadMenu();

    } catch (error) {
        showMessage(error.message, "error");

    } finally {
        button.disabled = false;
        button.textContent = "Save Changes";
    }
}

async function removeItemById(id) {
    const item = menuItems.find(
        item => Number(item.id) === Number(id)
    );

    if (!item) {
        showMessage("Menu item not found.", "error");
        return;
    }

    if (!confirm(
        `Are you sure you want to remove "${item.item_name}" from the customer menu? Existing orders will be preserved.`
    )) {
        return;
    }

    const button = document.getElementById(`remove-${id}`);

    button.disabled = true;
    button.textContent = "Removing...";

    try {
        const formData = new FormData();

        formData.append("action", "remove_item");
        formData.append("item_id", id);

        const data = await sendMenuAction(formData);

        showMessage(data.message);

        await loadMenu();

    } catch (error) {
        showMessage(error.message, "error");

    } finally {
        button.disabled = false;
        button.textContent = "Remove";
    }
}

async function initializePage() {
    try {
        await loadCsrfToken();
        await loadMenu();

    } catch (error) {
        menuGrid.innerHTML = `
            <div class="empty-state">
                ${escapeHTML(error.message)}
            </div>
        `;
    }
}

initializePage();
</script>

</body>
</html>
