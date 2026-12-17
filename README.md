# `data-solution-n3` (`solution-imitation-n3`)

Data-Hub officiel de la solution de référence du formateur pour le **Palier N3 — Professionnaliser** (`sprint-00/` à `sprint-06/`), partagé avec les apprenants et les agents N3 (`lead-dev-codefirst-n3`, `architecte-pedagogique-n3`, `scenariste-tutoriels-n3`, `editeur-publication-n3`).

- **Dépôt distant :** `https://github.com/labs-web/solution-imitation-n3.git`
- **Contenu :** `sprint-00/` à `sprint-06/` (snapshots autonomes par session de formation).

---

## Progression par Sprint (*Fonctionnalités*, *Stack technique*, *Architecture*)

### Sprint 00 — Initialisation & Environnement
- **Fonctionnalités :** Page technique de démarrage (*Hello World*) vérifiant la version de PHP, la version de Laravel et la disponibilité de la connexion locale.
- **Stack technique :** PHP 8.3+ (8.5 en local), Laravel 13, Blade, Tailwind CSS v4, Vite, PHPUnit 12.
- **Architecture :** Route web (`routes/web.php`) → Contrôleur simple (`HelloWorldController`) → Vue Blade (`hello.blade.php`).

### Sprint 01 — Consultation Publique du Blog
- **Fonctionnalités :** Page d'accueil affichant la liste paginée des articles publiés et page de détail d'un article (avec gestion de l'erreur 404).
- **Stack technique :** + MySQL 8.0, Eloquent ORM, Preline UI.
- **Architecture :** Architecture **MVC + Couche Service** (Routes → Contrôleurs minces `HomeController`, `ArticleController` → Service métier `ArticleService` → Modèle Eloquent `Article` → Vues Blade).

### Sprint 02 — Classement par Catégories
- **Fonctionnalités :** Navigation par catégories et filtrage dynamique des articles publiés selon leur catégorie.
- **Stack technique :** Idem Sprint 01.
- **Architecture :** Extension **MVC + Couche Service** (`CategoryService`, modèle `Category`, relation Eloquent `Article` ↔ `Category`).

### Sprint 03 — Espace Lauréats & Étiquettes
- **Fonctionnalités :** Inscription, connexion et profil des lauréats, publication/modification d'articles et association d'étiquettes (tags).
- **Stack technique :** + Alpine.js, authentification Laravel.
- **Architecture :** + Form Requests, Services dédiés (`UserService`, `TagService`), contrôleurs (`AuthController`, `ProfileController`, `LaureateController`) et relation Many-to-Many (`article_tag`).

### Sprint 04 — Cycle Éditorial & Métriques
- **Fonctionnalités :** Workflow de publication des articles (brouillon, en validation, publié, archivé) et suivi du nombre de vues.
- **Stack technique :** + PHP Enums (`ArticleStatus`).
- **Architecture :** + Machine à états métier dans `ArticleStateService` et champs éditoriaux sur `articles`.

### Sprint 05 — API REST & Jetons d'Accès
- **Fonctionnalités :** Endpoints API REST versionnés (`/api/v1`) avec authentification par jeton pour consulter/créer des articles et administrer les catégories.
- **Stack technique :** + Laravel Sanctum (`^4.0`), API Resources JSON.
- **Architecture :** + Couche API découplée (`routes/api.php`, `Api\V1\ArticleApiController`, `AuthTokenController`, `CategoryApiController`, `TokenService`, table `personal_access_tokens`).

### Sprint 06 — Contrôle d'Accès par Rôles (RBAC)
- **Fonctionnalités :** Séparation et restriction des droits d'administration selon le rôle de l'utilisateur (`admin`, `moderator`, etc.).
- **Stack technique :** + Middlewares et Policies natifs Laravel, Enum `UserRole`.
- **Architecture :** + Couche d'autorisation (`middleware('role:...')`, Policies) appliquée aux routes et ressources d'administration.
