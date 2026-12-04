# FrankenPHP image to run MicroSymfony, see the "With FrankenPHP" section of the README.
# The official image (based on the official PHP one) doesn't include these extensions:
# mbstring is required (league/commonmark), intl provides the locales other than "en".
FROM dunglas/frankenphp

RUN install-php-extensions mbstring intl
