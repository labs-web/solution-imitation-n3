# Feuille d'Engagement : Sprint 0 — Cadrage, Design Macro et Maquette d'Accueil

## 1. Fiche d'Identification du Sprint 0
- **Sprint :** Sprint 0 — Cadrage, Design Macro et Maquette d'Accueil
- **Timebox :** 10 jours ouvrés (80 heures indicatives)
- **Sprint Goal :** Valider le cadrage, la stack Laravel 13 / MySQL, le socle Hello World Laravel 13, le backlog MoSCoW, l'UI Kit et la maquette d'accueil. (Jalon Go/No-Go en Review 0).
- **Équipe & Rôles :**
  - **Product Owner :** Représentant métier et encadrement pédagogique.
  - **Scrum Master :** Facilitateur du cadre agile et de la levée des blocages.
  - **Équipe de Développement :** Lead Tech et développeurs full-stack Laravel 13.
- **Capacité :** 80 heures (phase de cadrage et prototypage sans code backend métier).

## 2. Périmètre Sélectionné (Sprint 0)
- **Cadrage & Socle Technique :** Initialisation du dépôt, `.gitignore`, structure projet, Hello World Laravel 13 connecté à MySQL (`php artisan test`), note de cadrage et stack technique.
- **Empathie & Vision :** Cartes d'empathie, fiches personas (Youssef, Sara, Karim), Point of View (POV) et Vision Produit.
- **Backlog & Design :** Product Backlog INVEST ordonné MoSCoW, UI Kit Preline UI et User Flow. Maquette HTML/CSS/Alpine.js de la page d'accueil.

## 3. Découpage en Tâches Techniques (Granularité <= 8h)
- **T0.1 — Dépôt, guide et Hello World Laravel 13 (4h) :** Configurer `.gitignore`, structure `docs/`, `sprints/`, `scrum/`, `src/`, installer Laravel 13 + MySQL + Vite, afficher la page Hello World et valider `php artisan test`.
- **T0.2 — Note de cadrage SMART & Stack technique (4h) :** Rédiger `docs/cadrage/note-cadrage.md` et `docs/cadrage/stack-technique.md`.
- **T0.3 — Empathie et Personas (6h) :** Rédiger `docs/analyse/empathie.md` (cartes par persona) et `docs/analyse/personas.md`.
- **T0.4 — Vision Produit & Product Backlog MoSCoW (6h) :** Rédiger `docs/produit/vision-produit.md` et `scrum/product-backlog.md`.
- **T0.5 — UI Kit, User Flow et Maquette interactive Sprint 1 (8h) :** Rédiger `docs/conception/ui-kit.md`, `user-flow.md`, `maquettes-sprint-1.md` et coder `docs/conception/maquettes/index.html`.
- **T0.6 — Revue Go/No-Go et Rétrospective 0 (4h) :** Tester la maquette avec les utilisateurs cibles, rédiger `sprints/pv-review-0.md` et `sprints/retrospective-0.md`.

## 4. Definition of Done (DoD) du Sprint 0
- Tous les documents respectent le format Markdown UTF-8 sans BOM, sans tableau ni case à cocher, avec liens relatifs stricts.
- La maquette HTML/Tailwind/Alpine.js fonctionne sur mobile, tablette et desktop sans erreur console.
- Le Product Backlog MoSCoW est validé par le Product Owner.
- La décision Go/No-Go et les engagements d'amélioration continue sont consignés.

## 5. Risques & Mitigation
- **Risque de dérive de périmètre (Scope Creep) :** Maintenir une liste Out-of-Scope stricte dans `note-cadrage.md` (Android et NativePHP exclus).
- **Risque de conflit multi-PHP sur le poste :** Isoler PHP 8.5 en session terminal (`use-php85.ps1`) sans modifier Apache PHP 8.2.
