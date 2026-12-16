#!/bin/bash
# collect_deploy_info.sh - run on the deploy server, then paste the output into the Deployment Server Documentation
echo "=== $(hostname) ==="
hostnamectl | grep -E 'Operating System|Kernel|Virtualization'
echo "vCPU: $(nproc)"
echo "RAM: $(free -h | awk '/Mem:/{print $2}')"
echo "Disk: $(df -h / | awk 'NR==2{print $2" total, "$3" used"}')"
echo "Tailscale IP: $(tailscale ip -4 2>/dev/null | head -1)"
echo "Login: $(whoami)"
echo "Groups: $(id -nG)"
echo "Packages:"; dpkg -l 2>/dev/null | awk '/^ii/{print "  "$2" "$3}' | grep -E '^  (sqlite3|openssh-server|openssh-client|apache2|ufw|tailscale) '
echo "Catalog rows: $(sqlite3 /opt/deploy/deploy.db 'SELECT COUNT(*) FROM packages;' 2>/dev/null)"
echo "Package store size: $(du -sh /var/www/html/packages 2>/dev/null | cut -f1)"
echo "Firewall:"; sudo ufw status numbered
