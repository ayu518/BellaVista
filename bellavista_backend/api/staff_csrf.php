
<?php

header("Content-Type: application/json");

require_once "../config/session.php";
require_once "../config/security.php";

startStaffSession();

echo json_encode([
    "success" => true,
    "csrf_token" => generateCsrfToken()
]);

?>
