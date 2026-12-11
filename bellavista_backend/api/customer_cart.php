
<?php

header("Content-Type: application/json");

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

startCustomerSession();


function sendResponse(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}


if (!isset($_SESSION["customer_id"])) {
    sendResponse(401, [
        "success" => false,
        "message" => "Please log in to access your cart."
    ]);
}


if (!isset($_SESSION["cart"]) || !is_array($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}


$foodImages = [
    "crispy pata" => "https://www.foxyfolksy.com/wp-content/uploads/2019/12/crispy-pata-640-500x500.jpg",
    "beef kare-kare" => "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/beef_kare-kare.jpg",
    "grilled salmon" => "https://cdn.prod.website-files.com/697085dbdcc21b73dfd7abcf/69d7502adcd4f3ad36db56d1_grilling%20av%20fisk%20laks%20filet.png",
    "caesar salad" => "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/recipe_pics_v2/medium/easy_mostly_traditional_caesar_salad.jpg",
    "sinigang na hipon" => "https://snapcalorie-webflow-website.s3.us-east-2.amazonaws.com/media/food_pics_v2/medium/shrimp_sinigang.jpg",
    "mushroom soup" => "https://itsonly.recipes/images/recipeimages/velvety-thyme-mushroom-soup.webp",
    "halo-halo cheesecake" => "https://nolisoli.ph/wp-content/uploads/2020/09/118864591_119280789900498_967849344868413172_n.jpg",
    "fresh fruit shakes" => "https://nebula.wsimg.com/2a71252e74586175c77a4fd781585e3b?AccessKeyId=8ED8CF7A975A528D273F&alloworigin=1&disposition=0",
    "iced tea" => "https://s3.amazonaws.com/grocery-project/product_images/iced-tea-1493481-1.jpeg"
];


if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $cartItems = [];
    $total = 0;

    foreach ($_SESSION["cart"] as $itemId => $quantity) {

        $itemId = (int)$itemId;
        $quantity = (int)$quantity;

        if ($itemId <= 0 || $quantity < 1 || $quantity > 99) {
            unset($_SESSION["cart"][$itemId]);
            continue;
        }

        $stmt = $conn->prepare(
            "SELECT id, item_name, price, image
             FROM menu_items
             WHERE id = ?
             AND is_available = 1
             AND is_deleted = 0
             LIMIT 1"
        );

        $stmt->bind_param("i", $itemId);
        $stmt->execute();

        $result = $stmt->get_result();
        $item = $result->fetch_assoc();

        $stmt->close();

        if (!$item) {
            unset($_SESSION["cart"][$itemId]);
            continue;
        }

        $item["quantity"] = $quantity;
        $item["subtotal"] = (float)$item["price"] * $quantity;

        $itemKey = strtolower(trim($item["item_name"]));

        $item["display_image"] = !empty($item["image"])
            ? $item["image"]
            : ($foodImages[$itemKey] ??
                "https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=800&q=80");

        $item["id"] = (int)$item["id"];
        $item["price"] = (float)$item["price"];

        $total += $item["subtotal"];
        $cartItems[] = $item;
    }

    sendResponse(200, [
        "success" => true,
        "items" => $cartItems,
        "total" => $total,
        "item_count" => count($cartItems)
    ]);
}


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(405, [
        "success" => false,
        "message" => "Method not allowed."
    ]);
}

requireCsrfToken();


$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    sendResponse(400, [
        "success" => false,
        "message" => "Invalid request data."
    ]);
}

$action = $data["action"] ?? "";


if ($action === "add") {

    $itemId = (int)($data["item_id"] ?? 0);
    $quantity = (int)($data["quantity"] ?? 1);

    if ($itemId <= 0) {
        sendResponse(400, [
            "success" => false,
            "message" => "Invalid menu item."
        ]);
    }

    if ($quantity < 1 || $quantity > 99) {
        $quantity = 1;
    }

    $stmt = $conn->prepare(
        "SELECT id FROM menu_items
         WHERE id = ?
         AND is_available = 1
         AND is_deleted = 0
         LIMIT 1"
    );

    $stmt->bind_param("i", $itemId);
    $stmt->execute();

    $result = $stmt->get_result();
    $available = $result->num_rows > 0;

    $stmt->close();

    if (!$available) {
        sendResponse(400, [
            "success" => false,
            "message" => "Sorry, this menu item is no longer available."
        ]);
    }

    $currentQuantity = (int)($_SESSION["cart"][$itemId] ?? 0);

    $_SESSION["cart"][$itemId] = min(
        99,
        $currentQuantity + $quantity
    );

    sendResponse(200, [
        "success" => true,
        "message" => "Item successfully added to your cart."
    ]);
}


if ($action === "remove") {

    $itemId = (int)($data["item_id"] ?? 0);

    if ($itemId <= 0) {
        sendResponse(400, [
            "success" => false,
            "message" => "Invalid menu item."
        ]);
    }

    unset($_SESSION["cart"][$itemId]);

    sendResponse(200, [
        "success" => true,
        "message" => "Item removed from your cart."
    ]);
}


if ($action === "update") {

    $quantities = $data["quantities"] ?? null;

    if (!is_array($quantities)) {
        sendResponse(400, [
            "success" => false,
            "message" => "Invalid cart quantities."
        ]);
    }

    foreach ($quantities as $itemId => $quantity) {

        $itemId = (int)$itemId;
        $quantity = (int)$quantity;

        if ($itemId <= 0) {
            continue;
        }

        if ($quantity <= 0) {
            unset($_SESSION["cart"][$itemId]);
        } elseif (isset($_SESSION["cart"][$itemId])) {
            $_SESSION["cart"][$itemId] = min($quantity, 99);
        }
    }

    sendResponse(200, [
        "success" => true,
        "message" => "Your cart has been updated."
    ]);
}

sendResponse(400, [
    "success" => false,
    "message" => "Unknown cart action."
]);

?>
