
<?php


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


function isCustomerLoggedIn(): bool
{
    return isset($_SESSION['customer_id'])
        && (int) $_SESSION['customer_id'] > 0;
}


function isStaffLoggedIn(): bool
{
    return isset($_SESSION['staff_id'])
        && (int) $_SESSION['staff_id'] > 0;
}


function hasStaffRole(array $allowedRoles): bool
{
    return isStaffLoggedIn()
        && in_array(
            $_SESSION['staff_role'] ?? '',
            $allowedRoles,
            true
        );
}

?>
