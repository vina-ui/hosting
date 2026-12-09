FROM php:8.2-cli

# Install ekstensi yang dibutuhkan CI3
RUN docker-php-ext-install mysqli gd zip

# Set working directory
WORKDIR /app

# Copy semua file project
COPY . .

# Jalankan server PHP
CMD php -S 0.0.0.0:$PORT -t .