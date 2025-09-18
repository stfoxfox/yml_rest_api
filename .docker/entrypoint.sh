#!/usr/bin/env bash
set -e

php() {
  su app -c "php $*"
}

php_sudo() {
  su root -c "php $*"
}

initialStuff() {
  composer install
  vendor/bin/rr get --location bin/
  chmod +x /var/www/bin/rr
  php /var/www/bin/console cache:clear
}

initialStuff
exec /var/www/bin/rr serve -c .rr.yaml
