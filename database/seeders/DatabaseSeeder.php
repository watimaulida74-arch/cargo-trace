<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users (Admin, Logistics Operator, Customers)
        $adminId = DB::table('users')->insertGetId([
            'name' => 'Chief Operations Admin',
            'email' => 'admin@cargotrace.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'company_name' => 'CargoTrace HQ Global',
            'phone' => '+62-21-5550199',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $operatorId = DB::table('users')->insertGetId([
            'name' => 'Budi Santoso (Logistics Dispatcher)',
            'email' => 'operator@cargotrace.com',
            'password' => Hash::make('password123'),
            'role' => 'operator',
            'company_name' => 'CargoTrace Operations Hub',
            'phone' => '+62-812-98765432',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $customer1Id = DB::table('users')->insertGetId([
            'name' => 'PT Nusantara Tech Logistics',
            'email' => 'customer1@cargotrace.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'company_name' => 'PT Nusantara Tech Indonesia',
            'phone' => '+62-811-12345678',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $customer2Id = DB::table('users')->insertGetId([
            'name' => 'Global Asia Retail Ltd',
            'email' => 'customer2@cargotrace.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'company_name' => 'Global Asia Retail Pte Ltd',
            'phone' => '+65-6789-0123',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Locations (Real global ports & hubs with actual coordinates for Leaflet.js)
        $locPriok = DB::table('locations')->insertGetId([
            'code' => 'IDTPP',
            'name' => 'Port of Tanjung Priok',
            'type' => 'PORT',
            'address' => 'Jl. Pasoso No.1, Tanjung Priok',
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'latitude' => -6.103814,
            'longitude' => 106.883713,
            'timezone' => 'Asia/Jakarta',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $locSingapore = DB::table('locations')->insertGetId([
            'code' => 'SGSIN',
            'name' => 'Port of Singapore',
            'type' => 'PORT',
            'address' => '7B Keppel Rd, Tanjong Pagar Terminal',
            'city' => 'Singapore',
            'country' => 'Singapore',
            'latitude' => 1.264400,
            'longitude' => 103.822000,
            'timezone' => 'Asia/Singapore',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $locRotterdam = DB::table('locations')->insertGetId([
            'code' => 'NLRTM',
            'name' => 'Port of Rotterdam',
            'type' => 'PORT',
            'address' => 'Wilhelminakade 902, 3072 AP',
            'city' => 'Rotterdam',
            'country' => 'Netherlands',
            'latitude' => 51.954600,
            'longitude' => 4.145800,
            'timezone' => 'Europe/Amsterdam',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $locLA = DB::table('locations')->insertGetId([
            'code' => 'USLAX',
            'name' => 'Port of Los Angeles',
            'type' => 'PORT',
            'address' => '425 S. Palos Verdes St.',
            'city' => 'San Pedro / Los Angeles',
            'country' => 'United States',
            'latitude' => 33.743180,
            'longitude' => -118.267300,
            'timezone' => 'America/Los_Angeles',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $locMelbourne = DB::table('locations')->insertGetId([
            'code' => 'AUMEL',
            'name' => 'Port of Melbourne',
            'type' => 'PORT',
            'address' => 'Swanson Dock West',
            'city' => 'Melbourne',
            'country' => 'Australia',
            'latitude' => -37.828300,
            'longitude' => 144.918900,
            'timezone' => 'Australia/Melbourne',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $locHamburg = DB::table('locations')->insertGetId([
            'code' => 'DEHAM',
            'name' => 'Port of Hamburg',
            'type' => 'PORT',
            'address' => 'Am Sandtorkai 68',
            'city' => 'Hamburg',
            'country' => 'Germany',
            'latitude' => 53.532400,
            'longitude' => 9.967800,
            'timezone' => 'Europe/Berlin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $locShanghai = DB::table('locations')->insertGetId([
            'code' => 'CNSHA',
            'name' => 'Port of Shanghai (Yangshan)',
            'type' => 'PORT',
            'address' => 'Yangshan Deep-Water Port',
            'city' => 'Shanghai',
            'country' => 'China',
            'latitude' => 30.627600,
            'longitude' => 122.062500,
            'timezone' => 'Asia/Shanghai',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 3. Carriers
        $carrierMaersk = DB::table('carriers')->insertGetId([
            'code' => 'MAEU',
            'name' => 'Maersk Line Global',
            'service_type' => 'SEA_FREIGHT',
            'contact_email' => 'dispatch@maersk.com',
            'contact_phone' => '+45-3363-3363',
            'tracking_portal_url' => 'https://www.maersk.com/tracking',
            'status' => 'ACTIVE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $carrierMSC = DB::table('carriers')->insertGetId([
            'code' => 'MSCU',
            'name' => 'MSC Mediterranean Shipping',
            'service_type' => 'SEA_FREIGHT',
            'contact_email' => 'operations@msc.com',
            'contact_phone' => '+41-22-703-8888',
            'tracking_portal_url' => 'https://www.msc.com/track-a-shipment',
            'status' => 'ACTIVE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $carrierEvergreen = DB::table('carriers')->insertGetId([
            'code' => 'EVER',
            'name' => 'Evergreen Marine Corp',
            'service_type' => 'SEA_FREIGHT',
            'contact_email' => 'support@evergreen-marine.com',
            'contact_phone' => '+886-2-2501-1111',
            'tracking_portal_url' => 'https://www.shipmentlink.com',
            'status' => 'ACTIVE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $carrierDHL = DB::table('carriers')->insertGetId([
            'code' => 'DHLG',
            'name' => 'DHL Global Forwarding',
            'service_type' => 'MULTIMODAL',
            'contact_email' => 'freight-track@dhl.com',
            'contact_phone' => '+49-228-1820',
            'tracking_portal_url' => 'https://www.dhl.com/global-en/home/tracking.html',
            'status' => 'ACTIVE',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 4. Shipments (Covering Group A, B, C scenarios from Slide 23!)
        // Shipment 1: Group A Scenario (SE Asia -> Europe, delay 14h > 12h threshold, CUSTOMS_HOLD)
        $shipment1Id = DB::table('shipments')->insertGetId([
            'shipment_number' => 'CT-2024-8891',
            'customer_id' => $customer1Id,
            'carrier_id' => $carrierMaersk,
            'origin_id' => $locPriok,
            'destination_id' => $locRotterdam,
            'cargo_type' => 'High-Precision Electronic Components & Microchips',
            'total_weight_kg' => 14250.00,
            'total_volume_cbm' => 45.80,
            'expected_departure' => Carbon::now()->subDays(10),
            'expected_arrival' => Carbon::now()->addDays(4),
            'estimated_arrival' => Carbon::now()->addDays(4)->addHours(14), // Delayed by 14 hours!
            'current_status' => 'EXCEPTION',
            'is_delayed' => true,
            'delay_hours' => 14.00,
            'delay_severity' => 'MEDIUM', // > 12h threshold
            'current_location_id' => $locRotterdam,
            'special_instructions' => 'Temperature-controlled container (-2°C to 18°C). Priority customs processing required.',
            'created_at' => Carbon::now()->subDays(12),
            'updated_at' => now(),
        ]);

        // Shipment 2: Group B Scenario (Asia -> North America, delay 26h > 18h threshold, WEATHER_DELAY)
        $shipment2Id = DB::table('shipments')->insertGetId([
            'shipment_number' => 'CT-2024-5412',
            'customer_id' => $customer2Id,
            'carrier_id' => $carrierEvergreen,
            'origin_id' => $locSingapore,
            'destination_id' => $locLA,
            'cargo_type' => 'Automotive Lithium-Ion Batteries',
            'total_weight_kg' => 28500.00,
            'total_volume_cbm' => 78.40,
            'expected_departure' => Carbon::now()->subDays(8),
            'expected_arrival' => Carbon::now()->addDays(6),
            'estimated_arrival' => Carbon::now()->addDays(6)->addHours(26), // Delayed 26 hours (> 24h HIGH)
            'current_status' => 'IN_TRANSIT',
            'is_delayed' => true,
            'delay_hours' => 26.00,
            'delay_severity' => 'HIGH',
            'current_location_id' => $locSingapore,
            'special_instructions' => 'Class 9 Dangerous Goods. Avoid heavy turbulence.',
            'created_at' => Carbon::now()->subDays(9),
            'updated_at' => now(),
        ]);

        // Shipment 3: Group C Scenario (SE Asia -> Australia, DOCUMENTATION_ISSUE resolved)
        $shipment3Id = DB::table('shipments')->insertGetId([
            'shipment_number' => 'CT-2024-3190',
            'customer_id' => $customer1Id,
            'carrier_id' => $carrierMSC,
            'origin_id' => $locPriok,
            'destination_id' => $locMelbourne,
            'cargo_type' => 'Eco-friendly Textile & Apparel Export',
            'total_weight_kg' => 9800.00,
            'total_volume_cbm' => 32.00,
            'expected_departure' => Carbon::now()->subDays(5),
            'expected_arrival' => Carbon::now()->addDays(3),
            'estimated_arrival' => Carbon::now()->addDays(3)->addHours(4), // Minor delay 4 hours (<6h LOW)
            'current_status' => 'IN_TRANSIT',
            'is_delayed' => true,
            'delay_hours' => 4.00,
            'delay_severity' => 'LOW',
            'current_location_id' => $locPriok,
            'special_instructions' => 'Fumigation certificate attached. Keep dry.',
            'created_at' => Carbon::now()->subDays(6),
            'updated_at' => now(),
        ]);

        // Shipment 4: Delivered on time (Hamburg -> Singapore)
        $shipment4Id = DB::table('shipments')->insertGetId([
            'shipment_number' => 'CT-2024-1005',
            'customer_id' => $customer2Id,
            'carrier_id' => $carrierDHL,
            'origin_id' => $locHamburg,
            'destination_id' => $locSingapore,
            'cargo_type' => 'Pharmaceutical Vaccines & Medical Diagnostics',
            'total_weight_kg' => 3200.00,
            'total_volume_cbm' => 12.50,
            'expected_departure' => Carbon::now()->subDays(15),
            'expected_arrival' => Carbon::now()->subDays(2),
            'estimated_arrival' => Carbon::now()->subDays(2),
            'current_status' => 'DELIVERED',
            'is_delayed' => false,
            'delay_hours' => 0.00,
            'delay_severity' => 'NONE',
            'current_location_id' => $locSingapore,
            'special_instructions' => 'Cold-chain integrity verified at delivery. Handover to Changi Hub.',
            'created_at' => Carbon::now()->subDays(16),
            'updated_at' => Carbon::now()->subDays(2),
        ]);

        // Shipment 5: Freshly Booked (Jakarta -> Hamburg)
        $shipment5Id = DB::table('shipments')->insertGetId([
            'shipment_number' => 'CT-2024-9902',
            'customer_id' => $customer1Id,
            'carrier_id' => $carrierMaersk,
            'origin_id' => $locPriok,
            'destination_id' => $locHamburg,
            'cargo_type' => 'Specialty Arabica Coffee Beans (Grade 1)',
            'total_weight_kg' => 19500.00,
            'total_volume_cbm' => 54.00,
            'expected_departure' => Carbon::now()->addDays(2),
            'expected_arrival' => Carbon::now()->addDays(24),
            'estimated_arrival' => Carbon::now()->addDays(24),
            'current_status' => 'BOOKED',
            'is_delayed' => false,
            'delay_hours' => 0.00,
            'delay_severity' => 'NONE',
            'current_location_id' => $locPriok,
            'special_instructions' => 'Desiccant bags inside container to prevent moisture sweating.',
            'created_at' => Carbon::now()->subHours(8),
            'updated_at' => now(),
        ]);

        // 5. Shipment Items
        DB::table('shipment_items')->insert([
            [
                'shipment_id' => $shipment1Id,
                'item_name' => 'Arm-based Industrial Controller Boards',
                'quantity' => 240,
                'weight_kg' => 6200.00,
                'dimensions' => '120x80x140 cm (4 Pallets)',
                'cargo_category' => 'Electronics',
                'hs_code' => '8542.31.00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shipment_id' => $shipment1Id,
                'item_name' => 'Optical Fiber Transceivers 100G',
                'quantity' => 500,
                'weight_kg' => 8050.00,
                'dimensions' => '100x100x120 cm (5 Crates)',
                'cargo_category' => 'Telecommunications',
                'hs_code' => '8517.62.00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shipment_id' => $shipment2Id,
                'item_name' => 'Lithium Iron Phosphate (LiFePO4) Battery Packs',
                'quantity' => 120,
                'weight_kg' => 28500.00,
                'dimensions' => '20ft ISO Tank / Containerized',
                'cargo_category' => 'Dangerous Goods - Class 9',
                'hs_code' => '8507.60.00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shipment_id' => $shipment3Id,
                'item_name' => 'Organic Cotton Garments & Activewear',
                'quantity' => 15000,
                'weight_kg' => 9800.00,
                'dimensions' => 'Cartons in 40ft High Cube Container',
                'cargo_category' => 'Textiles',
                'hs_code' => '6109.10.00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shipment_id' => $shipment4Id,
                'item_name' => 'Lyophilized Diagnostic Reagents',
                'quantity' => 850,
                'weight_kg' => 3200.00,
                'dimensions' => 'Active Dry-Ice Insulated Shippers',
                'cargo_category' => 'Pharmaceuticals',
                'hs_code' => '3002.15.00',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 6. Tracking Events (Historical timeline with lat/long coordinates for Leaflet)
        // Shipment 1 Events: Tanjung Priok -> Singapore -> Port Said -> Rotterdam
        DB::table('tracking_events')->insert([
            [
                'shipment_id' => $shipment1Id,
                'status' => 'CREATED',
                'event_type' => 'BOOKING_CONFIRMED',
                'location_id' => $locPriok,
                'location_name' => 'Tanjung Priok Container Terminal',
                'latitude' => -6.103814,
                'longitude' => 106.883713,
                'notes' => 'Shipment booking created and cargo manifest accepted.',
                'is_exception' => false,
                'created_by' => $operatorId,
                'event_time' => Carbon::now()->subDays(12)->setTime(9, 0),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shipment_id' => $shipment1Id,
                'status' => 'PICKED_UP',
                'event_type' => 'CARGO_RECEIVED',
                'location_id' => $locPriok,
                'location_name' => 'Tanjung Priok Gate 3',
                'latitude' => -6.104200,
                'longitude' => 106.884500,
                'notes' => 'Container loaded into vessel Maersk Mc-Kinney Moller.',
                'is_exception' => false,
                'created_by' => $operatorId,
                'event_time' => Carbon::now()->subDays(10)->setTime(14, 30),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shipment_id' => $shipment1Id,
                'status' => 'IN_TRANSIT',
                'event_type' => 'DEPARTED_PORT',
                'location_id' => $locPriok,
                'location_name' => 'Java Sea Anchorage',
                'latitude' => -5.980000,
                'longitude' => 106.920000,
                'notes' => 'Vessel has departed origin berth, en route to Singapore transshipment hub.',
                'is_exception' => false,
                'created_by' => $operatorId,
                'event_time' => Carbon::now()->subDays(9)->setTime(21, 0),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shipment_id' => $shipment1Id,
                'status' => 'IN_TRANSIT',
                'event_type' => 'TRANSSHIPMENT_ARRIVAL',
                'location_id' => $locSingapore,
                'location_name' => 'Port of Singapore Pasir Panjang',
                'latitude' => 1.275000,
                'longitude' => 103.785000,
                'notes' => 'Transshipped to Europe-bound mega feeder.',
                'is_exception' => false,
                'created_by' => $operatorId,
                'event_time' => Carbon::now()->subDays(7)->setTime(11, 15),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shipment_id' => $shipment1Id,
                'status' => 'EXCEPTION',
                'event_type' => 'CUSTOMS_HOLD_NOTICE',
                'location_id' => $locRotterdam,
                'location_name' => 'Rotterdam Customs Inspection Berth',
                'latitude' => 51.954600,
                'longitude' => 4.145800,
                'notes' => 'European Union safety & RoHS conformity audit requested. Container on hold.',
                'is_exception' => true,
                'created_by' => $operatorId,
                'event_time' => Carbon::now()->subHours(14),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Shipment 2 Events: Singapore -> Pacific Ocean -> Los Angeles
        DB::table('tracking_events')->insert([
            [
                'shipment_id' => $shipment2Id,
                'status' => 'CREATED',
                'event_type' => 'BOOKING_CONFIRMED',
                'location_id' => $locSingapore,
                'location_name' => 'Port of Singapore Brani Terminal',
                'latitude' => 1.264400,
                'longitude' => 103.822000,
                'notes' => 'Hazardous cargo clearance approved.',
                'is_exception' => false,
                'created_by' => $operatorId,
                'event_time' => Carbon::now()->subDays(9)->setTime(10, 0),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'shipment_id' => $shipment2Id,
                'status' => 'IN_TRANSIT',
                'event_type' => 'OCEAN_CROSSING',
                'location_id' => null,
                'location_name' => 'Mid-Pacific Navigation Corridor (Lat 22.4°N, Lng 168.1°W)',
                'latitude' => 22.400000,
                'longitude' => -168.100000,
                'notes' => 'Vessel reduced cruising speed to 11 knots due to Severe Tropical Depression.',
                'is_exception' => true,
                'created_by' => $operatorId,
                'event_time' => Carbon::now()->subDays(2)->setTime(6, 45),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Shipment 4 Delivered Events
        DB::table('tracking_events')->insert([
            [
                'shipment_id' => $shipment4Id,
                'status' => 'DELIVERED',
                'event_type' => 'CONSIGNEE_HANDOVER',
                'location_id' => $locSingapore,
                'location_name' => 'Singapore Changi Cold Chain Hub',
                'latitude' => 1.364400,
                'longitude' => 103.991500,
                'notes' => 'Cargo successfully handed over and signed by recipient representative.',
                'is_exception' => false,
                'created_by' => $operatorId,
                'event_time' => Carbon::now()->subDays(2)->setTime(16, 20),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 7. Exceptions (Slide 8 requirements)
        // Exception 1: CUSTOMS_HOLD on Shipment 1
        DB::table('shipment_exceptions')->insert([
            'shipment_id' => $shipment1Id,
            'exception_type' => 'CUSTOMS_HOLD',
            'severity' => 'HIGH',
            'status' => 'INVESTIGATING',
            'description' => 'Dutch Customs authority requested technical compliance certificates for semiconductor chips under EU Regulation 2023/123.',
            'reported_by' => $operatorId,
            'resolved_by' => null,
            'detected_at' => Carbon::now()->subHours(14),
            'resolved_at' => null,
            'resolution_notes' => 'Forwarded EU declaration of conformity from PT Nusantara Tech to customs broker.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Exception 2: WEATHER_DELAY on Shipment 2
        DB::table('shipment_exceptions')->insert([
            'shipment_id' => $shipment2Id,
            'exception_type' => 'WEATHER_DELAY',
            'severity' => 'HIGH',
            'status' => 'OPEN',
            'description' => 'Pacific Tropical Storm causing 5-meter swells. Vessel captain routed south to guarantee cargo safety, adding 26 hours to ETA.',
            'reported_by' => $operatorId,
            'resolved_by' => null,
            'detected_at' => Carbon::now()->subDays(2),
            'resolved_at' => null,
            'resolution_notes' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Exception 3: DOCUMENTATION_ISSUE on Shipment 3 (RESOLVED)
        DB::table('shipment_exceptions')->insert([
            'shipment_id' => $shipment3Id,
            'exception_type' => 'DOCUMENTATION_ISSUE',
            'severity' => 'LOW',
            'status' => 'RESOLVED',
            'description' => 'Fumigation date timestamp on commercial invoice did not match bill of lading.',
            'reported_by' => $operatorId,
            'resolved_by' => $adminId,
            'detected_at' => Carbon::now()->subDays(3)->setTime(10, 0),
            'resolved_at' => Carbon::now()->subDays(3)->setTime(14, 0),
            'resolution_notes' => 'Corrected revised invoice uploaded and accepted by Australian Quarantine Inspection Service (AQIS).',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 8. Notifications
        DB::table('notifications')->insert([
            [
                'user_id' => $customer1Id,
                'title' => 'Customs Hold Alert on Shipment #CT-2024-8891',
                'message' => 'Your shipment to Port of Rotterdam is currently under inspection by Dutch customs. Estimated delay: 14 hours.',
                'type' => 'EXCEPTION_ALERT',
                'shipment_id' => $shipment1Id,
                'read_at' => null,
                'metadata' => json_encode(['severity' => 'HIGH', 'delay_hours' => 14]),
                'created_at' => Carbon::now()->subHours(12),
                'updated_at' => Carbon::now()->subHours(12),
            ],
            [
                'user_id' => $customer2Id,
                'title' => 'Weather Reroute: Shipment #CT-2024-5412',
                'message' => 'Vessel encountered Pacific tropical storm. ETA revised to +26 hours to ensure battery cargo stability.',
                'type' => 'DELAY_ALERT',
                'shipment_id' => $shipment2Id,
                'read_at' => null,
                'metadata' => json_encode(['severity' => 'HIGH', 'delay_hours' => 26]),
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            [
                'user_id' => $customer2Id,
                'title' => 'Shipment #CT-2024-1005 Delivered Successfully',
                'message' => 'Vaccine container safely arrived at Changi Cold Chain Hub.',
                'type' => 'DELIVERY_UPDATE',
                'shipment_id' => $shipment4Id,
                'read_at' => Carbon::now()->subDays(2),
                'metadata' => json_encode(['status' => 'DELIVERED']),
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
        ]);

        // 9. Audit Logs (Slide 10 requirement)
        DB::table('audit_logs')->insert([
            [
                'user_id' => $operatorId,
                'action' => 'SHIPMENT_STATUS_TRANSITION',
                'entity_type' => 'Shipment',
                'entity_id' => $shipment1Id,
                'old_values' => json_encode(['current_status' => 'IN_TRANSIT']),
                'new_values' => json_encode(['current_status' => 'EXCEPTION', 'reason' => 'CUSTOMS_HOLD']),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) CargoTrace/1.0',
                'created_at' => Carbon::now()->subHours(14),
            ],
            [
                'user_id' => $operatorId,
                'action' => 'EXCEPTION_RAISED',
                'entity_type' => 'ShipmentException',
                'entity_id' => 1,
                'old_values' => null,
                'new_values' => json_encode(['type' => 'CUSTOMS_HOLD', 'severity' => 'HIGH', 'status' => 'INVESTIGATING']),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) CargoTrace/1.0',
                'created_at' => Carbon::now()->subHours(14),
            ],
            [
                'user_id' => $adminId,
                'action' => 'EXCEPTION_RESOLVED',
                'entity_type' => 'ShipmentException',
                'entity_id' => 3,
                'old_values' => json_encode(['status' => 'OPEN']),
                'new_values' => json_encode(['status' => 'RESOLVED', 'resolution_notes' => 'AQIS accepted revised invoice']),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) CargoTrace/1.0',
                'created_at' => Carbon::now()->subDays(3)->setTime(14, 0),
            ],
        ]);
    }
}
