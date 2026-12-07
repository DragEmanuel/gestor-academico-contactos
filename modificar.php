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
    <title>Contactos | Agenda</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        .foto{
            width: 32px;
            height: 32px;
            object-fit: cover;
            border-radius: 50%;
        }
        .edit-photo-preview {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 50%;
            border: 1px solid #e7ebf0;
        }
        .contact-list {
            min-width: 38rem;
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
        .contact-list th:nth-last-child(-n+2),
        .contact-list td:nth-last-child(-n+2) {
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
                    <h1 class="h3 mb-1">Modificar contactos</h1>
                    <p class="text-muted mb-0">Selecciona un contacto para actualizar su información.</p>
                </div>
                <p class="mb-0"><span class="text-muted">Contactos registrados:</span> <strong id="contact-count"><?php echo $totalContactos; ?></strong></p>
            </div>
            <div id="tabla"></div>
        </main>
        
    </div>

        <div class="modal" tabindex="-1" id="actualizarModal">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Modificar</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="modalText">
            
            <p class="text-muted mb-0">Selecciona un contacto para editarlo.</p>

        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            <button type="button" class="btn btn-primary" onclick = "guardar()" >Guardar</button>
        </div>
        </div>
    </div>
    </div>


    <script src="js/jquery-3.6.3.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script>
        $(document).ready(function (){
            $("#btn2").attr("disabled",true);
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
        (function(){
            load();
        })();

        function load()
        {
            var url = "procesos.php?tipo=2&r=" + Math.random();
            $.get(url, function (result)
            {
                $("#tabla").html(result);
            });
            $.get("procesos.php?tipo=9&r=" + Math.random(), function (total)
            {
                $("#contact-count").text(total);
            });
        }

        function guardar()
        {
            var id = $("#id").val();
            var contacto = $("#contacto").val();
            var puesto = $("#puesto").val();
            var prioridad = $("#prioridad").val();
            var telefono = $("#telefono").val();
            var empresa = $("#empresa").val();
            var correo = $("#correo").val();
            var nota = $("#nota").val();
            var clasificacion = $("#clasificacion").val();

            var element = document.getElementById("foto");

            var error = "";

            if(contacto == "")
            {
                error += "falta el contacto\n";
            }
            if(puesto == "")
            {
                error += "falta el puesto\n";
            }
            if(prioridad == "")
            {
                error += "falta el prioridad\n";
            }
            if(telefono == "")
            {
                error += "falta el telefono\n";
            }
            if(empresa == "")
            {
                error += "falta el empresa\n";
            }
            if(correo == "")
            {
                error += "falta el correo\n";
            }
            if(nota == "")
            {
                error += "falta la nota\n";
            }
            if(clasificacion == "")
            {
                error += "falta la clasificacion\n";
            }
            if(error == "")
            {
                var formData = new FormData();

                formData.append("id", id);
                formData.append("csrf_token", <?php echo json_encode($_SESSION["csrf_token"]); ?>);
                formData.append("contacto", contacto);
                formData.append("puesto", puesto);
                formData.append("empresa", empresa);
                formData.append("tipo", 4);
                formData.append("clasificacion", clasificacion);
                formData.append("prioridad", prioridad);
                formData.append("telefono", telefono);
                formData.append("correo", correo);
                formData.append("nota", nota);
                if(element.files.length > 0)
                {
                    formData.append("foto", element.files[0]);
                }

                var request = new XMLHttpRequest();
                request.onreadystatechange = function () {
                    if(this.readyState == 4) {
                        if(this.status == 200) {
                            $("#actualizarModal").modal("hide");
                            alert("Contacto actualizado correctamente.");
                            load();
                        } else {
                            alert(this.responseText || "No fue posible actualizar el contacto.");
                        }
                    }
                }
                request.open("POST", "procesos.php");
                request.send(formData);
            }
            else
            {
                alert("f:" + error);
            }
        }
        function actualizar(id)
        {
            var url = "procesos.php?tipo=3&id=" + id + "&r=" + Math.random();
            $("#modalText").html('<p class="text-muted mb-0">Cargando datos del contacto...</p>');
            $("#actualizarModal").modal("show");
            $.get(url, function (result)
            {
                $("#modalText").html(result);
            }).fail(function () {
                $("#modalText").html('<div class="alert alert-danger mb-0">No fue posible cargar el contacto.</div>');
            });
        }

            function mostrarword(id)
        {
            var url = "word3.php?id="+id;
            window.open(url, '_blank');
        }
    </script>


</body>
</html>