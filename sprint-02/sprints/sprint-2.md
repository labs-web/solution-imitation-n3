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

## 3. Découpage en Issues & Tâches Techniques (Alignement Autoformation)
- **Issue `#1` — Planifier le Sprint 2, découper `US-02` / `US-03A` / `US-03B` et préparer les issues Git (`UA.352.15` → `T.352.151`, 2h) :** `sprints/sprint-2.md`, `scrum/product-backlog.md`.
- **Issue `#2` — Itération 2 Design Thinking : User Flow, UI Kit, Maquettes HTML et Test Prototype (`UA.311.13` → `T.311.131`, `T.311.132`, `T.311.133`, 4h) :** `design-thinking/maquettes-sprint-2.md`, `design-thinking/prototype/sprint-2-accueil.html`, `design-thinking/prototype/admin/categories.html`, `design-thinking/test-prototype-sprint-2.md`.
- **Issue `#3` — Décision d'architecture `ADR-02` : Catégories, Slug, `restrictOnDelete` et Routage Admin (`UA.312.12` → `T.312.121`, 2h) :** `docs/architecture/adr-02-categories-filtrage.md`.
- **Issue `#4` — Modélisation UML Itération 2 : Cas d'Utilisation par Acteur, Périmètre S2 et Diagramme de Classes (`UA.311.22` → `T.311.221`, `T.311.222`, `T.311.223`, 4h) :** `docs/analyse/uml-usecases-visiteur-iteration-2.md`, `docs/analyse/uml-usecases-admin-iteration-2.md`, `docs/analyse/uml-usecases-sprint-2-iteration-2.md`, `docs/conception/uml-classes-iteration-2.md`.
- **Issue `#5` — Persistance MySQL `categories`, Clé Étrangère `articles` et Relations Eloquent (`UA.321.14` → `T.321.141`, `T.321.142`, 6h) :** Migrations `create_categories_table` et `add_category_id_to_articles_table`, modèles `Category`/`Article` (`hasMany`/`belongsTo`), factories et seeders.
- **Issue `#6` — Services Métier (`CategoryService`, `ArticleService`), FormRequests, Contrôleurs et Vues Preline UI (`UA.321.15` → `T.321.151`..`T.321.155`, 14h) :** Services avec `with`/`withCount`/`when`/`whereHas`/`limit`/`withQueryString` et `DomainException`, `StoreCategoryRequest`/`UpdateCategoryRequest`, `Admin\CategoryController`, `HomeController`, `routes/web.php`, carrousel et filtres `home.blade.php`, `show.blade.php` et `admin/categories/*`.
- **Issue `#7` — Suite de Tests PHPUnit sur `blog_laureats_s2_test` (`UA.331.13` → `T.331.131`, `T.331.132`, `T.331.133`, 6h) :** `.env.testing`, `CategoryServiceTest`, `ArticleServiceTest`, `HomeFilteringTest`, `AdminCategoryCrudTest` (`27 passed`, `72 assertions`).
- **Issue `#8` — Contrôle DoD, Sprint Review 2 (test application), Refinement S3 et Rétrospective 2 (`UA.352.16` → `T.352.161`, `T.352.162`, `T.352.163`, 4h) :** `docs/qualite/rapport-dod-sprint-2.md`, `sprints/pv-review-2.md`, `design-thinking/test-utilisateur-sprint-2.md`, `scrum/backlog-refinement-s3.md`, `sprints/retrospective-2.md`.

## 4. Definition of Done (DoD) du Sprint 2
- Maquettes Sprint 2 testées et validées avec les utilisateurs au début du Sprint 2 (`test-prototype-sprint-2.md`).
- Zéro requête Eloquent dans `HomeController` et `Admin\CategoryController` (architecture MVC + Couche Service stricte).
- Contrainte `restrictOnDelete` active en MySQL et message d'erreur clair dans `/admin/categories`.
- `npm run build` et `php artisan test` passent à 100% sur `blog_laureats_s2_test` (`27 passed`, `72 assertions`).
- Sprint Review 2 (test application), `backlog-refinement-s3.md` (sans maquette S3) et `retrospective-2.md` validés.
