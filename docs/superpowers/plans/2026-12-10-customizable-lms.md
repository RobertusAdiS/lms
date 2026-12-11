# Customizable LMS Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a sellable, easy-to-customize Core LMS (Laravel + Blade + Tailwind) where teachers post materials/assignments and students join classes, submit work, and receive grades.

**Architecture:** A single vanilla Laravel app (MVC) using Breeze (Blade) for auth, Eloquent models, resourceful controllers, Blade views, and policies/middleware for role-based access. Files stored on the local `public` disk; MySQL/MariaDB via `.env`; demo data via seeders.

**Tech Stack:** Latest stable Laravel (PHP 8.3+), Breeze (Blade stack), Tailwind CSS, Vite, MySQL/MariaDB (SQLite optional), PHPUnit feature tests.

**Spec:** `docs/superpowers/specs/2026-12-10-customizable-lms-design.md` (read it before starting; it is the source of truth).

## Global Constraints

- Latest stable Laravel at build time; PHP 8.3+; use current Laravel conventions.
- Stack: Blade + Tailwind + Laravel Breeze (Blade). No extra packages beyond framework/Breeze/default deps.
- Vanilla MVC, minimal abstraction. A buyer must trace `route -> controller -> model -> view`.
- Roles: `users.role` is `teacher` or `student` (validated). Authorization enforced via middleware/policies/gates (explicit).
- DB: MySQL/MariaDB via `.env` (XAMPP/Laragon friendly); `.env.example` included. Storage: `public` disk (`php artisan storage:link`).
- Submission rule (A): one submission per (assignment, student); may submit/resubmit until `due_at`; resubmit replaces content/file and clears `score`, `feedback`, `graded_at` (status back to "submitted"); after due, create/update blocked (form disabled + controller rejects). Teacher may grade any time.
- Score: integer `0..max_score`. `max_score`: integer `>= 1`, default `100`.
- Minimum content: submission requires `content` or `file` (not both empty). Material requires `body` or `file` or `link` (not all empty).
- File uploads: pdf/doc/docx/ppt/pptx/zip/png/jpg/jpeg, max 10MB, stored on `public` disk.
- English UI, responsive, neutral Tailwind. Full deliverable includes README with install steps + demo logins + customization notes.

## Review Focus

- Resubmitting a graded assignment before due clears `score/feedback/graded_at` and returns status to submitted (no stale grade) — see Task 6 tests.
- A POSTed submission after `due_at` is rejected and not saved (controller-level, not only hidden button) — see Task 6 tests.
- Invalid grading/score: score `< 0`, score `> max_score`, or `max_score < 1` is rejected by validation — see Task 6 tests.
- Empty content: submission with neither text nor file, and material with no body/file/link, is rejected — see Task 5/6 tests.
- Authorization: a student cannot access/grade another class's submission, and a student cannot hit teacher routes — see Task 3/6 tests.

## File Structure (map before coding)

Create/modify only what the LMS needs (Breeze generates the rest; do not hand-roll auth):

- `app/Models/` — `User.php` (add role + relations), `Classroom.php`, `Material.php`, `Assignment.php`, `Submission.php`.
- `app/Http/Middleware/` — `EnsureUserIsTeacher.php`, `EnsureUserIsStudent.php` (registered in `bootstrap/app.php`).
- `app/Http/Controllers/` — `DashboardController.php`, `ClassroomController.php`, `ClassroomJoinController.php`, `MaterialController.php`, `AssignmentController.php`, `SubmissionController.php` (student submit) , `GradeController.php` (teacher grade) OR keep grade action in `SubmissionController` (pick one; plan uses `SubmissionController` for student submit + `GradeController` for teacher grading to keep roles obvious).
- `app/Policies/` — `ClassroomPolicy.php`, `MaterialPolicy.php`, `AssignmentPolicy.php`, `SubmissionPolicy.php`.
- `app/Http/Requests/` — form requests for store/update/grade/join (keeps controllers readable). One request per form.
- `database/migrations/` — add `role` to users + create `classrooms`, `classroom_user`, `materials`, `assignments`, `submissions`.
- `database/seeders/` — `DatabaseSeeder.php`, `DemoSeeder.php`.
- `database/factories/` — `ClassroomFactory.php`, `MaterialFactory.php`, `AssignmentFactory.php`, `SubmissionFactory.php` (for tests).
- `resources/views/` — `layouts/navigation.blade.php` (brand/links), `dashboard.blade.php`, `classrooms/{index,create,edit,show}.blade.php`, `materials/{create,edit,show}.blade.php`, `assignments/{create,edit,show}.blade.php`, `submissions/index.blade.php` (teacher list), `submissions/show.blade.php` (teacher grade view), plus small partials if helpful (`components/flash.blade.php`).
- `routes/web.php` — all app routes (auth routes remain in `routes/auth.php` from Breeze).
- `tests/Feature/` — `AuthRoleTest.php`, `ClassroomTest.php`, `MaterialTest.php`, `AssignmentTest.php`, `SubmissionAndGradingTest.php`.
- `.env.example`, `README.md` (root).

