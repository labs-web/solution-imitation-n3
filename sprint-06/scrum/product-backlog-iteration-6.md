# Product Backlog : Blog des Lauréats

## 1. Règles de Gestion du Backlog
Le backlog s'appuie sur [la Vision Produit](../docs/produit/vision-produit.md) et [les Personas](../docs/analyse/personas.md).
- **Format US :** "En tant que [Persona], je souhaite [Action] afin de [Bénéfice]".
- **Critères INVEST :** Indépendante, Négociable, Valeur, Estimable (Fibonacci), Petite, Testable.
- **Priorisation MoSCoW :** Must Have, Should Have, Could Have, Won't Have.

## 2. Épopées Métier (Epics)
- **Epic 1 — Consultation Publique & Recherche SPA :** Accueil, lecture, catégories, tags et recherche Alpine.js.
- **Epic 2 — Auteurs & Profils :** Inscription, connexion, fiche lauréat et annuaire.
- **Epic 3 — Rédaction & Cycle Éditorial :** CRUD articles, tags Many-to-Many et machine à états.
- **Epic 4 — Administration, RBAC Natif & API :** Modération, catégories/tags, rôles natifs (`UserRole`, Gates) et API Sanctum.

## 3. Backlog Ordonné (MoSCoW)

### Must Have (Cœur du Produit)
- **US-01 — Lecture d'un article complet (Epic 1, 2 pts) :**
  - En tant que Youssef, je souhaite lire un article publié complet afin de comprendre ses détails techniques. (Erreur 404 si absent ou non publié).
- **US-02 — Liste et carrousel d'articles publiés (Epic 1, 3 pts) :**
  - En tant que Youssef, je souhaite voir les derniers articles sur l'accueil afin de suivre les parutions. (Carrousel de 3 articles, pagination à 9/page).
- **US-03A — Filtrage public des articles par catégorie (Epic 1, 2 pts) :**
  - En tant que Youssef, je souhaite filtrer les articles par catégorie afin de cibler un sujet.
- **US-03B — CRUD Administration des Catégories `/admin/categories` (Epic 4, 3 pts) :**
  - En tant que Karim, je souhaite gérer les catégories dans `/admin/categories` afin de classer le blog. (Compteur d'articles et blocage si articles liés).
- **US-04 — Authentification et profil lauréat (Epic 2, 3 pts) :**
  - En tant que Sara, je souhaite me connecter et éditer mon profil afin de contribuer sur le blog. (CSRF et Bcrypt).
- **US-05 — Rédaction d'articles avec tags Many-to-Many (Epic 3, 5 pts) :**
  - En tant que Sara, je souhaite créer et modifier mes articles avec des tags afin de les classer. (Validation `FormRequest` et `ArticlePolicy`).
- **US-06 — Cycle éditorial et machine à états (Epic 3, 5 pts) :**
  - En tant que Sara, je souhaite sauver un brouillon puis le soumettre afin de le faire relire. (`draft -> review -> published -> archived`).
- **US-07 — Recherche et filtrage SPA Alpine.js via API REST (Epic 1 & 4, 5 pts) :**
  - En tant que Youssef, je souhaite filtrer sans recharger la page afin de chercher vite. (Endpoints `/api/v1/articles` et `ArticleResource`).
- **US-08 — Modération et contrôle d'accès RBAC natif (Epic 4, 5 pts) :**
  - En tant que Karim, je souhaite contrôler l'accès par rôles (`admin`, `moderator`, `laureate`, `student`) via Enum `UserRole`, Gates et middleware sans paquet externe.

### Should Have (Consolidation)
- **US-09 — Fiche publique et annuaire des lauréats (Epic 2, 3 pts) :**
  - En tant que Youssef, je souhaite voir l'annuaire des lauréats afin de consulter leurs parcours. (Bio, compétences, LinkedIn, GitHub).
- **US-10 — Estimation du temps de lecture (Epic 1, 1 pt) :**
  - Calcul automatique à 200 mots par minute affiché sur chaque article.
- **US-11 — Authentification API par jetons Sanctum (Epic 4, 3 pts) :**
  - Création et révocation de Personal Access Tokens avec abilities sur `/api/v1/*`.

### Could Have (Confort)
- **US-12 — Boutons de partage rapide (Epic 1, 2 pts) :**
  - Liens de partage LinkedIn et X sans script externe lourd.
- **US-13 — Statistiques de vues auteur (Epic 3, 2 pts) :**
  - Compteur de vues affiché dans le tableau de bord de l'auteur.

### Won't Have (Exclu du Cycle Actif)
- **US-14 :** Application mobile native Android (Kotlin/Compose) et packaging NativePHP.
- **US-15 :** Messagerie temps réel entre usagers et paiements en ligne.

## 4. Definition of Done (DoD) de Référence
- Architecture MVC + Service Layer respectant PSR-12 et zéro duplication.
- Validation `FormRequest`, protection CSRF/XSS et autorisations `Policy` / `Gate` & middleware `role`.
- Tests unitaires et feature PHPUnit à 100% avec `RefreshDatabase` sur MySQL de test.
- Interface responsive Tailwind CSS / Preline UI vérifiée et Sprint Review validée.
