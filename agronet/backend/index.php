<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/helpers/Response.php';
require_once __DIR__ . '/helpers/JWT.php';
require_once __DIR__ . '/middleware/Auth.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/CatalogueController.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

$method = $_SERVER['REQUEST_METHOD'];
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if (strpos($path, 'index.php/') === 0) { $path = substr($path, 9); }
$segments = $path === '' ? array() : explode('/', $path);
$body = json_decode(file_get_contents('php://input'), true);
if (!is_array($body)) { $body = array(); }

try {
    if ($method === 'GET' && $path === 'health') {
        Response::success(array('service' => 'Agronet API', 'status' => 'ok'));
    }
    if ($method === 'POST' && $path === 'auth/inscription') {
        (new AuthController())->register($body);
    }
    if ($method === 'POST' && $path === 'auth/connexion') {
        (new AuthController())->login($body);
    }
    if ($method === 'POST' && $path === 'auth/refresh') {
        (new AuthController())->refresh($body);
    }
    if ($method === 'GET' && $path === 'categories') {
        (new CatalogueController())->categories();
    }
    if ($method === 'GET' && $path === 'produits') {
        (new CatalogueController())->products($_GET);
    }
    Response::error('Route introuvable.', 404);
} catch (PDOException $exception) {
    Response::error('Base de données indisponible. Vérifiez la configuration.', 503);
} catch (Throwable $exception) {
    Response::error('Erreur interne du serveur.', 500);
}
