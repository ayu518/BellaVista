
<?php

require_once "../config/database.php";
require_once "../config/session.php";

startStaffSession();

header("Content-Type: application/json");


if (
    !isset($_SESSION["staff_id"]) ||
    ($_SESSION["staff_role"] ?? "") !== "kitchen"
) {
    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "Access denied."
    ]);

    exit;
}


if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);

    exit;
}

try {

    $result = $conn->query("
        SELECT
            id,
            item_name,
            description,
            price,
            image,
            is_available
        FROM menu_items
        WHERE is_deleted = 0
        ORDER BY item_name ASC
    ");

    if (!$result) {
        throw new Exception("Unable to retrieve menu items.");
    }

    $items = [];

    while ($item = $result->fetch_assoc()) {

        $items[] = [
            "id" => (int)$item["id"],
            "item_name" => $item["item_name"],
            "description" => $item["description"],
            "price" => (float)$item["price"],
            "image" => $item["image"],
            "is_available" => (int)$item["is_available"]
        ];

    }

    echo json_encode([
        "success" => true,
        "items" => $items
    ]);

} catch (Throwable $e) {

    error_log("Kitchen menu retrieval error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load menu items."
    ]);

}

?>
