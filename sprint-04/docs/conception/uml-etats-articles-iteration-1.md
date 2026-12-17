# Modélisation UML : Machine à États des Articles (Sprint 4)

Ce document modélise le cycle éditorial d'un article (`ArticleStatus`) gouverné par `ArticleStateService`.

## 1. Diagramme d'États-Transitions (`stateDiagram-v2`)

```mermaid
stateDiagram-v2
    [*] --> draft : Création par l'auteur
    draft --> review : submitForReview()
    review --> published : publish()
    review --> draft : reject(reason obligatoire)
    published --> archived : archive()
    archived --> draft : reopenAsDraft()
```

## 2. Matrice des Transitions Autorisées et Interdites
- **`draft` -> `review` :** Autorisée (action auteur *Soumettre à relecture*).
- **`review` -> `published` :** Autorisée (action modérateur *Publier*). Efface `rejection_reason` et renseigne `published_at`.
- **`review` -> `draft` :** Autorisée uniquement avec un motif non vide (action modérateur *Renvoyer en brouillon*).
- **`published` -> `archived` :** Autorisée (action auteur *Archiver*). Masque l'article du site public (`is_published = false`).
- **`archived` -> `draft` :** Autorisée (action auteur *Réouvrir en brouillon*).
- **Toute autre transition** (ex: `draft -> published`, `archived -> published`) est **interdite** et lève `\DomainException`.
