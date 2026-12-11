
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Staff Portal | Bella Vista Dining</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #49372b;
        }

        .welcome-page {
            min-height: 100vh;
            min-height: 100dvh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 25px;

            background-image:
                linear-gradient(
                    rgba(48, 35, 27, 0.48),
                    rgba(48, 35, 27, 0.58)
                ),
                url("https://images.unsplash.com/photo-1756831567129-a7f9e6ecb436?auto=format&fit=crop&w=3000&q=95");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .welcome-content {
            width: 100%;
            max-width: 850px;
            color: #fffaf2;
        }

        .welcome-logo {
            font-family: Georgia, serif;
            font-size: clamp(36px, 6vw, 68px);
            font-weight: normal;
            letter-spacing: 5px;
            margin-bottom: 8px;
        }

        .welcome-subtitle {
            font-size: 12px;
            letter-spacing: 6px;
            color: #e6d4bc;
            margin-bottom: 35px;
        }

        .welcome-heading {
            font-family: Georgia, serif;
            font-size: clamp(25px, 4vw, 42px);
            font-weight: normal;
            font-style: italic;
            line-height: 1.4;
            margin-bottom: 38px;
            color: #fffaf2;
        }

        .sign-in-button {
            display: inline-block;
            text-decoration: none;
            background: #f3e7d4;
            color: #513729;
            padding: 17px 55px;
            border: 1px solid #e4d0b5;
            border-radius: 5px;
            font-family: Georgia, serif;
            font-size: 16px;
            letter-spacing: 3px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .sign-in-button:hover {
            background: #513729;
            color: #fffaf2;
            border-color: #f3e7d4;
            transform: translateY(-3px);
        }

        .welcome-tagline {
            margin-top: 35px;
            color: #e6d4bc;
            font-size: 12px;
            letter-spacing: 2px;
        }


        .login-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 1000;
            background: rgba(20, 14, 10, 0.72);
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-overlay.show {
            display: flex;
        }

        .login-modal {
            position: relative;
            width: 100%;
            max-width: 420px;
            background: #fffaf2;
            padding: 40px 35px;
            border-radius: 8px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.35);
            text-align: center;
            animation: popIn 0.25s ease;
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: translateY(15px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .close-modal {
            position: absolute;
            top: 12px;
            right: 17px;
            border: none;
            background: none;
            color: #6b5140;
            font-size: 28px;
            cursor: pointer;
        }

        .login-title {
            font-family: Georgia, serif;
            font-size: 29px;
            font-weight: normal;
            color: #513729;
            margin-bottom: 8px;
        }

        .login-description {
            color: #887464;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .login-form {
            text-align: left;
        }

        .login-form label {
            display: block;
            color: #513729;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .login-form input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d8c8b5;
            border-radius: 4px;
            margin-bottom: 18px;
            font-size: 14px;
            outline: none;
        }

        .login-form input:focus {
            border-color: #79583f;
            box-shadow: 0 0 0 2px rgba(121, 88, 63, 0.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 12px;
            border: none;
            background: none;
            color: #79583f;
            font-size: 12px;
            cursor: pointer;
        }

        .submit-button {
            width: 100%;
            padding: 14px;
            border: 1px solid #513729;
            border-radius: 4px;
            background: #513729;
            color: #fffaf2;
            font-family: Georgia, serif;
            font-size: 14px;
            letter-spacing: 2px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .submit-button:hover {
            background: #76563f;
        }

        .submit-button:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .login-message {
            display: none;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 4px;
            font-size: 13px;
            line-height: 1.5;
        }

        .login-message.error {
            display: block;
            background: #f8e5e1;
            color: #9b3025;
        }

        .login-message.success {
            display: block;
            background: #e6f1e5;
            color: #356b35;
        }

        .login-footer {
            margin-top: 22px;
            color: #887464;
            font-size: 11px;
            letter-spacing: 1px;
        }

        @media (max-width: 600px) {
            .welcome-logo {
                letter-spacing: 3px;
            }

            .welcome-subtitle {
                letter-spacing: 4px;
            }

            .sign-in-button {
                padding: 15px 42px;
                font-size: 14px;
            }

            .welcome-tagline {
                font-size: 10px;
            }

            .login-modal {
                padding: 38px 25px 30px;
            }
        }
    </style>
</head>

<body>

    <main class="welcome-page">

        <div class="welcome-content">

            <h1 class="welcome-logo">
                BELLA VISTA
            </h1>

            <p class="welcome-subtitle">
                FARM · TABLE · COMFORT
            </p>

            <h2 class="welcome-heading">
                Together, we create memorable dining experiences.
            </h2>

            <button type="button" class="sign-in-button" onclick="openLogin()">
                SIGN IN
            </button>

            <p class="welcome-tagline">
                Dedicated Service · Quality · Excellence
            </p>

        </div>

    </main>


    <div class="login-overlay" id="loginOverlay" onclick="closeLoginOutside(event)">

        <div class="login-modal">

            <button type="button" class="close-modal" onclick="closeLogin()" aria-label="Close">
                &times;
            </button>

            <h2 class="login-title">Staff Sign In</h2>

            <p class="login-description">
                Access the Bella Vista staff portal.
            </p>

            <div class="login-message" id="loginMessage"></div>

            <form class="login-form" id="loginForm">

                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your staff email"
                    required
                >

                <label for="password">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                    >
                        SHOW
                    </button>
                </div>

                <button type="submit" class="submit-button" id="submitButton">
                    SIGN IN
                </button>

            </form>

            <p class="login-footer">
                BELLA VISTA DINING · STAFF PORTAL
            </p>

        </div>

    </div>

    <script>
        const API = "../bellavista_backend/api/";

        const overlay = document.getElementById("loginOverlay");
        const loginForm = document.getElementById("loginForm");
        const loginMessage = document.getElementById("loginMessage");
        const submitButton = document.getElementById("submitButton");

        let csrfToken = "";

        function openLogin() {
            overlay.classList.add("show");
            document.body.style.overflow = "hidden";
            document.getElementById("email").focus();
        }

        function closeLogin() {
            overlay.classList.remove("show");
            document.body.style.overflow = "";
        }

        function closeLoginOutside(event) {
            if (event.target === overlay) {
                closeLogin();
            }
        }

        function togglePassword() {
            const password = document.getElementById("password");
            const button = document.querySelector(".toggle-password");

            if (password.type === "password") {
                password.type = "text";
                button.textContent = "HIDE";
            } else {
                password.type = "password";
                button.textContent = "SHOW";
            }
        }

        function showMessage(message, type = "error") {
            loginMessage.textContent = message;
            loginMessage.className = "login-message " + type;
        }

        async function getCsrfToken() {
            const response = await fetch(API + "staff_csrf.php", {
                credentials: "include"
            });

            const data = await response.json();

            if (!response.ok || !data.success || !data.csrf_token) {
                throw new Error("Unable to initialize secure sign-in. Please refresh the page.");
            }

            csrfToken = data.csrf_token;
        }

        async function checkStaffSession() {
            try {
                const response = await fetch(API + "staff_session.php", {
                    credentials: "include"
                });

                if (!response.ok) return;

                const data = await response.json();

                if (data.authenticated || data.logged_in || data.staff) {
                    const role =
                        data.staff?.role ||
                        data.staff_role ||
                        data.role;

                    if (role === "kitchen") {
                        window.location.href = "kitchen/dashboard.php";
                    } else if (role === "admin" || role === "manager") {
                        window.location.href = "admin/dashboard.php";
                    }
                }
            } catch (error) {
                console.error("Session check failed:", error);
            }
        }

        loginForm.addEventListener("submit", async function(event) {
            event.preventDefault();

            submitButton.disabled = true;
            submitButton.textContent = "SIGNING IN...";
            loginMessage.className = "login-message";

            try {
                if (!csrfToken) {
                    await getCsrfToken();
                }

                const formData = {
                    email: document.getElementById("email").value.trim(),
                    password: document.getElementById("password").value
                };

                const response = await fetch(API + "staff_login.php", {
                    method: "POST",
                    credentials: "include",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || "Invalid email or password.");
                }

                csrfToken = data.csrf_token || "";

                const role =
                    data.staff?.role ||
                    data.staff_role ||
                    data.role;

                showMessage("Sign in successful. Redirecting...", "success");

                if (role === "kitchen") {
                    window.location.href = "kitchen/dashboard.php";
                } else if (role === "admin" || role === "manager") {
                    window.location.href = "admin/dashboard.php";
                } else {
                    throw new Error("Your staff account has an unrecognized role.");
                }

            } catch (error) {
                showMessage(error.message);
                csrfToken = "";
            } finally {
                submitButton.disabled = false;
                submitButton.textContent = "SIGN IN";
            }
        });

        document.addEventListener("keydown", function(event) {
            if (event.key === "Escape") {
                closeLogin();
            }
        });

        checkStaffSession();
    </script>

</body>
</html>
