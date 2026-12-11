# Customizable LMS (Source-Code Package) — Design

## Intent and why

Build a small, customizable Learning Management System (LMS) sold as a source-code package to final-year students. The author (a student awaiting graduation) wants a productive project that can be packaged and sold.

**Buyer:** a final-year student who needs a runnable, explainable final-project/demo app they can adapt to their own topic.  
**End users of a running instance:** teachers and students (the exact domain can be rebranded by the buyer).

**Success looks like:**
- A buyer can install and run it locally with clear, step-by-step instructions.
- A buyer can understand the code (standard Laravel, no "magic" packages) and trace `route -> controller -> model -> view`.
- A buyer can demo the full teach/assign/submit/grade story and customize branding/labels/features.
- The package is complete: front end, back end, database, seed data, and docs.

## Goals

- Deliver a complete, working Core LMS in a single Laravel project.
- Use the latest stable Laravel release at build time and current Laravel conventions.
- Keep the code easy to read and safe to modify (vanilla MVC, minimal dependencies).
- Provide deterministic local setup (migrations, seeders, demo accounts) and a clear README.
- Make common customizations obvious (app name/logo, roles/labels, fields, theme colors).

## Non-goals

- Not a production SaaS/multi-tenant hosted product.
- Not a full Moodle clone.
- No mobile app, realtime chat, or rich notification system.
- No plugin/marketplace system; customization is done by editing the source.

## Anti-goals (would be a failure even if it "works")

- Clever/indirect architecture that hides behavior (heavy packages, excessive abstraction) so a buyer cannot explain it.
- A project that only runs on the author's machine (missing env/setup/seed steps).
- Incomplete core flow (a buyer cannot demo teacher posts work -> student submits -> teacher grades).
- Depending on paid/third-party services for core features.

## Constraints

- **Stack (decided):** latest stable Laravel (PHP 8.3+ as required by Laravel 13), Blade templates, Tailwind CSS, Laravel Breeze (Blade) for auth scaffolding kept simple.
- **No extra packages** beyond framework/Breeze and their default dependencies.
- **Database:** MySQL/MariaDB configured via `.env` (works with XAMPP/Laragon). SQLite optional for quick local run if the buyer prefers.
- **Storage:** local public disk for uploaded files (`php artisan storage:link`).
- **UI:** server-rendered Blade; English labels by default; responsive, clean, neutral styling.
- **Deliverable:** full source including migrations, seeders, `.env.example`, and README with install steps and demo logins.

## Approaches considered

### 1. Vanilla Laravel, minimal dependencies (CHOSEN)
- Standard MVC: routes -> controllers -> Eloquent models -> Blade views. Breeze (Blade) for auth, simplified.
- Roles via a simple `role` column on `users` (`teacher`, `student`) enforced by middleware/policies/gates.
- File uploads via Laravel's built-in Storage (`public` disk). No media/roles packages.
- **Trade-off:** slightly more handwritten code, but every line is traceable and "normal Laravel." Best for buyers who must explain and customize it.
- **Why chosen:** directly matches "easy-to-understand code" and "customizable for final-year students."

### 2. Laravel + helper packages (rejected)
- Use packages for roles/permissions and media uploads.
- **Trade-off:** less code in-repo but more "magic" and package docs; harder to debug/customize. Works against the buyer's need to understand the code.

### 3. Prebuilt admin panel / Jetstream-style starter (rejected)
- Generates lots of scaffolding and concepts unrelated to this small LMS.
- **Trade-off:** fast to start but bloated and confusing for a buyer; poor fit for a small, explainable demo.

## Core scope (decided)

Two roles. Full teach -> assign -> submit -> grade flow.

