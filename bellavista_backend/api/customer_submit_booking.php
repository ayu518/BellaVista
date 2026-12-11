
<?php

date_default_timezone_set('Asia/Manila');

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

startCustomerSession();

header("Content-Type: application/json; charset=UTF-8");

function respond($success, $message, $status = 200, $extra = [])
{
    http_response_code($status);

    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $extra));

    exit;
}

function uploadPaymentProof($reservationId)
{
    if (
        !isset($_FILES["payment_proof"]) ||
        $_FILES["payment_proof"]["error"] !== UPLOAD_ERR_OK
    ) {
        throw new Exception("Please upload your payment proof.");
    }

    $file = $_FILES["payment_proof"];

    if ($file["size"] > 5 * 1024 * 1024) {
        throw new Exception("Payment proof must not exceed 5 MB.");
    }

    $types = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "application/pdf" => "pdf"
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file["tmp_name"]);

    if (!isset($types[$mime])) {
        throw new Exception("Only JPG, PNG, and PDF files are accepted.");
    }

    $folder = dirname(__DIR__) . "/uploads/payment_proofs/";

    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
        throw new Exception("Unable to create the payment upload folder.");
    }

    $filename = "payment_" . $reservationId . "_" .
        bin2hex(random_bytes(8)) . "." . $types[$mime];

    if (!move_uploaded_file($file["tmp_name"], $folder . $filename)) {
        throw new Exception("Unable to upload payment proof.");
    }

    return "uploads/payment_proofs/" . $filename;
}



if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(false, "Invalid request method.", 405);
}

if (empty($_SESSION["customer_id"])) {
    respond(false, "Please log in to continue.", 401);
}

requireCsrfToken();

if (!empty($_SESSION["dinein_order_success"])) {
    respond(false, "This booking has already been submitted.", 409);
}



$reservation = $_SESSION["reservation_summary"] ?? null;

if (!is_array($reservation)) {
    respond(false, "Your reservation details have expired. Please start again.", 400);
}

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
    if (!isset($reservation[$field]) || $reservation[$field] === "") {
        unset($_SESSION["reservation_summary"], $_SESSION["dinein_cart"]);
        respond(false, "Some reservation details are missing. Please start again.", 400);
    }
}



$customerId = (int)$_SESSION["customer_id"];



$staffUserId = null;

$lastName = trim($reservation["last_name"] ?? "");
$firstName = trim($reservation["first_name"] ?? "");
$middleInitial = trim($reservation["middle_initial"] ?? "");



$customerName = trim($reservation["name"] ?? "");

if ($firstName !== "" && $lastName !== "") {
    $nameParts = [$firstName];

    if ($middleInitial !== "") {
        $nameParts[] = rtrim($middleInitial, ".") . ".";
    }

    $nameParts[] = $lastName;

    $customerName = implode(" ", $nameParts);
}

$customerEmail = trim($reservation["email"] ?? "");
$customerPhone = trim($reservation["phone"] ?? "");

$reservationDate = $reservation["date"];
$reservationTime = $reservation["time"];

$tableId = (int)$reservation["table_id"];
$tableName = $reservation["table_name"];
$tableType = $reservation["table_type"];
$guestCount = (int)$reservation["guests"];

$bookingType = $reservation["booking_type"] ?? "Dine-in Pre-order";
$isReservationOnly = ($bookingType === "Reservation Only");

if (!in_array($bookingType, ["Reservation Only", "Dine-in Pre-order"], true)) {
    respond(false, "Invalid booking type.", 400);
}

if (
    $customerName === "" ||
    strlen($customerName) > 100 ||
    strlen($customerEmail) > 100 ||
    strlen($customerPhone) > 30
) {
    respond(false, "Please check your customer information.", 400);
}



$dateTime = DateTime::createFromFormat(
    "Y-m-d H:i:s",
    $reservationDate . " " . $reservationTime
);

if (!$dateTime) {
    $dateTime = DateTime::createFromFormat(
        "Y-m-d H:i",
        $reservationDate . " " . $reservationTime
    );
}

if (!$dateTime) {
    respond(false, "Invalid reservation date or time.", 400);
}

$now = new DateTime();
$minimumBookingTime = (clone $now)->modify("+1 hour");

if ($dateTime <= $minimumBookingTime) {
    respond(false, "Reservations must be made at least one hour in advance.", 400);
}

if ($dateTime->format("N") == 1) {
    respond(false, "The restaurant is closed every Monday.", 400);
}

if (
    $dateTime->format("H:i") < "10:00" ||
    $dateTime->format("H:i") > "19:50" ||
    ((int)$dateTime->format("i") % 10 !== 0)
) {
    respond(false, "Reservations are only available from 10:00 AM to 7:50 PM in 10-minute intervals.", 400);
}

