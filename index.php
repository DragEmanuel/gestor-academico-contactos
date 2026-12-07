<?php
// no tengo q eliminar ñps word
include "seguridad.php";
include "class/sql.php";
include "class/contactos.php";

$contactos = new contactos();
$totalContactos = $contactos->contar();
$nombreUsuario = htmlspecialchars($_SESSION["user_name"] ?? "Usuario", ENT_QUOTES, "UTF-8");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio | Agenda de contactos</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <?php
        include("menu.php");
        ?>
        <main class="py-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2">
                <div>
                    <h1 class="h3 mb-1">Agenda de contactos</h1>
                    <p class="text-muted">Bienvenido, <?php echo $nombreUsuario; ?>. Administra tus contactos desde el menú.</p>
                </div>
                <p class="mb-0"><span class="text-muted">Contactos registrados:</span> <strong><?php echo $totalContactos; ?></strong></p>
            </div>
            <hr>
            <p class="text-muted mb-0">Usa las opciones superiores para crear, modificar o eliminar contactos y exportar la lista.</p>
        </main>
    </div>
    <script>
        function salir(){
            location.href="salir.php";
        }
        function crear(){
            location.href="crear.php";
        }
        function modificar(){
            location.href="modificar.php";
        }
        function eliminar(){
            location.href="eliminar.php";
        }
        function pdf(){
            location.href="pdf.php";
        }
        function word(){
            location.href="word.php";
        }
        function excel(){
            location.href="excel.php";
        }
    </script>


</body>
</html>