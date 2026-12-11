
<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
$staffName = $_SESSION["staff_name"] ?? "Kitchen Staff";
?>

<style>
.kitchen-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 230px;
    height: 100vh;
    padding: 25px 15px;
    background: #4b3528;
    color: white;
    overflow-y: auto;
    z-index: 1000;
}

.kitchen-sidebar-logo {
    margin-bottom: 30px;
    text-align: center;
}

.kitchen-sidebar-logo h2 {
    font-family: Georgia, serif;
    font-size: 22px;
}

.kitchen-sidebar-logo p {
    margin-top: 6px;
    color: #d7c4ae;
    font-size: 10px;
    letter-spacing: 2px;
}

.kitchen-sidebar-welcome {
    margin-bottom: 22px;
    padding: 12px 10px;
    background: rgba(255,255,255,.08);
    border-radius: 6px;
    color: #e8d9c9;
    font-size: 12px;
    text-align: center;
    overflow-wrap: anywhere;
}

.kitchen-sidebar-links {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.kitchen-sidebar-links a {
    display: block;
    padding: 12px 14px;
    border-radius: 5px;
    color: #f5eee7;
    font-size: 13px;
    text-decoration: none;
    transition: background .2s;
}

.kitchen-sidebar-links a:hover,
.kitchen-sidebar-links a.active {
    background: #765238;
    color: white;
}

.kitchen-sidebar-links a.logout-link {
    margin-top: 15px;
    background: #68402f;
}

.kitchen-sidebar-links a.logout-link:hover {
    background: #8a493d;
}


.kitchen-logout-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2000;
    align-items: center;
    justify-content: center;
    padding: 15px;
    background: rgba(0, 0, 0, .55);
}

.kitchen-logout-modal.show {
    display: flex;
}

.kitchen-logout-content {
    width: 100%;
    max-width: 360px;
    padding: 25px;
    border-radius: 9px;
    background: #fffdf9;
    color: #44352b;
    text-align: center;
}

.kitchen-logout-content h3 {
    margin-bottom: 10px;
    color: #513729;
    font-family: Georgia, serif;
}

.kitchen-logout-content p {
    margin-bottom: 20px;
    color: #89796c;
    font-size: 13px;
    line-height: 1.5;
}

.kitchen-logout-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.kitchen-logout-actions button {
    padding: 10px 17px;
    border: 0;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.kitchen-cancel-logout {
    background: #eee7df;
    color: #684b35;
}

.kitchen-confirm-logout {
    background: #a33d32;
    color: white;
}

.kitchen-confirm-logout:disabled {
    opacity: .6;
    cursor: not-allowed;
}

@media(max-width:768px) {
    .kitchen-sidebar {
        width: 180px;
        padding: 20px 10px;
    }

    .kitchen-sidebar-logo h2 {
        font-size: 18px;
    }

    .kitchen-sidebar-links a {
        padding: 11px 10px;
        font-size: 12px;
    }
}

@media(max-width:520px) {
    .kitchen-sidebar {
        position: relative;
        width: 100%;
        height: auto;
        padding: 15px;
    }

    .kitchen-sidebar-logo {
        margin-bottom: 15px;
    }

    .kitchen-sidebar-welcome {
        margin-bottom: 12px;
    }

    .kitchen-sidebar-links {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
    }

    .kitchen-sidebar-links a.logout-link {
        margin-top: 0;
    }
}
</style>

<aside class="kitchen-sidebar">

    <div class="kitchen-sidebar-logo">
        <h2>BELLA VISTA</h2>
        <p>KITCHEN PORTAL</p>
    </div>

    <div class="kitchen-sidebar-welcome">
        Welcome,<br>
        <strong><?= htmlspecialchars($staffName, ENT_QUOTES, "UTF-8") ?></strong>
    </div>

    <nav class="kitchen-sidebar-links">

        <a href="dashboard.php"
           class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            Dashboard
        </a>

        <a href="allergen_detector.php"
           class="<?= $currentPage === 'allergen_detector.php' ? 'active' : '' ?>">
            Allergen Detector
        </a>

        <a href="menu_availability.php"
           class="<?= $currentPage === 'menu_availability.php' ? 'active' : '' ?>">
            Menu Availability
        </a>

        <a href="#" class="logout-link" onclick="openKitchenLogout(event)">
            Logout
        </a>

    </nav>

</aside>

<div class="kitchen-logout-modal" id="kitchenLogoutModal">

    <div class="kitchen-logout-content">

        <h3>Confirm Logout</h3>

        <p>Are you sure you want to log out of your kitchen account?</p>

        <div class="kitchen-logout-actions">

            <button
                type="button"
                class="kitchen-cancel-logout"
                onclick="closeKitchenLogout()">
                Cancel
            </button>

            <button
                type="button"
                class="kitchen-confirm-logout"
                id="confirmKitchenLogout"
                onclick="logoutKitchen()">
                Yes, Logout
            </button>

        </div>

    </div>

</div>

<script>
const KITCHEN_SIDEBAR_API = "../../bellavista_backend/api/";

function openKitchenLogout(event) {
    event.preventDefault();
    document.getElementById("kitchenLogoutModal").classList.add("show");
}

function closeKitchenLogout() {
    document.getElementById("kitchenLogoutModal").classList.remove("show");
}

async function logoutKitchen() {
    const button = document.getElementById("confirmKitchenLogout");

    button.disabled = true;
    button.textContent = "Logging out...";

    try {
        const tokenResponse = await fetch(
            KITCHEN_SIDEBAR_API + "staff_csrf.php",
            { credentials: "include" }
        );

        const tokenData = await tokenResponse.json();

        if (!tokenResponse.ok || !tokenData.csrf_token) {
            throw new Error("Unable to verify your session.");
        }

        const response = await fetch(
            KITCHEN_SIDEBAR_API + "staff_logout.php",
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": tokenData.csrf_token
                },
                body: JSON.stringify({})
            }
        );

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
