# Fiche Test Design Thinking : Incrément Sprint 3 (Auth, Annuaire & Articles + Tags)

## 1. Cadre du Test Utilisateur
- **Objet testé :** Application Laravel 13 — Incrément Sprint 3 (`/register`, `/login`, `/profile`, `/laureats`, `/dashboard/articles`, protection `auth` sur `/admin/categories`).
- **Date & Moment :** 2026-12-09 — Réalisé le jour de la Sprint Review 3 avec les utilisateurs cibles.
- **Référence :** [sprint-3.md](../sprints/sprint-3.md) et [personas.md](../docs/analyse/personas.md).
- **Participants (Personas représentés) :**
  - **Sara (Lauréate) :** Inscription, édition de profil, rédaction d'un article avec tags et test `403` sur l'article d'un autre auteur.
  - **Youssef (Apprenant) :** Consultation de l'annuaire `/laureats` et des fiches lauréats.

## 2. Scénarios Testés par les Utilisateurs
- **Scénario 1 — Inscription, Profil & Protection Admin :** Créer un compte, éditer la bio/LinkedIn/GitHub et vérifier qu'un invité est redirigé depuis `/admin/categories`.
- **Scénario 2 — Annuaire (`/laureats` et `/laureats/{id}`) :** Repérer le nombre d'articles publiés et consulter la fiche complète d'un lauréat.
- **Scénario 3 — Espace Rédaction (`/dashboard/articles`) :** Rédiger un article avec plusieurs tags `#Laravel 13` / `#PHPUnit` et vérifier les badges sur `/`.

## 3. Grille de Retours Design Thinking
- **Ce qui a plu (`+`) :**
  - Le compteur d'articles sur `/laureats` et les liens directs depuis les cartes d'articles rendent la navigation fluide.
  - Les messages d'erreur clairs sur le mot de passe (`8` caractères minimum) facilitent l'inscription.
- **Points de friction (`-`) :**
  - Un lauréat publie directement son article sans passer par une étape de relecture modérée.
  - L'auteur ne voit pas encore combien de lectures a reçues son article.
- **Questions posées (`?`) :**
  - Quand arrivera la validation par un modérateur avant publication ?
- **Idées & Décisions (`!`) :**
  - Introduire la machine à états (`draft -> review -> published -> archived`) et le compteur de vues au Sprint 4 (`US-06` et `US-13`).

## 4. Verdict du Test
- **Statut :** **Validé par les utilisateurs** (`US-04`, `US-05`, `US-09` acceptées).
