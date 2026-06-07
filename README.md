# JobConnect

A PHP/MySQL job board and career portal skeleton built with Bootstrap 5.

## What is included

- Responsive public pages: Home, About, Contact, Browse Jobs, Job Details, Company Profile
- Authentication: Register, Login, Logout
- Role-based dashboard placeholders for Job Seekers, Employers, and Admins
- Shared layout with header/footer and Bootstrap 5 styling
- Database schema for users, companies, jobs, applications, resumes, reviews, messages, notifications, and more

## Installation

1. Copy the project into your XAMPP `htdocs` folder.
2. Start Apache and MySQL.
3. Open phpMyAdmin or another MySQL client.
4. Run `sql/jobconnect_schema.sql` to create the database and tables.
5. Update `includes/config.php` if needed with your database credentials.
6. Open `http://localhost/index.php` in your browser.

## User roles

- `job_seeker` can register and access the Job Seeker dashboard
- `employer` can register and access the Employer dashboard
- `admin` can be manually created in the database

## Next steps

- Add complete CRUD flows for job posting, application tracking, resume management, company profiles, and messaging
- Implement file upload handling, CSRF tokens, and AJAX endpoints
- Expand employer and admin dashboards with real data summaries
- Add company reviews, job alerts, saved jobs, and notifications

## Notes

- Passwords are hashed using `password_hash()`.
- Queries use prepared statements to avoid SQL injection.
- The site uses Bootstrap CDN for UI styling.
