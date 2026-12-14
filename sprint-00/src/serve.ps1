# Active PHP 8.5.10 uniquement dans la session PowerShell courante.
# Apache (C:\php - PHP 8.2.34) et les projets Laravel 11 ne sont pas modifies.
$env:PATH = "C:\php_8.5;$env:PATH"
php -v



php artisan serve 