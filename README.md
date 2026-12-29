# منصتي التعليمية — Arabic E-Learning Platform

A full-stack, Arabic-first (RTL) e-learning platform for Egyptian secondary-school
students (الثالثة الثانوية / الاعدادية). Students discover courses, enrol through a
payment flow, work through lessons, take scheduled quizzes, submit assignments,
track progress, and earn downloadable PDF certificates. Teachers author their own
courses and grade submissions; admins run the catalogue, orders, plans and support
inbox.

Built with **Laravel 11 + Blade** and a hand-written CSS/Vite/anime.js front end —
no React, no Inertia, no CSS framework. The codebase is intentionally small and
readable, with 78 feature tests covering the real HTTP flows.

## Screenshots

Captured from the running application (`docs/screenshots/`):

| Public home | Course catalogue |
| --- | --- |
| ![Home page](docs/screenshots/home.png) | ![Course catalogue](docs/screenshots/courses.png) |

| Student dashboard | My courses |
| --- | --- |
| ![Student dashboard](docs/screenshots/student-dashboard.png) | ![My courses](docs/screenshots/student-courses.png) |

| Checkout |
| --- |
| ![Checkout page](docs/screenshots/checkout.png) |

## Key features

- **Public site** — animated RTL landing page, searchable/filterable course
  catalogue (by grade and keyword, including teacher names), teacher profiles,
  pricing plans, about, FAQ and a validated contact form whose messages land in
  the admin inbox.
- **Student dashboard** — enrolled courses, lesson viewer with one-click
  completion toggling, scheduled tests/quizzes, assignment uploads, results,
  certificates, notifications, profile, password and notification preferences.
- **Teacher workspace** — CRUD for their own courses, lessons, assignments and
  tests/questions, plus student lists, submission grading and test results.
  Teachers are scoped to their own courses (`TeacherBaseController`).
- **Admin console** — teacher and student management, orders/refunds, subscription
  plans, contact-message replies and certificate management.
- **Checkout & enrolment** — self-contained manual/demo checkout with no external
  payment gateway: the student creates a pending order, then confirms or cancels
  it on the confirmation screen. Course orders create one enrolment; plan orders
  create a subscription and enrol the student in every course. Orders are
  fulfilled exactly once and can be marked refunded by an admin.

## Backend highlights

| Area | Implementation |
| --- | --- |
| **Authentication** | Session-based auth with custom `RegisteredUserController` / `AuthenticatedSessionController`, validated registration (grade enum, confirmed password, unique email), remember-me, password change, and role-based post-login redirects. |
| **Roles & permissions** | `student` / `teacher` / `admin` role column plus dedicated `admin` and `teacher` middleware aliases (`bootstrap/app.php`, `app/Http/Middleware/`). Teacher controllers additionally verify ownership of each course/lesson/test before allowing edits. |
| **Enrolment & checkout** | `CheckoutController` creates an `Order` for a `Course` or `Plan`, restricts confirmation to the order owner, and fulfils it exactly once: course orders create an `Enrollment`, plan orders create a `Subscription` plus enrolment in every course. All web routes (including checkout) are CSRF-protected and require authentication. |
| **Lessons & progress** | `ProgressService::recalculate()` derives `Enrollment.progress` and `next_lesson` from real `lesson_completions` rows and recomputes everyone in a course when a teacher changes its lessons. |
| **Quizzes & grading** | `Test`, `Question`, `QuestionOption`, `TestResult` and `TestAnswer` models. `DashboardController::testSubmit()` enforces enrolment, single attempt and `scheduled_at`, scores weighted points against `total_marks`, and stores each selected option. Teachers manage questions and view results. |
| **Assignments** | File + notes submission, teacher grading, and re-submission blocked once graded. |
| **Certificates** | Auto-issued once progress reaches 100%; score is the average of test and graded-assignment percentages (default 100 when none exist). Downloaded as an Arabic-shaped A4-landscape PDF via mPDF (`CertificateController`). In-app notifications are created via `User::notifyPlatform()`, which logs mail-transport failures instead of aborting the business action. |

## Tech stack

- **Backend:** PHP 8.2+, Laravel 11, Eloquent/SQLite (tests) & MySQL (app),
  mPDF for Arabic PDF certificates.
- **Frontend:** Blade templates, vanilla CSS with custom properties and RTL
  layout, Vite 5, anime.js for word-staggered hero reveals, scroll reveals,
  ambient section-mood transitions and cursor glow.
- **Quality:** PHPUnit 11 (78 feature tests / 253 assertions), Laravel Pint,
  GitHub Actions CI on pushes and pull requests (PHP 8.3 + MySQL 8 service).

## Local setup

Requires PHP 8.2+ (with `pdo_mysql`, `mbstring`, `xml`, `curl`, `zip`, `intl`),
Composer 2, Node 20+ and MySQL/MariaDB.

```bash
git clone https://github.com/Ashraf1902/edu-platform.git
cd edu-platform
composer install
npm install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

Edit `.env` and point `DB_*` at an existing MySQL database, then:

```bash
php artisan migrate --seed
npm run build                 # or `npm run dev` with hot reload
php artisan serve
```

Open <http://localhost:8000>. Checkout works out of the box with no third-party
account: choose **manual** or **demo** on the checkout page and confirm the
pending order to activate the enrolment or subscription.

### Seeded demo accounts

All demo accounts use the password **`password`**.

| Role | Email | Notes |
| --- | --- | --- |
| Student | `student@demo.com` | Fully populated dashboard: enrolled in all 4 courses, lesson completions, graded quiz + assignment, a certificate and 6 notifications |
| Admin | `admin@mansety.edu` | Admin console |
| Teacher (math) | `ahmed.saleem@teacher.demo` | Teacher workspace |

The seeders create 4 teachers (math, physics, chemistry, English), 4 flagship
courses, 6 lessons, 2 tests and 2 assignments per course, plus 4 subscription
plans (monthly, quarterly, semi-annual, annual).

## Tests & CI

```bash
php artisan test        # full feature suite (SQLite in-memory, seeded per test)
composer lint           # Pint code-style fixes
composer ci:check       # Pint --test + full suite — exactly what CI runs
```

CI (`.github/workflows/tests.yml`) installs dependencies from `composer.lock`,
provisions MySQL 8, runs `composer setup` (migrate + seed) and `composer ci:check`
on every push to `main` and every pull request. Tests themselves use SQLite
`:memory:` from `phpunit.xml`, so they need no external services locally.

Test groups: `AuthenticationTest`, `LearningJourneyTest` (register → enrol →
complete lessons → certificate → quiz), `DashboardTest`, `RoleAccessTest`,
`CheckoutTest`, `ProgressServiceTest` and `PublicPagesTest`.

## Configuration notes

- `.env` is git-ignored; `.env.example` is the committed template with all
  secrets left blank. Never commit real `APP_KEY` or mail credentials.
- No third-party payment gateway or webhook is configured; checkout is handled
  entirely in `CheckoutController` with local `orders` records.
- Mail delivery is non-fatal: if SMTP is unconfigured or unreachable
  (`530 Authentication Required`, etc.), the exception is reported to the log
  and the in-app notification and certificate are still saved.
