<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mi_nombre = $_POST["mi_nombre"];
    $destinatario = $_POST["email_amigo"];
    
    $asunto = $mi_nombre . " te recomienda visitar este sitio web";
    
    $cuerpo = "¡Hola!\n\n";
    $cuerpo .= "Tu amigo " . $mi_nombre . " pensó que te gustaría visitar nuestra página web.\n";
    $cuerpo .= "Puedes visitarnos ingresando al siguiente enlace: http://www.tusitio.com\n\n";
    $cuerpo .= "¡Te esperamos!";

    $cabeceras = "From: invitaciones@tusitio.com\r\n";

    if (mail($destinatario, $asunto, $cuerpo, $cabeceras)) {
        echo "¡Recomendación enviada con éxito!";
    } else {
        echo "Error al intentar enviar la recomendación.";
    }
}
?>