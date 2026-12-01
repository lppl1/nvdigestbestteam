#!/bin/bash
#attempt atscript for checking if prod up
MISSES=0
sleep 60
while true; do
	if timeout 3 bash -c "</dev/tcp/100.117.227.3/5672"; then
		MISSES=0
	else
		MISSES=$((MISSES+1)); then
	fi
	if [$MISSES -ge 3]; then
		systemctl enable --now dbListener dmzListener logListener
	fi
	sleep 5
done

