<?php
include "seguridad.php";
include "class/sql.php";
include "class/contactos.php";
$contactos = new contactos();
$totalContactos = $contactos->contar();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar contactos | Agenda</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        .foto{
            width: 32px;
            height: 32px;
            object-fit: cover;
            border-radius: 50%;
        }
        .contact-list {
            min-width: 34rem;
            margin-bottom: 0;
        }
        .contact-list th,
        .contact-list td {
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .contact-list th:first-child,
        .contact-list td:first-child {
            padding-left: .5rem;
            padding-right: .5rem;
        }
        .contact-list th:last-child,
        .contact-list td:last-child {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php
        include("menu.php");
        ?>
        <main class="py-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2 mb-3">
                <div>
                    <h1 class="h3 mb-1">Eliminar contactos</h1>
                    <p class="text-muted mb-0">Selecciona el registro que deseas eliminar.</p>
                </div>
                <p class="mb-0"><span class="text-muted">Contactos registrados:</span> <strong id="contact-count"><?php echo $totalContactos; ?></strong></p>
            </div>
            <div id="tabla"></div>
        </main>
    </div>

    <div class="modal" tabindex="-1" id="eliminarModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Eliminar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>¿Esta seguro de querer eliminar?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    <button type="button" class="btn btn-primary" onclick = "EliminarDatoOk()">Si</button>
                </div>
            </div>
        </div>
    </div>



    <script src="js/jquery-3.6.3.min.js"></script>
    <script src="js/bootstrap.js"></script>


    <script>

        var id = 0;
        function load()
        {
            var url = "procesos.php?tipo=5&r=" + Math.random();
            $.get(url, function (result)
            {
                $("#tabla").html(result);
            });
            $.get("procesos.php?tipo=9&r=" + Math.random(), function (total)
            {
                $("#contact-count").text(total);
            });
        }
    

    
        $(document).ready(function (){
            load();
            $("#btn3").attr("disabled",true);
        });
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

        function EliminarItem(id1)
        {
            id = id1;
            $("#eliminarModal").modal("show");
        }
        function EliminarDatoOk() 
        {
            var formData = new FormData();
            formData.append("tipo", "6");
            formData.append("id", id);
            formData.append("csrf_token", <?php echo json_encode($_SESSION["csrf_token"]); ?>);

            var request = new XMLHttpRequest();
            request.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    $("#eliminarModal").modal("hide");
                    load();
                }
            };
            request.open("POST", "procesos.php");
            request.send(formData);

        }



    </script>

    

    
</body>
</html>