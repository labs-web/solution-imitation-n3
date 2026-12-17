# Rétrospective de Sprint 2 : Accueil Dynamique & Admin Catégories

## 1. Fiche d'Identification de la Cérémonie
- **Sprint évalué :** Sprint 2 — Accueil Dynamique, Filtrage & Admin Catégories
- **Date :** 2026-12-09
- **Participants :** Scrum Master, Lead Tech et Équipe de Développement
- **Cadre :** Inspection constructive orientée amélioration continue.

## 2. Bilan Réflexif (Les 4 Piliers)
- **Ce qui a bien fonctionné :**
  - La division de `US-03` en `US-03A` (public) et `US-03B` (admin) a clarifié les tests et les responsabilités.
  - Les maquettes HTML préalables (`sprint-2-accueil.html` et `admin/categories.html`) ont accéléré l'intégration Preline UI.
  - Le test réel sur MySQL a immédiatement détecté la collision d'index unique sur `categories.name`.
- **Ce qui a ralenti ou posé problème :**
  - Les maquettes HTML du Sprint 2 n'avaient pas été générées dès le Sprint 1 Discovery, ce qui a demandé un rattrapage au début du Sprint 2.
- **Ce qu'on a appris :**
  - Toujours fournir les prototypes HTML interactifs (public et admin) dans `docs/conception/maquettes-iteration-2/` dès la phase Discovery du sprint précédent.
  - Préfixer clairement les routes d'administration (`/admin/*`) facilite la future protection RBAC.
- **Opportunités d'amélioration :**
  - Protéger `/admin/categories` avec le middleware `auth` dès l'arrivée de l'authentification au Sprint 3.

## 3. Plan d'Actions d'Amélioration Continue (Pour le Sprint 3)
- **Action 1 — Maquettes HTML systématiques en Discovery :**
  - **Responsable :** Lead Tech.
  - **Critère de mesure :** Chaque écran du sprint suivant possède sa maquette HTML testable avant la Sprint Review.
- **Action 2 — Sécurisation des accès Admin & Auteurs :**
  - **Responsable :** Équipe de Développement.
  - **Critère de mesure :** Middleware `auth` sur `/admin/*` et tests `403` sur `ArticlePolicy` validés en PHPUnit.

## 4. Règles d'Équipe Actées
- Utiliser la syntaxe Mermaid 12.0.0+ `usecase-beta` pour les diagrammes de cas d'utilisation.
- Maintenir le rythme `npm run build` + `php artisan test` avant toute clôture de sprint.
