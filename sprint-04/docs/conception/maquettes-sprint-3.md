# Spécification UX & Maquettes : Sprint 3 (Auth, Profil, Annuaire & Articles + Tags)

Ce document prépare les écrans du **Sprint 3** selon [l'UI Kit](./ui-kit.md) et [backlog-refinement-s3.md](../../scrum/backlog-refinement-s3.md).

## 1. User Flow : Parcours Lauréat & Annuaire

```mermaid
flowchart TD
    A["Visiteur ou Lauréat sur Accueil (/)"] --> B["Clique sur Connexion ou Annuaire (/laureats)"]
    B --> C{"Authentifié ?"}
    C -- "Oui" --> D["Accède au Tableau de bord & Profil"]
    D --> E["Rédige ou édite un article avec Catégorie + Tags"]
    C -- "Non" --> F["Consulte l'annuaire et la fiche d'un lauréat"]
```

## 2. Spécification des Écrans & Maquettes HTML Sprint 3

### Écran 1 : Authentification, Profil & Annuaire (`auth-profil.html`)
- **Maquette HTML interactive :** [maquettes/auth-profil.html](./maquettes/auth-profil.html).
- **Connexion / Inscription :** Formulaire clair avec `email`, `password`, validation visuelle et lien d'inscription.
- **Profil Lauréat :** Édition de `bio`, `promotion`, `linkedin_url`, `github_url` et aperçu de la fiche publique annuaire.

### Écran 2 : Création / Édition d'Article avec Tags (`admin/articles-create.html`)
- **Maquette HTML interactive :** [maquettes/admin/articles-create.html](./maquettes/admin/articles-create.html).
- **Champs :** Titre, sélection de catégorie, badges/cases de tags (relation N-N), résumé (`excerpt`) et contenu.
- **Feedback utilisateur :** Aperçu du temps de lecture calculé et indication de l'auteur connecté.
