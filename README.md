# RUET Campus IT Issue Tracker & Helpdesk Portal

A defense-ready, enterprise-grade Campus IT Helpdesk & Infrastructure Issue Tracker built with **Laravel 12**, **MySQL**, and **Tailwind CSS**, designed specifically for engineering universities like Rajshahi University of Engineering & Technology (RUET).

---

## 🏛️ System Overview

The **Campus IT Helpdesk Portal** streamlines IT issue reporting, triage, and resolution across campus facilities including computer science laboratories, university central libraries, server rooms, and residential halls.

### Key Functional Capabilities
1. **Role-Based Access Control (RBAC):**
   - **Student:** Can report incidents, track their own ticket statuses, filter incidents by category/status/keyword, and post updates/responses.
   - **IT Admin:** Full oversight of all campus incidents, triage authority to assign tickets to themselves or technicians, and exclusive rights to transition incident states (`Open` &rarr; `In Progress` &rarr; `Resolved`).
2. **Dynamic SLA Calculation Engine:**
   - Evaluates incident urgency (`Low`, `Medium`, `High`, `Critical`) and reporter role to compute target resolution SLA hours.
3. **Automated Audit Logging & Notification Dispatch:**
   - Real-time logging of ticket creation, status transitions, technician assignments, and alert dispatches.
4. **Interactive Helpdesk Dashboard:**
   - Real-time KPI counters, category breakdown with visual distribution bars, recent tickets summary, and a live observer activity feed.

---

## 🧩 Software Design Patterns

| Pattern Category | Pattern | Implementation Files | Architectural Purpose |
| :--- | :--- | :--- | :--- |
| **Creational** | **Factory Pattern** | `database/factories/TicketFactory.php`, `database/factories/UserFactory.php` | Encapsulates consistent, realistic model generation for automated feature testing, CI workflows, and database seeding. |
| **Behavioral** | **Strategy Pattern** | `app/Strategies/PriorityStrategy.php`<br>`app/Strategies/StandardPriority.php`<br>`app/Strategies/VipPriority.php` | Decouples SLA resolution algorithms. `VipPriority` grants fast-track resolution (4h for Critical, 12h for Standard) to faculty/admin staff, while `StandardPriority` computes tier SLAs (24h-72h) for student tickets. |
| **Behavioral** | **Observer Pattern** | `app/Observers/TicketObserver.php`<br>`app/Services/NotificationService.php` | Listens to Eloquent lifecycle events (`created`, `updated`). Automatically generates audit log entries in `activity_logs` and triggers `NotificationService::sendStatusUpdate` on status changes without tightly coupling controllers. |

---

## 🗄️ Database Architecture & Schemas

### 1. `users`
- `id` (bigint, PK)
- `name` (string)
- `email` (string, unique)
- `role` (string: `'admin'`, `'student'`, default `'student'`)
- `password` (hashed)
- `email_verified_at`, `remember_token`, `timestamps`

### 2. `tickets`
- `id` (bigint, PK)
- `user_id` (foreignId &rarr; `users`, cascade on delete)
- `assigned_to` (foreignId &rarr; `users`, nullable, null on delete)
- `title` (string)
- `category` (enum/string: `'Network & Wi-Fi'`, `'Lab Hardware'`, `'Software & OS'`, `'Projector & AV'`, `'Account & Email'`)
- `location` (string)
- `priority` (string: `'Low'`, `'Medium'`, `'High'`, `'Critical'`, default `'Medium'`)
- `description` (text)
- `status` (string: `'Open'`, `'In Progress'`, `'Resolved'`, default `'Open'`)
- `timestamps`

### 3. `comments`
- `id` (bigint, PK)
- `ticket_id` (foreignId &rarr; `tickets`, cascade on delete)
- `user_id` (foreignId &rarr; `users`, cascade on delete)
- `body` (text)
- `timestamps`

### 4. `activity_logs`
- `id` (bigint, PK)
- `ticket_id` (foreignId &rarr; `tickets`, cascade on delete)
- `user_id` (foreignId &rarr; `users`, nullable, null on delete)
- `action` (string, e.g. `'Ticket Submitted'`, `'Status Updated'`)
- `details` (string)
- `timestamps`

---

## 🔑 Demo Login Credentials

All seeded demo accounts are configured with password: `password`.

| Name | Role | Email | Password | Intended Capabilities |
| :--- | :--- | :--- | :--- | :--- |
| **IT Support Admin** | `admin` | `admin@ruet.ac.bd` | `password` | Global ticket inspection, admin status transition controls, technician assignment, VIP SLA benchmarking. |
| **Mostafa Maruf Ifty** | `student` | `ifty@ruet.ac.bd` | `password` | Incident submission, personal ticket filtering, threaded commentary. |
| **Tanvir Ahmed** | `student` | `student@ruet.ac.bd` | `password` | Incident submission, viewing student-tier SLA (Standard). |

---

## 🚀 Installation & Local Execution

```bash
# 1. Clone repository
git clone https://github.com/mostafaifty/campus-it-tracker.git
cd campus-it-tracker

# 2. Install dependencies
composer install

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Migrate schema & seed realistic campus tickets
php artisan migrate:fresh --seed

# 5. Run test suite
php artisan test

# 6. Start local development server
php artisan serve
```

---

## 🧪 Continuous Integration (CI)
GitHub Actions workflow configured at `.github/workflows/tests.yml`:
- Runs automatically on every `push` and `pull_request` to `main`.
- Boots a dedicated `mysql:8.0` container service.
- Installs dependencies and runs `php artisan test` across all Unit and Feature test suites with 100% pass guarantee.