Naming: use `Classroom` (not `Class`) to avoid PHP keyword confusion; table `classrooms`, pivot `classroom_user`.

---
### Task 1: Scaffold Laravel + Breeze (Blade) + Tailwind baseline

**Files:**
- Create: Laravel app skeleton in project root (`D:\Adi\Project\lms-customizable`) via composer.
- Modify: `.env.example` (MySQL defaults), `README.md` (skeleton with install steps placeholder), `resources/views/layouts/navigation.blade.php` (app name from config).

**Interfaces:**
- Produces: working Laravel app; `php artisan test` runs; Breeze auth routes/views present; `npm run build` succeeds.

- [ ] **Step 1: Create the Laravel project (latest stable) in the empty project dir**
  Run: `composer create-project laravel/laravel .` (in `D:\Adi\Project\lms-customizable`). Expect: fresh Laravel skeleton.
- [ ] **Step 2: Install Breeze (Blade) and build assets**
  Run: `composer require laravel/breeze --dev && php artisan breeze:install blade && npm install && npm run build`
  Expect: auth views/routes generated, vite build succeeds.
- [ ] **Step 3: Configure environment defaults for buyers**
  Edit `.env.example`: set `APP_NAME="Customizable LMS"`, `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=lms`, `DB_USERNAME=root`, `DB_PASSWORD=`. Keep sqlite commented as an option in README later. Ensure `.env` not committed (default .gitignore).
- [ ] **Step 4: Smoke-verify the baseline**
  Run: `php artisan test` (uses default sqlite/in-memory per phpunit.xml). Expected: PASS (Breeze default tests).
- [ ] **Step 5: Commit**
  `git init` (if not already) then `git add -A && git commit -m "chore: scaffold laravel breeze blade app"`

### Task 2: User roles + role-aware auth/registration

**Files:**
- Modify: `database/migrations/xxxx_add_role_to_users_table.php` (new migration), `app/Models/User.php`, `app/Http/Controllers/Auth/RegisteredUserController.php`, `resources/views/auth/register.blade.php`, `routes/web.php`.
- Create: `app/Http/Middleware/EnsureUserIsTeacher.php`, `app/Http/Middleware/EnsureUserIsStudent.php`, `tests/Feature/AuthRoleTest.php`.
- Modify: `bootstrap/app.php` (alias middleware `role.teacher`, `role.student`).
- Modify: `database/factories/UserFactory.php` (add role state helpers).

**Interfaces:**
- Consumes: Breeze auth.
- Produces: `users.role` enum-like string (`teacher`|`student`, default `student` not assumed—require selection). `User::isTeacher()/isStudent()` helpers. Middleware aliases `role.teacher` / `role.student`. Registration accepts `role` in [`teacher`,`student`]. Factories: `User::factory()->teacher()` / `->student()`.

- [ ] **Step 1: Write failing tests** (`tests/Feature/AuthRoleTest.php`)
  - `test_registration_requires_role_and_accepts_teacher_or_student`: POST `/register` with valid name/email/password/password_confirmation/role=`teacher` -> user created with role teacher and redirected to dashboard; posting invalid role `admin` fails validation.
  - `test_dashboard_route_requires_auth`: GET `/dashboard` guest -> redirect `/login`.
  Run: `php artisan test --filter=AuthRoleTest` Expected: FAIL (role not handled).

- [ ] **Step 2: Add role column migration**
  `php artisan make:migration add_role_to_users_table --table=users` adding `$table->string('role')->default('student');` (string keeps it readable/editable; constrained by validation). Run migration.
