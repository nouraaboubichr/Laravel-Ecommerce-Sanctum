# TP Laravel Sanctum — Ecommerce API

Projet autonome de laboratoire, basé sur Laravel 10 et Sanctum 3, avec authentification par jetons Bearer, gestion des rôles USER/ADMIN, catégories, produits, clients et commandes.

## Installation sous Windows (CMD)

Prérequis : PHP 8.2+ (le TP utilise PHP 8.4), Composer, MySQL. Activer les extensions PHP nécessaires, notamment pdo_mysql, openssl, mbstring, fileinfo, curl et pdo_sqlite pour les tests.

1. Décompresser l'archive et ouvrir CMD dans le dossier ecommerce-sanctum.
2. Démarrer MySQL. Importer database.sql dans phpMyAdmin, ou créer la base ecommerce_db.
3. Exécuter :

```bat
copy .env.example .env
composer install
php artisan key:generate
```

4. Modifier le fichier .env : DB_USERNAME, DB_PASSWORD si nécessaire. Pour disposer d'un administrateur de laboratoire, choisir un mot de passe local d'au moins 12 caractères et définir ADMIN_PASSWORD dans .env. L'adresse par défaut est admin@example.test. Aucun mot de passe ADMIN prédéfini n'est fourni.

5. Exécuter :

```bat
php artisan config:clear
php artisan migrate --seed
php artisan route:list --path=api
php artisan serve
```

L'API est accessible sur http://127.0.0.1:8000/api. Les migrations Sanctum sont déjà incluses : ne pas les publier une deuxième fois.

## Routes

| Méthode | Endpoint | Accès |
|---|---|---|
| POST | /api/auth/register | Public, crée uniquement USER |
| POST | /api/auth/login | Public |
| GET | /api/auth/me | Authentifié |
| POST | /api/auth/logout | Authentifié |
| GET | /api/products, /api/products/{product} | Public |
| POST, PUT/PATCH, DELETE | /api/products | ADMIN (avec capacité produit) |
| GET | /api/categories, /api/categories/{category} | Public |
| POST, PUT/PATCH, DELETE | /api/categories | ADMIN |
| GET, POST, PUT/PATCH, DELETE | /api/clients | ADMIN ; détail également accessible au propriétaire |
| POST | /api/orders | USER/ADMIN, capacité order:create |
| GET | /api/orders, /api/orders/{order} | USER (ses commandes) ou ADMIN (toutes) |
| PUT/PATCH | /api/orders/{order} | ADMIN |

Pour les PUT/PATCH/DELETE, utiliser l'identifiant dans l'URL.

## Exemples

### Register

POST /api/auth/register

```json
{"name":"Etudiant Test","email":"student@example.test","password":"DemoPassword123!","password_confirmation":"DemoPassword123!"}
```

Réponse attendue : HTTP 201 avec access_token et token_type Bearer.
Pour les routes privées, ajouter Authorization: Bearer TOKEN et Accept: application/json.
Les mots de passe et le token actif ne sont pas inclus dans /auth/me.

### Créer une commande

POST /api/orders

```json
{"items":[{"product_id":5,"quantity":2},{"product_id":8,"quantity":1}]}
```

USER utilise automatiquement son profil client. ADMIN peut fournir client_id pour un client existant.
Les prix proviennent de la base, le total est calculé en centimes et les écritures sont transactionnelles. Comme dans le TP fourni, la création enregistre les lignes de commande sans modifier le stock ; un système de réservation de stock serait une extension.

### Autorisation

401 : token absent/invalide ; 403 : rôle, capacité ou propriétaire insuffisant ; 422 : données invalides ; 404 : ressource introuvable ; 409 : suppression incompatible avec les relations.
Les jetons USER sont limités à order:create et order:view, les jetons ADMIN ont toutes les capacités. Les jetons expirent après 1440 minutes par défaut. Logout révoque le jeton utilisé.
La configuration de session est fournie mais le flux d'authentification documenté est Bearer, non une connexion SPA par cookie.

## Postman

Importer Ecommerce-Sanctum.postman_collection.json.
Renseigner admin_password avec la valeur définie dans .env, et admin_email si modifié. Exécuter le dossier Authentification d'abord, puis Produits et autorisations, Commandes et Déconnexion.
Les tests Postman vérifient les statuts et mémorisent automatiquement les tokens ainsi que les identifiants des ressources. Utiliser ces jetons uniquement sur votre environnement local.

## Tests automatisés

Activer pdo_sqlite. Les tests utilisent une base SQLite en mémoire, sans effacer la base MySQL.

```bat
php artisan test
```

Tests : inscription, connexion, déconnexion, rôles, restrictions des produits, propriété des commandes, capacités et intégrité des relations.

## Choix techniques et limites

- Le projet reprend Laravel 10 spécifié dans le lab précédent ; il est destiné au laboratoire local, pas à une mise en production.
- Le lien clients.user_id est ajouté pour vérifier correctement l'appartenance d'une commande. Les identifiants de Client et User ne doivent pas être comparés directement.
- L'inscription ne permet jamais de choisir le rôle ADMIN.
- Le dossier vendor et composer.lock ne sont pas inclus : composer install doit télécharger les dépendances et créer le verrou.
- PHP et Composer n'étaient pas disponibles dans l'environnement de préparation de cette archive. Le projet n'a donc pas été exécuté ni soumis aux tests réels ici.
