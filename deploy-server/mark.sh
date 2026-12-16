#!/bin/bash
# usage: mark.sh frontend 1.0.2 failed|passed
sqlite3 /opt/deploy/deploy.db "UPDATE packages SET status='$3' WHERE name='$1' AND version='$2';"
echo "$1 $2 -> $3"
echo "$(date "+%F %T") $1 $2 marked $3 by $USER" >> /var/log/deploy-change.log
