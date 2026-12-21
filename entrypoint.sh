#!/bin/bash
set -e

# Railway kasih PORT dinamis, default 80 kalau kosong
PORT=${PORT:-80}

# Ganti Listen 80 -> Listen $PORT saat runtime
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Pastikan Apache jalan foreground
exec apache2-foreground