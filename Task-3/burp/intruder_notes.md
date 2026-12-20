# Burp notes
Proxy 127.0.0.1:8080. CA cert imported from http://burp.
POST /DVWA/login.php -> username=admin&password=password&Login=Login
Changed password to 'password', got 302 + Set-Cookie -> creds worked.
Intruder: Sniper, 50 common passwords, all 200 same length except one 302, response ~12ms flat.
