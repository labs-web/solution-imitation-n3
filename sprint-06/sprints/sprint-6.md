# Feuille d'Engagement : Sprint 6 — Sécurité RBAC Native, Admin Users & Finitions

## 1. Fiche d'Identification du Sprint 6
- **Sprint :** Sprint 6 — Sécurité RBAC Native Laravel (`UserRole` + `Gate`), Admin Users & Partage
- **Timebox :** 10 jours ouvrés (80 heures indicatives)
- **Sprint Goal :** Protéger toutes les routes d'administration par rôles natifs (`admin`, `moderator`, `laureate`, `student`), fournir `/admin/users` et finaliser le partage léger (`US-12`).
- **Équipe & Rôles :** Product Owner, Scrum Master, Équipe de Développement Laravel 13.
- **Capacité engagée :** 7 Story Points (`US-08` : 5 pts, `US-12` : 2 pts).

## 2. User Stories Sélectionnées (Sprint Backlog)
- **US-08 — Modération et contrôle d'accès RBAC natif (5 Story Points) :**
  - Enum `UserRole`, colonne `users.role`, Gates (`manage-users`, `manage-categories`, `moderate-articles`), middleware `'role'` (`403`), vue `errors/403.blade.php` et page `/admin/users`.
- **US-12 — Boutons de partage rapide (2 Story Points) :**
  - Liens de partage LinkedIn et X sans script externe lourd sur la page de lecture d'article (`articles/show.blade.php`).

## 3. Découpage en Tâches Techniques
- **T6.1 — Backlog Itération 6, UML RBAC Natif & ADR-03 (3h) :** Mettre à jour `product-backlog-iteration-6.md`, `stack-technique.md`, rédiger `adr-03-rbac-centralise-natif.md` et `uml-rbac-natif.md`.
- **T6.2 — Enum `UserRole`, Migration & Seeders (3h) :** `app/Enums/UserRole.php`, migration `add_role_to_users_table.php`, `UserFactory` et `DatabaseSeeder`.
- **T6.3 — Gates, Middleware `role` & `Admin\UserController` (6h) :** `AppServiceProvider`, `EnsureUserHasRole`, `UserService::updateUserRole()`, `UpdateUserRoleRequest`, protection des routes `web.php` et `api.php`.
- **T6.4 — Vues Blade `/admin/users`, `errors/403`, Navbar & Partage `US-12` (5h) :** `admin/users/index.blade.php`, `errors/403.blade.php`, directives `@can` dans `layouts/app.blade.php` et partage LinkedIn/X.
- **T6.5 — Suite TDD PHPUnit RBAC (`403` / `200`) & Finitions (6h) :** `AdminUsersAndRbacTest`, `UserServiceTest` et mise à jour `AdminCategoryCrudTest`, `AdminCategoryApiTest`, `ModerationWorkflowTest`.
- **T6.6 — Préparation Recette Globale E2E (2h) :** Contrôle global des routes, comptes de démonstration dans `src/README.md` et optimisation.
- **T6.7 — Audit DoD, SUS Design Thinking, Review 6 & Rétro 6 (3h) :** `rapport-dod-sprint-6.md`, `docs/design-thinking/test-utilisateur-sprint-6.md`, `pv-review-6.md`, `retrospective-6.md`.

## 4. Definition of Done (DoD) du Sprint 6
- `student` et `laureate` reçoivent `HTTP 403` sur `/admin/categories`, `/api/v1/admin/categories`, `/admin/moderation` et `/admin/users`.
- Seul `admin` accède à `/admin/users` et ne peut pas modifier son propre rôle.
- `npm run build` et `php artisan test` passent à 100% sur MySQL de test.
