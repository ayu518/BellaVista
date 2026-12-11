
<?php


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Account | Bella Vista Dining</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    font-family: Arial, sans-serif;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px 18px;
    color: #493A32;

    background:
        linear-gradient(
            rgba(35, 25, 18, 0.58),
            rgba(35, 25, 18, 0.68)
        ),
        url("https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1920&q=85");

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

.register-box {
    width: 100%;
    max-width: 460px;
    background: rgba(255, 253, 249, 0.97);
    padding: 40px 42px;
    border-radius: 12px;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25);
    border: 1px solid rgba(255, 255, 255, 0.5);
}

.brand {
    text-align: center;
    margin-bottom: 28px;
}

.brand h1 {
    font-family: Georgia, serif;
    font-size: 32px;
    font-weight: normal;
    color: #513729;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.brand-tagline {
    color: #A1846B;
    font-size: 10px;
    letter-spacing: 3px;
    text-transform: uppercase;
}

.divider {
    width: 55px;
    height: 2px;
    background: #A1846B;
    margin: 22px auto;
}

.subtitle {
    text-align: center;
    color: #78675A;
    font-size: 14px;
    margin-bottom: 25px;
    line-height: 1.6;
}

.form-group {
    margin-bottom: 17px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: bold;
    color: #493A32;
}

.required {
    color: #B33A3A;
}

.optional {
    color: #88796C;
    font-size: 11px;
    font-weight: normal;
}

