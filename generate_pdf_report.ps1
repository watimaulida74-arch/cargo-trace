Add-Type -AssemblyName System.Drawing

$outPdfPath  = "C:\Users\USER\.gemini\antigravity\scratch\cargotrace\Laporan_Proyek_CargoTrace_WebProgramming2.pdf"
$copyPdfPath = "C:\Users\USER\.gemini\antigravity\scratch\Laporan_Proyek_CargoTrace_WebProgramming2.pdf"
$logoPath    = "C:\Users\USER\.gemini\antigravity\scratch\cargotrace\unimal_logo.png"
$erdPath     = "C:\Users\USER\.gemini\antigravity\scratch\cargotrace\erd_diagram.png"
$photoPath   = "C:\Users\USER\.gemini\antigravity\scratch\cargotrace\foto_mahasiswa.jpg"
if (-not (Test-Path $photoPath)) { $photoPath = "C:\Users\USER\.gemini\antigravity\scratch\cargotrace\foto_mahasiswa.png" }

# Load images safely
$logoImg = if (Test-Path $logoPath) { [System.Drawing.Image]::FromFile($logoPath) } else { $null }
$erdImg  = if (Test-Path $erdPath)  { [System.Drawing.Image]::FromFile($erdPath) }  else { $null }
$stuImg  = if (Test-Path $photoPath){ [System.Drawing.Image]::FromFile($photoPath)} else { $null }

# Fonts (Formal Black Academic Styling)
$fCoverTitle  = New-Object System.Drawing.Font("Times New Roman", 15, [System.Drawing.FontStyle]::Bold)
$fCoverSub    = New-Object System.Drawing.Font("Times New Roman", 12, [System.Drawing.FontStyle]::Regular)
$fCoverBold   = New-Object System.Drawing.Font("Times New Roman", 12, [System.Drawing.FontStyle]::Bold)
$fCoverSmall  = New-Object System.Drawing.Font("Times New Roman", 10.5, [System.Drawing.FontStyle]::Regular)
$fChapter     = New-Object System.Drawing.Font("Times New Roman", 14, [System.Drawing.FontStyle]::Bold)
$fH1          = New-Object System.Drawing.Font("Times New Roman", 12.5, [System.Drawing.FontStyle]::Bold)
$fH2          = New-Object System.Drawing.Font("Times New Roman", 11.5, [System.Drawing.FontStyle]::Bold)
$fBody        = New-Object System.Drawing.Font("Times New Roman", 11, [System.Drawing.FontStyle]::Regular)
$fBodyBold    = New-Object System.Drawing.Font("Times New Roman", 11, [System.Drawing.FontStyle]::Bold)
$fBodyItalic  = New-Object System.Drawing.Font("Times New Roman", 10, [System.Drawing.FontStyle]::Italic)
$fCode        = New-Object System.Drawing.Font("Consolas", 8.5, [System.Drawing.FontStyle]::Regular)
$fTblHdr      = New-Object System.Drawing.Font("Times New Roman", 9.5, [System.Drawing.FontStyle]::Bold)
$fTblCell     = New-Object System.Drawing.Font("Times New Roman", 9.5, [System.Drawing.FontStyle]::Regular)
$fFooter      = New-Object System.Drawing.Font("Times New Roman", 9, [System.Drawing.FontStyle]::Italic)

$bBlack   = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::Black)
$bGray    = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(71, 85, 105))
$bWhite   = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::White)
$bTblHdr  = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(30, 41, 59))
$bTblAlt  = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(248, 250, 252))
$bCodeBg  = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(248, 250, 252))
$bBoxBg   = New-Object System.Drawing.SolidBrush ([System.Drawing.Color]::FromArgb(245, 247, 250))

$pBlack1  = New-Object System.Drawing.Pen ([System.Drawing.Color]::Black, 1)
$pBlack2  = New-Object System.Drawing.Pen ([System.Drawing.Color]::Black, 2)
$pBorder  = New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(148, 163, 184), 0.75)

# Build Document Block Elements
$elements = New-Object System.Collections.ArrayList

function Add-PageBreak {
    [void]$elements.Add(@{ Type = "PageBreak" })
}
function Add-Chapter($text) {
    [void]$elements.Add(@{ Type = "Chapter"; Text = $text })
}
function Add-H1($text) {
    [void]$elements.Add(@{ Type = "H1"; Text = $text })
}
function Add-H2($text) {
    [void]$elements.Add(@{ Type = "H2"; Text = $text })
}
function Add-Para($text) {
    [void]$elements.Add(@{ Type = "Para"; Text = $text })
}
function Add-Bullet($label, $desc) {
    [void]$elements.Add(@{ Type = "Bullet"; Label = $label; Desc = $desc })
}
function Add-Code($text) {
    [void]$elements.Add(@{ Type = "Code"; Text = $text })
}
function Add-ImageBlock($img, $caption) {
    [void]$elements.Add(@{ Type = "Image"; Img = $img; Caption = $caption })
}
function Add-Table($headers, $rows, $ratios) {
    # Split table into chunks if very long, or handle row-by-row pagination in renderer!
    [void]$elements.Add(@{ Type = "Table"; Headers = $headers; Rows = $rows; Ratios = $ratios })
}

# ==============================================================================
# COVER PAGE ELEMENT
# ==============================================================================
[void]$elements.Add(@{ Type = "CoverPage" })

# ==============================================================================
# BAB I: PENDAHULUAN & GAMBARAN UMUM PROYEK
# ==============================================================================
Add-Chapter "BAB I. PENDAHULUAN & GAMBARAN UMUM PROYEK CARGOTRACE"

