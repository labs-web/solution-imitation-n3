# Sprint 1 — Création de la Page d'Accueil sous Laravel

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** S1
- **Titre :** Création de la Page d'Accueil sous Laravel
- **Niveau d'encadrement :** Découvrir (Imiter) *(niveaux possibles : Découvrir (Imiter), Prototype (Adapter), Réalisation)*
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

Chaque bloc de travail correspond à une **Issue GitHub**, fermée automatiquement par son **commit** dédié (`Closes #<numéro>`) pendant la réalisation de la session.

- **Issue #1 — Planifier le Sprint 1 et publier les Issues (`T.352.131`) :**
  - **Travail :** Découper `US-01` en tâches techniques, rédiger `sprints/sprint-1.md` et créer les Issues GitHub du dépôt.
  - **Commit :** `docs(scrum): planifier sprint 1 et publier les issues US-01 (Closes #1)`
- **Issue #2 — Architecture MVC + Couche Service et ADR-01 (`T.312.111`, `T.312.112`) :**
  - **Travail :** Comprendre les responsabilités et MVC, puis rédiger la fiche `ADR-01` (`docs/architecture/adr-01-consultation-article.md`) justifiant l'architecture **MVC + Couche Service**.
  - **Commit :** `docs(architecture): documenter architecture MVC + Service et ADR-01 (Closes #2)`
- **Issue #3 — Modélisation Itération 1 : Contexte, Cas d'utilisation et Classes statiques (`T.311.212`, `T.311.213`, `T.311.214`) :**
  - **Travail :** Tracer le diagramme de contexte (`docs/analyse/uml-contexte-iteration-1.md`), les cas d'utilisation par Acteur et par Sprint (`docs/analyse/uml-cas-visiteur-iteration-1.md`, `docs/analyse/uml-cas-sprint-1-iteration-1.md`) et le diagramme de classes statique `Article` (`docs/conception/uml-classes-iteration-1.md`).
  - **Commit :** `docs(uml): modeliser contexte, cas d'utilisation et classes statiques iteration 1 (Closes #3)`
- **Issue #4 — Base de données MySQL, Modèle, Factory et Seeder (`T.321.121`, `T.321.122`, `T.321.123`) :**
  - **Travail :** Créer la migration `articles`, le modèle `Article`, `ArticleFactory` et `ArticleSeeder` sous MySQL.
  - **Commit :** `feat(db): creer migration, modele Article, factory et seeder (Closes #4)`
- **Issue #5 — Service métier `ArticleService` (`T.321.131`) :**
  - **Travail :** Créer `ArticleService` pour isoler les requêtes Eloquent de listing et de consultation d'article publié.
  - **Commit :** `feat(service): creer ArticleService pour lister et consulter les articles (Closes #5)`
- **Issue #6 — Contrôleurs minces, Routes, Vues Blade, 404 et Pagination (`T.321.132`, `T.321.133`, `T.321.134`, `T.321.135`, `T.321.136`) :**
  - **Travail :** Développer `HomeController`, `ArticleController`, les routes nommées, `favicon.svg`, le layout `app.blade.php`, `home.blade.php` (puis pagination), `articles/show.blade.php` et `errors/404.blade.php`.
  - **Commit :** `feat(web): ajouter HomeController, ArticleController, vues Blade, 404 et pagination (Closes #6)`
- **Issue #7 — Tests automatisés PHPUnit (`T.331.121`, `T.331.122`, `T.331.123`) :**
  - **Travail :** Configurer `RefreshDatabase` sur la base de test et écrire `ArticleServiceTest` et `ArticleConsultationTest`.
  - **Commit :** `test(phpunit): ajouter tests unitaires et feature pour US-01 (Closes #7)`
- **Issue #8 — Itération Design Thinking Sprint 2 : maquettes et test prototype (`T.311.131`, `T.311.132`, `T.311.133`) :**
  - **Travail :** Spécifier les écrans Sprint 2 (`docs/conception/maquettes-sprint-2.md`), prototyper les maquettes HTML (`sprint-2-accueil.html`, `admin/categories.html`) et tester la maquette avec les utilisateurs (`design-thinking/test-prototype-sprint-2.md`).
  - **Commit :** `docs(design-thinking): concevoir et tester la maquette sprint 2 avec utilisateurs (Closes #8)`
- **Issue #9 — Contrôle DoD, Sprint Review 1 (test application), Refinement S2 et Rétrospective 1 (`T.352.141`, `T.352.142`, `T.352.143`) :**
  - **Travail :** Vérifier la DoD (`docs/qualite/rapport-dod-sprint-1.md`), animer la Sprint Review 1 avec test de l'application par les utilisateurs (`sprints/pv-review-1.md`, `design-thinking/test-utilisateur-sprint-1.md`), préparer `scrum/backlog-refinement-s2.md` et animer `sprints/retrospective-1.md`.
  - **Commit :** `docs(scrum): verifier DoD, animer review 1, raffiner sprint 2 et cloturer sprint 1 (Closes #9)`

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
