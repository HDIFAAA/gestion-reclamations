# Gestion des réclamations

Application web de gestion des réclamations clients, développée avec **Laravel** (PHP), **Blade**, HTML/CSS et JavaScript.

Un **client** dépose une réclamation ; elle est automatiquement affectée à l'**agent** spécialisé dans sa catégorie ; l'agent la traite et échange avec le client jusqu'à la résolution ; le client confirme ; l'**administrateur** gère les agents et les catégories et supervise tout.

## Installation

Prérequis : PHP ≥ 8.3 (extensions `sqlite3`, `mbstring`, `xml`), Composer.

```bash
git clone https://github.com/HDIFAAA/gestion-reclamations.git
cd gestion-reclamations
composer setup          # dépendances, .env, clé, base SQLite, migrations + données de démo
php artisan serve       # puis ouvrir http://127.0.0.1:8000
```

Lancer les tests : `php artisan test`.

## Comptes de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | houdayfa@gmail.com | houdayfa |
| Agent (informatique) | ahmed@gmail.com | ahmed |
| Agent (électronique) | youssef@gmail.com | youssef |
| Client | sara@gmail.com | sara |

## Fonctionnalités

- **Client** : inscription, dépôt de réclamation, suivi, réponse à l'agent, confirmation de la solution.
- **Agent** : voit ses réclamations, démarre le traitement, répond, marque comme résolue.
- **Administrateur** : tableau de bord (réclamations par statut), CRUD des agents et des catégories, vue de toutes les réclamations.

### Cycle de vie d'une réclamation

```
nouvelle --(agent : démarrer)--> en_cours --(agent : résoudre)--> resolue --(client : confirmer)--> cloturee
```

Chaque changement de statut est enregistré dans la table `changements_statut` (historique). Aucune étape ne peut être sautée.

### Affectation automatique

À la création, la réclamation est donnée à l'agent dont la **spécialité = libellé de la catégorie**, en choisissant celui qui a le **moins de réclamations en cours** (répartition de la charge). S'il n'y a aucun agent pour cette catégorie, la réclamation reste « non assignée » et sera reprise automatiquement dès qu'un agent de cette spécialité est créé.

## Architecture (MVC)

```
routes/web.php                  Routes, groupées par rôle (middleware role:client|agent|admin)
app/Http/Middleware/CheckRole   Contrôle d'accès par rôle
app/Http/Controllers/           AuthController, RegisterController, ReclamationController,
                                AgentController, CategorieController
app/Models/                     User (+ Client, Agent, Admin), Categorie, Reclamation,
                                Reponse, ChangementStatut
resources/views/                Vues Blade (layouts/app = gabarit commun, partials/ = morceaux réutilisés)
public/css/style.css            Styles        public/js/app.js   Comportement côté navigateur
database/migrations, seeders    Schéma et données de démonstration
tests/Feature                   Tests automatisés (Pest)
```

### Base de données

`users` contient l'identité commune (nom, prénom, email, mot de passe haché). Les tables `clients`, `agents` et `admins` sont des **profils** dont la clé primaire est `user_id` (clé étrangère vers `users`) : le rôle d'un utilisateur est la table dans laquelle il apparaît (spécialisation).

```
users 1──1 clients / agents / admins
categories 1──* reclamations *──1 clients
agents     1──* reclamations
reclamations 1──* reponses (écrites par un user)
reclamations 1──* changements_statut
```

## Sécurité

- Mots de passe hachés (bcrypt) ; messages de connexion identiques pour email ou mot de passe faux.
- Protection CSRF (`@csrf`) sur tous les formulaires ; échappement automatique des vues Blade (`{{ }}`) contre le XSS ; Eloquent (requêtes préparées) contre l'injection SQL.
- Régénération de la session à la connexion (fixation de session) et invalidation à la déconnexion.
- Limitation à 5 tentatives de connexion par minute (force brute).
- Contrôle d'accès par rôle (403) **et** par propriétaire : un client/agent ne peut agir que sur ses propres réclamations.
- Validation côté serveur de toutes les entrées ; la validation JavaScript n'est qu'un confort.