Add-H1 "1.1 Latar Belakang & Permasalahan"
Add-Para "Rantai pasok dan pengiriman logistik internasional sering mengalami kendala fragmentasi informasi antara pengirim barang (customer), perusahaan pelayaran (carrier), petugas operator lapangan, dan pihak pelabuhan. Pemilik barang kerap kesulitan memantau posisi terkini muatan kontainer di tengah samudra, kepastian estimasi waktu kedatangan (Estimated Time of Arrival / ETA), serta dampak keterlambatan akibat penahanan bea cukai maupun cuaca maritim buruk."
Add-Para "Untuk menjawab kebutuhan tersebut, dikembangkan platform CargoTrace (Global Shipment Visibility & Tracking Platform) sebagai proyek akhir mata kuliah Pemrograman Web 2. Aplikasi ini dirancang dengan arsitektur perangkat lunak modern yang memisahkan alur HTTP dari logika bisnis inti, disertai pemetaan geospasial interaktif dan kontrol hak akses ketat."

Add-H1 "1.2 Deskripsi Fitur Utama Aplikasi"
Add-Bullet "Halaman Login Demo & Kontrol Akses (RBAC)" "Sistem menerapkan Role-Based Access Control untuk tiga peran pengguna, yaitu Administrator, Logistics Operator, dan Customer. Customer mengalami isolasi data sehingga hanya dapat memantau pengiriman miliknya sendiri."
Add-Bullet "Dashboard Eksekutif & Analitik Chart.js" "Menampilkan kartu ringkasan KPI secara dinamis (total shipment, kontainer sedang berlayar, tingkat ketepatan waktu, dan insiden aktif), grafik Doughnut distribusi status, grafik Bar volume per maskapai, serta kalkulator evaluasi aturan keterlambatan deterministik."
Add-Bullet "Manajemen Pengiriman & Finite State Machine" "Mengelola siklus hidup pengiriman (CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED) dengan validasi aturan transisi yang mencegah loncatan status ilegal."
Add-Bullet "Live Map GIS Multi-Layer & Animasi Radar Kapal" "Menggunakan Leaflet.js yang terintegrasi dengan basemap Esri ArcGIS (Street GIS, Ocean Chart batimetri laut, dan Satellite Imagery), dilengkapi pin khusus pelabuhan asal/tujuan, garis rute ganda, animasi gelombang radar pada posisi kapal aktif, Telemetry HUD Banner, serta widget cuaca pelabuhan tujuan."
Add-Bullet "Tracking Timeline Kronologis" "Mencatat riwayat checkpoint perjalanan secara kumulatif berdasarkan stempel waktu UTC tanpa menimpa catatan historis sebelumnya."
Add-Bullet "Exceptions & Disruptions Hub" "Mengelola siklus pelaporan kendala operasional (OPEN -> INVESTIGATING -> RESOLVED) seperti Customs Hold, Weather Delay, atau Documentation Issue."
Add-Bullet "Mode Ganda (Laravel Full-Stack + Standalone Demo)" "Dapat dijalankan secara penuh menggunakan backend Laravel, database SQLite/MySQL, dan REST API Sanctum, maupun dibuka secara instan tanpa instalasi server melalui berkas mandiri index.html."

# ==============================================================================
# BAB II: AI, PLUGIN, API, & TEKNOLOGI PENGEMBANGAN
# ==============================================================================
Add-PageBreak
Add-Chapter "BAB II. PENGGUNAAN AI, PLUGIN, API, & TEKNOLOGI PENGEMBANGAN"

Add-H1 "2.1 Peran Kecerdasan Buatan (AI) dalam Pengerjaan Proyek"
Add-Para "Selama proses perancangan, pengembangan, dan penyelesaian proyek CargoTrace, mahasiswa memanfaatkan bantuan kecerdasan buatan (AI Coding Assistant) sebagai mitra rekayasa perangkat lunak untuk mempercepat iterasi dan menjaga kualitas struktur kode:"
Add-Bullet "Antigravity AI Coding Agent (Google DeepMind / Model Gemini)" "Digunakan untuk membantu merancang arsitektur Service-Oriented Architecture (SOA) agar logika bisnis terpisah dari controller, menyusun kerangka migrasi database relasional, menghasilkan template antarmuka Blade dan Tailwind CSS, serta menyusun skrip pengujian PHPUnit."
Add-Bullet "Debugging & Pemecahan Masalah Teknis" "Membantu menganalisis galat pemblokiran tile peta OpenStreetMap (HTTP 403 pada protokol file:///) dan watermark API Key pada CartoDB Voyager, lalu mengimplementasikan solusi basemap Esri ArcGIS multi-layer lengkap dengan CSS animasi radar."
Add-Bullet "Otomasi Dokumentasi & Code Ownership" "Membantu menyusun dokumentasi ERD, arsitektur sistem, panduan wawancara kepemilikan kode (Code Ownership Interview), serta skrip pembangkit laporan teknis. Seluruh logika, struktur data, dan alur aplikasi telah diperiksa dan dipahami penuh oleh mahasiswa."

Add-H1 "2.2 Framework, Plugin, & Library Backend (PHP / Composer)"
Add-Bullet "PHP 8.2+" "Bahasa pemrograman sisi server dengan dukungan fitur modern seperti match expression, typed properties, dan union types."
Add-Bullet "Laravel Framework (v10 / v11)" "Kerangka kerja PHP utama yang menyediakan arsitektur MVC, Eloquent ORM, sistem routing, Blade templating engine, database migration/seeder, dan FormRequest validation."
Add-Bullet "Laravel Sanctum (v3.3 / v4.0)" "Plugin/paket autentikasi resmi Laravel untuk menerbitkan dan memvalidasi Bearer Token pada seluruh endpoint REST API."
Add-Bullet "GuzzleHTTP (v7.2+)" "Pustaka HTTP client PHP yang digunakan oleh Laravel Http facade di dalam ExternalApiService.php untuk mengambil data cuaca dan geocoding secara aman dengan mekanisme timeout dan retry."
Add-Bullet "PHPUnit (v10.5), Mockery (v1.6), FakerPHP (v1.23), Collision" "Rangkaian plugin pengembang untuk melakukan unit testing dan feature testing otomatis."

