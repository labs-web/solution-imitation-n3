# Rapport de Conformité DoD : Sprint 1

## 1. Fiche d'Identification
- **Sprint :** Sprint 1 — Socle Persistant & Consultation Publique d'un Article
- **Date :** 2026-12-09
- **Responsable :** Lead Tech & Équipe de Développement

## 2. Contrôles Techniques & Qualité
- **Architecture MVC + Couche Service :**
  - `HomeController` et `ArticleController` restent minces (aucune requête Eloquent directe).
  - `ArticleService` encapsule le listing, la lecture avec erreur 404 et interroge directement le modèle `Article`.
- **Base de données MySQL :**
  - Migration `create_articles_table` exécutée sur `blog_laureats_s1` et `blog_laureats_s1_test`.
  - Seeder `ArticleSeeder` insérant 6 articles (5 publiés, 1 brouillon non publié).
- **Tests Automatisés (`php artisan test`) :**
  - `11 passed (23 assertions)` en `2.76s`, `0` échec, `0` erreur.
  - Couverture vérifiée : `ArticleServiceTest` (5 tests sur MySQL de test), `ArticleConsultationTest` (4 tests Feature avec `RefreshDatabase`), `HelloWorldTest` et `ExampleTest`.
- **Frontend & Build (`npm run build`) :**
  - Compilation Vite réussie en `2.85s` (Tailwind CSS v4 + Preline UI + Alpine.js).
  - Vues responsives `home.blade.php`, `articles/show.blade.php` et `errors/404.blade.php`.
- **Documentation & Liens :** UTF-8 sans BOM, <= 150 lignes, zéro tableau dans les docs Scrum, zéro mention au flux interne et liens relatifs valides.
