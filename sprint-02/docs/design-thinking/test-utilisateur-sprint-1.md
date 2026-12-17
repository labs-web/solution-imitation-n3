# Fiche Test Design Thinking : Incrément Sprint 1 (Consultation d'Article)

## 1. Cadre du Test Utilisateur
- **Objet testé :** Application Laravel 13 — Incrément Sprint 1 (`/` accueil, `/articles/{id}` détail, erreur `404`).
- **Date & Moment :** 2026-12-09 — Réalisé le jour de la Sprint Review 1 avec les utilisateurs cibles.
- **Référence :** [sprint-1.md](../../sprints/sprint-1.md) et [personas.md](../analyse/personas-iteration-1.md).
- **Participants (Personas représentés) :**
  - **Youssef (Apprenant) :** Test de lecture rapide sur mobile et poste de travail.
  - **Sara (Lauréate) :** Vérification du rendu éditorial des articles publiés.
  - **Karim (Formateur / Modérateur) :** Contrôle du masquage des brouillons (`draft`) et de la page `404`.

## 2. Scénarios Testés par les Utilisateurs
- **Scénario 1 — Découvrir les articles sur `/` :** Parcourir la liste des 5 articles publiés et vérifier qu'aucun brouillon n'apparaît.
- **Scénario 2 — Lire un article complet (`/articles/{id}`) :** Ouvrir un article, lire le contenu, l'auteur, la date et le temps de lecture, puis revenir à l'accueil.
- **Scénario 3 — Gérer une erreur (`/articles/999`) :** Saisir un identifiant inexistant ou un brouillon et vérifier la clarté de la page `404`.

## 3. Grille de Retours Design Thinking
- **Ce qui a plu (`+`) :**
  - Lecture agréable et responsive sur mobile (`375px`) et ordinateur.
  - Affichage utile du temps de lecture estimé et du lien de retour vers l'accueil.
  - Page `404` claire en français avec bouton de retour direct.
- **Points de friction (`-`) :**
  - Sans filtre ni carrousel sur l'accueil, la recherche d'un sujet précis devient longue dès que la liste grandit.
  - L'absence d'affichage de catégorie rend le classement visuel incomplet.
- **Questions posées (`?`) :**
  - Comment filtrer les articles par thème (*Laravel*, *Carrière*, *Entretiens*) ?
  - Quels articles récents seront mis en avant en haut de la page d'accueil ?
- **Idées & Décisions (`!`) :**
  - Confirmer la priorité haute du carrousel des 3 derniers articles (`US-02`) et du filtrage par catégorie (`US-03`) pour le Sprint 2.

## 4. Verdict du Test
- **Statut :** **Validé par les utilisateurs** (`US-01` conforme aux attentes de lecture publique).
- **Suite :** Alimenter la priorisation du Sprint 2 dans [backlog-refinement-s2.md](../../scrum/backlog-refinement-s2.md).
