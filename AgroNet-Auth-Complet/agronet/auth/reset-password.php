<?php
// ============================================================
//  AGRONET — RÉINITIALISATION MOT DE PASSE
//  Fichier : auth/reset-password.php
//  Gère 2 étapes :
//    1. POST { email }           → envoie le lien reset
//    2. POST { token, nouveau_pw, confirmer } → change le mot de passe
// ============================================================

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
    exit;
}

require_once __DIR__ . '/../config/database.php';

$body  = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$etape = $body['etape'] ?? '1'; // '1' = demande, '2' = nouveau mot de passe

$db = getDB();

// ════════════════════════════════════════════════════════════
//  ÉTAPE 1 — Demande de réinitialisation (envoi email)
// ════════════════════════════════════════════════════════════
if ($etape === '1') {

    $email = trim($body['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsonResponse(false, 'Adresse email invalide.', ['errors' => ['email' => 'Email invalide.']], 422);
    }

    // Chercher l'utilisateur (on répond pareil qu'il existe ou non — sécurité)
    $stmt = $db->prepare("SELECT id, nom, prenom FROM utilisateurs WHERE email = ? AND est_actif = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        // Générer un token sécurisé
        $token    = bin2hex(random_bytes(32));
        $expireAt = date('Y-m-d H:i:s', time() + 3600); // expire dans 1 heure

        // Sauvegarder le token dans une table dédiée
        // (On réutilise la table sessions avec un type spécial)
        $db->prepare("
            DELETE FROM sessions WHERE user_id = ? AND user_agent = 'reset_password'
        ")->execute([$user['id']]);

        $db->prepare("
            INSERT INTO sessions (user_id, token, ip, user_agent, expire_le)
            VALUES (?, ?, ?, 'reset_password', ?)
        ")->execute([$user['id'], $token, $_SERVER['REMOTE_ADDR'] ?? '', $expireAt]);

        // ── Construire le lien de reset ──────────────────────
        $lien = APP_URL . '/auth/reset-password.html?token=' . $token;

        // ── Envoyer l'email (à configurer avec votre SMTP) ───
        // Pour l'instant : simulé — en production, utilisez PHPMailer ou mail()
        /*
        mail(
            $email,
            'AgroNet — Réinitialisation de mot de passe',
            "Bonjour {$user['prenom']},\n\nCliquez sur ce lien pour réinitialiser votre mot de passe :\n{$lien}\n\nCe lien expire dans 1 heure.\n\nL'équipe AgroNet",
            "From: noreply@agronet.ga\r\nReply-To: support@agronet.ga\r\nContent-Type: text/plain; charset=utf-8"
        );
        */

        // En développement : retourner le lien dans la réponse
        $debug = APP_ENV === 'development' ? ['lien_debug' => $lien] : [];

        jsonResponse(true,
            'Si cet email existe dans notre base, un lien de réinitialisation a été envoyé.',
            $debug
        );
    }

    // Même réponse si l'email n'existe pas (anti-énumération)
    jsonResponse(true, 'Si cet email existe dans notre base, un lien de réinitialisation a été envoyé.');
}

// ════════════════════════════════════════════════════════════
//  ÉTAPE 2 — Nouveau mot de passe
// ════════════════════════════════════════════════════════════
if ($etape === '2') {

    $token     = trim($body['token']      ?? '');
    $nouveauPw = $body['nouveau_pw']      ?? '';
    $confirmer = $body['confirmer']       ?? '';

    $errors = [];
    if (empty($token))                         $errors['token']     = 'Token manquant.';
    if (empty($nouveauPw) || strlen($nouveauPw) < 8) $errors['nouveau_pw'] = 'Minimum 8 caractères.';
    if ($nouveauPw !== $confirmer)             $errors['confirmer'] = 'Les mots de passe ne correspondent pas.';

    if (!empty($errors)) {
        jsonResponse(false, 'Veuillez corriger les erreurs.', ['errors' => $errors], 422);
    }

    // Vérifier le token
    $stmt = $db->prepare("
        SELECT s.user_id, u.nom, u.prenom
        FROM sessions s
        JOIN utilisateurs u ON u.id = s.user_id
        WHERE s.token = ?
          AND s.user_agent = 'reset_password'
          AND s.expire_le > NOW()
        LIMIT 1
    ");
    $stmt->execute([$token]);
    $session = $stmt->fetch();

    if (!$session) {
        jsonResponse(false, 'Ce lien a expiré ou est invalide. Refaites une demande de réinitialisation.', [], 400);
    }

    // Changer le mot de passe
    $hash = password_hash($nouveauPw, PASSWORD_BCRYPT, ['cost' => 12]);
    $db->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE id = ?")
       ->execute([$hash, $session['user_id']]);

    // Supprimer le token reset + toutes les sessions actives (sécurité)
    $db->prepare("DELETE FROM sessions WHERE user_id = ?")->execute([$session['user_id']]);

    // Logger
    $db->prepare("
        INSERT INTO logs_auth (user_id, action, ip, details)
        VALUES (?, 'connexion', ?, 'Mot de passe réinitialisé')
    ")->execute([$session['user_id'], $_SERVER['REMOTE_ADDR'] ?? '']);

    jsonResponse(true, 'Mot de passe modifié avec succès ! Vous pouvez maintenant vous connecter.', [
        'prenom' => $session['prenom'],
    ]);
}

jsonResponse(false, 'Étape invalide.', [], 400);
