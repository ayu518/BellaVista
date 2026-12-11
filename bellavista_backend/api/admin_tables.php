
<?php

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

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





function respond($success, $message, $data = [], $status = 200)
{
    http_response_code($status);

    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);

    exit;
}





if ($_SERVER["REQUEST_METHOD"] === "GET") {

    try {

        $sql = "
            SELECT
                id,
                table_name,
                table_type,
                min_capacity,
                max_capacity,
                reservation_fee,
                status

            FROM restaurant_tables

            ORDER BY
                CASE table_type
                    WHEN 'Standard' THEN 1
                    WHEN 'Family' THEN 2
                    WHEN 'VIP' THEN 3
                    ELSE 4
                END,
                table_name ASC
        ";

        $result = $conn->query($sql);

        if (!$result) {
            throw new Exception("Unable to retrieve restaurant tables.");
        }

        $tables = [];

        while ($row = $result->fetch_assoc()) {

            $row["id"] = (int) $row["id"];
            $row["min_capacity"] = (int) $row["min_capacity"];
            $row["max_capacity"] = (int) $row["max_capacity"];
            $row["reservation_fee"] = (float) $row["reservation_fee"];

            $tables[] = $row;
        }

        $result->free();

        respond(
            true,
            "Restaurant tables loaded successfully.",
            ["tables" => $tables]
        );

    } catch (Throwable $e) {

        error_log("Admin tables GET error: " . $e->getMessage());

        respond(
            false,
            "Unable to load restaurant tables.",
            [],
            500
        );
    }
}





if ($_SERVER["REQUEST_METHOD"] === "POST") {

    requireCsrfToken();

    try {

        $input = json_decode(
            file_get_contents("php://input"),
            true
        );

        if (!is_array($input)) {
            respond(false, "Invalid request data.", [], 400);
        }

        $tableId = filter_var(
            $input["table_id"] ?? null,
            FILTER_VALIDATE_INT
        );

        $status = trim($input["status"] ?? "");

        $allowedStatuses = [
            "Available",
            "Reserved",
            "Occupied",
            "Clean-up"
        ];

        if (!$tableId || $tableId <= 0) {
            respond(false, "Invalid table ID.", [], 400);
        }

        if (!in_array($status, $allowedStatuses, true)) {
            respond(false, "Invalid table status.", [], 400);
        }

        
        $check = $conn->prepare("
            SELECT id
            FROM restaurant_tables
            WHERE id = ?
            LIMIT 1
        ");

        $check->bind_param("i", $tableId);
        $check->execute();

        $table = $check->get_result()->fetch_assoc();

        $check->close();

        if (!$table) {
            respond(false, "Restaurant table not found.", [], 404);
        }

        
        $stmt = $conn->prepare("
            UPDATE restaurant_tables
            SET status = ?
            WHERE id = ?
        ");

        $stmt->bind_param("si", $status, $tableId);

        if (!$stmt->execute()) {
            throw new Exception("Unable to update table status.");
        }

        $stmt->close();

        
        unset($_SESSION["csrf_token"]);
        $csrfToken = generateCsrfToken();

        respond(
            true,
            "Table status updated successfully.",
            [
                "table_id" => $tableId,
                "status" => $status,
                "csrf_token" => $csrfToken
            ]
        );

    } catch (Throwable $e) {

        error_log("Admin tables POST error: " . $e->getMessage());

        respond(
            false,
            "Unable to update table status.",
            [],
            500
        );
    }
}





respond(false, "Method not allowed.", [], 405);

?>
