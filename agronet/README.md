# AgroNet — MVP

Socle de développement de la marketplace agroalimentaire, issu du cahier des charges de juin 2026.

## Périmètre de cette première itération

- API REST PHP compatible PHP 7.4+
- authentification par JWT (inscription, connexion, rafraîchissement)
- catalogue public avec recherche, filtres et pagination
- catégories et sous-catégories
- schéma MySQL initial pour les comptes, boutiques, catalogue et panier

## Installation locale

1. Créer une base MySQL nommée `agronet` puis importer `database/schema.sql`.
2. Copier `backend/config/config.example.php` vers `backend/config/config.php` et renseigner les variables de connexion ainsi qu'un secret JWT robuste.
3. Exposer `backend/` via Apache ou démarrer le serveur de développement PHP depuis ce dossier : `php -S localhost:8080 index.php`.
4. Tester `GET http://localhost:8080/health`.

Le paiement, les commandes, le B2B, le wallet et l'administration seront ajoutés par incréments, en commençant par le parcours B2C catalogue → panier → commande.
