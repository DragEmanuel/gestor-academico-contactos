<?php
class sql{
    public $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $user = getenv("DB_USER") ?: "root";
        $pass = getenv("DB_PASS");
        $serv = getenv("DB_HOST") ?: "localhost";
        $db = getenv("DB_NAME") ?: "agenda2023";

        if ($pass === false) {
            $pass = "";
        }

        try {
            $this->conn = new mysqli($serv, $user, $pass, $db);
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $exception) {
            http_response_code(500);
            exit("No fue posible conectar a la base de datos.");
        }
    }

    public function select($sql)
    {
        $result = $this->conn->query($sql);
        return $result;
    }

}
?>