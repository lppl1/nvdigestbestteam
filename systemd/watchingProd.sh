#!/bin/bash
#attempt atscript for checking if prod up
MISSES=0
sleep 60
while true; do
    if timeout 3 bash -c "</dev/tcp/100.117.227.3/5672"; then
        MISSES=0
    else
        MISSES=$((MISSES+1))
    fi
    if [ $MISSES -ge 3 ]; then
	sudo sed -i 's/100.117.227.3/100.67.29.47/' /opt/dealdigest/frontend/current/nvdigest/nvdigestmq/nvRabbitMQ.ini
	systemctl enable --now frontendListener 
	sudo systemctl restart apache2
    fi
    sleep 5
done
