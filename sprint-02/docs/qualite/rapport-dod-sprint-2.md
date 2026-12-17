# Rapport de Conformité DoD : Sprint 2

- **Date de contrôle :** 2026-12-09
- **Périmètre évalué :** `US-02` (Carrousel 3 derniers articles), `US-03A` (Filtrage public par catégorie) et `US-03B` (CRUD Admin `/admin/categories`).

## 1. Critères Techniques & Qualité
- **Architecture MVC + Couche Service :** `HomeController` et `Admin\CategoryController` appellent uniquement `ArticleService` et `CategoryService` (zéro requête Eloquent directe dans les contrôleurs).
- **Persistance MySQL :** Migrations `create_categories_table` et `add_category_id_to_articles_table` exécutées sur `blog_laureats_s2` et `blog_laureats_s2_test` avec clé étrangère `restrictOnDelete()`.
- **Validation & Intégrité :** `StoreCategoryRequest`, `UpdateCategoryRequest` et garde métier `DomainException` dans `CategoryService::deleteCategory()`.
- **Compilation Frontend :** `npm run build` OK en `4.43s` (Tailwind CSS v4 + Preline UI + Alpine.js).
- **Tests Automatisés PHPUnit (`php artisan test`) :** `27 passed (72 assertions)` en `3.46s` :
  - `ArticleServiceTest` (`7` tests) et `CategoryServiceTest` (`5` tests)
  - `ExampleTest` (`1` test) et `HelloWorldTest` (`1` test)
  - `ArticleConsultationTest` (`4` tests), `HomeFilteringTest` (`3` tests) et `AdminCategoryCrudTest` (`6` tests)

## 2. Verdict DoD
- **Statut :** **Conforme à 100%** — Prêt pour la Sprint Review 2.
