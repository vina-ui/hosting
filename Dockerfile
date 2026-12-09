FROM php:8.2-apache

# Aktifkan mod_rewrite (dibutuhkan CI3 untuk URL bersih)
RUN a2enmod rewrite

# Install ekstensi yang dibutuhkan CI3
RUN docker-php-ext-install mysqli

# Set working directory
WORKDIR /var/www/html

# Copy semua file project
COPY . /var/www/html

# Atur permission dasar
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html

# Buat folder session writable dan pastikan /tmp bisa diakses
RUN mkdir -p /var/lib/php/sessions && chmod 1733 /var/lib/php/sessions
RUN chmod 1777 /tmp

# Apache jalan di port dinamis dari Railway
RUN sed -i 's/Listen 80/Listen ${PORT}/g' /etc/apache2/ports.conf
RUN sed -i 's/:80>/:${PORT}>/g' /etc/apache2/sites-available/000-default.conf