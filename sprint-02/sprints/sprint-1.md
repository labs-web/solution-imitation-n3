# Feuille d'Engagement : Sprint 1 — Consultation Publique d'un Article

## 1. Fiche d'Identification du Sprint 1
- **Sprint :** Sprint 1 — Socle Persistant & Consultation Publique d'un Article
- **Timebox :** 10 jours ouvrés (80 heures indicatives)
- **Sprint Goal :** Permettre aux visiteurs de consulter les articles publiés sous Laravel 13 connecté à MySQL, avec architecture en couches et gestion propre des erreurs 404.
- **Équipe & Rôles :** Product Owner, Scrum Master et Lead Tech / Développeurs Laravel 13.
- **Capacité :** 80 heures.

## 2. Périmètre Sélectionné (Sprint Backlog)
- **US-01 — Lecture d'un article complet (2 Story Points) :**
  - En tant que Youssef, je souhaite lire un article publié complet afin de comprendre ses détails techniques.
  - **Critères d'acceptation :**
    - La page affiche titre, auteur, date, temps de lecture et contenu complet.
    - La page d'accueil liste les articles publiés du plus récent au plus ancien.
    - Un identifiant inexistant ou non publié retourne une erreur HTTP 404 claire.

## 3. Découpage en Tâches Techniques (Granularité <= 8h)
- **T1.1 — Modélisation UML Contexte & Cas d'Utilisation (3h) :** Rédiger `docs/conception/uml-contexte-usecases.md`.
- **T1.2 — Architecture en couches & ADR-01 (4h) :** Rédiger `docs/architecture/architecture-initiale.md` et `adr-01-consultation-article.md`.
- **T1.3 — Migration MySQL, Modèle Article & Seeder (4h) :** Créer table `articles`, modèle `Article`, factory et seeder (6 articles).
- **T1.4 — Couche Service Métier (`ArticleService`) (4h) :** Implémenter `ArticleService` communiquant directement avec le modèle `Article` (injection dans les contrôleurs).
- **T1.5 — Contrôleurs minces, Vues Blade Preline UI & 404 (6h) :** Coder `HomeController`, `ArticleController`, `layouts/app`, `home`, `articles/show` et `errors/404`.
- **T1.6 — Suite de Tests PHPUnit Unit & Feature (4h) :** Écrire et valider `ArticleServiceTest` et `ArticleConsultationTest` sur MySQL de test.
- **T1.7 — Discovery Sprint 2, DoD, Review 1 & Rétrospective 1 (5h) :** Affiner S2, maquette S2, rapport DoD, PV Review 1 et Rétrospective 1.

## 4. Definition of Done (DoD) du Sprint 1
- Architecture en couches respectée (zéro requête SQL dans les contrôleurs).
- Base MySQL migrée et seedée sans erreur (`blog_laureats` et `blog_laureats_test`).
- 100% des tests PHPUnit (Unit et Feature) et `npm run build` passent sans erreur.
- Rendu responsive vérifié sur mobile et desktop avec Tailwind CSS et Preline UI.
- Erreur 404 personnalisée retournée pour tout article absent ou non publié.

## 5. Risques & Mitigation
- **Risque d'oubli du filtre publié :** Centraliser le filtre dans le scope `Article::published()` et le couvrir par un test Feature 404.
