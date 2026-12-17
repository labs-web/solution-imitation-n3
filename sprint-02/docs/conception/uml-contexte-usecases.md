# Modélisation UML : Contexte & Cas d'Utilisation — Itération 2 (Sprint 2)

Ce document poursuit la **conception itérative et incrémentale** à partir du [Product Backlog](../../scrum/product-backlog.md) et des [Personas](../analyse/personas.md).

## 1. Diagramme de Contexte Système (Itération 1 — Terminé & Inchangé)
- **Statut :** Le Diagramme de contexte modélisé en **Itération 1 (Sprint 1)** inclut déjà `Visiteur`, `Lauréat` et `Modérateur / Admin`. Aucun nouvel acteur externe n'apparaît au Sprint 2 : **ce diagramme reste inchangé** *(voir Sprint 1)*.

## 2. Diagramme de Cas d'Utilisation — Itération 2 (Sprint 2)
- **Itération :** Itération 2 (Sprint 2)
- **Itération précédente (Sprint 1) :** `UC1.1` (Consulter la liste des articles publiés) et `UC1.2` (Lire un article publié complet) pour `Visiteur`.
- **Incrément Sprint 2 :** Ajout de `UC2.1` (`US-03A`) et `UC2.2` (`US-03B`) et de l'acteur `Admin`.

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")
actor Admin("Administrateur (Karim)")

Admin --|> Visiteur

systemBoundary "Périmètre : Blog des Lauréats (Itération 2)"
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
- **Itération 1 (Sprint 1 — rappel) :** `UC1.1` (liste `/`) et `UC1.2` (lecture `/articles/{id}` avec 404).
- **Itération 2 (Sprint 2 — tranche active) :** `UC2.1` (`US-03A` filtrage public par catégorie) et `UC2.2` (`US-03B` CRUD Admin `/admin/categories`).
