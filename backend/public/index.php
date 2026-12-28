<?php
declare(strict_types=1);

foreach ([dirname(__DIR__) . '/vendor/autoload.php', __DIR__ . '/vendor/autoload.php'] as $autoload) {
    if (is_file($autoload)) {
        require_once $autoload;
        break;
    }
}

use DrawSpace\Config\Database;
use DrawSpace\Config\Environment;
use DrawSpace\Controllers\AuthController;
use DrawSpace\Controllers\DrawingController;
use DrawSpace\Helpers\Response;
use DrawSpace\Middleware\Auth;

Environment::load(dirname(__DIR__) . '/../backend');
Environment::load(dirname(__DIR__));

$allowedOrigins = array_filter(array_map('trim', explode(',', getenv('ALLOWED_ORIGINS') ?: '')));
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin && in_array($origin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Vary: Origin');
}
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

set_exception_handler(function (Throwable $e): void {
    $status = $e instanceof PDOException ? 503 : 500;
    error_log($e->getMessage());
    Response::json($status, [
        'ok' => false,
        'error' => $status === 503 ? 'Database service unavailable' : 'Request could not be completed',
    ]);
});

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = preg_replace('#/+$#', '', $path);
if ($path === '') { $path = '/'; }

if ($method === 'GET' && $path === '/health') {
    try {
        $pdo = Database::connection();
        $pdo->query('SELECT 1');
        Response::json(200, ['ok' => true, 'service' => 'draw-space-api', 'database' => 'connected']);
    } catch (Throwable $e) {
        error_log($e->getMessage());
        Response::json(503, ['ok' => false, 'service' => 'draw-space-api', 'database' => 'unavailable']);
    }
    exit;
}

$raw = file_get_contents('php://input');
$input = json_decode($raw ?: '{}', true);
if ($raw !== '' && json_last_error() !== JSON_ERROR_NONE) {
    Response::json(400, ['ok' => false, 'error' => 'Request body must be valid JSON']);
    exit;
}
if (!is_array($input)) {
    $input = [];
}

try {
    $pdo = Database::connection();
} catch (Throwable $e) {
    error_log($e->getMessage());
    Response::json(503, ['ok' => false, 'error' => 'Database service unavailable']); exit;
}
$auth = new AuthController($pdo);
$drawings = new DrawingController($pdo);

try {
    if ($method === 'POST' && $path === '/api/auth/register') { $auth->register($input); exit; }
    if ($method === 'POST' && $path === '/api/auth/login') { $auth->login($input); exit; }

    $user = Auth::user($pdo);
    if ($method === 'POST' && $path === '/api/auth/logout') { $auth->logout($user); exit; }
    if ($method === 'GET' && $path === '/api/auth/me') { $auth->me($user); exit; }
    if ($method === 'PUT' && $path === '/api/auth/profile') { $auth->updateProfile($user, $input); exit; }
    if ($method === 'PUT' && $path === '/api/auth/password') { $auth->changePassword($user, $input); exit; }
    if ($method === 'GET' && $path === '/api/drawings') { $drawings->index($user); exit; }
    if ($method === 'POST' && $path === '/api/drawings') { $drawings->create($user, $input); exit; }

    if (preg_match('#^/api/drawings/([0-9]+)$#', $path, $m)) {
        $id = (int)$m[1];
        if ($method === 'GET') { $drawings->show($user, $id); exit; }
        if ($method === 'PUT') { $drawings->update($user, $id, $input); exit; }
        if ($method === 'DELETE') { $drawings->delete($user, $id); exit; }
    }
    Response::json(404, ['ok' => false, 'error' => 'Endpoint not found']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    Response::json(500, ['ok' => false, 'error' => 'Request could not be completed']);
}
