
<?php


function startCustomerSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name("BV_CUSTOMER_SESSION");

        session_set_cookie_params([
            "lifetime" => 0,
            "path" => "/",
            "secure" => !empty($_SERVER["HTTPS"])
                && $_SERVER["HTTPS"] !== "off",
            "httponly" => true,
            "samesite" => "Lax"
        ]);

        session_start();
    }
}


function startStaffSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_name("BV_STAFF_SESSION");

        session_set_cookie_params([
            "lifetime" => 0,
            "path" => "/",
            "secure" => !empty($_SERVER["HTTPS"])
                && $_SERVER["HTTPS"] !== "off",
            "httponly" => true,
            "samesite" => "Lax"
        ]);

        session_start();
    }
}

?>
