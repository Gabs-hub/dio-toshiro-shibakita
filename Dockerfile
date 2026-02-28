# PHP com Apache — já serve HTTP na porta 80, sem config extra
FROM php:8.2-apache

# Instala extensão mysqli
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copia a aplicação
COPY index.php /var/www/html/index.php

EXPOSE 80
