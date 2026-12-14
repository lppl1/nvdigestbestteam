#!/bin/bash
#not committing but for reference: identical one on prod and on standby
cd /home/lap39/git/nvdigestbestteam
echo "DB: $(mysqldump --no-create-info --skip-comments nvdb | md5sum)"
echo "File Hash: $(md5sum database/*.php | md5sum)"
