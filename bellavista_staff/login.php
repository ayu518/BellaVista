
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Staff Login | Bella Vista Dining</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    font-family: Arial, sans-serif;
    background: #f7f3ed;
    color: #403126;
}


.login-navbar {
    position: relative;
    z-index: 2;
    width: 100%;
    padding: 18px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #fffdf9;
    border-bottom: 1px solid #e8dfd3;
    box-shadow: 0 2px 12px rgba(50, 35, 20, 0.05);
}

.login-logo {
    font-family: Georgia, serif;
    color: #513729;
    font-size: 23px;
    font-weight: bold;
    letter-spacing: 1px;
}

.login-logo span {
    display: block;
    margin-top: 4px;
    color: #a1846b;
    font-family: Arial, sans-serif;
    font-size: 9px;
    font-weight: normal;
    letter-spacing: 3px;
}

.login-home {
    padding: 10px 19px;
    color: #68452f;
    border: 1px solid #d9cabb;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    transition: 0.2s;
}

.login-home:hover {
    background: #513729;
    border-color: #513729;
    color: white;
}


.login-section {
    position: relative;
    flex: 1;
    min-height: 650px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 65px 20px;

    background:
        linear-gradient(
            rgba(39, 27, 19, 0.63),
            rgba(39, 27, 19, 0.72)
        ),
        url("https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=2000&q=85")
        center/cover no-repeat;
}


.login-card {
    position: relative;
    width: 100%;
    max-width: 450px;
    padding: 45px 42px;
    background: #fffdf9;
    border: 1px solid rgba(255, 255, 255, 0.5);
    border-radius: 12px;
    box-shadow: 0 18px 55px rgba(0, 0, 0, 0.25);
}


.login-heading {
    text-align: center;
    margin-bottom: 32px;
}

.login-icon {
    width: 62px;
    height: 62px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    background: #f1e8dd;
    border: 1px solid #e5d5c3;
    border-radius: 50%;
    color: #68452f;
    font-size: 25px;
}

.login-heading small {
    display: block;
    margin-bottom: 12px;
    color: #a47756;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 3px;
}

.login-heading h1 {
    margin-bottom: 12px;
    color: #513729;
    font-family: Georgia, serif;
    font-size: 34px;
    font-weight: normal;
}

.login-heading p {
    color: #8a796e;
    font-size: 13px;
    line-height: 1.8;
}


.login-error {
    display: none;
    margin-bottom: 22px;
    padding: 13px 15px;
    background: #fbe8e6;
    color: #8b2923;
    border: 1px solid #f0ceca;
    border-radius: 6px;
    font-size: 13px;
    line-height: 1.5;
    text-align: center;
}

.login-error.show {
    display: block;
}


.login-form label {
    display: block;
    margin: 19px 0 8px;
    color: #5d493c;
    font-size: 13px;
    font-weight: bold;
}

.login-form input {
    display: block;
    width: 100%;
    height: 49px;
    padding: 0 15px;
    background: #faf8f4;
    border: 1px solid #ded4c9;
    border-radius: 6px;
    color: #493a32;
    font-family: Arial, sans-serif;
    font-size: 14px;
    outline: none;
    transition: 0.2s;
}

.login-form input::placeholder {
    color: #b0a399;
}

.login-form input:focus {
    background: white;
    border-color: #a47756;
    box-shadow: 0 0 0 3px rgba(164, 119, 86, 0.12);
}


.login-button {
    display: block;
    width: 100%;
    height: 49px;
    margin-top: 29px;
    background: #513729;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.login-button:hover {
    background: #805638;
    transform: translateY(-1px);
    box-shadow: 0 5px 12px rgba(81, 55, 41, 0.15);
}

.login-button:disabled {
    opacity: 0.65;
    cursor: not-allowed;
    transform: none;
}


.login-back {
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid #eee5da;
    text-align: center;
}

.login-back a {
    color: #8a6b52;
    font-size: 13px;
    text-decoration: none;
    transition: 0.2s;
}

.login-back a:hover {
    color: #513729;
    text-decoration: underline;
}


.login-footer {
    padding: 19px 15px;
    background: #fffdf9;
    border-top: 1px solid #e8dfd3;
    color: #9b8a7c;
    font-size: 11px;
    text-align: center;
}


@media (max-width: 600px) {
    .login-navbar {
        padding: 16px 5%;
    }

    .login-logo {
        font-size: 18px;
    }

    .login-home {
        padding: 9px 13px;
        font-size: 12px;
    }

    .login-section {
        min-height: 600px;
        padding: 40px 18px;
    }

    .login-card {
        padding: 35px 25px;
    }

    .login-heading h1 {
        font-size: 29px;
    }
}

