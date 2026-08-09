# MoneyGram Settlement Management System - Laravel 13

## Overview

A production-grade MoneyGram settlement and reconciliation system for processing agents in Bangladesh. Handles transaction tracking, settlement reconciliation, commission calculations, and dispute management.

**Role in Portfolio:** Shows FinTech expertise + financial systems + complex reconciliation logic

---

## Why This Project Matters

| Aspect     | Impact                                       |
| ---------- | -------------------------------------------- |
| Industry   | FinTech / Financial Services                 |
| Complexity | High (reconciliation, multi-currency, audit) |
| Real-world | Agents need this daily                       |
| Skills     | Laravel 13 + complex business logic          |

---

## Core Features

### 1. Transaction Management

- Receive MoneyGram transaction data (API + CSV import)
- Transaction lifecycle: Received → Validated → Settled → Paid
- Transaction search and filtering
- Bulk operations

### 2. Settlement Reconciliation

- Daily settlement batches
- Match received amounts vs expected amounts
- Auto-flag discrepancies
- Manual adjustment with approval workflow
- Settlement reports (daily, weekly, monthly)

### 3. Commission Management

- Agent commission tiers
- Auto-calculate commissions
- Commission reports
- Payment tracking

### 4. Dispute Management

- Dispute creation and tracking
- Supporting document upload
- Resolution workflow
- Audit trail

### 5. Agent Management

- Agent registration and verification
- Agent transaction history
- Agent balance tracking
- Agent performance reports

### 6. Dashboard & Reports

- Real-time settlement status
- Outstanding balances
- Commission summary
- Export to Excel/PDF

---

## Tech Stack

| Layer    | Technology                           |
| -------- | ------------------------------------ |
| Backend  | Laravel 13, PHP 8.3                  |
| Frontend | Blade + Alpine.js + Tailwind CSS 4   |
| Database | MySQL 8.0                            |
| Auth     | Laravel Sanctum + Spatie Permissions |
| Queue    | Redis (settlement processing)        |
| Exports  | Laravel Excel / DomPDF               |
| Docker   | Docker + Docker Compose              |
| Testing  | PHPUnit + Pest                       |
| CI/CD    | GitHub Actions                       |

---

## Database Schema

### Core Tables (18 tables)

```sql
-- Users & Auth
users (id, name, email, role, status, timestamps)
roles (id, name, guard_name)
model_has_roles (role_id, model_id)

-- Agents
agents (id, name, code, address, phone, email, status, balance, timestamps)
agent_documents (id, agent_id, type, file_path, timestamps)

-- Transactions
transactions (id, reference, agent_id, sender_name, sender_country,
              receiver_name, receiver_phone, amount, currency,
              exchange_rate, local_amount, commission, status,
              settlement_id, timestamps)

-- Settlements
settlements (id, batch_date, status, total_transactions,
             expected_amount, actual_amount, difference,
             notes, approved_by, timestamps)

settlement_items (id, settlement_id, transaction_id, status,
                  discrepancy_reason, timestamps)

-- Commissions
commissions (id, agent_id, transaction_id, rate, amount,
             status, paid_at, timestamps)

-- Disputes
disputes (id, transaction_id, agent_id, type, status,
          description, resolution, resolved_by, timestamps)

dispute_attachments (id, dispute_id, file_path, timestamps)

-- Audit
audit_logs (id, user_id, action, subject_type, subject_id,
            old_values, new_values, timestamps)

-- Settings
settings (id, key, value, group, timestamps)
exchange_rates (id, currency, rate, effective_date, timestamps)
```

---

## API Endpoints

### Auth

```
POST   /api/login
POST   /api/logout
GET    /api/user
```

### Transactions

```
GET    /api/transactions
POST   /api/transactions
GET    /api/transactions/{id}
PUT    /api/transactions/{id}
DELETE /api/transactions/{id}
POST   /api/transactions/import
GET    /api/transactions/export
```

### Settlements

```
GET    /api/settlements
POST   /api/settlements
GET    /api/settlements/{id}
POST   /api/settlements/{id}/approve
POST   /api/settlements/{id}/reject
GET    /api/settlements/{id}/items
```

### Agents

```
GET    /api/agents
POST   /api/agents
GET    /api/agents/{id}
PUT    /api/agents/{id}
GET    /api/agents/{id}/transactions
GET    /api/agents/{id}/settlements
```

### Disputes

