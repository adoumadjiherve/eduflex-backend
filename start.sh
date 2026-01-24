#!/bin/sh

# Lancer les migrations
php artisan migrate --force

# Lancer le serveur Apache
apache2-foreground