FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql \
    && a2enmod rewrite ssl \
    && echo "ServerName taskflow.test" >> /etc/apache2/apache2.conf

COPY taskflow-ssl.conf /etc/apache2/sites-available/taskflow-ssl.conf
RUN a2ensite taskflow-ssl && a2dissite 000-default

COPY . /var/www/html/
