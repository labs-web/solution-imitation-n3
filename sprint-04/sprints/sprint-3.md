# Feuille d'Engagement : Sprint 3 — Auth, Profil, Annuaire & Articles avec Tags

## 1. Fiche d'Identification du Sprint 3
- **Sprint :** Sprint 3 — Auth, Profil Lauréat, Annuaire & Articles avec Tags Many-to-Many
- **Timebox :** 10 jours ouvrés (80 heures indicatives)
- **Sprint Goal :** Permettre aux lauréats de s'authentifier, d'éditer leur profil, de gérer leurs propres articles avec tags (`sync()` + `ArticlePolicy`), protéger `/admin/categories` par `auth` et ouvrir l'annuaire public `/laureats`.
- **Équipe & Rôles :** Product Owner, Scrum Master, Équipe de Développement Laravel 13.
- **Capacité engagée :** 11 Story Points (`US-04` : 3 pts, `US-05` : 5 pts, `US-09` : 3 pts).

## 2. User Stories Sélectionnées (Sprint Backlog)
- **US-04 — Authentification et profil lauréat (3 Story Points) :**
  - Inscription, connexion/déconnexion CSRF + Bcrypt, protection `auth` sur `/admin/categories` et édition du profil (`promotion`, `bio`, `linkedin_url`, `github_url`).
- **US-05 — Rédaction d'articles avec tags Many-to-Many (5 Story Points) :**
  - Tables `tags` et `article_tag`, CRUD sous `/dashboard/articles` avec sélection multi-tags (`sync()`), case `is_published` et autorisation `ArticlePolicy` (`403`).
- **US-09 — Fiche publique et annuaire des lauréats (3 Story Points) :**
  - Pages `/laureats` (avec compteur d'articles publiés) et `/laureats/{id}`.

## 3. Découpage en Tâches Techniques
- **T3.1 — UML Classes (`uml-classes.md`, `uml-contexte-usecases.md`) (4h) :** Mettre à jour `uml-classes.md` et `uml-contexte-usecases.md` *(l'architecture reste MVC + Couche Service de l'ADR-01, sans nouvel ADR)*.
- **T3.2 — Migrations, Modèles `Tag`/`User`/`Article` & Seeders (6h) :** Champs profil sur `users`, `user_id` sur `articles`, `tags`, `article_tag`.
- **T3.3 — Services & Policies (`UserService`, `TagService`, `ArticleService`, `ArticlePolicy`) (6h) :** Auth/profil, annuaire, CRUD articles avec `sync()` et règle propriétaire.
- **T3.4 — FormRequests, Contrôleurs & Routes (6h) :** `AuthController`, `ProfileController`, `LaureateController`, `Dashboard\ArticleController` et middleware `auth` sur `/admin/categories`.
- **T3.5 — Vues Blade Preline UI (8h) :** Auth, profil, annuaire `/laureats`, espace `/dashboard/articles` et tags sur `/` et `/articles/{id}`.
- **T3.6 — Suite TDD PHPUnit (6h) :** `UserServiceTest`, `ArticleServiceTest`, `AuthAndProfileTest`, `LaureateDirectoryTest`, `ArticleAuthorCrudTest`, `AdminCategoryCrudTest`.
- **T3.7 — Piste Discovery S4 (4h) :** `backlog-refinement-s4.md`, `maquettes-sprint-4.md` et prototypes HTML S4.
- **T3.8 — DoD, Design Thinking, Review 3 & Rétro 3 (4h) :** `rapport-dod-sprint-3.md`, `docs/design-thinking/test-*.md`, `pv-review-3.md`, `retrospective-3.md`.

## 4. Definition of Done (DoD) du Sprint 3
- Zéro requête Eloquent dans les contrôleurs ; validation 100% via `FormRequest`.
- Protection `auth` sur `/admin/categories`, `/dashboard/*`, `/profile`, et blocage HTTP `403` via `ArticlePolicy`.
- `npm run build` et `php artisan test` passent à 100% sur MySQL de test.
