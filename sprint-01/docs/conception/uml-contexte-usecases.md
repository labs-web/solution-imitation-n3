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

## 2. Diagramme de Cas d'Utilisation Macro

```mermaid
flowchart TD
    Y["Youssef (Apprenant / Visiteur)"]
    S["Sara (Lauréate Auteure)"]
    K["Karim (Modérateur / Admin)"]

    subgraph BL["Périmètre : Blog des Lauréats"]
        UC1["Consulter la liste des articles publiés (US-02)"]
        UC2["Lire un article complet et temps de lecture (US-01, US-10)"]
        UC3["Filtrer et rechercher en SPA Alpine.js (US-03, US-07)"]
        UC4["Consulter l'annuaire des lauréats (US-09)"]
        UC5["S'authentifier et gérer son profil (US-04)"]
        UC6["Rédiger un article avec tags et soumettre (US-05, US-06)"]
        UC7["Modérer et publier un article (US-08)"]
        UC8["Gérer catégories, tags et rôles RBAC (US-03, US-08)"]
    end

    Y --> UC1
    Y --> UC2
    Y --> UC3
    Y --> UC4

    S --> UC5
    S --> UC6
    S -.->|"Hérite des droits de lecture"| Y

    K --> UC7
    K --> UC8
    K -.->|"Peut consulter"| UC1
```

## 3. Focus Sprint 1 (Tranche Active)
- **Acteur principal :** Visiteur / Apprenant (*Youssef*).
- **Cas actifs en Sprint 1 :** `UC1` (liste des articles publiés sur `/`) et `UC2` (lecture complète sur `/articles/{id}` avec gestion 404).
