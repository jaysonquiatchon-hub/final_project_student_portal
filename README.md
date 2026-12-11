Student Portal

A Laravel-based Student Portal designed to manage student records, course offerings, enrollment applications, and academic information. It provides a public enrollment application form and a secure portal for students and administrators.

Features

Public Features

Browse the public course catalog.

Submit a five-step enrollment application.

Upload required enrollment documents.

Check application status using the application number and email address.

Reset forgotten passwords.

Student portal accounts are created automatically when an administrator approves an enrollment application.

Student Features

Access a session-protected student dashboard.

View enrolled courses and posted grades.

Update personal information and linked login details.

Administrator Features

Manage student records.

Create, view, and update course offerings.

Review submitted enrollment applications.

Approve or reject applications with a reason when rejecting.

View uploaded enrollment documents.

Manage student enrollments and grades.

Resend application-related email notifications.

Technical Features

Role-based access control for Admin and Student accounts.

Custom middleware for portal access and role checking.

Student authorization policy.

Database migrations, seeders, and model factories.

Eloquent ORM relationships.

Form validation using Laravel Form Requests.

Custom Artisan command for student summaries.

Laravel Sanctum for API authentication.

PSGC Cloud API integration for Philippine location dropdowns.

Automated unit and feature tests.

Technology Requirements

PHP 8.4.28 (validated; PHP 8.4.1 or newer)

Laravel Framework 13.32.0

Composer

MySQL or SQLite

Node.js and npm

Git

Installation and Setup

1. Clone the repository

git clone https://github.com/jaysonquiatchon-hub/final_project_student_portal.git
cd final_project_student_portal

2. Install dependencies

Install the PHP dependencies:

composer install

Install the frontend dependencies:

npm install

3. Configure the environment

Create a local environment file:

Copy-Item .env.example .env

Generate the Laravel application key:

php artisan key:generate

4. Configure the database

The example environment uses SQLite by default.

Create the SQLite database file if it does not exist:

if (-not (Test-Path database\database.sqlite)) {
    New-Item -ItemType File -Path database\database.sqlite
}

For MySQL, create a database and update the following values in .env:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password

5. Configure the administrator account

Set the administrator credentials in your local .env:

PORTAL_ADMIN_EMAIL=admin@example.test
PORTAL_ADMIN_PASSWORD=your_secure_password

Use a secure password. The administrator account is created by the AdminUserSeeder when the required password configuration is available.

Do not commit your actual .env file or share its credentials.

6. Run database migrations

php artisan migrate

7. Seed the application data

Run the default database seeder:

php artisan db:seed

The default seeder loads the program catalog, course catalog, and configured administrator account.

To add the optional 20 fictional student demo records with sample enrollments and courses, run:

php artisan db:seed --class=StudentDemoSeeder

The demo student seeder is separate from the default database seeder.

8. Build frontend assets

npm run build

9. Start the development server

php artisan serve

Open the application in your browser:

http://127.0.0.1:8000

Application Information

Enrollment Application

Applicants do not need to create a portal account before applying. They submit the five-step enrollment application with the required documents. When an administrator approves it, the system creates a student portal account and emails the applicant the email address and a temporary password. The student must change that password after the first login. The old /portal/register URL redirects applicants to the student login page with this information.

The public enrollment form has five steps. Applicants select their program, year level, semester, and available courses before submitting their requirements.

Common document requirements are configured in config/enrollment.php. Uploaded PDF, JPG, and PNG files are limited to 1 MB each, stored on the private local disk, and made available to administrators through the application review page.

Applications remain pending until reviewed by an administrator. Approval creates or updates the student record, creates an enrollment, and provisions portal access.

Academic Programs and Courses

The application includes the supplied BSIT, BSCS, BSBA, BSA, and BSED curricula, including their first- through fourth-year course offerings.

Course codes are unique within each program, allowing shared general education course codes to appear in multiple programs.

Administrators can create, view, and edit course offerings. Catalog details for a course referenced by enrollment or application history cannot be changed; create a new course to preserve those academic records.

To load or refresh the program and course catalogs separately:

php artisan db:seed --class=ProgramSeeder
php artisan db:seed --class=CourseSeeder

The catalog no longer uses departments. The department-removal migration removes the old department table and its related program and application links.

PSGC Cloud API Integration

The enrollment form integrates the public PSGC Cloud API to retrieve Philippine geographic information.

It provides dependent selections for:

Provinces

Cities and municipalities

Barangays

The API configuration is stored in .env:

PSGC_BASE_URL=https://psgc.cloud/api/v2
PSGC_TIMEOUT=10

The public PSGC Cloud API does not require an API key.

Email Configuration

Email settings are configured through the MAIL_* environment variables in .env.

The example environment uses:

MAIL_MAILER=log

The log mailer records email messages locally instead of delivering them to applicant inboxes.

Mailtrap sandbox can also be used to capture test emails, but sandbox messages are not delivered to actual applicant inboxes.

For real email delivery, configure a live email provider's SMTP host, port, encryption, username, password or token, and verified sender address.

After changing the mail configuration, run:

php artisan config:clear

The Resend Email function can be used on an approved application to retry a failed email notification.

Useful Artisan Commands

Display the student summary:

php artisan students:summary

List registered routes:

php artisan route:list

Check migration status:

php artisan migrate:status

Run the automated test suite:

php artisan test

Testing

The project includes unit and feature tests covering enrollment applications, registration, authentication, authorization, student management, course management, and other application workflows.

Run all tests using:

php artisan test

Repository

GitHub Repository:

https://github.com/jaysonquiatchon-hub/final_project_student_portal.git