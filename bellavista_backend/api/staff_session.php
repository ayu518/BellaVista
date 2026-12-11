
<?php

header("Content-Type: application/json");

require_once "../config/session.php";

startStaffSession();

$allowedRoles = ["admin", "manager", "kitchen"];

if (
    isset($_SESSION["staff_id"]) &&
    (int) $_SESSION["staff_id"] > 0 &&
    in_array($_SESSION["staff_role"] ?? "", $allowedRoles, true)
) {
    echo json_encode([
        "authenticated" => true,
        "staff" => [
            "id" => $_SESSION["staff_id"],
            "name" => $_SESSION["staff_name"] ?? "",
            "role" => $_SESSION["staff_role"]
        ]
    ]);
} else {
    http_response_code(401);

    echo json_encode([
        "authenticated" => false,
        "message" => "Staff is not logged in."
    ]);
}

?>
