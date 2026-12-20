# Simulated Incident Timeline

| Time | Event | Action |
|---|---|---|
| T+0 | Detection script flags 1524/tcp open | Confirm with nmap -sV |
| T+5m | Bindshell identified as root shell | Isolate VM, block port |
| T+10m | Unknown user in /etc/passwd (simulated) | Disable account, preserve log |
| T+20m | Entry point: vsftpd 2.3.4 | Patch/upgrade |
| T+30m | Shadow hashes exposed | Reset all lab creds |
| T+45m | Clean snapshot restored | Re-scan, verify baseline |
| T+60m | Lessons + playbook update | Report |
