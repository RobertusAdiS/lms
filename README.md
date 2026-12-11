# Customizable LMS

A small, easy-to-customize Learning Management System built with Laravel, Blade, and Tailwind CSS. It is designed as a readable source-code starting point for final-year students: ordinary Laravel MVC, no custom architecture, and branding/configuration that is simple to change.

The app demonstrates the complete teaching loop:

> teacher creates a class → shares a join code → posts materials and assignments → student joins, views, and submits work → teacher grades with a score and feedback → student sees the result.

## Features

- **Two roles** — teacher and student, selected at registration and enforced server-side.
- **Classes** — teachers create, edit, and delete their own classes; each class gets a unique 6-character join code. Students join a class with that code and see only classes they belong to.
- **Materials** — teachers post a title plus a body, an external link, and/or a file attachment. Students can view and download them.
- **Assignments** — teachers set instructions, a due date/time, an optional attachment, and a maximum score (default 100).
- **Submissions** — students submit a text answer and/or a file. One submission per student per assignment; students can resubmit until the due date, which replaces the work and clears any previous grade. After the deadline, submissions are rejected by the server.
- **Grading** — teachers see every student's submission, enter a score from `0` to the assignment's maximum, and leave feedback. Students see their score and feedback.
- **Role-aware dashboards** — teachers see classes and submissions waiting for grading; students see upcoming and overdue assignments.
- **Demo data** — one command seeds a ready-to-explore class, material, assignment, and graded submission.

## Tech stack

- Laravel 13 (PHP 8.3+)
- Laravel Breeze (Blade stack) for authentication
- Blade templates + Tailwind CSS
- Vite for asset bundling
- MySQL/MariaDB by default (SQLite optional for a quick local run)

No extra packages are used beyond Laravel, Breeze, and their default dependencies.

## Requirements

- PHP 8.3 or newer with the usual Laravel extensions (`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, etc.)
- Composer 2
- Node.js 20.19+ (or 22.12+) and npm
- MySQL or MariaDB (XAMPP/Laragon are fine) for the default configuration

## Installation

1. Install PHP dependencies and create your environment file:

   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```

   On Windows Command Prompt, use `copy .env.example .env` instead of `cp`.

2. Create an empty MySQL database named `lms` (or change `DB_DATABASE` in `.env`).

3. Check the database settings in `.env` (defaults match a standard XAMPP/Laragon MySQL install):

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lms
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Run the migrations and seed the demo data:

   ```bash
   php artisan migrate --seed
   ```

5. Create the public storage symlink (used for uploaded files):

   ```bash
   php artisan storage:link
   ```

6. Install and build the front-end assets:

   ```bash
   npm install
   npm run build
   ```

7. Start the application:

   ```bash
   php artisan serve
   ```

   Then open <http://localhost:8000>.

### SQLite alternative

For a quick local run without MySQL, change these two values in `.env`:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

`DB_DATABASE` is relative to the project root, and the other `DB_*` values are ignored by the SQLite driver. Make sure the `pdo_sqlite` PHP extension is enabled, create the database file, then migrate:

```bash
touch database/database.sqlite
php artisan migrate --seed
```

On Windows Command Prompt, create the file with `type nul > database\database.sqlite`.

## Demo accounts

After `php artisan migrate --seed`:

| Role | Email | Password |
| --- | --- | --- |
| Teacher | `teacher@example.com` | `password` |
| Student | `student@example.com` | `password` |

The demo class is **Introduction to Web Development** with join code **`DEMO01`**; the demo student is already enrolled, and one assignment is already graded.

## Trying the full flow

1. Log in as the teacher and open **My Classes → Introduction to Web Development**. Use the join code shown on the class page to enroll another student, or open the seeded assignment and grade the demo submission.
2. Log in as the student and open the class. View the material, open the assignment, and submit or resubmit text and/or a file (before the due date).
3. Log back in as the teacher, open the assignment's submissions, and enter a score and feedback.
4. Log in as the student again to see the score and feedback.

### Manual smoke checklist

- [ ] `php artisan migrate --seed` completes without errors.
- [ ] A teacher can create a class and sees its join code.
- [ ] A student can join that class with the code.
- [ ] A teacher can post a material (body, link, or file).
- [ ] A teacher can create an assignment with a due date and maximum score.
- [ ] A student can submit text and/or a file before the due date.
- [ ] Resubmitting before the due date replaces the work and clears the grade.
- [ ] Submitting after the due date is blocked by the server.
- [ ] A teacher can grade a submission with a score within the maximum and add feedback.
- [ ] The student sees the score and feedback.

## Development

Run Vite in watch mode while developing:

```bash
npm run dev
```

In a second terminal:

```bash
php artisan serve
```

## Testing

The test suite uses an in-memory SQLite database (see `phpunit.xml`), so it does not touch your development database. It also disables Vite, so `php artisan test` works on a fresh clone before `npm run build`:

```bash
php artisan test
```

The feature tests cover registration and roles, classroom creation/joining and authorization, materials, assignments, the submission and grading flow (including resubmission clearing a grade and post-deadline rejection), and the dashboards.

## Project structure

The code follows plain Laravel MVC; you can trace any screen from route to controller to model to view:

- `routes/web.php` — every LMS route (Breeze auth routes live in `routes/auth.php`).
- `app/Http/Controllers/` — `ClassroomController`, `ClassroomJoinController`, `MaterialController`, `AssignmentController`, `SubmissionController`, `GradeController`, `DashboardController`.
- `app/Http/Requests/` — one form request per form, with validation and authorization.
- `app/Models/` — `User`, `Classroom`, `Material`, `Assignment`, `Submission`.
- `app/Policies/` — explicit authorization rules for each model.
- `resources/views/` — Blade views grouped by feature (`classrooms/`, `materials/`, `assignments/`, `submissions/`).
- `database/migrations/`, `database/seeders/`, `database/factories/` — schema and demo/test data.

## Customization

- **App name:** set `APP_NAME` in `.env` (used in page titles and the navigation bar).
- **Logo:** replace `resources/views/components/application-logo.blade.php`.
- **Colors and styling:** edit `tailwind.config.js` and `resources/css/app.css`.
- **Roles and labels:** role values live in the `users.role` column and are checked with `isTeacher()` / `isStudent()`; UI labels are plain text in the Blade views.
- **Add a field:** create a migration, add the column to the model's `#[Fillable]` attribute, add the input to the relevant form request and Blade form, then display it where needed.
- **Change storage:** uploads use Laravel's `public` disk (`FILESYSTEM_DISK=public`); switch disks in `config/filesystems.php` if you prefer.

## Troubleshooting

- **Uploaded files return 404** — run `php artisan storage:link`.
- **`Vite manifest not found`** — run `npm install && npm run build` (or `npm run dev`).
- **Database connection refused** — make sure MySQL/MariaDB is running, the `lms` database exists, and the `DB_*` values in `.env` are correct.
- **Changes to `.env` are ignored** — run `php artisan optimize:clear`.
- **Port 8000 is busy** — run `php artisan serve --port=8001`.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
