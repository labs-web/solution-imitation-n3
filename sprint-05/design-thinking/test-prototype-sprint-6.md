# Fiche Test Design Thinking : Prototype Sprint 6 (RBAC Utilisateurs)

## 1. Cadre du Test Prototype
- **Objet testé :** Maquette HTML de gestion des rôles RBAC ([admin/rbac-utilisateurs.html](../docs/conception/maquettes/admin/rbac-utilisateurs.html)).
- **Date & Moment :** 2026-12-09 — Réalisé le jour de la Sprint Review 5 avant le Sprint Planning 6.
- **Référence :** [maquettes-sprint-6.md](../docs/conception/maquettes-sprint-6.md).
- **Participants :** Karim (administrateur) et Sara (lauréate).

## 2. Scénarios Testés sur le Prototype
- **Scénario 1 — Attribution de rôle :** Promouvoir un utilisateur de `laureate` à `moderator` en un clic.

## 3. Grille de Retours Design Thinking
- **Ce qui a plu (`+`) :** Interface directe, liste lisible avec sélecteur des `4` rôles.
- **Points de friction (`-`) :** Prévoir un garde-fou pour qu'un administrateur ne puisse pas se retirer son propre rôle `admin` par erreur.
- **Questions posées (`?`) :** Quels liens du menu voient un `student` vs un `moderator` ? (Uniquement ceux autorisés via `@role` / `@can`).
- **Idées & Ajustements retenus (`!`) :** Empêcher l'auto-rétrogradation de l'admin connecté et fournir une page `errors/403.blade.php` soignée.

## 4. Verdict du Test
- **Statut :** **Prototype validé avec ajustements** pour le Sprint 6 (`US-08`).
