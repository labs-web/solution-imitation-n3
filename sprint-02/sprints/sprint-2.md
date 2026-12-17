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
- **T2.1 — Itération 2 Design Thinking : Maquettes S2 & Test Prototype (4h) :** Tracer le User Flow et spécifier `maquettes-sprint-2.md`, prototyper `sprint-2-accueil.html` et `admin/categories.html`, et tester la maquette S2 avec les utilisateurs (`design-thinking/test-prototype-sprint-2.md`).
- **T2.2 — Conception UML Classes & ADR-02 (4h) :** Rédiger `uml-classes-iteration-2.md` et `adr-02-categories-filtrage.md`.
- **T2.3 — Persistance MySQL `categories` + FK `articles` (6h) :** Migrations `create_categories_table` et `add_category_id_to_articles_table`, modèles `Category`/`Article`, factories et seeders.
- **T2.4 — Services Métier (`CategoryService`, `ArticleService`) (6h) :** Top 3 carrousel, filtrage par slug, CRUD catégories et garde métier `DomainException`.
- **T2.5 — FormRequests & Contrôleurs (`HomeController`, `Admin\CategoryController`) (6h) :** Validation nom/couleur, routes `/admin/categories`.
- **T2.6 — Vues Blade Preline UI (8h) :** Carrousel `home.blade.php`, barre de filtres, badges colorés et vues `admin/categories/*`.
- **T2.7 — Suite de Tests TDD PHPUnit (6h) :** `CategoryServiceTest`, `ArticleServiceTest`, `HomeFilteringTest`, `AdminCategoryCrudTest`.
- **T2.8 — DoD, Sprint Review 2 (test application), Refinement S3 & Rétrospective 2 (4h) :** `rapport-dod-sprint-2.md`, `pv-review-2.md`, `test-utilisateur-sprint-2.md`, `backlog-refinement-s3.md` (INVEST/DoR sans maquette S3) et `retrospective-2.md`.

## 4. Definition of Done (DoD) du Sprint 2
- Maquettes Sprint 2 testées et validées avec les utilisateurs au début du Sprint 2 (`test-prototype-sprint-2.md`).
- Zéro requête Eloquent dans `HomeController` et `Admin\CategoryController` (architecture MVC + Couche Service stricte).
- Contrainte `restrictOnDelete` active en MySQL et message d'erreur clair dans `/admin/categories`.
- `npm run build` et `php artisan test` passent à 100% sur MySQL de test (`27 passed`).
- Sprint Review 2 (test application), `backlog-refinement-s3.md` et `retrospective-2.md` validés.
