<?php
require_once __DIR__ . '/../config.php';
setHeaders();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'Metodo no permitido.']); exit; }
$usuario = verificarToken();
if ($usuario['tipo'] !== 'negocio') { http_response_code(403); echo json_encode(['success'=>false,'message'=>'Solo negocios pueden agregar puntos.']); exit; }
$body = getBody();
$codigo = strtoupper(trim($body['codigo_cliente'] ?? ''));
$puntos = (int)($body['puntos'] ?? 0);
$desc   = trim($body['descripcion'] ?? 'Puntos por compra');
if (!$codigo || $puntos <= 0) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'Codigo y puntos son obligatorios.']); exit; }
$db = getDB();
$stmt = $db->prepare('SELECT id, nombre, apellido, puntos_totales FROM clientes WHERE codigo_cliente = ? AND activo = 1');
$stmt->execute([$codigo]); $cliente = $stmt->fetch();
if (!$cliente) { http_response_code(404); echo json_encode(['success'=>false,'message'=>'Codigo de cliente no encontrado.']); exit; }
$db->prepare('UPDATE clientes SET puntos_totales = puntos_totales + ? WHERE id = ?')->execute([$puntos, $cliente['id']]);
$db->prepare("INSERT INTO transacciones (cliente_id, negocio_id, tipo, puntos, descripcion) VALUES (?, ?, 'suma', ?, ?)")->execute([$cliente['id'], $usuario['id'], $puntos, $desc]);
$db->prepare('INSERT INTO cliente_negocio_puntos (cliente_id, negocio_id, puntos, visitas, ultima_visita) VALUES (?, ?, ?, 1, NOW()) ON DUPLICATE KEY UPDATE puntos = puntos + VALUES(puntos), visitas = visitas + 1, ultima_visita = NOW()')->execute([$cliente['id'], $usuario['id'], $puntos]);
echo json_encode(['success'=>true,'message'=>$puntos.' puntos agregados a '.$cliente['nombre'].' '.$cliente['apellido'],'nuevos_puntos_totales'=>$cliente['puntos_totales']+$puntos]);