Add-H1 "2.3 Plugin, Library, & Styling Frontend"
Add-Bullet "Tailwind CSS v3" "Framework CSS utility-first untuk membangun antarmuka dashboard maritim yang modern, bersih, dan responsif di desktop maupun perangkat mobile."
Add-Bullet "Leaflet.js (v1.9.4)" "Library JavaScript open-source untuk merender peta interaktif, custom L.divIcon marker, garis polyline rute pelayaran, dan popup informasi telemetri."
Add-Bullet "Chart.js (v4.4)" "Plugin visualisasi grafik berbasis HTML5 Canvas untuk menampilkan grafik Doughnut distribusi status kargo dan grafik batang volume maskapai."
Add-Bullet "FontAwesome Free (v6.5.1)" "Pustaka ikon vektor untuk simbol pelabuhan (jangkar), kapal aktif, bendera tujuan, peringatan insiden, dan kontrol navigasi."

Add-H1 "2.4 API Eksternal & Layanan Geospasial (GIS)"
Add-Bullet "Esri ArcGIS Online Map Services" "Menyediakan tiga layer peta tanpa API key dan bebas watermark: World_Street_Map (peta jalan), Ocean/World_Ocean_Base (peta kedalaman laut maritim NOAA/GEBCO), dan World_Imagery (citra satelit)."
Add-Bullet "Open-Meteo Maritime Weather API" "API cuaca terbuka (https://api.open-meteo.com/v1/forecast) yang digunakan ExternalApiService::getWeather() untuk menampilkan suhu, kecepatan angin, kelembapan, dan kode cuaca pelabuhan tujuan secara real-time, lengkap dengan cached fallback apabila offline."
Add-Bullet "OpenStreetMap Nominatim Geocoding API" "API geocoding (https://nominatim.openstreetmap.org/search) yang digunakan ExternalApiService::geocode() untuk mengubah nama kota atau pelabuhan menjadi koordinat lintang dan bujur."

Add-H1 "2.5 Database, Containerization, & Perkakas Pendukung"
Add-Bullet "SQLite 3 & MySQL 8+ (XAMPP)" "SQLite digunakan sebagai database bawaan instan tanpa daemon server, sedangkan MySQL didukung penuh melalui konfigurasi file .env untuk lingkungan produksi atau XAMPP."
Add-Bullet "Docker & Docker Compose" "Disediakan melalui berkas Dockerfile dan docker-compose.yml untuk menjalankan aplikasi secara terisolasi di dalam container."
Add-Bullet "Postman, Git, PowerShell & Python" "Postman digunakan untuk menguji endpoint API melalui CargoTrace.postman_collection.json; Git untuk version control; serta PowerShell/Python untuk generator diagram ERD dan laporan PDF."

$techHeaders = @("Kategori", "Nama Teknologi / AI / Plugin / API", "Fungsi Utama dalam Proyek")
$techRows = @(
    @("AI Assistant", "Antigravity AI Agent (Model Gemini)", "Bantuan arsitektur SOA, penulisan kode Laravel & UI, debugging peta GIS, dan dokumentasi"),
    @("Backend", "PHP 8.2+ & Laravel 10/11", "Framework utama MVC, Eloquent ORM, Migrasi, Seeder, Middleware, & Policy"),
    @("Auth Plugin", "Laravel Sanctum", "Autentikasi sesi web & penerbitan Bearer Token untuk keamanan REST API"),
    @("HTTP Client", "GuzzleHTTP", "Komunikasi HTTP dari backend ke layanan API cuaca dan geocoding eksternal"),
    @("Frontend UI", "Tailwind CSS v3 & FontAwesome 6.5", "Desain antarmuka responsif modern & ikonografi navigasi logistik"),
    @("Peta GIS", "Leaflet.js v1.9.4 + Esri ArcGIS Tiles", "Peta interaktif multi-layer (Street, Ocean, Satellite) & animasi radar kapal"),
    @("Grafik Data", "Chart.js", "Visualisasi grafik distribusi status shipment dan volume kargo per carrier"),
    @("Weather API", "Open-Meteo Weather API", "Mengambil data suhu & cuaca pelabuhan tujuan secara real-time + fallback"),
    @("Geocode API", "OpenStreetMap Nominatim API", "Konversi nama lokasi/pelabuhan menjadi koordinat GPS latitude & longitude"),
    @("Database", "SQLite 3 & MySQL 8+ (XAMPP)", "Penyimpanan data relasional 10 tabel dengan foreign key & soft deletes"),
    @("Testing & Dev", "PHPUnit 10.5, Postman, Docker, Git", "Pengujian otomatis, dokumentasi API koleksi Postman, containerization, & VCS")
)
Add-Table $techHeaders $techRows @(0.16, 0.34, 0.50)

# ==============================================================================
# BAB III: ARSITEKTUR SISTEM, STATE MACHINE & DETERMINISTIC ETA
# ==============================================================================
Add-PageBreak
Add-Chapter "BAB III. ARSITEKTUR SISTEM, STATE MACHINE & DETERMINISTIC ETA"

Add-H1 "3.1 Arsitektur Multi-Tier Service-Oriented (SOA)"
Add-Para "CargoTrace menerapkan pemisahan tanggung jawab secara tegas antara lapisan penanganan HTTP dan lapisan logika bisnis. Controller tidak melakukan kueri kompleks atau validasi aturan bisnis secara langsung, melainkan meneruskannya ke Service Layer di direktori app/Services/:"
$archAscii = @"
+------------------------------------------------------------------------------+
|  1. Presentation Tier: index.html (Standalone), Blade Views, Tailwind,       |
|                        Leaflet.js (Esri Tiles), Chart.js                     |
+--------------------------------------+---------------------------------------+
                                       | HTTP / JSON Request
                                       v
+------------------------------------------------------------------------------+
|  2. Routing & Security: routes/web.php, routes/api.php, Laravel Sanctum,     |
|                         RoleMiddleware (admin, operator, customer)           |
+--------------------------------------+---------------------------------------+
                                       | Authorized Input + FormRequest
                                       v
+------------------------------------------------------------------------------+
|  3. Controllers: ShipmentController, TrackingEventController,                |
|                  ShipmentExceptionController, ApiShipmentController, dll     |
+--------------------------------------+---------------------------------------+
                                       | Domain Delegation
                                       v
