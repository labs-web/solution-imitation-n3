# Diagramme de Cas d'Utilisation — Sprint 1 (Itération 1)

- **Phase :** Analyse
- **Périmètre :** Fonctionnalités à développer dans le **Sprint 1** (consultation publique des articles sur `/` et `/articles/{id}`).
- **Itération du diagramme :** Itération 1.
- **Vue par Acteur :** [uml-cas-visiteur-iteration-1.md](./uml-cas-visiteur-iteration-1.md).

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
