#!/usr/bin/env bash
echo "== listening ports =="
ss -tulpn 2>/dev/null || netstat -tulpn 2>/dev/null
echo "== suspicious shells =="
ps aux | grep -E "nc|ncat|socat|bash -i" | grep -v grep
echo "== users =="
cat /etc/passwd
echo "== shadow perms =="
ls -l /etc/shadow
echo "== egress test =="
ping -c 1 -W 2 8.8.8.8 >/dev/null 2>&1 && echo "EGRESS OK" || echo "EGRESS BLOCKED"