@media (max-width: 360px) {
    .login-logo {
        font-size: 16px;
    }

    .login-home {
        padding: 8px 10px;
    }

    .login-card {
        padding: 30px 20px;
    }
}
</style>
</head>

<body>

<header class="login-navbar">

    <div class="login-logo">
        BELLA VISTA DINING
        <span>FARM · TABLE · COMFORT</span>
    </div>

    <a href="../bellavista_customer/index.php" class="login-home">
        ← Customer Welcome
    </a>

</header>

<main class="login-section">

    <div class="login-card">

        <div class="login-heading">

            <div class="login-icon">♙</div>

            <small>STAFF ACCESS</small>

            <h1>Welcome Back</h1>

            <p>
                Sign in to access the Bella Vista Dining
                restaurant management system.
            </p>

        </div>

        <div class="login-error" id="loginError"></div>

        <form id="loginForm" class="login-form">

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                required
                placeholder="Enter your email address"
                autocomplete="username"
            >

            <label for="password">Password</label>

            <input
                type="password"
                id="password"
                name="password"
                required
                placeholder="Enter your password"
                autocomplete="current-password"
            >

            <button type="submit" class="login-button" id="loginButton">
                Sign In to Staff Portal
            </button>

        </form>

        <div class="login-back">
            <a href="../bellavista_customer/index.php">
                ← Return to Bella Vista Welcome Page
            </a>
        </div>

    </div>

</main>

<footer class="login-footer">
    © <span id="currentYear"></span> Bella Vista Dining. All Rights Reserved.
</footer>

<script>

const API = "../bellavista_backend/api/";

let csrfToken = "";

const loginForm = document.getElementById("loginForm");
const loginError = document.getElementById("loginError");
const loginButton = document.getElementById("loginButton");

document.getElementById("currentYear").textContent =
    new Date().getFullYear();

function showError(message) {
    loginError.textContent = message;
    loginError.classList.add("show");
}

function hideError() {
    loginError.textContent = "";
    loginError.classList.remove("show");
}

function redirectByRole(role) {

    if (role === "kitchen") {
        window.location.href = "kitchen/dashboard.php";
        return;
    }

    if (role === "admin" || role === "manager") {
        window.location.href = "admin/dashboard.php";
        return;
    }

    showError("Your account does not have permission to access the Staff Portal.");
}

async function initializeLogin() {

    try {


        const sessionResponse = await fetch(
            API + "staff_session.php",
            {
                method: "GET",
                credentials: "include"
            }
        );

        const sessionData = await sessionResponse.json();

        if (sessionResponse.ok && sessionData.authenticated) {

            const role =
                sessionData.staff?.role ||
                sessionData.staff_role ||
                sessionData.role;

            if (role) {
                redirectByRole(role);
                return;
            }
        }


        const csrfResponse = await fetch(
            API + "staff_csrf.php",
            {
                method: "GET",
                credentials: "include"
            }
        );

        const csrfData = await csrfResponse.json();

        if (!csrfResponse.ok || !csrfData.csrf_token) {
            throw new Error("Unable to initialize login security. Please refresh the page.");
        }

        csrfToken = csrfData.csrf_token;

    } catch (error) {

        showError(
            error.message ||
            "Unable to connect to the server. Please try again."
        );

    }
}


loginForm.addEventListener("submit", async function(event) {

    event.preventDefault();
    hideError();

    if (!csrfToken) {
        showError("Login security is not ready. Please refresh the page.");
        return;
    }

    loginButton.disabled = true;
    loginButton.textContent = "Signing In...";

    const formData = {
        email: document.getElementById("email").value.trim(),
        password: document.getElementById("password").value
    };

    try {

        const response = await fetch(
            API + "staff_login.php",
            {
                method: "POST",
                credentials: "include",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify(formData)
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || "Incorrect email or password."
            );
        }


        csrfToken = data.csrf_token || csrfToken;

        const role =
            data.staff?.role ||
            data.staff_role ||
            data.role;

        if (!role) {
            throw new Error("Login succeeded, but the staff role was not returned.");
        }

        redirectByRole(role);

    } catch (error) {

        showError(
            error.message ||
            "Something went wrong. Please try again."
        );

        loginButton.disabled = false;
        loginButton.textContent = "Sign In to Staff Portal";

    }

});


initializeLogin();

</script>

</body>
</html>
