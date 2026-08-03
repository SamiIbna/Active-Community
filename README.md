# Active Community

Active Community is an academic PHP/MySQL web application for a community cycling session platform. It supports user registration, login, profile access, instructor applications, session booking, reviews, and a leader dashboard for approving instructors and posting sessions.

This is an academic/project application, not a production service.

## Project Context

The project demonstrates a multi-page web application using PHP, HTML, CSS, JavaScript, and MySQL. It focuses on common operational workflows for a community activity platform:

- users registering and logging in;
- users booking cycling sessions;
- instructors applying to support sessions;
- a leader reviewing instructor applications;
- users submitting session reviews.

## Verified Features

- Public home page and navigation
- User registration with uploaded profile photo
- User login using PHP sessions
- Password hashing for registered users and instructor applications
- Profile page with role-aware links
- Instructor application form
- Instructor approval/rejection flow
- Session posting from the leader dashboard
- Session and instructor dropdown loading for booking
- Booking submission and booking list view
- Review submission form
- Shared CSS styling
- Wireframe XML included in the repository

## User Roles

- `user`: can register, log in, book sessions, view bookings, and submit reviews.
- `instructor`: can apply and be approved through the instructor workflow.
- `leader`: can access the leader dashboard, review instructor applications, and post sessions.

## Technology

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- PHP sessions
- Prepared statements through `mysqli` and `PDO`

## File Structure

```text
index.html                 Home page
register.html/.php         User registration
login.html/.php            User login
profile.php                Role-aware profile page
application.html/.php      Instructor application
leader-login.html/.php     Leader login
leader.php                 Leader dashboard
approve-instructor.php     Instructor approval flow
post-session.php           Session posting
book-session.html/.php     Session booking
view-booking.html/.php     Booking display
review.html/.php           Review submission
dbutils.php                MySQL connection helper
styles.css                 Shared styling
uploads/                   Uploaded local files
wireframe.xml              Project wireframe
```

## Setup

Requirements:

- PHP
- MySQL
- A local web server such as XAMPP, WAMP, MAMP, or PHP's built-in server

Configuration is currently hardcoded for local MySQL development in `dbutils.php`:

```php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "appdev";
```

Create the required MySQL database and tables before running the app. The repository does not currently include a complete SQL schema file, so the table structure must be recreated from the PHP queries or supplied separately.

To run locally with PHP's built-in server:

```bash
php -S localhost:8000
```

Then open:

```text
http://localhost:8000/index.html
```

## My Contribution

This repository contains the PHP pages, HTML forms, shared CSS, JavaScript-driven dropdown flows, database helper files, uploaded-file handling, and wireframe used for the Active Community project. The visible code covers registration, login, profile, booking, review, instructor application, approval, and leader session-posting workflows.

## Current Limitations

- The repository does not include a full SQL schema or migration file.
- Database credentials are hardcoded for local development.
- The leader login currently uses hardcoded credentials in `leader-login.php`.
- Uploaded files are stored in the local `uploads/` directory.
- Existing tracked files in `uploads/` should be reviewed before keeping this repository public.
- No automated tests are included.
- The app needs security review before any production use.

## Privacy And Security Notes

Do not commit real user uploads, personal documents, production database credentials, exported databases, logs, or generated session files. New files in `uploads/` are ignored by `.gitignore`, but files already tracked in the repository history still need manual review.
