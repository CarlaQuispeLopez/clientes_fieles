<?php
require_once __DIR__ . '/../config.php';
setHeaders();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'Metodo no permitido.']); exit; }
$usuario = verificarToken();
if ($usuario['tipo'] !== 'negocio') { http_response_code(403); echo json_encode(['success'=>false,'message'=>'Solo negocios pueden crear recompensas.']); exit; }
$body = getBody();
$nombre = trim($body['nombre'] ?? '');
$descripcion = trim($body['descripcion'] ?? '');
$puntos = (int)($body['puntos_requeridos'] ?? 0);
if (!$nombre || $puntos <= 0) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'Nombre y puntos son obligatorios.']); exit; }
$db = getDB();
$stmt = $db->prepare('INSERT INTO recompensas (negocio_id, nombre, descripcion, puntos_requeridos) VALUES (?, ?, ?, ?)');
$stmt->execute([$usuario['id'], $nombre, $descripcion ?: null, $puntos]);
http_response_code(201);
echo json_encode(['success'=>true,'message'=>'Recompensa creada exitosamente.']);
