# Modélisation UML : Contexte Système et Cas d'Utilisation

Ce document modélise les frontières du **Blog des Lauréats** et ses cas d'utilisation principaux en syntaxe Mermaid.js, en lien avec le [Product Backlog](../../scrum/product-backlog.md) et les [Personas](../analyse/personas.md).

## 1. Diagramme de Contexte Système

```mermaid
flowchart LR
    VIS["Visiteur / Apprenant (Youssef)"] -->|"Consulte articles et profils"| SYS["Blog des Lauréats (Laravel 13)"]
    AUT["Lauréat Auteur (Sara)"] -->|"Rédige et soumet des articles"| SYS
    MOD["Modérateur / Admin (Karim)"] -->|"Valide, modère et administre"| SYS
    SYS -->|"Persiste et lit les données"| DB[("MySQL 8.0")]
    SYS -->|"Expose les flux JSON"| API["Clients API / SPA Alpine.js"]
```

## 2. Diagramme de Cas d'Utilisation Macro (Mermaid `usecase-beta`)

```mermaid
usecase-beta
direction LR

actor Visiteur("Youssef (Visiteur / Apprenant)")
actor Laureat("Sara (Lauréate Auteure)")
actor Admin("Karim (Modérateur / Admin)")

Visiteur <|-- Laureat : Generalization
Visiteur <|-- Admin : Generalization

systemBoundary "Blog des Lauréats"
    UC1("Consulter liste et carrousel d'articles (US-02)")
    UC2("Lire un article complet et temps de lecture (US-01, US-10)")
    UC3("Filtrer par catégorie et rechercher (US-03A, US-07)")
    UC4("Consulter l'annuaire des lauréats (US-09)")
    UC5("S'authentifier et gérer son profil (US-04)")
    UC6("Rédiger un article avec tags et soumettre (US-05, US-06)")
    UC7("Modérer et publier un article (US-08)")
    UC8("Gérer les catégories /admin/categories (US-03B)")
    UC9("Gérer tags et rôles RBAC (US-05, US-08)")
end

Visiteur --> UC1
Visiteur --> UC2
Visiteur --> UC3
Visiteur --> UC4

Laureat --> UC5
Laureat --> UC6

Admin --> UC7
Admin --> UC8
Admin --> UC9

UC6 ..> UC5 : <<include>>
```

## 3. Focus Incrémental
- **Sprint 1 :** `UC1` (liste `/`) et `UC2` (lecture `/articles/{id}` avec 404).
- **Sprint 2 :** `UC1` (carrousel 3 articles), `UC3` (`US-03A` filtrage public par catégorie) et `UC8` (`US-03B` `/admin/categories`).
- **Sprint 3 :** `UC4` (`US-09` annuaire `/laureats`), `UC5` (`US-04` auth & profil), `UC6` (`US-05` CRUD `/dashboard/articles` avec tags N-N et `ArticlePolicy`) et protection `auth` sur `UC8` (`/admin/categories`).
- **Sprint 4 (Tranche Active) :** `UC6` (soumission/archivage machine à états `US-06`, statistiques de vues `US-13`, temps de lecture `US-10`) et `UC7` (modération `/admin/moderation` protégée par middleware HTTP `active.profile`).
