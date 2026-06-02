<?php
require_once __DIR__ . '/../config.php';
setHeaders();
$usuario = verificarToken();
if ($usuario['tipo'] !== 'cliente') { http_response_code(403); echo json_encode(['success'=>false,'message'=>'Solo clientes pueden ver historial.']); exit; }
$db = getDB();
$stmt = $db->prepare('SELECT t.*, n.nombre_negocio FROM transacciones t LEFT JOIN negocios n ON t.negocio_id = n.id WHERE t.cliente_id = ? ORDER BY t.fecha DESC LIMIT 50');
$stmt->execute([$usuario['id']]);
echo json_encode(['success'=>true,'historial'=>$stmt->fetchAll()]);