+------------------------------------------------------------------------------+
|  4. Service Layer: ShipmentService | TrackingService | EtaService |          |
|                    ExceptionService | ExternalApiService | AuditService      |
+--------------------------------------+---------------------------------------+
                                       | Eloquent ORM & HTTP Timeout Client
                                       v
+------------------------------------------------------------------------------+
|  5. Persistence & External APIs: SQLite/MySQL (10 Tabel) + Open-Meteo + OSM  |
+------------------------------------------------------------------------------+
"@
Add-Code $archAscii

Add-H1 "3.2 Finite State Machine (ShipmentService.php)"
Add-Para "Sesuai aturan bisnis pada ShipmentService::isValidTransition(), status pengiriman hanya boleh berpindah mengikuti jalur transisi sah berikut ini untuk menjaga integritas siklus hidup logistik:"

$smHeaders = @("Status Saat Ini", "Status Tujuan yang Diizinkan", "Keterangan Aturan Bisnis")
$smRows = @(
    @("CREATED", "BOOKED, CANCELLED", "Manifes baru dibuat; dapat dikonfirmasi booking atau dibatalkan."),
    @("BOOKED", "PICKED_UP, CANCELLED", "Slot kapal telah dipesan; siap diambil menuju pelabuhan asal."),
    @("PICKED_UP", "IN_TRANSIT, EXCEPTION, CANCELLED", "Kargo telah diangkut dari gudang asal; siap berlayar atau ditandai kendala."),
    @("IN_TRANSIT", "DELIVERED, EXCEPTION, CANCELLED", "Kapal sedang dalam pelayaran internasional menuju pelabuhan tujuan."),
    @("EXCEPTION", "IN_TRANSIT, DELIVERED, CANCELLED", "Kargo tertahan karena insiden; dapat dilanjutkan setelah kendala ditangani."),
    @("DELIVERED", "(Terminal State - Tidak Ada)", "Status akhir permanen; terkunci dan tidak dapat diubah lagi."),
    @("CANCELLED", "(Terminal State - Tidak Ada)", "Status akhir permanen; pengiriman dibatalkan secara resmi.")
)
Add-Table $smHeaders $smRows @(0.20, 0.34, 0.46)

Add-H1 "3.3 Deterministic ETA Delay Engine (EtaService.php)"
Add-Para "Perhitungan keterlambatan pada EtaService::calculateDelay() bersifat deterministik dan dapat diuji ulang dengan hasil konsisten. Sistem membandingkan waktu expected_arrival (jadwal awal) dengan estimated_arrival (estimasi terkini). Selisih menit dikonversi menjadi jam desimal (round(abs(diffMinutes) / 60, 2))."
Add-Para "Klasifikasi tingkat keparahan delay (LOW, MEDIUM, HIGH, atau NONE) ditentukan oleh ambang batas konfigurasi di file .env sesuai skenario kelompok:"

$scHeaders = @("Skenario", "Rute Pelayaran", "Medium Threshold", "Pengecualian Utama", "Fokus KPI")
$scRows = @(
    @("GROUP_A", "Asia Tenggara -> Eropa", "12.0 Jam", "CUSTOMS_HOLD", "On-time delivery rate"),
    @("GROUP_B", "Asia -> Amerika Utara", "18.0 Jam", "WEATHER_DELAY", "Average delay duration"),
    @("GROUP_C", "Asia Tenggara -> Australia", "24.0 Jam", "DOCUMENTATION_ISSUE", "Exception resolution time")
)
Add-Table $scHeaders $scRows @(0.15, 0.27, 0.16, 0.22, 0.20)

# ==============================================================================
# BAB IV: ERD & KAMUS DATA
# ==============================================================================
Add-PageBreak
Add-Chapter "BAB IV. ENTITY RELATIONSHIP DIAGRAM (ERD) & KAMUS DATA"

Add-H1 "4.1 Diagram Visual ERD (9 Entitas Utama)"
Add-Para "Basis data CargoTrace terdiri atas 10 berkas migrasi (9 entitas domain utama ditambah tabel personal_access_tokens milik Laravel Sanctum). Gambar di bawah ini memperlihatkan struktur tabel, Primary Key (PK), Foreign Key (FK), Unique Key (UK), serta relasi kardinalitas antar-entitas:"
if ($erdImg -ne $null) {
    Add-ImageBlock $erdImg "Gambar 4.1 Diagram Entity Relationship (ERD) Basis Data CargoTrace (9 Entitas Inti)"
}

Add-H1 "4.2 Kamus Data Ringkas (Data Dictionary)"
$ddHeaders = @("Nama Tabel", "Kunci Utama & Asing", "Atribut Inti & Peran Fungsional")
$ddRows = @(
    @("users", "PK: id | UK: email", "name, password (Bcrypt), role (admin/operator/customer), company_name, phone"),
    @("locations", "PK: id | UK: code", "name, type (PORT/AIRPORT/HUB), city, country, latitude, longitude, timezone"),
    @("carriers", "PK: id | UK: code", "name, service_type (SEA/AIR/ROAD/MULTIMODAL), contact_email, status"),
    @("shipments", "PK: id | UK: shipment_number; FK: customer_id, carrier_id, origin_id, destination_id", "cargo_type, total_weight_kg, expected_departure, expected_arrival, estimated_arrival, current_status, is_delayed, delay_hours, delay_severity, deleted_at"),
    @("shipment_items", "PK: id | FK: shipment_id", "item_name, quantity, weight_kg, dimensions, cargo_category, hs_code"),
    @("tracking_events", "PK: id | FK: shipment_id, location_id, created_by", "status, event_type, location_name, latitude, longitude, notes, is_exception, event_time"),
    @("shipment_exceptions", "PK: id | FK: shipment_id, reported_by, resolved_by", "exception_type, severity, status (OPEN/INVESTIGATING/RESOLVED), description, resolution_notes"),
    @("notifications", "PK: id | FK: user_id, shipment_id", "type, title, message, is_read untuk peringatan keterlambatan & status"),
    @("audit_logs", "PK: id | FK: user_id", "action, entity_type, entity_id, old_values (JSON), new_values (JSON), ip_address")
)
Add-Table $ddHeaders $ddRows @(0.18, 0.30, 0.52)

