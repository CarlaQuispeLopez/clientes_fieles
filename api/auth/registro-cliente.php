<?php
require_once __DIR__ . '/../config.php';
setHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metodo no permitido.']);
    exit;
}

$body     = getBody();
$nombre   = trim($body['nombre'] ?? '');
$apellido = trim($body['apellido'] ?? '');
$email    = trim($body['email'] ?? '');
$telefono = trim($body['telefono'] ?? '');
$password = $body['password'] ?? '';

if (!$nombre || !$apellido || !$email || !$password) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Nombre, apellido, email y password son obligatorios.']);
    exit;
}

$db   = getDB();
$stmt = $db->prepare('SELECT id FROM clientes WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Ya existe una cuenta con ese email.']);
    exit;
}

$passwordHash  = password_hash($password, PASSWORD_BCRYPT);
$codigoCliente = 'CLI' . substr(time(), -6);

$stmt = $db->prepare(
    'INSERT INTO clientes (nombre, apellido, email, telefono, password_hash, codigo_cliente)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->execute([$nombre, $apellido, $email, $telefono ?: null, $passwordHash, $codigoCliente]);
$id = $db->lastInsertId();

$cliente = ['id' => $id, 'nombre' => $nombre, 'apellido' => $apellido, 'email' => $email, 'codigo_cliente' => $codigoCliente];
$token   = generarToken(['id' => $id, 'email' => $email, 'tipo' => 'cliente']);

http_response_code(201);
echo json_encode(['success' => true, 'message' => 'Cuenta creada exitosamente.', 'token' => $token, 'usuario' => $cliente, 'tipo' => 'cliente']);
