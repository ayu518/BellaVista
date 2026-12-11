
<?php

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

startCustomerSession();

header("Content-Type: application/json");


function respond($success, $message = "", $data = [], $status = 200)
{
    http_response_code($status);

    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $data));

    exit;
}


if (empty($_SESSION["customer_id"])) {
    respond(false, "Please log in to continue.", [], 401);
}


if (
    empty($_SESSION["reservation_summary"]) ||
    !is_array($_SESSION["reservation_summary"])
) {
    respond(false, "Your reservation details are missing. Please start again.", [], 403);
}

$requiredFields = [
    "name",
    "date",
    "time",
    "table_id",
    "table_name",
    "table_type",
    "guests"
];

foreach ($requiredFields as $field) {
    if (
        !isset($_SESSION["reservation_summary"][$field]) ||
        $_SESSION["reservation_summary"][$field] === ""
    ) {
        respond(false, "Your reservation details are incomplete.", [], 403);
    }
}


if (
    !isset($_SESSION["dinein_cart"]) ||
    !is_array($_SESSION["dinein_cart"])
) {
    $_SESSION["dinein_cart"] = [];
}


if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $items = [];
    $total = 0;
    $itemCount = 0;

    foreach ($_SESSION["dinein_cart"] as $id => $quantity) {

        $id = (int)$id;
        $quantity = (int)$quantity;

        if ($id <= 0 || $quantity < 1 || $quantity > 99) {
            unset($_SESSION["dinein_cart"][$id]);
            continue;
        }

        $stmt = $conn->prepare("
            SELECT
                id,
                item_name,
                description,
                price,
                image,
                is_available
            FROM menu_items
            WHERE id = ?
              AND is_available = 1
              AND is_deleted = 0
            LIMIT 1
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $item = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        
        if (!$item) {
            unset($_SESSION["dinein_cart"][$id]);
            continue;
        }

        $subtotal = (float)$item["price"] * $quantity;

        $items[] = [
            "id" => (int)$item["id"],
            "item_name" => $item["item_name"],
            "description" => $item["description"],
            "price" => (float)$item["price"],
            "image" => $item["image"],
            "quantity" => $quantity,
            "subtotal" => $subtotal
        ];

        $total += $subtotal;
        $itemCount += $quantity;
    }

    respond(true, "Dine-in cart retrieved successfully.", [
        "items" => $items,
        "total" => $total,
        "item_count" => $itemCount
    ]);
}


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(false, "Method not allowed.", [], 405);
}


requireCsrfToken();


$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    respond(false, "Invalid request data.", [], 400);
}

$action = $input["action"] ?? "";
$id = (int)($input["item_id"] ?? 0);
$quantity = (int)($input["quantity"] ?? 0);


if ($action === "add") {

    if ($id <= 0 || $quantity < 1 || $quantity > 99) {
        respond(false, "Invalid item or quantity.", [], 400);
    }

    $stmt = $conn->prepare("
        SELECT item_name
        FROM menu_items
        WHERE id = ?
          AND is_available = 1
          AND is_deleted = 0
        LIMIT 1
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $item = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$item) {
        respond(false, "This item is unavailable or has been removed.");
    }

    $current = (int)($_SESSION["dinein_cart"][$id] ?? 0);

    if ($current + $quantity > 99) {
        respond(false, "Maximum quantity is 99.");
    }

    $_SESSION["dinein_cart"][$id] = $current + $quantity;

    respond(true, $item["item_name"] . " added to your order.", [
        "cart_count" => array_sum($_SESSION["dinein_cart"])
    ]);
}


if ($action === "update") {

    if ($id <= 0 || !isset($_SESSION["dinein_cart"][$id])) {
        respond(false, "Cart item not found.", [], 404);
    }

    if ($quantity < 1 || $quantity > 99) {
        respond(false, "Quantity must be between 1 and 99.", [], 400);
    }

    $stmt = $conn->prepare("
        SELECT id
        FROM menu_items
        WHERE id = ?
          AND is_available = 1
          AND is_deleted = 0
        LIMIT 1
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $item = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$item) {
        unset($_SESSION["dinein_cart"][$id]);
        respond(false, "This item is no longer available.");
    }

    $_SESSION["dinein_cart"][$id] = $quantity;

    respond(true, "Cart quantity updated.", [
        "cart_count" => array_sum($_SESSION["dinein_cart"])
    ]);
}


if ($action === "remove") {

    if ($id <= 0 || !isset($_SESSION["dinein_cart"][$id])) {
        respond(false, "Cart item not found.", [], 404);
    }

    unset($_SESSION["dinein_cart"][$id]);

    respond(true, "Item removed from your order.", [
        "cart_count" => array_sum($_SESSION["dinein_cart"])
    ]);
}

respond(false, "Invalid cart action.", [], 400);

?>
