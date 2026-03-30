FROM php:8.3-apache

# Instalamos las extensiones necesarias para conectarnos a MySQL mediante PDO
RUN docker-php-ext-install pdo pdo_mysql

# Activamos el módulo rewrite de Apache (CRÍTICO para que el Enrutador MVC funcione)
RUN a2enmod rewrite

# Cambiamos la carpeta raíz del servidor para que apunte directamente a "public/"
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

# Ajustamos los permisos básicos
RUN chown -R www-data:www-data /var/www/html