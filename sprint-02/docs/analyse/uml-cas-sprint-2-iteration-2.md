# Diagramme de Cas d'Utilisation — Sprint 2 (Itération 2)

- **Phase :** Analyse
- **Périmètre :** Fonctionnalités à développer dans le **Sprint 2** uniquement (`UC2.1` filtrage public par catégorie et `UC2.2` gestion des catégories).
- **Itération du diagramme :** Itération 2 *(numéro d'itération = Sprint 2)*.
- **Sprint précédent :** [uml-cas-sprint-1-iteration-1.md](./uml-cas-sprint-1-iteration-1.md).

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
