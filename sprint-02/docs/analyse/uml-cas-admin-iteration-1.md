# Diagramme de Cas d'Utilisation — Acteur `Admin` (Itération 1)

- **Phase :** Analyse
- **Acteur :** `Administrateur (Karim)`
- **Itération du diagramme :** Itération 1 *(première modélisation dédiée à l'acteur `Admin`)*.

```mermaid
usecase-beta
actor Admin("Administrateur (Karim)")

systemBoundary "Cas d'utilisation : Admin (Itération 1)"
    UC2_2("UC2.2 : Gérer les catégories /admin/categories")
end

Admin -- UC2_2
```
