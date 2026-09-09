<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../core/middleware/AuthMiddleware.php';
require_once __DIR__ . '/../services/TokenService.php';
require_once __DIR__ . '/../resources/v1/ProductResource.php';
require_once __DIR__ . '/../resources/v2/AuthResource.php';
require_once __DIR__ . '/../resources/v2/UserResource.php';
require_once __DIR__ . '/../resources/v2/ProductResource.php';
require_once __DIR__ . '/../resources/v2/TareaResource.php';

header('Content-Type: application/json; charset=UTF-8');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$pdo = Database::connect();
$router = new Router();

// ---- v1 (sin tocar) ----
$productV1 = new ProductResource($pdo);
$router->add('GET', '/v1/productos', [$productV1, 'index']);
$router->add('GET', '/v1/productos/{id}', [$productV1, 'show']);
$router->add('POST', '/v1/productos', [$productV1, 'store']);
$router->add('PUT', '/v1/productos/{id}', [$productV1, 'update']);
$router->add('DELETE', '/v1/productos/{id}', [$productV1, 'destroy']);

// ---- v2 ----
$auth = new AuthResource($pdo);
$router->add('POST', '/v2/login', [$auth, 'login']);
$router->add('POST', '/v2/logout', [$auth, 'logout'], [
    fn() => AuthMiddleware::handle($pdo)
]);

$userV2 = new UserResource($pdo);
$router->add('GET', '/v2/me', [$userV2, 'me'], [
    fn() => AuthMiddleware::handle($pdo)
]);

$productV2 = new \V2\ProductResource($pdo);
$router->add('GET', '/v2/productos', [$productV2, 'index'], [fn() => AuthMiddleware::handle($pdo)]);
$router->add('GET', '/v2/productos/{id}', [$productV2, 'show'], [fn() => AuthMiddleware::handle($pdo)]);
$router->add('POST', '/v2/productos', [$productV2, 'store'], [fn() => AuthMiddleware::handle($pdo)]);
$router->add('PUT', '/v2/productos/{id}', [$productV2, 'update'], [fn() => AuthMiddleware::handle($pdo)]);
$router->add('DELETE', '/v2/productos/{id}', [$productV2, 'destroy'], [fn() => AuthMiddleware::handle($pdo)]);

// ... tus rutas actuales de v2 ...

$tareaV2 = new \V2\TareaResource($pdo);

// Rutas de Tareas protegidas por token
$router->add('GET', '/v2/tareas', [$tareaV2, 'index'], [fn() => AuthMiddleware::handle($pdo)]);
$router->add('GET', '/v2/tareas/{id}', [$tareaV2, 'show'], [fn() => AuthMiddleware::handle($pdo)]);
$router->add('POST', '/v2/tareas', [$tareaV2, 'store'], [fn() => AuthMiddleware::handle($pdo)]);
$router->add('PUT', '/v2/tareas/{id}', [$tareaV2, 'update'], [fn() => AuthMiddleware::handle($pdo)]);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
