# Modélisation UML : Contexte Système et Cas d'Utilisation (Sprint 3)

Ce document modélise les frontières du **Blog des Lauréats** et ses cas d'utilisation cumulés jusqu'au **Sprint 3** en syntaxe Mermaid.js (`usecase-beta`, [documentation officielle](https://mermaid.js.org/syntax/usecase.html)), en lien avec le [Product Backlog](../../scrum/product-backlog-iteration-1.md) et les [Personas](../analyse/personas.md).

## 1. Diagramme de Contexte Système

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Laureat("Lauréat Auteur (Sara)")
actor Admin("Administrateur (Karim)")
Blog[Blog des Lauréats]

Visiteur -- Consulte articles, catégories et lauréats -- Blog
Laureat -- S'authentifie et publie des articles -- Blog
Admin -- Gère les catégories -- Blog
```

## 2. Diagramme de Cas d'Utilisation (Cumul Sprints 1–3)

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Laureat("Lauréat Auteur (Sara)")
actor Admin("Administrateur (Karim)")

Laureat --|> Visiteur
Admin --|> Visiteur

systemBoundary "Périmètre : Blog des Lauréats"
    UC1_1("UC1.1 : Consulter la liste des articles publiés")
    UC1_2("UC1.2 : Lire un article publié complet")
    UC2_1("UC2.1 : Filtrer les articles par catégorie")
    UC2_2("UC2.2 : Gérer les catégories /admin/categories")
    UC3_1("UC3.1 : Consulter l'annuaire des lauréats (US-09)")
    UC3_2("UC3.2 : S'authentifier et gérer son profil (US-04)")
    UC3_3("UC3.3 : Rédiger et gérer ses articles avec tags (US-05)")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
Visiteur -- UC2_1
Visiteur -- UC3_1
Laureat -- UC3_2
Laureat -- UC3_3
Admin -- UC2_2
UC1_2 ..> : extend UC1_1
UC2_1 ..> : extend UC1_1
UC3_3 ..> : include UC3_2
UC2_2 ..> : include UC3_2
```

## 3. Focus Incrémental
- **Sprint 1 :** `UC1.1` (liste `/`) et `UC1.2` (lecture `/articles/{id}` avec 404).
- **Sprint 2 :** `UC2.1` (`US-03A` filtrage public par catégorie) et `UC2.2` (`US-03B` `/admin/categories`).
- **Sprint 3 (Tranche Active) :** `UC3.1` (`US-09` annuaire `/laureats`), `UC3.2` (`US-04` auth & profil), `UC3.3` (`US-05` CRUD `/dashboard/articles` avec tags N-N et `ArticlePolicy`).
