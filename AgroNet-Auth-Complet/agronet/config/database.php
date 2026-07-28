<?php
// ============================================================
//  AGRONET — CONFIGURATION BASE DE DONNÉES
//  Fichier : config/database.php
// ============================================================

define('DB_HOST',    getenv('DB_HOST')    ?: 'localhost');
define('DB_PORT',    getenv('DB_PORT')    ?: '3306');
define('DB_NAME',    getenv('DB_NAME')    ?: 'agronet');
define('DB_USER',    getenv('DB_USER')    ?: 'root');
define('DB_PASS',    getenv('DB_PASS')    ?: '');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME',   'AgroNet');
define('APP_URL',    getenv('APP_URL') ?: 'http://localhost/agronet');
define('APP_ENV',    getenv('APP_ENV') ?: 'development');

// Clé secrète session (changez en production)
define('SECRET_KEY', getenv('SECRET_KEY') ?: 'agronet_secret_key_2026_gabon_khansou');

// Durée session (en secondes) — 7 jours
define('SESSION_DURATION', 604800);

// Configuration erreurs
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Timezone Gabon (WAT = UTC+1)
date_default_timezone_set('Africa/Libreville');

// ── Connexion PDO ────────────────────────────────────────────
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
        );
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // En prod on logue, en dev on affiche
            if (APP_ENV === 'development') {
                die(json_encode(['success' => false, 'message' => 'Erreur BDD : ' . $e->getMessage()]));
            }
            die(json_encode(['success' => false, 'message' => 'Erreur de connexion à la base de données.']));
        }
    }
    return $pdo;
}

// ── Réponse JSON standardisée ────────────────────────────────
function jsonResponse(bool $success, string $message, array $data = [], int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data'    => $data,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
