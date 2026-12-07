<?php
require_once __DIR__ . "/class/session.php";
$cookieParams = session_get_cookie_params();
$_SESSION = [];
setcookie(session_name(), "", [
    "expires" => time() - 42000,
    "path" => $cookieParams["path"],
    "domain" => $cookieParams["domain"],
    "secure" => $cookieParams["secure"],
    "httponly" => $cookieParams["httponly"],
    "samesite" => $cookieParams["samesite"]
]);
session_destroy();
header("Location: login.php");
exit();
?>