# Modélisation UML : Contexte Système et Cas d'Utilisation (Sprint 2)

Ce document modélise les frontières du **Blog des Lauréats** et ses cas d'utilisation cumulés jusqu'au **Sprint 2** en syntaxe Mermaid.js (`usecase-beta`, [documentation officielle](https://mermaid.js.org/syntax/usecase.html)), en lien avec le [Product Backlog](../../scrum/product-backlog.md) et les [Personas](../analyse/personas.md).

## 1. Diagramme de Contexte Système

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Admin("Administrateur (Karim)")
Blog[Blog des Lauréats]

Visiteur -- Consulte et filtre les articles -- Blog
Admin -- Gère les catégories -- Blog
```

## 2. Diagramme de Cas d'Utilisation (Cumul Sprints 1–2)

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Admin("Administrateur (Karim)")

Admin --|> Visiteur

systemBoundary "Périmètre : Blog des Lauréats"
    UC1_1("UC1.1 : Consulter la liste des articles publiés")
    UC1_2("UC1.2 : Lire un article publié complet")
    UC2_1("UC2.1 : Filtrer les articles par catégorie (US-03A)")
    UC2_2("UC2.2 : Gérer les catégories /admin/categories (US-03B)")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
Visiteur -- UC2_1
Admin -- UC2_2
UC1_2 ..> : extend UC1_1
UC2_1 ..> : extend UC1_1
```

## 3. Focus Incrémental
- **Sprint 1 :** `UC1.1` (liste `/`) et `UC1.2` (lecture `/articles/{id}` avec 404).
- **Sprint 2 (Tranche Active) :** `UC2.1` (`US-03A` filtrage public par catégorie) et `UC2.2` (`US-03B` CRUD Admin `/admin/categories`).