- [ ] **Step 3: Implement role in model/factory/registration**
  - `User.php`: add `role` to `$fillable`; add `isTeacher(): bool` / `isStudent(): bool`; add relations (declared now, used later): `teachingClassrooms()` hasMany Classroom (teacher_id), `enrolledClassrooms()` belongsToMany Classroom, `submissions()` hasMany Submission.
  - `UserFactory`: add `teacher()` / `student()` state setting role.
  - `RegisteredUserController@store`: validate `role` as `required|in:teacher,student`; persist role.
  - `register.blade.php`: add a required role select (Teacher / Student) with old-value + error display.
- [ ] **Step 4: Add role middleware and aliases**
  Create `EnsureUserIsTeacher` / `EnsureUserIsStudent` (abort 403 if wrong role). In `bootstrap/app.php` register aliases: `'role.teacher' => EnsureUserIsTeacher::class, 'role.student' => EnsureUserIsStudent::class`.
- [ ] **Step 5: Run tests to verify pass**
  Run: `php artisan test --filter=AuthRoleTest` Expected: PASS.
- [ ] **Step 6: Commit**
  `git add -A && git commit -m "feat: add user roles and role middleware"`
### Task 3: Domain schema, models, factories, policies (foundation)

**Files:**
- Create: migrations `create_classrooms_table`, `create_classroom_user_table`, `create_materials_table`, `create_assignments_table`, `create_submissions_table`.
- Create: models `app/Models/Classroom.php`, `Material.php`, `Assignment.php`, `Submission.php`; factories for each.
- Create: policies `ClassroomPolicy.php`, `MaterialPolicy.php`, `AssignmentPolicy.php`, `SubmissionPolicy.php` and register in `AppServiceProvider` (or rely on Laravel auto-discovery; confirm).
- Modify: `app/Models/User.php` (relations already stubbed in Task 2).

**Interfaces:**
- Produces (used by all later tasks):
  - `Classroom`: fillable `teacher_id,name,description,join_code`; relations `teacher()` belongsTo User, `students()` belongsToMany User (`classroom_user`), `materials()` hasMany, `assignments()` hasMany; `generateJoinCode(): string` static helper (6-char uppercase A-Z0-9, unique).
  - `Material`: fillable `classroom_id,title,body,file_path,link`; `classroom()` belongsTo.
  - `Assignment`: fillable `classroom_id,title,instructions,due_at,attachment_path,max_score`; casts `due_at => datetime`, `max_score => integer`; `classroom()` belongsTo, `submissions()` hasMany; helper `isPastDue(): bool` (`now()->greaterThan($this->due_at)`).
  - `Submission`: fillable `assignment_id,student_id,content,file_path,score,feedback,submitted_at,graded_at`; casts `submitted_at/graded_at => datetime`, `score => integer`; `assignment()` belongsTo, `student()` belongsTo User; helper `isGraded(): bool`.
  - Pivot `classroom_user` timestamps.
- Policies (explicit rules):
  - `ClassroomPolicy`: viewAny any auth; view teacher who owns OR student who is member; create teacher; update/delete teacher who owns.
  - `MaterialPolicy` / `AssignmentPolicy`: view user who can view classroom; create/update/delete teacher who owns the classroom.
  - `SubmissionPolicy`: view teacher who owns classroom OR student who owns submission; create/update(student submit) student who is enrolled in assignment's classroom; grade teacher who owns classroom.

- [ ] **Step 1: Write failing test** (`tests/Feature/ClassroomTest.php`)
  - `test_teacher_can_create_classroom_and_join_code_generated`: actingAs teacher POST `/classrooms` (name, description) -> redirect, classroom exists with teacher_id and 6-char join_code.
  Run: `php artisan test --filter=ClassroomTest` Expected: FAIL (route/model missing).
- [ ] **Step 2: Create migrations with exact columns/constraints**
  - classrooms: id, foreignId teacher_id constrained users cascadeOnDelete, string name, text description nullable, string join_code unique, timestamps.
  - classroom_user: id, foreignId classroom_id constrained cascadeOnDelete, foreignId user_id constrained cascadeOnDelete, timestamps, unique([classroom_id,user_id]).
  - materials: id, foreignId classroom_id constrained cascadeOnDelete, string title, text body nullable, string file_path nullable, string link nullable, timestamps.
  - assignments: id, foreignId classroom_id constrained cascadeOnDelete, string title, text instructions nullable, dateTime due_at, string attachment_path nullable, unsignedSmallInteger max_score default 100, timestamps.
  - submissions: id, foreignId assignment_id constrained cascadeOnDelete, foreignId student_id constrained users cascadeOnDelete, text content nullable, string file_path nullable, unsignedSmallInteger score nullable, text feedback nullable, timestamp submitted_at nullable, timestamp graded_at nullable, timestamps, unique([assignment_id,student_id]).
  Run: `php artisan migrate`.