### Roles and access
- **Teacher:** create/manage own classes; post materials/assignments; view submissions; grade.
- **Student:** join classes by code; view materials/assignments; submit work; view own grade/feedback.
- A user registers, picks a role (teacher or student) at registration. (Role stored on `users.role`; validated against allowed values.)
- Authorization: teachers can only manage their own classes/content; students can only access classes they joined and their own submissions. Enforced via policies/gates and controller checks (kept explicit/readable).

### Features

1. **Auth** (Laravel Breeze Blade, simplified)
   - Register (name, email, password, role), login, logout, forgot/reset password (Breeze default).
   - Profile edit (name, email, password).

2. **Classes**
   - Teacher: create class (name, description), edit, delete (own). System generates a unique join code (e.g., 6-char alphanumeric).
   - Student: join a class by entering join code; view joined classes; leave class (optional/simple).
   - Class page shows members count, materials, and assignments.

3. **Materials**
   - Teacher: create material in a class (title, body text, optional file attachment or optional external link), edit, delete. A material must contain at least one of: body text, file, or link (not all empty).
   - Student: view/download material.

4. **Assignments**
   - Teacher: create assignment in a class (title, instructions, due date/time, optional attachment, max score default 100), edit, delete. `max_score` is a positive whole number (>= 1), default 100.
   - Student: view assignment details and due date; see submission status (not submitted / submitted / graded).

5. **Submissions & grading**
   - Student: submit work for an assignment (text answer and/or file upload). One submission per student per assignment; a submission must contain text or a file (not both empty). **Rule (decided, option A):** students may submit or resubmit until the due date/time; the latest submission is the one kept. Resubmitting replaces the previous submission content/file and **clears score/feedback/graded_at** (status returns to “submitted, needs grading”). After the due date, new submissions and edits are blocked (form disabled and controller rejects). No late-submission flow.
   - Teacher: may grade at any time (including before due). List submissions per assignment (who submitted, when, on-time/none, graded/ungraded); view a submission; enter/update score and feedback; save as graded. If the student resubmits after being graded (before due), the grade is cleared and the teacher grades the latest version.
   - Student: view own submission, score, and feedback (or “awaiting grading” after a resubmit).

6. **Dashboards**
   - Teacher dashboard: my classes, recent submissions needing grading (count/list).
   - Student dashboard: my classes, upcoming/overdue assignments and their status.

7. **Demo data (seeders)**
   - Seeded users: teacher (`teacher@example.com` / `password`), student (`student@example.com` / `password`).
   - One sample class with join code, one material, one assignment, one sample submission (graded) so the demo is populated.

## Data model (initial)

