
<?php

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

startStaffSession();

header("Content-Type: application/json; charset=UTF-8");
date_default_timezone_set("Asia/Manila");





function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

function rotateCsrfToken(): string
{
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    return $_SESSION["csrf_token"];
}





if (
    !isset($_SESSION["staff_id"]) ||
    !in_array($_SESSION["staff_role"] ?? "", ["admin", "manager"], true)
) {
    respond(403, [
        "success" => false,
        "message" => "Access denied."
    ]);
}





if ($_SERVER["REQUEST_METHOD"] === "GET") {

    $conn->query("
        UPDATE leftovers
        SET safety_status = 'Expired'
        WHERE safe_until IS NOT NULL
        AND safe_until <= NOW()
        AND safety_status != 'Expired'
    ");
}





if ($_SERVER["REQUEST_METHOD"] === "GET") {

    try {

        
        $menuResult = $conn->query("
            SELECT id, item_name
            FROM menu_items
            WHERE is_deleted = 0
            ORDER BY item_name
        ");

        if (!$menuResult) {
            throw new Exception("Unable to load menu items.");
        }

        $menus = [];

        while ($row = $menuResult->fetch_assoc()) {
            $menus[] = [
                "id" => (int)$row["id"],
                "item_name" => $row["item_name"]
            ];
        }

        
        $recordResult = $conn->query("
            SELECT *
            FROM leftovers
            ORDER BY created_at DESC
        ");

        if (!$recordResult) {
            throw new Exception("Unable to load surplus records.");
        }

        $records = [];

        while ($row = $recordResult->fetch_assoc()) {

            $records[] = [
                "id" => (int)$row["id"],
                "menu_item_id" => $row["menu_item_id"] !== null
                    ? (int)$row["menu_item_id"]
                    : null,
                "item_name" => $row["item_name"],
                "quantity" => (int)$row["quantity"],
                "preparation_time" => $row["preparation_time"],
                "safe_until" => $row["safe_until"],
                "recorded_by" => (int)$row["recorded_by"],
                "notes" => $row["notes"],
                "safety_status" => $row["safety_status"],
                "allocation" => $row["allocation"],
                "recipient" => $row["recipient"],
                "assessed_at" => $row["assessed_at"],
                "created_at" => $row["created_at"]
            ];
        }

        respond(200, [
            "success" => true,
            "data" => [
                "menus" => $menus,
                "records" => $records
            ]
        ]);

    } catch (Throwable $e) {

        error_log("Admin surplus GET error: " . $e->getMessage());

        respond(500, [
            "success" => false,
            "message" => "Unable to load surplus records."
        ]);
    }
}





if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    header("Allow: GET, POST");

    respond(405, [
        "success" => false,
        "message" => "Method not allowed."
    ]);
}





requireCsrfToken();


$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    respond(400, [
        "success" => false,
        "message" => "Invalid request data."
    ]);
}

$action = $input["action"] ?? "";





if ($action === "add_surplus") {

    $name = trim($input["item_name"] ?? "");

    $menuId = !empty($input["menu_item_id"])
        ? (int)$input["menu_item_id"]
        : null;

    $quantity = (int)($input["quantity"] ?? 0);

    $prepared = str_replace(
        "T",
        " ",
        trim($input["preparation_time"] ?? "")
    );

    $safeUntil = !empty($input["safe_until"])
        ? str_replace("T", " ", trim($input["safe_until"]))
        : null;

    $notes = trim($input["notes"] ?? "");

    if (
        $name === "" ||
        mb_strlen($name) > 150 ||
        $quantity <= 0 ||
        $prepared === "" ||
        mb_strlen($notes) > 5000
    ) {
        respond(400, [
            "success" => false,
            "message" => "Please complete the required fields correctly."
        ]);
    }

    $preparedDate = DateTime::createFromFormat(
        "Y-m-d H:i",
        $prepared
    );

    if (!$preparedDate || $preparedDate->format("Y-m-d H:i") !== $prepared) {
        respond(400, [
            "success" => false,
            "message" => "Invalid preparation date and time."
        ]);
    }

    if ($safeUntil !== null) {

        $safeDate = DateTime::createFromFormat(
            "Y-m-d H:i",
            $safeUntil
        );

        if (!$safeDate || $safeDate->format("Y-m-d H:i") !== $safeUntil) {
            respond(400, [
                "success" => false,
                "message" => "Invalid safe-until date and time."
            ]);
        }
    }

    try {

        
        if ($menuId !== null) {

            $check = $conn->prepare("
                SELECT id
                FROM menu_items
                WHERE id = ?
                AND is_deleted = 0
                LIMIT 1
            ");

            $check->bind_param("i", $menuId);
            $check->execute();

            $menuExists = $check->get_result()->num_rows > 0;

            $check->close();

            if (!$menuExists) {
                respond(400, [
                    "success" => false,
                    "message" => "Selected menu item was not found."
                ]);
            }
        }

        $stmt = $conn->prepare("
            INSERT INTO leftovers
            (
                menu_item_id,
                item_name,
                quantity,
                preparation_time,
                safe_until,
                recorded_by,
                notes
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $staffId = (int)$_SESSION["staff_id"];

        $stmt->bind_param(
            "isissis",
            $menuId,
            $name,
            $quantity,
            $prepared,
            $safeUntil,
            $staffId,
            $notes
        );

        if (!$stmt->execute()) {
            throw new Exception("Unable to insert surplus record.");
        }

        $stmt->close();

        $token = rotateCsrfToken();

        respond(201, [
            "success" => true,
            "message" => "Surplus item recorded successfully!",
            "csrf_token" => $token
        ]);

    } catch (Throwable $e) {

        error_log("Admin surplus add error: " . $e->getMessage());

        respond(500, [
            "success" => false,
            "message" => "Unable to record surplus item."
        ]);
    }
}





if ($action === "update_surplus") {

    $id = (int)($input["id"] ?? 0);

    $safety = $input["safety_status"] ?? "";
    $allocation = $input["allocation"] ?? "";
    $recipient = trim($input["recipient"] ?? "");

    $validSafety = [
        "Pending",
        "Approved safe",
        "Unsafe",
        "Expired"
    ];

    $validAllocation = [
        "Available",
        "Donation",
        "Staff Meal",
        "Disposed"
    ];

    if (
        $id <= 0 ||
        !in_array($safety, $validSafety, true) ||
        !in_array($allocation, $validAllocation, true) ||
        mb_strlen($recipient) > 150
    ) {
        respond(400, [
            "success" => false,
            "message" => "Invalid selection."
        ]);
    }

    try {

        $stmt = $conn->prepare("
            SELECT safe_until
            FROM leftovers
            WHERE id = ?
            LIMIT 1
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $item = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if (!$item) {
            respond(404, [
                "success" => false,
                "message" => "Surplus item not found."
            ]);
        }

        
        if (
            !empty($item["safe_until"]) &&
            strtotime($item["safe_until"]) <= time()
        ) {
            $safety = "Expired";
        }

        
        if (
            in_array($allocation, ["Donation", "Staff Meal"], true) &&
            $safety !== "Approved safe"
        ) {
            respond(400, [
                "success" => false,
                "message" => "Food must be approved safe before donation or staff allocation."
            ]);
        }

        $assessed = date("Y-m-d H:i:s");

        $stmt = $conn->prepare("
            UPDATE leftovers
            SET safety_status = ?,
                allocation = ?,
                recipient = ?,
                assessed_at = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssi",
            $safety,
            $allocation,
            $recipient,
            $assessed,
            $id
        );

        if (!$stmt->execute()) {
            throw new Exception("Unable to update surplus record.");
        }

        $stmt->close();

        $token = rotateCsrfToken();

        respond(200, [
            "success" => true,
            "message" => "Surplus record updated successfully!",
            "csrf_token" => $token
        ]);

    } catch (Throwable $e) {

        error_log("Admin surplus update error: " . $e->getMessage());

        respond(500, [
            "success" => false,
            "message" => "Unable to update surplus record."
        ]);
    }
}





if ($action === "delete_surplus") {

    $id = (int)($input["id"] ?? 0);

    if ($id <= 0) {
        respond(400, [
            "success" => false,
            "message" => "Invalid surplus record."
        ]);
    }

    try {

        $stmt = $conn->prepare("
            DELETE FROM leftovers
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            throw new Exception("Unable to delete surplus record.");
        }

        $affected = $stmt->affected_rows;

        $stmt->close();

        if ($affected === 0) {
            respond(404, [
                "success" => false,
                "message" => "Surplus record not found."
            ]);
        }

        $token = rotateCsrfToken();

        respond(200, [
            "success" => true,
            "message" => "Surplus record removed successfully!",
            "csrf_token" => $token
        ]);

    } catch (Throwable $e) {

        error_log("Admin surplus delete error: " . $e->getMessage());

        respond(500, [
            "success" => false,
            "message" => "Unable to remove surplus record."
        ]);
    }
}





respond(400, [
    "success" => false,
    "message" => "Invalid surplus action."
]);

?>