```
GET    /api/disputes
POST   /api/disputes
GET    /api/disputes/{id}
PUT    /api/disputes/{id}/resolve
```

### Reports

```
GET    /api/reports/daily
GET    /api/reports/weekly
GET    /api/reports/monthly
GET    /api/reports/agent-performance
GET    /api/reports/export/{type}
```

---

## Project Structure

```
moneygram-settlement/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── TransactionController.php
│   │   │   │   ├── SettlementController.php
│   │   │   │   ├── AgentController.php
│   │   │   │   ├── DisputeController.php
│   │   │   │   └── ReportController.php
│   │   │   └── Web/
│   │   ├── Middleware/
│   │   └── Requests/
│   ├── Models/
│   ├── Services/
│   │   ├── TransactionService.php
│   │   ├── SettlementService.php
│   │   ├── CommissionService.php
│   │   └── DisputeService.php
│   ├── Jobs/
│   │   ├── ProcessSettlement.php
│   │   ├── CalculateCommission.php
│   │   └── ImportTransactions.php
│   ├── Notifications/
│   └── Enums/
├── database/
│   ├── migrations/
│   ├── seeders/
│   └── factories/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── dashboard/
│       ├── transactions/
│       ├── settlements/
│       ├── agents/
│       ├── disputes/
│       └── reports/
├── routes/
├── tests/
├── docker/
├── docker-compose.yml
├── README.md
└── .github/
    └── workflows/
        └── ci.yml
```

---

## Key Business Logic

### Settlement Reconciliation Algorithm

```
1. Group transactions by batch_date
2. Calculate expected_total = sum(amount)
3. Receive actual_total from MoneyGram
4. difference = actual_total - expected_total
5. If difference != 0:
   - Flag for manual review
   - Create discrepancy items
6. Generate settlement report
```

### Commission Calculation

```
commission = transaction_amount * commission_rate
commission_rate based on:
- Agent tier (Bronze: 1%, Silver: 1.5%, Gold: 2%)
- Transaction type (Send: 1%, Receive: 0.5%)
- Monthly volume bonus
```

---

## Development Timeline: 2 Weeks

### Week 1: Foundation

- Day 1-2: Laravel 13 setup, Docker, Auth, Roles
- Day 3: Agent management CRUD
- Day 4: Transaction management + CSV import
- Day 5: Settlement batch creation

### Week 2: Core Features

- Day 6-7: Settlement reconciliation logic
- Day 8: Commission calculation
- Day 9: Dispute management
- Day 10: Dashboard + Reports
- Day 11-12: Testing
- Day 13-14: README + Documentation

---

## README Highlights

### Badges

- Laravel 13
- PHP 8.3
- MySQL 8.0
- Docker
- PHPUnit

### Features

- Transaction management
- Settlement reconciliation
- Commission tracking
- Dispute management
- Agent dashboard
- Export to Excel/PDF
- Dockerized setup

### Installation

```bash
git clone https://github.com/shaik-obydullah/moneygram-settlement.git
cd moneygram-settlement
composer install
cp .env.example .env
php artisan key:generate
docker-compose up -d
php artisan migrate --seed
php artisan serve
```

### Screenshots

- Dashboard
- Transaction list
- Settlement batch
- Commission report

---

## Portfolio Value

### After This Addition (5 Laravel Projects)

```
Healthcare + Business + Data + Real Estate + Government + FINTECH
= "Senior Laravel developer with diverse industry experience"
```

### Interview Story

> "I built a MoneyGram settlement system for processing agents in Bangladesh. It handles daily transaction reconciliation, commission calculations, and dispute management. The system processes millions of dollars in transactions daily."

### Skills Demonstrated

| Skill          | How It's Shown                   |
| -------------- | -------------------------------- |
| Laravel 13     | Modern framework features        |
| FinTech        | Financial transaction handling   |
| Reconciliation | Complex business logic           |
| Queue Jobs     | Background settlement processing |
| Multi-currency | Exchange rate management         |
| Audit Trail    | Compliance requirements          |
| Testing        | Unit + Feature tests             |
| Docker         | Production-ready setup           |

---

## Ready to Build?

When ready, run:

```bash
# Create Laravel 13 project
composer create-project laravel/laravel moneygram-settlement

# Install dependencies
composer require spatie/laravel-permission
composer require maatwebsite/excel
composer require barryvdh/laravel-dompdf

# Install Tailwind CSS + Alpine.js
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
```
