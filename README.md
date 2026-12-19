# nthniel.dev — Portfolio with an Admin Dashboard

IT 110 Web Systems and Technologies — Final Project
Caraga State University · Nathaniel Abarca

A public portfolio that shows my profile, skills, and projects, and a private dashboard where I (the portfolio owner) can add, edit, and delete projects and read messages from the contact form.

**Hosted app:** _add your URL here after deploying (bonus)_

## Built with

- **Laravel 13** + **Laravel Vue Starter Kit** (Inertia + Vue 3 + TypeScript + Tailwind)
- **FormKit** for the project form and the contact form
- **Laravel Form Requests** for server-side validation (`app/Http/Requests`)
- **SQLite** database
- Starter kit sign-in (Laravel Fortify) for the owner account

## Features

| Module | What it does |
| --- | --- |
| Public Portfolio (`/`) | Profile, skills, and the latest saved projects (newest first). Profile and skills live in Vue components; projects come from the database. |
| Manage Projects (`/projects`) | Owner-only page in the dashboard sidebar. Add, edit, and delete projects with a FormKit form. Changes show on the portfolio after a refresh. |
| Owner Access | Only the account whose email matches `PORTFOLIO_OWNER_EMAIL` can open Manage Projects / Inbox or send project requests. Signed-out visitors are sent to the login page; other signed-in users get **403 Forbidden**. |
| Contact & Inbox (bonus) | Visitors send their name, email, and message from the portfolio. The owner reads them at `/inbox` and marks them as read. |

## Project structure (the files I added)

```
app/Http/Controllers/PortfolioController.php   public portfolio page
app/Http/Controllers/ProjectController.php     index / store / update / destroy
app/Http/Controllers/MessageController.php     contact form + inbox
app/Http/Controllers/DashboardController.php   dashboard numbers
app/Http/Requests/ProjectRequest.php           project validation + owner check
app/Http/Requests/MessageRequest.php           contact form validation
app/Models/Project.php, app/Models/Message.php
config/portfolio.php                           owner email setting
database/migrations/..._create_projects_table.php
database/migrations/..._create_messages_table.php
database/seeders/DatabaseSeeder.php            owner, demo visitor, sample projects
routes/web.php                                 all portfolio routes
resources/js/pages/Portfolio.vue               public page
resources/js/components/portfolio/*.vue        Profile, Skills, Projects, Contact sections
resources/js/pages/projects/Index.vue          Manage Projects (FormKit form)
resources/js/pages/inbox/Index.vue             Inbox
resources/js/formkit.config.ts                 FormKit setup and styling
resources/css/portfolio.css                    styles from my first HTML/CSS portfolio
tests/Feature/ProjectManagementTest.php        automated checks
tests/Feature/ContactInboxTest.php
```

## Database

**SQLite** — the whole database is one file, `database/database.sqlite`, so there is no database server to install.

Tables:

- `users` — from the starter kit, used for sign-in
- `projects` — `id`, `title`, `description`, `category`, `project_url`, timestamps
- `messages` — `id`, `name`, `email`, `message`, `read_at`, timestamps

To use MySQL instead, change the `DB_*` lines in `.env` (for example `DB_CONNECTION=mysql`, `DB_DATABASE=nthniel_dev`, `DB_USERNAME=root`), create the empty database, then run `php artisan migrate --seed`.

## Setup and run

Requirements: PHP 8.3+ (with the `pdo_sqlite` extension), Composer, Node.js 22+. On Windows, [Laravel Herd](https://herd.laravel.com) installs PHP and Composer in one step.

```bash
# 1. Install PHP and JavaScript packages
composer install
npm install

# 2. Create your .env file and app key
php -r "copy('.env.example', '.env');"
php artisan key:generate

# 3. Create the SQLite file, the tables, and the demo data
php -r "touch('database/database.sqlite');"
php artisan migrate --seed

# 4. Start the app (Laravel server + Vite together)
composer run dev
```

Open <http://localhost:8000>.

## Demo accounts (your laptop only)

`php artisan migrate --seed` creates two verified accounts. The password for both is `password`.

| Account | Email | Can manage projects? |
| --- | --- | --- |
| Portfolio owner | `owner@nthniel.dev` (the value of `PORTFOLIO_OWNER_EMAIL`) | Yes |
| Demo visitor | `visitor@example.com` | No (gets 403) |

The seeder refuses to run when `APP_ENV=production`, so these demo accounts never reach the live site.

## Creating the real owner account

The owner is whoever has the email in `PORTFOLIO_OWNER_EMAIL`. If it is not set, nobody is the owner. To create the owner account (or change its password) without touching any saved projects or messages:

```bash
# 1. Put your email in .env, for example PORTFOLIO_OWNER_EMAIL=you@example.com
# 2. Clear the cached settings
php artisan config:clear
# 3. Create the account (asks for your name and a password of 12+ characters)
php artisan portfolio:owner
```

## Screenshots

Public portfolio

![Public portfolio](docs/screenshots/portfolio.png)

Dashboard

![Dashboard](docs/screenshots/dashboard.png)

Manage Projects

![Manage Projects](docs/screenshots/manage-projects.png)

Inbox

![Inbox](docs/screenshots/inbox.png)

Phone width

<img src="docs/screenshots/portfolio-phone.png" alt="Portfolio on a phone" width="320">

## Browser checks

| Check | Result |
| --- | --- |
| Add, edit, and delete a project | Each change shows on the public portfolio after a refresh. |
| Submit a project without a title | FormKit shows "Title is required." and nothing is sent. The server also rejects it with "Please give your project a title." (tested in `ProjectManagementTest`), and no record is saved. |
| Owner access | Signed out → `/projects` redirects to the login page. Signed in as `visitor@example.com` → 403 Forbidden, and Manage Projects is hidden from the sidebar. |
| Layout | The portfolio, dashboard, and Manage Projects page work at phone (390 px) and desktop (1440 px) widths. |
| Contact and Inbox | A sent message appears in the Inbox as "New" and changes to "Read" after "Mark as read". |

Automated tests: `php artisan test` (no `npm run build` needed first)

## Hosting (bonus)

See the "Host your application" section of the project guide. After deploying, put the URL at the top of this README.
