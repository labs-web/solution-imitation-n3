# ADR-06 : Contrôle d'Accès Natif Laravel (`UserRole` Enum, `Gate` & Middleware `role`)

## 1. Contexte
Après la mise en place de l'authentification native (Sprint 3), du cycle éditorial (Sprint 4) et des API Sanctum/SPA (Sprint 5), tout utilisateur connecté peut encore ouvrir `/admin/categories` et `/admin/moderation`. Nous devons restreindre ces zones selon le rôle métier (`admin`, `moderator`, `laureate`, `student`).

## 2. Options Envisagées
- **Option 1 — Package `spatie/laravel-permission` :** Ajoute `5` tables relationnelles (`roles`, `permissions`, tables pivots) et une API dynamique complète, utile surtout si des rôles changent à la volée dans de très gros projets.
- **Option 2 — RBAC 100 % Laravel natif (Retenue) :** Une seule colonne `users.role` typée par un Backed Enum PHP (`App\Enums\UserRole`), couplée à `Gate::define()` dans `AppServiceProvider` et un middleware `EnsureUserHasRole` (`'role'`).

## 3. Décision Retenue
Nous retenons l'**Option 2** pour sa **clarté pédagogique** et sa légèreté :
1. **Enum `UserRole` (`admin`, `moderator`, `laureate`, `student`) :** Offre l'autocomplétion PHP, des badges Tailwind et des méthodes métier (`canModerate()`, `isAdmin()`).
2. **Gates Laravel natifs :** `manage-users` (`admin`), `manage-categories` (`admin` ou `moderator`) et `moderate-articles` (`admin` ou `moderator`), utilisables dans les contrôleurs et via `@can` dans Blade.
3. **Middleware `role` :** Renvoie automatiquement `HTTP 403` (JSON sur `/api/*` ou vue `errors/403` sur le web).
4. **Interface `/admin/users` :** Permet à l'administrateur de changer les rôles sans modifier son propre rôle actif (`DomainException`).

## 4. Conséquences
- Aucune dépendance externe supplémentaire à maintenir ni à migrer.
- Les apprenants maîtrisent les briques natives fondamentales de Laravel (`Enum`, `Gate`, `Middleware`).
