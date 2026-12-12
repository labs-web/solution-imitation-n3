# Fiche Test Utilisateur Design Thinking : Sprint 6 (Rôles Natifs & Finitions)

## 1. Contexte du Test
- **Sprint évalué :** Sprint 6 — RBAC Natif (`UserRole`), `/admin/users` & Partage Social
- **Objet testé :** Attribution des rôles sur `/admin/users`, protection `403` sur `/admin/*`, page `errors/403` et boutons de partage LinkedIn/X.
- **Testeurs :** Formateur administrateur (`karim@solicode.ma`), Modératrice (`amina@solicode.ma`), Lauréat (`sara@solicode.ma`) et Apprenant (`nouveau@solicode.ma`).

## 2. Scénarios Observés
- **Scénario 1 — Administrateur (`karim@solicode.ma`) sur `/admin/users` :**
  - Le formateur change le rôle d'un apprenant en modérateur en deux clics et voit immédiatement le badge mis à jour.
  - Le blocage de l'auto-rétrogradation admin rassure l'utilisateur contre toute fausse manipulation.
- **Scénario 2 — Lauréat / Apprenant face aux routes protégées :**
  - Les liens d'administration disparaissent automatiquement grâce à `@can(...)`.
  - En tapant `/admin/categories` manuellement dans l'URL, l'écran français `403 — Accès refusé` propose un retour direct vers l'accueil.
- **Scénario 3 — Partage d'article (`US-12`) :**
  - Les liens LinkedIn et X s'ouvrent proprement dans un nouvel onglet sans ralentir la page.

## 3. Score SUS & Décision
- **Score SUS mesuré :** `92 / 100` — Validé sans friction.
