# Security Policy

## Security Controls Implemented
- **Brute-Force Protection:** `backend/rate_limiter.php` locks out login after 5 failed attempts for 5 minutes (keyed by email + IP).
- **Password Hashing:** `PASSWORD_BCRYPT` via `password_hash()` and `password_verify()`.
- **Privilege Escalation Prevention:** Public registration hardcodes `role = 'user'`.
- **SQL Injection Mitigation:** Prepared statements across `login.php`, `register.php`, and `BookingForm.php`.
- **Security Headers & Debug Off:** `backend/security_headers.php` suppresses PHP errors and emits `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `CSP`, and conditional `HSTS`.
- **Localhost Guard:** `backend/setup_db.php` allows CLI and `127.0.0.1` / `::1` only.
- **Clean Data:** `other/jungle_safaris.sql` contains schema only; `frontend/admin.html` uses anonymized dummy records.