# Spécification UX & Maquettes : Sprint 6 (Administration & RBAC)

Ce document prépare l'écran d'administration des rôles du **Sprint 6** selon [l'UI Kit](./ui-kit.md) et [backlog-refinement-s6.md](../../scrum/backlog-refinement-s6.md).

## 1. Matrice RBAC Visée

```mermaid
flowchart LR
    ADM["admin"] --> P1["manage users + categories + moderation"]
    MOD["moderator"] --> P2["moderate articles (/admin/moderation)"]
    LAU["laureate"] --> P3["write articles (/dashboard/articles)"]
    STU["student"] --> P4["read public content"]
```

## 2. Spécification de l'Écran Admin (`admin/rbac-utilisateurs.html`)
- **Maquette HTML interactive :** [maquettes/admin/rbac-utilisateurs.html](./maquettes/admin/rbac-utilisateurs.html).
- **Liste des utilisateurs :** Nom, email, promotion, badge du rôle actuel (`admin`, `moderator`, `laureate`, `student`) et sélecteur de rôle avec enregistrement.
- **Sécurité :** Un utilisateur `student` ou `laureate` recevant une page `403` voit un message clair en français avec lien de retour vers l'accueil.
