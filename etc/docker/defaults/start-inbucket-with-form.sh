#!/bin/sh
# start-inbucket-with-form.sh
# Starts the PHP demo form, then Inbucket.

INBUCKET_HOME="/opt/inbucket"
CONF_SOURCE="$INBUCKET_HOME/defaults"
CONF_TARGET="/config"
FORM_DIR="/opt/php-demo"
FORM_PORT="${FORM_PORT:-8080}"

set -eo pipefail

install_default_config() {
  local file="$1"
  local source="$CONF_SOURCE/$file"
  local target="$CONF_TARGET/$file"

  if [ ! -e "$target" ]; then
    echo "Installing default $file to $CONF_TARGET"
    install "$source" "$target"
  fi
}

install_default_config "greeting.html"

# Prefer php83/php84 binary names from Alpine packages.
PHP_BIN="php"
if command -v php83 >/dev/null 2>&1; then
  PHP_BIN="php83"
elif command -v php84 >/dev/null 2>&1; then
  PHP_BIN="php84"
elif command -v php82 >/dev/null 2>&1; then
  PHP_BIN="php82"
fi

echo "Starting PHP form on 0.0.0.0:${FORM_PORT}"
"$PHP_BIN" -S "0.0.0.0:${FORM_PORT}" -t "$FORM_DIR" >/var/log/php-form.log 2>&1 &

cd "$INBUCKET_HOME"
exec "$INBUCKET_HOME/bin/inbucket" "$@"
