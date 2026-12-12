# Spécification UX & Maquettes : Sprint 5 (Recherche SPA Alpine.js & Jetons API)

Ce document prépare les écrans du **Sprint 5** selon [l'UI Kit](./ui-kit.md) et [backlog-refinement-s5.md](../../scrum/backlog-refinement-s5.md).

## 1. User Flow : Recherche SPA via `/api/v1/articles`

```mermaid
sequenceDiagram
    participant U as Visiteur (Youssef)
    participant A as Alpine.js (Navigateur)
    participant API as GET /api/v1/articles
    U->>A: Saisit mot-clé ou clique catégorie
    A->>API: fetch('/api/v1/articles?q=...')
    API-->>A: JSON ArticleResource paginé
    A-->>U: Met à jour la grille sans recharger
```

## 2. Spécification des Écrans & Maquettes HTML Sprint 5

### Écran 1 : Recherche & Filtrage SPA (`sprint-5-recherche-spa.html`)
- **Maquette HTML interactive :** [maquettes/sprint-5-recherche-spa.html](./maquettes/sprint-5-recherche-spa.html).
- **Contrôles :** Champ de recherche texte en direct, badges catégories et compteur de résultats mis à jour instantanément.

### Écran 2 : Gestion des Jetons API Sanctum (`admin/api-tokens.html`)
- **Maquette HTML interactive :** [maquettes/admin/api-tokens.html](./maquettes/admin/api-tokens.html).
- **Actions :** Création d'un jeton nommé avec affichage unique du secret (`plainTextToken`) et révocation d'un jeton actif.
