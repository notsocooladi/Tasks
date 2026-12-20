# Incident Response Playbook

## Phases
1. Preparation - asset inventory, baseline scan, IR roles, clean snapshots.
2. Detection & Analysis - alerts/logs/scan diffs; confirm scope and IOCs.
3. Containment - isolate VM/network, block attacker IP/ports, disable accounts.
4. Eradication - remove backdoors, patch/upgrade entry point, reset creds.
5. Recovery - restore clean snapshot, verify via scan, monitor.
6. Post-incident - timeline, root cause, lessons, update playbook.

## Quick checks
- Unexpected listening ports: ss -tulpn / netstat -tulpn
- Bind shells/backdoors: 1524, 6200, 4444
- New users: tail /etc/passwd
- Samba/vsftpd versions: banner grab / nmap -sV
- Egress: ping 8.8.8.8

## Escalation
Contain first, investigate second. Preserve evidence before wiping.
