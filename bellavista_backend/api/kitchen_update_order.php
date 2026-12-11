
<?php

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

startStaffSession();

header("Content-Type: application/json; charset=UTF-8");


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


$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request data."
    ]);
    exit;
}

$action = trim($data["action"] ?? "");
$orderId = filter_var(
    $data["order_id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$orderId || $orderId < 1) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Invalid order ID."
    ]);
    exit;
}

try {

    
    if ($action === "update_status") {

        $status = trim($data["order_status"] ?? "");

        $allowedStatuses = [
            "Pending",
            "Preparing",
            "Served",
            "Cancelled"
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            http_response_code(400);
            echo json_encode([
                "success" => false,
                "message" => "Invalid order status."
            ]);
            exit;
        }

        $stmt = $conn->prepare("
            UPDATE orders o
            LEFT JOIN reservations r
                ON r.id = o.reservation_id
            SET o.order_status = ?
            WHERE o.id = ?
            AND o.claimed_at IS NULL
            AND (
                o.order_type <> 'Dine-in'
                OR (
                    r.status = 'Seated'
                    AND (
                        COALESCE(r.reservation_fee, 0) <= 0
                        OR o.payment_verification_status = 'Verified'
                    )
                )
            )
        ");

        if (!$stmt) {
            throw new Exception("Unable to prepare order update.");
        }

        $stmt->bind_param("si", $status, $orderId);
        $stmt->execute();

        $updated = $stmt->affected_rows > 0;

        $stmt->close();

        if (!$updated) {
            http_response_code(409);
            echo json_encode([
                "success" => false,
                "message" => "Order could not be updated. Check its reservation, payment status, or current status."
            ]);
            exit;
        }

        $message = "Order #{$orderId} updated successfully.";

    }

    
    elseif ($action === "claim_order") {

        $stmt = $conn->prepare("
            UPDATE orders
            SET claimed_at = NOW()
            WHERE id = ?
            AND order_status = 'Served'
            AND claimed_at IS NULL
        ");

        if (!$stmt) {
            throw new Exception("Unable to prepare claim request.");
        }

        $stmt->bind_param("i", $orderId);
        $stmt->execute();

        $claimed = $stmt->affected_rows > 0;

        $stmt->close();

        if (!$claimed) {
            http_response_code(409);
            echo json_encode([
                "success" => false,
                "message" => "Unable to claim this order. It may already have been claimed or is not served."
            ]);
            exit;
        }

        $message = "Order #{$orderId} has been claimed.";

    }

    else {

        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Invalid action."
        ]);
        exit;

    }

    
    unset($_SESSION["csrf_token"]);
    $newToken = generateCsrfToken();

    echo json_encode([
        "success" => true,
        "message" => $message,
        "order_id" => $orderId,
        "action" => $action,
        "csrf_token" => $newToken
    ]);

} catch (Throwable $e) {

    error_log("Kitchen order update error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to process the kitchen order request."
    ]);

}

?>
