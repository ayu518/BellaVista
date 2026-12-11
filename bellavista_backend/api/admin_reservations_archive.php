
<?php

require_once "../config/database.php";
require_once "../config/session.php";

startStaffSession();

header("Content-Type: application/json; charset=UTF-8");





if (
    !isset($_SESSION["staff_id"]) ||
    !in_array($_SESSION["staff_role"] ?? "", ["admin", "manager"], true)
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
            r.*,
            t.table_name,
            t.table_type

        FROM reservations r

        LEFT JOIN restaurant_tables t
            ON r.table_id = t.id

        WHERE r.status IN (
            'Cancelled',
            'No-show',
            'Completed'
        )

        ORDER BY
            r.reservation_date DESC,
            r.reservation_time DESC
    ";

    $result = $conn->query($sql);

    if (!$result) {
        throw new Exception("Unable to retrieve archived reservations.");
    }

    $reservations = [];

    while ($row = $result->fetch_assoc()) {

        $row["id"] = (int) $row["id"];
        $row["guest_count"] = (int) $row["guest_count"];
        $row["reservation_fee"] = (float) $row["reservation_fee"];

        $row["reservation_fee_paid_amount"] =
            (float) ($row["reservation_fee_paid_amount"] ?? 0);

        $reservations[] = $row;
    }

    $result->free();

    echo json_encode([
        "success" => true,
        "message" => "Archived reservations loaded successfully.",
        "data" => [
            "reservations" => $reservations
        ]
    ]);

} catch (Throwable $e) {

    error_log(
        "Admin reservation archive error: " . $e->getMessage()
    );

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to load archived reservations."
    ]);
}

?>