input {
    width: 100%;
    padding: 13px 15px;
    border: 1px solid #DCCFC2;
    border-radius: 6px;
    background: #FFFEFC;
    color: #493A32;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

input:focus {
    border-color: #8B674B;
    box-shadow: 0 0 0 3px rgba(139, 103, 75, 0.12);
}

input::placeholder {
    color: #B3A69B;
}

.password-requirements {
    margin-top: 9px;
    padding: 11px 13px;
    background: #F8F3EC;
    border-radius: 6px;
    color: #78675A;
    font-size: 12px;
    line-height: 1.8;
}

.password-requirements p {
    font-weight: bold;
    margin-bottom: 3px;
}

.password-requirements ul {
    padding-left: 18px;
}

.password-requirements li.valid {
    color: #38633A;
}

.register-button {
    width: 100%;
    padding: 14px;
    margin-top: 10px;
    background: #78543A;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 0.5px;
    cursor: pointer;
    transition: background 0.2s, transform 0.2s;
}

.register-button:hover {
    background: #513729;
    transform: translateY(-1px);
}

.register-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.message {
    display: none;
    padding: 12px 14px;
    margin-bottom: 20px;
    border-radius: 6px;
    font-size: 13px;
    text-align: center;
    line-height: 1.5;
}

.message.error {
    display: block;
    background: #FBEAEA;
    color: #9B3030;
    border: 1px solid #EBCACA;
}

.message.success {
    display: block;
    background: #EAF4E8;
    color: #38633A;
    border: 1px solid #D0E5CE;
}

.links {
    text-align: center;
    margin-top: 23px;
    font-size: 13px;
    line-height: 2.2;
    color: #78675A;
}

.links a {
    color: #78543A;
    font-weight: bold;
    text-decoration: none;
}

.links a:hover {
    color: #513729;
    text-decoration: underline;
}

.back-link {
    display: inline-block;
    margin-top: 8px;
    font-weight: normal !important;
}

@media (max-width: 480px) {
    .register-box {
        padding: 32px 24px;
    }

    .brand h1 {
        font-size: 28px;
    }

    body {
        background-attachment: scroll;
    }
}
</style>
</head>

<body>

<div class="register-box">

    <div class="brand">
        <h1>Bella Vista Dining</h1>
        <p class="brand-tagline">Farm · Table · Soul</p>
        <div class="divider"></div>
    </div>

    <p class="subtitle">
        Create an account and enjoy a more convenient dining experience.
    </p>

    <div id="message" class="message"></div>

    <form id="registerForm">

        
        <div class="form-group">
            <label for="last_name">
                Last Name <span class="required">*</span>
            </label>
            <input
                type="text"
                id="last_name"
                maxlength="100"
                placeholder="Enter your last name"
                autocomplete="family-name"
                required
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
                autocomplete="given-name"
                required
            >
        </div>

        
        <div class="form-group">
            <label for="middle_initial">
                Middle Initial <span class="optional">(Optional)</span>
            </label>
            <input
                type="text"
                id="middle_initial"
                maxlength="10"
                placeholder="Enter your middle initial"
                autocomplete="additional-name"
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
                autocomplete="email"
                required
            >
        </div>

        
        <div class="form-group">
            <label for="password">
                Password <span class="required">*</span>
            </label>
            <input
                type="password"
                id="password"
                placeholder="Create your password"
                autocomplete="new-password"
                minlength="8"
                required
            >

            <div class="password-requirements">
                <p>Password must contain:</p>
                <ul>
                    <li id="lengthRule">At least 8 characters</li>
                    <li id="uppercaseRule">At least one uppercase letter</li>
                    <li id="lowercaseRule">At least one lowercase letter</li>
                    <li id="numberRule">At least one number</li>
                    <li id="specialRule">At least one special character</li>
                </ul>
            </div>
        </div>

        
        <div class="form-group">
            <label for="confirm_password">
                Confirm Password <span class="required">*</span>
            </label>
            <input
                type="password"
                id="confirm_password"
                placeholder="Re-enter your password"
                autocomplete="new-password"
                minlength="8"
                required
            >
        </div>

        <button
            type="submit"
            class="register-button"
            id="registerButton"
        >
            CREATE ACCOUNT
        </button>

    </form>

    <div class="links">
        Already have an account?
        <a href="customer_login.php">Sign In</a>

        <br>

        <a href="landing.php" class="back-link">
            ← Back to Home
        </a>
    </div>

</div>

<script>
const API = "../bellavista_backend/api/";

const registerForm = document.getElementById("registerForm");
const registerButton = document.getElementById("registerButton");
const messageBox = document.getElementById("message");

const passwordInput = document.getElementById("password");
const confirmPasswordInput = document.getElementById("confirm_password");

let csrfToken = "";

function showMessage(message, type = "error") {
    messageBox.textContent = message;
    messageBox.className = "message " + type;
}

function updatePasswordRequirements() {

    const password = passwordInput.value;

    const rules = {
        lengthRule:
            password.length >= 8,

        uppercaseRule:
            /[A-Z]/.test(password),

        lowercaseRule:
            /[a-z]/.test(password),

        numberRule:
            /[0-9]/.test(password),

        specialRule:
            /[^A-Za-z0-9\s]/.test(password)
    };

    Object.keys(rules).forEach(function(ruleId) {

        const element = document.getElementById(ruleId);

        element.classList.toggle("valid", rules[ruleId]);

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

passwordInput.addEventListener(
    "input",
    updatePasswordRequirements
);

async function initializeRegistration() {

    try {

        const response = await fetch(
            API + "customer_csrf.php",
            {
                method: "GET",
                credentials: "include",
                headers: {
                    "Accept": "application/json"
                }
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success || !data.csrf_token) {
            throw new Error(
                data.message ||
                "Unable to initialize registration."
            );
        }

        csrfToken = data.csrf_token;

    } catch (error) {

        showMessage(error.message);
        registerButton.disabled = true;

    }
}

registerForm.addEventListener("submit", async function(event) {

    event.preventDefault();

    if (!csrfToken) {
        showMessage(
            "Security token is unavailable. Please refresh the page."
        );
        return;
    }

    const lastName = document.getElementById("last_name").value.trim();
    const firstName = document.getElementById("first_name").value.trim();
    const middleInitial = document.getElementById("middle_initial").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = passwordInput.value;
    const confirmPassword = confirmPasswordInput.value;

    if (!lastName || !firstName || !email || !password || !confirmPassword) {
        showMessage("Please complete all required fields.");
        return;
    }

    if (!isStrongPassword(password)) {
        showMessage(
            "Password must be at least 8 characters long and contain an uppercase letter, a lowercase letter, a number, and a special character."
        );
        return;
    }

    if (password !== confirmPassword) {
        showMessage("Passwords do not match.");
        return;
    }

    registerButton.disabled = true;
    registerButton.textContent = "CREATING ACCOUNT...";

    messageBox.className = "message";
    messageBox.textContent = "";

    try {

        const response = await fetch(
            API + "customer_register.php",
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({
                    last_name: lastName,
                    first_name: firstName,
                    middle_initial: middleInitial,
                    email: email,
                    password: password,
                    confirm_password: confirmPassword
                })
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || "Registration failed."
            );
        }

        showMessage(
            "Your account has been created successfully! Redirecting to login...",
            "success"
        );

        registerForm.reset();
        updatePasswordRequirements();

        registerButton.textContent = "ACCOUNT CREATED";

        setTimeout(function() {
            window.location.href = "customer_login.php";
        }, 1500);

    } catch (error) {

        showMessage(error.message);

        registerButton.disabled = false;
        registerButton.textContent = "CREATE ACCOUNT";

    }

});

initializeRegistration();
</script>

</body>
</html>
