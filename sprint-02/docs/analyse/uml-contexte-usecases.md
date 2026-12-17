# Modélisation — Phase Analyse : Contexte & Cas d'Utilisation

Ce document poursuit la **modélisation itérative et incrémentale** en phase **Analyse** à partir du [Product Backlog](../../scrum/product-backlog.md) et des [Personas](./personas.md). Les itérations déjà créées sont conservées intégralement.

## 1. Diagramme de Contexte Système

### Itération 1 *(inchangée au Sprint 2)*
- **État :** Aucun nouvel acteur externe au Sprint 2 : le diagramme d'Itération 1 reste valide sans modification.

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

### Acteur `Visiteur` — Itération 1 *(conservée)*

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

### Acteur `Visiteur` — Itération 2 *(incrément Sprint 2)*
- **Incrément par rapport à l'Itération 1 :** Ajout de `UC2.1` (Filtrer les articles par catégorie).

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

```mermaid
usecase-beta
actor Admin("Administrateur (Karim)")

systemBoundary "Cas d'utilisation : Admin (Itération 1)"
    UC2_2("UC2.2 : Gérer les catégories /admin/categories")
end

Admin -- UC2_2
```

## 3. Diagrammes de Cas d'Utilisation par Sprint

### Sprint 1 — Itération 1 *(conservée)*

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

### Sprint 2 — Itération 2 *(périmètre actif)*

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
