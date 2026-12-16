#!/bin/bash
sqlite3 /opt/deploy/deploy.db "SELECT version FROM packages WHERE name='$1' AND status='passed' ORDER BY patch DESC LIMIT 1;"
