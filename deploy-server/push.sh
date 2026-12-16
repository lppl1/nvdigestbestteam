#!/bin/bash
# usage: push.sh NAME VERSION USER@HOST [prod]
NAME=$1; VER=$2; HOST=$3; ENVN=$4; DB=/opt/deploy/deploy.db
if [ "$ENVN" = "prod" ]; then /opt/deploy/can_promote.sh $NAME $VER || exit 1; fi
ROW=$(sqlite3 $DB "SELECT path, sha256 FROM packages WHERE name='$NAME' AND version='$VER';")
PKG=${ROW%%|*}; SHA=${ROW##*|}
[ -f "$PKG" ] || { echo "package file not found for $NAME $VER"; exit 1; }
scp -q "$PKG" ~/install.sh $HOST:/tmp/ || { echo "scp failed"; exit 1; }
ssh $HOST "bash /tmp/install.sh $NAME $VER $SHA" | tee /tmp/push.out
echo "$(date '+%F %T') pushed $NAME $VER to $HOST ${ENVN:+($ENVN)} by $USER: $(tail -1 /tmp/push.out)" >> /var/log/deploy-change.log
