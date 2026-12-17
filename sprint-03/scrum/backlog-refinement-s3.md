# Affinement du Backlog : Préparation du Sprint 3

Ce document prépare les User Stories candidates du **Sprint 3** à partir du [Product Backlog](./product-backlog-iteration-1.md).

## 1. Objectif du Sprint 3 Visé
Permettre aux lauréats de s'authentifier, de gérer leur profil, de rédiger des articles avec tags (Many-to-Many) sous protection `ArticlePolicy`, et d'ouvrir l'annuaire public des lauréats.

## 2. User Stories Raffinées (Critères INVEST & DoR)

### US-04 — Authentification et profil lauréat (3 Story Points)
- **Énoncé :** En tant que Sara, je souhaite me connecter et éditer mon profil afin de contribuer sur le blog.
- **Critères d'acceptation :**
  - Inscription, connexion et déconnexion protégées par CSRF et hachage Bcrypt.
  - Édition du profil lauréat (`bio`, `promotion`, `linkedin_url`, `github_url`) via `FormRequest`.
  - Protection des routes d'écriture (auteur + `/admin/categories`) par middleware `auth`.
- **Prérequis :** Table `users` étendue (profil lauréat) et `UserService`.

### US-05 — Rédaction d'articles avec tags Many-to-Many (5 Story Points)
- **Énoncé :** En tant que Sara, je souhaite créer et modifier mes articles avec des tags afin de les classer.
- **Critères d'acceptation :**
  - Table `tags` et table pivot `article_tag` (`belongsToMany` + `sync()`).
  - Formulaire de création et d'édition validé par `StoreArticleRequest` et `UpdateArticleRequest`.
  - Un lauréat ne peut modifier ou supprimer que ses propres articles (`ArticlePolicy` -> HTTP `403` sinon).
- **Prérequis :** Schémas `tags`, `article_tag`, clé étrangère `user_id` sur `articles`, `ArticlePolicy`.

### US-09 — Fiche publique et annuaire des lauréats (3 Story Points)
- **Énoncé :** En tant que Youssef, je souhaite voir l'annuaire des lauréats afin de consulter leurs parcours.
- **Critères d'acceptation :**
  - Page `/laureats` listant les lauréats avec promotion et nombre d'articles publiés.
  - Fiche `/laureats/{id}` avec bio, liens LinkedIn/GitHub et liste des articles de l'auteur.
- **Prérequis :** Champs profil sur `users` et relation `articles()` sur `User`.

## 3. Checklist Definition of Ready (DoR)
- Critères d'acceptation testables validés et estimations vérifiées (`11` Story Points au total).
- Maquettes S3 spécifiées dans [maquettes-sprint-3.md](../docs/conception/maquettes-sprint-3.md).
- Point d'attention pour S3 : ajouter une section d'authentification propre sans installer de starter kit lourd, et protéger `/admin/categories` par `auth`.
