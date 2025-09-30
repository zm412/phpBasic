# Используем официальный PHP с Apache
FROM php:8.2-apache

# Копируем исходники в контейнер
COPY src/ /var/www/html/

# Включаем переписывание URL (если нужно)
RUN a2enmod rewrite

# Устанавливаем расширения (опционально)
# RUN docker-php-ext-install pdo pdo_mysql

EXPOSE 80
