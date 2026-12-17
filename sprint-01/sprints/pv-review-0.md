# Procès-Verbal de Sprint Review 0 : Validation Cadrage & Maquette

## 1. Fiche d'Identification de la Séance
- **Sprint évalué :** Sprint 0 — Cadrage, Design Macro et Maquette d'Accueil
- **Date & Modalité :** 2026-12-09 — Revue contradictoire sur livrables et maquette interactive
- **Participants :** Product Owner (Encadrement), Scrum Master, Lead Tech Réalisation N3
- **Sprint Goal rappelé :** Valider le cadrage, la stack Laravel 13 / MySQL, le Hello World Laravel 13, le backlog MoSCoW, l'UI Kit et la maquette d'accueil.

## 2. Démonstration & Tests d'Utilisabilité de la Maquette
La démonstration porte sur le prototype [maquettes/index.html](../docs/conception/maquettes-iteration-1/index.html) selon le protocole de [maquettes-sprint-1.md](../docs/conception/maquettes-sprint-1.md) :
- **Scénario 1 — Navigation et Hero Section :** Affichage immédiat de la proposition de valeur et des compteurs communauté (succès 100%).
- **Scénario 2 — Filtrage réactif par catégorie :** Clic sur les catégories et *Tous* sans rechargement de page (succès 100%).
- **Scénario 3 — Recherche textuelle :** Saisie de mots-clés dans la barre d'en-tête filtrant instantanément les cartes (succès 100%).
- **Scénario 4 — Modale de lecture rapide :** Ouverture et fermeture fluides au clic sur une carte (succès 100%).
- **Scénario 5 — Ergonomie mobile (375px) :** Passage en grille 1 colonne et ouverture du menu tiroir mobile (succès 100%).
- **Observation PO :** L'espace public et l'espace contributeur sont bien séparés. Il faut ajouter en Sprint 1 une page complète d'article avec erreur 404.

## 3. Audit de Conformité à la Definition of Done (DoD)
- **Qualité documentaire :** Encodage UTF-8 sans BOM, zéro tableau Markdown, zéro case à cocher et liens relatifs valides.
- **Compacité :** Chaque document d'ingénierie respecte la limite de 150 lignes.
- **Maquette & UI Kit :** Charte Tailwind CSS / Preline UI respectée et validée sur mobile et desktop.
- **Socle technique & Hello World :** Laravel 13.46.0 sous PHP 8.5, MySQL 8.0, Vite (Tailwind v4 + Preline UI + Alpine.js) et page Hello World validés (`php artisan test` : `2 passed, 6 assertions`).

## 4. Bilan du Périmètre Sprint 0
- **Cadrage & Stack :** `note-cadrage.md` et `stack-technique.md` — **Accepté**.
- **Empathie, Personas & Vision :** `empathie.md`, `personas.md` et `vision-produit.md` — **Accepté**.
- **Product Backlog :** `scrum/product-backlog.md` (US-01 à US-15 priorisées MoSCoW) — **Accepté**.
- **UI Kit, User Flow & Maquette :** `ui-kit.md`, `user-flow.md`, `maquettes-sprint-1.md`, `maquettes/index.html` — **Accepté**.

## 5. Décision Collégiale : GO
- **Arbitrage :** **GO** — Tous les critères de la DoD sont satisfaits à 100%.
- **Autorisation :** L'équipe lance le **Sprint 1** (architecture 2 couches, modèle Eloquent `Article` sous MySQL et page de lecture publique).
