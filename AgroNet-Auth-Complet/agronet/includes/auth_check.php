<?php
// ============================================================
//  AGRONET — MIDDLEWARE AUTHENTIFICATION
//  Fichier : includes/auth_check.php
//
//  USAGE : Inclure en haut de chaque page protégée
//  <?php require_once '../includes/auth_check.php'; ?>
//
//  Ce fichier vérifie si l'utilisateur est connecté.
//  Si non → redirige vers la page de connexion.
// ============================================================

require_once __DIR__ . '/../config/database.php';

// ── Récupérer le token ────────────────────────────────────────
// 1. Header Authorization: Bearer xxx
// 2. Cookie agronet_token
// 3. Paramètre GET ?token=xxx (déconseillé en prod)

function getTokenFromRequest(): ?string {
    // Header Authorization
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? getallheaders()['Authorization'] ?? '';
    if (preg_match('/Bearer\s+(.+)/i', $header, $m)) return trim($m[1]);

    // Cookie
    if (!empty($_COOKIE['agronet_token'])) return $_COOKIE['agronet_token'];

    // GET (dev seulement)
    if (!empty($_GET['token']) && APP_ENV === 'development') return $_GET['token'];

    return null;
}

// ── Vérifier la session en BDD ────────────────────────────────
function checkAuth(bool $redirectOnFail = true): ?array {
    $token = getTokenFromRequest();

    if (!$token) {
        if ($redirectOnFail) redirectLogin('Session expirée. Veuillez vous reconnecter.');
        return null;
    }

    $db   = getDB();
    $stmt = $db->prepare("
        SELECT
            s.user_id,
            s.expire_le,
            u.id,
            u.uuid,
            u.nom,
            u.prenom,
            u.email,
            u.acteur,
            u.ville,
            u.pays,
            u.avatar,
            u.est_actif,
            u.est_verifie
        FROM sessions s
        JOIN utilisateurs u ON u.id = s.user_id
        WHERE s.token = ?
          AND s.expire_le > NOW()
          AND s.user_agent != 'reset_password'
        LIMIT 1
    ");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        if ($redirectOnFail) redirectLogin('Session expirée. Veuillez vous reconnecter.');
        return null;
    }

    if (!$user['est_actif']) {
        if ($redirectOnFail) redirectLogin('Votre compte a été désactivé. Contactez le support.');
        return null;
    }

    // Mettre à jour la date de dernière connexion (toutes les 10 minutes)
    $db->prepare("
        UPDATE utilisateurs
        SET derniere_co = NOW()
        WHERE id = ? AND (derniere_co IS NULL OR derniere_co < DATE_SUB(NOW(), INTERVAL 10 MINUTE))
    ")->execute([$user['id']]);

    return $user;
}

// ── Pour les API (retourne JSON au lieu de rediriger) ─────────
function checkAuthApi(): ?array {
    $user = checkAuth(false);
    if (!$user) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => false,
            'message' => 'Non authentifié. Connectez-vous pour continuer.',
            'code'    => 401,
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    return $user;
}

// ── Vérifier un rôle spécifique ────────────────────────────────
function requireRole(array $roles, ?array $user = null): void {
    if (!$user) $user = checkAuth();
    if (!in_array($user['acteur'], $roles)) {
        http_response_code(403);
        if (isset($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json')) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Accès refusé.', 'code' => 403]);
            exit;
        }
        // Redirection vers page d'accueil avec message
        header('Location: ' . APP_URL . '/index.html?erreur=' . urlencode('Accès réservé.'));
        exit;
    }
}

// ── Redirection vers connexion ────────────────────────────────
function redirectLogin(string $message = ''): void {
    $url = APP_URL . '/auth/connexion.html';
    if ($message) $url .= '?erreur=' . urlencode($message);
    header('Location: ' . $url);
    exit;
}

// ── Raccourci : utilisateur courant ───────────────────────────
// Retourne les infos de l'utilisateur connecté (ou null)
function currentUser(): ?array {
    return checkAuth(false);
}
