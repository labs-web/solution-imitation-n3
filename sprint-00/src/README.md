# Solution de Référence — Sprint 00 : Initialisation & Hello World (Laravel 13)

## 1. Présentation de l'Application
- **Palier :** N3 — Professionnaliser
- **Stack technique :** PHP 8.3+ (PHP 8.5 local), Laravel 13, Blade, Tailwind CSS v4, Vite, PHPUnit 12
- **Objectif fonctionnel :** Valider l'environnement technique local (PHP, Laravel, Vite) via une page de démarrage *Hello World* (`/hello`).

---

## 2. Pré-requis Système
Avant de commencer, vérifiez que ces outils sont installés sur votre poste :
- **PHP :** version `8.3` ou supérieure (avec extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`)
- **Composer :** version `2.x`
- **Node.js & NPM :** Node `20+` et NPM `10+`
- **Git**

> [!TIP]
> **Si vous avez deux versions de PHP sous Windows (ex: PHP 8.2 pour Apache et PHP 8.5 pour Laravel 13) :**
> Exécutez cette commande dans votre terminal PowerShell pour utiliser PHP 8.5 uniquement dans la session courante :

```powershell
$env:PATH = "C:\php_8.5;$env:PATH"
php -v
```

---

## 3. Installation Unique (Valable pour les 7 Sprints)

### Étape 1 : Cloner le dépôt et accéder à `sprint-00/src`
```bash
git clone https://github.com/labs-web/solution-imitation-n3.git
cd solution-imitation-n3/sprint-00/src
```

### Étape 2 : Installer les dépendances PHP et JavaScript une seule fois
Exécutez cette installation **une seule fois** dans `sprint-00/src` (valable pour les 7 sprints) :
```bash
composer install
npm install
```

### Étape 3 : Créer les raccourcis (`vendor` et `node_modules`) pour les Sprints 01 à 06
Au lieu de copier les dossiers ou de relancer `composer install` / `npm install` dans chaque sprint, créez des raccourcis (jonctions Windows) vers `sprint-00/src` dans PowerShell :

```powershell
foreach ($i in 1..6) {
  New-Item -ItemType Junction -Path "..\..\sprint-0$i\src\vendor" -Target (Resolve-Path vendor) -Force
  New-Item -ItemType Junction -Path "..\..\sprint-0$i\src\node_modules" -Target (Resolve-Path node_modules) -Force
}
```

**Explication de la commande :**
- `foreach ($i in 1..6) { ... }` : boucle sur les numéros `1` à `6` (`$i` prend la valeur du sprint courant).
- `New-Item -ItemType Junction` : crée un **raccourci de dossier Windows** (jonction NTFS, sans droits administrateur et sans copier les fichiers).
- `-Path "..\..\sprint-0$i\src\vendor"` : emplacement du raccourci à créer dans chaque sprint (`sprint-01` à `sprint-06`).
- `-Target (Resolve-Path vendor)` : dossier réel cible (`vendor` ou `node_modules` de `sprint-00/src`, converti en chemin complet).
- `-Force` : remplace le raccourci s'il existe déjà.

### Étape 4 : Configurer le fichier d'environnement `.env`
```powershell
cp .env.example .env
php artisan key:generate
```
*(Aucune migration de base de données n'est requise pour le Sprint 00.)*

### Étape 5 : Compiler les assets front-end
```bash
npm run build
```

---

## 4. Lancement des Tests Automatisés
Exécutez la suite de tests (PHPUnit) :
```bash
php artisan test
```

---

## 5. Démarrage de l'Application en Local
Lancez le serveur de développement Laravel :
```bash
php artisan serve
```
Ouvrez votre navigateur et accédez à `http://127.0.0.1:8000/hello`.
