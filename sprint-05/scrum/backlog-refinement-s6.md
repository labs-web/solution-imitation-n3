# Affinement du Backlog : Préparation du Sprint 6

Ce document prépare la User Story finale d'administration du **Sprint 6** à partir du [Product Backlog](./product-backlog-iteration-1.md).

## 1. Objectif du Sprint 6 Visé
Sécuriser l'ensemble des espaces d'administration et de modération avec **Spatie Laravel-Permission (RBAC)** (`admin`, `moderator`, `laureate`, `student`) en discipline TDD stricte (`403` vs `200`).

## 2. User Story Raffinée (Critères INVEST & DoR)

### US-08 — Modération et contrôle d'accès Spatie RBAC (5 Story Points)
- **Énoncé :** En tant que Karim, je souhaite gérer les rôles et permissions RBAC afin de réserver la modération et les catégories aux comptes autorisés.
- **Critères d'acceptation :**
  - Paquet `spatie/laravel-permission` installé avec les `4` rôles (`admin`, `moderator`, `laureate`, `student`) et permissions atomiques (`manage categories`, `moderate articles`, `write articles`, `manage users`).
  - Seul un compte ayant le rôle `admin` ou `moderator` accède à `/admin/moderation` et `/admin/categories` (HTTP `403` sinon).
  - Interface `/admin/users` réservée au rôle `admin` pour attribuer ou modifier le rôle d'un utilisateur.
  - Directives Blade `@role` / `@can` dans la barre de navigation.
- **Prérequis :** Table `roles` / `permissions`, `RoleAndPermissionSeeder`, middlewares Spatie (`role`, `permission`).

## 3. Checklist Definition of Ready (DoR)
- `5` Story Points prêts pour le Sprint Planning 6.
- Maquette S6 spécifiée dans [maquettes-sprint-6.md](../docs/conception/maquettes-sprint-6.md).
- Point d'attention : mettre à jour les tests `AdminCategoryCrudTest` et `ModerationWorkflowTest` avec les rôles Spatie (`assignRole('admin')` / `assignRole('moderator')`) et tester les refus `403` pour `student` et `laureate`.
