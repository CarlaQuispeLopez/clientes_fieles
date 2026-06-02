<?php
require_once __DIR__ . '/../config.php';
setHeaders();
$usuario = verificarToken();
if ($usuario['tipo'] !== 'negocio') { http_response_code(403); echo json_encode(['success'=>false,'message'=>'Solo negocios pueden generar QR.']); exit; }
$baseUrl = 'https://clientesfieles.si.com.bo';
$urlQR   = $baseUrl . '/sumar-puntos.html?negocio=' . $usuario['id'];
$qrImg   = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($urlQR);
echo json_encode(['success'=>true,'qr_imagen'=>$qrImg,'qr_url'=>$urlQR,'instrucciones'=>'Muestra este QR a tus clientes para que escaneen y acumulen puntos.']);
