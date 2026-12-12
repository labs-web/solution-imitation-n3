# Blog des Lauréats

## Présentation

Le **Blog des Lauréats** est une application Web.
Elle permet de présenter les parcours et les conseils des anciens apprenants.

## Points d'entrée (Sprint 0)
- **Documentation du Projet :** [docs/README.md](./docs/README.md)
- **Product Backlog Scrum :** [scrum/product-backlog.md](./scrum/product-backlog.md)
- **Suivi de la Session 0 :** [sprints/sprint-0.md](./sprints/sprint-0.md)

## Objectifs du projet
- Présenter les lauréats.
- Publier leurs parcours et retours d'expérience.
- Faciliter la recherche et la lecture des articles.

## Stack technique
- PHP 8.5 & Laravel 13
- MySQL 8.0
- Tailwind CSS v4 & Preline UI
- Alpine.js
- Sécurité native Laravel & Sanctum
- PHPUnit & Git

## Architecture de l'application
L'application suit une organisation simple en couches (modèle **MVC + Service**) accompagnée de tests automatiques :

- **Routage :** reçoit la demande de l'utilisateur et l'oriente vers le bon traitement.
- **Contrôleur :** reste simple ; vérifie les données reçues et appelle le Service.
- **Service :** contient les règles et la logique métier de l'application.
- **Modèle :** gère les échanges avec la base de données.
- **Vue :** affiche les pages Web pour l'utilisateur.
- **Tests :** vérifient automatiquement que chaque partie de l'application fonctionne sans erreur.

## Organisation du projet
- `docs/` : documentation du projet (cadrage, analyse, produit, conception).
- `scrum/` : carnet des fonctionnalités (*Product Backlog*).
- `sprints/` : suivi et bilans des sessions.

## Branche principale de travail
`sprint0`
