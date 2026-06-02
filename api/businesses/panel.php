<?php
require_once __DIR__ . '/../config.php';
setHeaders();
$usuario = verificarToken();
if ($usuario['tipo'] !== 'negocio') { http_response_code(403); echo json_encode(['success'=>false,'message'=>'Acceso restringido a negocios.']); exit; }
$db = getDB(); $id = $usuario['id'];
$stmt = $db->prepare('SELECT id, nombre_negocio, email, telefono, direccion, descripcion, plan FROM negocios WHERE id = ?');
$stmt->execute([$id]); $negocio = $stmt->fetch();
$stmt = $db->prepare('SELECT c.nombre, c.apellido, c.email, cnp.puntos, cnp.visitas, cnp.ultima_visita FROM cliente_negocio_puntos cnp JOIN clientes c ON cnp.cliente_id = c.id WHERE cnp.negocio_id = ? ORDER BY cnp.visitas DESC LIMIT 20');
$stmt->execute([$id]); $clientes = $stmt->fetchAll();
$stmt = $db->prepare('SELECT COUNT(*) as total FROM cliente_negocio_puntos WHERE negocio_id = ?');
$stmt->execute([$id]); $total = $stmt->fetch();
$stmt = $db->prepare('SELECT * FROM recompensas WHERE negocio_id = ? ORDER BY puntos_requeridos ASC');
$stmt->execute([$id]); $recompensas = $stmt->fetchAll();
echo json_encode(['success'=>true,'negocio'=>$negocio,'clientes_frecuentes'=>$clientes,'total_clientes'=>(int)$total['total'],'recompensas'=>$recompensas]);
