# Diagramme de Cas d'Utilisation — Acteur `Visiteur` (Itération 1)

- **Phase :** Analyse
- **Acteur :** `Visiteur / Apprenant (Youssef)`
- **Itération du diagramme :** Itération 1 *(aucune itération précédente)*.
- **Contexte associé :** [uml-contexte-iteration-1.md](./uml-contexte-iteration-1.md).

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
