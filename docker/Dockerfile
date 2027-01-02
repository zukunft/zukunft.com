# Dockerfile
FROM php:8.4-apache

# Install required packages
RUN apt-get update && apt-get install -y \
    micro \
    libpq-dev \
    libyaml-dev \
    libcurl4-openssl-dev \
    libzip-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql curl zip \
    && pecl install yaml \
    && docker-php-ext-enable yaml

# clean up apt cache
RUN apt-get clean && \
    rm -rf /var/lib/apt/lists/*

# mod_headers is needed by the root .htaccess to send the CORS header of the web fonts
RUN a2enmod headers

# the archive of the user sessions (paths::USER_LOG_ARCHIVE), which the job runner writes as www-data
RUN install -d -o www-data -g www-data -m 0750 /var/log/zukunft/user_log
    
# Expose port 80 (matching docker/apache-config.conf) and start the Apache server
EXPOSE 80
CMD ["apache2-foreground"]
