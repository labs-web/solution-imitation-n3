# Fiche Test Design Thinking : Incrément Sprint 2 (Accueil & Admin Catégories)

## 1. Cadre du Test Utilisateur
- **Objet testé :** Application Laravel 13 — Incrément Sprint 2 (`/` carrousel + filtres catégories, `/admin/categories` CRUD Catégories).
- **Date & Moment :** 2026-12-09 — Réalisé le jour de la Sprint Review 2 avec les utilisateurs cibles.
- **Référence :** [sprint-2.md](../../sprints/sprint-2.md) et [personas.md](../analyse/personas-iteration-1.md).
- **Participants (Personas représentés) :**
  - **Youssef (Apprenant) :** Test du carrousel et du filtrage sur mobile (`375px`) et desktop.
  - **Karim (Formateur / Admin) :** Test du CRUD `/admin/categories` (création, modification, suppression bloquée et libre).

## 2. Scénarios Testés par les Utilisateurs
- **Scénario 1 — Carrousel Preline UI (`/`):** Parcourir les 3 derniers articles avec *Précédent* et *Suivant*.
- **Scénario 2 — Filtrage par catégorie (`/?category=`):** Cliquer sur *Architecture*, puis sur *DevOps* (`0` article) pour vérifier l'état vide et *Voir tous les articles*.
- **Scénario 3 — Admin Catégories (`/admin/categories`):** Vérifier les compteurs d'articles, créer une catégorie, puis tenter de supprimer une catégorie liée à des articles.

## 3. Grille de Retours Design Thinking
- **Ce qui a plu (`+`) :**
  - Boutons *Précédent / Suivant* au-dessus du carrousel très lisibles sur mobile sans cacher les titres.
  - Le compteur d'articles dans `/admin/categories` prévient avant de cliquer sur *Supprimer*.
  - Message d'erreur clair lorsque la suppression est bloquée (`restrictOnDelete` + `DomainException`).
- **Points de friction (`-`) :**
  - `/admin/categories` est encore accessible sans connexion avant la mise en place de l'authentification au Sprint 3.
  - Le filtre sur `/` recharge la page ; un filtrage instantané sans rechargement sera apprécié plus tard (prevu en Sprint 5).
- **Questions posées (`?`) :**
  - Quand `/admin/categories` sera-t-il réservé aux comptes connectés et administrateurs ?
- **Idées & Décisions (`!`) :**
  - Protéger `/admin/categories` par le middleware `auth` dès le Sprint 3 (`US-04`), puis par Spatie RBAC au Sprint 6 (`US-08`).

## 4. Verdict du Test
- **Statut :** **Validé par les utilisateurs** (`US-02`, `US-03A`, `US-03B` acceptées).
