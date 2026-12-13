# Sprint 1 — Création de la Page d'Accueil sous Laravel

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** S1
- **Titre :** Création de la Page d'Accueil sous Laravel
- **Durée prévue :** 10 jours ouvrés
- **Date de début :**
- **Date de fin :**

## 2. Objectif

Permettre aux lecteurs de voir la liste des articles publiés sur la page d'accueil et de lire un article complet.

User Story sélectionnée (**US-01 — Lire un article, Epic 1, 2 pts**) :
- *En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.*

Le travail consiste à :
- Dessiner le contexte et les cas d'utilisation de `US-01`.
- Choisir l'architecture en 2 couches (Contrôleur et Service) et décrire la table `articles`.
- Créer la base de données MySQL avec Eloquent, Factory et Seeder.
- Développer `ArticleService`, les contrôleurs, les vues Blade et la page 404.
- Écrire les tests automatiques PHPUnit et vérifier l'ergonomie.

## 3. Travail à réaliser

### 3.1. Planification et Issues GitHub

- Découper `US-01` en tâches techniques.
- Publier les tâches dans les Issues GitHub du dépôt.

### 3.2. Conception et Architecture

- Dessiner le diagramme de contexte et les cas d'utilisation en Mermaid.
- Rédiger l'ADR-01 (architecture en 2 couches : Contrôleur ➔ Service ➔ Eloquent).
- Modéliser la table `articles` (`erDiagram`) et le trajet HTTP 200 / 404 (`sequenceDiagram`).

### 3.3. Base de données MySQL

- Créer la migration `create_articles_table`.
- Configurer le modèle `Article` (`#[Fillable]` et `casts`).
- Créer `ArticleFactory` et `ArticleSeeder` et remplir la base.

### 3.4. Application Laravel (Back-end et Front-end)

- Créer `ArticleService` pour récupérer les articles publiés.
- Créer `HomeController` et `ArticleController` sans requête SQL directe.
- Déclarer les routes publiques dans `routes/web.php`.
- Créer le layout `layouts/app.blade.php` et les vues `home.blade.php`, `articles/show.blade.php` et `errors/404.blade.php`.

### 3.5. Tests, Ergonomie et Bilan

- Écrire `ArticleServiceTest` et `ArticleConsultationTest` avec `RefreshDatabase`.
- Mener les tests d'utilisabilité sur les pages publiques.
- Rédiger le rapport de vérification (`rapport-dod-sprint-1.md`) et préparer le Sprint 2.

## 4. Productions attendues

### Documentation

- `sprints/sprint-1.md`
- `docs/conception/contexte-cas-utilisation.md`
- `docs/architecture/adr-01-architecture-couches.md`
- `docs/architecture/schema-donnees.md`
- `docs/recette/tests-utilisabilite.md`
- `docs/qualite/rapport-dod-sprint-1.md`
- `scrum/backlog-refinement-s2.md`

### Application

- `src/database/migrations/2026_12_09_160000_create_articles_table.php`
- `src/app/Models/Article.php`
- `src/database/factories/ArticleFactory.php`
- `src/database/seeders/ArticleSeeder.php`
- `src/app/Services/ArticleService.php`
- `src/app/Http/Controllers/HomeController.php`
- `src/app/Http/Controllers/ArticleController.php`
- `src/routes/web.php`
- `src/resources/views/layouts/app.blade.php`
- `src/resources/views/home.blade.php`
- `src/resources/views/articles/show.blade.php`
- `src/resources/views/errors/404.blade.php`
- `src/tests/Unit/ArticleServiceTest.php`
- `src/tests/Feature/ArticleConsultationTest.php`

## 5. Vérification du travail

À la fin de cette période, vérifier que :

- Les contrôleurs délèguent les requêtes à `ArticleService`.
- La base MySQL est migrée et peuplée sans erreur.
- La page d'accueil et la page d'un article s'affichent sans erreur.
- Un article brouillon ou introuvable retourne la page `errors/404.blade.php` avec statut 404.
- Tous les tests PHPUnit passent au vert.

## 6. Bilan

- **Travail réalisé :**
- **Travail restant :**
- **Difficultés rencontrées :**
