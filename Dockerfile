FROM php:8.2-apache

RUN a2enmod rewrite headers

COPY . /var/www/html/portafolio-web

RUN chown -R www-data:www-data /var/www/html/portafolio-web \
    && chmod -R 755 /var/www/html/portafolio-web

RUN printf '<VirtualHost *:80>\n\tDocumentRoot /var/www/html\n\t<Directory /var/www/html>\n\t\tOptions Indexes FollowSymLinks\n\t\tAllowOverride All\n\t\tRequire all granted\n\t</Directory>\n</VirtualHost>\n' > /etc/apache2/sites-available/000-default.conf

EXPOSE 80