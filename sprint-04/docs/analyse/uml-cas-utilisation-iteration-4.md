# Modélisation UML : Contexte Système et Cas d'Utilisation (Sprint 4)

Ce document modélise les frontières du **Blog des Lauréats** et ses cas d'utilisation cumulés jusqu'au **Sprint 4** en syntaxe Mermaid.js (`usecase-beta`, [documentation officielle](https://mermaid.js.org/syntax/usecase.html)), en lien avec le [Product Backlog](../../scrum/product-backlog-iteration-1.md) et les [Personas](../analyse/personas.md).

## 1. Diagramme de Contexte Système

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Laureat("Lauréat Auteur (Sara)")
actor Moderateur("Modérateur / Admin (Karim)")
Blog[Blog des Lauréats]

Visiteur -- Consulte articles, catégories et lauréats -- Blog
Laureat -- Soumet et archive ses articles -- Blog
Moderateur -- Modère et gère les catégories -- Blog
```

## 2. Diagramme de Cas d'Utilisation (Cumul Sprints 1–4)

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Laureat("Lauréat Auteur (Sara)")
actor Moderateur("Modérateur / Admin (Karim)")

Laureat --|> Visiteur
Moderateur --|> Visiteur

systemBoundary "Périmètre : Blog des Lauréats"
    UC1_1("UC1.1 : Consulter la liste des articles publiés")
    UC1_2("UC1.2 : Lire un article publié complet")
    UC2_1("UC2.1 : Filtrer les articles par catégorie")
    UC2_2("UC2.2 : Gérer les catégories /admin/categories")
    UC3_1("UC3.1 : Consulter l'annuaire des lauréats")
    UC3_2("UC3.2 : S'authentifier et gérer son profil")
    UC3_3("UC3.3 : Rédiger et gérer ses articles avec tags")
    UC4_1("UC4.1 : Soumettre ou archiver un article (US-06, US-13)")
    UC4_2("UC4.2 : Modérer et publier un article (US-08)")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
Visiteur -- UC2_1
Visiteur -- UC3_1
Laureat -- UC3_2
Laureat -- UC3_3
Laureat -- UC4_1
Moderateur -- UC2_2
Moderateur -- UC4_2
UC1_2 ..> : extend UC1_1
UC2_1 ..> : extend UC1_1
UC3_3 ..> : include UC3_2
UC4_1 ..> : include UC3_2
UC2_2 ..> : include UC3_2
UC4_2 ..> : include UC3_2
```

## 3. Focus Incrémental
- **Sprint 1 :** `UC1.1` (liste `/`) et `UC1.2` (lecture `/articles/{id}` avec 404).
- **Sprint 2 :** `UC2.1` (`US-03A` filtrage public par catégorie) et `UC2.2` (`US-03B` `/admin/categories`).
- **Sprint 3 :** `UC3.1` (`US-09` annuaire `/laureats`), `UC3.2` (`US-04` auth & profil), `UC3.3` (`US-05` CRUD `/dashboard/articles` avec tags N-N et `ArticlePolicy`).
- **Sprint 4 (Tranche Active) :** `UC4.1` (soumission/archivage machine à états `US-06`, statistiques de vues `US-13`, temps de lecture `US-10`) et `UC4.2` (modération `/admin/moderation`).
