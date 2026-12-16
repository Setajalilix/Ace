# Ace — Personal Operating System

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3-8BC0D0)
![Tests](https://img.shields.io/badge/tests-17%20passing-brightgreen)

A Persian-first (RTL) personal operating system for planning, focus and reflection — built with **Laravel 12**, **Blade**, **Alpine.js** and **Tailwind CSS 4**.

Ace brings your day together in one place: daily priorities with the 80/80/80 success rule, a GTD inbox, tasks and a Kanban board, time blocking, a distraction-free focus mode, habits, a Jalali calendar, goals, journaling, reviews and statistics.

![Daily planner](docs/screenshots/planner.png)

---

## ✨ Features

| | |
|---|---|
| **Daily Planner** | A "Today" command center with P1/P2/P3 priorities, events, habits, journal prompts and quick capture. |
| **80/80/80 Success Rule** | A day is **successful** when every P1 task is done and at least 80% of P2 tasks are done; 50–79% of P2 counts as **average**. |
| **Tasks & Kanban Board** | Priorities, due dates, estimates, subtasks and task history. Drag cards across Backlog → Next → Doing → Waiting → Done. |
| **GTD Inbox** | Frictionless capture from the global "+" button; process items and convert them into tasks. |
| **Time Blocking** | Schedule focused blocks with a *latest start* rule — blocks not started in time are flagged as missed and can be rescheduled. |
| **Focus Mode** | A calm, full-screen timer focused on the current time block and task. |
| **Habits** | Checkbox, counter (e.g. 8 glasses of water) and timer habits with a growing daily target, streaks and a 12-week activity grid. |
| **Jalali Calendar** | Day / week / month views powered by the Persian (Jalali) calendar, combining tasks and events. |
| **Events** | One-off and recurring events (daily, weekly, Iranian workweek Sat–Wed, monthly, custom) with status tracking. |
| **Goals & Life Areas** | Annual and quarterly goals with progress, linked tasks and life-area balance insights. |
| **Journal** | Guided morning planning and evening reflection, with entry history. |
| **Reviews** | Weekly and monthly reviews with a statistics snapshot. |
| **Statistics** | Monthly success rate, weekly completion chart, life-area balance, time by category and habit consistency. |
| **Life Areas & Settings** | Profile, password and life areas (Work, Personal, Health, Family) out of the box. |

---

## 📸 Screenshots

### Kanban Board & Habits

| Kanban Board | Habits |
|:-:|:-:|
| ![Kanban board](docs/screenshots/board.png) | ![Habits](docs/screenshots/habits.png) |

### Statistics & Calendar

| Statistics | Jalali Calendar |
|:-:|:-:|
| ![Statistics](docs/screenshots/statistics.png) | ![Calendar](docs/screenshots/calendar.png) |

### Goals & Focus Mode

| Goals | Focus Mode |
|:-:|:-:|
| ![Goals](docs/screenshots/goals.png) | ![Focus mode](docs/screenshots/focus.png) |

### Inbox & Tasks

| GTD Inbox | Tasks |
|:-:|:-:|
| ![Inbox](docs/screenshots/inbox.png) | ![Tasks](docs/screenshots/tasks.png) |

### Journal, Events & Weekly Review

| Journal | Events |
|:-:|:-:|
| ![Journal](docs/screenshots/journal.png) | ![Events](docs/screenshots/events.png) |

![Weekly review](docs/screenshots/weekly.png)

---

## 🧱 Tech Stack

- **Backend:** PHP 8.2+, Laravel 12
- **Frontend:** Blade, Alpine.js 3, Tailwind CSS 4, Vite 6
- **Database:** MySQL 8+ (SQLite in-memory for tests)
- **Persian calendar:** [`morilog/jalali`](https://github.com/morilog/jalali)
- **Testing:** PHPUnit 11
- **Typography:** IRANSansX (not included in the repository — see [Fonts](#fonts))

---

## 🏛 Architecture

Ace is a **modular monolith**: every feature lives in its own domain under `app/Domains`, with its own models, controllers, form requests, enums, services, actions, view models and policies. Shared code (Jalali date service, base request, ownership policy, tags) lives in `app/Shared`.

```
app/
├── Domains/
│   ├── Auth/            # Registration, login, logout
│   ├── Planner/         # Daily "Today" command center
│   ├── DailySuccess/    # 80/80/80 scoring engine
│   ├── Tasks/           # Tasks, Kanban board, scheduling
│   ├── Inbox/           # GTD capture & conversion
│   ├── TimeBlocks/      # Time blocking + latest-start rule
│   ├── Focus/           # Distraction-free focus mode
│   ├── Habits/          # Checkbox / counter / timer habits
│   ├── Calendar/        # Jalali day / week / month views
│   ├── Events/          # Recurring events
│   ├── Goals/           # Annual & quarterly goals
│   ├── LifeAreas/       # Life areas & balance
│   ├── Journal/         # Morning & evening journaling
│   ├── Notes/           # Quick notes
│   ├── Reviews/         # Weekly & monthly reviews
│   ├── Shutdown/        # End-of-day shutdown ritual
│   ├── Statistics/      # Insights & progress charts
│   └── Settings/        # Profile, password, life areas
├── Shared/              # Shared kernel (Jalali service, base request, policies)
└── Database/Actions/    # Sample content seeder

routes/
└── domains/             # One route file per domain (loaded from routes/web.php)
```

**Conventions**

- Routes are owned by domains: `routes/domains/{domain}.php`, loaded inside the `auth` middleware group.
- Validation lives in Form Requests; ownership checks live in policies (`AuthorizesOwnership`).
- Business rules live in domain services and actions — e.g. `DailySuccessService`, `HabitStatsService`, `EventRecurrenceService`, `TaskSchedulerService`.
- Controllers stay thin; view models prepare data for complex pages such as the daily planner.
- Persian dates are handled centrally by `App\Shared\Calendar\JalaliDateService` (Gregorian ↔ Jalali conversion, Iranian weekdays, Persian formatting).

---

## 🚀 Getting Started

### Requirements

- PHP 8.2+ with `pdo_mysql`, `mbstring`, `intl`, `zip`
- Composer
- MySQL 8+
- Node.js 20+ and npm

### Installation

```bash
# 1. Clone and install PHP dependencies
git clone https://github.com/Setajalilix/Ace.git
cd Ace
composer install

# 2. Configure the environment
cp .env.example .env
php artisan key:generate
```

Create a MySQL database (default name `lifeos`) and update `DB_DATABASE`, `DB_USERNAME` and `DB_PASSWORD` in `.env` if needed.

```bash
# 3. Create tables and seed demo data
php artisan migrate --seed

# 4. Build frontend assets
npm install
npm run build

# 5. Serve the application
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000).

### Demo Account

The seeder creates a ready-to-explore account with goals, tasks, habits, time blocks, events and journal entries:

- **Email:** `demo@lifeos.app`
- **Password:** `password`

You can also register a new account — default life areas are created automatically.

---

## 🧪 Testing

Tests run against an in-memory SQLite database, so your MySQL data is never touched.

```bash
php artisan test
```

The suite covers the core business rules: the 80/80/80 daily success calculation, time-block latest-start handling, inbox capture → task conversion, Jalali date handling on the calendar, recurring events and the Iranian workweek (Saturday–Wednesday).

```
Tests:    17 passed (48 assertions)
```

---

## 🔤 Fonts

The UI uses the **IRANSansX** font family, which is **not distributed with this repository** for licensing reasons (`public/fonts` is git-ignored). To render the interface exactly as shown in the screenshots, obtain the font from its official source and place the regular `.TTF` files in `public/fonts/` with the expected names:

```
public/fonts/
├── IRANSANSXFANUM-THIN.TTF
├── IRANSANSXFANUM-ULTRALIGHT.TTF
├── IRANSANSXFANUM-LIGHT.TTF
├── IRANSANSXFANUM-REGULAR.TTF
├── IRANSANSXFANUM-MEDIUM.TTF
├── IRANSANSXFANUM-DEMIBOLD.TTF
├── IRANSANSXFANUM-BOLD.TTF
├── IRANSANSXFANUM-EXTRABOLD.TTF
├── IRANSANSXFANUM-HEAVY.TTF
└── IRANSANSXFANUM-BLACK.TTF
```

Without them the app still works and falls back to the system font.

---

## 📄 Notes

- The UI is fully right-to-left and localized in Persian (`lang/fa`).
- The app runs on PHP's built-in server in development; for production use a proper web server (Nginx/Apache) pointed at `public/`.
- `phpunit.xml` overrides the database with SQLite in memory for testing.

---

## 👤 Author

**Setayesh** — [github.com/Setajalilix](https://github.com/Setajalilix)
