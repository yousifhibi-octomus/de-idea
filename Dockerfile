FROM php:8.2-cli
WORKDIR /app
COPY php-site /app/php-site
EXPOSE 10000
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-10000} -t /app/php-site /app/php-site/router.php"]
