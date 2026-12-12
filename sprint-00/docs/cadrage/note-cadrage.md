# Note de Cadrage : Blog des Lauréats

## 1. Contexte et Objectif
Les retours d'expérience des anciens apprenants sont dispersés sur plusieurs canaux.
Le **Blog des Lauréats** centralise ces articles sur une plateforme Web simple pour :
- Permettre aux lauréats de publier leurs parcours et conseils.
- Offrir aux apprenants des ressources concrètes et utiles.

## 2. Objectifs SMART
- **Spécifique :** Créer une application Web pour rédiger, modérer et lire des articles classés par catégories et tags.
- **Mesurable :** Publier au moins 50 articles au premier trimestre avec un affichage rapide sur ordinateur et mobile.
- **Atteignable :** Avancer étape par étape (S0 à S6) avec des tests automatiques.
- **Réaliste :** Utiliser la stack du projet (PHP 8.5, Laravel 13, MySQL 8.0, Tailwind CSS v4, Preline UI, Alpine.js, sécurité native Laravel, Sanctum, PHPUnit).
- **Temporel :** Cadrer le projet en Sprint 0, puis livrer les fonctionnalités sur les sessions suivantes.

## 3. Périmètre (In-Scope / Out-of-Scope)

### In-Scope (Inclus dans le projet)
- **Visiteurs et apprenants :** Page d'accueil, lecture d'articles, filtrage par catégories et tags, recherche rapide, liste des lauréats.
- **Auteurs (Lauréats) :** Connexion sécurisée, profil personnel et gestion de leurs articles (`brouillon`, `en attente`, `publié`).
- **Administration :** Modération des articles, gestion des catégories et des tags (avec les rôles natifs Laravel).
- **API et Qualité :** Endpoints JSON sécurisés (Sanctum) et tests automatiques PHPUnit.

### Out-of-Scope (Exclu dans cette version)
- Application mobile native Android.
- Messagerie instantanée entre utilisateurs.
- Paiements ou abonnements en ligne.
