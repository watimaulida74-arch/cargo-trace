# CargoTrace - System Architecture & Engineering Guide

## 1. Architectural Layers (Slide 15 Compliance)

To ensure enterprise-grade testability and maintainability, **CargoTrace strictly separates HTTP delivery from core business logic**:

```mermaid
flowchart TD
    Client["Browser / Postman Client / External Systems"]
    
    subgraph Routing_Middleware ["1. Routing & Security Layer"]
        Routes["Web & API Routes (routes/web.php, routes/api.php)"]
        Sanctum["Laravel Sanctum (Token Auth)"]
        RoleMW["RoleMiddleware (admin, operator, customer)"]
    end

    subgraph Controller_Layer ["2. HTTP Controllers & Requests"]
        ShipmentCtrl["ShipmentController & ApiShipmentController"]
        TrackCtrl["TrackingEventController & ApiTrackingController"]
        ExCtrl["ShipmentExceptionController & ApiExceptionController"]
        DashCtrl["DashboardController (Aggregations)"]
        FormReq["FormRequests (Validation Rules)"]
    end

    subgraph Service_Layer ["3. Business Domain Services"]
        ShipmentSvc["ShipmentService (State Machine & Transactions)"]
        TrackingSvc["TrackingService (Chronological Checkpoints)"]
        EtaSvc["EtaService (Deterministic Delay Engine)"]
        ExceptionSvc["ExceptionService (Incident Escalation)"]
        ExtApiSvc["ExternalApiService (Weather & OSM Geocoding)"]
        AuditSvc["AuditService (Immutable Audit Trail)"]
    end

    subgraph Persistence_Layer ["4. Eloquent ORM & Storage"]
        Models["Models: Shipment, User, Carrier, Location, TrackingEvent..."]
        MySQL_SQLite["Database: MySQL 8+ / SQLite"]
        ExtAPIs["Open-Meteo API & OpenStreetMap Nominatim"]
    end

    Client --> Routes
    Routes --> Sanctum --> RoleMW
    RoleMW --> FormReq --> Controller_Layer
    Controller_Layer --> Service_Layer
    Service_Layer --> Models --> MySQL_SQLite
    ExtApiSvc --> ExtAPIs
```

---

## 2. Shipment Lifecycle State Machine (Slide 6 Compliance)

Status transitions are governed by strict state validation rules in `ShipmentService::isValidTransition()`. Arbitrary manual updates or backward transitions from terminal states are forbidden:

```mermaid
stateDiagram-v2
    [*] --> CREATED: Order Placed / Consignment Drafted
    CREATED --> BOOKED: Carrier Space Reserved
    BOOKED --> PICKED_UP: Cargo Received at Origin Berth
    PICKED_UP --> IN_TRANSIT: Vessel Departed Origin Port
    IN_TRANSIT --> EXCEPTION: Disruption Flagged (Hold / Storm)
    EXCEPTION --> IN_TRANSIT: Disruption Resolved
    IN_TRANSIT --> DELIVERED: Consignee Handover Verified
    
    CREATED --> CANCELLED: Pre-departure Cancellation
    BOOKED --> CANCELLED: Pre-departure Cancellation
    
    DELIVERED --> [*]: Terminal State (Immutable)
    CANCELLED --> [*]: Terminal State (Immutable)
```

---

## 3. Deterministic Delay Calculation Engine (Slide 8 Compliance)

Rather than unpredictable black-box heuristics, CargoTrace employs an **explainable, deterministic mathematical model**:

1. Let $T_{\text{expected}}$ be the contractual arrival timestamp.
2. Let $T_{\text{estimated}}$ be the updated carrier transit prediction.
3. If $T_{\text{estimated}} \le T_{\text{expected}}$:
   $$\text{Delay} = 0 \text{ hours}, \quad \text{Severity} = \text{NONE}$$
4. If $T_{\text{estimated}} > T_{\text{expected}}$:
   $$\Delta T = \frac{T_{\text{estimated}} - T_{\text{expected}}}{3600 \text{ seconds}}$$
   $$\text{is\_delayed} = \text{true}$$

### Configurable Threshold Matrix:
| Delay Range | Default Severity | Group A (12h) | Group B (18h) | Group C (24h) |
|---|---|---|---|---|
| $0 \le \Delta T \le 6\text{h}$ | **LOW** | LOW | LOW | LOW |
| $6\text{h} < \Delta T \le \text{Threshold}$ | **MEDIUM** | MEDIUM ($\le 12\text{h}$) | MEDIUM ($\le 18\text{h}$) | MEDIUM ($\le 24\text{h}$) |
| $\Delta T > \text{Threshold}$ | **HIGH** | HIGH ($> 12\text{h}$) | HIGH ($> 18\text{h}$) | HIGH ($> 24\text{h}$) |

---

## 4. External Resilience & Fault Tolerance (Slide 9 Compliance)

`ExternalApiService` interfaces with:
- **Open-Meteo Maritime Forecast API**
- **OpenStreetMap Nominatim Geocoding API**

Key engineering safeguards:
- **Configurable HTTP Timeouts** (default 5.0 seconds).
- **Automated exponential backoff retries** (`retry(2, 200)`).
- **Graceful degradation**: In air-gapped, offline, or rate-limited environments, cached/offline simulated data is served smoothly without crashing user flows or leaking stack traces.
