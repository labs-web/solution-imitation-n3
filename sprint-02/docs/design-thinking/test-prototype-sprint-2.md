# Fiche Test Design Thinking : Prototype Sprint 2 (Carrousel & Catégories)

## 1. Cadre du Test Prototype
- **Objet testé :** Prototypes HTML et spécification UX du Sprint 2 — Carrousel Preline UI ([sprint-2-accueil.html](../conception/maquettes-iteration-2/sprint-2-accueil.html)) et CRUD Admin Catégories ([admin/categories.html](../conception/maquettes-iteration-2/admin/categories.html)).
- **Date & Moment :** 2026-12-09 — Réalisé le jour de la Sprint Review 1 avant le Sprint Planning 2.
- **Référence :** [maquettes-sprint-2.md](../conception/maquettes-sprint-2.md) et [ui-kit.md](../conception/ui-kit-iteration-1.md).
- **Participants (Personas représentés) :**
  - **Youssef (Apprenant) :** Test du carrousel et du filtrage par catégorie sur mobile et desktop.
  - **Karim (Formateur / Modérateur) :** Test du parcours de gestion des catégories (création, modification, suppression).

## 2. Scénarios Testés sur le Prototype
- **Scénario 1 — Carrousel des derniers articles :** Naviguer entre les 3 articles récents avec les boutons Précédent et Suivant.
- **Scénario 2 — Filtrage par catégorie :** Cliquer sur un badge coloré, vérifier la grille filtrée et tester le cas d'une catégorie sans article.
- **Scénario 3 — CRUD Catégories :** Créer une catégorie avec nom, couleur et description, puis tester la suppression d'une catégorie contenant déjà des articles.

## 3. Grille de Retours Design Thinking
- **Ce qui a plu (`+`) :**
  - Les badges colorés permettent de repérer le thème d'un article au premier coup d'œil.
  - Le bouton *Voir tous les articles* dans l'état vide évite à l'apprenant de rester bloqué.
  - L'écran d'administration des catégories reste simple et épuré.
- **Points de friction (`-`) :**
  - Sur petit écran (`375px`), les flèches du carrousel ne doivent pas masquer le titre de l'article.
  - Lors d'une tentative de suppression d'une catégorie liée à des articles, l'utilisateur veut un message d'explication clair.
- **Questions posées (`?`) :**
  - Le badge de la catégorie sélectionnée reste-t-il mis en évidence après le clic ?
  - Peut-on voir le nombre d'articles rattachés directement dans la liste des catégories ?
- **Idées & Ajustements retenus (`!`) :**
  - Afficher le compteur d'articles par catégorie dans la liste CRUD.
  - Afficher une alerte explicite si la suppression est bloquée (`restrictOnDelete`).
  - Garder le badge actif clairement surligné dans la barre de filtres.

## 4. Verdict du Test
- **Statut :** **Prototype validé avec ajustements** pour le Sprint 2.
- **Suite :** Intégrer ces ajustements dans le développement du Sprint 2 (`US-02`, `US-03A` et `US-03B`).
