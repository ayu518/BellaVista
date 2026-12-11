
<?php

require_once "../config/database.php";
require_once "../config/session.php";
require_once "../config/security.php";

startStaffSession();

header("Content-Type: application/json; charset=UTF-8");
date_default_timezone_set("Asia/Manila");





if (
    !isset($_SESSION["staff_id"]) ||
    !in_array($_SESSION["staff_role"] ?? "", ["admin", "manager"], true)
) {
    http_response_code(403);

    echo json_encode([
        "success" => false,
        "message" => "Access denied."
    ]);

    exit;
}

$staffId = (int) $_SESSION["staff_id"];





function respond($success, $message = "", $data = [], $statusCode = 200)
{
    http_response_code($statusCode);

    echo json_encode([
        "success" => $success,
        "message" => $message,
        "data" => $data
    ]);

    exit;
}





function calculatePaymentStatus($amountPaid, $total)
{
    if ($amountPaid >= $total) {
        return "Paid";
    }

    if ($amountPaid > 0) {
        return "Downpayment";
    }

    return "Unpaid";
}





if ($_SERVER["REQUEST_METHOD"] === "GET") {

    try {

        $sql = "
            SELECT
                r.*,
                rt.table_name,
                rt.table_type,
                rt.status AS table_status,

                o.id AS linked_order_id,
                o.order_status AS linked_order_status,
                o.total_amount AS linked_order_total,
                o.payment_status AS linked_order_payment_status

            FROM reservations r

            LEFT JOIN restaurant_tables rt
                ON r.table_id = rt.id

            LEFT JOIN orders o
                ON o.reservation_id = r.id
                AND o.order_type = 'Dine-in'

            WHERE r.status NOT IN (
                'No-show',
                'Completed'
            )

            ORDER BY
                r.reservation_date DESC,
                r.reservation_time DESC
        ";

        $result = $conn->query($sql);

        if (!$result) {
            throw new Exception("Unable to retrieve reservations.");
        }

        $reservations = [];

        while ($row = $result->fetch_assoc()) {

            $row["id"] = (int) $row["id"];
            $row["table_id"] = (int) $row["table_id"];
            $row["guest_count"] = (int) $row["guest_count"];

            $row["reservation_fee"] =
                (float) ($row["reservation_fee"] ?? 0);

            $row["reservation_fee_paid_amount"] =
                (float) ($row["reservation_fee_paid_amount"] ?? 0);

            $row["reservation_fee_refund_amount"] =
                (float) ($row["reservation_fee_refund_amount"] ?? 0);

            
            $refundStatus =
                $row["reservation_fee_refund_status"] ?? "Not Applicable";

            $cancellationFeeStatus =
                $row["cancellation_fee_status"] ?? "";

            if (
                $refundStatus === "Not Applicable" &&
                $cancellationFeeStatus === "Refundable" &&
                $row["reservation_fee_paid_amount"] > 0 &&
                ($row["reservation_fee_payment_status"] ?? "") === "Verified"
            ) {
                $refundStatus = "Eligible";

            } elseif (
                $refundStatus === "Not Applicable" &&
                in_array(
                    $cancellationFeeStatus,
                    [
                        "Non-Refundable",
                        "Unpaid - No Refund Due"
                    ],
                    true
                )
            ) {
                $refundStatus = "Not Eligible";
            }

            $row["reservation_fee_refund_status"] = $refundStatus;

            
            if (
                in_array(
                    $refundStatus,
                    ["Eligible", "Processing", "Refunded"],
                    true
                ) &&
                $row["reservation_fee_refund_amount"] <= 0
            ) {
                $row["reservation_fee_refund_amount"] =
                    $row["reservation_fee_paid_amount"];
            }

            $row["linked_order_id"] =
                $row["linked_order_id"] !== null
                    ? (int) $row["linked_order_id"]
                    : null;

            $row["linked_order_total"] =
                $row["linked_order_total"] !== null
                    ? (float) $row["linked_order_total"]
                    : null;

            $reservations[] = $row;
        }

        $result->free();

        respond(
            true,
            "Reservations loaded successfully.",
            [
                "reservations" => $reservations,
                "staff_name" => $_SESSION["staff_name"] ?? ""
            ]
        );

    } catch (Throwable $e) {

        error_log("Admin reservations GET error: " . $e->getMessage());

        respond(
            false,
            "Unable to load reservations.",
            [],
            500
        );
    }
}





