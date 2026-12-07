<?php
include "seguridad.php";
include "class/sql.php";
include "class/contactos.php";

header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");

$tipo = $_REQUEST["tipo"] ?? "";

function guardarFoto($campo)
{
    if (!isset($_FILES[$campo]) || $_FILES[$campo]["error"] === UPLOAD_ERR_NO_FILE) {
        return [true, ""];
    }

    $archivo = $_FILES[$campo];
    if ($archivo["error"] !== UPLOAD_ERR_OK) {
        return [false, "La imagen no pudo cargarse."];
    }
    if ($archivo["size"] > 2 * 1024 * 1024) {
        return [false, "La imagen no puede superar 2 MB."];
    }

    $tipoImagen = getimagesize($archivo["tmp_name"]);
    if ($tipoImagen === false) {
        return [false, "El archivo no contiene una imagen valida."];
    }

    $extensiones = [
        IMAGETYPE_JPEG => "jpg",
        IMAGETYPE_PNG => "png",
        IMAGETYPE_GIF => "gif"
    ];
    if (!isset($extensiones[$tipoImagen[2]])) {
        return [false, "Solo se permiten JPG, PNG o GIF."];
    }

    $extension = $extensiones[$tipoImagen[2]];
    $nombre = bin2hex(random_bytes(12)) . "." . $extension;
    $ruta = "foto/" . $nombre;

    if (!move_uploaded_file($archivo["tmp_name"], __DIR__ . "/" . $ruta)) {
        return [false, "No fue posible guardar la imagen."];
    }

    return [true, $ruta];
}

function validarCSRF()
{
    if (
        !isset($_POST["csrf_token"], $_SESSION["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
    ) {
        http_response_code(403);
        exit("Solicitud invalida.");
    }
}

$contacto = new contactos();

if ($tipo == 1) {
    validarCSRF();
    $datos = [
        $_POST["contacto"] ?? "",
        $_POST["puesto"] ?? "",
        $_POST["empresa"] ?? "",
        $_POST["tipo_nombre"] ?? ($_POST["clasificacion"] ?? ""),
        $_POST["prioridad"] ?? "",
        $_POST["telefono"] ?? "",
        $_POST["correo"] ?? "",
        $_POST["nota"] ?? ""
    ];

    foreach ($datos as $dato) {
        if ($dato === "") {
            http_response_code(422);
            exit("Todos los campos obligatorios deben completarse.");
        }
    }
    if (!filter_var($datos[6], FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        exit("El correo no tiene un formato valido.");
    }

    [$ok, $foto] = guardarFoto("foto");
    if (!$ok) {
        http_response_code(422);
        exit($foto);
    }
    if ($foto === "") {
        http_response_code(422);
        exit("Debes seleccionar una foto.");
    }

    $contacto->crear(
        "glp",
        $datos[0],
        $datos[1],
        $datos[2],
        $datos[3],
        $datos[4],
        $datos[5],
        $datos[6],
        $datos[7],
        $foto
    );
    echo "listo";
} elseif ($tipo == 2) {
    echo $contacto->mostrar();
} elseif ($tipo == 3) {
    echo $contacto->modificarPlantilla($_GET["id"] ?? "");
} elseif ($tipo == 4) {
    validarCSRF();
    $id = $_POST["id"] ?? "";
    $datos = [
        $_POST["contacto"] ?? "",
        $_POST["puesto"] ?? "",
        $_POST["empresa"] ?? "",
        $_POST["tipo_nombre"] ?? ($_POST["clasificacion"] ?? ""),
        $_POST["prioridad"] ?? "",
        $_POST["telefono"] ?? "",
        $_POST["correo"] ?? "",
        $_POST["nota"] ?? ""
    ];

    if ($id === "" || in_array("", $datos, true)) {
        http_response_code(422);
        exit("Todos los campos obligatorios deben completarse.");
    }
    if (!filter_var($datos[6], FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        exit("El correo no tiene un formato valido.");
    }

    $objeto = $contacto->ConsultarID1($id);
    [$ok, $foto] = guardarFoto("foto");
    if (!$ok) {
        http_response_code(422);
        exit($foto);
    }
    if ($foto === "") {
        $foto = $objeto->foto;
    }

    $contacto->modificar(
        $id,
        $datos[0],
        $datos[1],
        $datos[2],
        $datos[3],
        $datos[4],
        $datos[5],
        $datos[6],
        $datos[7],
        $foto
    );
    echo "ok";
} elseif ($tipo == 5) {
    echo $contacto->mostrar2();
} elseif ($tipo == 6) {
    validarCSRF();
    $id = $_POST["id"] ?? "";
    if ($id === "") {
        http_response_code(422);
        exit("No se especifico el contacto.");
    }
    $contacto->eliminar($id);
    echo $contacto->mostrar2();
} elseif ($tipo == 7) {
    echo $contacto->mostrar3();
} elseif ($tipo == 8) {
    echo $contacto->mostrar4();
} elseif ($tipo == 9) {
    echo $contacto->contar();
}
