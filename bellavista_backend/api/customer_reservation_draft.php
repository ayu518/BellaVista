
<?php

require_once "../config/session.php";

startCustomerSession();

header("Content-Type: application/json");

function respond($success, $message = "", $data = [], $status = 200)
{
    http_response_code($status);

    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $data));

    exit;
}


if (empty($_SESSION["customer_id"])) {
    respond(false, "Please log in to continue.", [], 401);
}


if (
    empty($_SESSION["reservation_summary"]) ||
    !is_array($_SESSION["reservation_summary"])
) {
    respond(false, "No reservation details were found.", [], 404);
}

$reservation = $_SESSION["reservation_summary"];


$requiredFields = [
    "name",
    "date",
    "time",
    "table_id",
    "table_name",
    "table_type",
    "guests"
];

foreach ($requiredFields as $field) {
    if (
        !isset($reservation[$field]) ||
        $reservation[$field] === ""
    ) {
        respond(false, "Your reservation details are incomplete.", [], 400);
    }
}


respond(true, "Reservation details retrieved successfully.", [
    "reservation" => [
        "name" => $reservation["name"],
        "date" => $reservation["date"],
        "time" => $reservation["time"],
        "table_id" => (int)$reservation["table_id"],
        "table_name" => $reservation["table_name"],
        "table_type" => $reservation["table_type"],
        "guests" => (int)$reservation["guests"],
        "booking_type" => $reservation["booking_type"] ?? "Dine-in Pre-order"
    ]
]);

?>
