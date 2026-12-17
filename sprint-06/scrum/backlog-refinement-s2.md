# Affinement du Backlog : Préparation du Sprint 2

Ce document prépare les User Stories du Sprint 2 à partir du [Product Backlog](./product-backlog-iteration-6.md).

## 1. Objectif du Sprint 2 Visé
Dynamiser la page d'accueil avec un carrousel des derniers articles, ajouter le filtrage par catégorie et fournir le CRUD complet des catégories.

## 2. User Stories Raffinées (Critères INVEST & DoR)

### US-02 — Carrousel et mise en avant sur l'accueil (3 Story Points)
- **Énoncé :** En tant que Youssef, je souhaite voir un carrousel des 3 derniers articles publiés sur l'accueil afin de repérer vite les nouveautés.
- **Critères d'acceptation :**
  - Le carrousel Preline UI affiche les 3 articles publiés les plus récents.
  - Chaque élément montre titre, badge de catégorie, auteur et lien de lecture.
  - Si moins de 3 articles existent, le carrousel s'adapte sans erreur.
- **Prérequis :** Table `articles` et `ArticleService` validés au Sprint 1.

### US-03A — Filtrage public des articles par catégorie (2 Story Points)
- **Énoncé :** En tant que Youssef, je souhaite filtrer les articles par catégorie sur l'accueil afin de cibler un sujet précis.
- **Critères d'acceptation :**
  - Des badges cliquables filtrent la grille d'articles sur `/` (avec option *Tous* et badge actif surligné).
  - Un état vide clair avec un bouton *Voir tous les articles* s'affiche si la catégorie est vide.
- **Prérequis :** Table `categories` liée par `category_id` sur `articles`.

### US-03B — CRUD Administration des Catégories `/admin/categories` (3 Story Points)
- **Énoncé :** En tant que Karim, je souhaite créer, modifier et supprimer des catégories dans `/admin/categories` afin d'organiser le blog.
- **Critères d'acceptation :**
  - Les routes suivent le préfixe `/admin/categories` (`admin.categories.*`).
  - La liste admin affiche le nom, le `slug`, la couleur et le compteur d'articles associés.
  - Le CRUD génère automatiquement un `slug` unique et valide le nom et la couleur via `FormRequest`.
  - La suppression d'une catégorie liée à des articles est bloquée (`restrictOnDelete` + alerte explicative).
- **Prérequis :** Schéma `categories` et maquette [admin/categories.html](../docs/conception/maquettes-iteration-2/admin/categories.html).

## 3. Checklist Definition of Ready (DoR)
- Critères d'acceptation testables rédigés et estimations validées.
- Maquettes S2 spécifiées dans [maquettes-sprint-2.md](../docs/conception/maquettes-sprint-2.md).
- Dépendances MySQL et services identifiées.
