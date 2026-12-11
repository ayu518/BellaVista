
<?php
require_once "../bellavista_backend/config/session.php";

startCustomerSession();

if (
    !isset($_SESSION["customer_id"]) ||
    (int) $_SESSION["customer_id"] <= 0
) {
    header("Location: customer_login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Account | Bella Vista Dining</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    background: #f7f5f0;
    color: #44362d;
    font-family: Arial, sans-serif;
    line-height: 1.6;
}

a {
    text-decoration: none;
}



.navbar {
    position: sticky;
    top: 0;
    z-index: 100;
    background: #fffdf9;
    border-bottom: 1px solid #e9e1d7;
}

.nav-container {
    width: 92%;
    max-width: 1200px;
    min-height: 82px;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 22px;
}

.logo h2 {
    margin: 0;
    color: #513729;
    font: normal 27px Georgia, serif;
}

.logo span {
    display: block;
    color: #a1846b;
    font-size: 9px;
    letter-spacing: 3px;
}

.nav-links {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.nav-links a,
.nav-links button {
    color: #5e4b3e;
    font-size: 12px;
    font-weight: bold;
}

.nav-links a:hover,
.nav-links a.active {
    color: #a1846b;
}

.logout-button {
    padding: 10px 16px;
    border: 0;
    border-radius: 5px;
    background: #513729;
    color: white !important;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.logout-button:hover {
    background: #78543a;
}



.hero {
    padding: 48px 20px;
    background:
        linear-gradient(
            110deg,
            rgba(40, 27, 19, .88),
            rgba(72, 48, 31, .68)
        ),
        url("https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=2000&q=85")
        center/cover;
    color: white;
    text-align: center;
}

.hero .eyebrow {
    margin-bottom: 9px;
    color: #e1c9ad;
    font-size: 10px;
    letter-spacing: 4px;
}

.hero h1 {
    margin: 0;
    font: normal 40px Georgia, serif;
}

.hero p:last-child {
    margin-top: 10px;
    color: #f0e8df;
    font-size: 13px;
}



.main {
    width: 92%;
    max-width: 850px;
    margin: 45px auto 75px;
}

.page-heading {
    margin-bottom: 25px;
}

.page-heading h2 {
    color: #513729;
    font: normal 30px Georgia, serif;
}

.page-heading p {
    margin-top: 5px;
    color: #8b7767;
    font-size: 13px;
}

.account-card {
    padding: 32px;
    border: 1px solid #e9dfd2;
    border-radius: 9px;
    background: #fffdf9;
    box-shadow: 0 4px 16px rgba(67, 48, 34, .045);
}



.message {
    display: none;
    margin-bottom: 22px;
    padding: 13px 16px;
    border-radius: 6px;
    font-size: 12px;
    line-height: 1.7;
}

.message.error {
    display: block;
    border: 1px solid #e8c9c2;
    background: #f8e9e5;
    color: #8a4035;
}

.message.success {
    display: block;
    border: 1px solid #d5e4d0;
    background: #eaf2e7;
    color: #385a35;
}



.section-heading {
    margin-bottom: 22px;
}

.section-heading h3 {
    color: #513729;
    font: normal 22px Georgia, serif;
}

.section-heading p {
    margin-top: 4px;
    color: #8b7767;
    font-size: 11px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.form-group {
    min-width: 0;
    margin-bottom: 19px;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

label {
    display: block;
    margin-bottom: 8px;
    color: #574437;
    font-size: 12px;
    font-weight: bold;
}

.required {
    color: #b33a3a;
}

.optional {
    color: #998879;
    font-size: 10px;
    font-weight: normal;
}

input {
    width: 100%;
    height: 45px;
    padding: 11px 13px;
    border: 1px solid #e4d8ca;
    border-radius: 5px;
    outline: none;
    background: #fff;
    color: #493a32;
    font: 13px Arial, sans-serif;
    transition: border-color .2s, box-shadow .2s;
}

input:focus {
    border-color: #a1846b;
    box-shadow: 0 0 0 3px rgba(161, 132, 107, .12);
}

input::placeholder {
    color: #b3a79b;
}

.helper-text {
    margin-top: 7px;
    color: #8b7767;
    font-size: 10px;
    line-height: 1.6;
}



.password-note {
    margin-bottom: 20px;
    padding: 14px 16px;
    border-left: 3px solid #a1846b;
    border-radius: 4px;
    background: #f7f1e9;
    color: #6e5848;
    font-size: 11px;
    line-height: 1.8;
}



.divider {
    height: 1px;
    margin: 30px 0;
    background: #eee5da;
}

.save-button {
    width: 100%;
    min-height: 47px;
    margin-top: 8px;
    border: 0;
    border-radius: 5px;
    background: #78543a;
    color: white;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 1px;
    cursor: pointer;
    transition: background .2s;
}

.save-button:hover {
    background: #513729;
}

.save-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}



.back-link {
    display: inline-block;
    margin-top: 22px;
    color: #78543a;
    font-size: 12px;
    font-weight: bold;
}

.back-link:hover {
    color: #a1846b;
}



.footer {
    padding: 28px 15px;
    background: #30231c;
    color: #eee2d4;
    text-align: center;
    font-size: 11px;
    line-height: 1.9;
}



.modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 3000;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(35, 25, 18, .65);
}

.modal-box {
    width: 100%;
    max-width: 390px;
    padding: 32px 27px;
    border: 1px solid #e9dfd2;
    border-radius: 9px;
    background: #fffdf9;
    text-align: center;
}

.modal-box h2 {
    margin-bottom: 10px;
    color: #513729;
    font: normal 27px Georgia, serif;
}

.modal-box p {
    margin-bottom: 22px;
    color: #877667;
    font-size: 12px;
    line-height: 1.8;
}

.modal-buttons {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.modal-buttons button {
    min-height: 39px;
    padding: 9px 17px;
    border: 1px solid #513729;
    border-radius: 5px;
    font-size: 11px;
    font-weight: bold;
    cursor: pointer;
}

.modal-cancel {
    background: transparent;
    color: #513729;
}

.modal-confirm {
    background: #513729;
    color: white;
}

.modal-buttons button:disabled {
    opacity: .6;
    cursor: not-allowed;
}



@media (max-width: 760px) {
    .nav-container {
        flex-direction: column;
        justify-content: center;
        padding: 14px 0;
    }

    .nav-links {
        justify-content: center;
        gap: 12px;
    }

    .main {
        margin-top: 32px;
    }

    .account-card {
        padding: 26px;
    }
}

@media (max-width: 560px) {
    .hero {
        padding: 40px 15px;
    }

    .hero h1 {
        font-size: 32px;
    }

    .main {
        margin: 28px auto 50px;
    }

    .page-heading h2 {
        font-size: 26px;
    }

    .account-card {
        padding: 22px 17px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .form-group.full-width {
        grid-column: auto;
    }

    .section-heading h3 {
        font-size: 20px;
    }

    .modal-buttons {
        flex-direction: column;
    }
}
</style>
</head>

<body>



<nav class="navbar">
    <div class="nav-container">

        <div class="logo">
            <h2>Bella Vista</h2>
            <span>FARM · TABLE · SOUL</span>
        </div>

        <div class="nav-links">
            <a href="landing.php">Home</a>
            <a href="about.php">About Us</a>
            <a href="menu.php">Menu</a>
            <a href="reservation.php">Reserve</a>
            <a href="tables.php">Our Tables</a>
            <a href="my_reservations.php">My Reservations</a>
            <a href="my_account.php" class="active">My Account</a>

            <button
                type="button"
                class="logout-button"
                id="logoutButton"
            >
                Log Out
            </button>
        </div>

    </div>
</nav>



<section class="hero">
    <p class="eyebrow">BELLA VISTA · FARM · TABLE · SOUL</p>
    <h1>My Account</h1>
    <p>Manage your personal information and account details.</p>
</section>



<main class="main">

    <div class="page-heading">
        <h2>Account Settings</h2>
        <p>Keep your personal information up to date and manage your password.</p>
    </div>

    <div class="account-card">

        <div id="message" class="message"></div>

        <form id="accountForm">

            

            <div class="section-heading">
                <h3>Personal Information</h3>
                <p>Update the information connected to your Bella Vista account.</p>
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="last_name">
                        Last Name <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="last_name"
                        maxlength="100"
                        placeholder="Enter your last name"
                    >
                </div>

                <div class="form-group">
                    <label for="first_name">
                        First Name <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="first_name"
                        maxlength="100"
                        placeholder="Enter your first name"
                    >
                </div>

                <div class="form-group">
                    <label for="middle_initial">
                        Middle Initial
                        <span class="optional">(Optional)</span>
                    </label>

                    <input
                        type="text"
                        id="middle_initial"
                        maxlength="10"
                        placeholder="Enter your middle initial"
                    >
                </div>

                <div class="form-group">
                    <label for="email">
                        Email Address <span class="required">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        maxlength="100"
                        placeholder="Enter your email address"
                    >
                </div>

            </div>

            <div class="divider"></div>

            

            <div class="section-heading">
                <h3>Change Password</h3>
                <p>Update your password to keep your account secure.</p>
            </div>

            <div class="password-note">
                Leave the new password fields blank if you do not want to
                change your password. A new password must contain at least
                8 characters, including at least one uppercase letter,
                one lowercase letter, one number, and one special character.
                There is no maximum character limit.
            </div>

            <div class="form-grid">

                <div class="form-group">
                    <label for="new_password">New Password</label>

                    <input
                        type="password"
                        id="new_password"
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Enter a new password"
                    >
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm New Password</label>

                    <input
                        type="password"
                        id="confirm_password"
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Confirm your new password"
                    >
                </div>

            </div>

            <div class="divider"></div>

            

            <div class="section-heading">
                <h3>Confirm Your Changes</h3>
                <p>Enter your current password to authorize your updates.</p>
            </div>

            <div class="form-group full-width">
                <label for="current_password">
                    Current Password <span class="required">*</span>
                </label>

                <input
                    type="password"
                    id="current_password"
                    autocomplete="current-password"
                    placeholder="Enter your current password"
                    required
                >

                <p class="helper-text">
                    Your current password is required to save any account changes.
                </p>
            </div>

            <button
                type="submit"
                class="save-button"
                id="saveButton"
            >
                SAVE CHANGES
            </button>

        </form>

    </div>

    <a href="landing.php" class="back-link">
        ← Back to Home
    </a>

</main>



<div class="modal" id="logoutModal">
    <div class="modal-box">

        <h2>Log Out?</h2>

        <p>
            Are you sure you want to log out of your Bella Vista account?
        </p>

        <div class="modal-buttons">

            <button
                type="button"
                class="modal-cancel"
                id="cancelLogout"
            >
                Cancel
            </button>

            <button
                type="button"
                class="modal-confirm"
                id="confirmLogout"
            >
                Yes, Log Out
            </button>

        </div>

    </div>
</div>



<footer class="footer">
    Bella Vista Dining · FARM · TABLE · SOUL<br>
    Tuesday–Sunday · 10:00 AM–10:00 PM · Closed Mondays<br>
    © <span id="year"></span> Bella Vista Dining. All Rights Reserved.
</footer>

<script>
const API = "../bellavista_backend/api/";

const accountForm = document.getElementById("accountForm");
const messageBox = document.getElementById("message");
const saveButton = document.getElementById("saveButton");

let csrfToken = "";




let originalProfile = {
    last_name: "",
    first_name: "",
    middle_initial: "",
    email: ""
};

function showMessage(message, type = "error") {
    messageBox.textContent = message;
    messageBox.className = "message " + type;

    window.scrollTo({
        top: 0,
        behavior: "smooth"
    });
}





function isStrongPassword(password) {
    return (
        password.length >= 8 &&
        /[A-Z]/.test(password) &&
        /[a-z]/.test(password) &&
        /[0-9]/.test(password) &&
        /[^A-Za-z0-9\s]/.test(password)
    );
}






function hasProfileChanges() {

    const lastName =
        document.getElementById("last_name").value.trim();

    const firstName =
        document.getElementById("first_name").value.trim();

    const middleInitial =
        document.getElementById("middle_initial").value.trim();

    const email =
        document.getElementById("email").value.trim().toLowerCase();

    return (
        lastName !== originalProfile.last_name ||
        firstName !== originalProfile.first_name ||
        middleInitial !== originalProfile.middle_initial ||
        email !== originalProfile.email
    );
}





async function initializeAccountPage() {

    saveButton.disabled = true;

    try {

        
        const csrfResponse = await fetch(
            API + "customer_csrf.php",
            {
                method: "GET",
                credentials: "include",
                headers: {
                    "Accept": "application/json"
                }
            }
        );

        const csrfData = await csrfResponse.json();

        if (
            !csrfResponse.ok ||
            !csrfData.success ||
            !csrfData.csrf_token
        ) {
            throw new Error(
                csrfData.message ||
                "Unable to initialize account security."
            );
        }

        csrfToken = csrfData.csrf_token;

        
        const accountResponse = await fetch(
            API + "customer_account.php",
            {
                method: "GET",
                credentials: "include",
                headers: {
                    "Accept": "application/json"
                }
            }
        );

        const accountData = await accountResponse.json();

        if (!accountResponse.ok || !accountData.success) {
            throw new Error(
                accountData.message ||
                "Unable to load account information."
            );
        }

        const customer = accountData.customer;

        
        document.getElementById("last_name").value =
            customer.last_name || "";

        document.getElementById("first_name").value =
            customer.first_name || "";

        document.getElementById("middle_initial").value =
            customer.middle_initial || "";

        document.getElementById("email").value =
            customer.email || "";

        
        originalProfile = {
            last_name: customer.last_name || "",
            first_name: customer.first_name || "",
            middle_initial: customer.middle_initial || "",
            email: (customer.email || "").toLowerCase()
        };

        saveButton.disabled = false;

    } catch (error) {

        showMessage(error.message);

    }
}





accountForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    if (!csrfToken) {
        showMessage(
            "Security token is unavailable. Please refresh the page."
        );
        return;
    }

    const lastName =
        document.getElementById("last_name").value.trim();

    const firstName =
        document.getElementById("first_name").value.trim();

    const middleInitial =
        document.getElementById("middle_initial").value.trim();

    const email =
        document.getElementById("email").value.trim();

    const currentPassword =
        document.getElementById("current_password").value;

    const newPassword =
        document.getElementById("new_password").value;

    const confirmPassword =
        document.getElementById("confirm_password").value;

    
    if (!currentPassword) {
        showMessage("Please enter your current password.");
        return;
    }

    
    const profileChanged = hasProfileChanges();

    
    if (profileChanged) {

        if (!lastName || !firstName || !email) {
            showMessage(
                "Please complete your last name, first name, and email address."
            );
            return;
        }

        const emailInput = document.getElementById("email");

        if (!emailInput.checkValidity()) {
            showMessage("Please enter a valid email address.");
            return;
        }
    }

    
    const passwordChanged = (
        newPassword !== "" ||
        confirmPassword !== ""
    );

    if (passwordChanged) {

        if (!newPassword || !confirmPassword) {
            showMessage(
                "Please enter and confirm your new password."
            );
            return;
        }

        if (!isStrongPassword(newPassword)) {
            showMessage(
                "New password must have at least 8 characters, including an uppercase letter, a lowercase letter, a number, and a special character."
            );
            return;
        }

        if (newPassword !== confirmPassword) {
            showMessage("New passwords do not match.");
            return;
        }
    }

    
    if (!profileChanged && !passwordChanged) {
        showMessage("No changes were made to your account.");
        return;
    }

    saveButton.disabled = true;
    saveButton.textContent = "SAVING CHANGES...";

    messageBox.className = "message";
    messageBox.textContent = "";

    try {

        
        
        
        const requestData = {
            last_name: profileChanged ? lastName : "",
            first_name: profileChanged ? firstName : "",
            middle_initial: profileChanged ? middleInitial : "",
            email: profileChanged ? email : "",

            current_password: currentPassword,
            new_password: newPassword,
            confirm_password: confirmPassword
        };

        const response = await fetch(
            API + "customer_account.php",
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify(requestData)
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || "Unable to update your account."
            );
        }

        
        if (profileChanged) {
            originalProfile = {
                last_name: lastName,
                first_name: firstName,
                middle_initial: middleInitial,
                email: email.toLowerCase()
            };
        }

        showMessage(
            data.message || "Account updated successfully.",
            "success"
        );

        
        document.getElementById("current_password").value = "";
        document.getElementById("new_password").value = "";
        document.getElementById("confirm_password").value = "";

    } catch (error) {

        showMessage(error.message);

    } finally {

        saveButton.disabled = false;
        saveButton.textContent = "SAVE CHANGES";

    }

});





const logoutModal = document.getElementById("logoutModal");

document.getElementById("logoutButton").addEventListener("click", () => {
    logoutModal.style.display = "flex";
});

document.getElementById("cancelLogout").addEventListener("click", () => {
    logoutModal.style.display = "none";
});

document.getElementById("confirmLogout").addEventListener("click", async () => {

    const button = document.getElementById("confirmLogout");

    button.disabled = true;
    button.textContent = "Logging out...";

    try {

        const response = await fetch(
            API + "customer_logout.php",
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

        window.location.href = "customer_login.php";

    } catch (error) {

        showMessage(error.message);

        button.disabled = false;
        button.textContent = "Yes, Log Out";

        logoutModal.style.display = "none";

    }

});





document.querySelectorAll(".modal").forEach(modal => {

    modal.addEventListener("click", event => {

        if (event.target === modal) {
            modal.style.display = "none";
        }

    });

});

document.addEventListener("keydown", event => {

    if (event.key === "Escape") {
        document.querySelectorAll(".modal").forEach(modal => {
            modal.style.display = "none";
        });
    }

});





document.getElementById("year").textContent =
    new Date().getFullYear();

initializeAccountPage();
</script>

</body>
</html>
