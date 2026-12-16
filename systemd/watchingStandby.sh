#!bin/bash
#script that checks if prod is back up then switches to it from standby

sleep 60
while true; do
	if timeout 3 bash -c "</dev/tcp/100.117.227.3/5672"; then
		MISSES=0
	else
		MISSES=$((MISSES+1))
	fi
 	if [ $MISSES -ge 3 ]; then
	sudo sed -i 's/100.67.29.47/100.117.227.3/' /opt/dealdigest/frontend/current/nvdigest/nvdigestmq/nvRabbitMQ.ini
        systemctl enable --now frontendListener
        sudo systemctl restart apache2
	fi
	sleep 5
done

# need to change the top if statement to properly match but this should be good
