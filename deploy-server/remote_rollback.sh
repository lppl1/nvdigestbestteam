#!/bin/bash
# usage: remote_rollback.sh NAME USER@HOST   (rolls back to the newest passed version)
V=$(/opt/deploy/lastgood.sh $1); [ -n "$V" ] || { echo "no passed version"; exit 1; }
ssh $2 "bash -s $1 $V" < ~/rollback.sh
echo "$(date '+%F %T') rolled back $1 to $V on $2 by $USER" >> /var/log/deploy-change.log
