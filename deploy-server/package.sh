#!/bin/bash
NAME=$1
SRC=${2:-$HOME/git/nvdigestbestteam}
LIST=/opt/deploy/lists/$NAME.list
OUT=/var/www/html/packages
DB=/opt/deploy/deploy.db
[ -f "$LIST" ] || { echo "no file list: $LIST"; exit 1; } 

if [ "$(head -1 "$LIST")" = "#root" ]; then cd "$SRC" || exit 1
else cd "$SRC/$NAME" || { echo "no source folder: $SRC/$NAME"; exit 1; }; fi

FILES=$(mktemp); grep -v '^#' "$LIST" > "$FILES"

while read -r f; do [ -f "$f" ] || { echo "missing file: $f"; rm -f "$FILES"; exit 1; }; done < "$FILES"

N=$(sqlite3 $DB "SELECT COALESCE(MAX(patch),0)+1 FROM packages WHERE name='$NAME'")
VER="1.0.$N"

tar -czf "$OUT/$NAME-$VER.tgz" -T "$FILES" || { rm -f "$FILES"; exit 1; }
rm -f "$FILES"

SHA=$(sha256sum "$OUT/$NAME-$VER.tgz" | cut -d' ' -f1)

sqlite3 $DB "INSERT INTO packages (name,version,patch,sha256,path) VALUES ('$NAME','$VER',$N,'$SHA','$OUT/$NAME-$VER.tgz');"

echo "built $NAME-$VER ($SHA)"
echo "$(date '+%F %T') built $NAME-$VER sha256=$SHA by $USER" >> /var/log/deploy-change.log
