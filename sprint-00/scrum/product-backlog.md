# Product Backlog : Blog des Lauréats

## 1. Règles du Backlog
Le backlog s'appuie sur [la Vision Produit](../docs/produit/vision-produit.md) et [les Personas](../docs/analyse/personas.md).
- **Format User Story :** « En tant que [Persona], je veux [Action] afin de [Bénéfice] ».
- **Critères INVEST :** Indépendante, Négociable, Valeur, Estimable, Petite, Testable.
- **Priorisation MoSCoW :** Must Have, Should Have, Could Have, Won't Have.

## 2. Grands Blocs (Epics)
- **Epic 1 — Lecture & Recherche :** Accueil, lecture d'articles, catégories, tags et recherche rapide.
- **Epic 2 — Auteurs & Profils :** Inscription, connexion, fiche lauréat et annuaire.
- **Epic 3 — Rédaction & Modération :** Création d'articles, tags et validation avant publication.
- **Epic 4 — Administration, Rôles & API :** Gestion des catégories/tags, permissions natives Laravel et API JSON.

## 3. Liste des User Stories (MoSCoW)

### Must Have (Indispensable)
- **US-01 — Lire un article (Epic 1, 2 pts) :**
  - En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.
- **US-02 — Voir les articles sur l'accueil (Epic 1, 3 pts) :**
  - En tant que lecteur, je veux voir les derniers articles sur la page d'accueil afin de suivre les nouveautés.
- **US-03 — Filtrer et gérer les catégories (Epic 1 & 4, 5 pts) :**
  - En tant que lecteur, je veux filtrer les articles par catégorie afin de trouver vite un sujet.
  - En tant qu'administrateur, je veux gérer les catégories afin d'organiser le blog.
- **US-04 — Se connecter et modifier son profil (Epic 2, 3 pts) :**
  - En tant que lauréat, je veux me connecter et modifier mon profil afin de me présenter.
- **US-05 — Rédiger un article avec des tags (Epic 3, 5 pts) :**
  - En tant que lauréat, je veux créer et modifier mes articles avec des tags afin de partager mon expérience.
- **US-06 — Valider un article avant publication (Epic 3, 5 pts) :**
  - En tant que lauréat, je veux enregistrer un brouillon puis le soumettre pour validation (`brouillon -> en attente -> publié -> archivé`).
- **US-07 — Rechercher sans recharger la page (Epic 1 & 4, 5 pts) :**
  - En tant que lecteur, je veux filtrer et chercher les articles en direct afin de gagner du temps.
- **US-08 — Modérer les articles et gérer les rôles (Epic 4, 5 pts) :**
  - En tant que modérateur, je veux valider ou refuser un article avec les rôles et permissions du site.

### Should Have (Utile)
- **US-09 — Consulter l'annuaire des lauréats (Epic 2, 3 pts) :**
  - En tant que lecteur, je veux consulter la liste des lauréats et leurs profils.
- **US-10 — Afficher le temps de lecture (Epic 1, 1 pt) :**
  - Afficher la durée estimée de lecture sur chaque article.
- **US-11 — Accéder aux données via l'API JSON (Epic 4, 3 pts) :**
  - Sécuriser l'API `/api/v1/*` avec Laravel Sanctum.

### Could Have (Confort)
- **US-12 — Partager un article (Epic 1, 2 pts) :**
  - Ajouter des boutons simples de partage.
