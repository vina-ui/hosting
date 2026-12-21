FROM php:8.2-apache

# Set timezone container & PHP ke WIB (Asia/Jakarta)
ENV TZ=Asia/Jakarta
RUN ln -snf /usr/share/zoneinfo/Asia/Jakarta /etc/localtime && echo Asia/Jakarta > /etc/timezone \
    && echo "date.timezone = Asia/Jakarta" > /usr/local/etc/php/conf.d/timezone.ini

# Aktifkan mod_rewrite (CI3)
RUN a2enmod rewrite

# Install ekstensi
RUN docker-php-ext-install mysqli

# Set working directory
WORKDIR /var/www/html

# Copy project
COPY . /var/www/html

# Permission
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html
RUN mkdir -p /var/lib/php/sessions && chmod 1733 /var/lib/php/sessions
RUN chmod 1777 /tmp

# Entrypoint untuk handle PORT dinamis Railway
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 80
ENTRYPOINT ["/entrypoint.sh"]