<?php
if (isset($_GET['controller'])) {
    switch ($_GET['controller']) {
        case 'curso':
            include("./controller/curso_controller.php");
            break;
        case 'usuario':
            include("./controller/usuario_controller.php");
            break;
        case 'inscripcion':
            include("./controller/inscripcion_controller.php");
            break;
         case 'contacto': // 🔹 AÑADE ESTA PARTE
            include("./controller/contacto_controller.php");
            break;
            
        default:
            include("./view/error404.php");
            break;
    }
} else {
    include("./controller/curso_controller.php");
}
?>