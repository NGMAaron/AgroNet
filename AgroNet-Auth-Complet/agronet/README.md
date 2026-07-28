# AgroNet — Système d'authentification complet

## Structure complète
```
agronet/
├── .htaccess                    ← Sécurité Apache, HTTPS, CORS
├── index.html                   ← Page d'accueil (landing)
│
├── config/
│   ├── database.php             ← Configuration BDD + PDO + helpers
│   └── schema.sql               ← Schéma MySQL (tables + données test)
│
├── includes/
│   └── auth_check.php           ← Middleware protection pages privées
│
└── auth/
    ├── connexion.html           ← Page connexion (frontend)
    ├── connexion.php            ← API connexion (backend)
    ├── inscription.html         ← Page inscription (frontend)
    ├── inscription.php          ← API inscription (backend)
    ├── deconnexion.php          ← API déconnexion (backend)
    ├── reset-password.html      ← Page reset mot de passe (frontend)
    ├── reset-password.php       ← API reset mot de passe (backend)
    └── verifier-email.php       ← Vérification email via lien
```

## Installation

### 1. Créer la base de données
```bash
mysql -u root -p < config/schema.sql
```

### 2. Configurer
Modifier `config/database.php` :
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'agronet');
define('DB_USER', 'votre_user');
define('DB_PASS', 'votre_password');
define('APP_URL', 'https://votre-domaine.com/agronet');
define('APP_ENV', 'production'); // 'development' pour les tests
```

### 3. Uploader sur votre hébergement
- Tout le dossier `agronet/` dans `public_html/`
- Vérifier que mod_rewrite est activé
- PHP 8.0+ requis

## Flux d'authentification

### Inscription
```
inscription.html
    → POST inscription.php (JSON)
    → Validation + bcrypt + INSERT BDD
    → Redirection connexion.html?nouveau=1
```

### Connexion
```
connexion.html
    → POST connexion.php (JSON)
    → Vérification bcrypt + token session
    → localStorage.setItem('agronet_token', token)
    → Redirection dashboard
```

### Protection des pages
```php
<?php
require_once '../includes/auth_check.php';
$user = checkAuth(); // Redirige si non connecté
// $user contient : id, nom, prenom, email, acteur, ville...
?>
```

### Déconnexion (depuis JS)
```javascript
async function deconnexion() {
  const token = localStorage.getItem('agronet_token');
  await fetch('/auth/deconnexion.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': 'Bearer ' + token
    }
  });
  localStorage.removeItem('agronet_token');
  localStorage.removeItem('agronet_user');
  window.location.href = '/auth/connexion.html';
}
```

### Reset mot de passe (3 étapes)
```
1. Saisir email → reset-password.html (étape 1)
2. POST reset-password.php { etape:'1', email }
3. Email envoyé avec lien token
4. Clic lien → reset-password.html?token=xxx (étape 2)
5. POST reset-password.php { etape:'2', token, nouveau_pw, confirmer }
6. Mot de passe changé → redirection connexion.html
```

## Comptes de test (mot de passe : password123)
| Email | Rôle |
|-------|------|
| alice@agronet.ga | Agriculteur |
| kone@agronet.ga | Distributeur |
| acheteur@agronet.ga | Particulier |

## Sécurité implémentée
- ✅ Mots de passe hashés bcrypt (coût 12)
- ✅ Tokens de session aléatoires (128 bits)
- ✅ Expiration des sessions configurable
- ✅ Protection CSRF via token Bearer
- ✅ Anti-énumération email (même réponse si email inexistant)
- ✅ Logs de toutes les tentatives (succès + échecs)
- ✅ Headers sécurité Apache (XSS, Clickjacking, MIME sniffing)
- ✅ Accès direct aux fichiers PHP bloqué (.htaccess)
- ✅ Nettoyage automatique des sessions expirées
