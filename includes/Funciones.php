<?php
require_once 'database.php';

function obtenerTodosLosContactos() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM contactos ORDER BY nombre ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function obtenerContactoPorId($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM contactos WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function crearContacto($datos) {
    global $pdo;
    $sql = "INSERT INTO contactos (nombre, apellido, telefono, correo, direccion, ciudad, estado, codigo_postal, fecha_nacimiento, empresa) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $datos['nombre'],
        $datos['apellido'],
        $datos['telefono'],
        $datos['correo'],
        $datos['direccion'],
        $datos['ciudad'],
        $datos['estado'],
        $datos['codigo_postal'],
        $datos['fecha_nacimiento'],
        $datos['empresa']
    ]);
}

function actualizarContacto($id, $datos) {
    global $pdo;
    $sql = "UPDATE contactos SET 
            nombre = ?, apellido = ?, telefono = ?, correo = ?, direccion = ?, 
            ciudad = ?, estado = ?, codigo_postal = ?, fecha_nacimiento = ?, 
            empresa = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        $datos['nombre'],
        $datos['apellido'],
        $datos['telefono'],
        $datos['correo'],
        $datos['direccion'],
        $datos['ciudad'],
        $datos['estado'],
        $datos['codigo_postal'],
        $datos['fecha_nacimiento'],
        $datos['empresa'],
        $id
    ]);
}

function eliminarContacto($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM contactos WHERE id = ?");
    return $stmt->execute([$id]);
}

function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validarTelefono($telefono) {
    return preg_match('/^[0-9\-\(\)\/\+\s]*$/', $telefono);
}
?>