# Modélisation — Phase Analyse : Contexte & Cas d'Utilisation (Sprint 1)

Ce document applique la **modélisation itérative et incrémentale** (avec le langage UML en syntaxe Mermaid.js) à partir du [Product Backlog](../../scrum/product-backlog.md) et des [Personas](../analyse/personas.md).

## 1. Diagramme de Contexte Système — Itération 1
- **Itération du diagramme :** Itération 1 *(réalisée au Sprint 1 ; ce diagramme évoluera vers une Itération 2 uniquement si un nouvel acteur externe apparaît dans un sprint futur)*.

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Laureat("Lauréat Auteur (Sara)")
actor Moderateur("Modérateur / Admin (Karim)")
Blog[Blog des Lauréats]

Visiteur -- Consulte les articles -- Blog
Laureat -- Rédige et suit ses articles -- Blog
Moderateur -- Modère les articles et catégories -- Blog
```

## 2. Diagrammes de Cas d'Utilisation par Acteur

### Acteur `Visiteur` — Itération 1
- **Itération précédente :** Aucune *(première modélisation des actions du `Visiteur` pour les besoins du Sprint 1)*.

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary "Cas d'utilisation : Visiteur (Itération 1)"
    UC1_1("UC1.1 : Consulter la liste des articles publiés")
    UC1_2("UC1.2 : Lire un article publié complet")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
UC1_2 ..> : extend UC1_1
```

## 3. Diagramme de Cas d'Utilisation du Sprint 1
- **Périmètre actif :** Fonctionnalités à développer dans le **Sprint 1** (consultation publique des articles sur `/` et `/articles/{id}`).

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary "Périmètre : Sprint 1"
    UC1_1("UC1.1 : Consulter la liste des articles publiés")
    UC1_2("UC1.2 : Lire un article publié complet")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
UC1_2 ..> : extend UC1_1
```
