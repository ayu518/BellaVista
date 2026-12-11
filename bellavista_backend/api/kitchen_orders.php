
<?php

require_once "../config/database.php";
require_once "../config/session.php";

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

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed."
    ]);
    exit;
}

try {

    
    $sql = "
        SELECT
            o.id,
            o.customer_name,
            o.order_type,
            o.reservation_id,
            o.created_at,
            o.order_status,
            o.order_notes,
            o.claimed_at,
            t.table_name,
            r.reservation_fee
        FROM orders o
        LEFT JOIN reservations r
            ON o.reservation_id = r.id
        LEFT JOIN restaurant_tables t
            ON r.table_id = t.id
        WHERE o.order_status IN ('Pending', 'Preparing', 'Served')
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
        ORDER BY o.created_at DESC
        LIMIT 50
    ";

    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception("Unable to retrieve kitchen orders.");
    }

    $orders = [];

    while ($order = $result->fetch_assoc()) {

        $orderId = (int)$order["id"];

        $orders[$orderId] = [
            "id" => $orderId,
            "customer_name" => $order["customer_name"] ?? "Walk-in",
            "order_type" => $order["order_type"] ?? "N/A",
            "reservation_id" => $order["reservation_id"] !== null
                ? (int)$order["reservation_id"]
                : null,
            "table_name" => $order["table_name"] ?? "",
            "reservation_fee" => (float)($order["reservation_fee"] ?? 0),
            "created_at" => $order["created_at"],
            "order_status" => $order["order_status"],
            "order_notes" => $order["order_notes"] ?? "",
            "claimed_at" => $order["claimed_at"],
            "items" => []
        ];
    }

    
    if (!empty($orders)) {

        $orderIds = array_keys($orders);

        $placeholders = implode(
            ",",
            array_fill(0, count($orderIds), "?")
        );

        $types = str_repeat("i", count($orderIds));

        $itemSql = "
            SELECT
                oi.order_id,
                oi.quantity,
                oi.item_price,
                m.item_name
            FROM order_items oi
            LEFT JOIN menu_items m
                ON oi.menu_item_id = m.id
            WHERE oi.order_id IN ($placeholders)
            ORDER BY oi.order_id
        ";

        $stmt = $conn->prepare($itemSql);

        if (!$stmt) {
            throw new Exception("Unable to prepare food items query.");
        }

        $stmt->bind_param($types, ...$orderIds);
        $stmt->execute();

        $itemsResult = $stmt->get_result();

        while ($item = $itemsResult->fetch_assoc()) {

            $orderId = (int)$item["order_id"];

            $orders[$orderId]["items"][] = [
                "item_name" => $item["item_name"] ?? "Unknown item",
                "quantity" => (int)$item["quantity"],
                "item_price" => (float)$item["item_price"]
            ];
        }

        $stmt->close();
    }

    echo json_encode([
        "success" => true,
        "orders" => array_values($orders)
    ]);

} catch (Throwable $e) {

    error_log("Kitchen orders API error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load kitchen orders."
    ]);
}

?>
