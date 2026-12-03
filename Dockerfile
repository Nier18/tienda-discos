FROM php:8.2-apache
RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN echo "upload_max_filesize = 10M" > /usr/local/etc/php/conf.d/subidas.ini \
    && echo "post_max_size = 64M" >> /usr/local/etc/php/conf.d/subidas.ini
