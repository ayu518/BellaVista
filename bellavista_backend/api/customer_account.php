<?php





ob_start();

ini_set("display_errors", "0");
error_reporting(E_ALL);

header("Content-Type: application/json; charset=UTF-8");

function sendResponse(int $status, array $data): void
{
    if (ob_get_length() !== false) {
        ob_clean();
    }

    http_response_code($status);

    echo json_encode($data);
    exit;
}



set_error_handler(function ($severity, $message, $file, $line) {
    if (!(error_reporting() & $severity)) {
        return false;
    }

    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {

    
    
    

    require_once "../config/database.php";
    require_once "../config/session.php";
    require_once "../config/security.php";

    startCustomerSession();

    if (!isset($conn) || !($conn instanceof mysqli)) {
        throw new Exception("Database connection is unavailable.");
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    
    
    

    $customerId = (int)($_SESSION["customer_id"] ?? 0);

    if ($customerId <= 0) {
        sendResponse(401, [
            "success" => false,
            "message" => "Please log in to access your account."
        ]);
    }

    
    
    

    if ($_SERVER["REQUEST_METHOD"] === "GET") {

        $stmt = $conn->prepare(
            "SELECT
                last_name,
                first_name,
                middle_initial,
                full_name,
                email
             FROM customer_accounts
             WHERE id = ?
             LIMIT 1"
        );

        $stmt->bind_param("i", $customerId);
        $stmt->execute();

        $stmt->bind_result(
            $lastName,
            $firstName,
            $middleInitial,
            $fullName,
            $email
        );

        if (!$stmt->fetch()) {
            $stmt->close();

            sendResponse(404, [
                "success" => false,
                "message" => "Customer account not found."
            ]);
        }

        $stmt->close();

        sendResponse(200, [
            "success" => true,
            "customer" => [
                "last_name" => $lastName ?? "",
                "first_name" => $firstName ?? "",
                "middle_initial" => $middleInitial ?? "",
                "full_name" => $fullName ?? "",
                "email" => $email ?? ""
            ]
        ]);
    }

    
    
    

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        sendResponse(405, [
            "success" => false,
            "message" => "Method not allowed."
        ]);
    }

    
    
    

    requireCsrfToken();

    
    
    

    $input = json_decode(file_get_contents("php://input"), true);

    if (!is_array($input)) {
        sendResponse(400, [
            "success" => false,
            "message" => "Invalid request data."
        ]);
    }

    
    
    

    $lastName = $input["last_name"] ?? "";
    $firstName = $input["first_name"] ?? "";
    $middleInitial = $input["middle_initial"] ?? "";
    $email = $input["email"] ?? "";

    $currentPassword = $input["current_password"] ?? "";
    $newPassword = $input["new_password"] ?? "";
    $confirmPassword = $input["confirm_password"] ?? "";

    if (
        !is_string($lastName) ||
        !is_string($firstName) ||
        !is_string($middleInitial) ||
        !is_string($email) ||
        !is_string($currentPassword) ||
        !is_string($newPassword) ||
        !is_string($confirmPassword)
    ) {
        sendResponse(400, [
            "success" => false,
            "message" => "Invalid account information."
        ]);
    }

    $lastName = trim($lastName);
    $firstName = trim($firstName);
    $middleInitial = trim($middleInitial);
    $email = strtolower(trim($email));

    
    
    

    if ($currentPassword === "") {
        sendResponse(400, [
            "success" => false,
            "message" => "Please enter your current password."
        ]);
    }

    
    
    

    $stmt = $conn->prepare(
        "SELECT
            last_name,
            first_name,
            middle_initial,
            full_name,
            email,
            password
         FROM customer_accounts
         WHERE id = ?
         LIMIT 1"
    );

    $stmt->bind_param("i", $customerId);
    $stmt->execute();

    $stmt->bind_result(
        $existingLastName,
        $existingFirstName,
        $existingMiddleInitial,
        $existingFullName,
        $existingEmail,
        $existingPassword
    );

    if (!$stmt->fetch()) {
        $stmt->close();

        sendResponse(404, [
            "success" => false,
            "message" => "Customer account not found."
        ]);
    }

    $stmt->close();

    
    
    

    if (!password_verify($currentPassword, $existingPassword)) {
        sendResponse(400, [
            "success" => false,
            "message" => "Your current password is incorrect."
        ]);
    }

    
    
    

    $changePassword = (
        $newPassword !== "" ||
        $confirmPassword !== ""
    );

    
    

    $profileFieldsBlank = (
        $lastName === "" &&
        $firstName === "" &&
        $email === ""
    );

    $updateProfile = false;

    if (!$profileFieldsBlank) {

        $updateProfile = (
            $lastName !== ($existingLastName ?? "") ||
            $firstName !== ($existingFirstName ?? "") ||
            $middleInitial !== ($existingMiddleInitial ?? "") ||
            $email !== strtolower($existingEmail ?? "")
        );
    }

    
    
    

    if ($updateProfile) {

        if (
            $lastName === "" ||
            $firstName === "" ||
            $email === ""
        ) {
            sendResponse(400, [
                "success" => false,
                "message" => "Please complete your last name, first name, and email address."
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

        
        $stmt = $conn->prepare(
            "SELECT id
             FROM customer_accounts
             WHERE email = ? AND id != ?
             LIMIT 1"
        );

        $stmt->bind_param("si", $email, $customerId);
        $stmt->execute();

        $stmt->bind_result($duplicateId);
        $emailExists = $stmt->fetch();

        $stmt->close();

        if ($emailExists) {
            sendResponse(409, [
                "success" => false,
                "message" => "This email address is already registered."
            ]);
        }
    }

    
    
    

    if ($changePassword) {

        if ($newPassword === "" || $confirmPassword === "") {
            sendResponse(400, [
                "success" => false,
                "message" => "Please enter and confirm your new password."
            ]);
        }

        $passwordLength = function_exists("mb_strlen")
            ? mb_strlen($newPassword, "UTF-8")
            : strlen($newPassword);

        if (
            $passwordLength < 8 ||
            !preg_match('/[A-Z]/', $newPassword) ||
            !preg_match('/[a-z]/', $newPassword) ||
            !preg_match('/[0-9]/', $newPassword) ||
            !preg_match('/[^A-Za-z0-9\s]/', $newPassword)
        ) {
            sendResponse(400, [
                "success" => false,
                "message" => "Your new password must contain at least 8 characters, including one uppercase letter, one lowercase letter, one number, and one special character."
            ]);
        }

        if ($newPassword !== $confirmPassword) {
            sendResponse(400, [
                "success" => false,
                "message" => "New passwords do not match."
            ]);
        }

        if (password_verify($newPassword, $existingPassword)) {
            sendResponse(400, [
                "success" => false,
                "message" => "Your new password must be different from your current password."
            ]);
        }
    }

    
    
    

    if (!$updateProfile && !$changePassword) {
        sendResponse(400, [
            "success" => false,
            "message" => "No changes were detected."
        ]);
    }

    
    
    

    if ($updateProfile) {

        $fullName = trim(
            $firstName . " " .
            ($middleInitial !== "" ? $middleInitial . " " : "") .
            $lastName
        );
    }

    
    
    

    if ($changePassword) {

        $hashedPassword = password_hash(
            $newPassword,
            PASSWORD_DEFAULT
        );

        if ($hashedPassword === false) {
            sendResponse(500, [
                "success" => false,
                "message" => "Unable to secure your new password."
            ]);
        }
    }

    
    
    

    if ($updateProfile && $changePassword) {

        

        $stmt = $conn->prepare(
            "UPDATE customer_accounts
             SET last_name = ?,
                 first_name = ?,
                 middle_initial = ?,
                 full_name = ?,
                 email = ?,
                 password = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssssssi",
            $lastName,
            $firstName,
            $middleInitial,
            $fullName,
            $email,
            $hashedPassword,
            $customerId
        );

    } elseif ($updateProfile) {

        

        $stmt = $conn->prepare(
            "UPDATE customer_accounts
             SET last_name = ?,
                 first_name = ?,
                 middle_initial = ?,
                 full_name = ?,
                 email = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sssssi",
            $lastName,
            $firstName,
            $middleInitial,
            $fullName,
            $email,
            $customerId
        );

    } else {

        

        $stmt = $conn->prepare(
            "UPDATE customer_accounts
             SET password = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "si",
            $hashedPassword,
            $customerId
        );
    }

    
    
    

    $stmt->execute();
    $stmt->close();

    
    
    

    if ($updateProfile) {
        $_SESSION["customer_name"] = $fullName;
        $_SESSION["customer_email"] = $email;
    }

    
    
    

    if ($changePassword && !$updateProfile) {

        $successMessage = "Your password has been changed successfully.";

    } elseif ($updateProfile && !$changePassword) {

        $successMessage = "Your personal information has been updated successfully.";

    } else {

        $successMessage = "Your account information and password have been updated successfully.";
    }

    sendResponse(200, [
        "success" => true,
        "message" => $successMessage
    ]);

} catch (Throwable $error) {

    
    error_log(
        "Customer Account API Error: " .
        $error->getMessage() .
        " in " . $error->getFile() .
        " on line " . $error->getLine()
    );

    sendResponse(500, [
        "success" => false,
        "message" => "An error occurred while saving your account. Please check your information and try again."
    ]);
}
?>