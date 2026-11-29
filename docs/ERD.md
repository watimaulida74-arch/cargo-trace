# CargoTrace - Entity-Relationship Diagram & Data Dictionary

## 1. Entity-Relationship Diagram (Mermaid)

```mermaid
erDiagram
    USERS ||--o{ SHIPMENTS : "places/owns (customer_id)"
    USERS ||--o{ TRACKING_EVENTS : "records (created_by)"
    USERS ||--o{ SHIPMENT_EXCEPTIONS : "reports (reported_by)"
    USERS ||--o{ NOTIFICATIONS : "receives"
    USERS ||--o{ AUDIT_LOGS : "triggers"

    CARRIERS ||--o{ SHIPMENTS : "operates/transports"

    LOCATIONS ||--o{ SHIPMENTS : "origin (origin_id)"
    LOCATIONS ||--o{ SHIPMENTS : "destination (destination_id)"
    LOCATIONS ||--o{ SHIPMENTS : "current_location"
    LOCATIONS ||--o{ TRACKING_EVENTS : "checkpoint location"

    SHIPMENTS ||--o{ SHIPMENT_ITEMS : "contains (1 to many)"
    SHIPMENTS ||--o{ TRACKING_EVENTS : "accumulates history"
    SHIPMENTS ||--o{ SHIPMENT_EXCEPTIONS : "encounters disruptions"
    SHIPMENTS ||--o{ NOTIFICATIONS : "generates alerts"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin, operator, customer"
        string company_name
        string phone
        timestamps created_at
    }

    LOCATIONS {
        bigint id PK
        string code UK "e.g. IDTPP, NLRTM"
        string name
        enum type "PORT, AIRPORT, WAREHOUSE, HUB, CUSTOMS"
        string city
        string country
        decimal latitude
        decimal longitude
        string timezone
    }

    CARRIERS {
        bigint id PK
        string code UK "e.g. MAEU, EVER"
        string name
        enum service_type "SEA_FREIGHT, AIR_FREIGHT, ROAD, MULTIMODAL"
        string contact_email
        string contact_phone
        enum status "ACTIVE, SUSPENDED"
    }

    SHIPMENTS {
        bigint id PK
        string shipment_number UK "e.g. CT-2024-8891"
        bigint customer_id FK
        bigint carrier_id FK
        bigint origin_id FK
        bigint destination_id FK
        string cargo_type
        decimal total_weight_kg
        decimal total_volume_cbm
        datetime expected_departure
        datetime expected_arrival
        datetime estimated_arrival
        enum current_status "CREATED, BOOKED, PICKED_UP, IN_TRANSIT, DELIVERED, EXCEPTION, CANCELLED"
        boolean is_delayed
        decimal delay_hours
        enum delay_severity "NONE, LOW, MEDIUM, HIGH"
        bigint current_location_id FK
        text special_instructions
        datetime deleted_at "Soft Deletes"
    }

    SHIPMENT_ITEMS {
        bigint id PK
        bigint shipment_id FK
        string item_name
        integer quantity
        decimal weight_kg
        string dimensions
        string cargo_category
        string hs_code
    }

    TRACKING_EVENTS {
        bigint id PK
        bigint shipment_id FK
        string status
        string event_type "STATUS_UPDATE, CHECKPOINT, DEPARTURE, ARRIVAL"
        bigint location_id FK
        string location_name
        decimal latitude
        decimal longitude
        text notes
        boolean is_exception
        bigint created_by FK
        datetime event_time
    }

    SHIPMENT_EXCEPTIONS {
        bigint id PK
        bigint shipment_id FK
        enum exception_type "CUSTOMS_HOLD, WEATHER_DELAY, PORT_CONGESTION, DAMAGED, MISROUTED, DOCUMENTATION_ISSUE"
        enum severity "LOW, MEDIUM, HIGH, CRITICAL"
        enum status "OPEN, INVESTIGATING, RESOLVED"
        text description
        bigint reported_by FK
        bigint resolved_by FK
        datetime detected_at
        datetime resolved_at
        text resolution_notes
    }

    NOTIFICATIONS {
        bigint id PK
        bigint user_id FK
        string title
        text message
        enum type "INFO, DELAY_ALERT, EXCEPTION_ALERT, DELIVERY_UPDATE"
        bigint shipment_id FK
        timestamp read_at
        json metadata
    }

    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action "SHIPMENT_CREATED, STATUS_TRANSITION, EXCEPTION_RAISED"
        string entity_type
        bigint entity_id
        json old_values
        json new_values
        string ip_address
        string user_agent
        timestamp created_at
    }
```

## 2. Cardinality & Design Decisions Explained

1. **`users` &rarr; `shipments` (One-to-Many `1:N`)**
   - Each customer user can book multiple independent shipments over time.
   - Each shipment strictly belongs to one primary paying customer (`customer_id`).
   - Ensures rigorous multi-tenant data isolation: `where('customer_id', $user->id)`.

2. **`shipments` &rarr; `tracking_events` (One-to-Many `1:N`)**
   - In accordance with Slide 7, tracking events are **historical and non-destructive**.
   - Recording a new waypoint event **does not overwrite past history**; instead, a new record is appended and linked to the shipment.
   - The shipment's `current_location_id` and `current_status` are denormalized pointers updated atomically in transactions.

3. **`shipments` &rarr; `shipment_exceptions` (One-to-Many `1:N`)**
   - A complex international maritime consignment can encounter multiple isolated disruptions during its journey (e.g., first a documentation issue in Singapore, and later a customs hold in Rotterdam).
   - Each exception maintains its own audit trail, reporter, resolver, and lifecycle status (`OPEN` &rarr; `INVESTIGATING` &rarr; `RESOLVED`).

4. **`locations` &rarr; `shipments` (Multiple Foreign Keys `origin_id`, `destination_id`, `current_location_id`)**
   - Eliminates redundant string-based addresses and normalizes spatial coordinates.
   - Coordinates (`latitude`, `longitude`) are indexed and consumed directly by the Leaflet.js mapping engine and the Open-Meteo weather API.
