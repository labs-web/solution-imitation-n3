# ADR-01 : Architecture MVC + Couche Service pour la consultation d'article

- **Statut :** Accepté
- **Date :** 2026-12-09

## Contexte
Pendant le Sprint 1, l'application doit afficher la liste des articles publiés sur la page d'accueil et ouvrir un article complet (`US-01`).
Dans une architecture **MVC** classique (*Modèle — Vue — Contrôleur*), si l'on place les requêtes vers les données et les calculs métier directement dans le **Contrôleur**, celui-ci devient vite long, difficile à lire et difficile à tester.

## Décision
Nous ajoutons une **couche Service** à l'architecture **MVC** (**MVC + Couche Service**) :

```mermaid
flowchart LR
    USER["Utilisateur / Navigateur"] --> CTRL["Contrôleur (Présentation)"]
    CTRL --> SVC["Couche Service (Logique métier)"]
    SVC --> MODEL["Modèle (Accès aux données)"]
    MODEL --> DB[("Base de Données")]
    CTRL --> VIEW["Vue (Affichage HTML)"]
```

### Responsabilité de chaque couche
- **Contrôleur :** Reçoit la demande de l'utilisateur, appelle le Service métier et retourne la Vue adaptée. Il ne contient aucune requête vers la base de données.
- **Service métier :** Contient les règles métier (filtrer les articles publiés, calculer le temps de lecture, signaler un article absent) et demande les données au Modèle.
- **Modèle :** Représente les données de l'application et communique avec la base de données.
- **Vue :** Affiche les données en HTML à l'utilisateur.

## Conséquences
- **Avantages :**
  - Chaque partie du code a une **responsabilité** claire.
  - Le Contrôleur reste léger et lisible.
  - La logique métier est isolée dans le Service et plus facile à tester.
- **Limites :**
  - Pour des cas très simples, créer un Service ajoute un fichier intermédiaire.
