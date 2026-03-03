<?php
require_once 'includes/funciones.php';
$contactos = obtenerTodosLosContactos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Contactos</title>
    <link rel="stylesheet" href="build/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Agenda de Contactos</h1>
        
        <?php if (isset($_GET['mensaje'])): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_GET['mensaje']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($_GET['error']); ?></div>
        <?php endif; ?>
        
        <a href="crear.php" class="btn btn-primary">+ Nuevo Contacto</a>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Ciudad</th>
                        <th>Empresa</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contactos as $contacto): ?>
                    <tr>
                        <td><?php echo $contacto['id']; ?></td>
                        <td><?php echo htmlspecialchars($contacto['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($contacto['apellido']); ?></td>
                        <td><?php echo htmlspecialchars($contacto['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($contacto['correo']); ?></td>
                        <td><?php echo htmlspecialchars($contacto['ciudad']); ?></td>
                        <td><?php echo htmlspecialchars($contacto['empresa']); ?></td>
                        <td class="actions">
                            <a href="editar.php?id=<?php echo $contacto['id']; ?>" class="btn-edit">Editar</a>
                            <a href="eliminar.php?id=<?php echo $contacto['id']; ?>" class="btn-delete" onclick="return confirm('¿Estás seguro de eliminar este contacto?')">Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>