# ADR-02 : Catégories, Intégrité Référentielle et Routage `/admin/categories`

- **Statut :** Accepté (2026-12-09 — Sprint 2)
- **Contexte :** Le Sprint 2 introduit le filtrage public par catégorie (`US-03A`) et le CRUD d'administration des catégories (`US-03B`), en plus du carrousel des derniers articles (`US-02`).
- **Problème :** Comment éviter les suppressions destructrices de catégories liées à des articles et isoler les routes d'administration tout en restant simple pour des débutants ?

## Décision Retenue
1. **Double protection contre la suppression liée :**
   - En base MySQL : clé étrangère `category_id` avec `restrictOnDelete()`.
   - En couche Service (`CategoryService::deleteCategory`) : vérification explicite `$category->articles()->exists()` qui lève `\DomainException`. Le contrôleur attrape cette exception et affiche une alerte claire en interface.
2. **Routage d'administration préfixé (`/admin/categories`) :**
   - Toutes les actions CRUD sont isolées dans `App\Http\Controllers\Admin\CategoryController` sous le préfixe `/admin/categories` (`admin.categories.*`), prêt pour les middlewares d'authentification (Sprint 3) et RBAC (Sprint 6).
3. **Filtrage public via query string (`/?category=slug`) :**
   - `HomeController` passe le paramètre `category` à `ArticleService::listPublishedArticles(9, $categorySlug)` avec `withQueryString()` pour conserver le filtre entre pages.
4. **Validation déclarative par `FormRequest` :**
   - `StoreCategoryRequest` et `UpdateCategoryRequest` valident le nom unique et la liste fermée des couleurs de l'UI Kit (`indigo`, `emerald`, `amber`, `sky`, `purple`).

## Conséquences
- **Positives :** Sécurité d'intégrité MySQL garantie, UX claire en cas d'erreur métier, séparation nette entre interface publique `/` et espace admin `/admin/categories`.
- **Temporaires :** Avant l'ajout de l'authentification au Sprint 3 (`US-04`), `/admin/categories` reste accessible sans connexion pour la démonstration du Sprint 2.
