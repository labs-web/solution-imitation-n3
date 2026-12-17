# Affinement du Backlog : Préparation du Sprint 4

Ce document prépare les User Stories du **Sprint 4** à partir du [Product Backlog](./product-backlog-iteration-1.md).

## 1. Objectif du Sprint 4 Visé
Remplacer la publication directe (`is_published`) par une **machine à états éditoriale** (`draft -> review -> published -> archived`), ajouter un middleware HTTP et enrichir les statistiques de vues de l'auteur.

## 2. User Stories Raffinées (Critères INVEST & DoR)

### US-06 — Cycle éditorial et machine à états (5 Story Points)
- **Énoncé :** En tant que Sara, je souhaite enregistrer un brouillon puis le soumettre à relecture afin de publier après validation.
- **Critères d'acceptation :**
  - Enum PHP 8.1+ `App\Enums\ArticleStatus` (`draft`, `review`, `published`, `archived`).
  - Classe `ArticleStateService` qui contrôle chaque transition autorisée (`draft -> review`, `review -> published` ou `review -> draft`, `published -> archived`).
  - Motif de renvoi obligatoire si un modérateur renvoie un article de `review` vers `draft`.
  - Middleware HTTP vérifiant le profil actif avant accès à l'espace modération `/admin/moderation`.
- **Prérequis :** Table `articles` étendue avec colonne `status` (indexée) et `rejection_reason` (nullable).

### US-10 — Consolidation du temps de lecture (1 Story Point)
- **Énoncé :** En tant que Youssef, je souhaite voir le temps de lecture fiable à `200` mots par minute sur chaque carte et fiche article.
- **Critères d'acceptation :**
  - Recalcul automatique systématique à la création, à la mise à jour et au changement de statut.

### US-13 — Statistiques de vues auteur (2 Story Points)
- **Énoncé :** En tant que Sara, je souhaite suivre le nombre de vues de mes articles dans mon tableau de bord afin de mesurer leur impact.
- **Critères d'acceptation :**
  - Colonne `views_count` incrémentée à chaque lecture publique d'un article publié.
  - Affichage du compteur dans `/dashboard/articles` et total des vues de l'auteur.

## 3. Checklist Definition of Ready (DoR)
- `8` Story Points prêts pour le Sprint Planning 4.
- Maquettes S4 spécifiées dans [maquettes-sprint-4.md](../docs/conception/maquettes-sprint-4.md).
- Transitions et règles de garde de la machine à états documentées avant implémentation.
