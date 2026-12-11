
<?php

function generateCsrfToken(): string
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function verifyCsrfToken(): bool
{
    $token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";

    return isset($_SESSION["csrf_token"]) &&
        $token !== "" &&
        hash_equals($_SESSION["csrf_token"], $token);
}

function requireCsrfToken(): void
{
    if (!verifyCsrfToken()) {
        http_response_code(403);

        header("Content-Type: application/json");

        echo json_encode([
            "success" => false,
            "message" => "Invalid or missing security token. Please refresh and try again."
        ]);

        exit;
    }
}

?>
