# Usa l'immagine base di PHP 8.3 in modalità CLI (senza Apache/Nginx)
FROM php:8.3-cli

# Aggiorna i pacchetti di sistema e installa alcune librerie necessarie
# git, unzip, zip -> strumenti utili per Composer e gestione file
# libzip-dev, libpng-dev, libonig-dev -> dipendenze per estensioni PHP (zip, gd, mbstring)
RUN apt-get update && apt-get install -y git unzip zip libzip-dev libpng-dev libonig-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring zip gd
# pdo, pdo_mysql -> connessione al database MySQL/MariaDB
# mbstring -> gestione stringhe multibyte
# zip -> gestione file zip
# gd -> manipolazione immagini (resize, thumbnail, ecc.)

# Copia Composer dall'immagine ufficiale di Composer nella tua immagine
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Imposta la cartella di lavoro dentro il container
WORKDIR /var/www/html

# Copia solo i file composer.json e composer.lock per installare le dipendenze
COPY composer.json composer.lock ./

# Installa le dipendenze PHP via Composer
# --no-dev -> non installa pacchetti di sviluppo
# --no-interaction -> evita prompt interattivi
# --optimize-autoloader -> genera autoloader ottimizzato per produzione
RUN composer install --no-dev --no-interaction --optimize-autoloader

# Copia tutti i file del progetto nella cartella di lavoro
COPY . /var/www/html

# Espone la porta 80 per accedere all'app
EXPOSE 80

# Comando di default per avviare l'app con il server PHP built-in
# -S -> avvia server integrato
# 0.0.0.0:80 -> ascolta su tutte le interfacce sulla porta 80
# -t web -> cartella "web" come root del server
CMD ["php", "-S", "0.0.0.0:80", "-t", "web"]
