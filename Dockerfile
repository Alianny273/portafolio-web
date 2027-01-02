FROM php:8.2-apache

RUN a2enmod rewrite headers

COPY . /var/www/html/portafolio-web

RUN cat <<'EOF' > /var/www/html/index.php
<?php
header("Location: /portafolio-web/index.php", true, 302);
exit;
EOF

RUN cat <<'EOF' > /etc/apache2/sites-available/000-default.conf
<VirtualHost *:80>
    DocumentRoot /var/www/html
    <Directory /var/www/html>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
EOF

RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && apache2ctl configtest

EXPOSE 80