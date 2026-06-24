# CyberGuard Training System

A complete web-based **Cybersecurity Awareness & Training Platform** built with PHP, MySQL, HTML, CSS, and JavaScript.

## Quick Start (XAMPP)

1. Copy `cyberguard-training-system` to `C:\xampp\htdocs\`
2. Start Apache and MySQL in XAMPP
3. Import `database.sql` via phpMyAdmin
4. Visit `http://localhost/cyberguard-training-system/install.php`
5. Open `http://localhost/cyberguard-training-system/`
6. Delete `install.php` after setup

## Default Admin Login

| Email | Password |
|-------|----------|
| admin@cyberguard.com | Admin@123456 |

> Password is set when you run `install.php`.

## Configuration

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cyberguard_training');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', '/cyberguard-training-system');
```

## Features

- User registration, login, forgot/reset password
- Role-based access (Admin / User)
- CSRF protection, PDO, password hashing
- Courses, lessons, videos, quizzes (70% pass)
- Progress tracking and certificates with QR verification
- Admin dashboard with Chart.js analytics
- User/course/quiz/certificate CRUD
- City/location analytics and audit logs
- Export reports to CSV, Excel, PDF
- Print support for reports and certificates
- Dark/Light theme (localStorage)
- Mobile responsive design
- SweetAlert delete confirmations and toast notifications

## Sample Course

**Cybersecurity Awareness Fundamentals** includes 11 lessons:
Introduction, Password Security, Phishing, Social Engineering, Safe Browsing, Email Security, Malware, Data Protection, Mobile Security, Public Wi-Fi, Incident Reporting — plus a 10-question quiz.

## Folder Structure

```
config/          Database config
includes/        Auth, CSRF, functions, layouts
assets/          CSS, JS, images
admin/           Admin panel
user/            User dashboard
exports/         PDF, Excel, CSV export
uploads/         Profile pics, thumbnails, videos
```

## Certificate Verification

```
http://localhost/cyberguard-training-system/certificate-verify.php?id=CG-XXXXXXXX-2026
```

## Troubleshooting

| Problem | Fix |
|---------|-----|
| DB connection error | Check MySQL is running and credentials in `config/database.php` |
| Admin login fails | Run `install.php` |
| CSS not loading | Verify `BASE_URL` matches your folder name |
| Upload errors | Ensure `uploads/` subfolders are writable |

## License

Open source — for educational use.
