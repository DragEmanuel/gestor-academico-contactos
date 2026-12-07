<?php
include "seguridad.php";
header("cache-Control: public");
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename= mi.doc");
header("Content-Type: application/doc");

include ("class/sql.php");
include ("class/contactos.php");
$c = new contactos();
$id = isset($_GET["id"])?$_GET["id"]:"";


$obj = $c->ConsultarID1($id);

$var1 = $obj->contacto;
$var2 = $obj->puesto;
$var3 = $obj->empresa;
$var4 = $obj->tipo;
$var5 = $obj->prioridad;
$var6 = $obj->telefono;
$var7 = $obj->correo;
$var8 = $obj->nota;
$var9 = $obj->foto;

// Generar los datos en HTML del documento
$html = '';

    $html .= '<hr>';
    $html .= '<h2>Contacto:</h2>';
    $html .= '<p>' . htmlspecialchars($var1, ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Puesto:</h2>';
    $html .= '<p>' . htmlspecialchars($var2, ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Empresa:</h2>';
    $html .= '<p>' . htmlspecialchars($var3, ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Tipo:</h2>';
    $html .= '<p>' . htmlspecialchars($var4, ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Prioridad:</h2>';
    $html .= '<p>' . htmlspecialchars($var5, ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Teléfono:</h2>';
    $html .= '<p>' . htmlspecialchars($var6, ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Correo:</h2>';
    $html .= '<p>' . htmlspecialchars($var7, ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Nota:</h2>';
    $html .= '<p>' . htmlspecialchars($var8, ENT_QUOTES, "UTF-8") . '</p>';

    $html .= '<h2>Foto:</h2>';
    $html .= '<td><img width = "105" height = "105" src="http://localhost/app2/'. $obj->foto .'"class="foto" alt=""></td>';

    



// Convertir el contenido HTML a formato .doc
echo '<html>';
echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
echo '<body>';
echo $html;
echo '</body>';
echo '</html>';
?>
