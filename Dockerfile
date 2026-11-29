FROM php:8.3-apache

# Document root em /public + .htaccess habilitado (URLs amigáveis)
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN a2enmod rewrite \
 && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
 && sed -ri -e '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

COPY . /var/www/html

# SQLite grava em /var/www/html/database: a pasta precisa ser gravável pelo Apache
RUN chown -R www-data:www-data /var/www/html/database

EXPOSE 80
