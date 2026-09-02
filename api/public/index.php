<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../resources/v1/ProductResource.php';

$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$basePath = $scriptName;
$router = new Router('v1', $basePath);

$productResource = new ProductResource();

// Rutas de Productos
$router->addRoute('GET', '/productos', [$productResource, 'index']);
$router->addRoute('GET', '/productos/{id}', [$productResource, 'show']);
$router->addRoute('POST', '/productos', [$productResource, 'store']);
$router->addRoute('PUT', '/productos/{id}', [$productResource, 'update']);
$router->addRoute('DELETE', '/productos/{id}', [$productResource, 'destroy']);

$router->dispatch();