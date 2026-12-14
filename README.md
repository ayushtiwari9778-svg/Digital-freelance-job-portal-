# Digital Freelance Job Portal (SkillLink)

A beginner-friendly B.Tech mini project built with HTML, CSS, JavaScript, PHP and MySQL.

## Features
- Freelancer and client registration/login
- Password hashing and PHP session authentication
- Client job posting
- Dynamic open-jobs listing and job search
- Freelancer job applications (duplicate applications are prevented)
- Client dashboard with applicant list
- Responsive light-colour interface

## Requirements
- XAMPP (Apache + PHP + MySQL/MariaDB)
- A modern web browser

## Run using XAMPP
1. Copy the `Digital_Freelance_Job_Portal` folder into XAMPP's `htdocs` directory.
   - Windows example: `C:\xampp\htdocs\Digital_Freelance_Job_Portal`
   - Linux example: `/opt/lampp/htdocs/Digital_Freelance_Job_Portal`
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin` in your browser.
4. Select **Import**, choose the included `database.sql` file, and click **Import/Go**. It creates the `freelance_portal` database and its three tables.
5. If your MySQL username/password is not the XAMPP default (`root` with an empty password), update `config/database.php`.
6. Open `http://localhost/Digital_Freelance_Job_Portal/`.

## Quick test
1. Register a user with account type **Client**.
2. Login and choose **Post a Job** from the dashboard.
3. Register a second account with account type **Freelancer** (use a different email).
4. Open **Find Jobs**, apply to the job, then check the freelancer dashboard.
5. Login as the client and use the application count in the dashboard to view applicants.

## Project structure
```text
Digital_Freelance_Job_Portal/
├── index.php
├── login.php
├── register.php
├── dashboard.php
├── jobs.php
├── post_job.php
├── apply_job.php
├── applications.php
├── logout.php
├── database.sql
├── README.md
├── config/
│   └── database.php
├── css/
│   └── style.css
└── js/
    └── script.js
```

## Notes
- The app uses PDO prepared statements, `password_hash()` / `password_verify()`, output escaping, and session ID regeneration on login.
- This is a college mini-project starter. For production use, add CSRF protection, email verification, password reset, rate limiting, and stronger deployment configuration.
