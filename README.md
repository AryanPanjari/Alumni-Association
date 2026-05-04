# Alumni Connect — Alumni Association Portal

A web-based portal for managing alumni, faculty, and student interactions within a college's Alumni Association. Built with PHP, MySQL, and vanilla HTML/CSS/JS.

---

## Features

- **Role-based login** — separate dashboards for Admin, Faculty, and Students
- **Department support** — Computer Science and Mechanical Engineering, each with their own pages
- **Query system** — Students and faculty can submit queries; admins can reply via email
- **Donation portal** — accepts donations via UPI or other payment methods
- **Events pages** — department-wise and home event listings
- **Clubs/Committees** — college committee information page
- **Mentor Faculty** — department-wise mentor faculty listing
- **Mission pages** — department and home mission statements
- **Admin panel** — manage users, view queries, send replies

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP (procedural) |
| Database | MySQL (via mysqli) |
| Mail | PHPMailer 7.x (SMTP/Gmail) |
| Frontend | HTML, CSS, JavaScript |
| Dependencies | Composer |

---

## Prerequisites

Before setting up, make sure you have:

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Composer (for installing PHP dependencies)
- A web server — Apache (XAMPP/WAMP) or Nginx
- A Gmail account with an App Password (for the email reply feature)

---

## Setup Instructions

### 1. Clone the repository

```bash
git clone https://github.com/your-username/your-repo-name.git
cd your-repo-name/ini_FP
```

### 2. Install dependencies

```bash
composer install
```

This will create the `vendor/` folder with PHPMailer.

### 3. Create the MySQL database

Open MySQL (via phpMyAdmin or terminal) and run:

```sql
CREATE DATABASE alumni;
USE alumni;
```

Then create the required tables:

```sql
CREATE TABLE users (
    Email      varchar(255) NOT NULL,
    APassword  int(255)     NOT NULL
);

CREATE TABLE faculty (
    FirstName   varchar(255) NOT NULL,
    LastName    varchar(255) NOT NULL,
    Email       varchar(255) NOT NULL,
    Batch       int(255)     NOT NULL,
    Department  varchar(255) NOT NULL,
    UPassword   int(255)     NOT NULL
);

CREATE TABLE student (
    PID         int(255)     NOT NULL,
    FirstName   varchar(255) NOT NULL,
    LastName    varchar(255) NOT NULL,
    Email       varchar(255) NOT NULL,
    Batch       int(255)     NOT NULL,
    Department  varchar(255) NOT NULL,
    Committee   varchar(50)  NOT NULL,
    SPassword   int(255)     NOT NULL
);

CREATE TABLE query (
    PID         int(255)     NOT NULL,
    FirstName   varchar(255) NOT NULL,
    LastName    varchar(255) NOT NULL,
    Email       varchar(255) NOT NULL,
    Queries     varchar(255) NOT NULL,
    SEmail      varchar(255) NOT NULL
);

CREATE TABLE donations (
    id              int(11)            NOT NULL AUTO_INCREMENT PRIMARY KEY,
    FirstName       varchar(50)        NOT NULL,
    LastName        varchar(50)        NOT NULL,
    Email           varchar(50)        NOT NULL,
    amount          int(255)           NOT NULL,
    payment_method  enum('UPI','','')  NOT NULL,
    upi_id          varchar(50)        NULL,
    donated_at      datetime           NOT NULL DEFAULT current_timestamp()
);
```

Insert at least one admin user to be able to log in and register others:

```sql
INSERT INTO users (Email, APassword) VALUES ('admin@example.com', 12345);
```

### 4. Configure the database connection

Open `backend/db.php` and update with your MySQL credentials:

```php
$servername = "localhost";
$username   = "root";
$password   = "your-mysql-password";   // ← change this
$dbname     = "alumni";
```

### 5. Configure the mail sender

Open `frontend/Requests/sending_mail.php` and fill in your Gmail SMTP details:

```php
$mail->Username   = 'your-email@gmail.com';
$mail->Password   = 'your-app-password';       // Gmail App Password, not your login password
$mail->setFrom('your-email@gmail.com', 'Alumni Connect');
```

To generate a Gmail App Password: Google Account → Security → 2-Step Verification → App Passwords.

### 6. Point your web server to the project

Place the `ini_FP/` folder inside your web server's root directory:
- **XAMPP**: `C:/xampp/htdocs/ini_FP/`
- **WAMP**: `C:/wamp64/www/ini_FP/`

Then visit: `http://localhost/ini_FP/frontend/Home/index.php`

---

## Folder Structure

```
ini_FP/
├── backend/
│   └── db.php                          # Shared database connection
├── frontend/
│   ├── Admin/                          # Admin dashboard
│   ├── Clubs/                          # College committees page
│   ├── donation/                       # Donation form and handler
│   ├── events_home/                    # Home events page
│   ├── events_Department-1/            # CS department events
│   ├── events_Department-2/            # MECH department events
│   ├── Faculty-Department-1/           # CS faculty dashboard
│   ├── Faculty-Department-2/           # MECH faculty dashboard
│   ├── Home/                           # Landing/home page
│   ├── login/                          # Login and registration
│   ├── manage_home/                    # Home management page
│   ├── manage_Department-1/            # CS management page
│   ├── manage_Department-2/            # MECH management page
│   ├── Mentor Faculty_Department-1/    # CS mentor faculty
│   ├── Mentor Faculty_Department-2/    # MECH mentor faculty
│   ├── mini_home/                      # Home mini section
│   ├── mini_Department-1/              # CS mini section
│   ├── mini_Department-2/              # MECH mini section
│   ├── Mission_home/                   # Home mission page
│   ├── Mission_Department-1/           # CS mission page
│   ├── Mission_Department-2/           # MECH mission page
│   ├── Queries_Admin/                  # Admin query view
│   ├── Queries_Student/                # Student query submission
│   ├── Requests/                       # Query reply and mail sending
│   ├── Student-Department-1/           # CS student dashboard
│   └── Student-Department-2/           # MECH student dashboard
├── vendor/                             # Composer dependencies (do not commit)
├── composer.json
└── composer.lock
```

---

## User Roles

| Role | How to access | Registered by |
|---|---|---|
| Admin | Login with users table email | Manually inserted in DB |
| Faculty | Login with faculty table email | Admin via Register page |
| Student | Login with PID + email | Admin via Register page |

---

## Notes

- The `vendor/` directory is not tracked in this repository. Run `composer install` after cloning to restore it.
- All database queries use prepared statements to prevent SQL injection.
- Sessions are used to protect all pages after login.
- Replace all placeholder values (`your-mysql-password`, `your-email@gmail.com`, `University-name`) before deploying.

This project was independently developed as a learning 
exercise. It is not affiliated with or endorsed by any 
institution.
© 2026 Aryan Panjari, Jeffin Manthuruthil, Parth Parab, Advait Pednekar. All rights reserved.