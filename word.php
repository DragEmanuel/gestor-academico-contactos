<?php
include "seguridad.php";
header("cache-Control: public");
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename= mi.doc");
header("Content-Type: application/doc");

include ("class/sql.php");
include ("class/contactos.php");
$c = new contactos();
$resultado = $c->ConsultarID();

// Generar los datos en HTML del documento
$html = '';
while ($row = $resultado->fetch_assoc()) {
    $html .= '<hr>';
    $html .= '<h2>Contacto:</h2>';
    $html .= '<p>' . htmlspecialchars($row['Contacto'], ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Puesto:</h2>';
    $html .= '<p>' . htmlspecialchars($row['Puesto'], ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Empresa:</h2>';
    $html .= '<p>' . htmlspecialchars($row['Empresa'], ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Tipo:</h2>';
    $html .= '<p>' . htmlspecialchars($row['Tipo'], ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Prioridad:</h2>';
    $html .= '<p>' . htmlspecialchars($row['Prioridad'], ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Teléfono:</h2>';
    $html .= '<p>' . htmlspecialchars($row['Telefono'], ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Correo:</h2>';
    $html .= '<p>' . htmlspecialchars($row['Correo'], ENT_QUOTES, "UTF-8") . '</p>';
    
    $html .= '<h2>Nota:</h2>';
    $html .= '<p>' . htmlspecialchars($row['Nota'], ENT_QUOTES, "UTF-8") . '</p>';

    $html .= '<h2>Foto:</h2>';
    $html .= '<td><img width = "105" height = "105" src="http://localhost/app2/'. $row["Foto"] .'"class="foto" alt=""></td>';

    
    
}



// Convertir el contenido HTML a formato .doc
echo '<html>';
echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head>';
echo '<body>';
echo $html;
echo '</body>';
echo '</html>';
?>
