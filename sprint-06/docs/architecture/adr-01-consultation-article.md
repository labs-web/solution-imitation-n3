# ADR-01 : Architecture MVC + Couche Service

- **Statut :** Accepté
- **Date :** 2026-12-09

## Contexte
À partir du Sprint 1, l'application doit traiter des règles métier (filtrage des articles publiés, calcul du temps de lecture, gestion d'un article absent) tout en restant simple à lire, tester et faire évoluer sur les sprints suivants.

## Options Envisagées
- **Option 1 — MVC classique (logique dans le Contrôleur) :** Le contrôleur devient vite long et difficile à tester de façon isolée.
- **Option 2 — MVC + Couche Service + Repository :** Ajoute une couche supplémentaire d'abstraction au-dessus de l'ORM, inutile à ce stade.
- **Option 3 — MVC + Couche Service (Retenue) :** Sépare clairement la présentation HTTP (Contrôleur), les règles métier (Service) et l'accès aux données (Modèle).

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
- **Service métier :** Porte les règles métier et demande les données au Modèle.
- **Modèle :** Représente les données de l'application et communique avec la base de données.
- **Vue :** Affiche les données en HTML à l'utilisateur.

## Conséquences
- **Avantages :**
  - Chaque partie du code a une **responsabilité** claire.
  - Le Contrôleur reste léger et lisible.
  - La logique métier est isolée dans le Service et plus facile à tester.
- **Limites :**
  - Pour des cas très simples, créer un Service ajoute un fichier intermédiaire.
