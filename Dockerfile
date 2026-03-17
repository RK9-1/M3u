# PHP with Apache use kar rahe hain
FROM php:8.2-apache

# cURL extension install karna zaroori hai Stalker handshake ke liye
RUN apt-get update && apt-get install -y \
    libcurl4-openssl-dev \
    && docker-php-ext-install curl

# Saari files ko container ke andar copy kar rahe hain
COPY . /var/www/html/

# Permissions set kar rahe hain
RUN chown -R www-data:www-data /var/www/html

# Port 80 open rahega
EXPOSE 80

# Apache ko foreground mein chalne do
CMD ["apache2-foreground"]
