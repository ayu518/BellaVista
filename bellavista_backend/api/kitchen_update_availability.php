
<?php

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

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


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);

    exit;
}


requireCsrfToken();

try {

    $data = json_decode(
        file_get_contents("php://input"),
        true
    );

    if (!is_array($data)) {
        throw new Exception("Invalid request data.");
    }

    $itemId = (int)($data["item_id"] ?? 0);
    $availability = $data["availability"] ?? null;

    if (
        $itemId <= 0 ||
        !in_array($availability, [0, 1, "0", "1"], true)
    ) {
        throw new Exception("Invalid menu item or availability value.");
    }

    $availability = (int)$availability;

    
    $check = $conn->prepare("
        SELECT id
        FROM menu_items
        WHERE id = ?
          AND is_deleted = 0
        LIMIT 1
    ");

    $check->bind_param("i", $itemId);
    $check->execute();

    $item = $check->get_result()->fetch_assoc();

    $check->close();

    if (!$item) {
        throw new Exception("Menu item not found.");
    }

    
    $stmt = $conn->prepare("
        UPDATE menu_items
        SET is_available = ?
        WHERE id = ?
          AND is_deleted = 0
    ");

    $stmt->bind_param("ii", $availability, $itemId);
    $stmt->execute();
    $stmt->close();

    
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    echo json_encode([
        "success" => true,
        "message" => $availability === 1
            ? "Menu item is now Available."
            : "Menu item has been marked Out of Stock.",
        "item_id" => $itemId,
        "is_available" => $availability,
        "csrf_token" => $_SESSION["csrf_token"]
    ]);

} catch (Throwable $e) {

    error_log("Kitchen availability update error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to update menu availability."
    ]);

}

?>
