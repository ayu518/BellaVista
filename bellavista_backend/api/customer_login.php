
<?php

header("Content-Type: application/json");

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";


function sendResponse(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(405, [
        "success" => false,
        "message" => "Invalid request method."
    ]);
}


startCustomerSession();


requireCsrfToken();


$input = json_decode(file_get_contents("php://input"), true);


if (!is_array($input)) {
    $input = $_POST;
}


$email = strtolower(trim($input["email"] ?? ""));
$password = $input["password"] ?? "";

if ($email === "" || $password === "") {
    sendResponse(400, [
        "success" => false,
        "message" => "Please enter your email and password."
    ]);
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(400, [
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);
}


$stmt = $conn->prepare(
    "SELECT id, full_name, email, password
     FROM customer_accounts
     WHERE email = ?
     LIMIT 1"
);

if (!$stmt) {
    sendResponse(500, [
        "success" => false,
        "message" => "Unable to process login."
    ]);
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$customer = $result->fetch_assoc();

$stmt->close();


if (
    !$customer ||
    !password_verify($password, $customer["password"])
) {
    sendResponse(401, [
        "success" => false,
        "message" => "Incorrect email or password."
    ]);
}


session_regenerate_id(true);


$_SESSION["customer_id"] = $customer["id"];
$_SESSION["customer_name"] = $customer["full_name"];
$_SESSION["customer_email"] = $customer["email"];


unset($_SESSION["csrf_token"]);
$csrfToken = generateCsrfToken();


sendResponse(200, [
    "success" => true,
    "message" => "Login successful.",
    "csrf_token" => $csrfToken,
    "customer" => [
        "id" => $customer["id"],
        "name" => $customer["full_name"],
        "email" => $customer["email"]
    ]
]);

?>