if ($guestCount < 1 || $guestCount > 20) {
    respond(false, "The guest count is invalid.", 400);
}

if (
    empty($reservation["outside_food_acknowledged"]) ||
    (int)$reservation["outside_food_acknowledged"] !== 1
) {
    respond(false, "Outside food policy acknowledgment is required.", 400);
}



$baseReservationFee = 0;
$extraGuestCount = 0;
$extraGuestRate = 300;
$extraGuestFee = 0;

if (strcasecmp($tableType, "Family") === 0) {
    $baseReservationFee = 500;
} elseif (strcasecmp($tableType, "VIP") === 0) {
    $baseReservationFee = 2500;
    $extraGuestCount = max(0, $guestCount - 15);
    $extraGuestFee = $extraGuestCount * $extraGuestRate;
} elseif (strcasecmp($tableType, "Standard") !== 0) {
    respond(false, "Invalid table type.", 400);
}

$reservationFee = $baseReservationFee + $extraGuestFee;

$minimumOrder = (
    !$isReservationOnly &&
    strcasecmp($tableType, "Standard") === 0
) ? 1000 : 0;



$items = [];
$foodTotal = 0;

if (!$isReservationOnly) {
    $cart = $_SESSION["dinein_cart"] ?? [];

    if (empty($cart) || !is_array($cart)) {
        respond(false, "Your food order is empty. Please select your food first.", 400);
    }

    foreach ($cart as $id => $quantity) {
        $id = (int)$id;
        $quantity = (int)$quantity;

        if ($id <= 0 || $quantity < 1 || $quantity > 99) {
            respond(false, "Your food cart contains an invalid item or quantity.", 400);
        }

        $stmt = $conn->prepare("
            SELECT id, item_name, price
            FROM menu_items
            WHERE id = ?
              AND is_available = 1
              AND is_deleted = 0
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $item = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if (!$item) {
            respond(false, "One or more food items are no longer available. Please review your cart.", 400);
        }

        $item["quantity"] = $quantity;
        $item["price"] = (float)$item["price"];
        $item["subtotal"] = round($item["price"] * $quantity, 2);

        $items[] = $item;
        $foodTotal += $item["subtotal"];
    }

    $foodTotal = round($foodTotal, 2);

    if ($foodTotal <= 0) {
        respond(false, "Your food order is empty. Please select your food first.", 400);
    }

    if ($minimumOrder > 0 && $foodTotal < $minimumOrder) {
        respond(
            false,
            "Standard tables require a minimum food order of ₱" .
                number_format($minimumOrder, 2) . ".",
            400
        );
    }
}



$allowedChoices = [
    "online_downpayment",
    "online_full",
    "onsite_cash",
    "onsite_card"
];

$paymentChoice = $isReservationOnly
    ? "online_full"
    : ($_POST["payment_choice"] ?? "");

$paymentMethod = trim($_POST["payment_method"] ?? "GCash");
$paymentReference = trim($_POST["payment_reference"] ?? "");

if (!$isReservationOnly && !in_array($paymentChoice, $allowedChoices, true)) {
    respond(false, "Please select a valid payment option.", 400);
}

if (empty($_POST["policy_acknowledged"])) {
    respond(false, "Please acknowledge the payment policy.", 400);
}



$projectedFeeCredit = $isReservationOnly
    ? 0
    : min($reservationFee, $foodTotal);

$foodBalance = max(
    0,
    round($foodTotal - $projectedFeeCredit, 2)
);

$foodDeposit = 0;
$foodDepositPercentage = 0;

if (!$isReservationOnly && $paymentChoice === "online_downpayment") {
    $foodDepositPercentage = 30;
    $foodDeposit = round($foodBalance * 0.30, 2);
} elseif (!$isReservationOnly && $paymentChoice === "online_full") {
    $foodDepositPercentage = 100;
    $foodDeposit = $foodBalance;
}

$feeDue = $reservationFee;

$combinedAmount = round($feeDue + $foodDeposit, 2);
$needsOnlinePayment = $combinedAmount > 0;

if ($needsOnlinePayment) {
    if (!in_array($paymentMethod, ["GCash", "Bank Transfer"], true)) {
        respond(false, "Please select GCash or Bank Transfer for your online payment.", 400);
    }

    if ($paymentReference === "" || strlen($paymentReference) > 100) {
        respond(false, "Please enter a valid payment reference number.", 400);
    }

    if (
        !isset($_FILES["payment_proof"]) ||
        $_FILES["payment_proof"]["error"] !== UPLOAD_ERR_OK
    ) {
        respond(false, "Please upload your payment proof.", 400);
    }
}



$uploadedFile = null;
$transactionStarted = false;

try {
    $conn->begin_transaction();
    $transactionStarted = true;

    

    $stmt = $conn->prepare("
        SELECT id, table_name, table_type, min_capacity, max_capacity
        FROM restaurant_tables
        WHERE id = ?
        FOR UPDATE
    ");

    $stmt->bind_param("i", $tableId);
    $stmt->execute();

    $selectedTable = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$selectedTable) {
        throw new Exception("The selected table is no longer available.");
    }

    if (
        (int)$selectedTable["min_capacity"] > $guestCount ||
        (int)$selectedTable["max_capacity"] < $guestCount
    ) {
        throw new Exception("The selected table cannot accommodate the number of guests.");
    }

    if (
        $selectedTable["table_type"] !== $tableType ||
        $selectedTable["table_name"] !== $tableName
    ) {
        throw new Exception("Your selected table details have changed. Please select a table again.");
    }

    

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
        $reservationDate,
        $reservationTime,
        $reservationTime
    );

    $stmt->execute();

    $overlap = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if ($overlap) {
        throw new Exception("Sorry, this table has already been reserved for that time. Please choose another time.");
    }

    

    $reservationStatus = "Pending";
    $specialRequest = $reservation["special_request"] ?? "";
    $outsideFoodAcknowledged = 1;

    

    $stmt = $conn->prepare("
        INSERT INTO reservations (
            customer_name,
            customer_email,
            customer_phone,
            user_id,
            customer_id,
            table_id,
            reservation_date,
            reservation_time,
            guest_count,
            reservation_fee,
            status,
            special_request,
            outside_food_acknowledged,
            booking_type
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssiiissidssis",
        $customerName,
        $customerEmail,
        $customerPhone,
        $staffUserId,
        $customerId,
        $tableId,
        $reservationDate,
        $reservationTime,
        $guestCount,
        $reservationFee,
        $reservationStatus,
        $specialRequest,
        $outsideFoodAcknowledged,
        $bookingType
    );

    if (!$stmt->execute()) {
        throw new Exception("Unable to save your reservation.");
    }

    $reservationId = $conn->insert_id;

    $stmt->close();

    

    if ($needsOnlinePayment) {
        $uploadedFile = uploadPaymentProof($reservationId);
    }

    $savedProof = $needsOnlinePayment ? $uploadedFile : null;
    $savedReference = $needsOnlinePayment ? $paymentReference : null;

    $orderId = null;
    $verification = $needsOnlinePayment ? "Pending" : "Not Submitted";
    $feeCredit = 0;

    

    if (!$isReservationOnly) {
        $stmt = $conn->prepare("
            SELECT id
            FROM orders
            WHERE reservation_id = ?
              AND order_type = 'Dine-in'
              AND order_status != 'Cancelled'
            LIMIT 1
        ");

        $stmt->bind_param("i", $reservationId);
        $stmt->execute();

        $duplicate = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if ($duplicate) {
            throw new Exception("An order already exists for this reservation.");
        }

        $amountPaid = 0;
        $remaining = max(0, round($foodTotal - $amountPaid, 2));
        $paymentStatus = "Unpaid";

        $orderMethod = $needsOnlinePayment
            ? $paymentMethod
            : ($paymentChoice === "onsite_cash" ? "Cash" : "Card");

        $notes = "Food payment option: " . $paymentChoice .
            ". Reservation fee and food payment are submitted together when online payment is required.";

        $orderType = "Dine-in";
        $orderStatus = "Scheduled";

        $stmt = $conn->prepare("
            INSERT INTO orders (
                user_id,
                customer_id,
                reservation_id,
                order_type,
                order_status,
                total_amount,
                payment_status,
                payment_method,
                order_notes,
                customer_name,
                customer_email,
                customer_phone,
                deposit_percentage,
                required_deposit,
                reservation_fee_credit,
                amount_paid,
                remaining_balance,
                payment_verification_status,
                payment_proof,
                payment_reference
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "iiissdssssssdddddsss",
            $staffUserId,
            $customerId,
            $reservationId,
            $orderType,
            $orderStatus,
            $foodTotal,
            $paymentStatus,
            $orderMethod,
            $notes,
            $customerName,
            $customerEmail,
            $customerPhone,
            $foodDepositPercentage,
            $foodDeposit,
            $feeCredit,
            $amountPaid,
            $remaining,
            $verification,
            $savedProof,
            $savedReference
        );

        if (!$stmt->execute()) {
            throw new Exception("Unable to save your food order.");
        }

        $orderId = $conn->insert_id;

        $stmt->close();

        

        $stmt = $conn->prepare("
            INSERT INTO order_items (
                order_id,
                menu_item_id,
                quantity,
                item_price
            ) VALUES (?, ?, ?, ?)
        ");

        foreach ($items as $item) {
            $itemId = (int)$item["id"];
            $quantity = (int)$item["quantity"];
            $price = (float)$item["price"];

            $stmt->bind_param(
                "iiid",
                $orderId,
                $itemId,
                $quantity,
                $price
            );

            if (!$stmt->execute()) {
                throw new Exception("Unable to save a food order item.");
            }
        }

        $stmt->close();
    }

    

    if ($feeDue > 0) {
        $pending = "Pending";

        $stmt = $conn->prepare("
            UPDATE reservations
            SET reservation_fee_payment_status = ?,
                reservation_fee_payment_method = ?,
                reservation_fee_payment_proof = ?,
                reservation_fee_payment_reference = ?,
                reservation_fee_paid_amount = 0
            WHERE id = ?
        ");

        $stmt->bind_param(
            "ssssi",
            $pending,
            $paymentMethod,
            $savedProof,
            $savedReference,
            $reservationId
        );
    } else {
        $stmt = $conn->prepare("
            UPDATE reservations
            SET reservation_fee_payment_status = 'Not Required',
                reservation_fee_paid_amount = 0
            WHERE id = ?
        ");

        $stmt->bind_param("i", $reservationId);
    }

    if (!$stmt->execute()) {
        throw new Exception("Unable to save reservation payment information.");
    }

    $stmt->close();

    

    $conn->commit();
    $transactionStarted = false;

    

    $receiptItems = [];

    foreach ($items as $item) {
        $receiptItems[] = [
            "name" => $item["item_name"],
            "quantity" => $item["quantity"],
            "price" => $item["price"],
            "subtotal" => $item["subtotal"]
        ];
    }

    $choiceLabels = [
        "online_downpayment" => "Online Downpayment (30%)",
        "online_full" => "Online Full Payment",
        "onsite_cash" => "Cash After Meal",
        "onsite_card" => "Card After Meal"
    ];

    $receipt = [
        "reservation_id" => $reservationId,
        "order_id" => $orderId,
        "booking_type" => $bookingType,
        "receipt_date" => date("F d, Y h:i A"),

        "last_name" => $lastName,
        "first_name" => $firstName,
        "middle_initial" => $middleInitial,

        "customer_name" => $customerName,

        "customer_email" => $customerEmail,
        "customer_phone" => $customerPhone,

        "date" => date("F d, Y", strtotime($reservationDate)),
        "time" => date("h:i A", strtotime($reservationTime)),
        "table" => $tableName,
        "table_type" => $tableType,
        "guests" => $guestCount,

        "items" => $receiptItems,
        "food_total" => $foodTotal,
        "has_food_order" => !$isReservationOnly,

        "base_reservation_fee" => $baseReservationFee,
        "extra_guest_count" => $extraGuestCount,
        "extra_guest_rate" => $extraGuestRate,
        "extra_guest_fee" => $extraGuestFee,

        "reservation_fee" => $reservationFee,
        "fee_credit" => $feeCredit,
        "fee_due" => $feeDue,

        "food_balance" => max(0, round($foodBalance - $foodDeposit, 2)),
        "food_deposit" => $foodDeposit,
        "food_deposit_percentage" => $foodDepositPercentage,
        "combined_amount" => $combinedAmount,

        "payment_choice" => $isReservationOnly
            ? "Reservation Fee Only"
            : $choiceLabels[$paymentChoice],

        "payment_method" => $needsOnlinePayment
            ? $paymentMethod
            : "No payment required",

        "payment_reference" => $savedReference,
        "verification" => $verification,

        "reservation_verification" => $feeDue > 0
            ? "Pending"
            : "Not Required"
    ];

    $_SESSION["dinein_order_success"] = $receipt;

    

    unset(
        $_SESSION["reservation_summary"],
        $_SESSION["dinein_cart"]
    );

    respond(true, "Your reservation has been submitted successfully.", 200, [
        "receipt" => $receipt
    ]);

} catch (Throwable $ex) {

    if ($transactionStarted) {
        $conn->rollback();
    }

    

    if ($uploadedFile) {
        $path = dirname(__DIR__) . "/" . $uploadedFile;

        if (is_file($path)) {
            unlink($path);
        }
    }

    error_log("Customer booking submission error: " . $ex->getMessage());

    respond(false, $ex->getMessage(), 400);
}

?>