# ==============================================================================
# BAB V: DOKUMENTASI REST API & POSTMAN
# ==============================================================================
Add-PageBreak
Add-Chapter "BAB V. DOKUMENTASI REST API & POSTMAN COLLECTION"

Add-H1 "5.1 Kontrak Endpoint REST API (routes/api.php)"
Add-Para "Seluruh endpoint REST API menggunakan format pertukaran data JSON dan diamankan menggunakan middleware auth:sanctum serta RoleMiddleware. Koleksi endpoint siap pakai tersedia pada file CargoTrace.postman_collection.json."

$apiHeaders = @("Method", "Endpoint Path", "Akses Role", "Fungsi Endpoint")
$apiRows = @(
    @("POST", "/api/register & /api/login", "Public", "Registrasi akun dan login untuk memperoleh Bearer Token Sanctum"),
    @("POST", "/api/logout & GET /api/user", "All Auth", "Mencabut token sesi aktif dan mengambil profil user"),
    @("GET", "/api/shipments", "All Auth", "Daftar pengiriman ber-pagination (terisolasi untuk Customer)"),
    @("POST", "/api/shipments", "Operator, Admin", "Membuat data pengiriman kargo baru dengan validasi payload"),
    @("GET", "/api/shipments/{id}", "All Auth", "Detail lengkap shipment, item komoditas, timeline, & exception"),
    @("PUT/PATCH", "/api/shipments/{id}", "Operator, Admin", "Memperbarui jadwal atau status lifecycle pengiriman"),
    @("DELETE", "/api/shipments/{id}", "Admin Only", "Menghapus pengiriman secara lunak (Soft Delete)"),
    @("GET/POST", "/api/shipments/{id}/tracking", "All / Op+Adm", "Melihat atau menambahkan titik checkpoint koordinat pelayaran"),
    @("GET/POST", "/api/shipments/{id}/exceptions", "All / Op+Adm", "Melihat daftar insiden atau melaporkan kendala perjalanan"),
    @("PATCH", "/api/exceptions/{id}", "Operator, Admin", "Memperbarui status resolusi exception (INVESTIGATING/RESOLVED)"),
    @("GET/POST", "/api/carriers & /api/locations", "All / Adm Only", "Mengambil daftar maskapai/pelabuhan atau menambah data master"),
    @("GET", "/api/weather & /api/geocode", "Public / Utility", "Proxy ke Open-Meteo Weather API dan OSM Nominatim Geocoding")
)
Add-Table $apiHeaders $apiRows @(0.14, 0.32, 0.16, 0.38)

# ==============================================================================
# BAB VI: AUTOMATED TEST SUITE
# ==============================================================================
Add-Chapter "BAB VI. AUTOMATED TEST SUITE (PHPUNIT)"

Add-H1 "6.1 Cakupan Pengujian Otomatis"
Add-Para "Proyek menyertakan 5 berkas test suite di direktori tests/ untuk memverifikasi keandalan aturan bisnis, autentikasi, otorisasi isolasi data, serta kontrak respon JSON REST API melalui perintah php artisan test (setelah dependensi composer install terpasang):"

$tsHeaders = @("Berkas Pengujian", "Tipe", "Skenario yang Diuji")
$tsRows = @(
    @("tests/Unit/EtaServiceTest.php", "Unit", "Validasi status tepat waktu (NONE) dan klasifikasi delay LOW/MEDIUM/HIGH sesuai skenario"),
    @("tests/Unit/ShipmentServiceTest.php", "Unit", "Validasi transisi status state machine sah dan penolakan transisi ilegal"),
    @("tests/Feature/AuthenticationTest.php", "Feature", "Pengujian login kredensial benar, penolakan password salah, dan proteksi rute tamu"),
    @("tests/Feature/AuthorizationTest.php", "Feature", "Pengujian isolasi data Customer agar tidak bisa mengakses data Customer lain"),
    @("tests/Feature/ApiShipmentEndpointTest.php", "Feature", "Pengujian integrasi endpoint REST API (status code 200/201/401/403/422 & JSON)")
)
Add-Table $tsHeaders $tsRows @(0.34, 0.12, 0.54)

# ==============================================================================
# BAB VII: KNOWN LIMITATIONS & FUTURE WORK
# ==============================================================================
Add-Chapter "BAB VII. KNOWN LIMITATIONS & FUTURE WORK"

Add-H1 "7.1 Known Limitations (Batasan Sistem)"
Add-Bullet "Telemetri Koordinat Diskrit" "Pembaruan lokasi kapal dicatat berdasarkan event checkpoint operator dan belum terhubung ke streaming satelit AIS detik-demi-detik."
Add-Bullet "Ketergantungan Koneksi Tile Peta" "Lapisan peta Esri ArcGIS dan API cuaca Open-Meteo memerlukan koneksi internet; jika offline, widget cuaca beralih ke fallback simulasi."
Add-Bullet "Aturan ETA Deterministik" "Perhitungan keterlambatan menggunakan selisih jadwal dan ambang batas aturan bisnis yang transparan, belum memakai prediksi Machine Learning."

Add-H1 "7.2 Future Work (Pengembangan Lanjutan)"
Add-Bullet "Integrasi AIS Satelit Maritim" "Koneksi langsung dengan penyedia Automatic Identification System (MarineTraffic/Spire) untuk pelacakan posisi kapal otomatis."
Add-Bullet "Prediksi Delay Berbasis AI/ML" "Memanfaatkan data historis cuaca maritim dan kepadatan pelabuhan untuk memprediksi potensi keterlambatan lebih dini."
Add-Bullet "Aplikasi Mobile Kurir & Inspektor" "Pemindaian QR Code kontainer dan tanda tangan digital e-Proof of Delivery langsung dari perangkat mobile."

# ==============================================================================
# BAB VIII: ATTRIBUTION & PENUTUP
# ==============================================================================
Add-Chapter "BAB VIII. ATTRIBUTION LIBRARY, TEMPLATE & PENUTUP"

