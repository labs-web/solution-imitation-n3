# Diagramme de Contexte Système — Itération 1

- **Phase :** Analyse
- **Itération du diagramme :** Itération 1 *(évoluera vers `uml-contexte-iteration-2.md` uniquement si un nouvel acteur externe apparaît dans un sprint futur)*.
- **Sources :** [Product Backlog](../../scrum/product-backlog.md), [Personas](./personas.md).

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
