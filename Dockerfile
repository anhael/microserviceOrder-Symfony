FROM docker.io/bitnami/symfony:6.2
RUN cd /opt/bitnami/php/lib && sed -i 's/;extension=pdo_pgsql/extension=pdo_pgsql/g' php.ini


RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    curl

WORKDIR /app

COPY ./myapp /app

COPY ./myapp/.env /app/.env

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN composer install

RUN composer update

CMD ["./bin/rr", "serve"]
