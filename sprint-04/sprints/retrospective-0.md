# Rétrospective de Sprint 0 : Cadrage, Design Macro et Maquette

## 1. Fiche d'Identification de la Cérémonie
- **Sprint évalué :** Sprint 0 — Cadrage, Design Macro et Maquette d'Accueil
- **Date :** 2026-12-09
- **Participants :** Scrum Master, Lead Tech et Équipe de Développement
- **Cadre :** Inspection constructive et bienveillante orientée amélioration continue.

## 2. Bilan Réflexif (Les 4 Piliers)
- **Ce qui a bien fonctionné :**
  - Le prototype HTML/Tailwind/Alpine.js a permis de valider rapidement l'ergonomie avant d'écrire la logique backend.
  - L'isolation de PHP 8.5 dans le terminal a évité tout conflit avec Apache (PHP 8.2) sur le poste de travail.
  - La connexion MySQL et le Hello World Laravel 13 avec PHPUnit ont sécurisé l'environnement technique tôt.
- **Ce qui a ralenti ou posé problème :**
  - Des anciens documents contenaient des écarts de périmètre (Android/NativePHP, ancienne structure de dossiers) qu'il a fallu aligner.
  - Le Product Backlog dépassait la limite de compacité et pointait vers d'anciens chemins relatifs.
- **Ce qu'on a appris :**
  - Toujours vérifier la conformité des liens relatifs et la limite de 150 lignes dès la création d'un document.
  - Garder le dossier natif `src/tests/` de Laravel simplifie le travail avec VS Code Test Explorer UI.
- **Opportunités d'amélioration :**
  - Systématiser l'écriture de tests Feature et Unit PHPUnit dès le Sprint 1 pour chaque fonctionnalité ajoutée.

## 3. Plan d'Actions d'Amélioration Continue (Pour le Sprint 1)
- **Action 1 — Contrôle automatique des liens et de la compacité :**
  - **Responsable :** Lead Tech.
  - **Critère de mesure :** 0 lien cassé et 0 fichier Markdown au-dessus de 150 lignes lors de la Sprint Review 1.
- **Action 2 — Discipline stricte Architecture 2 Couches + Tests PHPUnit :**
  - **Responsable :** Équipe de Développement.
  - **Critère de mesure :** Zéro requête Eloquent dans les contrôleurs et 100% des cas nominaux/404 couverts par PHPUnit.
- **Action 3 — Snapshot de fin de sprint :**
  - **Responsable :** Lead Tech.
  - **Critère de mesure :** Sauvegarde complète des livrables validés du sprint dans `../sprints/sprint-0X/` après chaque Review.

## 4. Règles d'Équipe Actées
- Respecter l'ordre chronologique Scrum (Delivery + Discovery S+1 en fin de sprint).
- Exécuter `php artisan test` et `npm run build` avant toute validation de User Story.
