<div align="center">
  <img src="public/assets/img/LOGO%20ORALA.png" width="190" alt="OLARA Logo" />
  <h1>OLARA — Olah Kembali, Jaga Bumi</h1>
  <p><strong>Digital Eco-Wellness &amp; Circular Waste Management Platform</strong></p>
  <p>
    <a href="#project-overview">Overview</a> ·
    <a href="#features">Features</a> ·
    <a href="#tech-stack">Tech Stack</a> ·
    <a href="#screenshots">Screenshots</a> ·
    <a href="#installation">Installation</a> ·
    <a href="#testing">Testing</a>
  </p>
</div>

---

## Project Overview

**OLARA** (*Olah Kembali, Jaga Bumi*) is a circular waste management and eco-wellness web platform built with **Laravel 13**, **Blade**, and **Tailwind CSS v4**. It connects citizens, waste banks (TPS3R), pickup fleets, and recycling buyers through an AI waste scanner, on-demand waste pickup scheduling, drop-off partner directory, B2B recycled commodity marketplace, Midtrans Snap checkout & webhooks, eco-point rewards, and carbon impact analytics.

---

## Features

- **AI Smart Waste Scanner (`/scan`):** Waste material classification (PET, HDPE, aluminum cans, cardboard, glass, used cooking oil, scrap metal, hazardous waste), real-time market price estimation, contamination notes, and scan history tracking.
- **On-Demand Pickup Service (`/pickup`):** Home/office waste pickup booking, eco-fleet selection, courier tracking (`/pickup/{code}`), weight-based eco-point rewards, and Midtrans Snap fee checkout.
- **Drop-off Partner Directory (`/dropoff`):** Interactive waste bank & TPS3R directory with operating hours and bonus drop-off incentives.
- **B2B Circular Marketplace (`/marketplace`):** Recycled raw material catalog (PET Flakes, paper pulp, aluminum ingots, HDPE pellets, cotton offcuts), checkout, Midtrans Snap payment, and delivery status tracking.
- **Midtrans Snap & Webhook Sync (`/api/midtrans/notification`):** Signature-verified webhook notifications and idempotent point awards across pickup, marketplace, and membership orders.
- **Rewards, Analytics & 1-Click Demo (`/rewards`, `/analytics`, `/membership`, `/demo-login`):** Eco-point wallet, reward redemptions, CO2 avoidance & trees-saved dashboard, membership tiers (*Lite / Premium*), and instant demo login.

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend & Framework** | Laravel `13.x` · PHP `8.3+` · MVC + Service Layer |
| **Frontend & Styling** | Laravel Blade · Tailwind CSS `v4` (`@tailwindcss/vite`) · Vite `8.x` · Lucide Icons |
| **Database** | SQLite (local/testing) · PostgreSQL / MySQL (configurable via `.env`) |
| **Payment Gateway** | Midtrans Snap API & Core API Webhook Verification |
| **Testing & Formatting** | Pest PHP `v5.x` · Laravel Pint |

---

## Screenshots

| Landing Page (`/`) | Login Page (`/login`) |
| :---: | :---: |
| ![OLARA Landing Page](docs/screenshots/landing.png) | ![OLARA Login Page](docs/screenshots/login.png) |

| User Dashboard (`/dashboard`) | B2B Circular Marketplace (`/marketplace`) |
| :---: | :---: |
| ![OLARA Dashboard](docs/screenshots/dashboard.png) | ![OLARA Marketplace](docs/screenshots/marketplace.png) |

---

## Installation

### Prerequisites

- PHP `8.3+` (`pdo_sqlite` / `pdo_pgsql` / `pdo_mysql`, `mbstring`, `openssl`)
- Composer `2.2+`
- Node.js `18+` and npm

### Local Setup

```powershell
git clone https://github.com/briandicky09/olara.git
cd olara
composer install
npm install
cp .env.example .env
php artisan key:generate
New-Item -ItemType File -Force -Path database/database.sqlite
php artisan migrate:fresh --seed
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000` in your browser.

---

## Environment Configuration

Template provided in [`.env.example`](.env.example):

| Variable | Description | Default / Example |
| :--- | :--- | :--- |
| `APP_NAME`, `APP_ENV`, `APP_URL`, `APP_TIMEZONE` | Application settings and base URL | `Olara`, `local`, `http://localhost:8000`, `Asia/Jakarta` |
| `APP_KEY` | Laravel encryption key (`php artisan key:generate`) | *(generated)* |
| `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | Database driver (`sqlite`, `pgsql`, or `mysql`) | `sqlite` |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | Session, cache, and queue drivers | `database` |
| `MIDTRANS_MERCHANT_ID`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_SERVER_KEY`, `MIDTRANS_IS_PRODUCTION` | Midtrans Snap & Core API credentials | Sandbox / `false` |

---

## Usage

- **1-Click Demo Login:** Visit `/demo-login` (or click **Quick Demo Login** on `/login`) to sign in directly.
- **Seeded Demo Account (`OlaraDatabaseSeeder`):**
  - **Email:** `zidan@olara.id`
  - **Password:** `password123`
  - **Tier & Balance:** *Eco Builder* · `1,450` Eco-Points

---

## Testing

```powershell
npm run build
php artisan test
```

**Verified Locally in Audit Session:**
- `npm run build` (`vite build`): passed (`4.51s`)
- `php artisan test` (Pest): `39 passed` (`176 assertions`, `18.18s`), covering core user flows, profile management, and Midtrans Snap/webhook signatures

---

## Project Structure

```text
olara/
├── app/Http/Controllers/       # AiScanner, Analytics, Auth, Dropoff, Home, Landing, Marketplace, Membership, MidtransWebhook, Pickup, Profile, Reward
├── app/Models/                 # User, PickupRequest, MarketplaceOrder, MembershipOrder, Reward, DropoffPartner, etc.
├── config/                     # app.php, database.php, midtrans.php, services.php
├── database/
│   ├── migrations/             # Schema migrations
│   └── seeders/                # DatabaseSeeder & OlaraDatabaseSeeder
├── docs/screenshots/           # Captured application screenshots
├── public/assets/              # Logos, mascot & static media
├── resources/                  # Blade views, Tailwind CSS v4 & JS entrypoints
├── routes/web.php              # Web & Midtrans webhook routes
└── tests/Feature/              # Pest PHP test suites
```

---

## Authors & Team Attribution

This repository is a fork of the collaborative team project [`Zxzidan/olara`](https://github.com/Zxzidan/olara) (contributors: **Zxzidan**, **Brian Dicky**, and **oryzaree**).

- **Brian Dicky** — Informatics Student at UPN "Veteran" Jawa Timur  
  *Verified contributions:* Landing page views & responsive navigation, UI components, authentication/dashboard/marketplace/drop-off/rewards Blade views, compiled Tailwind CSS assets, and database seeder updates (`24` commits).  
  - GitHub: [github.com/briandicky09](https://github.com/briandicky09)  
  - LinkedIn: [linkedin.com/in/briandicky](https://www.linkedin.com/in/briandicky/)
