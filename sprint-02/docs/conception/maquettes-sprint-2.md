# Spécification UX & Maquettes : Sprint 2 (Accueil Dynamique & Catégories)

Ce document prépare les écrans et parcours du Sprint 2 selon [l'UI Kit](./ui-kit-iteration-1.md).

## 1. User Flow : Filtrage par Catégorie sur l'Accueil

```mermaid
flowchart TD
    A["Visiteur sur Page d'Accueil (/)"] --> B["Consulte le Carrousel (3 articles récents)"]
    B --> C["Clique sur un badge de catégorie"]
    C --> D{"Articles trouvés ?"}
    D -- "Oui" --> E["Affiche la grille filtrée et badge actif"]
    D -- "Non" --> F["Affiche État Vide + lien 'Voir tous les articles'"]
    E --> G["Clique sur un article -> /articles/{id}"]
```

## 2. Spécification des Écrans Sprint 2

### Écran 1 : Carrousel Preline UI & Barre de Catégories (`/`)
- **Maquette HTML interactive :** [maquettes/sprint-2-accueil.html](./maquettes-iteration-2/sprint-2-accueil.html).
- **Carrousel supérieur :** Composant Preline UI affichant les 3 derniers articles publiés avec contrôles Précédent / Suivant adaptés au mobile (`375px`).
- **Barre de filtres :** Pills horizontales (*Tous*, puis chaque catégorie active avec couleur dédiée).
- **Responsive :** Carrousel pleine largeur sur mobile, grille 1/2/3 colonnes en dessous.

### Écran 2 : Gestion Admin des Catégories (`/admin/categories`)
- **Maquette HTML interactive :** [maquettes/admin/categories.html](./maquettes-iteration-2/admin/categories.html).
- **Liste des catégories :** Cartes ou liste épurée avec nom, slug, couleur, compteur d'articles associés et actions (*Modifier*, *Supprimer*).
- **Formulaire Création / Édition :** Champs `name` (requis), `color` (sélecteur Tailwind : indigo, emerald, amber, sky, purple), `description` et bouton d'enregistrement.
- **Feedback utilisateur :** Bandeau de succès ou alerte d'erreur explicite si la catégorie contient des articles liés.
