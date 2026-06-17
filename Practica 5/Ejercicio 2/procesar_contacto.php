<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $consulta = $_POST["consulta"];

    $destinatario = "webmaster@tusitio.com";
    $asunto = "Nueva consulta desde el formulario de contacto";
    
    $cuerpo = "Has recibido una nueva consulta:\n\n";
    $cuerpo .= "Nombre: " . $nombre . "\n";
    $cuerpo .= "Email: " . $email . "\n";
    $cuerpo .= "Consulta:\n" . $consulta . "\n";

    $cabeceras = "From: " . $email . "\r\n";

    if (mail($destinatario, $asunto, $cuerpo, $cabeceras)) {
        echo "Tu consulta ha sido enviada al webmaster. ¡Gracias por contactarnos!";
    } else {
        echo "Ocurrió un error al enviar tu consulta.";
    }
}
?>