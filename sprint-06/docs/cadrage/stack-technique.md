# Dossier de Justification Rationnelle de la Stack Technique

## 1. Critères de Sélection
Chaque composant technique répond à cinq critères :
- **Productivité :** Livrer vite des tranches verticales sans réinventer les briques de base.
- **Sécurité native :** Protection intégrée contre les failles OWASP (CSRF, XSS, SQLi).
- **Maintenabilité :** Code lisible, modulaire et testable en couches.
- **Performance :** Faible empreinte mémoire et réponses rapides.
- **Pérennité :** Écosystème mature et documenté.

## 2. Composants Retenus & Justification

### Backend : PHP 8.5 & Laravel 13
- **Rôle :** Routage HTTP, validation FormRequest, logique métier en couche Service et API REST.
- **Justification :** Écosystème complet avec Eloquent ORM et requêtes préparées contre les injections SQL. Le conteneur IoC facilite l'injection de dépendances sous PHP 8.5.

### Base de Données : MySQL 8.0 (Exclusivement)
- **Rôle :** Persistance relationnelle des articles, catégories, tags, utilisateurs et rôles.
- **Justification :** Conformité ACID et intégrité référentielle via clés étrangères (`restrictOnDelete`, `cascadeOnDelete`). Les migrations versionnées gèrent les bases `blog_laureats` et `blog_laureats_test`.

### Interface UI : Tailwind CSS v4 & Preline UI
- **Rôle :** Design system responsive et composants accessibles.
- **Justification :** Approche Utility-First sans CSS monolithique. Preline UI fournit des composants prêts (navbar, cartes, carrousel, modales, badges) purgés par Vite.

### Réactivité & SPA : Alpine.js 3
- **Rôle :** Interactivité côté client et filtrage SPA asynchrone sans rechargement.
- **Justification :** Bibliothèque légère (~15 Ko) intégrée directement dans les vues Blade (`x-data`, `x-for`, `fetch()`), évitant la complexité d'un framework frontend séparé.

### Sécurité & API : Enum `UserRole`, Gates, Policies & Sanctum
- **Rôle :** Contrôle d'accès par rôles natifs, autorisations sur modèles et jetons d'API.
- **Justification :** Rôles typés par Enum PHP (`admin`, `moderator`, `laureate`, `student`), directives `@can`, `ArticlePolicy`, middleware `role` et API Resources JSON avec Laravel Sanctum, sans dépendance RBAC tierce superflue.

### Qualité & Outillage : PHPUnit 12, Composer, Vite & Git
- **Rôle :** Tests unitaires/feature (TDD Red-Green-Refactor), gestion des paquets et versioning.
- **Justification :** Exécution rapide avec `RefreshDatabase` sur MySQL de test, intégration VS Code (`recca0120.vscode-phpunit`) et conventions de branches par sprint (`sprint-N`).
