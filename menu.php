<?php
?>
<div class="row align-items-start g-2 mb-3">
    <div class="col-12 col-lg-10">
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-sm btn-primary" href="index.php">Inicio</a>
            <button id="btn1" type="button" class="btn btn-sm btn-primary"
            onclick="crear()">Crear contacto</button>
            <button id="btn2" type="button" class="btn btn-sm btn-primary"
            onclick="modificar()">Modificar contactos</button>
            <button id="btn3" type="button" class="btn btn-sm btn-primary"
            onclick="eliminar()">Eliminar contactos</button>
            <button id="btn4" type="button" class="btn btn-sm btn-primary"
            onclick="pdf()">Ver Pdf</button>
            <button id="btn5" type="button" class="btn btn-sm btn-primary"
            onclick="word()">Ver word</button>
            <button id="btn6" type="button" class="btn btn-sm btn-primary"
            onclick="excel()">Ver excel</button>
        </div>
    </div>
    <div class="col-12 col-lg-2 text-lg-end">
        <button type="button" class="btn btn-sm btn-dark" onclick="salir()">
        salir</button>
    </div>
</div>