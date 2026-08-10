# MoneyGram Settlement Management System

<p align="center">
  <img alt="PHP" src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white&style=flat-square">
  <img alt="Laravel" src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white&style=flat-square">
  <img alt="MySQL" src="https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white&style=flat-square">
  <img alt="Redis" src="https://img.shields.io/badge/Redis-7-DC382D?logo=redis&logoColor=white&style=flat-square">
  <img alt="Tailwind CSS" src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white&style=flat-square">
  <img alt="Alpine.js" src="https://img.shields.io/badge/Alpine.js-3-8BC0D0?logo=alpine.js&logoColor=white&style=flat-square">
  <img alt="Docker" src="https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white&style=flat-square">
  <img alt="PHPUnit" src="https://img.shields.io/badge/PHPUnit-12-0aa8a8?style=flat-square">
  <img alt="License" src="https://img.shields.io/badge/License-MIT-10B981?style=flat-square">
</p>

A production-grade **settlement and reconciliation platform** built for MoneyGram processing agents. The system manages the complete lifecycle of money-transfer transactions, reconciles daily settlement batches against the actual amounts paid out by MoneyGram, computes agent commissions from tier-based rules, and tracks disputes with a full audit trail.

The platform ships as a **staff web application** and a **token-protected REST API**, both driven by a single service layer — so business rules stay consistent no matter how data enters the system.

---

## Table of Contents

