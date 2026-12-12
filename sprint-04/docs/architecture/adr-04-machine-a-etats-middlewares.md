# ADR-04 : Machine à États `ArticleStatus`, Middleware HTTP et Statistiques

- **Statut :** Accepté (2026-12-09 — Sprint 4)
- **Contexte :** Le Sprint 4 remplace la publication directe par un workflow éditorial modéré (`US-06`), consolide le temps de lecture (`US-10`) et ajoute le suivi des vues (`US-13`).
- **Problème :** Comment garantir l'intégrité des transitions d'états et protéger l'accès à la modération avant l'arrivée de Spatie RBAC au Sprint 6 ?

## Décision Retenue
1. **Enum PHP `App\Enums\ArticleStatus` + Service `ArticleStateService` :**
   - Les `4` états autorisés (`draft`, `review`, `published`, `archived`) sont typés dans un Enum string backed.
   - Toutes les transitions passent par `ArticleStateService`, qui lève `\DomainException` sur toute transition interdite ou renvoi sans motif.
2. **Synchronisation douce de `is_published` :**
   - `ArticleStateService` maintient `is_published = ($status === ArticleStatus::Published)` pour préserver la compatibilité avec les requêtes et tests existants.
3. **Middleware HTTP `EnsureActiveProfile` (`active.profile`) :**
   - Enregistré dans `bootstrap/app.php`, il vérifie sur `/admin/moderation` que l'utilisateur connecté a complété sa `promotion` (sinon redirection vers `profile.edit`).
4. **Compteur atomique de vues (`views_count`) :**
   - Incrémenté via `$article->increment('views_count')` lors de l'affichage public d'un article publié (`ArticleController::show`).

## Conséquences
- **Positives :** Zéro transition illégale possible en base, logique testable unitairement en quelques millisecondes et séparation nette entre rédaction auteur et modération.
