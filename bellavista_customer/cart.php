
<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | Bella Vista Dining</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            color: #44352b;
            background: #fbf9f5;
            font-family: Arial, sans-serif;
            line-height: 1.7;
        }

        .container {
            width: 90%;
            max-width: 1180px;
            margin: auto;
        }

        .navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #fffdf9;
            border-bottom: 1px solid #eee5da;
            box-shadow: 0 2px 12px rgba(50,35,20,.04);
        }

        .nav-content {
            min-height: 88px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .logo h2 {
            margin: 0;
            color: #513729;
            font-family: Georgia, serif;
            font-size: 27px;
            line-height: 1.2;
        }

        .logo span {
            display: block;
            margin-top: 5px;
            color: #a1846b;
            font-size: 10px;
            letter-spacing: 3px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 24px;
        }

        .nav-links a {
            color: #5e4b3e;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #a4774e;
        }

        .nav-links .staff-link {
            background: #513729;
            color: white;
            padding: 10px 17px;
            border-radius: 5px;
        }

        .section {
            min-height: 65vh;
            padding: 75px 0 90px;
        }

        .center { text-align: center; }

        .center small {
            color: #a47d5c;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .section-title {
            margin: 10px 0 12px;
            color: #513729;
            font-family: Georgia, serif;
            font-size: clamp(30px, 4vw, 40px);
            font-weight: normal;
        }

        .section-subtitle {
            color: #85766b;
            font-size: 14px;
        }

        .cart-items { margin-top: 40px; }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 18px;
            padding: 22px;
            background: #fffdf9;
            border: 1px solid #eee5da;
            border-radius: 6px;
            box-shadow: 0 3px 12px rgba(60,40,20,.04);
        }

        .cart-item img {
            width: 125px;
            height: 110px;
            object-fit: cover;
            border-radius: 5px;
        }

        .cart-item-info { flex: 1; min-width: 0; }

        .cart-item-info h3 {
            margin: 0 0 5px;
            color: #513729;
            font-family: Georgia, serif;
            font-size: 21px;
        }

        .cart-item-info p {
            margin: 5px 0;
            color: #85766b;
            font-size: 13px;
        }

        .cart-item-info label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
            color: #5e4b3e;
            font-size: 13px;
        }

        .cart-item-info input {
            width: 75px;
            padding: 8px;
            border: 1px solid #d9cabb;
            border-radius: 4px;
        }

        .cart-item-info strong,
        .cart-total h2 span { color: #906744; }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 11px 20px;
            background: #78543a;
            color: white;
            border: 1px solid #78543a;
            border-radius: 4px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .button:hover {
            background: #513729;
            border-color: #513729;
        }

        .remove-button {
            background: transparent;
            color: #95674f;
            border: 1px solid #cdbba8;
        }

        .remove-button:hover {
            background: #f7eee8;
            color: #75432e;
            border-color: #b88f78;
        }

        .update-button { margin-top: 12px; }

        .cart-total {
            margin-top: 35px;
            padding: 25px;
            background: #fffdf9;
            border: 1px solid #eee5da;
            border-radius: 6px;
            text-align: right;
        }

        .cart-total h2 {
            margin: 0 0 20px;
            color: #513729;
            font-family: Georgia, serif;
            font-size: 26px;
            font-weight: normal;
        }

        .cart-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
        }

        .empty-cart {
            margin-top: 40px;
            padding: 50px 20px;
            background: #fffdf9;
            border: 1px solid #eee5da;
            border-radius: 6px;
            text-align: center;
        }

        .empty-cart h2 {
            color: #513729;
            font-family: Georgia, serif;
            font-weight: normal;
        }

        .empty-cart p {
            color: #85766b;
            font-size: 14px;
        }

        .message {
            margin-top: 25px;
            color: #95674f;
            text-align: center;
        }

        .footer {
            padding: 40px 0;
            background: #30231c;
            color: #e7dcd1;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
        }

        .footer .logo h2 { color: white; }
        .footer .logo span { color: #c5a789; }

        .footer p {
            margin: 0;
            color: #c9b9aa;
            font-size: 12px;
            line-height: 2;
            text-align: right;
        }

        @media (max-width: 900px) {
            .nav-content {
                padding: 15px 0;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                justify-content: center;
                gap: 15px 20px;
            }
        }

        @media (max-width: 700px) {
            .section { padding: 55px 0 65px; }

            .cart-item {
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 15px;
            }

            .cart-item img {
                width: 100px;
                height: 95px;
            }

            .cart-item .remove-button { width: 100%; }
            .cart-total { text-align: center; }
            .cart-actions { justify-content: center; }

            .footer-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .footer p { text-align: left; }
        }

        @media (max-width: 450px) {
            .nav-links { gap: 12px; }
            .nav-links a { font-size: 12px; }

            .cart-actions {
                flex-direction: column;
            }

            .cart-actions .button { width: 100%; }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="container nav-content">
        <div class="logo">
            <h2>Bella Vista</h2>
            <span>FARM · TABLE · SOUL</span>
        </div>

        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="index.php#about">Our Story</a>
            <a href="menu.php">Menu</a>
            <a href="reservation.php">Reserve</a>
            <a href="tables.php">Our Tables</a>
            <a href="cart.php" class="active">Cart</a>
            <a href="customer_login.php">Sign In</a>
        </div>
    </div>
</nav>

<section class="section">
    <div class="container">

        <div class="center">
            <small>YOUR SELECTION</small>
            <h1 class="section-title">Your Shopping Cart</h1>
            <p class="section-subtitle">
                Review your selected dishes before checkout.
            </p>
        </div>

        <div id="message" class="message"></div>
        <div id="cart-content">Loading your cart...</div>

    </div>
</section>

<footer class="footer">
    <div class="container footer-content">
        <div class="logo">
            <h2>Bella Vista</h2>
            <span>FARM · TABLE · SOUL</span>
        </div>

        <p>
            Tuesday–Sunday · 10:00 AM–10:00 PM<br>
            Closed every Monday<br>
            Bella Vista Estate<br>
            © <?= date("Y") ?> Bella Vista Dining
        </p>
    </div>
</footer>

<script>
const API = "../bellavista_backend/api/";

let csrfToken = "";

function showMessage(message) {
    document.getElementById("message").textContent = message;
}

async function getCsrfToken() {
    const response = await fetch(API + "customer_csrf.php", {
        credentials: "include"
    });

    const data = await response.json();

    if (!response.ok || !data.success) {
        throw new Error("Unable to initialize security token.");
    }

    csrfToken = data.csrf_token;
}

async function sendCartAction(payload) {
    const response = await fetch(API + "customer_cart.php", {
        method: "POST",
        credentials: "include",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken
        },
        body: JSON.stringify(payload)
    });

    const data = await response.json();

    if (response.status === 401) {
        window.location.href = "customer_login.php";
        return;
    }

    if (!response.ok || !data.success) {
        throw new Error(data.message || "Unable to update cart.");
    }

    return data;
}

async function loadCart() {
    const container = document.getElementById("cart-content");

    try {
        const response = await fetch(API + "customer_cart.php", {
            credentials: "include"
        });

        const data = await response.json();

        if (response.status === 401) {
            window.location.href = "customer_login.php";
            return;
        }

        if (!response.ok || !data.success) {
            throw new Error(data.message || "Unable to load cart.");
        }

        if (data.items.length === 0) {
            container.innerHTML = `
                <div class="empty-cart">
                    <h2>Your Cart Is Empty</h2>
                    <p>Browse our menu and add your favorite dishes.</p>
                    <a href="menu.php" class="button">Browse Menu</a>
                </div>
            `;
            return;
        }

        let html = `
            <form id="cart-form">
                <div class="cart-items">
        `;

        data.items.forEach(item => {
            html += `
                <div class="cart-item">
                    <img src="${escapeHTML(item.display_image)}"
                         alt="${escapeHTML(item.item_name)}">

                    <div class="cart-item-info">
                        <h3>${escapeHTML(item.item_name)}</h3>

                        <p>₱${Number(item.price).toFixed(2)}</p>

                        <label>
                            Quantity:
                            <input
                                type="number"
                                name="quantities[${item.id}]"
                                value="${item.quantity}"
                                min="0"
                                max="99"
                            >
                        </label>

                        <p>
                            Subtotal:
                            <strong>
                                ₱${Number(item.subtotal).toFixed(2)}
                            </strong>
                        </p>
                    </div>

                    <button
                        type="button"
                        class="button remove-button"
                        onclick="removeItem(${item.id})">
                        Remove
                    </button>
                </div>
            `;
        });

        html += `
                </div>

                <button type="submit"
                        class="button update-button">
                    Update Cart
                </button>
            </form>

            <div class="cart-total">
                <h2>
                    Total:
                    <span>₱${Number(data.total).toFixed(2)}</span>
                </h2>

                <div class="cart-actions">
                    <a href="menu.php" class="button">
                        Continue Shopping
                    </a>

                    <a href="checkout.php" class="button">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        `;

        container.innerHTML = html;

        document.getElementById("cart-form").addEventListener(
            "submit",
            updateCart
        );

    } catch (error) {
        container.textContent = error.message;
    }
}

async function removeItem(itemId) {
    if (!confirm("Remove this item from your cart?")) {
        return;
    }

    try {
        await sendCartAction({
            action: "remove",
            item_id: itemId
        });

        showMessage("Item removed from your cart.");
        await loadCart();

    } catch (error) {
        showMessage(error.message);
    }
}

async function updateCart(event) {
    event.preventDefault();

    const formData = new FormData(event.target);
    const quantities = {};

    for (const [key, value] of formData.entries()) {
        const match = key.match(/^quantities\[(\d+)\]$/);

        if (match) {
            quantities[match[1]] = Number(value);
        }
    }

    try {
        await sendCartAction({
            action: "update",
            quantities: quantities
        });

        showMessage("Your cart has been updated.");
        await loadCart();

    } catch (error) {
        showMessage(error.message);
    }
}

function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, character => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[character]);
}

async function initializeCart() {
    try {
        await getCsrfToken();
        await loadCart();
    } catch (error) {
        document.getElementById("cart-content").textContent =
            error.message;
    }
}

initializeCart();
</script>

</body>
</html>
