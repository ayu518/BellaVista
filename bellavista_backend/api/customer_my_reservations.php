
<?php

date_default_timezone_set("Asia/Manila");

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

startCustomerSession();

header("Content-Type: application/json; charset=UTF-8");

function respond($success, $message = "", $data = [], $status = 200)
{
    http_response_code($status);

    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);

    exit;
}


if (empty($_SESSION["customer_id"])) {
    respond(false, "Please sign in to view your reservations.", [], 401);
}

$customerId = (int)$_SESSION["customer_id"];
$method = $_SERVER["REQUEST_METHOD"];





if ($method === "GET") {

    $sql = "
        SELECT
            r.id,
            r.customer_name,
            r.reservation_date,
            r.reservation_time,
            r.guest_count,
            r.reservation_fee,
            r.reservation_fee_paid_amount,
            r.status,
            r.reservation_fee_payment_status,
            r.booking_type,
            r.cancellation_fee_status,

            r.reservation_fee_refund_status,
            r.reservation_fee_refund_amount,
            r.reservation_fee_refund_started_at,
            r.reservation_fee_refunded_at,

            t.table_name,
            t.table_type,

            o.id AS order_id,
            o.total_amount AS food_total,
            o.amount_paid AS order_amount_paid,
            o.reservation_fee_credit,
            o.payment_verification_status,
            o.food_refund_amount,
            o.food_refund_status,
            o.food_refunded_at

        FROM reservations r

        LEFT JOIN restaurant_tables t
            ON r.table_id = t.id

        LEFT JOIN orders o
            ON o.id = (
                SELECT o2.id
                FROM orders o2
                WHERE o2.reservation_id = r.id
                  AND o2.order_type = 'Dine-in'
                ORDER BY o2.id DESC
                LIMIT 1
            )

        WHERE r.customer_id = ?

        ORDER BY
            r.reservation_date DESC,
            r.reservation_time DESC
    ";

    try {

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $customerId);
        $stmt->execute();

        $result = $stmt->get_result();
        $reservations = [];

        $timezone = new DateTimeZone("Asia/Manila");
        $now = new DateTimeImmutable("now", $timezone);

        while ($row = $result->fetch_assoc()) {

            $reservationDateTime = new DateTimeImmutable(
                $row["reservation_date"] . " " . $row["reservation_time"],
                $timezone
            );

            $reservationFee = (float)$row["reservation_fee"];
            $reservationFeePaid = (float)$row["reservation_fee_paid_amount"];

            $foodTotal = (float)($row["food_total"] ?? 0);
            $orderAmountPaid = (float)($row["order_amount_paid"] ?? 0);
            $feeCredit = (float)($row["reservation_fee_credit"] ?? 0);

            
            $foodAmountPaid = max(0, $orderAmountPaid - $feeCredit);
            $foodAmountPaid = min($foodAmountPaid, $foodTotal);

            $status = $row["status"];

            $activeReservation = in_array(
                $status,
                ["Pending", "Confirmed"],
                true
            );

            $canCancel = $activeReservation &&
                $reservationDateTime > $now;

            $secondsUntilReservation =
                $reservationDateTime->getTimestamp() -
                $now->getTimestamp();

            
            $within24Hours =
                $secondsUntilReservation > 0 &&
                $secondsUntilReservation < 86400;

            $row["reservation_fee"] = $reservationFee;
            $row["reservation_fee_paid_amount"] = $reservationFeePaid;

            $row["reservation_fee_refund_status"] =
                $row["reservation_fee_refund_status"] ?? "Not Applicable";

            $row["reservation_fee_refund_amount"] =
                (float)($row["reservation_fee_refund_amount"] ?? 0);

            $row["food_total"] = $foodTotal;
            $row["order_amount_paid"] = $orderAmountPaid;
            $row["reservation_fee_credit"] = $feeCredit;
            $row["food_amount_paid"] = $foodAmountPaid;

            $row["food_refund_amount"] =
                (float)($row["food_refund_amount"] ?? 0);

            $row["food_refund_status"] =
                $row["food_refund_status"] ?? "Not Applicable";

            $row["payment_verification_status"] =
                $row["payment_verification_status"] ?? "No Food Order";

            $row["reservation_fee_payment_status"] =
                $row["reservation_fee_payment_status"] ?? "Not Required";

            $row["table_name"] =
                $row["table_name"] ?? "Not available";

            $row["table_type"] =
                $row["table_type"] ?? "N/A";

            $row["booking_type"] =
                $row["booking_type"] ?? "Not available";

            $row["can_cancel"] = $canCancel;
            $row["within_24_hours"] = $within24Hours;

            $reservations[] = $row;
        }

        $stmt->close();

        respond(true, "Reservations retrieved successfully.", [
            "customer_name" => $_SESSION["customer_name"] ?? "Customer",
            "reservations" => $reservations
        ]);

    } catch (Throwable $error) {

        error_log("Customer reservations error: " . $error->getMessage());

        respond(false, "Unable to retrieve your reservations.", [], 500);
    }
}