$attHeaders = @("Komponen / Library", "Pembuat / Lisensi", "Kegunaan dalam Proyek")
$attRows = @(
    @("Laravel Framework & Sanctum", "Taylor Otwell / MIT", "Kerangka kerja backend, ORM, migrasi, & autentikasi token API"),
    @("Tailwind CSS v3", "Tailwind Labs / MIT", "Styling antarmuka web modern dan tata letak responsif"),
    @("Leaflet.js v1.9.4", "Vladimir Agafonkin / BSD-2", "Mesin peta GIS interaktif, custom marker, dan jalur polyline"),
    @("Esri ArcGIS Online Tiles", "Esri, NOAA, GEBCO", "Basemap Street GIS, Ocean Bathymetry, dan Satellite Imagery"),
    @("Chart.js v4.4 & FontAwesome 6", "Chart.js (MIT) & Fonticons", "Grafik analitik status/carrier dan ikonografi maritim"),
    @("Open-Meteo & OSM Nominatim", "Open-Meteo / OSM (ODbL)", "API prakiraan cuaca pelabuhan tujuan dan geocoding lokasi"),
    @("Antigravity AI Agent (Gemini)", "Google DeepMind", "AI Assistant pendukung pengembangan, arsitektur, & dokumentasi")
)
Add-Table $attHeaders $attRows @(0.28, 0.28, 0.44)

Add-Para "Demikian laporan proyek akhir CargoTrace ini disusun sebagai pertanggungjawaban teknis atas perancangan, implementasi, pengujian, dan dokumentasi aplikasi pada mata kuliah Pemrograman Web 2."

# ==============================================================================
# PAGINATION & RENDERING ENGINE (Microsoft Print to PDF)
# ==============================================================================
$printDoc = New-Object System.Drawing.Printing.PrintDocument
$printDoc.PrinterSettings.PrinterName = "Microsoft Print to PDF"
$printDoc.PrinterSettings.PrintToFile = $true
$printDoc.PrinterSettings.PrintFileName = $outPdfPath
$printDoc.PrintController = New-Object System.Drawing.Printing.StandardPrintController

# Enforce A4 size (827 x 1169 hundredths of an inch)
$a4Size = New-Object System.Drawing.Printing.PaperSize("A4", 827, 1169)
$printDoc.DefaultPageSettings.PaperSize = $a4Size
$printDoc.DefaultPageSettings.Margins = New-Object System.Drawing.Printing.Margins(75, 75, 75, 75)

# State across PrintPage callbacks
$script:elemIndex = 0
$script:tableRowCursor = 0
$script:codeLineCursor = 0
$script:pageNum = 0

function New-RectF([float]$x, [float]$y, [float]$w, [float]$h) {
    return [System.Drawing.RectangleF]::new($x, $y, $w, $h)
}

function Measure-WrappedHeight($g, $text, $font, $width) {
    $sf = [System.Drawing.StringFormat]::new()
    $sz = $g.MeasureString([string]$text, $font, [int]$width, $sf)
    return [float][Math]::Ceiling($sz.Height)
}

