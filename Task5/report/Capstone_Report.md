# Capstone Project - Full Attack Chain + Defense

Student: Aditya
Target lab: Metasploitable2 (192.168.139.128) + DVWA
Attacker: Kali Linux, host-only network
Window: Days 49-60

## Objective
Prove the full chain end to end: recon -> initial access -> execution -> persistence -> privilege escalation -> data access -> detection -> containment -> remediation. Then run one simulated incident through the IR playbook.

## Attack chain
1. Recon - Nmap -sV -O on the lab target (Task4/notes/nmap_metasploitable2_recon.txt).
2. Initial access - vsftpd 2.3.4 backdoor (CVE-2011-2523), root shell on 6200.
3. Secondary access - Shellshock CGI (CVE-2014-6271) for www-data, Samba usermap_script (CVE-2007-2447) for root.
4. Credential access - read /etc/shadow from root, crack with John (md5crypt + rockyou).
5. Post-exploitation recon from shell - id, uname -a, /etc/passwd, /etc/shadow, network interfaces.
6. Persistence (lab) - documented in report; not left running.
7. Egress check - confirmed target could reach outside the host-only NAT.
8. Detection - ran detection checks (scripts/detect.sh, real output in ir/detection_output.txt).

## Defense / hardening
- 21 vsftpd 2.3.4 -> upgrade, verify package signature
- 80 CGI Shellshock -> patch bash, remove CGI
- 139/445 Samba -> upgrade, disable usermap script
- 1524 bindshell -> remove inetd entry
- 6667 UnrealIRCd -> upgrade / restrict
- SSH -> disable msfadmin default, key-only, fail2ban
- 8180 Tomcat -> remove manager or restrict source IP
- /etc/shadow -> bcrypt/yescrypt, no shared passwords
- Egress -> default-deny outbound

## Incident response exercise
Ran one simulated incident through the playbook. Detection flagged 1524/tcp bindshell and an unknown user (simulated). Containment: isolated VM, blocked 1524/6200. Eradication: removed bindshell, reset msfadmin, rebuilt from clean snapshot. Recovery: verified scan clean. Lessons: log egress, lock default creds, patch cadence. Timeline in ir/Incident_Timeline.md.

## Real evidence
- ir/detection_output.txt - real WSL detection run.
- ir/websec0_github_audit.json - real WebSec0 TLS + HTTP header audit of github.com.

## Limitations
Host-only lab. Persistence simulated. Raw session output not pasted; commands in Task4/payloads.