if ($method === "POST") {

    requireCsrfToken();

    $input = json_decode(file_get_contents("php://input"), true);

    if (!is_array($input)) {
        respond(false, "Invalid request data.", [], 400);
    }

    if (($input["action"] ?? "") !== "cancel") {
        respond(false, "Invalid action.", [], 400);
    }

    $reservationId = (int)($input["reservation_id"] ?? 0);

    if ($reservationId <= 0) {
        respond(false, "Invalid reservation number.", [], 400);
    }

    $timezone = new DateTimeZone("Asia/Manila");
    $now = new DateTimeImmutable("now", $timezone);

    try {

        $conn->begin_transaction();

        
        $checkSql = "
            SELECT
                r.id,
                r.reservation_date,
                r.reservation_time,
                r.reservation_fee,
                r.reservation_fee_paid_amount,
                r.status,
                t.table_type

            FROM reservations r

            LEFT JOIN restaurant_tables t
                ON r.table_id = t.id

            WHERE r.id = ?
              AND r.customer_id = ?

            LIMIT 1
            FOR UPDATE
        ";

        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ii", $reservationId, $customerId);
        $checkStmt->execute();

        $reservation = $checkStmt->get_result()->fetch_assoc();

        $checkStmt->close();

        if (!$reservation) {
            $conn->rollback();
            respond(false, "Reservation not found.", [], 404);
        }

        if (!in_array(
            $reservation["status"],
            ["Pending", "Confirmed"],
            true
        )) {
            $conn->rollback();

            respond(
                false,
                "This reservation can no longer be cancelled.",
                [],
                400
            );
        }

        $reservationDateTime = new DateTimeImmutable(
            $reservation["reservation_date"] . " " .
            $reservation["reservation_time"],
            $timezone
        );

        if ($reservationDateTime <= $now) {
            $conn->rollback();

            respond(
                false,
                "This reservation has already passed and can no longer be cancelled.",
                [],
                400
            );
        }

        $secondsUntilReservation =
            $reservationDateTime->getTimestamp() -
            $now->getTimestamp();

        
        $lessThan24Hours = $secondsUntilReservation < 86400;

        
        $orderSql = "
            SELECT
                id,
                total_amount,
                amount_paid,
                reservation_fee_credit,
                food_refund_amount,
                food_refund_status

            FROM orders

            WHERE reservation_id = ?
              AND order_type = 'Dine-in'

            ORDER BY id DESC
            LIMIT 1
            FOR UPDATE
        ";

        $orderStmt = $conn->prepare($orderSql);
        $orderStmt->bind_param("i", $reservationId);
        $orderStmt->execute();

        $order = $orderStmt->get_result()->fetch_assoc();

        $orderStmt->close();

        $foodAmountPaid = 0;
        $refundAmount = 0;
        $refundStatus = "Not Applicable";

        
        
        
        

        if ($order) {

            $amountPaid = (float)$order["amount_paid"];
            $feeCredit = (float)$order["reservation_fee_credit"];
            $foodTotal = (float)$order["total_amount"];

            $foodAmountPaid = max(0, $amountPaid - $feeCredit);
            $foodAmountPaid = min($foodAmountPaid, $foodTotal);

            if ($foodAmountPaid > 0) {
                $refundAmount = $foodAmountPaid;
                $refundStatus = "Pending";
            }
        }

        
        
        

        $reservationFee = (float)$reservation["reservation_fee"];

        $reservationFeePaid =
            (float)$reservation["reservation_fee_paid_amount"];

        $reservationFeeRefundStatus = "Not Applicable";
        $reservationFeeRefundAmount = 0;

        if ($reservationFee <= 0) {

            $feeStatus = "No Fee";

        } elseif ($reservationFeePaid <= 0) {

            $feeStatus = "Unpaid - No Refund Due";
            $reservationFeeRefundStatus = "Not Applicable";

        } elseif ($lessThan24Hours) {

            $feeStatus = "Non-Refundable";
            $reservationFeeRefundStatus = "Not Eligible";

        } else {

            $feeStatus = "Refundable";
            $reservationFeeRefundStatus = "Eligible";
            $reservationFeeRefundAmount = $reservationFeePaid;
        }

        
        
        

        if ($order) {

            $refundUpdateSql = "
                UPDATE orders
                SET
                    food_refund_amount = ?,
                    food_refund_status = ?
                WHERE id = ?
            ";

            $refundUpdateStmt = $conn->prepare($refundUpdateSql);

            $orderId = (int)$order["id"];

            $refundUpdateStmt->bind_param(
                "dsi",
                $refundAmount,
                $refundStatus,
                $orderId
            );

            $refundUpdateStmt->execute();
            $refundUpdateStmt->close();
        }

        
        
        

        $updateSql = "
            UPDATE reservations

            SET
                status = 'Cancelled',
                cancellation_fee_status = ?,
                reservation_fee_refund_status = ?,
                reservation_fee_refund_amount = ?

            WHERE id = ?
              AND customer_id = ?
              AND status IN ('Pending', 'Confirmed')
        ";

        $updateStmt = $conn->prepare($updateSql);

        $updateStmt->bind_param(
            "ssdii",
            $feeStatus,
            $reservationFeeRefundStatus,
            $reservationFeeRefundAmount,
            $reservationId,
            $customerId
        );

        $updateStmt->execute();

        $affectedRows = $updateStmt->affected_rows;

        $updateStmt->close();

        if ($affectedRows <= 0) {
            $conn->rollback();

            respond(
                false,
                "The reservation could not be cancelled. Please refresh and try again.",
                [],
                400
            );
        }

        $conn->commit();

        
        
        

        $message = "Your reservation has been successfully cancelled.";

        if ($refundStatus === "Pending") {

            $message .= " Your food payment of ₱"
                . number_format($refundAmount, 2)
                . " is eligible for a refund and has been submitted for staff processing.";

        } elseif ($refundStatus === "Not Applicable") {

            $message .= " No food payment refund is applicable.";
        }

        if ($feeStatus === "Non-Refundable") {

            $message .= " Your reservation fee is non-refundable because you cancelled less than 24 hours before your reservation.";

        } elseif ($feeStatus === "Refundable") {

            $message .= " Your paid reservation fee of ₱"
                . number_format($reservationFeeRefundAmount, 2)
                . " is eligible for a refund because you cancelled at least 24 hours before your reservation. It is separate from your food payment refund and is awaiting staff processing.";

        } elseif ($feeStatus === "Unpaid - No Refund Due") {

            $message .= " No reservation fee refund is due because the reservation fee was not paid.";
        }

        respond(true, $message, [
            "reservation_fee_refund_status" => $reservationFeeRefundStatus,
            "reservation_fee_refund_amount" => $reservationFeeRefundAmount,
            "food_refund_status" => $refundStatus,
            "food_refund_amount" => $refundAmount
        ]);

    } catch (Throwable $error) {

        $conn->rollback();

        error_log("Reservation cancellation error: " . $error->getMessage());

        respond(
            false,
            "An error occurred while cancelling your reservation. Please try again.",
            [],
            500
        );
    }
}

header("Allow: GET, POST");

respond(false, "Method not allowed.", [], 405);
