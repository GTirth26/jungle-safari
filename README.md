# Jungle Safari Booking Platform

A wildlife safari and resort discovery portal with a PHP/MySQL authentication and booking backend featuring login rate limiting, bcrypt password hashing, and server-side input validation.

**Live Frontend Demo:** [https://gtirth26.github.io/jungle-safari/](https://gtirth26.github.io/jungle-safari/)

---

## Overview & Problem Statement

This web project demonstrates a multi-page safari information, resort showcase, and reservation workflow with separated `frontend/`, `backend/`, and `other/` directories.

## Key Features

- **Safari & Resort Portal (`frontend/`):** Park guides (`information.html`–`information6.html`), resort pages (`resort1.html`–`resort5.html`), booking form (`BookingForm.html`), login/register pages, and responsive styling.
- **Hardened PHP Auth (`backend/login.php`, `backend/register.php`):**
  - File-backed per-email + IP rate limiter (`backend/rate_limiter.php`: `5` failed attempts → `5-minute` lockout).
  - `PASSWORD_BCRYPT` hashing and `session_regenerate_id(true)` on login.
  - Public signup enforces `role = 'user'` (blocks client-supplied privilege escalation).
- **Validated Bookings (`backend/BookingForm.php`):** Server-side email, phone, and person-count (`1–50`) validation with server-calculated totals and prepared statements.
- **Security Headers & Cleanup:** `backend/security_headers.php` disables error display and adds standard security headers. Legacy insecure `home.php` and debug DB listing scripts were removed. `setup_db.php` is restricted to CLI/localhost.

## Technology Stack

- **Frontend:** HTML5, CSS3, Bootstrap 4 / Tailwind CSS, JavaScript
- **Backend:** PHP 8+ (MySQLi prepared statements, sessions, bcrypt)
- **Database:** MySQL / MariaDB (`other/jungle_safaris.sql`, default local port `3307`)

## Folder Structure

```text
jungle-safari/
├── frontend/               # Safari pages, resort views, booking & auth UI
├── backend/                # PHP auth, rate_limiter.php, booking, security_headers.php
├── other/
│   ├── jungle_safaris.sql  # Clean schema only (no real booking/user rows)
│   └── update.ps1          # Helper script
├── .github/workflows/
│   └── ci.yml              # Automated PHP lint check
├── SECURITY.md
└── LICENSE
```

## Setup & Local Execution

1. Start Apache & MySQL (XAMPP default port in `backend/db.php` is `3307`).
2. Import `other/jungle_safaris.sql`:
   ```bash
   mysql -u root -P 3307 < other/jungle_safaris.sql
   ```
3. Serve via Apache/XAMPP and visit `http://localhost/jungle-safari/frontend/home.html`.
4. Verify PHP syntax:
   ```bash
   php -l backend/*.php
   ```

## Known Limitations

- GitHub Pages hosts only the static `frontend/` showcase; PHP authentication and booking submission require a local or remote PHP/MySQL server.
- `frontend/booking.html` contains legacy AJAX calls referencing `admin2.php`, which is not part of this repository.
- `frontend/admin.html` is a static demo dashboard displaying anonymized dummy records only.

## Future Improvements

- Replace legacy `booking.html` references with the active `backend/BookingForm.php` endpoint.
- Connect `frontend/admin.html` to a session-authenticated PHP admin endpoint.
- Load DB credentials from `.env`.

## License

MIT License — see [LICENSE](LICENSE).