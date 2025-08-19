#!/bin/bash
# This script should set up a CRON job to run cron.php every 24 hours.
# You need to implement the CRON setup logic here.

#absolute path to PHP and the cron.php script
PHP_PATH=$(which php)
CRON_PHP_PATH="$(cd "$(dirname "$0")" && pwd)/../cron.php"

#cron job
CRON_JOB="0 0 * * * $PHP_PATH $CRON_PHP_PATH > /dev/null 2>&1"

#check if the cron job already exists
(crontab -l 2>/dev/null | grep -F "$CRON_PHP_PATH") >/dev/null

if [ $? -eq 0 ]; then
  echo "CRON job already exists."
else
  # add the new cron job
  (crontab -l 2>/dev/null; echo "$CRON_JOB") | crontab -
  echo "CRON job successfully added to run every 24 hours."
fi
