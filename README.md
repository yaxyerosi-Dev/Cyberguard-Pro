# CyberGuard Training System

A complete web-based Cybersecurity Awareness and Training Platform developed using PHP, MySQL, HTML, CSS, and JavaScript. The system helps students, employees, and general users improve their cybersecurity knowledge through online courses, lessons, quizzes, progress tracking, certificates, and reports.

---

# Features

## Authentication Module

* User Registration
* User Login
* Admin Login
* Secure Logout
* Password Hashing using `password_hash()`
* Password Verification using `password_verify()`
* Session-Based Authentication
* Role-Based Access Control
* Forgot Password
* Account Status Management

## User Features

* Responsive User Dashboard
* Browse Cybersecurity Courses
* Enroll in Courses
* Watch Training Videos
* Read Lessons
* Complete Lessons
* Take Quizzes
* View Progress Tracking
* Earn Certificates
* Download Certificates
* Print Certificates
* View Notifications
* Update Profile Information
* Upload Profile Picture

## Admin Features

* Dashboard Analytics
* User Management
* Course Management
* Lesson Management
* Quiz Management
* Certificate Management
* Reports & Analytics
* Notifications Management
* Audit Logs
* City Analysis
* System Settings

## Reports

* User Reports
* Course Reports
* Quiz Reports
* Progress Reports
* Certificate Reports
* City Analysis Reports

## Export Options

* PDF Export
* Excel Export
* CSV Export
* Print Reports

## Additional Features

* Dark Mode / Light Mode
* Responsive Design
* QR Code Certificate Verification
* Search and Filter
* Activity Logs
* Mobile Friendly Interface

---

# Technology Stack

| Technology | Purpose                       |
| ---------- | ----------------------------- |
| PHP        | Backend Development           |
| MySQL      | Database Management           |
| HTML5      | Structure                     |
| CSS3       | Styling                       |
| JavaScript | Interactivity                 |
| PDO        | Secure Database Access        |
| XAMPP      | Local Development Environment |

---

# Project Structure

```text
cyberguard-training-system/
│
├── config/
│   └── database.php
│
├── includes/
│   ├── auth.php
│   ├── functions.php
│   ├── header.php
│   ├── footer.php
│   ├── sidebar.php
│   └── csrf.php
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── admin/
│   ├── dashboard.php
│   ├── users.php
│   ├── courses.php
│   ├── lessons.php
│   ├── quizzes.php
│   ├── certificates.php
│   ├── reports.php
│   ├── city-analysis.php
│   ├── audit-logs.php
│   └── settings.php
│
├── user/
│   ├── dashboard.php
│   ├── courses.php
│   ├── lesson.php
│   ├── quiz.php
│   ├── certificates.php
│   ├── profile.php
│   └── notifications.php
│
├── uploads/
│   ├── profiles/
│   ├── videos/
│   └── thumbnails/
│
├── database.sql
├── index.php
├── login.php
├── register.php
├── logout.php
└── README.md
```

---

# Database Tables

The system contains the following main tables:

1. users
2. courses
3. lessons
4. enrollments
5. lesson_progress
6. quizzes
7. quiz_questions
8. quiz_attempts
9. certificates
10. notifications
11. audit_logs
12. settings

These tables are connected using primary keys and foreign key relationships to maintain data integrity and support all system functionalities.

---

# Installation Guide

## Step 1: Install XAMPP

Download and install XAMPP from:

https://www.apachefriends.org

Start:

* Apache
* MySQL

---

## Step 2: Copy Project

Copy the project folder:

```text
cyberguard-training-system
```

into:

```text
C:\xampp\htdocs\
```

---

## Step 3: Create Database

Open:

```text
http://localhost/phpmyadmin
```

Create a database:

```sql
cyberguard_training
```

---

## Step 4: Import Database

Import:

```text
database.sql
```

into the database.

---

## Step 5: Configure Database Connection

Open:

```php
config/database.php
```

Update database credentials:

```php
$host = 'localhost';
$dbname = 'cyberguard_training';
$username = 'root';
$password = '';
```

---

## Step 6: Run the Project

Open your browser:

```text
http://localhost/cyberguard-training-system
```

---

# Default Admin Account

Email:

```text
admin@cyberguard.com
```

Password:

```text
Admin@12345
```

Note: Change the default password after the first login.

---

# Security Features

* Password Hashing
* Session Protection
* Role-Based Access Control
* CSRF Protection
* SQL Injection Prevention
* XSS Protection
* Input Validation
* Secure Logout
* Audit Logging

---

# Certificate Verification

Certificates contain:

* Certificate ID
* Student Name
* Course Name
* Issue Date
* QR Code

Each certificate can be verified through the certificate verification page.

---

# City Analysis Module

The City Analysis module uses the city/location information provided during user registration. It analyzes user distribution across different cities and generates statistics, reports, charts, and analytics to help administrators understand regional participation and engagement in cybersecurity training programs.

---

# Future Improvements

* Email Notifications
* Two-Factor Authentication (2FA)
* Live Classes
* Discussion Forums
* Multi-Language Support
* Mobile Application
* Advanced Analytics Dashboard

---

# Developer

CyberGuard Training System

University Project

Developed using PHP, MySQL, HTML, CSS, and JavaScript.

Version: 1.0
