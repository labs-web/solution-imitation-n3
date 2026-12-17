# ADR-02 : Architecture Hybride (Monolithe SSR + API REST) et Frontend Modulaire

- **Statut :** Accepté
- **Date :** 2026-12-09 (Sprint 5)

## Contexte
Jusqu'au Sprint 4, l'application fonctionne uniquement en rendu serveur complet (SSR) : chaque action recharge toute la page HTML. Au Sprint 5, le système doit offrir un filtrage dynamique sans rechargement de page et permettre à des clients externes (application mobile ou outils tiers) de lire et d'écrire des données de façon sécurisée.

## Options Envisagées
- **Option 1 — Rester en SSR pur :** Impossible de filtrer sans rechargement complet ni d'exposer des données structurées à des clients externes.
- **Option 2 — Basculer vers un SPA 100 % découplé (API uniquement + application frontend séparée) :** Oblige à réécrire toutes les vues existantes et double la complexité de routage et de déploiement.
- **Option 3 — Architecture Hybride Dual-Channel sur un Service métier partagé (Retenue) :** Conserver les pages SSR existantes et exposer un canal API REST consommé à la fois par des modules frontend légers et par des clients externes.

## Décision Architecturale
Nous faisons évoluer l'architecture **MVC + Couche Service** vers une architecture **Hybride Dual-Channel** :

```mermaid
flowchart LR
    WEB["Navigateur (Vues SSR + Modules Client JS)"] --> WCTRL["Contrôleur Web (HTML)"]
    WEB --> ACTRL["Contrôleur API REST (JSON)"]
    EXT["Client Externe / Mobile (Jeton)"] --> ACTRL
    WCTRL --> SVC["Couche Service Partagée"]
    ACTRL --> DTO["Couche de Projection (DTO)"]
    ACTRL --> SVC
    SVC --> MODEL["Modèle & Base de Données"]
```

1. **Deux adaptateurs HTTP au-dessus d'une Couche Service unique :** Les contrôleurs Web (HTML) et les contrôleurs API REST (JSON versionné) s'appuient sur les mêmes Services métier sans dupliquer les règles métier.
2. **Frontière de projection des données (DTO) :** Le canal API filtre explicitement les données renvoyées afin qu'aucune information sensible interne ne fuite dans les réponses JSON.
3. **Authentification hybride selon le canal :** Les requêtes issues du navigateur sur le même domaine réutilisent la session utilisateur protégée, tandis que les clients externes utilisent des jetons d'accès révocables sans état.
4. **Séparation modulaire côté client :** Le code client est découpé entre un module dédié aux appels réseau et des composants d'interface réactifs, sans mélanger la logique JavaScript dans le HTML.

## Conséquences
- **Avantages :**
  - Zéro duplication de la logique métier entre Web SSR et API REST.
  - Préservation de l'existant SSR tout en permettant des mises à jour dynamiques et l'accès mobile.
  - Isolation stricte des données privées grâce aux projections de sortie.
- **Limites :**
  - L'application maintient deux contrats de sortie (vues HTML et réponses JSON) au-dessus des mêmes Services.
