#!/bin/bash
#attempt atscript for checking if prod up
ini=/opt/dealdigest/frontend/current/nvdigestmq/nvRabbitMQ.ini
MISSES=0
sleep 60
while true; do
    if timeout 3 bash -c "</dev/tcp/100.117.227.3/5672"; then
	 MISSES=0
    else
        MISSES=$((MISSES+1))
    fi
    if [ $MISSES -ge 3 ] && grep -q 100.117.227.3 "ini"; then
	sudo sed -i 's/100.117.227.3/100.67.29.47/' ini
	sudo systemctl restart --now apache2 frontendListener 
    fi
    sleep 5
done
