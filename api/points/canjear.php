<?php
require_once __DIR__ . '/../config.php';
setHeaders();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'Metodo no permitido.']); exit; }
$usuario = verificarToken();
if ($usuario['tipo'] !== 'cliente') { http_response_code(403); echo json_encode(['success'=>false,'message'=>'Solo clientes pueden canjear.']); exit; }
$body = getBody(); $rid = (int)($body['recompensa_id'] ?? 0);
if (!$rid) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'ID de recompensa requerido.']); exit; }
$db = getDB();
$stmt = $db->prepare('SELECT * FROM recompensas WHERE id = ? AND activa = 1'); $stmt->execute([$rid]); $r = $stmt->fetch();
if (!$r) { http_response_code(404); echo json_encode(['success'=>false,'message'=>'Recompensa no encontrada.']); exit; }
$stmt = $db->prepare('SELECT id, nombre, puntos_totales FROM clientes WHERE id = ?'); $stmt->execute([$usuario['id']]); $c = $stmt->fetch();
if ($c['puntos_totales'] < $r['puntos_requeridos']) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'No tienes suficientes puntos. Necesitas '.$r['puntos_requeridos'].' puntos.','puntos_actuales'=>$c['puntos_totales']]); exit; }
$db->prepare('UPDATE clientes SET puntos_totales = puntos_totales - ? WHERE id = ?')->execute([$r['puntos_requeridos'], $usuario['id']]);
$db->prepare("INSERT INTO transacciones (cliente_id, negocio_id, tipo, puntos, descripcion) VALUES (?, ?, 'canje', ?, ?)")->execute([$usuario['id'], $r['negocio_id'], $r['puntos_requeridos'], 'Canje: '.$r['nombre']]);
echo json_encode(['success'=>true,'message'=>'Recompensa canjeada: '.$r['nombre'],'puntos_usados'=>$r['puntos_requeridos'],'puntos_restantes'=>$c['puntos_totales']-$r['puntos_requeridos']]);
