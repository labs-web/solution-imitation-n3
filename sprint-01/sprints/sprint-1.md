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
- Planifier le Sprint 1, découper `US-01` et publier les tâches dans GitHub Issues.
- Modéliser le contexte et les cas d'utilisation du Blog (`US-01`), puis rédiger la fiche `ADR-01`.
- Créer la table `articles`, le modèle `Article`, `ArticleFactory` et `ArticleSeeder` sous MySQL.
- Développer `ArticleService`, les contrôleurs (`HomeController`, `ArticleController`) et les vues Blade (`home.blade.php`, `articles/show.blade.php`, `errors/404.blade.php`).
- Écrire les tests PHPUnit (`ArticleServiceTest` et `ArticleConsultationTest`), contrôler la DoD et clôturer le Sprint 1.

## 3. Travail à réaliser

### 3.1. Planification (`T.351.231`)

- Planifier le Sprint 1 et découper `US-01` en tâches techniques (Conception, Base de données, Back-end, Front-end, Tests, Clôture).
- Rédiger la fiche d'engagement `sprints/sprint-1.md`.
- Publier les tâches dans les Issues GitHub du dépôt.

### 3.2. Conception & Architecture (`T.311.212`, `T.312.112`)

- Modéliser le diagramme de contexte et les cas d'utilisation du Blog pour `US-01`.
- Rédiger la fiche d'architecture `ADR-01` (architecture 2 couches Contrôleur mince / Service et modèle de données).

### 3.3. Base de données et Application Web (`T.321.122`, `T.321.132`)

- Créer la migration `articles`, le modèle `Article`, la factory `ArticleFactory` et le seeder `ArticleSeeder` sous MySQL.
- Développer `ArticleService`, les contrôleurs (`HomeController`, `ArticleController`) et les vues Blade (`home.blade.php`, `articles/show.blade.php`, `errors/404.blade.php`).

### 3.4. Tests, Qualité & Clôture (`T.331.122`, `T.351.241`, `T.351.242`)

- Écrire et exécuter les tests PHPUnit `ArticleServiceTest` et `ArticleConsultationTest`.
- Contrôler la qualité et rédiger le rapport DoD du Sprint 1.
- Clôturer le Sprint 1 : préparer le Discovery du Sprint 2, animer la Sprint Review et la Rétrospective.

## 4. Productions attendues

### Documentation

- Fiche du Sprint 1 (`sprints/sprint-1.md`) et Issues GitHub de `US-01`
- Diagrammes UML (contexte et cas d'utilisation) et fiche `ADR-01`
- Rapport DoD du Sprint 1 et compte-rendu de clôture (Review, Rétrospective, Discovery S2)

### Application

- Migration `articles`, modèle `Article`, `ArticleFactory` et `ArticleSeeder`
- `ArticleService`, `HomeController`, `ArticleController` et vues Blade (`home.blade.php`, `articles/show.blade.php`, `errors/404.blade.php`)
- Tests automatisés PHPUnit (`ArticleServiceTest`, `ArticleConsultationTest`) au vert

## 5. Vérification du travail

À la fin de cette période, vérifier que :

- La page d'accueil affiche la liste des articles publiés.
- La page d'un article affiche son titre, son auteur, sa date et son contenu complet.
- Un article brouillon ou introuvable affiche une page d'erreur 404.
- Tous les tests automatiques (`ArticleServiceTest`, `ArticleConsultationTest`) passent au vert.

## 6. Bilan

- **Travail réalisé :**
- **Travail restant :**
- **Difficultés rencontrées :**
