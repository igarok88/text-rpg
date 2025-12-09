# Используем PHP 8.2 FPM (FastCGI Process Manager) [cite: 17]
FROM php:8.2-fpm

# Устанавливаем системные зависимости и расширения PHP
# pdo_mysql нужен для подключения к базе данных [cite: 21]
# zip и unzip нужны для Composer [cite: 23]
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip

# Указываем рабочую директорию внутри контейнера
WORKDIR /var/www/html

# Это самый современный способ скопировать Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer