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
Exécutez cette installation **une seule fois** dans `sprint-00/src` (elle couvre aussi `laravel/sanctum` utilisé à partir du Sprint 05) :
```bash
composer install
composer require laravel/sanctum
npm install
```

### Étape 3 : Créer les raccourcis (`vendor` et `node_modules`) pour les Sprints 01 à 06
Au lieu de copier les dossiers ou de relancer `composer install` / `npm install` dans chaque sprint, créez des raccourcis (jonctions) vers `sprint-00/src` :

**Sous Windows PowerShell (sans droits administrateur) :**
```powershell
1..6 | ForEach-Object {
  $target = "..\..\sprint-0$_\src"
  New-Item -ItemType Junction -Path "$target\vendor" -Target (Resolve-Path ".\vendor") -Force
  New-Item -ItemType Junction -Path "$target\node_modules" -Target (Resolve-Path ".\node_modules") -Force
}
```

**Sous Linux / macOS / Git Bash :**
```bash
for i in 1 2 3 4 5 6; do
  ln -sfn "$(pwd)/vendor" "../../sprint-0${i}/src/vendor"
  ln -sfn "$(pwd)/node_modules" "../../sprint-0${i}/src/node_modules"
done
```

### Étape 4 : Configurer le fichier d'environnement `.env`
```bash
# Sous Linux / macOS / Git Bash :
cp .env.example .env

# Sous Windows PowerShell :
Copy-Item .env.example .env
```
Puis générez la clé de sécurité Laravel :
```bash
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
