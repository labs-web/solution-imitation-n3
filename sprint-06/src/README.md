# Solution de Référence : Blog des Lauréats (Laravel 13)

## 1. Présentation de l'Application
- **Palier :** N3 — Professionnaliser
- **Stack technique :** PHP 8.3+ (PHP 8.5 local), Laravel 13, MySQL 8.0, Blade, Tailwind CSS v4, Preline UI, Alpine.js, PHPUnit
- **Objectif fonctionnel :** Plateforme collaborative permettant aux lauréats de publier des articles techniques et des retours d'expérience pour les apprenants et recruteurs.

---

## 2. Pré-requis Système
Avant de commencer, vérifiez que ces outils sont installés sur votre poste :
- **PHP :** version `8.3` ou supérieure (avec extensions `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`)
- **Composer :** version `2.x`
- **Node.js & NPM :** Node `20+` et NPM `10+`
- **MySQL :** version `8.0` (serveur démarré)
- **Git**

> [!TIP]
> **Si vous avez deux versions de PHP sous Windows (ex: PHP 8.2 pour Apache et PHP 8.5 pour Laravel 13) :**
> Exécutez cette commande dans votre terminal PowerShell pour utiliser PHP 8.5 uniquement dans la session courante :
> ```powershell
> $env:PATH = "C:\php_8.5;$env:PATH"
> php -v
> ```

---

## 3. Installation Pas-à-Pas (Pour les Apprenants)

### Étape 1 : Cloner le dépôt et accéder au code Laravel
```bash
git clone https://github.com/spartelskills/data-realisation-n3.git
cd data-realisation-n3/realisation-globale/src
```

### Étape 2 : Installer les dépendances PHP et JavaScript

> [!IMPORTANT]
> **Rappel — Déjà installé via le Sprint 00 ?**
> Si vous avez déjà exécuté l'installation dans `sprint-00/src` et créé les raccourcis (jonctions) vers ce sprint, **n'exécutez pas** `composer install` ni `npm install` ci-dessous (`vendor/` et `node_modules/` sont déjà liés). Passez directement à l'Étape 3.

*(Uniquement si vous installez ce sprint de manière isolée sans passer par `sprint-00` :)*
```bash
composer install
npm install
```

### Étape 3 : Configurer le fichier d'environnement `.env`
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

### Étape 4 : Configurer MySQL et créer la base de données
Ouvrez le fichier `.env` et renseignez vos identifiants MySQL :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=blog_laureats
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

Laravel peut créer la base automatiquement lors de la première migration. Lancez :
```bash
php artisan migrate
```
Si la base `blog_laureats` n'existe pas encore, Laravel affiche :
```text
WARN  The database 'blog_laureats' does not exist on the 'mysql' connection.
Would you like to create it? (yes/no) [yes]
```
Tapez `yes` puis validez avec `Entrée` pour que Laravel crée la base et exécute les tables.

Pour la base de tests automatisés (`blog_laureats_test`), créez `.env.testing` depuis `.env.testing.example` avec vos identifiants MySQL, puis exécutez :
```bash
Copy-Item .env.testing.example .env.testing
php artisan migrate --env=testing
```

### Étape 5 : Charger les données de démonstration (Seeders)
```bash
php artisan db:seed
```
*(Ou en une seule commande : `php artisan migrate --seed`)*

### Étape 6 : Compiler les styles Tailwind CSS, Preline UI et Alpine.js
```bash
# Compilation pour la production ou test simple :
npm run build

# Ou mode développement avec rechargement automatique (dans un second terminal) :
npm run dev
```

---

## 4. Lancement des Tests Automatisés
Exécutez la suite de tests unitaires et fonctionnels (PHPUnit) :
```bash
php artisan test
```

---

## 5. Démarrage de l'Application en Local
Lancez le serveur de développement Laravel :
```bash
php artisan serve
```
Ouvrez votre navigateur et accédez à l'application sur :
`http://127.0.0.1:8000`

---

## 6. Comptes de Test Prêts à l'Emploi (Après `php artisan db:seed`)
Utilisez ces comptes sur `/login` (mot de passe identique pour tous : `password`) :
- **Administrateur (`admin`) :** `karim@solicode.ma` / `password` — Accès complet `/admin/users`, `/admin/categories`, `/admin/moderation` et rédaction.
- **Modératrice (`moderator`) :** `amina@solicode.ma` / `password` — Accès `/admin/categories`, `/admin/moderation` et rédaction (`403` sur `/admin/users`).
- **Lauréats auteurs (`laureate`) :** `sara@solicode.ma` (brouillon, article en relecture et publié), `yassine@solicode.ma`, `omar@solicode.ma`, `salma@solicode.ma` / `password` — Accès `/dashboard/articles`, `/dashboard/tokens` et `/profile` (`403` sur `/admin/*`).
- **Apprenant (`student`, sans promotion) :** `nouveau@solicode.ma` / `password` — Consultation publique et profil (`403` sur `/dashboard/articles` et `/admin/*`).
