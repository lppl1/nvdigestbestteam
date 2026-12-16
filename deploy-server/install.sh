#!/bin/bash
# usage: install.sh NAME VERSION SHA256
NAME=$1
VER=$2 
SHA=$3
BASE=/opt/dealdigest/$NAME; PKG=/tmp/$NAME-$VER.tgz
[ -f "$PKG" ] || { echo "package not found: $PKG"; exit 1; }
[ "$(sha256sum $PKG | cut -d' ' -f1)" = "$SHA" ] || { echo "CHECKSUM MISMATCH $VER"; exit 1; }
mkdir -p $BASE/releases/$VER
tar xzf $PKG -C $BASE/releases/$VER
for f in host.ini nvRabbitMQ.ini local.ini; do
  [ -f /opt/dealdigest/shared/$f ] && [ -d $BASE/releases/$VER/nvdigestmq ] && ln -sfn /opt/dealdigest/shared/$f $BASE/releases/$VER/nvdigestmq/$f
done
ln -sfn $BASE/releases/$VER $BASE/current.new && mv -Tf $BASE/current.new $BASE/current
healthy=no
case $NAME in
  frontend)
    for i in $(seq 1 15); do
      code=$(curl -sk -o /dev/null -w "%{http_code}" https://localhost/login.html 2>/dev/null)
      [ "$code" = "200" ] && { healthy=yes; break; }
      sleep 2
    done
    loc=$(curl -sI http://localhost/login.html 2>/dev/null | grep -i '^location' | tr -d '\r')
    if [ -n "$loc" ] && ! echo "$loc" | grep -qE 'https://[^/]+/'; then
      echo "WARNING: redirect looks malformed: $loc"
    fi ;;
  database) php -l $BASE/current/database/dbListener.php >/dev/null 2>&1 && healthy=yes ;;
  dmz)      php -l $BASE/current/dmz/dmz_listener.php >/dev/null 2>&1 && healthy=yes ;;
esac
[ "$healthy" = yes ] && echo "OK $VER" || echo "HEALTH FAIL $VER"

