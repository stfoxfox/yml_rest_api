ARG PHP_VERSION=8.4
ARG COMPOSER_VERSION=latest

###########################################

FROM stfoxfoxfox/php:${PHP_VERSION} AS base

ENV ROOT=/var/www
WORKDIR $ROOT

###########################################
# xDebug
###########################################
ARG INSTALL_XDEBUG=true

RUN if [ ${INSTALL_XDEBUG} = true ]; then \
     pecl install xdebug \
     && docker-php-ext-enable xdebug; \
  fi

COPY . ${ROOT}

COPY .deployment/tests/conf.d/* /usr/local/etc/php/conf.d/

RUN composer install
RUN php /var/www/bin/console cache:clear
