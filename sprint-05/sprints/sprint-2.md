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

## 3. Découpage en Issues & Messages de Commit (Alignement Autoformation)

Chaque bloc de travail correspond à une **Issue GitHub**, fermée automatiquement par son **commit** dédié (`Closes #<numéro>`) pendant la réalisation de la session.

- **Issue #1 — Planifier le Sprint 2, découper `US-02` / `US-03A` / `US-03B` et publier les Issues (`T.352.151`) :**
  - **Travail :** Relire `scrum/product-backlog-iteration-1.md` et `scrum/backlog-refinement-s2.md`, rédiger `sprints/sprint-2.md` et publier les 7 Issues du Sprint 2.
  - **Commit :** `docs(scrum): planifier sprint 2 et publier les issues US-02 et US-03 (Closes #1)`
- **Issue #2 — Itération 2 Design Thinking : User Flow, UI Kit, Maquettes HTML et Test Prototype (`T.311.131`, `T.311.132`, `T.311.133`) :**
  - **Travail :** Spécifier `docs/conception/maquettes-sprint-2.md`, prototyper `docs/conception/maquettes-iteration-2/sprint-2-accueil.html` et `docs/conception/maquettes-iteration-2/admin/categories.html`, et tester la maquette S2 avec les utilisateurs (`docs/design-thinking/test-prototype-sprint-2.md`).
  - **Commit :** `docs(design): concevoir et tester les maquettes HTML du sprint 2 (Closes #2)`
- **Issue #3 — Modélisation UML Itération 2 : Cas d'Utilisation par Acteur, Périmètre S2 et Diagramme de Classes (`T.311.221`, `T.311.222`, `T.311.223`) :**
  - **Travail :** Mettre à jour `uml-usecases-visiteur-iteration-2.md`, `uml-usecases-admin-iteration-2.md`, `uml-usecases-sprint-2-iteration-2.md` et `uml-classes-iteration-2.md`.
  - **Commit :** `docs(uml): modeliser cas d'utilisation et diagramme de classes iteration 2 (Closes #3)`
- **Issue #4 — Persistance MySQL `categories`, Clé Étrangère `articles` et Relations Eloquent (`T.321.141`, `T.321.142`) :**
  - **Travail :** Créer les migrations `create_categories_table` et `add_category_id_to_articles_table` (`restrictOnDelete`), configurer `Category` et `Article` (`hasMany`/`belongsTo`), factories et seeders.
  - **Commit :** `feat(db): ajouter table categories, cle etrangere articles et relations 1:N (Closes #4)`
- **Issue #5 — Services Métier, FormRequests, Contrôleurs et Vues Preline UI (`T.321.151`..`T.321.155`) :**
  - **Travail :** Développer `CategoryService` et `ArticleService` (carrousel, filtrage par slug, `DomainException`), `StoreCategoryRequest` / `UpdateCategoryRequest`, `Admin\CategoryController`, `HomeController`, `routes/web.php`, carrousel/filtres `home.blade.php`, `show.blade.php` et vues `admin/categories/*`.
  - **Commit :** `feat(web): ajouter carrousel accueil, filtrage par categorie et CRUD /admin/categories (Closes #5)`
- **Issue #6 — Suite de Tests PHPUnit sur `blog_laureats_s2_test` (`T.331.131`, `T.331.132`, `T.331.133`) :**
  - **Travail :** Configurer `.env.testing` sur `blog_laureats_s2_test` et valider `CategoryServiceTest`, `ArticleServiceTest`, `HomeFilteringTest` et `AdminCategoryCrudTest` (`27 passed`, `72 assertions`).
  - **Commit :** `test(phpunit): valider services, filtrage accueil et CRUD categories (Closes #6)`
- **Issue #7 — Contrôle DoD, Sprint Review 2 (test application), Refinement S3 et Rétrospective 2 (`T.352.161`, `T.352.162`, `T.352.163`) :**
  - **Travail :** Vérifier la DoD (`docs/qualite/rapport-dod-sprint-2.md`), animer la Sprint Review 2 avec test de l'application (`sprints/pv-review-2.md`, `docs/design-thinking/test-utilisateur-sprint-2.md`), préparer `scrum/backlog-refinement-s3.md` et animer `sprints/retrospective-2.md`.
  - **Commit :** `docs(scrum): verifier DoD, animer review 2, raffiner sprint 3 et cloturer sprint 2 (Closes #7)`

## 4. Definition of Done (DoD) du Sprint 2
- Maquettes Sprint 2 testées et validées avec les utilisateurs au début du Sprint 2 (`test-prototype-sprint-2.md`).
- Zéro requête Eloquent dans `HomeController` et `Admin\CategoryController` (architecture MVC + Couche Service stricte).
- Contrainte `restrictOnDelete` active en MySQL et message d'erreur clair dans `/admin/categories`.
- `npm run build` et `php artisan test` passent à 100% sur `blog_laureats_s2_test` (`27 passed`, `72 assertions`).
- Sprint Review 2 (test application), `backlog-refinement-s3.md` (sans maquette S3) et `retrospective-2.md` validés.
