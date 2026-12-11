
<?php

header("Content-Type: application/json");

require_once "../config/session.php";
require_once "../config/security.php";

startCustomerSession();

function sendResponse(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}


if (!isset($_SESSION["customer_id"])) {
    sendResponse(401, [
        "success" => false,
        "message" => "Please log in to continue."
    ]);
}


if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(405, [
        "success" => false,
        "message" => "Method not allowed."
    ]);
}

requireCsrfToken();


if (empty($_SESSION["cart"]) || !is_array($_SESSION["cart"])) {
    sendResponse(400, [
        "success" => false,
        "message" => "Your cart is empty."
    ]);
}


$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    sendResponse(400, [
        "success" => false,
        "message" => "Invalid checkout information."
    ]);
}

$name = trim($data["customer_name"] ?? "");
$email = strtolower(trim($data["customer_email"] ?? ""));
$phone = trim($data["customer_phone"] ?? "");
$pickupDate = trim($data["pickup_date"] ?? "");
$pickupTime = trim($data["pickup_time"] ?? "");
$payment = trim($data["payment_method"] ?? "");


if (
    $name === "" ||
    strlen($name) > 100 ||
    $email === "" ||
    strlen($email) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !preg_match('/^[0-9+\-\s()]{7,20}$/', $phone) ||
    !in_array($payment, ["Cash", "Card", "Online"], true)
) {
    sendResponse(400, [
        "success" => false,
        "message" => "Please check your customer information and payment method."
    ]);
}


$dateParts = explode("-", $pickupDate);

if (
    count($dateParts) !== 3 ||
    !checkdate(
        (int)$dateParts[1],
        (int)$dateParts[2],
        (int)$dateParts[0]
    ) ||
    date("Y-m-d", strtotime($pickupDate)) !== $pickupDate ||
    $pickupDate < date("Y-m-d")
) {
    sendResponse(400, [
        "success" => false,
        "message" => "Please select a valid pickup date."
    ]);
}


if (
    !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $pickupTime) ||
    $pickupTime < "10:00" ||
    $pickupTime > "21:00"
) {
    sendResponse(400, [
        "success" => false,
        "message" => "Pickup time must be between 10:00 AM and 9:00 PM."
    ]);
}


$_SESSION["checkout_details"] = [
    "name" => $name,
    "email" => $email,
    "phone" => $phone,
    "pickup_date" => $pickupDate,
    "pickup_time" => $pickupTime,
    "payment" => $payment
];

sendResponse(200, [
    "success" => true,
    "message" => "Checkout information saved successfully.",
    "checkout_details" => $_SESSION["checkout_details"]
]);

?>
