# Fiche Test Design Thinking : Prototype Sprint 5 (Recherche SPA & Jetons API)

## 1. Cadre du Test Prototype
- **Objet testé :** Prototypes HTML du Sprint 5 — Recherche SPA ([sprint-5-recherche-spa.html](../docs/conception/maquettes/sprint-5-recherche-spa.html)) et Gestion des jetons Sanctum ([admin/api-tokens.html](../docs/conception/maquettes/admin/api-tokens.html)).
- **Date & Moment :** 2026-12-09 — Réalisé le jour de la Sprint Review 4 avant le Sprint Planning 5.
- **Référence :** [maquettes-sprint-5.md](../docs/conception/maquettes-sprint-5.md) et [ui-kit.md](../docs/conception/ui-kit.md).
- **Participants (Personas représentés) :**
  - **Youssef (Apprenant) :** Test de la recherche instantanée par mot-clé et catégorie.
  - **Sara (Lauréate) :** Test de génération et révocation d'un jeton API Sanctum.

## 2. Scénarios Testés sur les Prototypes
- **Scénario 1 — Recherche texte + catégorie :** Taper un mot-clé dans le champ de recherche et combiner avec un badge de catégorie.
- **Scénario 2 — Génération de jeton API :** Créer un jeton nommé, voir le secret affiché une seule fois, puis révoquer le jeton.

## 3. Grille de Retours Design Thinking
- **Ce qui a plu (`+`) :**
  - Le compteur de résultats mis à jour en temps réel rassure pendant la frappe.
  - L'encadré vert qui rappelle que le secret n'est affiché qu'une seule fois est très clair.
- **Points de friction (`-`) :**
  - Ajouter un bouton *Effacer les filtres* quand aucun article ne correspond à la recherche.
- **Questions posées (`?`) :**
  - Peut-on aussi filtrer par tag via l'API `/api/v1/articles?tag=...` ? (Oui, prévu dans `US-07`).
- **Idées & Ajustements retenus (`!`) :**
  - Ajouter un bouton *Réinitialiser* dans l'état vide SPA et exposer le filtre `?tag=` dans `GET /api/v1/articles`.

## 4. Verdict du Test
- **Statut :** **Prototype validé avec ajustements** pour le Sprint 5 (`US-07`, `US-11`).
