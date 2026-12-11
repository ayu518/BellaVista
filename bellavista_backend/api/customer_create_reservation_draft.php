
<?php

date_default_timezone_set("Asia/Manila");

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

startCustomerSession();

header("Content-Type: application/json; charset=UTF-8");

function respond($success, $message = "", $status = 200, $extra = [])
{
    http_response_code($status);

    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $extra));

    exit;
}



if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(false, "Invalid request method.", 405);
}



if (empty($_SESSION["customer_id"])) {
    respond(false, "Please log in before making a reservation.", 401);
}

requireCsrfToken();



$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    respond(false, "Invalid reservation information.", 400);
}



$lastName = trim($input["last_name"] ?? "");
$firstName = trim($input["first_name"] ?? "");
$middleInitial = trim($input["middle_initial"] ?? "");

$email = trim($input["email"] ?? "");
$phone = trim($input["phone"] ?? "");

$date = trim($input["date"] ?? "");
$time = trim($input["time"] ?? "");

$guestCount = (int)($input["guest_count"] ?? 0);
$tableId = (int)($input["table_id"] ?? 0);

$specialRequest = trim($input["special_request"] ?? "");

$outsideFoodAcknowledged =
    !empty($input["outside_food_acknowledged"]) ? 1 : 0;

$bookingChoice = $input["booking_choice"] ?? "preorder";



if ($lastName === "" || strlen($lastName) > 50) {
    respond(false, "Please enter a valid last name.", 400);
}

if ($firstName === "" || strlen($firstName) > 50) {
    respond(false, "Please enter a valid first name.", 400);
}

if (strlen($middleInitial) > 5) {
    respond(false, "Please enter a valid middle initial.", 400);
}

if (
    $middleInitial !== "" &&
    !preg_match('/^\p{L}\.?$/u', $middleInitial)
) {
    respond(false, "Middle initial must contain only one letter.", 400);
}



$nameParts = [$firstName];

if ($middleInitial !== "") {
    $nameParts[] = rtrim($middleInitial, ".") . ".";
}

$nameParts[] = $lastName;

$name = implode(" ", $nameParts);

if (strlen($name) > 100) {
    respond(false, "Your complete name is too long.", 400);
}



if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    respond(false, "Please enter a valid email address.", 400);
}

if ($phone === "" || strlen($phone) > 30) {
    respond(false, "Please enter a valid contact number.", 400);
}

if ($guestCount < 1 || $guestCount > 20) {
    respond(false, "Guest count must be between 1 and 20.", 400);
}

if ($tableId <= 0) {
    respond(false, "Please select a table.", 400);
}

if (strlen($specialRequest) > 1000) {
    respond(false, "Your special request is too long.", 400);
}

if ($outsideFoodAcknowledged !== 1) {
    respond(false, "Please acknowledge the outside food policy.", 400);
}

if (!in_array($bookingChoice, ["reservation_only", "preorder"], true)) {
    respond(false, "Invalid booking option.", 400);
}



$dateObject = DateTime::createFromFormat("!Y-m-d", $date);

if (!$dateObject || $dateObject->format("Y-m-d") !== $date) {
    respond(false, "Please select a valid reservation date.", 400);
}

if ($dateObject < new DateTime("today")) {
    respond(false, "You cannot select a date in the past.", 400);
}

if ($dateObject->format("N") == 1) {
    respond(false, "The restaurant is closed every Monday.", 400);
}



$timeObject = DateTime::createFromFormat("!H:i", $time);

if (!$timeObject || $timeObject->format("H:i") !== $time) {
    respond(false, "Please select a valid reservation time.", 400);
}

if ($time < "10:00" || $time > "19:50") {
    respond(false, "Reservations are available from 10:00 AM to 7:50 PM.", 400);
}

if (((int)$timeObject->format("i") % 10) !== 0) {
    respond(false, "Please select a time in 10-minute intervals.", 400);
}

