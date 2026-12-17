# Modélisation — Phase Analyse : Contexte & Cas d'Utilisation

Ce document applique la **modélisation itérative et incrémentale** en phase **Analyse** à partir du [Product Backlog](../../scrum/product-backlog.md) et des [Personas](./personas.md). Les itérations déjà créées sont conservées pour garder l'historique complet.

## 1. Diagramme de Contexte Système

### Itération 1
- **Contexte :** Première délimitation du système à partir des personas du Sprint 0 (`Youssef`, `Sara`, `Karim`). *(Évoluera en Itération 2 uniquement si un nouvel acteur externe apparaît.)*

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
- **Itération précédente :** Aucune *(première modélisation des actions du `Visiteur`)*.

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

## 3. Diagrammes de Cas d'Utilisation par Sprint

### Sprint 1 (Itération 1)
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
