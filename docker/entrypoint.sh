#!/bin/bash

# Если директория пуста — создаём новый Laravel проект
if [ ! -f artisan ]; then
    echo "— Создание нового Laravel проекта..."
    composer create-project --prefer-dist laravel/laravel:^10.0 . --no-interaction
else
    echo "— Установка зависимостей Composer..."
    composer install --no-interaction --prefer-dist
fi

# Генерация ключа приложения, если его нет
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
fi

# Права на storage и bootstrap/cache
chmod -R 777 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

echo "— Laravel готов к работе"
php-fpm