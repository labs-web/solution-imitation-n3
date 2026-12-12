# Modélisation UML : Contrôle d'Accès Natif par Rôles (`UserRole`)

Ce document modélise la matrice de droits et le flux d'autorisation du **Sprint 6** sans package externe.

## 1. Diagramme de Cas d'Utilisation (`usecase-beta`)

```mermaid
usecase-beta
    actor Student as "Student / Visiteur"
    actor Laureate as "Laureate (Auteur)"
    actor Moderator as "Moderator (Formateur)"
    actor Admin as "Admin (Administrateur)"

    Student --> (Consulter et rechercher articles)
    Laureate --> (Gérer ses articles et jetons API)
    Moderator --> (Modérer articles et gérer catégories)
    Admin --> (Attribuer les rôles sur /admin/users)

    Laureate --|> Student
    Moderator --|> Laureate
    Admin --|> Moderator
```

## 2. Diagramme de Séquence : Vérification du Rôle (`EnsureUserHasRole`)

```mermaid
sequenceDiagram
    participant U as Utilisateur Connecté
    participant MW as Middleware role:admin,moderator
    participant ENUM as UserRole Enum
    participant CTRL as Admin\CategoryController

    U->>MW: Requête /admin/categories ou /api/v1/admin/categories
    MW->>ENUM: $user->hasRole(['admin', 'moderator'])
    alt Rôle autorisé
        ENUM-->>MW: true
        MW->>CTRL: Passe au contrôleur (200 OK)
    else Rôle insuffisant (student / laureate)
        ENUM-->>MW: false
        MW-->>U: HTTP 403 Forbidden (vue 403 ou JSON)
    end
```