if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(false, "Method not allowed.", [], 405);
}

requireCsrfToken();

$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    respond(false, "Invalid request data.", [], 400);
}

$action = $input["action"] ?? "";





if ($action === "update_payment") {

    $reservationId = (int) ($input["reservation_id"] ?? 0);
    $decision = $input["decision"] ?? "";

    if (
        $reservationId <= 0 ||
        !in_array($decision, ["Verified", "Rejected"], true)
    ) {
        respond(false, "Invalid payment decision.", [], 400);
    }

    $transactionStarted = false;

    try {

        $conn->begin_transaction();
        $transactionStarted = true;

        $stmt = $conn->prepare("
            SELECT *
            FROM reservations
            WHERE id = ?
            FOR UPDATE
        ");

        $stmt->bind_param("i", $reservationId);
        $stmt->execute();

        $reservation = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$reservation) {
            throw new Exception("Reservation not found.");
        }

        $fee = (float) $reservation["reservation_fee"];

        $paymentStatus =
            $reservation["reservation_fee_payment_status"] ?? "";

        $proof =
            $reservation["reservation_fee_payment_proof"] ?? "";

        if ($fee <= 0) {
            throw new Exception("This reservation has no payment fee to verify.");
        }

        if ($reservation["status"] === "Cancelled") {
            throw new Exception(
                "Payment cannot be reviewed after the reservation has been cancelled."
            );
        }

        if ($paymentStatus !== "Pending" || empty($proof)) {
            throw new Exception(
                "This reservation payment is not awaiting verification or has no proof."
            );
        }

        $paidAmount = $decision === "Verified" ? $fee : 0;

        $stmt = $conn->prepare("
            UPDATE reservations
            SET
                reservation_fee_payment_status = ?,
                reservation_fee_paid_amount = ?,
                reservation_fee_verified_at = NOW(),
                reservation_fee_verified_by = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "sdii",
            $decision,
            $paidAmount,
            $staffId,
            $reservationId
        );

        $stmt->execute();
        $stmt->close();

        
        $stmt = $conn->prepare("
            SELECT *
            FROM orders
            WHERE reservation_id = ?
              AND order_type = 'Dine-in'
            ORDER BY id DESC
            LIMIT 1
            FOR UPDATE
        ");

        $stmt->bind_param("i", $reservationId);
        $stmt->execute();

        $order = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($order) {

            $orderId = (int) $order["id"];
            $total = (float) $order["total_amount"];
            $oldAmountPaid = (float) $order["amount_paid"];
            $oldFeeCredit = (float) $order["reservation_fee_credit"];

            $verifiedFoodPaid = max(
                0,
                $oldAmountPaid - $oldFeeCredit
            );

            $newFeeCredit = $decision === "Verified"
                ? min($total, $fee)
                : 0;

            $newAmountPaid = min(
                $total,
                $verifiedFoodPaid + $newFeeCredit
            );

            $remainingBalance = max(
                0,
                round($total - $newAmountPaid, 2)
            );

            $foodPaymentStatus = calculatePaymentStatus(
                $newAmountPaid,
                $total
            );

            $stmt = $conn->prepare("
                UPDATE orders
                SET
                    amount_paid = ?,
                    remaining_balance = ?,
                    reservation_fee_credit = ?,
                    payment_status = ?
                WHERE id = ?
            ");

            $stmt->bind_param(
                "dddsi",
                $newAmountPaid,
                $remainingBalance,
                $newFeeCredit,
                $foodPaymentStatus,
                $orderId
            );

            $stmt->execute();
            $stmt->close();

            if (
                $decision === "Verified" &&
                $reservation["status"] === "Seated"
            ) {

                $stmt = $conn->prepare("
                    UPDATE orders
                    SET order_status = 'Pending'
                    WHERE id = ?
                      AND order_status = 'Scheduled'
                ");

                $stmt->bind_param("i", $orderId);
                $stmt->execute();
                $stmt->close();
            }
        }

        $conn->commit();
        $transactionStarted = false;

        $message = $decision === "Verified"
            ? "Reservation payment verified successfully."
            : "Reservation payment rejected.";

        respond(true, $message, [
            "csrf_token" => generateCsrfToken()
        ]);

    } catch (Throwable $e) {

        if ($transactionStarted) {
            $conn->rollback();
        }

        error_log("Reservation payment update error: " . $e->getMessage());

        respond(false, $e->getMessage(), [], 400);
    }
}





if ($action === "start_reservation_fee_refund") {

    $reservationId = (int) ($input["reservation_id"] ?? 0);

    if ($reservationId <= 0) {
        respond(false, "Invalid reservation ID.", [], 400);
    }

    $transactionStarted = false;

    try {

        $conn->begin_transaction();
        $transactionStarted = true;

        $stmt = $conn->prepare("
            SELECT *
            FROM reservations
            WHERE id = ?
            FOR UPDATE
        ");

        $stmt->bind_param("i", $reservationId);
        $stmt->execute();

        $reservation = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$reservation) {
            throw new Exception("Reservation not found.");
        }

        if ($reservation["status"] !== "Cancelled") {
            throw new Exception(
                "Only cancelled reservations can receive a reservation fee refund."
            );
        }

        if (
            ($reservation["cancellation_fee_status"] ?? "") !== "Refundable"
        ) {
            throw new Exception(
                "This reservation fee is not eligible for a refund."
            );
        }

        if (
            ($reservation["reservation_fee_payment_status"] ?? "") !== "Verified"
        ) {
            throw new Exception(
                "The reservation fee payment must be verified before processing a refund."
            );
        }

        $paidAmount = (float) $reservation["reservation_fee_paid_amount"];

        if ($paidAmount <= 0) {
            throw new Exception(
                "There is no verified reservation fee payment to refund."
            );
        }

        $refundStatus =
            $reservation["reservation_fee_refund_status"] ?? "Not Applicable";

        
        if (!in_array(
            $refundStatus,
            ["Eligible", "Not Applicable"],
            true
        )) {
            throw new Exception(
                "This refund has already been started or completed."
            );
        }

        $stmt = $conn->prepare("
            UPDATE reservations
            SET
                reservation_fee_refund_status = 'Processing',
                reservation_fee_refund_amount = ?,
                reservation_fee_refund_started_at = NOW(),
                reservation_fee_refund_started_by = ?
            WHERE id = ?
        ");

        $stmt->bind_param(
            "dii",
            $paidAmount,
            $staffId,
            $reservationId
        );

        $stmt->execute();
        $stmt->close();

        $conn->commit();
        $transactionStarted = false;

        respond(true, "Reservation fee refund is now being processed.", [
            "csrf_token" => generateCsrfToken()
        ]);

    } catch (Throwable $e) {

        if ($transactionStarted) {
            $conn->rollback();
        }

        error_log("Start reservation fee refund error: " . $e->getMessage());

        respond(false, $e->getMessage(), [], 400);
    }
}





if ($action === "complete_reservation_fee_refund") {

    $reservationId = (int) ($input["reservation_id"] ?? 0);

    if ($reservationId <= 0) {
        respond(false, "Invalid reservation ID.", [], 400);
    }

    $transactionStarted = false;

    try {

        $conn->begin_transaction();
        $transactionStarted = true;

        $stmt = $conn->prepare("
            SELECT *
            FROM reservations
            WHERE id = ?
            FOR UPDATE
        ");

        $stmt->bind_param("i", $reservationId);
        $stmt->execute();

        $reservation = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$reservation) {
            throw new Exception("Reservation not found.");
        }

        if ($reservation["status"] !== "Cancelled") {
            throw new Exception(
                "Only cancelled reservations can complete a reservation fee refund."
            );
        }

        if (
            ($reservation["cancellation_fee_status"] ?? "") !== "Refundable"
        ) {
            throw new Exception(
                "This reservation fee is not eligible for a refund."
            );
        }

        if (
            ($reservation["reservation_fee_payment_status"] ?? "") !== "Verified"
        ) {
            throw new Exception(
                "The reservation fee payment is not verified."
            );
        }

        if (
            ($reservation["reservation_fee_refund_status"] ?? "") !== "Processing"
        ) {
            throw new Exception(
                "Only refunds currently being processed can be marked as refunded."
            );
        }

        if (
            (float) $reservation["reservation_fee_refund_amount"] <= 0
        ) {
            throw new Exception("Invalid reservation fee refund amount.");
        }

        $stmt = $conn->prepare("
            UPDATE reservations
            SET
                reservation_fee_refund_status = 'Refunded',
                reservation_fee_refunded_at = NOW(),
                reservation_fee_refunded_by = ?
            WHERE id = ?
        ");

        $stmt->bind_param("ii", $staffId, $reservationId);
        $stmt->execute();
        $stmt->close();

        $conn->commit();
        $transactionStarted = false;

        respond(true, "Reservation fee refund marked as completed.", [
            "csrf_token" => generateCsrfToken()
        ]);

    } catch (Throwable $e) {

        if ($transactionStarted) {
            $conn->rollback();
        }

        error_log("Complete reservation fee refund error: " . $e->getMessage());

        respond(false, $e->getMessage(), [], 400);
    }
}





if ($action === "update_status") {

    $reservationId = (int) ($input["reservation_id"] ?? 0);
    $newStatus = $input["status"] ?? "";

    $allowedStatuses = [
        "Pending",
        "Confirmed",
        "Seated",
        "Cancelled",
        "No-show",
        "Completed"
    ];

    if (
        $reservationId <= 0 ||
        !in_array($newStatus, $allowedStatuses, true)
    ) {
        respond(false, "Invalid reservation status.", [], 400);
    }

    $transactionStarted = false;

    try {

        $conn->begin_transaction();
        $transactionStarted = true;

        $stmt = $conn->prepare("
            SELECT *
            FROM reservations
            WHERE id = ?
            FOR UPDATE
        ");

        $stmt->bind_param("i", $reservationId);
        $stmt->execute();

        $reservation = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$reservation) {
            throw new Exception("Reservation not found.");
        }

        $currentStatus = $reservation["status"];
        $tableId = (int) $reservation["table_id"];
        $reservationFee = (float) $reservation["reservation_fee"];

        $feePaymentStatus =
            $reservation["reservation_fee_payment_status"] ?? "";

        
        if (
            $currentStatus === "Cancelled" &&
            $newStatus !== "Cancelled"
        ) {
            throw new Exception(
                "A cancelled reservation cannot be changed to another status."
            );
        }

        
        if (
            in_array($currentStatus, ["Completed", "No-show"], true) &&
            $newStatus !== $currentStatus
        ) {
            throw new Exception(
                "A completed or No-show reservation cannot be changed."
            );
        }

        
        if ($newStatus === "No-show") {

            if (!in_array($currentStatus, ["Pending", "Confirmed"], true)) {
                throw new Exception(
                    "Only pending or confirmed reservations can be marked as No-show."
                );
            }

            $reservationDateTime = new DateTimeImmutable(
                $reservation["reservation_date"] . " " .
                $reservation["reservation_time"],
                new DateTimeZone("Asia/Manila")
            );

            $noShowDeadline = $reservationDateTime->modify("+15 minutes");

            $now = new DateTimeImmutable(
                "now",
                new DateTimeZone("Asia/Manila")
            );

            if ($now < $noShowDeadline) {
                throw new Exception(
                    "This reservation cannot be marked as No-show before the 15-minute grace period."
                );
            }
        }

        
        if (
            in_array($newStatus, ["Confirmed", "Seated"], true) &&
            $reservationFee > 0 &&
            $feePaymentStatus !== "Verified"
        ) {
            throw new Exception(
                "The reservation fee must be verified before confirming or seating this reservation."
            );
        }

        
        if (in_array($newStatus, ["Confirmed", "Seated"], true)) {

            $stmt = $conn->prepare("
                SELECT id
                FROM restaurant_tables
                WHERE id = ?
                FOR UPDATE
            ");

            $stmt->bind_param("i", $tableId);
            $stmt->execute();

            $table = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$table) {
                throw new Exception("The assigned table no longer exists.");
            }

            $stmt = $conn->prepare("
                SELECT id
                FROM reservations
                WHERE table_id = ?
                  AND id != ?
                  AND reservation_date = ?
                  AND status IN (
                      'Pending',
                      'Confirmed',
                      'Seated',
                      'Completed'
                  )
                  AND reservation_time < ADDTIME(?, '02:10:00')
                  AND
                    CASE
                        WHEN status = 'Completed'
                             AND completed_at IS NOT NULL
                        THEN ADDTIME(TIME(completed_at), '00:10:00')
                        ELSE ADDTIME(reservation_time, '02:10:00')
                    END > ?
                LIMIT 1
            ");

            $stmt->bind_param(
                "iisss",
                $tableId,
                $reservationId,
                $reservation["reservation_date"],
                $reservation["reservation_time"],
                $reservation["reservation_time"]
            );

            $stmt->execute();

            $conflict = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($conflict) {
                throw new Exception(
                    "The assigned table has a conflicting reservation."
                );
            }
        }

        
        if ($newStatus === "Completed") {

            $stmt = $conn->prepare("
                UPDATE reservations
                SET status = ?, completed_at = NOW()
                WHERE id = ?
            ");

        } else {

            $stmt = $conn->prepare("
                UPDATE reservations
                SET status = ?, completed_at = NULL
                WHERE id = ?
            ");
        }

        $stmt->bind_param("si", $newStatus, $reservationId);
        $stmt->execute();
        $stmt->close();

        
        if ($newStatus === "Seated") {

            $stmt = $conn->prepare("
                UPDATE restaurant_tables
                SET status = 'Occupied'
                WHERE id = ?
            ");

            $stmt->bind_param("i", $tableId);
            $stmt->execute();
            $stmt->close();

        } elseif ($newStatus === "Completed") {

            $stmt = $conn->prepare("
                UPDATE restaurant_tables
                SET status = 'Clean-up'
                WHERE id = ?
            ");

            $stmt->bind_param("i", $tableId);
            $stmt->execute();
            $stmt->close();

        } elseif (in_array($newStatus, ["Cancelled", "No-show"], true)) {

            $stmt = $conn->prepare("
                UPDATE restaurant_tables
                SET status = 'Available'
                WHERE id = ?
                  AND status = 'Reserved'
            ");

            $stmt->bind_param("i", $tableId);
            $stmt->execute();
            $stmt->close();
        }

        
        if ($newStatus === "Seated") {

            $canReleaseOrder =
                $reservationFee <= 0 ||
                $feePaymentStatus === "Verified";

            if ($canReleaseOrder) {

                $stmt = $conn->prepare("
                    UPDATE orders
                    SET order_status = 'Pending'
                    WHERE reservation_id = ?
                      AND order_type = 'Dine-in'
                      AND order_status = 'Scheduled'
                ");

                $stmt->bind_param("i", $reservationId);
                $stmt->execute();
                $releasedOrders = $stmt->affected_rows;
                $stmt->close();
            }
        }

        $conn->commit();
        $transactionStarted = false;

        $message = "Reservation status updated successfully.";

        if (
            $newStatus === "Seated" &&
            !empty($releasedOrders)
        ) {
            $message .= " The linked food order has been released to the kitchen.";
        }

        respond(true, $message, [
            "csrf_token" => generateCsrfToken()
        ]);

    } catch (Throwable $e) {

        if ($transactionStarted) {
            $conn->rollback();
        }

        error_log("Reservation status update error: " . $e->getMessage());

        respond(false, $e->getMessage(), [], 400);
    }
}





respond(false, "Unknown action.", [], 400);
