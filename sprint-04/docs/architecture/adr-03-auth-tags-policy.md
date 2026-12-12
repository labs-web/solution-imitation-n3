# ADR-03 : Authentification Native, Tags Many-to-Many et `ArticlePolicy`

- **Statut :** Accepté (2026-12-09 — Sprint 3)
- **Contexte :** Le Sprint 3 ajoute les comptes lauréats (`US-04`), l'annuaire public `/laureats` (`US-09`) et la rédaction d'articles avec tags (`US-05`). Il sécurise aussi `/admin/categories`.
- **Problème :** Comment implémenter l'authentification, les relations `N..N` et les autorisations de modification sans alourdir la stack pédagogique ?

## Décision Retenue
1. **Authentification native Laravel (sans Breeze) :**
   - Contrôleur mince `AuthController` + `UserService` + `LoginRequest` / `RegisterRequest`, protection CSRF, hachage `Hash::make` (Bcrypt) et régénération de session (`Auth::attempt`).
   - Garde le design Tailwind CSS v4 + Preline UI intact et reste 100% lisible pour les apprenants.
2. **Protection `auth` sur `/admin/categories` et `/dashboard/articles` :**
   - Tout visiteur non connecté est redirigé vers `/login`. La séparation par rôles (`admin`, `moderator`, `laureate`) viendra au Sprint 6 via Spatie RBAC.
3. **Tags Many-to-Many avec `sync()` :**
   - Table `tags` + table pivot `article_tag` (`cascadeOnDelete`). `ArticleService` synchronise les tags sélectionnés via `$article->tags()->sync($tagIds)`.
4. **Autorisation déclarative via `ArticlePolicy` :**
   - `ArticlePolicy::update` et `ArticlePolicy::delete` vérifient `$article->user_id === $user->id`. Toute tentative sur l'article d'un autre auteur renvoie HTTP `403`.
5. **Publication directe (`is_published`) en Sprint 3 :**
   - Case à cocher simple *"Publier immédiatement"* en attendant la machine à états (`draft -> review -> published -> archived`) du Sprint 4 (`US-06`).

## Conséquences
- **Positives :** Zéro duplication de code auth, sécurité native Laravel, tests `403` / redirections simples à écrire en PHPUnit.
- **Évolution prévue :** Remplacement progressif du booléen `is_published` par `ArticleStatus` Enum au Sprint 4.
