
<?php

header("Content-Type: application/json");

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);
    exit;
}


startStaffSession();
requireCsrfToken();


$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    $input = $_POST;
}


$email = strtolower(trim($input["email"] ?? ""));
$password = $input["password"] ?? "";

if ($email === "" || $password === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Please enter your email and password."
    ]);
    exit;
}


$stmt = $conn->prepare(
    "SELECT id, full_name, email, password, role
     FROM users
     WHERE email = ?
     LIMIT 1"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Unable to process login."
    ]);
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();


if (!$user || !password_verify($password, $user["password"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Incorrect email or password."
    ]);
    exit;
}


if (!in_array($user["role"], ["admin", "manager", "kitchen"], true)) {
    http_response_code(403);
    echo json_encode([
        "success" => false,
        "message" => "You are not authorized to access the Staff Portal."
    ]);
    exit;
}


session_regenerate_id(true);


$_SESSION["staff_id"] = $user["id"];
$_SESSION["staff_name"] = $user["full_name"];
$_SESSION["staff_role"] = $user["role"];


unset($_SESSION["csrf_token"]);
$csrfToken = generateCsrfToken();


echo json_encode([
    "success" => true,
    "message" => "Login successful.",
    "csrf_token" => $csrfToken,
    "staff" => [
        "id" => $user["id"],
        "name" => $user["full_name"],
        "email" => $user["email"],
        "role" => $user["role"]
    ]
]);

$conn->close();

?>
