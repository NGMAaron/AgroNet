<?php

class AuthController
{
    public function register($body)
    {
        foreach (array('prenom', 'nom', 'email', 'mot_de_passe', 'pays', 'type_acteur') as $field) {
            if (empty($body[$field])) {
                Response::error('Le champ ' . $field . ' est obligatoire.', 422);
            }
        }
        if (!filter_var($body['email'], FILTER_VALIDATE_EMAIL)) {
            Response::error('Adresse email invalide.', 422);
        }
        if (strlen($body['mot_de_passe']) < 8) {
            Response::error('Le mot de passe doit contenir au moins 8 caractères.', 422);
        }

        $db = Database::connection();
        $check = $db->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute(array(mb_strtolower(trim($body['email']))));
        if ($check->fetch()) {
            Response::error('Cette adresse email est déjà utilisée.', 409);
        }

        $db->beginTransaction();
        try {
            $stmt = $db->prepare('INSERT INTO users (uuid, prenom, nom, email, mot_de_passe, pays, type_acteur) VALUES (UUID(), ?, ?, ?, ?, ?, ?)');
            $stmt->execute(array(trim($body['prenom']), trim($body['nom']), mb_strtolower(trim($body['email'])), password_hash($body['mot_de_passe'], PASSWORD_BCRYPT, array('cost' => 12)), trim($body['pays']), $body['type_acteur']));
            $id = (int) $db->lastInsertId();
            if (in_array($body['type_acteur'], array('vendeur', 'les_deux'), true)) {
                $db->prepare('INSERT INTO wallets (user_id) VALUES (?)')->execute(array($id));
            }
            $db->commit();
        } catch (Exception $exception) {
            $db->rollBack();
            Response::error('Impossible de créer le compte.', 500);
        }

        $this->respondWithTokens($id, $body['email'], $body['type_acteur'], 201);
    }

    public function login($body)
    {
        if (empty($body['email']) || empty($body['mot_de_passe'])) {
            Response::error('Email et mot de passe requis.', 422);
        }
        $stmt = Database::connection()->prepare('SELECT id, email, mot_de_passe, type_acteur, est_actif FROM users WHERE email = ?');
        $stmt->execute(array(mb_strtolower(trim($body['email']))));
        $user = $stmt->fetch();
        if (!$user || !password_verify($body['mot_de_passe'], $user['mot_de_passe'])) {
            Response::error('Identifiants incorrects.', 401);
        }
        if (!(int) $user['est_actif']) {
            Response::error('Ce compte est désactivé.', 403);
        }
        $this->respondWithTokens((int) $user['id'], $user['email'], $user['type_acteur']);
    }

    public function refresh($body)
    {
        $payload = isset($body['refresh_token']) ? JWT::verify($body['refresh_token']) : null;
        if (!$payload || empty($payload['refresh'])) {
            Response::error('Jeton de rafraîchissement invalide.', 401);
        }
        $this->respondWithTokens((int) $payload['sub'], $payload['email'], $payload['type_acteur']);
    }

    private function respondWithTokens($id, $email, $type, $status = 200)
    {
        $claims = array('sub' => $id, 'email' => $email, 'type_acteur' => $type);
        Response::success(array(
            'access_token' => JWT::issue($claims, JWT_ACCESS_TTL),
            'refresh_token' => JWT::issue(array_merge($claims, array('refresh' => true)), JWT_REFRESH_TTL),
            'token_type' => 'Bearer',
            'expires_in' => JWT_ACCESS_TTL,
        ), $status);
    }
}
