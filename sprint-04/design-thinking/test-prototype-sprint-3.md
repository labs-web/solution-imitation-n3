# Fiche Test Design Thinking : Prototype Sprint 3 (Auth, Profil & Articles + Tags)

## 1. Cadre du Test Prototype
- **Objet testé :** Prototypes HTML du Sprint 3 — Connexion/Profil/Annuaire ([auth-profil.html](../docs/conception/maquettes/auth-profil.html)) et Rédaction d'article avec tags ([admin/articles-create.html](../docs/conception/maquettes/admin/articles-create.html)).
- **Date & Moment :** 2026-12-09 — Réalisé le jour de la Sprint Review 2 avant le Sprint Planning 3.
- **Référence :** [maquettes-sprint-3.md](../docs/conception/maquettes-sprint-3.md) et [ui-kit.md](../docs/conception/ui-kit.md).
- **Participants (Personas représentés) :**
  - **Sara (Lauréate Auteure) :** Test de la connexion, édition du profil et rédaction d'article avec tags.
  - **Youssef (Apprenant) :** Test de la fiche annuaire d'un lauréat.

## 2. Scénarios Testés sur les Prototypes
- **Scénario 1 — Connexion & Profil :** Se connecter, modifier sa biographie, sa promotion et ses liens LinkedIn/GitHub.
- **Scénario 2 — Annuaire :** Consulter la carte publique d'un lauréat.
- **Scénario 3 — Rédaction d'article avec tags :** Choisir une catégorie, sélectionner plusieurs tags et vérifier l'estimation du temps de lecture.

## 3. Grille de Retours Design Thinking
- **Ce qui a plu (`+`) :**
  - La sélection des tags par badges cliquables est simple et rapide.
  - L'estimation automatique du temps de lecture rassure l'auteur pendant la rédaction.
- **Points de friction (`-`) :**
  - Sara souhaite voir un rappel clair des règles de mot de passe lors de l'inscription.
  - Dans l'annuaire, il faut afficher le nombre d'articles publiés par chaque lauréat.
- **Questions posées (`?`) :**
  - Un lauréat peut-il modifier l'article d'un autre auteur ? (Non, bloqué par `ArticlePolicy` -> HTTP `403`).
- **Idées & Ajustements retenus (`!`) :**
  - Afficher le compteur d'articles sur chaque fiche de l'annuaire (`/laureats`).
  - Afficher un message de validation clair sur le mot de passe et sur les erreurs `FormRequest`.

## 4. Verdict du Test
- **Statut :** **Prototype validé avec ajustements** pour le Sprint 3 (`US-04`, `US-05`, `US-09`).
