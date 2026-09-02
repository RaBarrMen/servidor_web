<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../core/Router.php';
require_once '../resources/v1/UserResource.php';
require_once '../resources/v1/ProductResource.php'; // <-- Nuevo

$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$basePath = $scriptName;
$router = new Router('v1', $basePath);

$userResource = new UserResource();
$productResource = new ProductResource(); // <-- Nuevo

// Rutas Usuarios
$router->addRoute('GET', '/users', [$userResource, 'index']);
$router->addRoute('GET', '/users/{id}', [$userResource, 'show']);
$router->addRoute('POST', '/users', [$userResource, 'store']);
$router->addRoute('PUT', '/users/{id}', [$userResource, 'update']);
$router->addRoute('DELETE', '/users/{id}', [$userResource, 'destroy']);

// Rutas Productos (Nuevas)
$router->addRoute('GET', '/productos', [$productResource, 'index']);
$router->addRoute('GET', '/productos/{id}', [$productResource, 'show']);
$router->addRoute('POST', '/productos', [$productResource, 'store']);
$router->addRoute('PUT', '/productos/{id}', [$productResource, 'update']);
$router->addRoute('DELETE', '/productos/{id}', [$productResource, 'destroy']);

$router->dispatch();