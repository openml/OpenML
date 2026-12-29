#!/bin/bash

set -euo pipefail
# TODO: read credentials from secrets instead
OPENML_PATH=${OPENML_PATH:-/var/www/}

BASE_CONFIG_PATH=${OPENML_PATH}openml/openml_OS/config/BASE_CONFIG.php

# When using the image locally, a newer BASE_CONFIG-BLANK template might be present,
# which we want to use instead to avoid needing to rebuild the image to test local changes.
BASE_CONFIG_BLANK_PATH=${OPENML_PATH}openml/openml_OS/config/BASE_CONFIG-BLANK.php
if [ -f "${BASE_CONFIG_BLANK_PATH}" ]; then
        cp "${BASE_CONFIG_BLANK_PATH}" "${BASE_CONFIG_PATH}"
fi

# We expect some paths/urls to contain '/' characters, so we use '*' instead
sed "s*'BASE_URL', 'FILL_IN'*'BASE_URL', '${BASE_URL:-https://test.openml.org/}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'MINIO_URL', 'FILL_IN'*'MINIO_URL', '${MINIO_URL:-https://openml1.win.tue.nl/}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'PATH', 'FILL_IN'*'PATH', '${OPENML_PATH:-/var/www/}'*g" --in-place ${BASE_CONFIG_PATH}

sed "s*'API_KEY', 'FILL_IN_KEY'*'API_KEY', '${API_KEY:-FILL_IN_KEY}'*g" --in-place ${BASE_CONFIG_PATH}

sed "s*'DB_NAME_EXPDB', 'FILL_IN'*'DB_NAME_EXPDB', '${DB_NAME_EXPDB:-openml_expdb}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'DB_HOST_EXPDB', 'FILL_IN'*'DB_HOST_EXPDB', '${DB_HOST_EXPDB:-openml-test-database:3306}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'DB_USER_EXPDB_READ', 'FILL_IN'*'DB_USER_EXPDB_READ', '${DB_USER_EXPDB_READ:-root}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'DB_PASS_EXPDB_READ', 'FILL_IN'*'DB_PASS_EXPDB_READ', '${DB_PASS_EXPDB_READ:-ok}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'DB_USER_EXPDB_WRITE', 'FILL_IN'*'DB_USER_EXPDB_WRITE', '${DB_USER_EXPDB_WRITE:-root}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'DB_PASS_EXPDB_WRITE', 'FILL_IN'*'DB_PASS_EXPDB_WRITE', '${DB_PASS_EXPDB_WRITE:-ok}'*g" --in-place ${BASE_CONFIG_PATH}

sed "s*'DB_NAME_OPENML', 'FILL_IN'*'DB_NAME_OPENML', '${DB_NAME_OPENML:-openml}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'DB_HOST_OPENML', 'FILL_IN'*'DB_HOST_OPENML', '${DB_HOST_OPENML:-openml-test-database:3306}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'DB_USER_OPENML', 'FILL_IN'*'DB_USER_OPENML', '${DB_USER_OPENML:-root}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'DB_PASS_OPENML', 'FILL_IN'*'DB_PASS_OPENML', '${DB_PASS_OPENML:-ok}'*g" --in-place ${BASE_CONFIG_PATH}

sed "s*'ES_ENABLED', 'FILL_IN'*'ES_ENABLED', '${ES_ENABLED:-true}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'ES_URL', 'FILL_IN'*'ES_URL', '${ES_URL:-elasticsearch:9200}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'ES_USERNAME', 'FILL_IN'*'ES_USERNAME', '${ES_USERNAME:-elastic}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'ES_PASSWORD', 'FILL_IN'*'ES_PASSWORD', '${ES_PASSWORD:-default}'*g" --in-place ${BASE_CONFIG_PATH}

sed "s*'XML_ESCAPE_ENABLED', 'FILL_IN'*'XML_ESCAPE_ENABLED', '${XML_ESCAPE_ENABLED:-true}'*g" --in-place ${BASE_CONFIG_PATH}
sed "s*'JSON_ESCAPE_ENABLED', 'FILL_IN'*'JSON_ESCAPE_ENABLED', '${JSON_ESCAPE_ENABLED:-true}'*g" --in-place ${BASE_CONFIG_PATH}

INDEX_PATH=${OPENML_PATH}openml/index.php
sed "s/define('ENVIRONMENT', '.*')/define('ENVIRONMENT', '${PHP_ENVIRONMENT:-production}')/" --in-place ${INDEX_PATH}

PHP_INI_PATH=/usr/local/etc/php/php.ini
sed "s/mysqlnd.net_read_timeout = MYSQLND_NET_READ_TIMEOUT/mysqlnd.net_read_timeout = ${MYSQLND_NET_READ_TIMEOUT:-600}/" --in-place ${PHP_INI_PATH}
sed "s/allow_url_fopen = ALLOW_URL_FOPEN/allow_url_fopen = ${ALLOW_URL_FOPEN:-Off}/" --in-place ${PHP_INI_PATH}

cd /var/www/openml

INDEX_ES=${INDEX_ES:-false}
if [ "$INDEX_ES" = "true" ] ; then
  # Fix potential configuration issue rather than raise an error because the intention is clear here.
  export ES_ENABLED=true
	indices=('downvote', 'study', 'data', 'task', 'download', 'user', 'like', 'measure', 'flow', 'task_type', 'run')
	for index in "${indices[@]}"
	do
		curl -X DELETE ${ES_URL:-elasticsearch:9200}/${index}?ignore_unavailable=true
	done

	php index.php cron build_es_indices
  exit 0
fi

apache2-foreground
