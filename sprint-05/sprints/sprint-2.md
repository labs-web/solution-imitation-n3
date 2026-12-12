# Feuille d'Engagement : Sprint 2 — Accueil Dynamique, Filtrage & Admin Catégories

## 1. Fiche d'Identification du Sprint 2
- **Sprint :** Sprint 2 — Accueil Dynamique, Filtrage & Admin Catégories
- **Timebox :** 10 jours ouvrés (80 heures indicatives)
- **Sprint Goal :** Dynamiser l'accueil avec un carrousel Preline UI des 3 derniers articles, ajouter le filtrage public par catégorie (`?category=`) et livrer le CRUD d'administration des catégories sous `/admin/categories`.
- **Équipe & Rôles :** Product Owner, Scrum Master, Équipe de Développement Laravel 13.
- **Capacité engagée :** 8 Story Points (`US-02` : 3 pts, `US-03A` : 2 pts, `US-03B` : 3 pts).

## 2. User Stories Sélectionnées (Sprint Backlog)
- **US-02 — Carrousel et mise en avant sur l'accueil (3 Story Points) :**
  - Carrousel Preline UI des 3 derniers articles publiés sur `/`, adapté aux petits écrans (`375px`).
- **US-03A — Filtrage public des articles par catégorie (2 Story Points) :**
  - Barre de filtres horizontale (*Tous* + catégories), badge actif surligné et état vide avec lien *Voir tous les articles*.
- **US-03B — CRUD Administration des Catégories `/admin/categories` (3 Story Points) :**
  - Routes `/admin/categories`, compteur d'articles associés, validation `FormRequest`, blocage de suppression (`restrictOnDelete` + `DomainException`).

## 3. Découpage en Tâches Techniques
- **T2.1 — Conception UML Classes & ADR-02 (4h) :** Rédiger `uml-classes.md`, mettre à jour `architecture-initiale.md` (`erDiagram`) et `adr-02-categories-filtrage.md`.
- **T2.2 — Persistance MySQL `categories` + FK `articles` (6h) :** Migrations `create_categories_table` et `add_category_id_to_articles_table`, modèles `Category`/`Article`, factories et seeders.
- **T2.3 — Services Métier (`CategoryService`, `ArticleService`) (6h) :** Top 3 carrousel, filtrage par slug, CRUD catégories et garde métier `DomainException`.
- **T2.4 — FormRequests & Contrôleurs (`HomeController`, `Admin\CategoryController`) (6h) :** Validation nom/couleur, routes `/admin/categories`.
- **T2.5 — Vues Blade Preline UI (8h) :** Carrousel `home.blade.php`, barre de filtres, badges colorés et vues `admin/categories/*`.
- **T2.6 — Suite de Tests TDD PHPUnit (6h) :** `CategoryServiceTest`, `ArticleServiceTest`, `HomeFilteringTest`, `AdminCategoryCrudTest`.
- **T2.7 — Piste Discovery S3 (4h) :** `backlog-refinement-s3.md`, `maquettes-sprint-3.md` et maquettes HTML S3.
- **T2.8 — DoD, Design Thinking, Review 2 & Rétro 2 (4h) :** Rapport DoD, fiches `design-thinking/test-*.md`, PV Review 2 et Rétrospective 2.

## 4. Definition of Done (DoD) du Sprint 2
- Zéro requête Eloquent dans `HomeController` et `Admin\CategoryController` (architecture 2 couches stricte).
- Contrainte `restrictOnDelete` active en MySQL et message d'erreur clair dans `/admin/categories`.
- `npm run build` et `php artisan test` passent à 100% sur MySQL de test.
- Fiches Design Thinking, Review Go/No-Go et Rétrospective validées.