$printDoc.add_PrintPage({
    param($sender, $e)
    
    $g = $e.Graphics
    $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
    $g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::ClearTypeGridFit
    
    [float]$left   = 75.0
    [float]$top    = 75.0
    [float]$right  = 752.0
    [float]$bottom = 1094.0
    [float]$cWidth = $right - $left
    [float]$curY   = $top
    $script:pageNum++

    while ($script:elemIndex -lt $elements.Count) {
        $el = $elements[$script:elemIndex]
        $type = $el.Type

        # --- COVER PAGE ---
        if ($type -eq "CoverPage") {
            $sfCenter = [System.Drawing.StringFormat]::new()
            $sfCenter.Alignment = [System.Drawing.StringAlignment]::Center

            $g.DrawString("LAPORAN PROYEK AKHIR", $fCoverTitle, $bBlack, (New-RectF $left 78 $cWidth 30), $sfCenter)
            $g.DrawString("CARGOTRACE: GLOBAL SHIPMENT VISIBILITY & TRACKING PLATFORM", $fCoverTitle, $bBlack, (New-RectF $left 108 $cWidth 55), $sfCenter)

            $g.DrawString("Disusun guna memenuhi tugas mata kuliah", $fCoverSub, $bBlack, (New-RectF $left 185 $cWidth 25), $sfCenter)
            $g.DrawString("PEMROGRAMAN WEB 2", $fCoverBold, $bBlack, (New-RectF $left 212 $cWidth 25), $sfCenter)

            $g.DrawString("Dosen Pengampu :", $fCoverBold, $bBlack, (New-RectF $left 260 $cWidth 22), $sfCenter)
            $g.DrawString("MUHAMMAD IKHWANI, S. Pd.I., M.Sc", $fCoverBold, $bBlack, (New-RectF $left 285 $cWidth 25), $sfCenter)

            # Logo Unimal
            if ($logoImg -ne $null) {
                [float]$logoW = 145
                [float]$logoH = [int]($logoImg.Height * ($logoW / $logoImg.Width))
                [float]$logoX = $left + (($cWidth - $logoW) / 2)
                $g.DrawImage($logoImg, $logoX, [float]340, $logoW, $logoH)
            }

            # Student Identity + Photo Frame Box
            [float]$boxTop = 560
            [float]$boxH   = 155
            $g.FillRectangle($bBoxBg, ($left + 35), $boxTop, ($cWidth - 70), $boxH)
            $g.DrawRectangle($pBlack1, ($left + 35), $boxTop, ($cWidth - 70), $boxH)

            # Photo Box (3x4 aspect ratio)
            [float]$pBoxX = $left + 55
            [float]$pBoxY = $boxTop + 12
            [float]$pBoxW = 98
            [float]$pBoxH = 130
            if ($stuImg -ne $null) {
                $g.DrawImage($stuImg, $pBoxX, $pBoxY, $pBoxW, $pBoxH)
                $g.DrawRectangle($pBlack1, $pBoxX, $pBoxY, $pBoxW, $pBoxH)
            } else {
                $g.FillRectangle($bWhite, $pBoxX, $pBoxY, $pBoxW, $pBoxH)
                $g.DrawRectangle($pBlack1, $pBoxX, $pBoxY, $pBoxW, $pBoxH)
                $g.DrawString("FOTO`nMAHASISWA`n(3 x 4)", $fTblCell, $bGray, (New-RectF $pBoxX ($pBoxY + 42) $pBoxW 60), $sfCenter)
            }

            # Student Name, NIM, Hosting URL
            [float]$infoX = $pBoxX + $pBoxW + 25
            $g.DrawString("Disusun Oleh :", $fCoverBold, $bBlack, $infoX, ($boxTop + 18))
            $g.DrawString("Nama Mahasiswa  :  Maulida Wati", $fCoverSub, $bBlack, $infoX, ($boxTop + 44))
            $g.DrawString("NIM                       :  250180101", $fCoverSub, $bBlack, $infoX, ($boxTop + 68))
            $g.DrawString("Link Hosting (URL) :", $fCoverBold, $bBlack, $infoX, ($boxTop + 98))
            $g.DrawString("https://[ISI-URL-HOSTING-ANDA].com", $fCoverSmall, $bGray, $infoX, ($boxTop + 120))

            # Bottom Institution Block
            $g.DrawString("PROGRAM STUDI SISTEM INFORMASI", $fCoverBold, $bBlack, (New-RectF $left 945 $cWidth 24), $sfCenter)
            $g.DrawString("JURUSAN TEKNIK ELEKTRO FAKULTAS TEKNIK", $fCoverBold, $bBlack, (New-RectF $left 972 $cWidth 24), $sfCenter)
            $g.DrawString("UNIVERSITAS MALIKUSSALEH", $fCoverBold, $bBlack, (New-RectF $left 999 $cWidth 24), $sfCenter)
            $g.DrawString("2026", $fCoverBold, $bBlack, (New-RectF $left 1026 $cWidth 24), $sfCenter)

            $script:elemIndex++
            $e.HasMorePages = ($script:elemIndex -lt $elements.Count)
            return
        }

        # --- PAGE BREAK ---
        if ($type -eq "PageBreak") {
            $script:elemIndex++
            if ($curY -gt ($top + 5)) {
                $e.HasMorePages = ($script:elemIndex -lt $elements.Count)
                break
            } else {
                continue
            }
        }

        # --- CHAPTER TITLE ---
        if ($type -eq "Chapter") {
            [float]$h = Measure-WrappedHeight $g $el.Text $fChapter $cWidth
            if (($curY + $h + 25) -gt $bottom) { $e.HasMorePages = $true; break }
            if ($curY -gt ($top + 10)) { $curY += 12 }
            $sfCenter = [System.Drawing.StringFormat]::new()
            $sfCenter.Alignment = [System.Drawing.StringAlignment]::Center
            $g.DrawString($el.Text, $fChapter, $bBlack, (New-RectF $left $curY $cWidth ($h + 6)), $sfCenter)
            $curY += $h + 8
            $g.DrawLine($pBlack2, $left, $curY, $right, $curY)
            $curY += 16
            $script:elemIndex++
            continue
        }

        # --- H1 ---
        if ($type -eq "H1") {
            [float]$h = Measure-WrappedHeight $g $el.Text $fH1 $cWidth
            if (($curY + $h + 24) -gt $bottom) { $e.HasMorePages = $true; break }
            $curY += 8
            $g.DrawString($el.Text, $fH1, $bBlack, (New-RectF $left $curY $cWidth ($h + 4)))
            $curY += $h + 8
            $script:elemIndex++
            continue
        }

        # --- H2 ---
        if ($type -eq "H2") {
            [float]$h = Measure-WrappedHeight $g $el.Text $fH2 $cWidth
            if (($curY + $h + 18) -gt $bottom) { $e.HasMorePages = $true; break }
            $curY += 6
            $g.DrawString($el.Text, $fH2, $bBlack, (New-RectF $left $curY $cWidth ($h + 4)))
            $curY += $h + 6
            $script:elemIndex++
            continue
        }

        # --- PARAGRAPH ---
        if ($type -eq "Para") {
            [float]$h = Measure-WrappedHeight $g $el.Text $fBody $cWidth
            if (($curY + $h + 10) -gt $bottom) { $e.HasMorePages = $true; break }
            $g.DrawString($el.Text, $fBody, $bBlack, (New-RectF $left $curY $cWidth ($h + 4)))
            $curY += $h + 10
            $script:elemIndex++
            continue
        }

        # --- BULLET ---
        if ($type -eq "Bullet") {
            $textToDraw = $el.Label + ": " + $el.Desc
            [float]$bWidth = $cWidth - 24
            [float]$h2 = Measure-WrappedHeight $g $textToDraw $fBody $bWidth
            if (($curY + $h2 + 8) -gt $bottom) { $e.HasMorePages = $true; break }
            $g.DrawString("•", $fBodyBold, $bBlack, ($left + 6), $curY)
            $g.DrawString($textToDraw, $fBody, $bBlack, (New-RectF ($left + 24) $curY $bWidth ($h2 + 4)))
            $curY += $h2 + 7
            $script:elemIndex++
            continue
        }

        # --- CODE BLOCK ---
        if ($type -eq "Code") {
            $lines = $el.Text -split "`r?`n"
            [float]$lineH = 14
            [float]$needed = ($lines.Count - $script:codeLineCursor) * $lineH + 16
            if (($curY + [Math]::Min($needed, 80)) -gt $bottom) { $e.HasMorePages = $true; break }

            $startIdx = $script:codeLineCursor
            $maxLinesHere = [int][Math]::Floor(($bottom - $curY - 16) / $lineH)
            if ($maxLinesHere -lt 1) { $e.HasMorePages = $true; break }

            $endIdx = [Math]::Min($lines.Count - 1, $startIdx + $maxLinesHere - 1)
            [float]$blockH = ($endIdx - $startIdx + 1) * $lineH + 12

            $g.FillRectangle($bCodeBg, $left, $curY, $cWidth, $blockH)
            $g.DrawLine($pBlack2, $left, $curY, $left, ($curY + $blockH))

            [float]$ly = $curY + 6
            for ($i = $startIdx; $i -le $endIdx; $i++) {
                $g.DrawString($lines[$i], $fCode, $bBlack, ($left + 10), $ly)
                $ly += $lineH
            }
            $curY += $blockH + 10

            if ($endIdx -ge ($lines.Count - 1)) {
                $script:codeLineCursor = 0
                $script:elemIndex++
            } else {
                $script:codeLineCursor = $endIdx + 1
                $e.HasMorePages = $true
                break
            }
            continue
        }

        # --- IMAGE ---
        if ($type -eq "Image") {
            $img = $el.Img
            [float]$drawW = $cWidth
            [float]$drawH = [int]($img.Height * ($drawW / $img.Width))
            if ($drawH -gt 480) {
                $drawH = 480
                $drawW = [int]($img.Width * ($drawH / $img.Height))
            }
            if (($curY + $drawH + 35) -gt $bottom) { $e.HasMorePages = $true; break }

            [float]$imgX = $left + (($cWidth - $drawW) / 2)
            $g.DrawImage($img, $imgX, $curY, $drawW, $drawH)
            $g.DrawRectangle($pBorder, $imgX, $curY, $drawW, $drawH)
            $curY += $drawH + 8

            $sfCenter = [System.Drawing.StringFormat]::new()
            $sfCenter.Alignment = [System.Drawing.StringAlignment]::Center
            $g.DrawString($el.Caption, $fBodyItalic, $bBlack, (New-RectF $left $curY $cWidth 22), $sfCenter)
            $curY += 28
            $script:elemIndex++
            continue
        }

        # --- TABLE ---
        if ($type -eq "Table") {
            $headers = $el.Headers
            $rows    = $el.Rows
            $ratios  = $el.Ratios
            $colWidths = @()
            foreach ($r in $ratios) { $colWidths += [float][int]($cWidth * $r) }

            [float]$hdrH = 24
            for ($c = 0; $c -lt $headers.Count; $c++) {
                $ch = Measure-WrappedHeight $g $headers[$c] $fTblHdr ($colWidths[$c] - 10)
                if (($ch + 10) -gt $hdrH) { $hdrH = $ch + 10 }
            }

            if (($curY + $hdrH + 30) -gt $bottom) { $e.HasMorePages = $true; break }

            [float]$cx = $left
            $sfHdr = [System.Drawing.StringFormat]::new()
            $sfHdr.Alignment = [System.Drawing.StringAlignment]::Center
            $sfHdr.LineAlignment = [System.Drawing.StringAlignment]::Center
            for ($c = 0; $c -lt $headers.Count; $c++) {
                [float]$cw = $colWidths[$c]
                $g.FillRectangle($bTblHdr, $cx, $curY, $cw, $hdrH)
                $g.DrawRectangle($pBlack1, $cx, $curY, $cw, $hdrH)
                $g.DrawString($headers[$c], $fTblHdr, $bWhite, (New-RectF ($cx + 4) ($curY + 2) ($cw - 8) ($hdrH - 4)), $sfHdr)
                $cx += $cw
            }
            $curY += $hdrH

            $brokePage = $false
            while ($script:tableRowCursor -lt $rows.Count) {
                $row = $rows[$script:tableRowCursor]
                [float]$rowH = 22
                for ($c = 0; $c -lt $row.Count; $c++) {
                    $ch = Measure-WrappedHeight $g $row[$c] $fTblCell ($colWidths[$c] - 10)
                    if (($ch + 10) -gt $rowH) { $rowH = $ch + 10 }
                }

                if (($curY + $rowH) -gt $bottom) {
                    $brokePage = $true
                    break
                }

                $cx = $left
                $rowBg = if ($script:tableRowCursor % 2 -eq 1) { $bTblAlt } else { $bWhite }
                for ($c = 0; $c -lt $row.Count; $c++) {
                    [float]$cw = $colWidths[$c]
                    $g.FillRectangle($rowBg, $cx, $curY, $cw, $rowH)
                    $g.DrawRectangle($pBorder, $cx, $curY, $cw, $rowH)
                    $g.DrawString($row[$c], $fTblCell, $bBlack, (New-RectF ($cx + 5) ($curY + 4) ($cw - 10) ($rowH - 6)))
                    $cx += $cw
                }
                $curY += $rowH
                $script:tableRowCursor++
            }

            if ($brokePage) {
                $e.HasMorePages = $true
                break
            } else {
                $curY += 12
                $script:tableRowCursor = 0
                $script:elemIndex++
                continue
            }
        }
    }

    # Footer Page Number (skip cover page 1)
    if ($script:pageNum -gt 1) {
        $sfRight = [System.Drawing.StringFormat]::new()
        $sfRight.Alignment = [System.Drawing.StringAlignment]::Far
        $g.DrawLine($pBorder, $left, ($bottom + 10), $right, ($bottom + 10))
        $g.DrawString("Laporan Proyek CargoTrace | Pemrograman Web 2 - Universitas Malikussaleh", $fFooter, $bGray, $left, ($bottom + 14))
        $g.DrawString("Halaman " + $script:pageNum, $fFooter, $bBlack, (New-RectF $left ($bottom + 14) $cWidth 20), $sfRight)
    }

    $e.HasMorePages = ($script:elemIndex -lt $elements.Count)
})

$printDoc.Print()

if ($logoImg -ne $null) { $logoImg.Dispose() }
if ($erdImg  -ne $null) { $erdImg.Dispose() }
if ($stuImg  -ne $null) { $stuImg.Dispose() }

if (Test-Path $outPdfPath) {
    Copy-Item -Path $outPdfPath -Destination $copyPdfPath -Force
    Write-Host "PDF_GENERATED_SUCCESSFULLY"
    Write-Host ("Path 1: " + $outPdfPath + " (" + (Get-Item $outPdfPath).Length + " bytes)")
    Write-Host ("Path 2: " + $copyPdfPath + " (" + (Get-Item $copyPdfPath).Length + " bytes)")
    Write-Host ("Total Pages: " + $script:pageNum)
} else {
    Write-Error "PDF generation failed."
    exit 1
}
