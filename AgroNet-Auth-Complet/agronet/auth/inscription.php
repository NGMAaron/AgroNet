<?php
// ============================================================
//  AGRONET — TRAITEMENT INSCRIPTION
//  Fichier : auth/inscription.php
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

// ── Lire le body JSON ────────────────────────────────────────
$body = json_decode(file_get_contents('php://input'), true);
if (!$body) {
    // Essayer $_POST si envoyé en form-data
    $body = $_POST;
}

// ── Récupérer les champs ─────────────────────────────────────
$nom     = trim($body['nom']     ?? '');
$prenom  = trim($body['prenom']  ?? '');
$email   = trim($body['email']   ?? '');
$pays    = trim($body['pays']    ?? 'Gabon');
$ville   = trim($body['ville']   ?? '');
$acteur  = trim($body['acteur']  ?? '');
$pw      = $body['mot_de_passe'] ?? '';
$confirm = $body['confirmer']    ?? '';

// ── Validation ───────────────────────────────────────────────
$errors = [];

if (empty($nom) || mb_strlen($nom) < 2)
    $errors['nom'] = 'Le nom doit contenir au moins 2 caractères.';

if (empty($prenom))
    $errors['prenom'] = 'Le prénom est requis.';

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL))
    $errors['email'] = 'Adresse email invalide.';

if (empty($pays))
    $errors['pays'] = 'Le pays est requis.';

if (empty($ville))
    $errors['ville'] = 'La ville est requise.';

$acteursValides = ['agriculteur','transformateur','distributeur','cooperative','restaurant','particulier','autre'];
if (!in_array($acteur, $acteursValides))
    $errors['acteur'] = 'Sélectionnez un type d\'acteur valide.';

if (empty($pw) || strlen($pw) < 8)
    $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 8 caractères.';

if ($pw !== $confirm)
    $errors['confirmer'] = 'Les mots de passe ne correspondent pas.';

if (!empty($errors)) {
    jsonResponse(false, 'Veuillez corriger les erreurs.', ['errors' => $errors], 422);
}

// ── Vérifier unicité email ───────────────────────────────────
$db = getDB();
$stmt = $db->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    jsonResponse(false, 'Cet email est déjà utilisé. Connectez-vous ou utilisez un autre email.', [], 409);
}

// ── Créer le compte ──────────────────────────────────────────
$hash       = password_hash($pw, PASSWORD_BCRYPT, ['cost' => 12]);
$uuid       = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
    mt_rand(0, 0xffff), mt_rand(0, 0xffff),
    mt_rand(0, 0xffff),
    mt_rand(0, 0x0fff) | 0x4000,
    mt_rand(0, 0x3fff) | 0x8000,
    mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
);
$tokenVerif = bin2hex(random_bytes(32));

try {
    $stmt = $db->prepare("
        INSERT INTO utilisateurs
            (uuid, nom, prenom, email, mot_de_passe, pays, ville, acteur, token_verif)
        VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$uuid, $nom, $prenom, $email, $hash, $pays, $ville, $acteur, $tokenVerif]);
    $userId = (int)$db->lastInsertId();

    // Logger l'inscription
    $db->prepare("
        INSERT INTO logs_auth (user_id, action, ip, user_agent)
        VALUES (?, 'inscription', ?, ?)
    ")->execute([$userId, $_SERVER['REMOTE_ADDR'] ?? '', $_SERVER['HTTP_USER_AGENT'] ?? '']);

    // TODO: Envoyer email de confirmation avec $tokenVerif

    jsonResponse(true, 'Compte créé avec succès ! Bienvenue sur AgroNet.', [
        'user' => [
            'id'     => $userId,
            'uuid'   => $uuid,
            'nom'    => $nom,
            'prenom' => $prenom,
            'email'  => $email,
            'acteur' => $acteur,
            'ville'  => $ville,
        ]
    ], 201);

} catch (PDOException $e) {
    if (APP_ENV === 'development') {
        jsonResponse(false, 'Erreur base de données : ' . $e->getMessage(), [], 500);
    }
    jsonResponse(false, 'Une erreur est survenue. Réessayez plus tard.', [], 500);
}
