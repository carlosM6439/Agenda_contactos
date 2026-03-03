<?php
require_once 'includes/funciones.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    if (eliminarContacto($id)) {
        header('Location: index.php?mensaje=Contacto eliminado exitosamente');
    } else {
        header('Location: index.php?error=Error al eliminar el contacto');
    }
} else {
    header('Location: index.php');
}
exit;
?>