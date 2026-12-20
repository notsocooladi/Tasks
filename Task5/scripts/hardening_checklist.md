# Hardening checklist - Metasploitable2 lab
- disable telnet (23), rsh (512-514)
- remove bindshell 1524 from /etc/inetd.conf, restart inetd
- vsftpd: upgrade, block 6200
- Samba: upgrade, disable username map script
- SSH: PermitRootLogin no, PasswordAuthentication no, fail2ban
- Tomcat: remove manager app or restrict by IP
- shadow: yescrypt/bcrypt, unique passwords
- firewall: default deny inbound except required; default deny egress