- [ ] **Step 3: Implement models, relations, helpers, factories**
  Implement fillables/casts/relations listed above. `Classroom::generateJoinCode()` loops until unique. Factories: sensible defaults (Classroom associates teacher; Assignment future due_at & max_score 100; Submission associates assignment+student).
- [ ] **Step 4: Implement and register policies**
  Generate policies (`php artisan make:policy ... --model=...`). Implement rules above (return bool). Laravel 11 auto-discovers policies in `app/Policies` matching models; verify; if not, register in `AppServiceProvider`.
- [ ] **Step 5: Run test (still red on route) then proceed to Task 4 for route/controller; keep this test as Task 4's target**
  Confirm failure is "route not found" (model/migration ok). Commit foundation.
- [ ] **Step 6: Commit**
  `git add -A && git commit -m "feat: add core domain models migrations and policies"`

### Task 4: Classrooms (teacher CRUD) + student join/list/show

**Files:**
- Create: `app/Http/Controllers/ClassroomController.php`, `app/Http/Controllers/ClassroomJoinController.php`, `app/Http/Requests/StoreClassroomRequest.php`, `UpdateClassroomRequest.php`, `JoinClassroomRequest.php`.
- Create: `resources/views/classrooms/index.blade.php`, `create.blade.php`, `edit.blade.php`, `show.blade.php`.
- Modify: `routes/web.php`, `resources/views/layouts/navigation.blade.php` (links), `resources/views/dashboard.blade.php` (redirect/role-aware entry).

**Interfaces:**
- Routes (auth middleware group):
  - Teacher (`role.teacher`): `GET /classrooms` index (own), `GET /classrooms/create`, `POST /classrooms`, `GET /classrooms/{classroom}/edit`, `PUT /classrooms/{classroom}`, `DELETE /classrooms/{classroom}`.
  - Student (`role.student`): `GET /classrooms` index (enrolled) [same URI/name `classrooms.index`, controller branches by role to show own/enrolled list], `POST /classrooms/join` (name `classrooms.join`).
  - Shared (auth, policy-guarded): `GET /classrooms/{classroom}` show (teacher owns or student member).
- `Store/UpdateClassroomRequest`: authorize teacher; rules `name => required|string|max:255`, `description => nullable|string`.
- `JoinClassroomRequest`: authorize student; rules `join_code => required|string|exists:classrooms,join_code`; on success attach student to classroom (no duplicate).
- `ClassroomController@store`: creates classroom with `teacher_id = auth()->id()`, `join_code = Classroom::generateJoinCode()`.
- Classroom show view: displays name, description, join code (visible to teacher), member count, lists materials and assignments (links; lists may be empty until Tasks 5/6) with teacher action buttons.

- [ ] **Step 1: Make Task 3's test pass by adding routes/controller/store**
  Implement minimal index/create/store/show for teacher. Run: `php artisan test --filter=test_teacher_can_create_classroom_and_join_code_generated` Expected: PASS.
- [ ] **Step 2: Write failing tests** (extend `ClassroomTest.php`)
  - `test_student_can_join_classroom_by_code`: teacher creates class; student POST `/classrooms/join` join_code -> attached (pivot exists) and redirected to class show.
  - `test_student_cannot_view_classroom_they_did_not_join`: student GET classroom show -> 403.
  - `test_student_cannot_create_classroom`: student POST `/classrooms` -> 403.
  Run: `php artisan test --filter=ClassroomTest` Expected: FAIL.
- [ ] **Step 3: Implement join, role routing, index/show/edit/update/delete, policies enforcement**
  Use `$this->authorize()` in controller. Index: if teacher list owned classrooms; if student list enrolled. Join: attach via `$classroom->students()->syncWithoutDetaching([auth()->id()])`. Show: load materials/assignments counts.
- [ ] **Step 4: Build Blade views (clean Tailwind)**
  Index: cards/table with name, role-appropriate actions, "Join class" form (student) / "Create class" (teacher). Show: header with join code (teacher only), sections for Materials and Assignments with "Add" buttons for teacher and lists for both. Forms show validation errors and `@csrf`.
