# Procès-Verbal de Sprint Review 3 : Auth, Annuaire & Articles avec Tags

## 1. Fiche d'Identification de la Séance
- **Sprint évalué :** Sprint 3 — Auth, Profil Lauréat, Annuaire & Articles avec Tags Many-to-Many
- **Date & Modalité :** 2026-12-09 — Revue contradictoire sur Laravel 13 et prototypes Sprint 4
- **Participants :** Product Owner, Scrum Master, Lead Tech et Utilisateurs cibles
- **Sprint Goal rappelé :** Permettre aux lauréats de s'authentifier, gérer leur profil et rédiger leurs articles avec tags (`ArticlePolicy`), protéger `/admin/categories` par `auth` et ouvrir `/laureats`.

## 2. Démonstration Contradictoire de l'Incrément
- **Parcours 1 — Auth, Profil & Sécurité Admin :** Inscription, connexion, mise à jour profil et redirection `/admin/categories` -> `/login` pour un invité.
- **Parcours 2 — Annuaire (`/laureats` & `/laureats/{id}`) :** Affichage des compteurs d'articles publiés, bio, liens LinkedIn/GitHub et articles associés.
- **Parcours 3 — Rédaction (`/dashboard/articles`) & `ArticlePolicy` :** Création/édition avec tags `N..N` (`sync()`) et blocage HTTP `403` sur l'article d'un autre auteur.
- **Tests utilisateurs Design Thinking :**
  - **Résultat Sprint 3 :** Voir [test-utilisateur-sprint-3.md](../docs/design-thinking/test-utilisateur-sprint-3.md) — validé.
  - **Prototype Sprint 4 :** Voir [test-prototype-sprint-4.md](../docs/design-thinking/test-prototype-sprint-4.md) — [maquettes-sprint-4.md](../docs/conception/maquettes-sprint-4.md) validé avec ajustements.

## 3. Audit de Conformité à la Definition of Done (DoD)
- **Rapport DoD :** Voir [rapport-dod-sprint-3.md](../docs/qualite/rapport-dod-sprint-3.md) — tous les critères validés.
- **Tests PHPUnit & Build :** `45 passed (138 assertions)` en `5.24s`, `npm run build` OK en `2.27s`.

## 4. Bilan d'Acceptation des User Stories
- **US-04 — Authentification et profil lauréat (3 pts) :** **Acceptée**.
- **US-05 — Rédaction d'articles avec tags N-N et Policy (5 pts) :** **Acceptée**.
- **US-09 — Fiche publique et annuaire des lauréats (3 pts) :** **Acceptée**.
- **Vélocité acquise :** 11 Story Points (cumul : 21 Story Points).

## 5. Décision Collégiale : GO
- **Arbitrage :** **GO** — Le Product Owner autorise le lancement du **Sprint 4** (*Cycle Éditorial par Machine à États, Middlewares & Statistiques*).
