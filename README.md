# Campus Workshop Registration System

An academic PHP/MySQL web application for discovering campus workshops and managing student registrations. It connects students, organizers and administrators through role-based dashboards.

## Features
- Public workshop catalog and details
- Student and organizer accounts
- Workshop registration and cancellation
- Seat-capacity and scheduling-conflict checks
- Organizer workshop management (create, update, delete)
- Attendee lists and administrator/organizer roles
- Responsive HTML/CSS interface

## Technology

PHP, MySQL/MariaDB, MySQLi, HTML and CSS.

## Local setup

1. Install PHP with MySQLi and a MySQL-compatible database (for example, XAMPP).
2. Copy this project folder to the local web server document root (e.g. `htdocs/campus-workshops`).
3. Start the web server and database.
4. Import `database/install.sql` into a fresh database. It creates `campus_workshop_db` and synthetic sample records.
5. The local defaults in `config.php` are localhost, user root and an empty database password for local XAMPP. For other environments set `DB_HOST`, `DB_USER`, `DB_PASSWORD` and `DB_NAME` as appropriate. Never commit real credentials.
6. Open `http://localhost/campus-workshops/`. Register a new student or organizer account in the UI. Existing fictional accounts have NULL passwords and cannot be used until configured locally.

To try the administrator workflow, set a unique test password on the fictional seeded administrator through your local MySQL client. Replace the placeholder locally before running the statement; do not publish the resulting password:

```sql
USE campus_workshop_db;
UPDATE instructors SET password = 'REPLACE_WITH_LOCAL_TEST_PASSWORD'
WHERE email = 'instructor1@example.com' AND account_role = 'admin';
```

## Project structure
- `database/install.sql` — relational schema and fictional demonstration data.
- `assets/` — styles and visual assets.
- `uploads/` — sample workshop illustrations.
- Root PHP files — authentication, workshop catalog, student and organizer dashboards, registrations and administration.

## Scope and limitations

This project was built for academic demonstration, not production deployment. The original authentication uses plaintext passwords and some queries require parameterization; strengthen authentication, input validation, authorization, CSRF protection and output escaping before exposing it to the internet. Use only fictional data. Original demonstration credentials and student/instructor identity fixtures have been replaced with synthetic records and disabled logins in the public copy.

No production data is included.
