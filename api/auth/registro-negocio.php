<?php
require_once __DIR__ . '/../config.php';
setHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metodo no permitido.']);
    exit;
}

$body           = getBody();
$nombre_negocio = trim($body['nombre_negocio'] ?? '');
$tipo_negocio   = trim($body['tipo_negocio'] ?? '');
$email          = trim($body['email'] ?? '');
$telefono       = trim($body['telefono'] ?? '');
$direccion      = trim($body['direccion'] ?? '');
$descripcion    = trim($body['descripcion'] ?? '');
$password       = $body['password'] ?? '';

if (!$nombre_negocio || !$email || !$password) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Nombre, email y password son obligatorios.']);
    exit;
}

$db   = getDB();
$stmt = $db->prepare('SELECT id FROM negocios WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Ya existe un negocio con ese email.']);
    exit;
}

$passwordHash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $db->prepare(
    'INSERT INTO negocios (nombre_negocio, tipo_negocio, email, telefono, direccion, descripcion, password_hash)
     VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$nombre_negocio, $tipo_negocio ?: null, $email, $telefono ?: null, $direccion ?: null, $descripcion ?: null, $passwordHash]);
$id = $db->lastInsertId();

$negocio = ['id' => $id, 'nombre_negocio' => $nombre_negocio, 'email' => $email, 'plan' => 'gratuito'];
$token   = generarToken(['id' => $id, 'email' => $email, 'tipo' => 'negocio']);

http_response_code(201);
echo json_encode(['success' => true, 'message' => 'Negocio registrado exitosamente.', 'token' => $token, 'usuario' => $negocio, 'tipo' => 'negocio']);
