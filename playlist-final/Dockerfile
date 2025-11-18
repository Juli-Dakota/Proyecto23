# Dockerfile: Archivo de configuración para forzar el entorno PHP en Render

# Usar una imagen base de PHP 8.2 con Alpine, que es ligera
FROM php:8.2-fpm-alpine

# Instalar las extensiones de PHP necesarias para Laravel y para conectar a PostgreSQL
RUN apk add --no-cache \
    postgresql-dev \
    libpq \
    && docker-php-ext-install pdo pdo_pgsql

# Establecer el directorio de trabajo donde Docker buscará tu código
# CRÍTICO: Debe ser la carpeta donde están tus archivos de Laravel (playlist-final)
WORKDIR /var/www/html/

# Instalar Composer (el gestor de dependencias de PHP)
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Copiar todo el código de tu repositorio (incluyendo la subcarpeta playlist-final)
COPY . /var/www/html/

# Exponer el puerto (opcional, pero buena práctica)
EXPOSE 8000

# Comando para iniciar la aplicación (php artisan serve dentro de la subcarpeta)
CMD ["php", "artisan", "serve", "--host", "0.0.0.0", "--port", "8000"]