<?php
require_once 'includes/funciones.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];
$contacto = obtenerContactoPorId($id);

if (!$contacto) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errores = [];
    
    // Validaciones
    if (empty($_POST['nombre'])) $errores[] = "El nombre es obligatorio";
    if (empty($_POST['apellido'])) $errores[] = "El apellido es obligatorio";
    if (empty($_POST['telefono'])) $errores[] = "El teléfono es obligatorio";
    if (empty($_POST['correo'])) $errores[] = "El correo es obligatorio";
    if (!validarEmail($_POST['correo'])) $errores[] = "El correo no es válido";
    if (!validarTelefono($_POST['telefono'])) $errores[] = "El teléfono no es válido";
    
    if (empty($errores)) {
        if (actualizarContacto($id, $_POST)) {
            header('Location: index.php?mensaje=Contacto actualizado exitosamente');
            exit;
        } else {
            $errores[] = "Error al actualizar el contacto";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Contacto</title>
    <link rel="stylesheet" href="build/css/style.css">
    <script src="build/js/validations.js"></script>
</head>
<body>
    <div class="container">
        <h1>Editar Contacto</h1>
        
        <?php if (!empty($errores)): ?>
            <div class="alert alert-error">
                <?php foreach ($errores as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" onsubmit="return validarFormulario()">
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($contacto['nombre']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="apellido">Apellido:</label>
                <input type="text" id="apellido" name="apellido" value="<?php echo htmlspecialchars($contacto['apellido']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="telefono">Teléfono:</label>
                <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($contacto['telefono']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="correo">Correo:</label>
                <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($contacto['correo']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="direccion">Dirección:</label>
                <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($contacto['direccion']); ?>">
            </div>
            
            <div class="form-group">
                <label for="ciudad">Ciudad:</label>
                <input type="text" id="ciudad" name="ciudad" value="<?php echo htmlspecialchars($contacto['ciudad']); ?>">
            </div>
            
            <div class="form-group">
                <label for="estado">Estado:</label>
                <input type="text" id="estado" name="estado" value="<?php echo htmlspecialchars($contacto['estado']); ?>">
            </div>
            
            <div class="form-group">
                <label for="codigo_postal">Código Postal:</label>
                <input type="text" id="codigo_postal" name="codigo_postal" value="<?php echo htmlspecialchars($contacto['codigo_postal']); ?>">
            </div>
            
            <div class="form-group">
                <label for="fecha_nacimiento">Fecha de Nacimiento:</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo $contacto['fecha_nacimiento']; ?>">
            </div>
            
            <div class="form-group">
                <label for="empresa">Empresa:</label>
                <input type="text" id="empresa" name="empresa" value="<?php echo htmlspecialchars($contacto['empresa']); ?>">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-success">Actualizar</button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>