- [ ] **Step 5: Wire navigation**
  `navigation.blade.php`: links to Dashboard, My Classes (classrooms.index). Show app name `config('app.name')`.
- [ ] **Step 6: Run tests**
  Run: `php artisan test --filter=ClassroomTest` Expected: PASS.
- [ ] **Step 7: Commit**
  `git add -A && git commit -m "feat: add classroom management and student join"`
### Task 5: Materials (teacher posts, student views)

**Files:**
- Create: `app/Http/Controllers/MaterialController.php`, `app/Http/Requests/StoreMaterialRequest.php`, `app/Http/Requests/UpdateMaterialRequest.php`.
- Create: `resources/views/materials/create.blade.php`, `edit.blade.php`, `show.blade.php`.
- Modify: `routes/web.php`, `resources/views/classrooms/show.blade.php` (list materials with links/actions).
- Test: `tests/Feature/MaterialTest.php`.

**Interfaces:**
- Routes (nested under classroom):
  - Teacher: `GET /classrooms/{classroom}/materials/create` (materials.create), `POST /classrooms/{classroom}/materials` (materials.store), `GET /classrooms/{classroom}/materials/{material}/edit` (materials.edit), `PUT /classrooms/{classroom}/materials/{material}` (materials.update), `DELETE /classrooms/{classroom}/materials/{material}` (materials.destroy).
  - Shared (member/owner): `GET /classrooms/{classroom}/materials/{material}` (materials.show).
- `StoreMaterialRequest` / `UpdateMaterialRequest`: authorize teacher owns classroom; rules: `title => required|string|max:255`, `body => nullable|string`, `link => nullable|url|max:2048`, `file => nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,png,jpg,jpeg|max:10240`. After validation (or `prepareForValidation`/`withValidator`) require at least one of `body`, `link`, or uploaded `file` (and on update, existing `file_path` counts as present) — fail with a clear validation error if all empty.
- Controller stores uploaded file to `public` disk under `materials/` (`$request->file('file')->store('materials','public')`), deletes old file on replace/delete via `Storage::disk('public')->delete(...)`.

- [ ] **Step 1: Write failing tests** (`tests/Feature/MaterialTest.php`)
  - `test_teacher_can_create_material_with_body`: teacher owns class -> POST materials.store with title+body -> 302, material exists.
  - `test_material_requires_body_or_file_or_link`: POST with title only -> validation error, no material.
  - `test_student_cannot_create_material`: enrolled student POST -> 403.
  - `test_student_can_view_material_in_joined_class`: -> 200 sees title.
  Run: `php artisan test --filter=MaterialTest` Expected: FAIL.

- [ ] **Step 2: Add routes and controller**
  Resource-like nested routes under `classrooms`. Use `$this->authorize()` for classroom (view) and material (create/update/delete/view). On store/update, handle file upload/delete; persist `classroom_id`.
- [ ] **Step 3: Implement requests with min-content rule**
  Use `withValidator` to add error when body/link/file all absent (consider existing file on update).
- [ ] **Step 4: Build views**
  `create/edit`: form (title, body textarea, link, file input) + errors. `show`: title, body, download link if file (`Storage::url`), external link if present. Update `classrooms/show.blade.php` to list materials (title, date, view link; teacher sees edit/delete).
- [ ] **Step 5: Run tests**
  Run: `php artisan test --filter=MaterialTest` Expected: PASS.
- [ ] **Step 6: Commit**
  `git add -A && git commit -m "feat: add class materials"`

### Task 6: Assignments, submissions, and grading (core flow)

**Files:**
- Create: `app/Http/Controllers/AssignmentController.php`, `app/Http/Controllers/SubmissionController.php` (student submit/view own), `app/Http/Controllers/GradeController.php` (teacher list/grade).
- Create: `app/Http/Requests/StoreAssignmentRequest.php`, `UpdateAssignmentRequest.php`, `StoreSubmissionRequest.php`, `GradeSubmissionRequest.php`.
- Create: `resources/views/assignments/create.blade.php`, `edit.blade.php`, `show.blade.php`, `submissions/index.blade.php`, `submissions/show.blade.php`.
- Modify: `routes/web.php`, `resources/views/classrooms/show.blade.php` (list assignments with status/links).
- Test: `tests/Feature/AssignmentTest.php`, `tests/Feature/SubmissionAndGradingTest.php`.

