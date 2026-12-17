# Procès-Verbal de Sprint Review 2 : Accueil Dynamique & Admin Catégories

## 1. Fiche d'Identification de la Séance
- **Sprint évalué :** Sprint 2 — Accueil Dynamique, Filtrage & Admin Catégories
- **Date & Modalité :** 2026-12-09 — Revue contradictoire sur Laravel 13 et maquettes Sprint 3
- **Participants :** Product Owner, Scrum Master, Lead Tech et Utilisateurs cibles
- **Sprint Goal rappelé :** Dynamiser l'accueil avec un carrousel Preline UI des 3 derniers articles, ajouter le filtrage public par catégorie et livrer le CRUD `/admin/categories`.

## 2. Démonstration Contradictoire de l'Incrément
- **Parcours 1 — Carrousel Preline UI (`/`):** Affichage des 3 derniers articles publiés avec contrôles *Précédent / Suivant* lisibles sur mobile et desktop.
- **Parcours 2 — Filtrage par catégorie (`/?category=`):** Filtrage par badges (*Tous*, *Laravel*, *Architecture*...) et état vide sur *DevOps* (`0` article) avec lien *Voir tous les articles*.
- **Parcours 3 — CRUD `/admin/categories` :** Liste avec compteur d'articles, création avec slug unique, édition et blocage explicite si la catégorie contient des articles.
- **Tests utilisateurs Design Thinking :**
  - **Résultat Sprint 2 :** Voir [test-utilisateur-sprint-2.md](../docs/design-thinking/test-utilisateur-sprint-2.md) — validé.
  - **Prototype Sprint 3 :** Voir [test-prototype-sprint-3.md](../docs/design-thinking/test-prototype-sprint-3.md) — [maquettes-sprint-3.md](../docs/conception/maquettes-sprint-3.md) validé avec ajustements.

## 3. Audit de Conformité à la Definition of Done (DoD)
- **Rapport DoD :** Voir [rapport-dod-sprint-2.md](../docs/qualite/rapport-dod-sprint-2.md) — tous les critères validés.
- **Tests PHPUnit & Build :** `27 passed (72 assertions)` en `3.46s`, `npm run build` OK en `4.43s`.

## 4. Bilan d'Acceptation des User Stories
- **US-02 — Carrousel et mise en avant (3 pts) :** **Acceptée**.
- **US-03A — Filtrage public par catégorie (2 pts) :** **Acceptée**.
- **US-03B — CRUD Admin `/admin/categories` (3 pts) :** **Acceptée**.
- **Vélocité acquise :** 8 Story Points (cumul : 10 Story Points).

## 5. Décision Collégiale : GO
- **Arbitrage :** **GO** — Le Product Owner autorise le lancement du **Sprint 3** (*Authentification, Profil Lauréat, Annuaire et Rédaction d'Articles avec Tags*).
