# Hridoy Hussain — Portfolio (Laravel + Inertia + Vue 3)

Personal portfolio of **Hridoy Hussain**, built with **Laravel 12 + Inertia.js + Vue 3 + TypeScript + Vite + Tailwind CSS v4**.

The project is split into two halves inside one Laravel application:

| Part | What it is | Where it lives |
| --- | --- | --- |
| **Frontend** | The public portfolio site (hero, about, skills, resume, projects, services, contact) | `resources/js/components/sections/`, `resources/js/pages/Home.vue` |
| **Backend** | An admin panel (login, dashboard, profile management) backed by MySQL | `app/Http/Controllers/Admin/`, `resources/js/pages/Admin/` |

Public content is written as static TypeScript data, so the front end renders instantly with no database round-trips. The admin panel uses MySQL to manage the administrator account.

---

## Requirements

- PHP >= 8.2
- Composer
- Node.js >= 20 with npm
- MySQL 8 (only required for the admin panel / sessions)

---

## Run locally

Two terminals:

```bash
# Terminal 1 — Laravel (http://127.0.0.1:8000)
php artisan serve

# Terminal 2 — Vite dev server (hot reload)
npm run dev
```

Or with a single command (uses `concurrently`, already in devDependencies):

```bash
composer run dev
```

### Database setup (admin panel)

```bash
# Create the database first (XAMPP/MySQL)
mysql -u root -e "CREATE DATABASE hridoy_portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Run migrations and create the admin user
php artisan migrate
php artisan db:seed
```

The seeded administrator comes from the `ADMIN_NAME`, `ADMIN_EMAIL` and `ADMIN_PASSWORD` values in `.env`.

---

## Production build

```bash
npm run build      # compiles assets into public/build
php artisan serve  # serves the built app
```

Other useful commands:

```bash
npm run typecheck  # vue-tsc type checking
php artisan test   # Laravel tests
php artisan optimize:clear   # clear config/route/view caches
```

---

## Environment

Copy `.env.example` to `.env` and fill it in:

| Key | Purpose |
| --- | --- |
| `APP_URL` | Your live domain (e.g. `https://hridoyhussain.com`) |
| `APP_DEBUG` | `false` in production |
| `DB_*` | MySQL connection used by the admin panel |
| `SESSION_DRIVER` / `CACHE_STORE` / `QUEUE_CONNECTION` | `database` for the admin panel |
| `ADMIN_NAME` / `ADMIN_EMAIL` / `ADMIN_PASSWORD` | Seeded administrator account |
| `MAIL_FROM_ADDRESS` | Sender address for outgoing mail |

> **Note:** the contact form opens the visitor's mail client via `mailto:` — no mail server is required. The address lives in `resources/js/content/profile.ts`.

---

## Where to edit content

All public site content is static TypeScript data:

| File | What it controls |
| --- | --- |
| `resources/js/content/profile.ts` | Name, typed roles, bio, photo, CV link, email, facts, nav items, social links |
| `resources/js/content/skills.ts` | Skill categories and skills |
| `resources/js/content/resume.ts` | Education and experience |
| `resources/js/content/portfolio.ts` | Portfolio categories and projects (detail info, sections, screenshots, links) |
| `resources/js/content/services.ts` | Services and their bullet points |
| `resources/js/content/settings.ts` | Theme colors/fonts, SEO meta, hero text, section subtitles, resume labels, service details page, contact form labels |

After editing content, run `npm run build` again — or keep `npm run dev` running.

---

## Routes

### Frontend

| URL | Page | Inertia component |
| --- | --- | --- |
| `/` | Home (Hero, About, Skills, Resume, Portfolio, Services, Contact) | `Home` |
| `/projects/{slug}` | Project details (e.g. `/projects/atlas-learn`) | `ProjectDetails` |
| `/portfolio/{slug}` | Redirects to `/projects/{slug}` | — |
| `/service-details` | Service details | `ServiceDetails` |
| `/starter-page` | Starter page | `StarterPage` |

### Backend (admin)

| URL | Method | Purpose |
| --- | --- | --- |
| `/admin/login` | GET / POST | Administrator login |
| `/admin/dashboard` | GET | Dashboard (auth + admin middleware) |
| `/admin/profile` | GET / PUT | Edit administrator profile |
| `/admin/logout` | POST | Sign out |

---

## Project structure

```
frontend/
|-- app/                             Laravel backend
|   |-- Http/
|   |   |-- Controllers/Admin/       Auth, Dashboard, Profile
|   |   |-- Middleware/              EnsureUserIsAdmin, HandleInertiaRequests
|   |   |-- Requests/Admin/          LoginRequest (validation + auth)
|   |   |-- Models/                  User (with is_admin, job_title, phone, avatar_path)
|   |   `-- Providers/
|   |-- bootstrap/
|   |-- config/
|   |-- database/
|   |   |-- factories/
|   |   |-- migrations/              users, cache, jobs, admin profile fields
|   |   `-- seeders/                 DatabaseSeeder (creates the admin user)
|   |-- public/                      Static assets (build output, images, portfolio shots)
|   |-- resources/
|   |   |-- css/app.css              Tailwind v4 theme + global styles
|   |   |-- js/
|   |   |   |-- components/
|   |   |   |   |-- layout/          Sidebar, MobileHeader, SiteNav, Footer, Preloader...
|   |   |   |   |-- sections/        Hero, About, Skills, Resume, Portfolio, Services, Contact
|   |   |   |   `-- ui/              PageHeader, Reveal, SectionTitle
|   |   |   |-- composables/         useInView, useScrollSpy, useTyped
|   |   |   |-- content/             All static portfolio content
|   |   |   |-- layouts/             AppLayout (public), AdminLayout (admin)
|   |   |   |-- lib/                 content.ts, skillIcons.ts, theme-css.ts, cn.ts
|   |   |   |-- pages/               Home, ProjectDetails, ServiceDetails, StarterPage
|   |   |   |   `-- Admin/           Login, Dashboard, Profile
|   |   |   `-- types/               site.ts, admin.ts
|   |   `-- views/app.blade.php      Root Blade template (fonts, @vite, @inertia)
|   |-- routes/web.php               Route definitions
|   |-- storage/
|   `-- tests/
|-- composer.json
|-- package.json
`-- vite.config.ts
```

---

## Design system

The whole site uses a **dark "Glass + Glow"** language:

- Deep navy/near-black gradient backgrounds with subtle masked grid overlays
- Translucent glass cards with `backdrop-blur`, soft borders and colored glow shadows
- Cyan / emerald / violet / amber accents, one per section or card
- Gradient shimmer headings, floating chips, scroll reveals (`Reveal.vue`)
- Accessible contrast — headings stay pure white, body copy at ~55–60% white

---

## Tech stack

- Laravel 12 + Inertia.js (server-side routing, client-side page transitions)
- Vue 3 (`<script setup>`) + TypeScript
- Vite 7 + `@vitejs/plugin-vue`
- Tailwind CSS v4
- Swiper (project gallery), Typed.js (hero typing animation), Bootstrap Icons
- MySQL (admin panel, sessions, cache, queue)

---

## Deployment

Shared hosting / VPS with PHP 8.2+:

1. Upload the project and point the domain's document root at `public/`
2. Copy `.env.example` → `.env`, set `APP_URL`, `APP_DEBUG=false` and the `DB_*` values
3. `composer install --no-dev --optimize-autoloader`
4. `npm ci && npm run build`
5. `php artisan migrate --force` and `php artisan db:seed`
6. `php artisan optimize` (config + route + view caches)
7. Make `storage/` and `bootstrap/cache/` writable
