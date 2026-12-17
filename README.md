# Contact Manager (Custom PHP MVC)

A lightweight Contact Manager built with native PHP, PDO (MySQL), and a custom MVC architecture without external frameworks.

## Features
- Full CRUD operations (`list`, `add`, `edit`, `delete`) for `contacts`.
- Custom MVC layout (`models/`, `views/`, `controllers/`, and front controller `index.php`).
- Single-admin authentication protecting `add`, `edit`, and `delete` actions.

## Setup Instructions
1. Place the project folder inside your web server root (e.g., `htdocs/contact_manager`).
2. Import `database.sql` into MySQL via phpMyAdmin.
3. Update credentials in `config/database.php` if needed.
4. Open `http://localhost/contact_manager/index.php` in your browser.
5. Default admin login:
   - Username: `admin`
   - Password: `password`

## Security Checklist
- [x] **Prepared Statements (PDO):** All SQL queries use parameterized prepared statements to prevent SQL Injection.
- [x] **Output Escaping (XSS Protection):** All dynamic output is escaped using `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- [x] **Password Hashing:** Admin passwords are stored as bcrypt hashes and verified with `password_verify()`.
- [x] **Server-Side Input Validation:** Name, email, and phone inputs are validated on the server before database operations.
- [x] **Access Control:** Only authenticated admin sessions can access `create`, `edit`, and `delete` actions.
- [x] **Session Fixation Protection:** `session_regenerate_id(true)` is called on successful login.

## Integrity Statement & Sources
I confirm that this assignment was completed individually. AI assistance was used transparently to structure boilerplate MVC files and review security best practices; all code was reviewed, understood, and tested locally by me.

**Sources:**
- PHP Official Manual — PDO: https://www.php.net/manual/en/book.pdo.php
- PHP Official Manual — Password Hashing: https://www.php.net/manual/en/function.password-hash.php
- PHP Official Manual — `htmlspecialchars`: https://www.php.net/manual/en/function.htmlspecialchars.php

**Signed:** Abdulkarim  
**Date:** 2026-12-17
