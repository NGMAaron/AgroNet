<?php
// ============================================================
//  AGRONET — TRAITEMENT CONNEXION
//  Fichier : auth/connexion.php
//  Méthode : POST (AJAX JSON)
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

// ── Lire le body ─────────────────────────────────────────────
$body    = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$email   = trim($body['email']       ?? '');
$pw      = $body['mot_de_passe']     ?? '';
$souvenir= !empty($body['souvenir']); // "Se souvenir de moi"

// ── Validation minimale ──────────────────────────────────────
$errors = [];
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors['email'] = 'Email invalide.';
if (empty($pw))
    $errors['mot_de_passe'] = 'Mot de passe requis.';

if (!empty($errors)) {
    jsonResponse(false, 'Champs invalides.', ['errors' => $errors], 422);
}

// ── Chercher l'utilisateur ───────────────────────────────────
$db   = getDB();
$stmt = $db->prepare("
    SELECT id, uuid, nom, prenom, email, mot_de_passe,
           acteur, ville, pays, avatar, est_actif, est_verifie
    FROM utilisateurs
    WHERE email = ?
    LIMIT 1
");
$stmt->execute([$email]);
$user = $stmt->fetch();

// ── Vérifier mot de passe ────────────────────────────────────
if (!$user || !password_verify($pw, $user['mot_de_passe'])) {

    // Logger l'échec
    $db->prepare("
        INSERT INTO logs_auth (user_id, action, ip, user_agent, details)
        VALUES (?, 'echec', ?, ?, ?)
    ")->execute([
        $user['id'] ?? null,
        $_SERVER['REMOTE_ADDR'] ?? '',
        $_SERVER['HTTP_USER_AGENT'] ?? '',
        "Tentative avec email: $email"
    ]);

    jsonResponse(false, 'Email ou mot de passe incorrect.', [], 401);
}

// ── Compte bloqué ────────────────────────────────────────────
if (!$user['est_actif']) {
    jsonResponse(false, 'Votre compte a été désactivé. Contactez le support.', [], 403);
}

// ── Créer le token de session ────────────────────────────────
$token      = bin2hex(random_bytes(64));
$duree      = $souvenir ? SESSION_DURATION : 3600; // 7j ou 1h
$expireDate = date('Y-m-d H:i:s', time() + $duree);

$db->prepare("
    INSERT INTO sessions (user_id, token, ip, user_agent, expire_le)
    VALUES (?, ?, ?, ?, ?)
")->execute([
    $user['id'],
    $token,
    $_SERVER['REMOTE_ADDR']  ?? '',
    $_SERVER['HTTP_USER_AGENT'] ?? '',
    $expireDate
]);

// ── Mettre à jour dernière connexion ─────────────────────────
$db->prepare("UPDATE utilisateurs SET derniere_co = NOW() WHERE id = ?")
   ->execute([$user['id']]);

// ── Logger la connexion ──────────────────────────────────────
$db->prepare("
    INSERT INTO logs_auth (user_id, action, ip, user_agent)
    VALUES (?, 'connexion', ?, ?)
")->execute([$user['id'], $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);

// ── Réponse succès ───────────────────────────────────────────
$userData = [
    'id'          => $user['id'],
    'uuid'        => $user['uuid'],
    'nom'         => $user['nom'],
    'prenom'      => $user['prenom'],
    'email'       => $user['email'],
    'acteur'      => $user['acteur'],
    'ville'       => $user['ville'],
    'pays'        => $user['pays'],
    'avatar'      => $user['avatar'],
    'est_verifie' => (bool)$user['est_verifie'],
];

jsonResponse(true, 'Connexion réussie ! Bienvenue ' . $user['prenom'] . '.', [
    'token'      => $token,
    'expire_le'  => $expireDate,
    'utilisateur'=> $userData,
]);