**Interfaces:**
- Assignment routes (nested under classroom): teacher create/store/edit/update/destroy; shared show `GET /classrooms/{classroom}/assignments/{assignment}`.
- Submission/grade routes:
  - Student: `POST /assignments/{assignment}/submissions` (submissions.store) — create or update own submission for assignment.
  - Teacher: `GET /assignments/{assignment}/submissions` (grades.index) list; `GET /submissions/{submission}` (grades.show) view+grade form; `PUT /submissions/{submission}/grade` (grades.update) save score/feedback.
- `StoreAssignmentRequest`/`UpdateAssignmentRequest`: authorize teacher owns classroom; rules `title required|string|max:255`, `instructions nullable|string`, `due_at required|date`, `max_score required|integer|min:1|max:1000`, `attachment nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,png,jpg,jpeg|max:10240`.
- `StoreSubmissionRequest`: authorize student enrolled & policy allows submit; rules `content nullable|string`, `file nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip,png,jpg,jpeg|max:10240`; withValidator requires content or file present (existing file counts on resubmit). Controller rejects (403 or validation/redirect with error) if `now()->greaterThan($assignment->due_at)`.
- `GradeSubmissionRequest`: authorize teacher owns classroom; rules `score required|integer|min:0|max:{assignment.max_score}`, `feedback nullable|string`.
- Submission store behavior (explicit): find existing by (assignment_id, student_id). If none create. If exists, replace content/file (delete old file when replaced) and set `score=null, feedback=null, graded_at=null, submitted_at=now()`. Always set `submitted_at=now()` on submit/resubmit.
- Assignment show (student): show instructions/attachment/due date, own submission status + form (disabled with message if past due). (Teacher): show details + link to submissions list.

- [ ] **Step 1: Write failing tests** (`tests/Feature/AssignmentTest.php`)
  - `test_teacher_can_create_assignment`: teacher POST assignment -> exists with max_score default/posted and due_at.
  - `test_student_cannot_create_assignment`: 403.
  Run: `php artisan test --filter=AssignmentTest` Expected: FAIL.

- [ ] **Step 2: Implement assignment routes/controller/requests/views**
  Handle attachment upload/delete like materials. Show page includes assignment info and (for teacher) link to grade list.

- [ ] **Step 3: Run AssignmentTest** Expected: PASS.

- [ ] **Step 4: Write failing tests** (`tests/Feature/SubmissionAndGradingTest.php`) covering the core flow and review-focus cases
  - `test_student_can_submit_assignment_before_due`: enrolled student POST submission (content) -> submission exists, submitted_at set, score null.
  - `test_student_submission_requires_content_or_file`: empty -> validation error.
  - `test_resubmission_before_due_replaces_and_clears_grade`: seed a graded submission then resubmit as student -> content/file updated, `score` null, `feedback` null, `graded_at` null.
  - `test_student_cannot_submit_after_due`: assignment with past due_at -> POST rejected (403 or redirect with error) and no submission created/changed.
  - `test_teacher_can_grade_submission`: teacher PUT grade with score within max -> score/feedback/graded_at saved.
  - `test_score_cannot_exceed_max_score`: score > max_score -> validation error.
  - `test_student_cannot_grade_or_view_others_submission`: student cannot PUT grade (403) and cannot GET another student's submission (403).
  Run: `php artisan test --filter=SubmissionAndGradingTest` Expected: FAIL.

- [ ] **Step 5: Implement submission + grading controllers/requests/views**
  - `SubmissionController@store`: authorize enrolled student; reject if past due; validate min content; upsert per (assignment_id,student_id); handle file replace/delete; clear grade fields on resubmit; redirect back with success flash.
  - `GradeController@index`: authorize teacher owns classroom (via assignment->classroom); list enrolled students/submissions for the assignment.
  - `GradeController@show`: authorize view submission (policy); show student work + grade form.
  - `GradeController@update`: authorize grade; validate score <= assignment.max_score; save score/feedback/graded_at=now().
  - Vie
ws: assignment show has submission form (text + file) when student & not past due; shows own status/score/feedback. Submissions index table (student, submitted_at, status, action). Grade show displays content/file link and grade form.
- [ ] **Step 6: Run tests**
  Run: `php artisan test --filter=SubmissionAndGradingTest` Expected: PASS.
- [ ] **Step 7: Commit**
  `git add -A && git commit -m "feat: add assignments submissions and grading"`

### Task 7: Dashboards, navigation polish, and demo seeders

