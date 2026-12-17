#!/bin/bash
PRIMARY=100.117.227.3
STANDBY=100.67.29.47
INI=$(readlink -f /home/janrexpanlilio/git/nvdigestbestteam/nvdigestmq/nvRabbitMQ.ini)
MISSES=0; HITS=0

restart_listeners() {
	systemctl restart logListener
	systemctl is-active --quiet dmzListener && systemctl restart dmzListener
}

sleep 60
while true; do
	if timeout 3 bash -c "</dev/tcp/$PRIMARY/5672"; then
		MISSES=0; HITS=$((HITS+1))
	else
		HITS=0; MISSES=$((MISSES+1))
	fi

	if [ $MISSES -ge 3 ] && grep -q "$PRIMARY" "$INI"; then
		sed -i "s/$PRIMARY/$STANDBY/g" "$INI"
		restart_listeners
		echo "prod broker down - switched to standby broker $STANDBY"
	fi

	if [ $HITS -ge 6 ] && grep -q "$STANDBY" "$INI"; then
		sed -i "s/$STANDBY/$PRIMARY/g" "$INI"
		restart_listeners
		echo "prod broker back - switched to prod broker $PRIMARY"
	fi

	sleep 5
done
