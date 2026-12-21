# Utiliser PHP 8.2 avec Apache
FROM php:8.2-apache

# Installer l'extension PDO pour MySQL
RUN docker-php-ext-install pdo pdo_mysql

# Activer le module Apache Rewrite
RUN a2enmod rewrite

# Définir le dossier de travail
WORKDIR /var/www/html

# Exposer le port Apache
EXPOSE 80
