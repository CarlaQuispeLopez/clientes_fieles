<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'clientesfieles');
define('DB_USER', 'root');
define('DB_PASS', '');

define('JWT_SECRET', 'fidelizasucre_jwt_2024_secreto');
define('JWT_EXPIRY', 7 * 24 * 60 * 60);

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Error BD: ' . $e->getMessage()]);
            exit;
        }
    }
    return $pdo;
}

function setHeaders() {
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
}

function getBody() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

function generarToken($payload) {
    $header = rtrim(strtr(base64_encode(json_encode(['alg'=>'HS256','typ'=>'JWT'])), '+/', '-_'), '=');
    $payload['exp'] = time() + JWT_EXPIRY;
    $body   = rtrim(strtr(base64_encode(json_encode($payload)), '+/', '-_'), '=');
    $firma  = rtrim(strtr(base64_encode(hash_hmac('sha256', "$header.$body", JWT_SECRET, true)), '+/', '-_'), '=');
    return "$header.$body.$firma";
}

function verificarToken() {
    $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!$auth || strpos($auth, 'Bearer ') !== 0) {
        http_response_code(401); echo json_encode(['success'=>false,'message'=>'Token requerido.']); exit;
    }
    $token = substr($auth, 7);
    $partes = explode('.', $token);
    if (count($partes) !== 3) {
        http_response_code(401); echo json_encode(['success'=>false,'message'=>'Token invalido.']); exit;
    }
    [$header, $body, $firma] = $partes;
    $firmaEsperada = rtrim(strtr(base64_encode(hash_hmac('sha256', "$header.$body", JWT_SECRET, true)), '+/', '-_'), '=');
    if (!hash_equals($firmaEsperada, $firma)) {
        http_response_code(401); echo json_encode(['success'=>false,'message'=>'Token invalido.']); exit;
    }
    $payload = json_decode(base64_decode(strtr($body, '-_', '+/')), true);
    if (!$payload || $payload['exp'] < time()) {
        http_response_code(401); echo json_encode(['success'=>false,'message'=>'Token expirado.']); exit;
    }
    return $payload;
}