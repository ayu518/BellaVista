
<?php
date_default_timezone_set("Asia/Manila");

require_once "../config/database.php";
require_once "../config/session.php";

startCustomerSession();

header("Content-Type: application/json; charset=UTF-8");

function respond($success, $message, $extra = [], $status = 200)
{
    http_response_code($status);

    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $extra));

    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(false, "Invalid request method.", [], 405);
}

if (empty($_SESSION["customer_id"])) {
    respond(false, "Please log in to check reservation availability.", [], 401);
}

$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    respond(false, "Invalid request data.", [], 400);
}

$date = trim($input["date"] ?? "");
$guestCount = (int)($input["guest_count"] ?? 0);

$dateObject = DateTime::createFromFormat("!Y-m-d", $date);

if (!$dateObject || $dateObject->format("Y-m-d") !== $date) {
    respond(false, "Please select a valid reservation date.", [], 400);
}

if ($guestCount < 1 || $guestCount > 20) {
    respond(false, "Guest count must be between 1 and 20.", [], 400);
}

if ($dateObject->format("N") == 1) {
    respond(false, "The restaurant is closed every Monday.", [], 400);
}

$today = new DateTime("today");

if ($dateObject < $today) {
    respond(false, "You cannot select a date in the past.", [], 400);
}

$now = new DateTime();
$earliest = (clone $now)->modify("+1 hour");

try {
    

    $stmt = $conn->prepare("
        SELECT
            id,
            table_name,
            table_type,
            min_capacity,
            max_capacity
        FROM restaurant_tables
        WHERE min_capacity <= ?
          AND max_capacity >= ?
        ORDER BY
            CASE
                WHEN table_type = 'Standard' THEN 1
                WHEN table_type = 'Family' THEN 2
                WHEN table_type = 'VIP' THEN 3
                ELSE 4
            END,
            table_name ASC
    ");

    $stmt->bind_param("ii", $guestCount, $guestCount);
    $stmt->execute();

    $result = $stmt->get_result();

    $tables = [];

    while ($row = $result->fetch_assoc()) {
        $tables[] = [
            "id" => (int)$row["id"],
            "table_name" => $row["table_name"],
            "table_type" => $row["table_type"],
            "min_capacity" => (int)$row["min_capacity"],
            "max_capacity" => (int)$row["max_capacity"]
        ];
    }

    $stmt->close();

    if (empty($tables)) {
        respond(true, "No tables can accommodate the selected guest count.", [
            "tables" => [],
            "slots" => []
        ]);
    }

    

    $stmt = $conn->prepare("
        SELECT
            table_id,
            reservation_time,
            status,
            completed_at
        FROM reservations
        WHERE reservation_date = ?
          AND status IN ('Pending', 'Confirmed', 'Seated', 'Completed')
    ");

    $stmt->bind_param("s", $date);
    $stmt->execute();

    $result = $stmt->get_result();

    $reservations = [];

    while ($row = $result->fetch_assoc()) {
        $reservations[] = $row;
    }

    $stmt->close();

    

    $slots = [];

    for ($minutes = 600; $minutes <= 1190; $minutes += 10) {

        $hour = intdiv($minutes, 60);
        $minute = $minutes % 60;

        $time = sprintf("%02d:%02d:00", $hour, $minute);

        $slotDateTime = DateTime::createFromFormat(
            "Y-m-d H:i:s",
            $date . " " . $time
        );

        $isPastOrTooSoon = (
            $slotDateTime <= $earliest
        );

        $availableTables = [];

        foreach ($tables as $table) {

            $blocked = $isPastOrTooSoon;

            if (!$blocked) {
                foreach ($reservations as $existing) {

                    if ((int)$existing["table_id"] !== $table["id"]) {
                        continue;
                    }

                    $existingStart = strtotime(
                        $date . " " . $existing["reservation_time"]
                    );

                    $newStart = strtotime(
                        $date . " " . $time
                    );

                    $newEnd = $newStart + (130 * 60);

                    if (
                        $existing["status"] === "Completed" &&
                        !empty($existing["completed_at"])
                    ) {
                        $existingEnd = strtotime($existing["completed_at"]) + (10 * 60);
                    } else {
                        $existingEnd = $existingStart + (130 * 60);
                    }

                    if (
                        $newStart < $existingEnd &&
                        $newEnd > $existingStart
                    ) {
                        $blocked = true;
                        break;
                    }
                }
            }

            if (!$blocked) {
                $availableTables[] = $table;
            }
        }

        $slots[] = [
            "time" => $time,
            "available" => !empty($availableTables),
            "tables" => $availableTables
        ];
    }

    respond(true, "Reservation availability loaded.", [
        "tables" => $tables,
        "slots" => $slots
    ]);

} catch (Throwable $e) {
    error_log("Reservation availability error: " . $e->getMessage());

    respond(false, "Unable to check reservation availability. Please try again.", [], 500);
}
?>