$selectedDateTime = DateTime::createFromFormat(
    "Y-m-d H:i",
    $date . " " . $time
);

$earliest = (new DateTime())->modify("+1 hour");

if (!$selectedDateTime || $selectedDateTime <= $earliest) {
    respond(false, "Reservations must be made at least one hour in advance.", 400);
}

try {

    

    $stmt = $conn->prepare("
        SELECT
            id,
            table_name,
            table_type,
            min_capacity,
            max_capacity
        FROM restaurant_tables
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->bind_param("i", $tableId);
    $stmt->execute();

    $table = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$table) {
        respond(false, "The selected table does not exist.", 400);
    }

    if (
        $guestCount < (int)$table["min_capacity"] ||
        $guestCount > (int)$table["max_capacity"]
    ) {
        respond(false, "The selected table cannot accommodate your guest count.", 400);
    }

    

    $selectedTime = $time . ":00";

    $stmt = $conn->prepare("
        SELECT id
        FROM reservations
        WHERE table_id = ?
          AND reservation_date = ?
          AND status IN ('Pending', 'Confirmed', 'Seated', 'Completed')
          AND reservation_time < ADDTIME(?, '02:10:00')
          AND (
            CASE
              WHEN status = 'Completed' AND completed_at IS NOT NULL
              THEN ADDTIME(TIME(completed_at), '00:10:00')
              ELSE ADDTIME(reservation_time, '02:10:00')
            END
          ) > ?
        LIMIT 1
    ");

    $stmt->bind_param(
        "isss",
        $tableId,
        $date,
        $selectedTime,
        $selectedTime
    );

    $stmt->execute();

    $conflict = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if ($conflict) {
        respond(
            false,
            "This table is no longer available at the selected time. Please choose another time.",
            409
        );
    }

    

    $baseFee = 0;
    $extraPersonFee = 0;

    if ($table["table_type"] === "Family") {
        $baseFee = 500;
    } elseif ($table["table_type"] === "VIP") {
        $baseFee = 2500;
        $extraPersonFee = max(0, $guestCount - 15) * 300;
    } elseif ($table["table_type"] !== "Standard") {
        respond(false, "Invalid table type.", 400);
    }

    $totalFee = $baseFee + $extraPersonFee;

    $minimumOrder = (
        $bookingChoice === "preorder" &&
        $table["table_type"] === "Standard"
    ) ? 1000 : 0;

    

    $bookingType = $bookingChoice === "reservation_only"
        ? "Reservation Only"
        : "Dine-in Pre-order";

    

    unset($_SESSION["dinein_order_success"]);

    

    $_SESSION["reservation_summary"] = [
        "booking_type" => $bookingType,

        "last_name" => $lastName,
        "first_name" => $firstName,
        "middle_initial" => $middleInitial,

        "name" => $name,

        "email" => $email,
        "phone" => $phone,

        "date" => $date,
        "time" => $selectedTime,

        "guests" => $guestCount,

        "table_type" => $table["table_type"],
        "table_name" => $table["table_name"],
        "table_id" => (int)$table["id"],

        "fee" => $totalFee,
        "base_fee" => $baseFee,
        "extra_person_fee" => $extraPersonFee,
        "minimum_order" => $minimumOrder,

        "special_request" => $specialRequest,
        "outside_food_acknowledged" => 1
    ];

    

    if ($bookingChoice === "reservation_only") {
        unset($_SESSION["dinein_cart"]);
    }

    

    respond(true, "Reservation details saved.", 200, [
        "booking_type" => $bookingType,
        "next_page" => $bookingChoice === "reservation_only"
            ? "dinein_checkout.php"
            : "dinein_menu.php"
    ]);

} catch (Throwable $e) {

    error_log("Reservation draft error: " . $e->getMessage());

    respond(
        false,
        "Unable to save your reservation details. Please try again.",
        500
    );
}

?>
