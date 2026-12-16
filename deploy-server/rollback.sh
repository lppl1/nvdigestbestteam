#!/bin/bash
# usage: rollback.sh frontend 1.0.1
BASE=/opt/dealdigest/$1
ln -sfn $BASE/releases/$2 $BASE/current
echo "rolled back $1 to $2"
