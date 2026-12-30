# Official PHP 8.2 with Apache image for cloud deployment (e.g., Render / Railway)
FROM php:8.2-apache

# Copy project files into Apache document root
COPY . /var/www/html/

# Expose port 80
EXPOSE 80
