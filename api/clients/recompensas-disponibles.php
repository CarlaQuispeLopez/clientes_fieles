<?php
require_once __DIR__ . '/../config.php';
setHeaders();
verificarToken();
$db = getDB();
$stmt = $db->prepare('SELECT r.*, n.nombre_negocio, n.tipo_negocio FROM recompensas r JOIN negocios n ON r.negocio_id = n.id WHERE r.activa = 1 AND n.activo = 1 ORDER BY r.puntos_requeridos ASC');
$stmt->execute();
echo json_encode(['success' => true, 'recompensas' => $stmt->fetchAll()]);
