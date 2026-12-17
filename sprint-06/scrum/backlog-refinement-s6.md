# Affinement du Backlog : Préparation du Sprint 6

Ce document prépare la User Story finale d'administration du **Sprint 6** à partir du [Product Backlog](./product-backlog-iteration-6.md).

## 1. Objectif du Sprint 6 Visé
Sécuriser l'ensemble des espaces d'administration et de modération avec un **RBAC 100 % Laravel natif** (Enum `UserRole`, `Gate` et middleware `role` pour `admin`, `moderator`, `laureate`, `student`) en discipline TDD stricte (`403` vs `200`).

## 2. User Story Raffinée (Critères INVEST & DoR)

### US-08 — Modération et contrôle d'accès RBAC natif (5 Story Points)
- **Énoncé :** En tant que Karim, je souhaite gérer les rôles utilisateurs (`UserRole`) afin de réserver la modération et les catégories aux comptes autorisés, sans complexité externe.
- **Critères d'acceptation :**
  - Colonne `users.role` castée via `App\Enums\UserRole` (`admin`, `moderator`, `laureate`, `student`) sans paquet tiers.
  - Seul un compte ayant le rôle `admin` ou `moderator` accède à `/admin/moderation`, `/admin/categories` et `/api/v1/admin/categories` (HTTP `403` sinon).
  - Interface `/admin/users` réservée au rôle `admin` pour attribuer ou modifier le rôle d'un utilisateur, avec blocage de l'auto-rétrogradation.
  - Directives Blade `@can(...)` dans la barre de navigation et page d'erreur `403` dédiée.
- **Prérequis :** Migration `add_role_to_users_table`, `DatabaseSeeder` enrichi, middleware `EnsureUserHasRole` (`role`) et Gates dans `AppServiceProvider`.

## 3. Checklist Definition of Ready (DoR)
- `5` Story Points prêts pour le Sprint Planning 6 (plus `US-12` partage léger `2` pts).
- Maquette S6 spécifiée dans [maquettes-sprint-6.md](../docs/conception/maquettes-sprint-6.md).
- Point d'attention : mettre à jour `AdminCategoryCrudTest`, `AdminCategoryApiTest` et `ModerationWorkflowTest` avec les rôles `admin` / `moderator` et tester les refus `403` pour `student` et `laureate`.
