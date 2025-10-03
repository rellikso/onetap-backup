#!/bin/bash
path=`readlink -f ${BASH_SOURCE:-$0}`
dir_path=`dirname $path`/../

cd $dir_path

LOG_FILE="./storage/logs/webhook-check-$(date +\%F).log"

/www/server/php/83/bin/php artisan app:check-telegram-webhook >> "$LOG_FILE" 2>&1

find ./storage/logs/ -name "webhook-check-*.log" -mtime +3 -exec rm {} \;
