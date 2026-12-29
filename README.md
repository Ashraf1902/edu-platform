# منصتي التعليمية — Educational Platform

An Arabic (RTL) e-learning platform for secondary-school students, built on
**Laravel 11 + Blade** with a Vite/anime.js front end. It ships three separate
areas behind role-based access:

- **Public marketing site** — home, course catalogue, teacher profiles, pricing,
  about, FAQ, contact.
- **Student area** (`/dashboard`) — enrolled courses, lessons, tests,
  assignments, results, certificates, profile and settings.
- **Teacher area** (`/teacher`) — manage own courses, lessons, assignments,
  submissions/grading, tests and questions.
- **Admin area** (`/admin`) — teachers, students, orders/refunds, plans,
  contact messages, certificates.

Stack: PHP 8.2+, Laravel 11, Blade, Tailwind-free hand-written CSS, Vite 5,
anime.js, Paymob for payments, mPDF for certificate download, PHPUnit 11.

## Setup

```bash
git clone <this-repo> edu-platform
cd edu-platform
composer install
npm install
cp .env.example .env      # Windows: copy .env.example .env
php artisan key:generate
```

Point `DB_*` in `.env` at your MySQL/MariaDB database, then:

```bash
php artisan migrate --seed
npm run build             # or `npm run dev` while developing
php artisan serve
```

Visit http://localhost:8000.

### Seeded logins

All demo accounts use the password `password`.

| Role | Email |
| --- | --- |
| Student (fully populated dashboard) | `student@demo.com` |
| Admin | `admin@mansety.edu` |
| Teacher (math) | `ahmed.saleem@teacher.demo` |

The seeder creates 4 teachers (math, physics, chemistry, English), 4 flagship
courses, and per course 6 lessons, 2 tests and 2 assignments. The demo student is
enrolled in all 4 courses with proportional lesson completions, a graded quiz +
assignment, a certificate for the completed course, and 6 notifications — so no
dashboard page renders empty.

## Payments

Payments go through Paymob (`app/Services/PaymobService.php`,
`app/Http/Controllers/CheckoutController.php`).

Set `PAYMOB_*` in `.env` from your Paymob dashboard:

```
PAYMOB_API_KEY=
PAYMOB_INTEGRATION_ID_CARD=
PAYMOB_INTEGRATION_ID_WALLET=
PAYMOB_IFRAME_ID=
PAYMOB_HMAC=
PAYMOB_CURRENCY=EGP
```

- `GET /payment/callback` — browser redirect after paying in the iframe.
- `POST /payment/webhook` — server-to-server notification. Both are exempt from
  CSRF (see `bootstrap/app.php`).
- Both verify Paymob's HMAC before fulfilling an order; a bad HMAC is treated as
  spoofed and ignored. Orders are idempotent, so a callback and a webhook both
  firing will not double-enroll.
- A paid **course** order creates an enrollment; a paid **plan** order creates a
  subscription and enrolls the student in every course.
- Set `PAYMOB_MOCK=true` to use the built-in fake checkout page
  (`/checkout/mock/{order}`) instead of calling Paymob.

## Tests

```bash
php artisan test          # 78 feature tests
composer lint             # Pint code style (writes)
composer ci:check         # Pint --test + full suite (what CI runs)
```

The suite runs against SQLite in memory (`phpunit.xml`) and is seeded per test,
so it needs no external services. Tests are grouped as:

- `PublicPagesTest` — marketing pages, course search/grade filters, contact form
- `AuthenticationTest` — register, login redirects per role, logout
- `DashboardTest` — every dashboard page, lesson toggling, test submission,
  assignment submission, profile/password/preferences updates
- `RoleAccessTest` — student/teacher/admin boundaries and teacher course ownership
- `CheckoutTest` — mock checkout, ownership checks, webhook HMAC verification
- `ProgressServiceTest` — progress calculation and certificate issuance

## Frontend

Vite bundles `resources/css/app.css` and `resources/js/app.js`. The visual style
is plain CSS variables (indigo → cyan gradient, amber highlight), no Tailwind,
so you can restyle it by editing `resources/css/app.css`.

The animation system lives in `resources/js/app.js`:

- **Word-based hero reveal** — the hero heading is pre-split into
  `<span class="word">` elements in Blade and JS staggers whole words in. Arabic
  script is cursive, so text is never split per letter.
- **Scroll-triggered reveals** — anything tagged `data-reveal` fades in on
  entering the viewport; `data-reveal-group` staggers its children. Falls back to
  showing everything if `IntersectionObserver` is unavailable.
- **Section mood transitions** — each `<section data-mood="...">` declares an
  ambient hue; a fixed radial glow behind the content cross-fades as you scroll.
- **Cursor-follow glow** — a small pointer trail, disabled on touch devices.
- Animated counters/progress bars and a lightweight FAQ accordion.

## Notes

- `.env` is git-ignored; `.env.example` is the committed template. Never commit
  real `APP_KEY`, mail or Paymob credentials.
- `resources/views/app.blade.php`, `vite.config.ts`, `tsconfig.json`,
  `components.json` and `routes/settings.php` belonged to an abandoned
  Inertia/React starter and have been removed — the app is Blade-only.