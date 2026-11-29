FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends default-mysql-client \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY . /var/www/html/
COPY apache.conf /etc/apache2/conf-available/smart-stick.conf

RUN a2enconf smart-stick \
    && chown -R www-data:www-data /var/www/html \
    && chmod +x /var/www/html/startup.sh

EXPOSE 10000

CMD ["/var/www/html/startup.sh"]
