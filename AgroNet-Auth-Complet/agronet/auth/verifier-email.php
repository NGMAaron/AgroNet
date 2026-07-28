<?php
// ============================================================
//  AGRONET — VÉRIFICATION EMAIL
//  Fichier : auth/verifier-email.php
//  Usage   : Lien cliqué depuis l'email de confirmation
//  Ex.     : /auth/verifier-email.php?token=xxxx
// ============================================================

require_once __DIR__ . '/../config/database.php';

$token = trim($_GET['token'] ?? '');

// ── Vérification basique ─────────────────────────────────────
if (empty($token) || strlen($token) < 32) {
    redirectErreur('Lien de vérification invalide ou incomplet.');
}

// ── Chercher le token en BDD ─────────────────────────────────
$db   = getDB();
$stmt = $db->prepare("
    SELECT id, nom, prenom, email, est_verifie
    FROM utilisateurs
    WHERE token_verif = ?
    LIMIT 1
");
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user) {
    redirectErreur('Ce lien de vérification est invalide ou a déjà été utilisé.');
}

if ($user['est_verifie']) {
    // Déjà vérifié — rediriger vers connexion avec message
    header('Location: connexion.html?deja_verifie=1&prenom=' . urlencode($user['prenom']));
    exit;
}

// ── Activer le compte ────────────────────────────────────────
$db->prepare("
    UPDATE utilisateurs
    SET est_verifie = 1, token_verif = NULL
    WHERE id = ?
")->execute([$user['id']]);

// Logger
$db->prepare("
    INSERT INTO logs_auth (user_id, action, ip, details)
    VALUES (?, 'connexion', ?, ?)
")->execute([$user['id'], $_SERVER['REMOTE_ADDR'] ?? '', 'Email vérifié']);

// ── Redirection vers connexion avec message de succès ────────
header('Location: connexion.html?nouveau=1&prenom=' . urlencode($user['prenom']));
exit;

// ── Helper erreur ─────────────────────────────────────────────
function redirectErreur(string $msg): void {
    header('Location: connexion.html?erreur=' . urlencode($msg));
    exit;
}
