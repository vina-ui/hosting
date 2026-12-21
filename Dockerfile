FROM php:8.2-apache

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