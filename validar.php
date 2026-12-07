<?php
require_once __DIR__ . "/class/session.php";

if (
    !isset($_POST["csrf_token"], $_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    http_response_code(403);
    exit("Solicitud invalida.");
}

$email = trim($_POST["usuario"] ?? "");
$password = $_POST["pass"] ?? "";

require_once __DIR__ . "/class/sql.php";

$database = new sql();
$statement = $database->conn->prepare(
    "SELECT id, name, password_hash FROM users WHERE email = ? LIMIT 1"
);
$statement->bind_param("s", $email);
$statement->execute();
$result = $statement->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($password, $user["password_hash"])) {
    session_regenerate_id(true);
    $_SESSION["authenticated"] = true;
    $_SESSION["user_id"] = (int) $user["id"];
    $_SESSION["user_name"] = $user["name"];
    header("Location: index.php");
    exit();
}

$_SESSION["login_error"] = "Usuario o contraseña incorrectos.";
header("Location: login.php");
exit();
?>