- [Overview](#overview)
- [Screenshots](#screenshots)
- [Key Features](#key-features)
- [Technology Stack](#technology-stack)
- [Architecture](#architecture)
- [Domain Model & Business Rules](#domain-model--business-rules)
- [Data Model](#data-model)
- [API Reference](#api-reference)
- [Getting Started](#getting-started)
- [Configuration](#configuration)
- [Testing](#testing)
- [Project Structure](#project-structure)
- [Security & Compliance](#security--compliance)
- [Performance & Reliability](#performance--reliability)
- [Roadmap](#roadmap)
- [License](#license)

---

## Overview

Cross-border remittance processing generates a high volume of transactions that must be tracked, reconciled, commissioned and audited every single day. Spreadsheet-based workflows break down under that load: amounts get miscopied, commissions are hand-calculated inconsistently, and disputes have no reliable paper trail.

This system replaces those spreadsheets with a single source of truth. An operator can:

- Capture transactions manually, via **bulk CSV import**, or through the **REST API**;
- Create a daily settlement batch and see the **expected amount** automatically compared against MoneyGram's **actual payout**;
- Review, adjust, reject or approve the batch — every action recorded to an audit log;
- Let the system calculate each agent's commission from transparent tier-based rules;
- Manage disputes with supporting document attachments;
- Generate period reports and export transactions, settlements and commissions to CSV.

The platform is designed for **daily operational use**, with an emphasis on correctness, auditability and ease of reconciliation.

---

## Screenshots

### Login

<p align="center">
  <img src="screenshots/Login.png" alt="Login page" width="100%">
</p>

### Dashboard

<p align="center">
  <img src="screenshots/Dashboard.png" alt="Executive dashboard with volume chart" width="100%">
</p>

### Transactions

<p align="center">
  <img src="screenshots/Transactions.png" alt="Transaction listing with filters and actions" width="100%">
</p>

### Create Transaction

<p align="center">
  <img src="screenshots/Create-Transaction.png" alt="Create transaction form" width="100%">
</p>

### Settlements

<p align="center">
  <img src="screenshots/Settlements.png" alt="Settlement batches with reconciliation summary" width="100%">
</p>

### Agents

<p align="center">
  <img src="screenshots/Agents.png" alt="Agent listing" width="100%">
</p>

### Agent Details

<p align="center">
  <img src="screenshots/Agent-Details.png" alt="Agent profile with transaction and settlement history" width="100%">
</p>

### Dispute

<p align="center">
  <img src="screenshots/Dispute.png" alt="Dispute management view" width="100%">
</p>

### Reports

<p align="center">
  <img src="screenshots/Reports.png" alt="Periodic reports and trends" width="100%">
</p>

---

## Key Features

### Transaction Management

- Full transaction lifecycle: **received → validated → settled → paid**
- Manual entry, bulk CSV import, and API ingestion
- Multi-currency support with automatic conversion to the local reporting currency
- Search and filter by reference, sender, receiver, status and agent
- Complete create / read / update / delete workflow (deletion is blocked once a transaction enters a settlement batch, protecting reconciliation integrity)

### Settlement & Reconciliation

- One settlement batch per business date, built from all unsettled transactions
- Automatic **expected vs. actual** comparison with a computed difference
- Non-zero differences surface as discrepancies for manual review
- Approve / reject / adjust workflows with mandatory notes and approver attribution
- Idempotent batch creation — re-batching a date updates the existing batch instead of double-settling

### Commission Management

- Tier-based commission rates (gold 2%, silver 1.5%, bronze 1%)
- Transaction-type modifiers (receive transactions earn a halved rate)
- Automatic, idempotent commission records per transaction
- Pending/paid tracking and monthly agent payout

### Dispute Management

- Raise disputes against specific transactions with type and description
- Attach supporting documents (receipts, proof of payment)
- Resolution workflow: **open → in_review → resolved | rejected**
- Resolving user and resolution text recorded for the audit trail

### Agent Management

- Agent profiles with tier, status and contact details
- Transaction volume and settlement history per agent
- Total vs. pending commission visibility

### Dashboard, Reporting & Exports

- Executive dashboard: today's volume, pending settlements, open disputes, pending commission, 14-day volume trend
- Period summaries (daily, weekly, monthly)
- Monthly volume trends and top agents by volume
- Streamed CSV exports for transactions, settlements and commissions

---

## Technology Stack

| Layer        | Technology                                   |
| ------------ | -------------------------------------------- |
| Language     | PHP 8.3 (PHP 8.4 in the Docker image)        |
| Framework    | Laravel 13                                   |
| Frontend     | Blade, Alpine.js 3, Tailwind CSS 4 (Vite)    |
| Database     | MySQL 8.0                                    |
| Cache / Queue| Redis 7 (predis client)                      |
| API Auth     | Laravel Sanctum (personal access tokens)     |
| RBAC         | spatie/laravel-permission                    |
| Exports      | Laravel Excel, barryvdh/laravel-dompdf       |
| Tooling      | Docker Compose, Vite 8, Laravel Pint, PHPUnit 12 |

---

## Architecture

The application is organised around a **layered architecture** that keeps HTTP concerns, business rules and data access clearly separated:

```
HTTP layer (Controllers)
      │
      ▼
Service layer (Business logic)   ← single source of truth for all rules
      │
      ▼
Data layer (Eloquent Models)     ← MySQL 8
```

- **Controllers** (`App\Http\Controllers\Web\*`, `App\Http\Controllers\Api\*`) handle validation and HTTP plumbing only.
- **Services** (`App\Services\*`) contain all business logic and are shared by both the web UI and the API, guaranteeing consistent behavior across entry points.
- **Models** define relationships and domain casts.
- **Audit logging** is written at every business-critical transition.

### Request Handling

- **Web routes** are session-authenticated (`auth` middleware) and render Blade views.
- **API routes** are authenticated with Sanctum tokens (`auth:sanctum`) and return JSON via API Resources.
- API route names are prefixed `api.` to avoid colliding with web route names.

---

## Domain Model & Business Rules

### Transaction Lifecycle

Every transaction passes through a fixed set of states:

```
received ──▶ validated ──▶ settled ──▶ paid
```

- `received` — data captured from MoneyGram (API, CSV or manual entry)
- `validated` — checked and accepted
- `settled` — the transaction's batch was approved by the operator
- `paid` — the payout to the recipient was completed

### Settlement Reconciliation

```
1. Group unsettled transactions by batch_date
2. expected_amount  = SUM(transaction.amount)
3. actual_amount    = amount paid out by MoneyGram
4. difference       = actual_amount − expected_amount
5. If difference ≠ 0 → batch stays in review as a discrepancy
6. On approval → all included transactions marked settled + audit entry written
```

Re-creating a batch for the same date is **idempotent** (`updateOrCreate` keyed on `batch_date`), which prevents duplicate settlements.

### Commission Calculation

| Agent Tier | Base Rate | Receive Transaction Rate |
| ---------- | --------- | ------------------------ |
| Gold       | 2.0%      | 1.0%                     |
| Silver     | 1.5%      | 0.75%                    |
| Bronze     | 1.0%      | 0.5%                     |

Commissions are stored in a dedicated `commissions` table with a unique `transaction_id`, so re-processing a transaction never double-counts. The authoritative value is the `commissionRecord` relationship; the legacy `commission` column on the transactions table is retained for compatibility.

### Exchange Rates

Non-local-currency transactions are converted using `ExchangeRate::rateFor($currency, $date)`, which returns the most recent rate effective on or before the transaction date. This preserves accurate historical conversion for any date.

---

## Data Model

The schema is built around the domain with 18 tables:

**Authentication & Access Control**

- `users` — system users (admin, manager, agent)
- `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` — Spatie RBAC
- `personal_access_tokens` — Sanctum tokens for the API

**Agents**

- `agents` — agent identity, tier (`bronze|silver|gold`), status, balance
- `agent_documents` — uploaded verification documents

**Transactions**

- `transactions` — reference, agent, sender/receiver, amount, currency, exchange rate, local amount, type (`send|receive`), status, settlement link, transaction date

**Settlements**

- `settlements` — batch date, status (`draft|pending|approved|rejected`), total transactions, expected/actual/difference, notes, approver
- `settlement_items` — bridge between a batch and its transactions (with discrepancy status/reason)

**Commissions**

- `commissions` — agent, transaction, rate, amount, status (`pending|paid`), paid_at

**Disputes**

- `disputes` — transaction, agent, type, status (`open|in_review|resolved|rejected`), description, resolution, resolver
- `dispute_attachments` — supporting files (stored on the `public` disk under `disputes/`)

**System**

- `audit_logs` — every create/update/delete/approval/rejection/payout with user, old/new values and IP
- `settings` — key/value configuration
- `exchange_rates` — currency, rate, effective date

---

## API Reference

### Authentication (Sanctum)

```
POST   /api/login
POST   /api/logout
GET    /api/user
```

### Transactions

```
GET    /api/transactions
POST   /api/transactions
GET    /api/transactions/{transaction}
PUT    /api/transactions/{transaction}
DELETE /api/transactions/{transaction}
POST   /api/transactions/import
GET    /api/transactions/export
```

### Settlements

```
GET    /api/settlements
POST   /api/settlements
GET    /api/settlements/{settlement}
POST   /api/settlements/{settlement}/approve
POST   /api/settlements/{settlement}/reject
POST   /api/settlements/{settlement}/adjust
GET    /api/settlements/{settlement}/items
```

### Agents

```
GET    /api/agents
POST   /api/agents
GET    /api/agents/{agent}
PUT    /api/agents/{agent}
DELETE /api/agents/{agent}
GET    /api/agents/{agent}/transactions
GET    /api/agents/{agent}/settlements
```

### Disputes

```
GET    /api/disputes
POST   /api/disputes
GET    /api/disputes/{dispute}
PUT    /api/disputes/{dispute}/resolve
```

### Reports

```
GET    /api/reports/daily
GET    /api/reports/weekly
GET    /api/reports/monthly
GET    /api/reports/agent-performance
GET    /api/reports/commissions
GET    /api/reports/export/{type}
```

---

## Getting Started

### Prerequisites

- Docker & Docker Compose (recommended)
- Or a local environment with PHP 8.3+, Composer, Node.js 20+ and MySQL 8.0

### 1. Clone the repository

```bash
git clone https://github.com/shaik-obydullah/moneygram-settlement.git
cd moneygram-settlement
```

### 2. Environment configuration

```bash
cp .env.example .env
php artisan key:generate
```

Adjust `DB_*`, `REDIS_*` and `APP_URL` values as needed for your environment.

### 3. Run with Docker Compose

```bash
docker compose up -d --build
```

The stack provisions:

| Service     | Port |
| ----------- | ---- |
| Web app     | 8078 |
| phpMyAdmin  | 8077 |
| MySQL       | 3306 |
| Redis       | 6379 |

### 4. Migrate & seed

```bash
docker compose exec app php artisan migrate:fresh --seed
```

The seeder creates the RBAC roles (`admin`, `manager`, `agent`), three demo users, twelve agents, sample transactions, settlements, exchange rates and settings.

**Demo credentials**

| Role    | Email                    | Password |
| ------- | ------------------------ | -------- |
| Admin   | admin@moneygram.com      | password |
| Manager | manager@moneygram.com    | password |
| Agent   | agent@moneygram.com      | password |

### 5. Build frontend assets

```bash
docker compose exec app sh -c "cd /var/www && npm run build"
```

> The web app requires the compiled Vite manifest (`public/build/manifest.json`). The pages return a 500 until the assets are built.

### 6. Access the application

Open `http://localhost:8078` and sign in with the admin credentials.

---

## Configuration

Key environment variables:

| Variable            | Description                                  | Default               |
| ------------------- | -------------------------------------------- | --------------------- |
| `APP_NAME`          | Application name shown in the UI             | MoneyGram Settlement  |
| `APP_URL`           | Base URL for the application                 | http://localhost:8078 |
| `DB_CONNECTION`     | Database driver                              | mysql                 |
| `DB_HOST`           | Database host (service name in Docker)       | db                    |
| `DB_DATABASE`       | Database name                                | moneygram             |
| `CACHE_STORE`       | Cache driver                                 | redis                 |
| `QUEUE_CONNECTION`  | Queue driver                                 | redis                 |
| `SESSION_DRIVER`    | Session driver                               | database              |
| `REDIS_HOST`        | Redis host                                   | redis                 |
| `FILESYSTEM_DISK`   | Default filesystem disk                      | local                 |

Application-level settings (stored in the `settings` table) can be managed at runtime through the `Setting` model.

---

## Testing

```bash
docker compose exec app php artisan test
```

The test suite uses PHPUnit 12. The scaffold `ExampleTest` expects the root URL (`/`) to return `200`; the application intentionally redirects `/` to the login page, so this single test fails by design.

---

## Project Structure

```
moneygram-settlement/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Web/            # HTML controllers (Blade views)
│   │   │   ├── Api/            # JSON API controllers (Sanctum)
│   │   │   └── Auth/           # Session login/logout
│   │   ├── Requests/           # FormRequest validation
│   │   └── Resources/          # API resources (JSON transformations)
│   ├── Models/                 # Eloquent models
│   ├── Services/               # Business logic layer
│   │   ├── TransactionService.php
│   │   ├── SettlementService.php
│   │   ├── CommissionService.php
│   │   └── DisputeService.php
│   └── Providers/
├── database/
│   ├── migrations/             # 18 schema migrations
│   ├── seeders/                # RBAC + demo data
│   └── factories/              # Model factories for testing/seed data
├── resources/
│   └── views/
│       ├── layouts/            # Shared layout & navigation
│       ├── components/         # card, status-badge, nav-link, form/input
│       ├── dashboard/          # Dashboard & charts
│       ├── transactions/       # index, create, edit, show
│       ├── settlements/        # index, create, show
│       ├── agents/             # index, create, show
│       ├── disputes/           # index, create, show
│       └── reports/            # Summary, trends, exports
├── routes/
│   ├── web.php                 # Web UI routes (session auth)
│   └── api.php                 # REST API routes (Sanctum)
├── tests/                      # PHPUnit tests
├── docker/
│   ├── Dockerfile              # PHP 8.4 + Apache image
│   └── 000-default.conf        # Apache vhost
├── docker-compose.yml
└── AGENTS.md                   # AI-agent codebase guide
```

---

## Security & Compliance

- **Role-based access control** with three roles — `admin` (full access), `manager` (operations), `agent` (read-only) — enforced via Spatie permissions.
- **Two authentication surfaces**: session-based login for the web UI and Sanctum personal access tokens for the API.
- **Complete audit trail** — the `audit_logs` table records every business-critical transition with the acting user, before/after values and IP address.
- **Data-integrity guards** — deletion of transactions that belong to an approved settlement batch is blocked; batch creation is idempotent to prevent double-settlement.
- **Secure file handling** — dispute attachments are validated (file type and size limits) and stored on the configured disk.

---

## Performance & Reliability

- **Redis-backed cache and queues** for high-throughput operations such as imports and exports.
- **Pagination with query-string filters** on all list views to keep the UI responsive as data grows.
- **Streamed CSV exports** that never materialize the full dataset in memory.
- **Dockerized, reproducible infrastructure** with a single command for development and deployment parity.

---

## Roadmap

- Queue-based background processing for large imports and settlement reports
- Excel/PDF export formats for settlement statements
- Email notifications for settlement approvals and dispute status changes
- Agent balance ledger with automatic posting on settlement approval
- Scheduled exchange-rate feeds
- Additional role granularity and permission-driven UI visibility

---

## License

This project is licensed under the [MIT License](LICENSE).
