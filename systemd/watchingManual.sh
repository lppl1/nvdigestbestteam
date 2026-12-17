#!/bin/bash

if ! timeout 3 bash -c "</dev/tcp/100.117.227.3/5672"; then
	echo "prod not up.";
	exit 1
fi

sed -i 's/100.117.227.3/100.67.29.47/' /opt/dealdigest/frontend/current/nvdigestmq/nvRabbitMQ.ini
sudo systemctl restart apache2
systemctl restart frontendListener

