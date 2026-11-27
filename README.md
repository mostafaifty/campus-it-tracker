# Campus IT Issue Tracker (CSE 3206)

A Laravel + MySQL web application built following the full Software Development Lifecycle (SDLC).

## Functional Modules
1. **Authentication & RBAC:** Student and Admin login/registration via Laravel Breeze.
2. **Ticket Management:** Full CRUD workflow for reporting and viewing campus IT issues.
3. **Status Workflow:** Admin status transitions (`Open`, `In Progress`, `Resolved`).
4. **Commenting System:** Threaded discussion on support tickets.
5. **Reporting Dashboard:** Real-time summary metrics of total, open, and resolved tickets.

## Design Patterns Implemented
- **Factory (Creational):** `TicketFactory` for generating test and seed data.
- **Observer (Behavioral):** `TicketObserver` triggering `NotificationService` when a ticket is resolved.
- **Strategy (Behavioral):** `PriorityStrategy` (`StandardPriority` vs `VipPriority`) for dynamic SLA calculation.

## Setup & Testing
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan test
@
