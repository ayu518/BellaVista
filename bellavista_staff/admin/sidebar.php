```php
<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
?>

<style>


.admin-sidebar {
    position: fixed !important;
    top: 0;
    left: 0;
    width: 230px;
    height: 100vh;
    padding: 25px 15px;
    background: #4b3528 !important;
    color: white !important;
    overflow-y: auto;
    z-index: 9999;
    display: block !important;
    visibility: visible !important;
}


.admin-sidebar .sidebar-logo {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    position: relative;
    width: 100%;
    margin: 0 0 30px;
    padding: 0;
    text-align: center;
}

.admin-sidebar .sidebar-logo h2 {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    margin: 0 !important;
    padding: 0 !important;
    color: #ffffff !important;
    font-family: Georgia, serif !important;
    font-size: 22px !important;
    line-height: 1.4;
    font-weight: bold;
}

.admin-sidebar .sidebar-logo p {
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    margin: 6px 0 0 !important;
    padding: 0 !important;
    color: #d7c4ae !important;
    font-size: 10px !important;
    letter-spacing: 2px;
    line-height: 1.5;
}


.sidebar-links {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.sidebar-links a {
    display: block;
    padding: 12px 14px;
    border-radius: 5px;
    color: #f5eee7;
    font-size: 13px;
    text-decoration: none;
    transition: background .2s;
}

.sidebar-links a:hover,
.sidebar-links a.active {
    background: #765238;
    color: white;
}

.sidebar-links a.logout-link {
    margin-top: 15px;
    background: #68402f;
}

.sidebar-links a.logout-link:hover {
    background: #8a493d;
}


.logout-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 20000;
    align-items: center;
    justify-content: center;
    padding: 15px;
    background: rgba(0, 0, 0, .55);
}

.logout-modal.show {
    display: flex;
}

.logout-modal-content {
    width: 100%;
    max-width: 360px;
    padding: 25px;
    border-radius: 9px;
    background: #fffdf9;
    color: #44352b;
    text-align: center;
}

.logout-modal-content h3 {
    margin: 0 0 10px;
    color: #513729;
    font-family: Georgia, serif;
}

.logout-modal-content p {
    margin: 0 0 20px;
    color: #89796c;
    font-size: 13px;
    line-height: 1.5;
}

.logout-modal-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.logout-modal-actions button {
    padding: 10px 17px;
    border: 0;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.cancel-logout {
    background: #eee7df;
    color: #684b35;
}

.confirm-logout {
    background: #a33d32;
    color: white;
}

.confirm-logout:disabled {
    opacity: .6;
    cursor: not-allowed;
}


@media(max-width:768px) {
    .admin-sidebar {
        width: 180px;
        padding: 20px 10px;
    }

    .admin-sidebar .sidebar-logo h2 {
        font-size: 18px !important;
    }

    .sidebar-links a {
        padding: 11px 10px;
        font-size: 12px;
    }
}


@media(max-width:520px) {
    .admin-sidebar {
        position: relative !important;
        width: 100%;
        height: auto;
        padding: 15px;
    }

    .admin-sidebar .sidebar-logo {
        margin-bottom: 15px;
    }

    .sidebar-links {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
    }

    .sidebar-links a.logout-link {
        margin-top: 0;
    }
}

</style>

<aside class="admin-sidebar">

    <div class="sidebar-logo">
        <h2>BELLA VISTA</h2>
        <p>ADMINISTRATION</p>
    </div>

    <nav class="sidebar-links">

        <a href="dashboard.php"
           class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="orders.php"
           class="<?= $currentPage === 'orders.php' ? 'active' : '' ?>">
            Orders
        </a>

        <a href="reservations.php"
           class="<?= $currentPage === 'reservations.php' ? 'active' : '' ?>">
            Reservations
        </a>

        <a href="tables.php"
           class="<?= $currentPage === 'tables.php' ? 'active' : '' ?>">
            Tables
        </a>

        <a href="menu.php"
           class="<?= $currentPage === 'menu.php' ? 'active' : '' ?>">
            Menu Management
        </a>

        <a href="allergens.php"
           class="<?= $currentPage === 'allergens.php' ? 'active' : '' ?>">
            Allergens
        </a>

        <a href="reports.php"
           class="<?= $currentPage === 'reports.php' ? 'active' : '' ?>">
            Reports
        </a>

        <a href="surplus.php"
           class="<?= $currentPage === 'surplus.php' ? 'active' : '' ?>">
            Food Surplus
        </a>

        <a href="performance.php"
           class="<?= $currentPage === 'performance.php' ? 'active' : '' ?>">
            Menu Performance
        </a>

        <a href="#" class="logout-link" onclick="openLogoutModal(event)">
            Logout
        </a>

    </nav>

</aside>


<div class="logout-modal" id="logoutModal">

    <div class="logout-modal-content">

        <h3>Confirm Logout</h3>

        <p>Are you sure you want to log out of your staff account?</p>

        <div class="logout-modal-actions">

            <button type="button"
                    class="cancel-logout"
                    onclick="closeLogoutModal()">
                Cancel
            </button>

            <button type="button"
                    class="confirm-logout"
                    id="confirmLogoutButton"
                    onclick="logoutStaff()">
                Yes, Logout
            </button>

        </div>

    </div>

</div>

<script>

const STAFF_API = "../../bellavista_backend/api/";

function openLogoutModal(event) {
    event.preventDefault();
    document.getElementById("logoutModal").classList.add("show");
}

function closeLogoutModal() {
    document.getElementById("logoutModal").classList.remove("show");
}

async function logoutStaff() {

    const button = document.getElementById("confirmLogoutButton");

    button.disabled = true;
    button.textContent = "Logging out...";

    try {

        const tokenResponse = await fetch(STAFF_API + "staff_csrf.php", {
            credentials: "include"
        });

        const tokenData = await tokenResponse.json();

        if (!tokenResponse.ok || !tokenData.csrf_token) {
            throw new Error("Unable to verify your session.");
        }

        const response = await fetch(STAFF_API + "staff_logout.php", {
            method: "POST",
            credentials: "include",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": tokenData.csrf_token
            },
            body: JSON.stringify({})
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Logout failed.");
        }

        window.location.href = "../index.php";

    } catch (error) {

        alert(error.message);

        button.disabled = false;
        button.textContent = "Yes, Logout";
    }
}

</script>
```