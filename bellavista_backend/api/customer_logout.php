
<?php

header("Content-Type: application/json");

require_once "../config/session.php";
require_once "../config/security.php";


startCustomerSession();


if (empty($_SESSION["customer_id"])) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Customer is not logged in."
    ]);
    exit;
}


requireCsrfToken();


$_SESSION = [];


if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}


session_destroy();

echo json_encode([
    "success" => true,
    "message" => "Customer logged out successfully."
]);

?>
