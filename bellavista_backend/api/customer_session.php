
<?php

header("Content-Type: application/json");

require_once "../config/session.php";

startCustomerSession();

if (
    isset($_SESSION["customer_id"]) &&
    (int) $_SESSION["customer_id"] > 0
) {
    echo json_encode([
        "authenticated" => true,
        "customer" => [
            "id" => $_SESSION["customer_id"],
            "name" => $_SESSION["customer_name"] ?? "",
            "email" => $_SESSION["customer_email"] ?? ""
        ]
    ]);
} else {
    http_response_code(401);

    echo json_encode([
        "authenticated" => false,
        "message" => "Customer is not logged in."
    ]);
}

?>
