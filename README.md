# Student Records Management System

## Project description

The Student Records Management System is a lightweight school-administration application for maintaining student demographic records. It uses plain PHP and a small Model-View-Controller (MVC) structure, with MySQL as the data store. No PHP framework or authentication system is used.

## Objectives

- Keep student information in a consistent MySQL database.
- Provide clear workflows to create, read, update, search, filter, and delete records.
- Summarize total, male, and female student counts on a live dashboard.
- Demonstrate separation of routing, application logic, database queries, and HTML views.
- Apply server-side validation and basic web-form protections.

## Features

- Responsive administration dashboard with database-backed totals and the five most recently added students.
- Student directory with name search, sex filter, useful empty states, and view/edit/delete actions.
- Student profile with personal details and created/updated timestamps.
- Add and edit forms with server-side required-field, length, sex, encoding, and date validation.
- Delete is performed only by POST, requires a CSRF token, and asks for browser confirmation.
- PDO prepared statements for data operations; output is escaped with `htmlspecialchars()`.
- Successful create, update, and delete actions use Post/Redirect/Get and display a one-time message.
- About System page; no Logout link is shown because authentication is not implemented.

## Technologies

- PHP 8.2/8.3 (plain PHP)
- MySQL or MariaDB with PDO MySQL
- HTML5, CSS3, and JavaScript
- Bootstrap 5 and Bootstrap Icons
- Apache / XAMPP

## MVC architecture

- **Model:** `app/models/Student.php` contains the student SQL queries, dashboard statistics, and database writes.
- **View:** `app/views/` contains the shared layout and dashboard/student page templates. Views escape database and user-provided text before rendering.
- **Controller:** `app/controllers/` handles requests, validates input, checks CSRF tokens, selects views, and redirects after successful writes.
- **Core:** `app/core/` contains the router, autoloader, PDO connection, and reusable controller/model classes.
- **Front controller:** `public/index.php` initializes secure session settings and the autoloader before dispatching requests through `App`.
- **Configuration:** `config/Config.php` supplies local database defaults and supports environment-variable overrides.

## Database structure

The importable schema is in `database/student_db.sql`. It creates database `student_db` and an InnoDB `students` table:

| Column | Type | Constraints |
| --- | --- | --- |
| `id` | `BIGINT UNSIGNED` | Auto-increment primary key |
| `first_name` | `VARCHAR(100)` | Not null |
| `middle_name` | `VARCHAR(100)` | Nullable |
| `last_name` | `VARCHAR(100)` | Not null |
| `suffix` | `VARCHAR(20)` | Nullable |
| `sex` | `ENUM('Male','Female')` | Not null |
| `birth_day` | `DATE` | Not null |
| `created_at` | `TIMESTAMP` | Defaults to current timestamp |
| `updated_at` | `TIMESTAMP` | Defaults to current timestamp; updates automatically |

The schema also adds indexes for the name columns, sex, and creation time. No sample student data is inserted.

## Folder structure

```text
.
├── app/
│   ├── controllers/        Home.php, Students.php
│   ├── core/               App.php, Autoload.php, Controller.php, Database.php, Model.php
│   ├── models/             Student.php
│   └── views/
│       ├── dashboard/      index.php, about.php
│       ├── errors/         application.php, csrf.php
│       ├── layouts/        header.php, sidebar.php, footer.php
│       └── students/       index.php, create.php, show.php, update.php, _form.php
├── config/                 Config.php
├── database/               student_db.sql
├── .htaccess               disables listing and blocks private folders under htdocs
├── public/
│   ├── assets/
│   │   ├── css/            style.css
│   │   ├── images/         image assets (empty by default)
│   │   └── js/             script.js
│   ├── .htaccess
│   └── index.php
├── README.md
└── .gitignore
```

`public/` is the web entry point. In production, configure the web server's document root to `public/` so application and database files are not directly web-accessible.

## Installation and XAMPP

1. Place this workspace under `C:\xampp\htdocs\STUDENT RECORDS MANAGEMENT SYSTEM` (the project files are already at this workspace root; do not make another nested project folder).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel. Confirm PHP has the `pdo_mysql` extension enabled.
3. Open phpMyAdmin, select **Import**, and import `database/student_db.sql`. It creates `student_db` and the empty `students` table.
4. The local configuration defaults are:
   - Host: `127.0.0.1`
   - Port: `3307` for the current XAMPP installation in this workspace
   - Database: `student_db`
   - User: `root`
   - Password: empty (the standard local XAMPP default; set a password if your MySQL account uses one)
5. If your MySQL values differ, set `STUDENT_DB_HOST`, `STUDENT_DB_PORT`, `STUDENT_DB_NAME`, `STUDENT_DB_USER`, and `STUDENT_DB_PASSWORD` in the PHP/Apache process environment. The default port can also be changed in `Config::databasePort()`. Do not commit credentials.
6. Ensure Apache has `mod_rewrite` enabled and permits `.htaccess` overrides (`AllowOverride All`) for the project root and `public/`.
7. Open the application at:

   `http://localhost/STUDENT%20RECORDS%20MANAGEMENT%20SYSTEM/public/`

   If deploying with a virtual host whose document root is already the `public/` directory, open that virtual-host URL instead.

The root `.htaccess` also disables directory listings and denies direct HTTP requests to `app/`, `config/`, and `database/` when the project is served from the XAMPP `htdocs` directory. It requires Apache overrides for the project root as well.

## Testing and verification

The following checks were run in this XAMPP workspace:

- PHP 8.2 syntax validation for the application files.
- MySQL connectivity and schema inspection; `student_db.students` was created successfully.
- HTTP checks through Apache for the dashboard, student directory, and About System route.
- End-to-end requests against MySQL for dashboard loading, empty-state display, adding multiple students, name search and sex filtering, editing, invalid-input validation, rejecting GET delete, rejecting an invalid CSRF token, and deleting records with POST.
- Temporary smoke-test rows were removed; the database is left without test students.
- Responsive browser check at desktop width and 390px mobile width; the sidebar navigation opens on mobile and the page has no horizontal overflow.

For a classroom demonstration after importing the database, add a few students, compare the dashboard totals, search/filter the directory, edit a record, and delete it. Confirm the final directory reflects each change.

## Screenshots

Screenshots are not bundled. Capture the dashboard, student directory, student form, and student profile after loading the application, then add the image files under `public/assets/images/` and link them in this section.

## Group members

Add the project group members' names and student numbers here before submission.