**Files:**
- Modify: `app/Http/Controllers/DashboardController.php` (or inline route closure replaced), `routes/web.php`, `resources/views/dashboard.blade.php`.
- Create: `database/seeders/DemoSeeder.php`; modify `database/seeders/DatabaseSeeder.php`.
- Modify: `resources/views/layouts/navigation.blade.php`, `resources/views/layouts/app.blade.php` as needed for flash messages/branding.

**Interfaces:**
- `GET /dashboard` (auth): role-aware. Teacher sees owned classes count/list and "submissions needing grading" (submissions where `graded_at` is null and submitted_at not null) across owned classes, newest first, with link to grade. Student sees enrolled classes and upcoming assignments (due_at >= now, not yet graded) plus overdue/missing indicators.
- `DatabaseSeeder` calls `DemoSeeder`. Demo data: teacher `teacher@example.com` / `password` (role teacher), student `student@example.com` / `password` (role student), one classroom owned by teacher with known join code (e.g., `DEMO01` fixed in seeder for README), student enrolled, one material, one assignment due in future, one graded sample submission.

- [ ] **Step 1: Write failing test** (`tests/Feature/DashboardTest.php`)
  - `test_teacher_dashboard_shows_ungraded_submission`: setup teacher+class+assignment+student submission (ungraded) -> GET dashboard as teacher sees assignment title / "Needs grading".
  - `test_student_dashboard_shows_upcoming_assignment`: enrolled student sees assignment title.
  Run: `php artisan test --filter=DashboardTest` Expected: FAIL.
- [ ] **Step 2: Implement DashboardController and view**
  Controller queries based on role; pass compact data to single `dashboard.blade.php` that renders role-specific sections.
- [ ] **Step 3: Run test** Expected: PASS.
- [ ] **Step 4: Implement seeders**
  `php artisan make:seeder DemoSeeder`. Idempotent-ish for fresh db: use `firstOrCreate`/`updateOrCreate` for demo users and fixed join code. Run `php artisan migrate:fresh --seed` locally to verify.
- [ ] **Step 5: Add flash message component/partial**
  Simple success/error display in layout (session `status`/`success`/`error`). Use in controllers.
- [ ] **Step 6: Commit**
  `git add -A && git commit -m "feat: add dashboards and demo seed data"`

### Task 8: README, .env.example, and end-to-end verification

**Files:**
- Modify: `README.md` (full), `.env.example` (confirm), optionally `LICENSE` placeholder.

**Interfaces:**
- Delivers the "sellable package" requirements from spec.

- [ ] **Step 1: Write README**
  Include: what it is (customizable LMS for final-year students), tech stack, features, roles, requirements (PHP 8.3+, Composer, Node 20.19+/22.12+, MySQL/MariaDB; XAMPP/Laragon noted), install steps (clone/copy, `composer install`, `cp .env.example .env`, set DB, `php artisan key:generate`, `php artisan migrate --seed`, `php artisan storage:link`, `npm install`, `npm run build` or `npm run dev`, `php artisan serve`), demo logins (`teacher@example.com` / `password`, `student@example.com` / `password`, demo join code), how to customize (APP_NAME/logo in layout, Tailwind theme in `tailwind.config.js` + `resources/css/app.css`, roles/labels in code, add fields via migration+$fillable+form+view), common troubleshooting (storage link, vite manifest, DB connection), test command.
- [ ] **Step 2: Run full test suite**
  Run: `php artisan test` Expected: PASS (all feature tests).
- [ ] **Step 3: Run build**
  Run: `npm run build` Expected: PASS.
- [ ] **Step 4: Manual smoke checklist (record in commit/notes)**
  Fresh migrate+seed; login as teacher create class/material/assignment; login as student join/submit; teacher grade; student sees grade; confirm resubmit clears grade and post-due blocked.
- [ ] **Step 5: Commit**
  `git add -A && git commit -m "docs: add setup and customization README"`

## Self-Review Notes (for executor)

- Spec coverage: auth+roles (T2), classes+join (T3/4), materials (T5), assignments (T6), submissions+grading (T6), dashboards (T7), seeders+README (T7/8), storage/uploads/validation/authz (all) — covered.
- Review-focus cases have explicit tests in T4/T5/T6/T7.
- Types/names consistent: `Classroom`/`classrooms`, `classroom_user`, `max_score`, `due_at`, `join_code`, `role`.
- No code bodies beyond necessary signatures/rules; implementer writes idiomatic Laravel.
