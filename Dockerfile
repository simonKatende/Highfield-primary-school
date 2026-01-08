FROM wordpress:latest

# Set working directory
WORKDIR /var/www/html

# Copy theme files
COPY wp-content/themes/highfield-primary /var/www/html/wp-content/themes/highfield-primary

# Set correct permissions
RUN chown -R www-data:www-data /var/www/html/wp-content/themes/highfield-primary && \
    chmod -R 755 /var/www/html/wp-content/themes/highfield-primary

# Expose port
EXPOSE 80

# Use default WordPress entrypoint
CMD ["apache2-foreground"]
