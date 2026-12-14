# Modélisation UML : Contexte Système et Cas d'Utilisation (Sprint 1)

Ce document modélise les frontières du **Blog des Lauréats** et ses cas d'utilisation pour le **Sprint 1** en syntaxe Mermaid.js (`usecase-beta`, [documentation officielle](https://mermaid.js.org/syntax/usecase.html)), en lien avec le [Product Backlog](../../scrum/product-backlog.md) et les [Personas](../analyse/personas.md).

## 1. Diagramme de Contexte Système

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
Blog[Blog des Lauréats]

Visiteur -- Consulte la liste et les articles -- Blog
```

## 2. Diagramme de Cas d'Utilisation (Sprint 1)

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary "Périmètre : Blog des Lauréats"
    UC1_1("UC1.1 : Consulter la liste des articles publiés (US-01)")
    UC1_2("UC1.2 : Lire un article publié complet (US-01)")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
UC1_2 ..> : extend UC1_1
```

## 3. Focus Sprint 1 (Tranche Active)
- **Acteur principal :** Visiteur / Apprenant (*Youssef*).
- **Cas actifs en Sprint 1 :** `UC1.1` (liste des articles publiés sur `/`) et `UC1.2` (lecture complète sur `/articles/{id}` avec gestion 404).
