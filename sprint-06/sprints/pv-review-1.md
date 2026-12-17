# Procès-Verbal de Sprint Review 1 : Consultation d'Article

## 1. Fiche d'Identification de la Séance
- **Sprint évalué :** Sprint 1 — Socle Persistant & Consultation Publique d'un Article
- **Date & Modalité :** 2026-12-09 — Revue contradictoire sur l'application Laravel 13
- **Participants :** Product Owner, Scrum Master et Lead Tech / Équipe de Développement
- **Sprint Goal rappelé :** Permettre aux visiteurs de consulter les articles publiés sous Laravel 13 connecté à MySQL, avec architecture en couches et gestion propre des erreurs 404.

## 2. Démonstration Contradictoire de l'Incrément
- **Parcours 1 — Page d'accueil (`/`) :** Affichage des 5 articles publiés depuis MySQL par ordre antéchronologique ; le brouillon reste masqué.
- **Parcours 2 — Détail d'article (`/articles/{id}`) :** Affichage complet avec auteur, date, temps de lecture et retour vers l'accueil.
- **Parcours 3 — Résilience 404 :** L'accès à un identifiant inexistant ou à l'article brouillon retourne la page `errors/404.blade.php` (HTTP 404).
- **Tests utilisateurs Design Thinking :**
  - **Résultat Sprint 1 :** Voir [test-utilisateur-sprint-1.md](../docs/design-thinking/test-utilisateur-sprint-1.md) — validé par les utilisateurs (besoin de filtre confirmé).
  - **Prototype Sprint 2 :** Voir [test-prototype-sprint-2.md](../docs/design-thinking/test-prototype-sprint-2.md) — [maquettes-sprint-2.md](../docs/conception/maquettes-sprint-2.md) validé avec ajustements (compteur d'articles et alerte de suppression).

## 3. Audit de Conformité à la Definition of Done (DoD)
- **Rapport DoD :** Voir [rapport-dod-sprint-1.md](../docs/qualite/rapport-dod-sprint-1.md) — tous les critères sont validés.
- **Tests PHPUnit :** `11 passed (23 assertions)`, build Vite OK en `2.85s`.

## 4. Bilan d'Acceptation des User Stories
- **US-01 — Lecture d'un article complet (2 Story Points) :** **Acceptée**.
- **Vélocité acquise :** 2 Story Points.

## 5. Décision Collégiale : GO
- **Arbitrage :** **GO** — L'incrément Sprint 1 satisfait la DoD et le Product Owner autorise le lancement du **Sprint 2** (*Page d'Accueil Dynamique & CRUD Catégories*).
