ARG PHP_VERSION=8.4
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

ENV PHP_IDE_CONFIG 'serverName=yml-rest-api-app'

COPY . ${ROOT}

COPY .development/conf.d/* /usr/local/etc/php/conf.d/

RUN chmod +x .development/entrypoint.sh
RUN cat .development/utilities.sh >> ~/.bashrc

ENTRYPOINT [".development/entrypoint.sh"]
