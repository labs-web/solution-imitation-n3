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

## 3. Installation Pas-à-Pas

### Étape 1 : Cloner le dépôt et accéder à `sprint-00/src`
```powershell
git clone https://github.com/labs-web/solution-imitation-n3.git
cd solution-imitation-n3/sprint-00/src
```

### Étape 2 : Installer les dépendances PHP et JavaScript
```powershell
composer install
npm install
```
*(Astuce : pour les sprints suivants `sprint-01` à `sprint-06`, vous pouvez simplement copier les deux dossiers `vendor` et `node_modules` de `sprint-00/src` au lieu de relancer l'installation.)*

### Étape 3 : Configurer le fichier d'environnement `.env`
```powershell
cp .env.example .env
php artisan key:generate
```
*(Aucune migration de base de données n'est requise pour le Sprint 00.)*

### Étape 4 : Compiler les assets front-end
```powershell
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
