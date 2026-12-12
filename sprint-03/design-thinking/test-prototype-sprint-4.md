# Fiche Test Design Thinking : Prototype Sprint 4 (Cycle Éditorial & Statistiques)

## 1. Cadre du Test Prototype
- **Objet testé :** Prototypes HTML du Sprint 4 — Tableau de bord statistiques ([laureat-statistiques.html](../docs/conception/maquettes/laureat-statistiques.html)) et File de modération ([admin/moderation-etats.html](../docs/conception/maquettes/admin/moderation-etats.html)).
- **Date & Moment :** 2026-12-09 — Réalisé le jour de la Sprint Review 3 avant le Sprint Planning 4.
- **Référence :** [maquettes-sprint-4.md](../docs/conception/maquettes-sprint-4.md) et [ui-kit.md](../docs/conception/ui-kit.md).
- **Participants (Personas représentés) :**
  - **Sara (Lauréate) :** Test de la soumission à relecture et lecture du motif de renvoi.
  - **Karim (Modérateur) :** Test de validation (`Publier`) et de renvoi avec motif obligatoire.

## 2. Scénarios Testés sur les Prototypes
- **Scénario 1 — Soumission d'un brouillon :** Passer un article de `draft` à `review` en un clic.
- **Scénario 2 — Modération avec motif :** Refuser un renvoi sans motif, puis renvoyer avec un message explicite visible pour l'auteur.

## 3. Grille de Retours Design Thinking
- **Ce qui a plu (`+`) :**
  - Le bandeau rouge affichant le motif de renvoi directement sous le titre aide l'auteur à corriger vite.
  - Les 3 cartes de statistiques en haut du tableau de bord donnent une vue claire en un coup d'œil.
- **Points de friction (`-`) :**
  - Un bouton *Archiver* sur les articles déjà publiés aidera à retirer un article obsolète sans le supprimer.
- **Questions posées (`?`) :**
  - Peut-on réouvrir un article archivé pour le retravailler en brouillon ? (Oui, transition `archived -> draft`).
- **Idées & Ajustements retenus (`!`) :**
  - Ajouter le bouton *Archiver* pour les articles publiés et le bouton *Réouvrir en brouillon* sur les articles archivés au Sprint 4.

## 4. Verdict du Test
- **Statut :** **Prototype validé avec ajustements** pour le Sprint 4 (`US-06`, `US-10`, `US-13`).
