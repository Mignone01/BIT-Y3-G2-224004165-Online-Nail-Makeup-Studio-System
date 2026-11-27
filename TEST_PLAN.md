# Test Plan

Start from a fresh import of `schema.sql` and `seed.sql`. Record Pass/Fail and a screenshot name in the last column.

| # | Type | Steps | Expected | Result |
|---|---|---|---|---|
| 1 | Happy | Register `amina_k`, amina@test.com, `Pass1234`, same confirm | Account created, redirected to login | |
| 2 | Failure | Register with password `abc` | Error shown (JS and server), no account created | |
| 3 | Failure | Register with username `admin` | "already registered" error | |
| 4 | Happy | Log in as `admin` / `Admin@123` | Redirected to appointments, nav shows Staff and Users | |
| 5 | Failure | Log in with a wrong password | "Wrong username or password.", no session | |
| 6 | Happy | Type "gel" in the services search box | List filters without page reload (Network tab shows `api_services`) | |
| 7 | Happy | Book a service for a future time with valid name and phone | Flash "Booking received"; row appears as pending for staff | |
| 8 | Failure | Book with a past date | Error "must be in the future" | |
| 9 | Failure | Book the same staff member at an already booked time | Error "already booked" | |
| 10 | Failure | Book with phone `abc` | Blocked by JS; server also rejects if JS is disabled | |
| 11 | Happy | As admin, add, edit and delete a new service | Each action succeeds and is reflected in the list | |
| 12 | Failure | As admin, delete a service that has appointments | "Cannot delete" message, service remains | |
| 13 | Failure | Submit any POST form with the `csrf` field removed (dev tools) | 403 "Invalid or missing CSRF token" | |
| 14 | Failure | As a client (or logged out), open `?r=appointments` and `?r=users` | Redirect to login / 403 Forbidden | |
| 15 | Security | Add a service named `<script>alert(1)</script>` | Shown as plain text, no alert | |
