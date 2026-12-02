FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql && echo 'upload_max_filesize=5M\npost_max_size=8M' > /usr/local/etc/php/conf.d/uploads.ini
COPY . /var/www/html/
RUN mkdir -p /var/www/lostlink-private && chown -R www-data:www-data /var/www/lostlink-private
ENV UPLOAD_DIR=/var/www/lostlink-private
EXPOSE 80
