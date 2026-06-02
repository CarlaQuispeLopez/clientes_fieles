<?php
require_once __DIR__ . '/../config.php';
setHeaders();
$usuario = verificarToken();
if ($usuario['tipo'] !== 'cliente') { http_response_code(403); echo json_encode(['success'=>false,'message'=>'Acceso restringido a clientes.']); exit; }
$db = getDB();
$stmt = $db->prepare('SELECT id, nombre, apellido, email, telefono, codigo_cliente, puntos_totales, fecha_registro FROM clientes WHERE id = ?');
$stmt->execute([$usuario['id']]);
$cliente = $stmt->fetch();
if (!$cliente) { http_response_code(404); echo json_encode(['success'=>false,'message'=>'Cliente no encontrado.']); exit; }
echo json_encode(['success' => true, 'cliente' => $cliente]);
