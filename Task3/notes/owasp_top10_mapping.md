# OWASP mapping

| Cat | Tested | Found |
|---|---|---|
| A01 Broken Access Control | yes | CSRF, LFI, RFI |
| A02 Crypto Failures | kind of | MD5 hashes |
| A03 Injection | yes | SQLi, XSS |
| A04 Insecure Design | maybe | no lockout |
| A05 Misconfig | yes | headers, allow_url_include |
| A06 Outdated Components | no | not exploited |
| A07 Auth Failures | yes | no lockout |
| A08 Integrity | no | didn't test |
| A09 Logging | no | didn't test |
| A10 SSRF | no | ran out of time |
