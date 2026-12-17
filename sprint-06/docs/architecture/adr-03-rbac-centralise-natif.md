# ADR-03 : Architecture de Contrôle d'Accès par Rôles (RBAC) Centralisé et Natif

- **Statut :** Accepté
- **Date :** 2026-12-09 (Sprint 6)

## Contexte
Après la mise en place de l'authentification par session (Sprint 3), du cycle éditorial (Sprint 4) et du canal API REST (Sprint 5), tout utilisateur connecté peut encore atteindre des zones sensibles. L'application doit appliquer un contrôle d'accès par rôles métier (*Administrateur*, *Modérateur*, *Lauréat*, *Apprenant*) de manière uniforme sur les routes Web, les interfaces et l'API REST.

## Options Envisagées
- **Option 1 — Moteur RBAC externe dynamique multi-tables :** Utile lorsque des rôles personnalisés doivent être créés dynamiquement en production, mais ajoute plusieurs tables relationnelles et une dépendance tierce à maintenir.
- **Option 2 — Architecture RBAC centralisée et native (Retenue) :** Modèle fermé de rôles métier typés, couplé à un registre central d'autorisations et à une barrière HTTP transversale.

## Décision Architecturale
Nous retenons l'**Option 2** :
1. **Modèle de rôles fermé et typé :** Les rôles métier font partie du domaine applicatif et restent sous contrôle du code applicatif plutôt que d'une configuration dynamique multi-tables.
2. **Registre centralisé des autorisations :** Chaque permission fonctionnelle (administration, modération, gestion éditoriale) est définie en un point unique, partagé entre contrôleurs Web, affichage conditionnel et endpoints API.
3. **Barrière HTTP par rôle :** Les zones réservées sont protégées en amont avant d'atteindre les contrôleurs et renvoient uniformément un refus d'accès adapté au canal (page d'erreur HTML côté Web, réponse d'erreur structurée côté API).

## Conséquences
- **Avantages :**
  - Aucune dépendance externe supplémentaire à maintenir ou migrer.
  - Cohérence garantie entre le Web SSR et l'API REST grâce au registre central d'autorisations.
  - Traçabilité directe et claire de chaque règle d'accès.
- **Limites :**
  - L'ajout d'un nouveau rôle métier exige une modification applicative (non configurable dynamiquement par l'utilisateur).
