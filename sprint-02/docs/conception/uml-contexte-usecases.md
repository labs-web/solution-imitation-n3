# Modélisation — Phase Analyse : Contexte & Cas d'Utilisation (Sprint 2)

Ce document poursuit la **modélisation itérative et incrémentale** à partir du [Product Backlog](../../scrum/product-backlog.md) et des [Personas](../analyse/personas.md).

## 1. Diagramme de Contexte Système (Itération 1 — inchangée au Sprint 2)
- **État :** Le Diagramme de contexte en **Itération 1** inclut déjà `Visiteur`, `Lauréat` et `Modérateur / Admin`. Comme aucun nouvel acteur externe n'apparaît au Sprint 2, ce diagramme reste à l'**Itération 1** (aucune modification nécessaire).

## 2. Diagrammes de Cas d'Utilisation par Acteur

### Acteur `Visiteur` — Itération 2
- **Itération précédente (Itération 1) :** `UC1.1` (Consulter la liste des articles publiés) et `UC1.2` (Lire un article publié complet).
- **Incrément :** Ajout de `UC2.1` (Filtrer les articles par catégorie).

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary "Cas d'utilisation : Visiteur (Itération 2)"
    UC1_1("UC1.1 : Consulter la liste des articles publiés")
    UC1_2("UC1.2 : Lire un article publié complet")
    UC2_1("UC2.1 : Filtrer les articles par catégorie")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
Visiteur -- UC2_1
UC1_2 ..> : extend UC1_1
UC2_1 ..> : extend UC1_1
```

### Acteur `Admin` — Itération 1
- **Itération précédente :** Aucune *(première apparition des cas d'utilisation de l'acteur `Admin`)*.

```mermaid
usecase-beta
actor Admin("Administrateur (Karim)")

systemBoundary "Cas d'utilisation : Admin (Itération 1)"
    UC2_2("UC2.2 : Gérer les catégories /admin/categories")
end

Admin -- UC2_2
```

## 3. Diagramme de Cas d'Utilisation du Sprint 2
- **Périmètre actif :** Fonctionnalités à développer dans le **Sprint 2** uniquement (`UC2.1` filtrage public par catégorie et `UC2.2` gestion des catégories).

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Admin("Administrateur (Karim)")

systemBoundary "Périmètre : Sprint 2"
    UC2_1("UC2.1 : Filtrer les articles par catégorie")
    UC2_2("UC2.2 : Gérer les catégories /admin/categories")
end

Visiteur -- UC2_1
Admin -- UC2_2
```