- `users`: id, name, email, password, role (`teacher`|`student`), timestamps.
- `classrooms` (named to avoid PHP `class` keyword confusion): id, teacher_id (fk users), name, description, join_code (unique), timestamps.
- `classroom_user` (pivot): classroom_id, user_id, timestamps. (students' memberships; teacher owns via teacher_id.)
- `materials`: id, classroom_id, title, body (nullable), file_path (nullable), link (nullable), timestamps.
- `assignments`: id, classroom_id, title, instructions, due_at (datetime), attachment_path (nullable), max_score (int, default 100), timestamps.
- `submissions`: id, assignment_id, student_id, content (nullable text), file_path (nullable), score (nullable int), feedback (nullable text), submitted_at, graded_at (nullable), timestamps. Unique (assignment_id, student_id).

All foreign keys cascade appropriately (deleting a class removes its materials/assignments/submissions; deleting an assignment removes submissions). File deletions handled when records removed (simple, explicit).

## Routes / pages (high level)

Public: welcome/landing (simple), login, register.  
Auth (all): dashboard (role-aware), profile.  
Teacher: classrooms CRUD, classroom show (with materials/assignments lists), materials CRUD (nested under class), assignments CRUD, assignment submissions list, submission show/grade.  
Student: join class (by code), my classes, class show (materials/assignments), assignment show + submit form, view own submission/grade.

Resourceful controllers where natural; named routes; route middleware for `auth` and role checks (`teacher`, `student`).

## UI / UX

- Clean, neutral Tailwind layout: top nav (app name, role-aware links, user menu), content container, flash messages.
- Simple card/table views; forms with validation errors. No JS framework; minimal Alpine/vanilla JS only if Breeze includes it (keep default).
- App name/branding read from `config/app.php` / `.env` (`APP_NAME`) and easy to change in the layout.
- Responsive enough for laptop/mobile demo.

## Validation, errors, and security basics

- Server-side validation on all inputs (Form Requests or controller validation, kept consistent).
- Submission: require `content` or `file` (at least one). Material: require `body` or `file_path`/upload or `link` (at least one).
- Score: integer, `min:0`, `max: assignment.max_score`. `max_score`: integer, `min:1` (default 100).
- File uploads: validate type/size (e.g., pdf/doc/docx/ppt/pptx/zip/images, max e.g. 10MB); store on `public` disk; serve via storage link.
- Authorization: policies for Classroom/Material/Assignment/Submission; 403 on unauthorized access.
- CSRF protection (Laravel default), password hashing, mass-assignment protection (`$fillable`).
- Join code: random, unique, regenerated if collision.

## Testing / verification (builder's discretion)

- At minimum: feature tests for the core happy path (teacher creates class/assignment, student joins/submits, teacher grades) and key authorization (student cannot grade, cannot access other class).
- Manual smoke checklist in README.

## Deliverable / packaging

Repository contents:
- Laravel app source (app/, resources/, routes/, database/, config/, etc.).
- `.env.example` configured for MySQL (`DB_DATABASE=lms`, etc.) with sensible defaults.
- `README.md` with: requirements (PHP 8.3+, Composer, Node 20.19+/22.12+, MySQL/MariaDB), step-by-step install for XAMPP/Laragon and generic, `storage:link` note, how to run (serve + vite build/dev), demo logins, default roles, how to customize (app name, logo, colors, adding fields), and common troubleshooting.
- `database/seeders` producing demo data.
- `LICENSE`/sale note as the author prefers (placeholder).

## Customization points (documented for buyers)

- Branding: `APP_NAME`, logo in layout, Tailwind colors in `tailwind.config`.
- Roles/labels: `users.role` values and checks; Blade text.
- Fields: add columns via migration + `$fillable` + form/view.
- Storage: switch disk in config.

## Open / builder-decides (minor)

- Exact Tailwind component styling (keep simple/consistent).
- Whether "leave class" is included (nice-to-have; not required).
- Whether to use Form Request classes or inline controller validation (either is fine if consistent).
- Landing page content (simple welcome with login/register).

## Resolved decisions (from review)

- **Resubmission vs grading (decided: A):** resubmitting before due replaces content and clears score/feedback/graded_at back to "submitted"; teacher may grade any time; grading a pre-due submission does not lock out resubmission.
- **Score range (decided):** score is integer `0..max_score`; `max_score` is integer `>=1`, default 100.
- **Minimum content (decided):** a submission requires text or file; a material requires body or file or link.

## Out of scope (explicit)

- Quizzes, question banks, auto-grading.
- Attendance, announcements/notifications center, realtime chat/comments.
- Admin/super-admin panel, user management beyond profile/self-register.
- Multi-language/i18n system (English default; buyers edit Blade).
- Email delivery guarantees beyond Laravel defaults (password reset works if mail configured).
- Deployment/hosting scripts (local/XAMPP/Laragon focus). 
- Payment/licensing enforcement.

## Acceptance criteria

- Fresh clone + follow README -> app runs locally; migrations and seeders succeed.
- Can register/login as teacher and student; role-based access enforced.
- Teacher can create class, share join code, post material, post assignment.
- Student can join by code, view material, submit assignment (text/file).
- Teacher can view submission and record score + feedback; student sees it.
- Demo seeded accounts work. Core feature tests pass.
- A new developer can locate the code for any screen by following routes/web.php.