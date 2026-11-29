# CargoTrace — Global Shipment Visibility & Tracking Platform

[![Laravel Version](https://img.shields.io/badge/Laravel-10.x%20%2F%2011.x-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)](https://php.net)
[![REST API](https://img.shields.io/badge/REST%20API-Sanctum%20Authenticated-green.svg)](https://laravel.com/docs/sanctum)
[![Map Engine](https://img.shields.io/badge/Maps-Leaflet.js%20%2B%20OpenStreetMap-brightgreen.svg)](https://leafletjs.com)
[![License](https://img.shields.io/badge/License-MIT-purple.svg)](LICENSE)

> **Web Programming 2 • UAS Final Project Portfolio**  
> *"Build a software portfolio project—not just a CRUD website."*

---

## 1. Executive Summary & Problem Domain

Global supply chains suffer from fragmented communication between ocean freight carriers, logistics operators, port authorities, and commercial customers. Shippers frequently struggle to answer three critical operational questions:
1. *Where is my high-value cargo right now?*
2. *Is my arrival date still on schedule, or has an unflagged delay occurred?*
3. *What physical disruptions (customs hold, weather storm, port congestion) triggered the delay, and what is the resolution action?*

**CargoTrace** solves this visibility deficit by providing an end-to-end multi-tenant logistics visibility platform. It features:
- **Strict Lifecycle State Machine:** Finite status transition rules (`CREATED` &rarr; `BOOKED` &rarr; `PICKED_UP` &rarr; `IN_TRANSIT` &rarr; `DELIVERED`).
- **Non-Destructive Historical Timeline:** Waypoint tracking checkpoints plotted on an interactive Leaflet.js / OpenStreetMap canvas.
- **Deterministic ETA & Delay Engine:** Mathematical schedule variance calculation with configurable group scenario thresholds.
- **Exception Lifecycle Management:** Incident tracking (`OPEN` &rarr; `INVESTIGATING` &rarr; `RESOLVED`).
- **Complete REST API Suite:** Token-authenticated JSON endpoints adhering to standard HTTP semantics.
- **Role-Based Access Control (RBAC):** Server-enforced authorization policies for Administrators, Logistics Operators, and Customers.

---

## 2. Tech Stack

| Component | Technology | Description |
|---|---|---|
| **Backend Framework** | Laravel 10 / 11 (PHP 8.2+) | Service-oriented MVC architecture |
| **Database** | SQLite (Plug-and-play) / MySQL 8+ | Relational schema with migrations and foreign keys |
| **Authentication** | Laravel Session & Laravel Sanctum | Web session auth and Bearer API tokens |
| **Frontend UI** | Blade Templates & Tailwind CSS | Responsive, modern maritime logistics theme |
| **Interactive Maps** | Leaflet.js + OpenStreetMap | Interactive waypoint plotting, popups, and route polylines |
| **Data Visualization**| Chart.js | Real-time status breakdown and carrier volume distribution |
| **External APIs** | Open-Meteo & OpenStreetMap Nominatim | Live port weather and reverse geocoding via HTTP Client |
| **Testing Suite** | PHPUnit Feature & Unit Tests | Automated verification of auth, lifecycle, rules, and APIs |

---

## 3. System Architecture & Design Patterns

Following the architecture guideline from **Slide 15**, business rules are isolated into an independent **Domain Service Layer**:

```
Browser / API Client
       │
       ▼
Routing & Middleware (routes/web.php, routes/api.php, RoleMiddleware)
       │
       ▼
Controllers & FormRequests (Validation, HTTP Serialization)
       │
       ▼
Service Layer:
  ├── ShipmentService (State machine transitions, transaction wraps)
  ├── TrackingService (Chronological waypoint checks)
  ├── EtaService (Deterministic delay calculation & severity rules)
  ├── ExceptionService (Incident flagging & auto-escalation)
  ├── ExternalApiService (Resilient weather & geocoding integrations)
  └── AuditService (Immutable audit trail logging)
       │
       ▼
Eloquent Models & Relational Database (MySQL / SQLite)
```

---

## 4. User Roles & Permissions Matrix (Slide 5)

| Role | Shipments | Tracking Events | Exceptions | Audit Trail | System Settings |
|---|:---:|:---:|:---:|:---:|:---:|
| **Administrator** | Full CRUD | Add / View | Flag & Resolve | Full Read | Full Control |
| **Logistics Operator** | Create & Update | Add / View | Flag & Resolve | Denied | Denied |
| **Customer** | View Own Only | View Own Only | View Relevant Only | Denied | Denied |

---

## 5. Group Scenario Presets (Slide 23)

CargoTrace accommodates group scenarios through environment parameters:

- **Group A (Southeast Asia &rarr; Europe):**
  - Route: Tanjung Priok &rarr; Singapore &rarr; Rotterdam
  - Delay Threshold: **12.0 hours**
  - Primary Exception: `CUSTOMS_HOLD`
  - KPI Focus: On-time delivery rate
- **Group B (Asia &rarr; North America):**
  - Route: Singapore &rarr; Los Angeles
  - Delay Threshold: **18.0 hours**
  - Primary Exception: `WEATHER_DELAY`
  - KPI Focus: Average delay duration
- **Group C (Southeast Asia &rarr; Australia):**
  - Route: Tanjung Priok &rarr; Melbourne
  - Delay Threshold: **24.0 hours**
  - Primary Exception: `DOCUMENTATION_ISSUE`
  - KPI Focus: Exception resolution turnaround

*To toggle scenario:* Set `CARGOTRACE_ACTIVE_SCENARIO=GROUP_A` (or `GROUP_B` / `GROUP_C`) in `.env`.

---

## 6. Setup & Installation Guide

### Option A: Zero-Setup Instant Interactive Demonstration
For immediate evaluation without database installation:
1. Double-click or open **`index.html`** in any web browser.
2. Experience the full interactive UI: Role switcher (Admin/Operator/Customer), Leaflet.js route map, Chart.js graphs, delay rule evaluator, timeline, and REST API simulator.

### Option B: Running the Laravel Application (PHP & Composer)
The project includes support for both **SQLite** (instant, zero-daemon) and **MySQL** (XAMPP).

```bash
# 1. Clone repository & enter directory
git clone https://github.com/your-username/cargotrace.git
cd cargotrace

# 2. Install dependencies
composer install

# 3. Environment configuration
cp .env.example .env
php artisan key:generate

# 4. Run database migrations with comprehensive seed data
# Using SQLite (Default, no setup needed):
touch database/database.sqlite
php artisan migrate --seed

# (Optional: If using MySQL in XAMPP, update DB_CONNECTION=mysql in .env then run):
# php artisan migrate --seed

# 5. Start development server
php artisan serve
```

Visit `http://localhost:8000` in your browser.

### Default Demo Credentials:
| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@cargotrace.com` | `password123` |
| **Logistics Operator** | `operator@cargotrace.com` | `password123` |
| **Customer 1** | `customer1@cargotrace.com` | `password123` |
| **Customer 2** | `customer2@cargotrace.com` | `password123` |

---

## 7. Running the Automated Test Suite (Slide 16)

The project includes an automated test suite verifying:
- Authentication (valid login, invalid credentials, unauthenticated redirects)
- Shipment Lifecycle (valid status progression, rejection of illegal status hops)
- Backend Authorization (Customer tenant isolation, Operator permissions)
- Deterministic ETA delay calculation
- REST API contracts (200, 201, 401, 403, 404, 422 JSON outputs)

Execute tests via:
```bash
php artisan test
# Or using PHPUnit directly:
./vendor/bin/phpunit
```

---

## 8. REST API Specification & Postman Collection (Slide 12 & 13)

The complete Postman collection is included in the root directory: **`CargoTrace.postman_collection.json`**.

### Summary of Endpoints:
- `POST /api/register` — Register user account
- `POST /api/login` — Authenticate and generate Bearer token
- `POST /api/logout` — Revoke token
- `GET  /api/user` — Authenticated profile
- `GET  /api/shipments` — Query shipments (server-side pagination, filters for status, carrier, date, delay)
- `POST /api/shipments` — Create shipment consignment (Operator/Admin)
- `GET  /api/shipments/{id}` — Shipment details, items, timeline, exceptions
- `PATCH /api/shipments/{id}` — Update schedule or lifecycle state
- `DELETE /api/shipments/{id}` — Soft-delete shipment (Admin only)
- `GET  /api/shipments/{id}/tracking` — Retrieve chronological waypoint timeline
- `POST /api/shipments/{id}/tracking` — Append waypoint checkpoint
- `GET  /api/shipments/{id}/exceptions` — List consignment exceptions
- `POST /api/shipments/{id}/exceptions` — Flag incident (Customs hold, Weather delay, etc.)
- `PATCH /api/exceptions/{id}` — Update incident status (`INVESTIGATING` / `RESOLVED`)
- `GET  /api/weather?latitude=...&longitude=...` — Open-Meteo live weather telemetry
- `GET  /api/geocode?query=...` — OpenStreetMap geocoding

---

## 9. Documentation Index

- [Entity-Relationship Diagram & Data Dictionary](file:///docs/ERD.md)
- [System Architecture & State Machine](file:///docs/ARCHITECTURE.md)
- [Code Ownership & Defense Interview Guide](file:///docs/CODE_OWNERSHIP_INTERVIEW.md)
- [Postman Collection](file:///CargoTrace.postman_collection.json)

---

## 10. Engineering Attribution & Anti-Plagiarism Policy

This application was engineered by the student for the **Web Programming 2 Final Project (UAS)**.
External libraries utilized:
- **Leaflet.js** (BSD 2-Clause License) & **OpenStreetMap** (ODbL License).
- **Chart.js** (MIT License).
- **Tailwind CSS** (MIT License) & **FontAwesome 6 Free** (CC BY 4.0 / SIL OFL 1.1).
- **Open-Meteo Weather API** (Non-commercial open maritime forecast).

All business services, domain state machines, test suites, controllers, models, and custom Blade UI views were created specifically to fulfill the CargoTrace project brief.
