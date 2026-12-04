FROM php:8.3-apache

# Enable Apache modules required by public_html/.htaccess
RUN a2enmod rewrite headers deflate expires

# Allow .htaccess overrides in /var/www/html
RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Copy website files
COPY public_html/ /var/www/html/

# Ensure Sanity cache directory exists and is writable by Apache
RUN mkdir -p /var/www/html/config/cache \
    && chown -R www-data:www-data /var/www/html/config/cache \
    && chmod -R 755 /var/www/html

EXPOSE 80

# Bind Apache to Render's dynamic $PORT (falls back to 80 locally)
CMD ["sh", "-c", "sed -i \"s/80/${PORT:-80}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
