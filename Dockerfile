# Gunakan PHP 8.2 dengan Apache
FROM php:8.2-apache

# Salin semua kode dari folder src ke web root Apache
COPY src/ /var/www/html/

# Aktifkan modul Apache yang berguna (misal rewrite)
RUN a2enmod rewrite

# Install ekstensi MySQL untuk PHP
RUN docker-php-ext-install pdo_mysql mysqli && docker-php-ext-enable pdo_mysql mysqli

# Set working directory
WORKDIR /var/www/html
