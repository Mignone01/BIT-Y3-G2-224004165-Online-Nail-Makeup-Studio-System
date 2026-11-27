# Online Nail & Makeup Studio System

Clients book nail and makeup services; staff and admins manage appointments, staff and services.
Vanilla PHP 8.1+, MySQL (PDO), HTML5/CSS3, JavaScript. No frameworks.

## Setup (XAMPP)
1. Copy this folder to `C:\xampp\htdocs\nail-studio`.
2. Start Apache and MySQL in the XAMPP control panel.
3. Open phpMyAdmin, go to Import, and run `database/schema.sql`, then `database/seed.sql`.
4. Check `app/config.php` (defaults: host `127.0.0.1`, db `nail_studio`, user `root`, empty password).
5. Open http://localhost/nail-studio/public/

For an existing installation, run `database/migrate_client_accounts.sql` once in phpMyAdmin instead of re-importing
`schema.sql` (which recreates the tables). Clients must register and log in before booking; the appointment list
shows each new booking's linked username and email.

For existing installations, also run `database/migrate_password_resets.sql` once. Password reset links are sent via PHP `mail()`;
configure mail delivery in XAMPP's `php.ini` and set `base_url` and `mail_from` in `app/config.php` for your site.

## Demo accounts (from seed.sql)
| Role | Username | Password |
|---|---|---|
| admin | admin | Admin@123 |
| staff | staff1 | Staff@123 |
| client | register your own at `?r=register` | |

## Structure
```
public/index.php      front controller + route table (method and role checks, CSRF check on every POST)
app/core.php          PDO, session, CSRF, escaping, render helpers
app/models.php        all SQL (prepared statements only)
app/controllers.php   validation + request handling
app/views/            templates (every output escaped with e() = htmlspecialchars)
public/css, js        responsive styles, validation, Fetch live search
database/             schema.sql, seed.sql
TEST_PLAN.md          15 test cases
```

## Database (3NF)
`users`, `services`, `staff`, `appointments`. `appointments.service_id` and `appointments.staff_id` are foreign keys
(ON DELETE RESTRICT, so a service or staff member with appointments cannot be deleted).

## Routes (`index.php?r=...`)
| Route | Method | Access | Purpose |
|---|---|---|---|
| home, services, book | GET | public | pages |
| api_services&q= | GET | public | JSON API used by live search |
| book_save | POST | public | create appointment (status pending) |
| register, register_do, login, login_do, logout | GET/POST | public | auth |
| service_form, service_save, service_delete | GET/POST | admin | services CRUD |
| staff_form, staff_save, staff_delete | GET/POST | admin | staff CRUD |
| staff | GET | admin, staff | staff list |
| appointments, appt_edit, appt_update, appt_delete | GET/POST | admin, staff | appointments CRUD |
| users | GET | admin | user list |

## CRUD coverage
services, staff, appointments: full CRUD. users: create (register) + read (login, admin list).

## Security
Prepared statements everywhere, `htmlspecialchars()` on all output, CSRF token on every POST, server-side validation
duplicating the JavaScript rules, `password_hash()` / `password_verify()`, `session_regenerate_id()` on login,
HttpOnly + SameSite cookies, role checks on every protected route, double-booking check per staff and time.

## Test evidence
Run the cases in `TEST_PLAN.md` and record Pass/Fail plus a screenshot name in the Result column.
