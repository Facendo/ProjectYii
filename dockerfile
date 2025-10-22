# Antes:
# FROM docker.io/library/ubuntu:20.04

# Ahora (ejemplo para PHP 8.2, que cubre los requisitos de Codeception ^5.3.0)
FROM library/composer
# Usa 'cli' si solo necesitas ejecutar scripts (como composer), o 'fpm' para un servidor web.

WORKDIR /app

COPY . .  

COPY composer.json .

RUN composer install

EXPOSE 82 8085

# CMD para una imagen FPM: ejecuta PHP-FPM para mantener el contenedor vivo
CMD ["php" ,"yii", "serve", "docroot=web", "--port=8080", "--host=127.0.0.1"]