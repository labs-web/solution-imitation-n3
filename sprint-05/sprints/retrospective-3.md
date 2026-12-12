# Rétrospective de Sprint 3 : Auth, Annuaire & Articles avec Tags

## 1. Fiche d'Identification de la Cérémonie
- **Sprint évalué :** Sprint 3 — Auth, Profil Lauréat, Annuaire & Articles avec Tags
- **Date :** 2026-12-09
- **Participants :** Scrum Master, Lead Tech et Équipe de Développement
- **Cadre :** Inspection constructive orientée amélioration continue.

## 2. Bilan Réflexif (Les 4 Piliers)
- **Ce qui a bien fonctionné :**
  - L'authentification native (`AuthController` + `UserService`) est restée simple, rapide à tester et sans conflit CSS avec Tailwind v4.
  - Les tests `403` sur `ArticlePolicy` ont immédiatement garanti l'isolation des articles par auteur.
  - L'ajustement précoce des maquettes HTML S4 a évité tout retard en Discovery.
- **Ce qui a ralenti ou posé problème :**
  - Lorsque `ArticleFactory` créait un `User` aléatoire, le champ caché `author_name` pouvait différer de `$article->user->name` dans un ancien test S1.
- **Ce qu'on a appris :**
  - Toujours synchroniser `author_name` lors de la mise à jour du profil et tester la non-régression dès la modification des vues partagées.
- **Opportunités d'amélioration :**
  - Préparer des transitions d'états strictement typées avec un Enum PHP `ArticleStatus` dès le Sprint 4.

## 3. Plan d'Actions d'Amélioration Continue (Pour le Sprint 4)
- **Action 1 — Machine à états testable unitairement :**
  - **Responsable :** Lead Tech.
  - **Critère de mesure :** 100% des transitions valides et invalides couvertes par `ArticleStateServiceTest`.
- **Action 2 — Relecture des vues après chaque sprint :**
  - **Responsable :** Équipe de Développement.
  - **Critère de mesure :** Exécuter `npm run build` puis `php artisan test` après chaque modification Blade.

## 4. Règles d'Équipe Actées
- Toute action protégée par Policy renvoie HTTP `403` et dispose d'un test Feature dédié.
- Les maquettes HTML N+1 sont validées en séance lors de la Sprint Review.
