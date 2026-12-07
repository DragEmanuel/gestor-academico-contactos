<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    $currentParams = session_get_cookie_params();
    $isHttps = !empty($_SERVER["HTTPS"]) && strtolower((string) $_SERVER["HTTPS"]) !== "off";

    session_set_cookie_params([
        "lifetime" => $currentParams["lifetime"],
        "path" => $currentParams["path"],
        "domain" => $currentParams["domain"],
        "secure" => $isHttps,
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    session_start();
}
