# Diagramme de Cas d'Utilisation — Acteur `Visiteur` (Itération 2)

- **Phase :** Analyse
- **Acteur :** `Visiteur / Apprenant (Youssef)`
- **Itération du diagramme :** Itération 2
- **Itération précédente :** [uml-cas-visiteur-iteration-1.md](./uml-cas-visiteur-iteration-1.md) (`UC1.1`, `UC1.2`).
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
