
<?php

require_once "../config/database.php";
require_once "../config/session.php";

startStaffSession();

if (
    !isset($_SESSION["staff_id"]) ||
    !in_array($_SESSION["staff_role"] ?? "", ["admin", "manager"], true)
) {
    http_response_code(403);
    exit("Access denied.");
}

$reservationId = (int) ($_GET["id"] ?? 0);

if ($reservationId <= 0) {
    http_response_code(400);
    exit("Invalid reservation.");
}

$stmt = $conn->prepare("
    SELECT reservation_fee_payment_proof
    FROM reservations
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $reservationId);
$stmt->execute();

$reservation = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (
    !$reservation ||
    empty($reservation["reservation_fee_payment_proof"])
) {
    http_response_code(404);
    exit("Reservation payment proof not found.");
}

$relativePath = $reservation["reservation_fee_payment_proof"];

$prefix = "uploads/payment_proofs/";

if (
    strpos($relativePath, $prefix) !== 0 ||
    basename($relativePath) !== substr(
        $relativePath,
        strlen($prefix)
    )
) {
    http_response_code(403);
    exit("Invalid file path.");
}

$uploadDirectory = realpath(__DIR__ . "/../uploads/payment_proofs");
$filePath = realpath(__DIR__ . "/../" . $relativePath);

if (
    !$uploadDirectory ||
    !$filePath ||
    strpos(
        $filePath,
        $uploadDirectory . DIRECTORY_SEPARATOR
    ) !== 0 ||
    !is_file($filePath)
) {
    http_response_code(404);
    exit("File not found.");
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $finfo->file($filePath);

$allowedTypes = [
    "image/jpeg",
    "image/png",
    "application/pdf"
];

if (!in_array($mimeType, $allowedTypes, true)) {
    http_response_code(403);
    exit("Unsupported file type.");
}

header("Content-Type: " . $mimeType);
header(
    'Content-Disposition: inline; filename="reservation-proof-' .
    $reservationId . '"'
);
header("X-Content-Type-Options: nosniff");
header("Content-Length: " . filesize($filePath));

readfile($filePath);
exit;
