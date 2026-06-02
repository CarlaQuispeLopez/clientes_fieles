<?php
require_once __DIR__ . '/../config.php';
setHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metodo no permitido.']);
    exit;
}

$body     = getBody();
$email    = trim($body['email'] ?? '');
$password = $body['password'] ?? '';
$tipo     = trim($body['tipo'] ?? '');

if (!$email || !$password || !$tipo) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Email, password y tipo son obligatorios.']);
    exit;
}

if (!in_array($tipo, ['cliente', 'negocio'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Tipo invalido. Usa "cliente" o "negocio".']);
    exit;
}

$db    = getDB();
$tabla = $tipo === 'cliente' ? 'clientes' : 'negocios';
$stmt  = $db->prepare("SELECT * FROM $tabla WHERE email = ? AND activo = 1");
$stmt->execute([$email]);
$usuario = $stmt->fetch();

if (!$usuario || !password_verify($password, $usuario['password_hash'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Email o password incorrectos.']);
    exit;
}

unset($usuario['password_hash']);
$token = generarToken(['id' => $usuario['id'], 'email' => $usuario['email'], 'tipo' => $tipo]);

echo json_encode([
    'success' => true,
    'message' => 'Sesion iniciada correctamente.',
    'token'   => $token,
    'usuario' => $usuario,
    'tipo'    => $tipo
]);
