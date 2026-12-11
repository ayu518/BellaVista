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



$contentType = $_SERVER["CONTENT_TYPE"] ?? "";

if (stripos($contentType, "application/json") !== false) {
    $input = json_decode(file_get_contents("php://input"), true);

    if (!is_array($input)) {
        sendResponse(400, [
            "success" => false,
            "message" => "Invalid request data."
        ]);
    }
} else {
    $input = $_POST;
}


$lastName = trim($input["last_name"] ?? "");
$firstName = trim($input["first_name"] ?? "");
$middleInitial = trim($input["middle_initial"] ?? "");
$email = strtolower(trim($input["email"] ?? ""));
$password = $input["password"] ?? "";
$confirmPassword = $input["confirm_password"] ?? "";


if (
    $lastName === "" ||
    $firstName === "" ||
    $email === "" ||
    $password === "" ||
    $confirmPassword === ""
) {
    sendResponse(400, [
        "success" => false,
        "message" => "Please complete all required fields."
    ]);
}


if (!is_string($password) || !is_string($confirmPassword)) {
    sendResponse(400, [
        "success" => false,
        "message" => "Invalid password value."
    ]);
}


if (
    strlen($lastName) > 100 ||
    strlen($firstName) > 100 ||
    strlen($middleInitial) > 10 ||
    strlen($email) > 100
) {
    sendResponse(400, [
        "success" => false,
        "message" => "One or more fields exceed the allowed length."
    ]);
}


if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendResponse(400, [
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);
}








$passwordLength = function_exists("mb_strlen")
    ? mb_strlen($password, "UTF-8")
    : strlen($password);

if (
    $passwordLength < 8 ||
    !preg_match('/[A-Z]/', $password) ||
    !preg_match('/[a-z]/', $password) ||
    !preg_match('/[0-9]/', $password) ||
    !preg_match('/[^A-Za-z0-9\s]/', $password)
) {
    sendResponse(400, [
        "success" => false,
        "message" => "Password must be at least 8 characters long and contain at least one uppercase letter, one lowercase letter, one number, and one special character."
    ]);
}


if ($password !== $confirmPassword) {
    sendResponse(400, [
        "success" => false,
        "message" => "Passwords do not match."
    ]);
}


$fullName = $firstName;

if ($middleInitial !== "") {
    $fullName .= " " . $middleInitial;
}

$fullName .= " " . $lastName;


$check = $conn->prepare(
    "SELECT id
     FROM customer_accounts
     WHERE email = ?
     LIMIT 1"
);

if (!$check) {
    sendResponse(500, [
        "success" => false,
        "message" => "Unable to process your registration."
    ]);
}

$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->close();

    sendResponse(409, [
        "success" => false,
        "message" => "This email is already registered."
    ]);
}

$check->close();


$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

if ($hashedPassword === false) {
    sendResponse(500, [
        "success" => false,
        "message" => "Unable to secure your password. Please try again."
    ]);
}


$stmt = $conn->prepare(
    "INSERT INTO customer_accounts
        (last_name, first_name, middle_initial, full_name, email, password)
     VALUES (?, ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    sendResponse(500, [
        "success" => false,
        "message" => "Unable to create your account. Please try again."
    ]);
}

$stmt->bind_param(
    "ssssss",
    $lastName,
    $firstName,
    $middleInitial,
    $fullName,
    $email,
    $hashedPassword
);

if ($stmt->execute()) {

    $stmt->close();
    $conn->close();

    sendResponse(201, [
        "success" => true,
        "message" => "Account created successfully. You can now sign in."
    ]);

} else {

    
    
    $errorNumber = $stmt->errno;

    $stmt->close();
    $conn->close();

    if ($errorNumber === 1062) {
        sendResponse(409, [
            "success" => false,
            "message" => "This email is already registered."
        ]);
    }

    sendResponse(500, [
        "success" => false,
        "message" => "Unable to create your account. Please try again."
    ]);
}

?>
