# Rétrospective de Sprint 4 : Cycle Éditorial & Statistiques

## 1. Fiche d'Identification de la Cérémonie
- **Sprint évalué :** Sprint 4 — Cycle Éditorial, Middlewares & Statistiques
- **Date :** 2026-12-09
- **Participants :** Scrum Master, Lead Tech et Équipe de Développement
- **Cadre :** Inspection constructive orientée amélioration continue.

## 2. Bilan Réflexif (Les 4 Piliers)
- **Ce qui a bien fonctionné :**
  - L'Enum `ArticleStatus` et `ArticleStateService` ont rendu les règles de transition claires et faciles à tester (`5` tests unitaires).
  - Les comptes de démonstration documentés dans `src/README.md` facilitent la prise en main immédiate.
- **Ce qui a ralenti ou posé problème :**
  - Passage de la publication directe (`is_published`) au cycle `draft -> review -> published` nécessitant d'adapter les anciens tests S3.
- **Ce qu'on a appris :**
  - Synchroniser `is_published` avec `status === published` évite de casser les requêtes de consultation existantes.
- **Opportunités d'amélioration :**
  - Installer et vérifier `laravel/sanctum` dès le début du Sprint 5 avant d'écrire les contrôleurs API.

## 3. Plan d'Actions d'Amélioration Continue (Pour le Sprint 5)
- **Action 1 — Contrats API JSON propres (`JsonResource`) :**
  - **Responsable :** Lead Tech.
  - **Critère de mesure :** Aucun champ sensible (`password`, `remember_token`) exposé dans `/api/v1/*`.
- **Action 2 — Tests Feature API (`401` / `200` / `422`) :**
  - **Responsable :** Équipe de Développement.
  - **Critère de mesure :** 100% des endpoints Sanctum testés avec `Sanctum::actingAs()` et requêtes anonymes `401`.

## 4. Règles d'Équipe Actées
- Toute nouvelle fonctionnalité livrée dispose de données de test prêtes dans `DatabaseSeeder` et documentées dans `src/README.md`.
