# Sprint 1 — Création de la Page d'Accueil sous Laravel

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** S1
- **Titre :** Création de la Page d'Accueil sous Laravel
- **Durée prévue :** 10 jours ouvrés
- **Date de début :**
- **Date de fin :**

## 2. Objectif

Permettre aux lecteurs de voir la liste des articles publiés sur la page d'accueil et de lire un article complet.

User Story sélectionnée (**US-01 — Lire un article, Epic 1, 2 pts**) :
- *En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.*

Le travail consiste à :
- Préparer les cas d'utilisation de la page d'accueil et d'un article.
- Créer la base de données pour enregistrer les articles.
- Afficher la liste des articles sur la page d'accueil.
- Afficher la page complète d'un article et une page d'erreur si l'article n'existe pas.
- Vérifier que tout fonctionne avec des tests automatiques.

## 3. Travail à réaliser

### 3.1. Planification

- Découper `US-01` en tâches simples (Base de données, Back-end, Front-end, Tests).
- Publier les tâches dans les Issues GitHub du dépôt.

### 3.2. Conception

- Décrire les utilisateurs et les actions possibles pour `US-01`.
- Décrire la structure prévue des articles et des pages.

### 3.3. Base de données et Application Web

- Créer la table des articles dans la base de données MySQL.
- Ajouter des articles de test dans la base de données.
- Afficher les articles publiés sur la page d'accueil.
- Afficher le détail d'un article et gérer la page introuvable (erreur 404).

### 3.4. Tests et Bilan

- Écrire des tests automatiques pour vérifier la page d'accueil, le détail et l'erreur 404.
- Tester les pages avec un utilisateur et préparer le Sprint 2.

## 4. Productions attendues

### Documentation

- Fiche du Sprint 1 (`sprints/sprint-1.md`)
- Documentation de conception et d'architecture
- Bilan de fin de sprint et préparation du Sprint 2

### Application

- Base de données MySQL avec les articles de test
- Page d'accueil dynamique et page de lecture d'un article
- Page d'erreur 404 pour un article introuvable ou non publié
- Tests automatiques PHPUnit au vert

## 5. Vérification du travail

À la fin de cette période, vérifier que :

- La page d'accueil affiche la liste des articles publiés.
- La page d'un article affiche son titre, son auteur, sa date et son contenu complet.
- Un article brouillon ou introuvable affiche une page d'erreur 404.
- Tous les tests automatiques passent au vert.

## 6. Bilan

- **Travail réalisé :**
- **Travail restant :**
- **Difficultés rencontrées :**
