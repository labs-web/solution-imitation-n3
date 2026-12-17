# Rétrospective de Sprint 1 : Consultation Publique d'un Article

## 1. Fiche d'Identification de la Cérémonie
- **Sprint évalué :** Sprint 1 — Socle Persistant & Consultation Publique d'un Article
- **Date :** 2026-12-09
- **Participants :** Scrum Master, Lead Tech et Équipe de Développement
- **Cadre :** Bilan constructif orienté amélioration continue.

## 2. Bilan Réflexif (Les 4 Piliers)
- **Ce qui a bien fonctionné :**
  - Le cycle TDD (Red puis Green) a garanti le filtre `is_published` et la gestion 404 dès le premier essai.
  - La séparation MVC + Couche Service (`Contrôleur mince -> Service -> Eloquent`) a supprimé le code "passe-plat" inutile.
- **Ce qui a ralenti ou posé problème :**
  - L'absence de catégories empêche encore le visiteur de trier les articles par thème.
  - L'auteur est pour l'instant stocké en simple texte (`author_name`) avant la liaison avec la table `users`.
- **Ce qu'on a appris :**
  - Tester `ArticleService` directement sur MySQL de test (`RefreshDatabase`) est plus simple et plus fiable que des mocks de Repository.
- **Opportunités d'amélioration :**
  - Ajouter dès le Sprint 2 la table `categories`, le carrousel Preline UI et le filtrage par catégorie.

## 3. Plan d'Actions d'Amélioration Continue (Pour le Sprint 2)
- **Action 1 — Modélisation relationnelle amont :**
  - **Responsable :** Lead Tech.
  - **Critère de mesure :** Diagramme de classes et `erDiagram` validés avant d'écrire la migration `categories`.
- **Action 2 — Protection d'intégrité référentielle :**
  - **Responsable :** Équipe Backend (`db-migration` / `dev-back-end`).
  - **Critère de mesure :** Test PHPUnit prouvant qu'une catégorie contenant des articles ne peut pas être supprimée.

## 4. Actualisation des Règles d'Équipe
- Conserver les tests Unit et Feature dans `src/tests/` et exécuter `php artisan test` avant chaque Review.
