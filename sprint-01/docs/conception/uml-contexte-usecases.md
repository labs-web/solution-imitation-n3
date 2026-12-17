# Modélisation UML : Contexte & Cas d'Utilisation — Itération 1 (Sprint 1)

Ce document applique une **conception itérative et incrémentale** à partir du [Product Backlog](../../scrum/product-backlog.md) et des [Personas](../analyse/personas.md).

## 1. Diagramme de Contexte Système (Itération 1 — Terminé)
- **Itération :** Itération 1 (Sprint 1) — **Statut : Terminé** pour les acteurs du site Web issus de `personas.md` *(ce diagramme ne sera pas recréé dans les sprints suivants tant qu'aucun nouvel acteur externe n'est ajouté)*.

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

## 2. Diagramme de Cas d'Utilisation — Itération 1 (Sprint 1)
- **Itération :** Itération 1 (Sprint 1)
- **Itération précédente :** Aucune (démarrage sur `US-01` du Product Backlog).

```mermaid
usecase-beta
actor Visiteur("Visiteur / Apprenant (Youssef)")

systemBoundary "Périmètre : Blog des Lauréats (Itération 1)"
    UC1_1("UC1.1 : Consulter la liste des articles publiés (US-01)")
    UC1_2("UC1.2 : Lire un article publié complet (US-01)")
end

Visiteur -- UC1_1
Visiteur -- UC1_2
UC1_2 ..> : extend UC1_1
```

## 3. Focus Itération 1 (Tranche Active)
- **Acteur actif en Sprint 1 :** Visiteur / Apprenant (*Youssef*).
- **Cas actifs en Sprint 1 :** `UC1.1` (liste des articles publiés sur `/`) et `UC1.2` (lecture complète sur `/articles/{id}` avec gestion 404).
