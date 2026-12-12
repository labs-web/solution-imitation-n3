# Réalisation par Sprint : Blog des Lauréats (Palier N3)

Ce projet implémente l'application de référence **Blog des Lauréats**. Il utilise PHP 8.5, Laravel 13, MySQL 8.0, Tailwind CSS v4, Preline UI, Alpine.js, RBAC natif Laravel (`UserRole` + Gates), Laravel Sanctum et PHPUnit 12.

## Points d'Entrée du Projet
- **Application Laravel 13 & Guide Apprenant :** [src/README.md](./src/README.md)
- **Documentation d'Ingénierie :** [docs/README.md](./docs/README.md)
- **Product Backlog Scrum :** [scrum/product-backlog.md](./scrum/product-backlog.md)
- **Phase 04 :** Clôturée à `100 %` (Sprints 0 à 6 validés, `77` tests PHPUnit au vert, prête pour la Phase 05) — [docs/qualite/bilan-final-phase-4.md](./docs/qualite/bilan-final-phase-4.md)
- **Activation PHP 8.5 en session PowerShell :** [use-php85.ps1](./use-php85.ps1)

## Avancement Actuel
- **Sprint 0 :** Validé (Cadrage, Cartes d'empathie, Personas, Vision/POV, Backlog MoSCoW, UI Kit, Maquette interactive, Hello World Laravel 13, Review 0 GO).
- **Sprint 1 :** Validé (Architecture 2 couches `Contrôleur -> Service -> Eloquent`, table `articles` MySQL, accueil & lecture d'article, gestion 404, 11 tests PHPUnit au vert, Discovery S2, Review 1 GO).
- **Sprint 2 :** Validé (Carrousel Preline UI, filtrage `?category=`, CRUD `/admin/categories` avec `restrictOnDelete` et `CategoryService`, 27 tests PHPUnit au vert, Discovery S3, Review 2 GO).
- **Sprint 3 :** Validé (Auth native, profil lauréat, annuaire `/laureats`, `/dashboard/articles` avec tags N-N + `ArticlePolicy`, protection `auth` sur `/admin/categories`, 45 tests PHPUnit au vert, Discovery S4, Review 3 GO).
- **Sprint 4 :** Validé (Enum `ArticleStatus`, `ArticleStateService`, middleware `active.profile` sur `/admin/moderation`, stats vues auteur, comptes de test dans `src/README.md`, 57 tests PHPUnit au vert, Discovery S5, Review 4 GO).
- **Sprint 5 :** Validé (Sanctum API `/api/v1/*` + `statefulApi()`, `ArticleResource`/`CategoryResource`, `/dashboard/tokens`, 2 SPA Alpine.js modulaires `/` et `/admin/categories`, 70 tests PHPUnit au vert, Discovery S6, Review 5 GO).
- **Sprint 6 :** Validé & clôturé (RBAC 100 % natif sans Spatie : `UserRole` Enum, Gates, middleware `role`, `/admin/users`, `errors/403`, partage `US-12`, test E2E `EndToEndJourneyTest`, caches Artisan, `77` tests PHPUnit au vert, Review 6 GO, Bilan Final Phase 04).
