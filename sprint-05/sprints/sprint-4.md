# Feuille d'Engagement : Sprint 4 — Cycle Éditorial, Middlewares & Statistiques

## 1. Fiche d'Identification du Sprint 4
- **Sprint :** Sprint 4 — Cycle Éditorial (Machine à États), Middlewares & Statistiques
- **Timebox :** 10 jours ouvrés (80 heures indicatives)
- **Sprint Goal :** Remplacer la publication directe par une machine à états éditoriale (`draft -> review -> published -> archived`), ajouter le middleware `active.profile` sur `/admin/moderation`, consolider le temps de lecture et suivre les vues auteur.
- **Équipe & Rôles :** Product Owner, Scrum Master, Équipe de Développement Laravel 13.
- **Capacité engagée :** 8 Story Points (`US-06` : 5 pts, `US-10` : 1 pt, `US-13` : 2 pts).

## 2. User Stories Sélectionnées (Sprint Backlog)
- **US-06 — Cycle éditorial et machine à états (5 Story Points) :**
  - Enum `ArticleStatus`, `ArticleStateService`, motif de renvoi obligatoire, file `/admin/moderation` protégée par middleware `active.profile`, boutons *Soumettre à relecture*, *Archiver*, *Réouvrir en brouillon*.
- **US-10 — Consolidation du temps de lecture (1 Story Point) :**
  - Recalcul automatique systématique à `200` mots par minute.
- **US-13 — Statistiques de vues auteur (2 Story Points) :**
  - Colonne `views_count` incrémentée à chaque consultation publique et cartes de statistiques dans `/dashboard/articles`.

## 3. Découpage en Tâches Techniques
- **T4.1 — UML États (`stateDiagram-v2`) & Classes (`uml-classes.md`) (4h) :** Rédiger `uml-etats-articles.md` et actualiser `uml-classes.md` *(l'architecture reste MVC + Couche Service de l'ADR-01, sans nouvel ADR)*.
- **T4.2 — Enum `ArticleStatus`, Migration & Seeders/Comptes de test (4h) :** Ajouter `status`, `rejection_reason`, `views_count`, comptes prêts dans `DatabaseSeeder` et `src/README.md`.
- **T4.3 — `ArticleStateService`, Middleware & Contrôleurs (8h) :** Machine à états, `EnsureActiveProfile`, `Admin\ModerationController`, actions d'état sur `Dashboard\ArticleController`.
- **T4.4 — Vues Blade Statistiques & Modération (6h) :** Cartes stats + boutons d'état sur `/dashboard/articles`, file `/admin/moderation` et vues sur `/articles/{id}`.
- **T4.5 — Suite TDD PHPUnit (6h) :** `ArticleStateServiceTest`, `ModerationWorkflowTest`, `ArticleViewsAndReadingTimeTest`.
- **T4.6 — Piste Discovery S5 (4h) :** `backlog-refinement-s5.md`, `maquettes-sprint-5.md` et prototypes HTML S5.
- **T4.7 — DoD, Design Thinking, Review 4 & Rétro 4 (4h) :** `rapport-dod-sprint-4.md`, `docs/design-thinking/test-*.md`, `pv-review-4.md`, `retrospective-4.md`.

## 4. Definition of Done (DoD) du Sprint 4
- Toute transition interdite dans `ArticleStateService` lève `\DomainException`.
- Le middleware `active.profile` protège `/admin/moderation`.
- `npm run build` et `php artisan test` passent à 100% sur MySQL de test.
