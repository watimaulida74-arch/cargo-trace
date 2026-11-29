# Code Ownership & Defense Interview Guide (Panduan Wawancara Dosen)

Dokumen ini disusun untuk mempersiapkan mahasiswa menghadapi sesi **Code Ownership Interview** (Slide 19, 20, dan 21) dalam penilaian UAS Web Programming 2.

---

### Q1: Mengapa relasi antara `Shipment` dan `TrackingEvent` menggunakan `hasMany` dan bukan `hasOne`?
**Jawaban Mahasiswa:**
> "Tracking event bersifat **historis dan kumulatif** (Slide 7). Pengiriman logistik internasional melintasi banyak checkpoint (misalnya Gate In, Vessel Loading, Transshipment Hub di Singapura, hingga Customs Inspection di Rotterdam).
> Jika menggunakan `hasOne` atau menimpa kolom lokasi pada tabel `shipments`, kita akan kehilangan rekam jejak audit perjalanan kontainer. Dengan relasi `hasMany`, kita dapat menyusun urutan perjalanan kronologis di timeline, membedakan checkpoint reguler dari titik exception, serta menggambar polyline rute pada peta Leaflet.js."

---

### Q2: Bagaimana sistem mencegah terjadinya status invalid atau transisi status yang tidak logis?
**Jawaban Mahasiswa:**
> "Validasi transisi dikendalikan secara sentral di layer bisnis, tepatnya pada `ShipmentService::isValidTransition()` (Slide 6 & Slide 15).
> Kami mendefinisikan matriks *finite state machine*:
> - `CREATED` hanya boleh ke `BOOKED` atau `CANCELLED`.
> - `BOOKED` hanya boleh ke `PICKED_UP`.
> - `PICKED_UP` hanya boleh ke `IN_TRANSIT` atau `EXCEPTION`.
> - `IN_TRANSIT` hanya boleh ke `DELIVERED` atau `EXCEPTION`.
> - Status terminal seperti `DELIVERED` dan `CANCELLED` memiliki array transisi kosong `[]`, sehingga secara absolut tidak dapat diubah kembali ke status awal. Jika ada request status ilegal (misal langsung lompat dari `CREATED` ke `DELIVERED`), backend melempar `InvalidArgumentException` dan mengembalikan respon HTTP 422."

---

### Q3: Apa akibatnya jika form request validation di controller dihapus?
**Jawaban Mahasiswa:**
> "Jika `FormRequest` validation dihapus:
> 1. **Data Integrity Violation:** Database dapat menerima nilai tanggal arrival yang mendahului departure, bobot muatan negatif, atau ID relasi asing yang tidak eksis di tabel referensi.
> 2. **Security Vulnerability:** Mengakibatkan celah Mass Assignment, di mana pengguna jahat dapat menyuntikkan payload `role=admin` atau `is_delayed=false` secara langsung.
> 3. **API Contract Breakdown:** Klien REST API akan menerima error SQL mentah (500) yang berisiko membocorkan skema database dan *stack trace*, melanggar aturan Slide 13."

---

### Q4: Bagaimana cara mengubah delay threshold sesuai skenario kelompok (Group A, B, atau C)?
**Jawaban Mahasiswa:**
> "Konfigurasi threshold tidak di-hardcode di kode, melainkan dikontrol secara dinamis melalui file `.env` dan `EtaService` (Slide 8 & 23):
> ```env
> CARGOTRACE_ACTIVE_SCENARIO=GROUP_A
> DELAY_THRESHOLD_MEDIUM=12
> ```
> Jika dosen meminta mengubah skenario saat wawancara ke **Group B**:
> Cukup ubah `CARGOTRACE_ACTIVE_SCENARIO=GROUP_B` atau ubah nilai numerik `DELAY_THRESHOLD_MEDIUM=18`.
> `EtaService::calculateDelay()` secara otomatis akan menggunakan ambang batas 18 jam untuk klasifikasi keparahan delay (*Low*, *Medium*, atau *High*)."

---

### Q5: Bagaimana otorisasi (*Authorization*) diterapkan agar Customer tidak bisa melihat pengiriman milik Customer lain?
**Jawaban Mahasiswa:**
> "Otorisasi diterapkan di dua lapis (Slide 5, 13, dan 16):
> 1. **Query Filtering di Controller:**
>    ```php
>    if ($user->isCustomer()) {
>        $query->where('customer_id', $user->id);
>    }
>    ```
> 2. **Backend Policy Check (`ShipmentPolicy::view()`):**
>    Saat mengakses endpoint `/shipments/{id}` atau `/api/shipments/{id}`, sistem memeriksa `$user->id === $shipment->customer_id`. Jika pengguna mencoba mengakses ID milik pihak lain dengan memodifikasi URL, backend segera mengembalikan respon **403 Forbidden**."

---

### Q6: Bagaimana penanganan error saat layanan External Weather API mengalami timeout atau down?
**Jawaban Mahasiswa:**
> "Pada `ExternalApiService::getWeather()`, request dibungkus dalam blok `try-catch` dengan batasan `Http::timeout(5)->retry(2, 200)`. Jika server Open-Meteo tidak merespon atau terjadi gangguan jaringan:
> 1. Error dicatat secara diam-diam di log sistem (`Log::warning`).
> 2. Fungsi tidak melempar uncaught exception, melainkan mengembalikan array fallback maritim yang aman dengan flag `'success' => false`.
> 3. Tampilan dashboard dan peta tetap berjalan mulus tanpa merusak pengalaman pengguna."
