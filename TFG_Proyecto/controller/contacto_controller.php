<?php
function email() {
    if (isset($_POST["enviar"])) {
        $to_email = "aaroca7@alu.ucam.edu";
        $from = isset($_POST["email"]) ? $_POST["email"] : "";
        $asunto = isset($_POST["asunto"]) ? $_POST["asunto"] : "";
        $nombre = isset($_POST["nombre"]) ? $_POST["nombre"] : "";
        $mensaje = isset($_POST["mensaje"]) ? $_POST["mensaje"] : "";
        $body = "Mensaje de: $nombre. <br> $mensaje";
        $headers = "From: $from";

        if (mail($to_email, $asunto, $body, $headers)) {
            echo "<p style='color:green; text-align:center;'>✅ Email enviado correctamente.</p>";
        } else {
            echo "<p style='color:red; text-align:center;'>❌ Error al enviar el correo.</p>";
        }
    }

    require_once("view/contacto_view.php");
}

// 🔹 Llama a la función automáticamente cuando se carga el controlador
email();
?>