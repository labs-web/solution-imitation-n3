# Diagramme de Contexte Système — Itération 1

- **Phase :** Analyse
- **Itération du diagramme :** Itération 1 *(numéro d'itération = numéro de Sprint ; si inchangé au Sprint 2, aucun fichier `iteration-2` n'est créé ; évoluera directement vers `uml-contexte-iteration-5.md` si un nouvel acteur externe apparaît au Sprint 5)*.
- **Sources :** [Product Backlog](../../scrum/product-backlog-iteration-1.md), [Personas](./personas-iteration-1.md).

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
