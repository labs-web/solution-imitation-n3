# Spécification UX & Maquettes : Sprint 4 (Cycle Éditorial & Statistiques Auteur)

Ce document prépare les écrans du **Sprint 4** selon [l'UI Kit](./ui-kit.md) et [backlog-refinement-s4.md](../../scrum/backlog-refinement-s4.md).

## 1. Machine à États Visée (`stateDiagram-v2`)

```mermaid
stateDiagram-v2
    [*] --> draft : Création
    draft --> review : Soumettre à relecture
    review --> published : Publier (Modération)
    review --> draft : Renvoyer avec motif
    published --> archived : Archiver
    archived --> draft : Réouvrir en brouillon
```

## 2. Spécification des Écrans & Maquettes HTML Sprint 4

### Écran 1 : Tableau de Bord Auteur & Statistiques (`laureat-statistiques.html`)
- **Maquette HTML interactive :** [maquettes/laureat-statistiques.html](./maquettes/laureat-statistiques.html).
- **Indicateurs :** Total articles, total vues, badges de statut (`Brouillon`, `En relecture`, `Publié`, `Archivé`) et motif de renvoi visible si renvoyé.
- **Actions auteur :** Bouton *Soumettre à relecture* sur un brouillon.

### Écran 2 : File de Modération Admin (`admin/moderation-etats.html`)
- **Maquette HTML interactive :** [maquettes/admin/moderation-etats.html](./maquettes/admin/moderation-etats.html).
- **File `review` :** Liste des articles en attente avec boutons *Publier* ou *Renvoyer en brouillon* (champ motif requis).
