#!/bin/bash
S=$(sqlite3 /opt/deploy/deploy.db "SELECT status FROM packages WHERE name='$1' AND version='$2';")
if [ "$S" = "passed" ]; then echo "OK: $1 $2 is passed, can go to prod"; exit 0
else echo "BLOCKED: $1 $2 is '$S', not passed"; exit 1; fi
