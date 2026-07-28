<?php
// ============================================================
//  AGRONET — DÉCONNEXION
//  Fichier : auth/deconnexion.php
//  Méthode : POST ou GET
// ============================================================

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__ . '/../config/database.php';

// ── Récupérer le token depuis le header Authorization ────────
$token = null;

$header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
if (preg_match('/Bearer\s+(.+)/', $header, $m)) {
    $token = $m[1];
}

// Ou depuis le body JSON
if (!$token) {
    $body  = json_decode(file_get_contents('php://input'), true) ?: [];
    $token = $body['token'] ?? $_POST['token'] ?? null;
}

// Ou depuis un paramètre GET (fallback)
if (!$token) {
    $token = $_GET['token'] ?? null;
}

if (!$token) {
    jsonResponse(false, 'Token manquant.', [], 400);
}

// ── Supprimer la session en BDD ──────────────────────────────
$db = getDB();

// Récupérer les infos avant suppression (pour le log)
$stmt = $db->prepare("SELECT user_id FROM sessions WHERE token = ?");
$stmt->execute([$token]);
$session = $stmt->fetch();

// Supprimer le token de session
$db->prepare("DELETE FROM sessions WHERE token = ?")->execute([$token]);

// Logger la déconnexion
if ($session) {
    $db->prepare("
        INSERT INTO logs_auth (user_id, action, ip, user_agent)
        VALUES (?, 'deconnexion', ?, ?)
    ")->execute([
        $session['user_id'],
        $_SERVER['REMOTE_ADDR']     ?? '',
        $_SERVER['HTTP_USER_AGENT'] ?? '',
    ]);
}

// Optionnel : supprimer toutes les sessions expirées (nettoyage)
$db->exec("DELETE FROM sessions WHERE expire_le < NOW()");

jsonResponse(true, 'Déconnexion réussie.', []);
