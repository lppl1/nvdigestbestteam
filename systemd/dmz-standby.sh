#!/bin/bash
PROD=100.126.188.81
FLAG=/var/lib/dealdigest/ACTIVE
LOG=/home/janrexpanlilio/git/nvdigestbestteam/nvdigestmq/logging.php
notify() {
	echo "$1"
	timeout 15 php -r "require '$LOG'; logError('logDMZstandby','ALERT','$1 ('.gethostname().')');"
}
MISSES=0; HITS=0
rm -f $FLAG; sleep 60
while true; do
	if timeout 3 bash -c "</dev/tcp/$PROD/22"; then
		MISSES=0; HITS=$((HITS+1))
	else
		HITS=0; MISSES=$((MISSES+1))
	fi
	if [ $MISSES -ge 3 ] && [ ! -f $FLAG ]; then
		touch $FLAG; systemctl start dmzListener
		notify "prod-dmz DOWN - standby took over, needs fixing"
	fi
	if [ $HITS -ge 6 ] && [ -f $FLAG ]; then
		rm -f $FLAG; systemctl stop dmzListener
		notify "prod-dmz RECOVERED - standby back to idle"
	fi
	sleep 5
done
