# Fiche Test Design Thinking : Incrément Sprint 4 (Cycle Éditorial & Statistiques)

## 1. Cadre du Test Utilisateur
- **Objet testé :** Application Laravel 13 — Incrément Sprint 4 (`/dashboard/articles` états + stats, `/admin/moderation`, middleware `active.profile`, compteur de vues sur `/articles/{id}`).
- **Date & Moment :** 2026-12-09 — Réalisé le jour de la Sprint Review 4 avec les utilisateurs cibles.
- **Référence :** [sprint-4.md](../sprints/sprint-4.md) et [personas.md](../docs/analyse/personas.md).
- **Participants (Personas représentés) :**
  - **Sara (`sara@solicode.ma`) :** Soumission d'un brouillon, lecture du motif de renvoi et suivi des vues.
  - **Karim (`karim@solicode.ma`) :** Validation ou renvoi d'articles dans `/admin/moderation`.
  - **Youssef (`nouveau@solicode.ma`) :** Vérification de la redirection vers `/profile` si promotion vide.

## 2. Scénarios Testés par les Utilisateurs
- **Scénario 1 — Brouillon -> Relecture -> Publication :** Créer un brouillon, soumettre à relecture et valider depuis `/admin/moderation`.
- **Scénario 2 — Renvoi avec motif & Statistiques :** Renvoyer un article avec un motif, puis vérifier son affichage dans `/dashboard/articles` et l'incrément des vues sur `/articles/{id}`.
- **Scénario 3 — Garde Middleware `active.profile` :** Tenter d'ouvrir `/admin/moderation` avec `nouveau@solicode.ma`.

## 3. Grille de Retours Design Thinking
- **Ce qui a plu (`+`) :**
  - Le bandeau rouge du motif de renvoi aide l'auteur à corriger immédiatement son brouillon.
  - Les comptes de test prêts listés dans `src/README.md` permettent de tester chaque rôle en `10` secondes.
- **Points de friction (`-`) :**
  - Sur la page d'accueil, les apprenants aimeraient aussi taper un mot-clé pour chercher un article sans recharger la page.
- **Questions posées (`?`) :**
  - Quand la recherche instantanée Alpine.js et l'API REST seront-elles disponibles ?
- **Idées & Décisions (`!`) :**
  - Prioriser la recherche SPA Alpine.js (`US-07`) et les endpoints Sanctum (`US-11`) au Sprint 5.

## 4. Verdict du Test
- **Statut :** **Validé par les utilisateurs** (`US-06`, `US-10`, `US-13` acceptées).
