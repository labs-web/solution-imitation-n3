# Note de Cadrage du Projet : Blog des Lauréats

## 1. Contexte & Enjeux
Les retours d'expérience des diplômés sont dispersés sur des messageries éphémères ou des réseaux généralistes.
Le **Blog des Lauréats** centralise ces retours pour :
- Permettre aux lauréats de publier leurs parcours et conseils techniques.
- Offrir aux apprenants des ressources concrètes adaptées au marché local.
- Valoriser l'insertion professionnelle des promotions de Solicode Tanger.

## 2. Objectifs SMART
- **Spécifique :** Créer une plateforme web pour rédiger, modérer, publier et consulter des articles techniques. Les articles sont classés par catégories et tags.
- **Mesurable :** Héberger au moins 50 articles au premier trimestre, temps de chargement sous 300 ms, interface responsive mobile/desktop.
- **Atteignable :** Livraison itérative par sprints Dual-Track (S0 à S6) validés par tests automatisés PHPUnit.
- **Réaliste :** Stack standardisée (PHP 8.5, Laravel 13, MySQL 8.0, Tailwind CSS, Preline UI, Alpine.js, Spatie RBAC, Sanctum).
- **Temporellement défini :** Cadrage validé en Sprint 0, livraison fonctionnelle progressive sur S1 à S6, recette globale en clôture.

## 3. Matrice de Périmètre (In-Scope vs Out-of-Scope)

### In-Scope (Périmètre Actif)
- **Consultation publique :** Page d'accueil avec carrousel et lecture d'article. Filtrage par catégories et tags, recherche SPA Alpine.js et annuaire des lauréats.
- **Espace auteur (Lauréats) :** Authentification sécurisée et profil lauréat (bio, LinkedIn, GitHub). CRUD articles avec `FormRequest` et cycle éditorial (`draft`, `review`, `published`, `archived`).
- **Administration & Modération :** Tableau de bord, validation ou renvoi d'articles avec motif. CRUD catégories et tags, avec contrôle d'accès Spatie RBAC et Policies/Gates.
- **API RESTful & Qualité :** Endpoints JSON `/api/v1/*` avec Laravel Sanctum et API Resources. Suite de tests unitaires et feature PHPUnit (TDD).

### Out-of-Scope (Exclu dans cette version)
- Application mobile native Android (Kotlin / Jetpack Compose) et packaging NativePHP.
- Messagerie instantanée en direct entre usagers.
- Système de paiements, dons ou abonnements.
- Importation automatique depuis Medium ou WordPress.

## 4. Contraintes Techniques & Réglementaires
- **Architecture :** Patron MVC en couches découplées (Contrôleur mince, FormRequest, Service métier, Modèle Eloquent).
- **Sécurité & RGPD :** Protection CSRF, échappement XSS Blade, hachage Bcrypt, consentement utilisateur et droit de suppression.
- **Accessibilité :** Contraste WCAG AA, HTML5 sémantique et ergonomie mobile-first.
