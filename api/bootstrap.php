<?php
declare(strict_types=1);
session_start();
$configPath = __DIR__ . '/config.php';
$config = file_exists($configPath) ? require $configPath : require __DIR__ . '/config.example.php';
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: ' . $config['allowed_origin']);
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
header('Access-Control-Allow-Methods: GET, POST, PATCH, DELETE, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
function db(): PDO {
    global $config;
    static $pdo;
    if (!$pdo) $pdo = new PDO(
        "mysql:host={$config['host']};dbname={$config['database']};charset=utf8mb4",
        $config['username'], $config['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
    return $pdo;
}
function body(): array { return json_decode(file_get_contents('php://input'), true) ?? []; }
function respond(array $data, int $status = 200): never { http_response_code($status); echo json_encode($data); exit; }
function require_user(): array { if (empty($_SESSION['user'])) respond(['error'=>'Please sign in'], 401); return $_SESSION['user']; }
function require_csrf(): void {
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!$sent || !hash_equals($_SESSION['csrf'] ?? '', $sent)) respond(['error'=>'Invalid security token. Refresh and try again.'], 403);
}
function staff_only(array $user): void { if ($user['role'] !== 'staff') respond(['error'=>'Staff access required'], 403); }
function clean_text(mixed $value, int $max): string {
    $value = trim((string)$value);
    if ($value === '' || mb_strlen($value) > $max) respond(['error'=>"Text must be 1–{$max} characters"], 422);
    return $value;
}
