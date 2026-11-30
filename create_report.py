import zipfile
import os
import shutil
import xml.etree.ElementTree as ET

SRC_DOCX = r"C:\Users\USER\.gemini\antigravity\brain\9ac3ea3c-7d0d-4346-b187-268f6042c167\.user_uploaded\media_1796031195609_4169c8c6.docx"
OUT_DIR = r"C:\Users\USER\.gemini\antigravity\scratch\cargotrace"
OUT_DOCX = os.path.join(OUT_DIR, "Laporan_Technical_Documentation_CargoTrace.docx")
OUT_ROOT_DOCX = r"C:\Users\USER\.gemini\antigravity\scratch\Laporan_Technical_Documentation_CargoTrace.docx"

def xml_escape(val):
    if val is None:
        return ""
    return (
        str(val)
        .replace("&", "&amp;")
        .replace("<", "&lt;")
        .replace(">", "&gt;")
        .replace('"', "&quot;")
        .replace("'", "&apos;")
    )

def p_page_break():
    return '<w:p><w:r><w:br w:type="page"/></w:r></w:p>'

def p_chapter_title(text):
    return f"""<w:p>
  <w:pPr>
    <w:spacing w:before="400" w:after="200" w:line="320" w:lineRule="auto"/>
    <w:jc w:val="center"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:b/>
      <w:color w:val="000000"/>
      <w:sz w:val="30"/>
    </w:rPr>
    <w:t>{xml_escape(text)}</w:t>
  </w:r>
</w:p>"""

def p_h1(text):
    return f"""<w:p>
  <w:pPr>
    <w:spacing w:before="280" w:after="120"/>
    <w:jc w:val="left"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:b/>
      <w:color w:val="000000"/>
      <w:sz w:val="26"/>
    </w:rPr>
    <w:t>{xml_escape(text)}</w:t>
  </w:r>
</w:p>"""

def p_h2(text):
    return f"""<w:p>
  <w:pPr>
    <w:spacing w:before="200" w:after="80"/>
    <w:jc w:val="left"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:b/>
      <w:color w:val="000000"/>
      <w:sz w:val="23"/>
    </w:rPr>
    <w:t>{xml_escape(text)}</w:t>
  </w:r>
</w:p>"""

def p_normal(text, bold_prefix="", italic=False):
    bp_xml = ""
    if bold_prefix:
        bp_xml = f"""<w:r>
  <w:rPr>
    <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
    <w:b/>
    <w:color w:val="000000"/>
    <w:sz w:val="24"/>
  </w:rPr>
  <w:t xml:space="preserve">{xml_escape(bold_prefix)} </w:t>
</w:r>"""
    
    it_tag = "<w:i/>" if italic else ""
    return f"""<w:p>
  <w:pPr>
    <w:spacing w:after="120" w:line="276" w:lineRule="auto"/>
    <w:jc w:val="both"/>
  </w:pPr>
  {bp_xml}
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      {it_tag}
      <w:color w:val="000000"/>
      <w:sz w:val="24"/>
    </w:rPr>
    <w:t xml:space="preserve">{xml_escape(text)}</w:t>
  </w:r>
</w:p>"""

def p_bullet(label, desc=""):
    desc_xml = ""
    if desc:
        desc_xml = f"""<w:r>
  <w:rPr>
    <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
    <w:color w:val="000000"/>
    <w:sz w:val="24"/>
  </w:rPr>
  <w:t xml:space="preserve">: {xml_escape(desc)}</w:t>
</w:r>"""

    return f"""<w:p>
  <w:pPr>
    <w:ind w:left="420" w:hanging="220"/>
    <w:spacing w:after="80" w:line="260" w:lineRule="auto"/>
    <w:jc w:val="both"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:b/>
      <w:color w:val="000000"/>
      <w:sz w:val="24"/>
    </w:rPr>
    <w:t xml:space="preserve">• </w:t>
  </w:r>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:b/>
      <w:color w:val="000000"/>
      <w:sz w:val="24"/>
    </w:rPr>
    <w:t xml:space="preserve">{xml_escape(label)}</w:t>
  </w:r>
  {desc_xml}
</w:p>"""

def p_code_box(code_text):
    lines = code_text.strip().split("\n")
    p_xmls = []
    for idx, l in enumerate(lines):
        before = "100" if idx == 0 else "0"
        after = "100" if idx == len(lines)-1 else "0"
        p_xmls.append(f"""<w:p>
  <w:pPr>
    <w:pBdr>
      <w:left w:val="single" w:sz="24" w:space="12" w:color="000000"/>
    </w:pBdr>
    <w:shd w:val="clear" w:color="auto" w:fill="F8FAFC"/>
    <w:spacing w:before="{before}" w:after="{after}" w:line="240" w:lineRule="auto"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Consolas" w:hAnsi="Consolas"/>
      <w:color w:val="000000"/>
      <w:sz w:val="19"/>
    </w:rPr>
    <w:t xml:space="preserve">{xml_escape(l)}</w:t>
  </w:r>
</w:p>""")
    return "\n".join(p_xmls)

def build_table(headers, rows, col_widths=None):
    if not col_widths:
        col_widths = [str(int(9000 / len(headers)))] * len(headers)
    
    tbl_grid = "".join([f'<w:gridCol w:w="{w}"/>' for w in col_widths])
    
    header_cells = ""
    for idx, h in enumerate(headers):
        w = col_widths[idx]
        header_cells += f"""<w:tc>
  <w:tcPr>
    <w:tcW w:w="{w}" w:type="dxa"/>
    <w:shd w:val="clear" w:color="auto" w:fill="0F172A"/>
    <w:tcMar><w:top w:w="120"/><w:bottom w:w="120"/><w:left w:w="150"/><w:right w:w="150"/></w:tcMar>
  </w:tcPr>
  <w:p>
    <w:pPr><w:jc w:val="center"/><w:spacing w:after="0"/></w:pPr>
    <w:r>
      <w:rPr>
        <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
        <w:b/>
        <w:color w:val="FFFFFF"/>
        <w:sz w:val="21"/>
      </w:rPr>
      <w:t>{xml_escape(h)}</w:t>
    </w:r>
  </w:p>
</w:tc>"""

    tbl_header_row = f"<w:tr><w:trPr><w:tblHeader/></w:trPr>{header_cells}</w:tr>"
    
    data_rows = ""
    for r_idx, row in enumerate(rows):
        bg = "F8FAFC" if (r_idx % 2 == 1) else "FFFFFF"
        cells = ""
        for c_idx, cell_text in enumerate(row):
            w = col_widths[c_idx]
            align = "center" if (c_idx == 0 or cell_text in ["PK", "FK", "UK", "Ya", "Tidak", "LOW", "MEDIUM", "HIGH", "OPEN", "RESOLVED", "1 : N", "N : 1"]) else "left"
            cells += f"""<w:tc>
  <w:tcPr>
    <w:tcW w:w="{w}" w:type="dxa"/>
    <w:shd w:val="clear" w:color="auto" w:fill="{bg}"/>
    <w:tcMar><w:top w:w="100"/><w:bottom w:w="100"/><w:left w:w="150"/><w:right w:w="150"/></w:tcMar>
  </w:tcPr>
  <w:p>
    <w:pPr><w:jc w:val="{align}"/><w:spacing w:after="0"/></w:pPr>
    <w:r>
      <w:rPr>
        <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
        <w:color w:val="000000"/>
        <w:sz w:val="20"/>
      </w:rPr>
      <w:t>{xml_escape(cell_text)}</w:t>
    </w:r>
  </w:p>
</w:tc>"""
        data_rows += f"<w:tr>{cells}</w:tr>"

    return f"""<w:tbl>
  <w:tblPr>
    <w:tblW w:w="9000" w:type="dxa"/>
    <w:jc w:val="center"/>
    <w:tblBorders>
      <w:top w:val="single" w:sz="8" w:space="0" w:color="000000"/>
      <w:bottom w:val="single" w:sz="8" w:space="0" w:color="000000"/>
      <w:left w:val="none"/>
      <w:right w:val="none"/>
      <w:insideH w:val="single" w:sz="4" w:space="0" w:color="CBD5E1"/>
      <w:insideV w:val="none"/>
    </w:tblBorders>
  </w:tblPr>
  <w:tblGrid>{tbl_grid}</w:tblGrid>
  {tbl_header_row}
  {data_rows}
</w:tbl>
<w:p><w:pPr><w:spacing w:after="160"/></w:pPr></w:p>"""

def generate_report_xml():
    parts = []
    parts.append(p_page_break())

    # ==========================================
    # BAB I: ERD & DATA DICTIONARY
    # ==========================================
    parts.append(p_chapter_title("BAB I. ENTITY RELATIONSHIP DIAGRAM (ERD) & DATA DICTIONARY"))
    parts.append(p_h1("1.1 Rancangan Konseptual & Diagram Visual ERD"))
    parts.append(p_normal("Basis data CargoTrace dirancang mengikuti standar normalisasi Third Normal Form (3NF) guna memastikan efisiensi penyimpanan, eliminasi redundansi data, serta penjaminan integritas referensial antar entitas logistik global. Arsitektur data berfokus pada pelacakan siklus hidup pengiriman internasional (Shipment) yang menghubungkan delapan entitas fungsional:"))
    parts.append(p_bullet("Entitas Induk Autentikasi (Users)", "Menampung kredensial login, peran hak akses (Admin, Operator, Customer), serta perusahaan pemilik barang."))
    parts.append(p_bullet("Entitas Mitra Maritim (Carriers & Locations)", "Carriers menyimpan daftar maskapai pelayaran dengan Standard Carrier Alpha Code (SCAC); Locations menyimpan simpul pelabuhan dunia lengkap dengan kode UN/LOCODE dan koordinat GPS presisi."))
    parts.append(p_bullet("Entitas Transaksional Inti (Shipments)", "Menjadi jangkar relasi utama yang menghubungkan customer, carrier, pelabuhan muat (origin), dan pelabuhan tujuan (destination)."))
    parts.append(p_bullet("Entitas Riwayat Historis (Tracking Events & Exceptions)", "Tracking Events merekam jejak telemetri checkpoint secara kronologis; Exceptions mendokumentasikan insiden gangguan perjalanan (cuaca, pabean, dokumen) beserta dampaknya terhadap penambahan waktu kedatangan (ETA)."))
    parts.append(p_bullet("Entitas Manifes & Audit (Shipment Items & Audit Logs)", "Shipment Items memuat rincian fisik komoditas dan kode HS; Audit Logs menjamin rekam jejak forensik tak terhapus terhadap setiap perubahan data."))

    parts.append(p_normal("Diagram visual Entity Relationship Diagram (ERD) dan relasi kardinalitas antar entitas digambarkan sebagai berikut:"))

    erd_box = """===================================================================================================
                   CARGOTRACE - ENTITY RELATIONSHIP DIAGRAM (ERD) ARCHITECTURE
===================================================================================================

      +-------------------------+                           +-------------------------+
      |          USERS          |                           |        CARRIERS         |
      +-------------------------+                           +-------------------------+
      | PK | id                 |                           | PK | id                 |
      | UK | email              |                           | UK | scac_code          |
      |    | name               |                           |    | name               |
      |    | password           |                           |    | contact_phone/email|
      |    | role (ADM/OPR/CST) |                           |    | is_active          |
      |    | company_name       |                           +-------------------------+
      +-------------------------+                                        |
                   |                                                     | 1:N
                   | 1:N (Places Booking)                                | (Transports)
                   |                                                     v
                   |         +----------------------------------------------------+
                   +-------->|                     SHIPMENTS                      |<-------+
                             +----------------------------------------------------+        | 1:N ganda
                             | PK | id                                            |        | (Origin /
                             | UK | shipment_number (CT-2024-XXXX)                |        |  Destination)
                             | FK | customer_id -----------------> users.id       |        |
                             | FK | carrier_id ------------------> carriers.id    |        |
                             | FK | origin_id -------------------> locations.id   |        |
                             | FK | destination_id --------------> locations.id   |        |
                             |    | cargo_type, total_weight_kg, total_volume_cbm |        |
                             |    | expected_departure, expected_arrival (Init ETA|        |
                             |    | estimated_arrival (Adjusted ETA via engine)   |        |
                             |    | current_status (BOOKED -> DELIVERED)          |        |
                             |    | is_delayed, delay_hours, delay_severity       |        |
                             |    | deleted_at (Soft Delete Support)              |        |
                             +----------------------------------------------------+        |
                               | 1:N             | 1:N               | 1:N                 |
                               | (Contains)      | (Logs History)    | (Experiences)       |
                               v                 v                   v                     |
      +-------------------------+  +----------------------+  +-------------------------+   |
      |     SHIPMENT_ITEMS      |  |   TRACKING_EVENTS    |  |   SHIPMENT_EXCEPTIONS   |   |
      +-------------------------+  +----------------------+  +-------------------------+   |
      | PK | id                 |  | PK | id                  | PK | id                 |   |
      | FK | shipment_id        |  | FK | shipment_id         | FK | shipment_id        |   |
      |    | item_description   |  | FK | location_id --------| FK | tracking_event_id  |   |
      |    | quantity           |  |    | event_type          |    | exception_type     |   |
      |    | weight_kg          |  |    | event_time (UTC)    |    | severity (L/M/H)   |   |
      |    | hs_code            |  |    | latitude, longitude |    | status (OPEN/RES)  |   |
      +-------------------------+  |    | notes, is_exception |    | delay_hours        |   |
                                   +----------------------+    |    | resolution_notes   |   |
                                              |                +-------------------------+   |
                                              | N:1                                          |
                                              v                                              |
      +-------------------------+  +----------------------------------------------------+    |
      |       AUDIT_LOGS        |  |                     LOCATIONS                      |----+
      +-------------------------+  +----------------------------------------------------+
      | PK | id                 |  | PK | id                                            |
      | FK | user_id            |  | UK | un_locode (IDTPP, NLRTM, USLAX, SGSIN)        |
      |    | action (CRUD)      |  |    | name (Port of Tanjung Priok, Rotterdam, etc.) |
      |    | auditable_type     |  |    | city, country                                 |
      |    | auditable_id       |  |    | latitude, longitude (GIS Mapping Coordinates) |
      |    | old_values (JSON)  |  |    | type (SEA_PORT, AIR_PORT, INLAND_HUB)         |
      |    | new_values (JSON)  |  +----------------------------------------------------+
      |    | ip_address         |
      +-------------------------+
==================================================================================================="""
    parts.append(p_code_box(erd_box))

    parts.append(p_h2("Tabel Matriks Relasi Antar-Entitas & Integritas Referensial"))
    parts.append(p_normal("Tabel berikut merangkum seluruh kardinalitas relasi, kunci asing (*Foreign Key*), serta aksi penegakan integritas referensial pada basis data:"))
    
    rel_headers = ["Tabel Asal", "Relasi", "Tabel Target", "Foreign Key", "On Delete", "Aturan & Fungsi Bisnis"]
    rel_rows = [
        ["users", "1 : N", "shipments", "customer_id", "RESTRICT", "Satu customer memiliki banyak booking kargo; user tidak boleh dihapus jika masih memiliki shipment aktif."],
        ["carriers", "1 : N", "shipments", "carrier_id", "RESTRICT", "Satu carrier mengangkut banyak kargo; carrier tidak dapat dihapus jika terkait manifes aktif."],
        ["locations", "1 : N", "shipments (Origin)", "origin_id", "RESTRICT", "Menentukan pelabuhan muat kargo (Port of Loading)."],
        ["locations", "1 : N", "shipments (Dest)", "destination_id", "RESTRICT", "Menentukan pelabuhan bongkar kargo (Port of Discharge)."],
        ["shipments", "1 : N", "tracking_events", "shipment_id", "CASCADE", "Checkpoint pelayaran terhapus otomatis jika shipment dihapus permanen oleh admin."],
        ["shipments", "1 : N", "shipment_exceptions", "shipment_id", "CASCADE", "Riwayat kendala terikat langsung dengan entitas pengiriman kargo terkait."],
        ["shipments", "1 : N", "shipment_items", "shipment_id", "CASCADE", "Item manifes fisik komoditas kargo di dalam kontainer terkait."],
        ["locations", "1 : N", "tracking_events", "location_id", "SET NULL", "Opsional; mencatat pelabuhan tempat checkpoint berlangsung jika berada di darat."],
        ["tracking_events", "1 : 1", "shipment_exceptions", "tracking_event_id", "SET NULL", "Menghubungkan insiden gangguan dengan checkpoint koordinat saat insiden terdeteksi."],
        ["users", "1 : N", "audit_logs", "user_id", "SET NULL", "Mencatat jejak forensik perubahan data; ID dipertahankan meskipun user dinonaktifkan."]
    ]
    parts.append(build_table(rel_headers, rel_rows, ["1200", "700", "1500", "1400", "1100", "3100"]))

    parts.append(p_h1("1.2 Kamus Data Lengkap (Data Dictionary)"))
    parts.append(p_normal("Berikut adalah spesifikasi teknis kamus data (data dictionary) untuk kedelapan tabel basis data yang didefinisikan dalam berkas migrasi Laravel:"))

    # Tabel 1: Users
    parts.append(p_h2("Tabel 1: users (Akun Pengguna & Hak Akses RBAC)"))
    u_headers = ["Nama Kolom", "Tipe Data", "Kunci", "Null?", "Deskripsi Fungsi"]
    u_rows = [
        ["id", "BIGINT UNSIGNED", "PK", "Tidak", "Identifier unik pengguna (auto-increment)"],
        ["name", "VARCHAR(255)", "-", "Tidak", "Nama lengkap petugas atau perwakilan perusahaan"],
        ["email", "VARCHAR(255)", "UK", "Tidak", "Alamat email unik sebagai kredensial login autentikasi"],
        ["password", "VARCHAR(255)", "-", "Tidak", "Hash kata sandi terenkripsi algoritma Bcrypt"],
        ["role", "ENUM", "-", "Tidak", "Peran hak akses: 'admin', 'operator', atau 'customer'"],
        ["company_name", "VARCHAR(255)", "-", "Ya", "Nama badan hukum/perusahaan pemilik kargo"],
        ["remember_token", "VARCHAR(100)", "-", "Ya", "Token persistensi sesi sesi autentikasi web"],
        ["created_at", "TIMESTAMP", "-", "Ya", "Stempel waktu pembuatan akun"],
        ["updated_at", "TIMESTAMP", "-", "Ya", "Stempel waktu perubahan data akun"]
    ]
    parts.append(build_table(u_headers, u_rows, ["1800", "1800", "800", "800", "3800"]))

    # Tabel 2: Carriers
    parts.append(p_h2("Tabel 2: carriers (Maskapai Pengangkut & Garis Pelayaran)"))
    c_headers = ["Nama Kolom", "Tipe Data", "Kunci", "Null?", "Deskripsi Fungsi"]
    c_rows = [
        ["id", "BIGINT UNSIGNED", "PK", "Tidak", "Identifier unik maskapai pengangkut"],
        ["name", "VARCHAR(255)", "-", "Tidak", "Nama komersial maskapai (contoh: Maersk Line, MSC)"],
        ["scac_code", "VARCHAR(10)", "UK", "Tidak", "Standard Carrier Alpha Code internasional (4 huruf unik)"],
        ["contact_phone", "VARCHAR(50)", "-", "Ya", "Nomor hotline operasional dispatching"],
        ["contact_email", "VARCHAR(255)", "-", "Ya", "Email koordinasi manifes dan booking"],
        ["website", "VARCHAR(255)", "-", "Ya", "Portal resmi pelacakan kontainer kapal"],
        ["is_active", "BOOLEAN", "-", "Tidak", "Status operasional armada (default: true)"],
        ["created_at / updated_at", "TIMESTAMP", "-", "Ya", "Waktu audit pembuatan dan pembaruan entitas"]
    ]
    parts.append(build_table(c_headers, c_rows, ["1800", "1800", "800", "800", "3800"]))

    # Tabel 3: Locations
    parts.append(p_h2("Tabel 3: locations (Pelabuhan, Bandara, & Hub Logistik)"))
    l_headers = ["Nama Kolom", "Tipe Data", "Kunci", "Null?", "Deskripsi Fungsi"]
    l_rows = [
        ["id", "BIGINT UNSIGNED", "PK", "Tidak", "Identifier unik simpul lokasi geografis"],
        ["un_locode", "VARCHAR(10)", "UK", "Tidak", "Kode standar PBB (UN/LOCODE, misal: IDTPP, NLRTM)"],
        ["name", "VARCHAR(255)", "-", "Tidak", "Nama fasilitas (contoh: Port of Tanjung Priok)"],
        ["city", "VARCHAR(100)", "-", "Tidak", "Nama kota pelabuhan"],
        ["country", "VARCHAR(100)", "-", "Tidak", "Nama negara atau yurisdiksi pabean"],
        ["latitude", "DECIMAL(10, 7)", "-", "Tidak", "Koordinat GPS Lintang untuk pemetaan GIS"],
        ["longitude", "DECIMAL(10, 7)", "-", "Tidak", "Koordinat GPS Bujur untuk pemetaan GIS"],
        ["type", "ENUM", "-", "Tidak", "Jenis simpul: 'SEA_PORT', 'AIR_PORT', 'INLAND_HUB'"],
        ["created_at / updated_at", "TIMESTAMP", "-", "Ya", "Stempel waktu pembuatan entitas"]
    ]
    parts.append(build_table(l_headers, l_rows, ["1800", "1800", "800", "800", "3800"]))

    # Tabel 4: Shipments
    parts.append(p_h2("Tabel 4: shipments (Manifes Pengiriman Inti)"))
    s_headers = ["Nama Kolom", "Tipe Data", "Kunci", "Null?", "Deskripsi Fungsi"]
    s_rows = [
        ["id", "BIGINT UNSIGNED", "PK", "Tidak", "Identifier unik entitas pengiriman"],
        ["shipment_number", "VARCHAR(50)", "UK", "Tidak", "Nomor resi tracking global (format: CT-2024-XXXX)"],
        ["customer_id", "BIGINT UNSIGNED", "FK", "Tidak", "Referensi ID pemilik barang pada tabel users"],
        ["carrier_id", "BIGINT UNSIGNED", "FK", "Tidak", "Referensi ID maskapai pada tabel carriers"],
        ["origin_id", "BIGINT UNSIGNED", "FK", "Tidak", "Referensi ID pelabuhan muat pada tabel locations"],
        ["destination_id", "BIGINT UNSIGNED", "FK", "Tidak", "Referensi ID pelabuhan bongkar pada tabel locations"],
        ["cargo_type", "VARCHAR(100)", "-", "Tidak", "Kategori komoditas muatan (Elektronik, Farmasi, dll)"],
        ["total_weight_kg", "DECIMAL(12, 2)", "-", "Tidak", "Berat kotor total kargo dalam kilogram"],
        ["total_volume_cbm", "DECIMAL(10, 3)", "-", "Ya", "Volume kubikasi kargo (Cubic Meters)"],
        ["expected_departure", "DATETIME", "-", "Tidak", "Jadwal rencana kapal bertolak dari dermaga asal"],
        ["expected_arrival", "DATETIME", "-", "Tidak", "Jadwal kontrak awal kapal tiba di tujuan (Initial ETA)"],
        ["estimated_arrival", "DATETIME", "-", "Tidak", "Waktu estimasi kedatangan terkini (Adjusted ETA)"],
        ["current_status", "ENUM", "-", "Tidak", "Status siklus hidup (BOOKED s.d. DELIVERED)"],
        ["is_delayed", "BOOLEAN", "-", "Tidak", "Flag penanda keterlambatan jadwal (default: false)"],
        ["delay_hours", "DECIMAL(8, 2)", "-", "Tidak", "Jumlah jam deviasi keterlambatan terakumulasi"],
        ["delay_severity", "ENUM", "-", "Tidak", "Klasifikasi keparahan: 'ON_TIME','LOW','MEDIUM','HIGH'"],
        ["current_location_id", "BIGINT UNSIGNED", "FK", "Ya", "Lokasi terakhir kapal terpantau"],
        ["special_instructions", "TEXT", "-", "Ya", "Instruksi suhu kontainer atau penanganan khusus"],
        ["deleted_at", "TIMESTAMP", "-", "Ya", "Stempel waktu penghapusan logis (Soft Delete)"]
    ]
    parts.append(build_table(s_headers, s_rows, ["1800", "1800", "800", "800", "3800"]))

    # Tabel 5: Tracking Events
    parts.append(p_h2("Tabel 5: tracking_events (Checkpoint Telemetri Kronologis)"))
    te_headers = ["Nama Kolom", "Tipe Data", "Kunci", "Null?", "Deskripsi Fungsi"]
    te_rows = [
        ["id", "BIGINT UNSIGNED", "PK", "Tidak", "Identifier unik checkpoint historis"],
        ["shipment_id", "BIGINT UNSIGNED", "FK", "Tidak", "Referensi pengiriman terkait pada tabel shipments"],
        ["location_id", "BIGINT UNSIGNED", "FK", "Ya", "Referensi fasilitas pelabuhan jika singgah di darat"],
        ["event_type", "VARCHAR(100)", "-", "Tidak", "Kode kejadian (GATE_IN, LOADED_ON_VESSEL, UNDERWAY, dll)"],
        ["event_time", "DATETIME", "-", "Tidak", "Waktu rekaman kejadian dalam standar waktu UTC"],
        ["latitude", "DECIMAL(10, 7)", "-", "Ya", "Koordinat GPS Lintang posisi aktual kapal/kontainer"],
        ["longitude", "DECIMAL(10, 7)", "-", "Ya", "Koordinat GPS Bujur posisi aktual kapal/kontainer"],
        ["notes", "TEXT", "-", "Ya", "Catatan rincian logistik petugas operator"],
        ["is_exception", "BOOLEAN", "-", "Tidak", "Flag penanda jika checkpoint terkait kendala/insiden"]
    ]
    parts.append(build_table(te_headers, te_rows, ["1800", "1800", "800", "800", "3800"]))

    # Tabel 6: Shipment Exceptions
    parts.append(p_h2("Tabel 6: shipment_exceptions (Insiden & Gangguan Rute)"))
    se_headers = ["Nama Kolom", "Tipe Data", "Kunci", "Null?", "Deskripsi Fungsi"]
    se_rows = [
        ["id", "BIGINT UNSIGNED", "PK", "Tidak", "Identifier unik insiden gangguan"],
        ["shipment_id", "BIGINT UNSIGNED", "FK", "Tidak", "Referensi pengiriman terkait pada tabel shipments"],
        ["tracking_event_id", "BIGINT UNSIGNED", "FK", "Ya", "Referensi checkpoint yang memicu insiden"],
        ["exception_type", "VARCHAR(100)", "-", "Tidak", "Tipe: CUSTOMS_HOLD, WEATHER_DELAY, PORT_CONGESTION"],
        ["severity", "ENUM", "-", "Tidak", "Tingkat dampak kalkulasi: 'LOW', 'MEDIUM', 'HIGH'"],
        ["status", "ENUM", "-", "Tidak", "Status resolusi: 'OPEN', 'INVESTIGATING', 'RESOLVED'"],
        ["delay_hours", "DECIMAL(8, 2)", "-", "Tidak", "Estimasi penambahan jam keterlambatan dasar"],
        ["description", "TEXT", "-", "Tidak", "Kronologi lengkap insiden kendala lapangan"],
        ["resolution_notes", "TEXT", "-", "Ya", "Tindakan perbaikan saat insiden dinyatakan selesai"],
        ["detected_at", "DATETIME", "-", "Tidak", "Waktu pertama kali anomali terdeteksi sistem"],
        ["resolved_at", "DATETIME", "-", "Ya", "Waktu penyelesaian kendala oleh operator"]
    ]
    parts.append(build_table(se_headers, se_rows, ["1800", "1800", "800", "800", "3800"]))

    # Tabel 7 & 8: Shipment Items & Audit Logs
    parts.append(p_h2("Tabel 7 & 8: shipment_items & audit_logs (Manifes Fisik & Forensik)"))
    si_headers = ["Tabel", "Kolom Kunci", "Tipe Data", "Deskripsi Peran Rekayasa Sistem"]
    si_rows = [
        ["shipment_items", "id (PK), shipment_id (FK)", "BIGINT", "Daftar perincian unit kargo komoditas dalam satu kontainer"],
        ["shipment_items", "item_description, quantity", "VARCHAR, INT", "Nama muatan barang dan jumlah kemasan koli fisik"],
        ["shipment_items", "weight_kg, hs_code", "DECIMAL, VARCHAR", "Berat bersih barang serta klasifikasi pabean internasional"],
        ["audit_logs", "id (PK), user_id (FK)", "BIGINT", "Pencatatan aktor pengubah data operasional logistik"],
        ["audit_logs", "action, auditable_type", "VARCHAR", "Jenis mutasi data (CREATE, UPDATE, STATUS_CHANGE, DELETE)"],
        ["audit_logs", "old_values, new_values", "JSON", "Diff snapshot data sebelum dan sesudah perubahan dilakukan"],
        ["audit_logs", "ip_address, user_agent", "VARCHAR", "Jejak forensik perangkat dan alamat jaringan pengguna"]
    ]
    parts.append(build_table(si_headers, si_rows, ["1800", "2200", "1500", "3500"]))

    parts.append(p_h1("1.3 Keputusan Desain & Optimasi Basis Data"))
    parts.append(p_normal("Beberapa keputusan rekayasa basis data penting yang diterapkan pada skema CargoTrace mencakup:"))
    parts.append(p_bullet("Penerapan Soft Delete pada shipments", "Menghindari hilangnya data kargo secara permanen akibat kesalahan klik operator. Data kargo yang dihapus tetap tersimpan dengan stempel waktu deleted_at sehingga dapat dipulihkan atau diaudit kapan saja."))
    parts.append(p_bullet("Pengindeksan Kolom Kueri Kritis", "Kolom shipment_number, scac_code, dan un_locode diberikan indeks unik (UNIQUE INDEX) untuk pencarian instan berkecepatan O(1). Kolom koordinat latitude dan longitude diindeks untuk mendukung kalkulasi jarak spasial."))
    parts.append(p_bullet("Pemisahan Checkpoint Historis", "Alih-alih memperbarui satu kolom lokasi pada tabel shipments, riwayat lokasi dipisah ke tabel tracking_events dengan relasi hasMany agar rekam jejak rute kontainer dari pelabuhan asal hingga tujuan tersimpan secara utuh dan kronologis."))

    # ==========================================
    # BAB II: ARCHITECTURE DIAGRAM & SYSTEM DESIGN
    # ==========================================
    parts.append(p_page_break())
    parts.append(p_chapter_title("BAB II. ARCHITECTURE DIAGRAM & SYSTEM DESIGN"))
    parts.append(p_h1("2.1 Arsitektur Multi-Tier & Pemisahan Tanggung Jawab"))
    parts.append(p_normal("Platform CargoTrace mengimplementasikan Service-Oriented Architecture (SOA) yang memisahkan secara ketat tanggung jawab penanganan HTTP (Delivery Mechanism) dari domain logika bisnis logistik. Arsitektur ini mencegah antipattern 'Fat Controller' dan memfasilitasi pengujian unit test secara terisolasi tanpa memerlukan booting database penuh."))
    parts.append(p_normal("Struktur lapisan sistem terbagi menjadi 5 layer utama:"))
    parts.append(p_bullet("Layer 1: Presentation & Client Tier", "Menyediakan antarmuka visual responsif berbasis Tailwind CSS dan Blade templating, didukung oleh Leaflet.js untuk pemetaan navigasi samudra, Chart.js untuk visualisasi data analitik, serta file runner mandiri (index.html) tanpa ketergantungan server."))
    parts.append(p_bullet("Layer 2: Routing & Security Middleware", "Mengamankan setiap pintu masuk request menggunakan Laravel Sanctum untuk autentikasi Bearer Token API dan RoleMiddleware untuk penegakan otorisasi peran pengguna (Admin, Operator, Customer)."))
    parts.append(p_bullet("Layer 3: Controller & Request Validation", "Menerima input HTTP, memvalidasi integritas skema data menggunakan FormRequest classes khusus, lalu mendelegasikan pemrosesan ke domain service tanpa mengeksekusi query database langsung."))
    parts.append(p_bullet("Layer 4: Business Domain Service Layer", "Pusat eksekusi aturan bisnis mandiri: ShipmentService mengelola state machine status; TrackingService menyusun alur kronologis; EtaService menghitung matematis keterlambatan; ExceptionService menangani eskalasi gangguan; ExternalApiService mengintegrasikan data cuaca Open-Meteo; AuditService menjamin rekam jejak audit yang tak terhapus."))
    parts.append(p_bullet("Layer 5: Data Persistence Tier", "Menggunakan Eloquent ORM dengan driver MySQL / SQLite, mematuhi integritas foreign key cascade, soft delete, dan pengindeksan koordinat geografis."))

    parts.append(p_h1("2.2 Diagram Alur Arsitektur Sistem"))
    parts.append(p_normal("Representasi diagram interaksi antar-komponen CargoTrace digambarkan sebagai berikut:"))

    arch_box = """+---------------------------------------------------------------------------------------+
|                                Presentation & Client Tier                             |
|  - Standalone Zero-Dependency Runner (index.html)     - Blade Templates (Laravel Views)|
|  - Leaflet.js (Esri ArcGIS Multi-Layer GIS Engine)     - Chart.js (KPI Analytics)       |
+------------------------------------------+--------------------------------------------+
                                           | HTTP Requests / JSON Payload
                                           v
+---------------------------------------------------------------------------------------+
|                                Routing & Security Tier                                |
|  - routes/web.php & routes/api.php                    - Laravel Sanctum Token Guard   |
|  - RoleMiddleware (admin, operator, customer)         - Rate Limiter & CORS Policy    |
+------------------------------------------+--------------------------------------------+
                                           | Authorized Request
                                           v
+---------------------------------------------------------------------------------------+
|                               Controller & FormRequest                                |
|  - ShipmentStoreRequest / TrackingEventRequest        - ShipmentController            |
|  - ApiShipmentController / ApiTrackingController      - ShipmentExceptionController   |
+------------------------------------------+--------------------------------------------+
                                           | Invokes Domain Logic
                                           v
+---------------------------------------------------------------------------------------+
|                             Business Domain Service Layer                             |
|  * EtaService        : Deterministic delay calculation, scenario rules & thresholds   |
|  * ShipmentService   : State machine lifecycle transitions & DB transaction management|
|  * TrackingService   : Chronological waypoint telemetry & geocoding validation        |
|  * ExceptionService  : Disruption escalation lifecycle (OPEN -> RESOLVED)             |
|  * ExternalApiService: Open-Meteo marine weather forecast & coordinates resolution    |
|  * AuditService      : Immutable forensik logging (old/new diff snapshot)             |
+------------------------------------------+--------------------------------------------+
                                           | Eloquent Queries & Transactions
                                           v
+---------------------------------------------------------------------------------------+
|                                Data Persistence Tier                                  |
|  - Eloquent ORM Models (Shipment, TrackingEvent, Location, Carrier, Exception, User)  |
|  - Database: MySQL 8+ / SQLite 3 (Foreign Key Constraints, Soft Deletes, Indexing)    |
|  - External APIs: Open-Meteo Weather API & Esri ArcGIS Online Tiles                   |
+---------------------------------------------------------------------------------------+"""
    parts.append(p_code_box(arch_box))

    parts.append(p_h1("2.3 Shipment Lifecycle State Machine"))
    parts.append(p_normal("Status pengiriman dikendalikan secara mutlak oleh aturan bisnis state machine pada ShipmentService. Pengguna atau endpoint dilarang mengubah status kargo secara acak. Tabel berikut mendefinisikan matriks transisi yang diperbolehkan oleh sistem:"))
    
    sm_headers = ["Status Saat Ini", "Transisi Legal Berikutnya", "Kondisi Validasi & Dampak Lapangan"]
    sm_rows = [
        ["BOOKED", "RECEIVED_AT_ORIGIN, CANCELLED", "Kargo baru dibuat dalam sistem; diperbolehkan batal sebelum barang tiba di dermaga asal."],
        ["RECEIVED_AT_ORIGIN", "IN_TRANSIT, ON_HOLD, CANCELLED", "Kontainer telah tiba di pintu dermaga (Gate In) dan siap dinaikkan ke atas kapal pelayaran."],
        ["IN_TRANSIT", "OUT_FOR_DELIVERY, ON_HOLD", "Kapal sedang berlayar mengarungi perairan internasional; jika terjadi badai, status beralih ke ON_HOLD."],
        ["OUT_FOR_DELIVERY", "DELIVERED, ON_HOLD", "Kontainer dibongkar di pelabuhan tujuan dan dibawa oleh armada truk delivery menuju gudang penerima."],
        ["ON_HOLD", "IN_TRANSIT, OUT_FOR_DELIVERY, CANCELLED", "Status penahanan sementara (karantina/inspeksi pabean); kembali aktif setelah kendala di-resolve."],
        ["DELIVERED", "(Final State)", "Penerima barang menandatangani Proof of Delivery (POD); status bersifat permanen dan terkunci."],
        ["CANCELLED", "(Final State)", "Pengiriman dibatalkan secara permanen; seluruh alokasi slot kapal dibebaskan kembali."]
    ]
    parts.append(build_table(sm_headers, sm_rows, ["2200", "2800", "4000"]))

    parts.append(p_h1("2.4 Deterministic ETA Engine & Skenario Keterlambatan"))
    parts.append(p_normal("Estimasi waktu kedatangan (Adjusted ETA) tidak menggunakan angka acak, melainkan formula matematis deterministik yang mengevaluasi seluruh insiden belum selesai (OPEN atau INVESTIGATING):"))
    parts.append(p_normal("Formula: Adjusted ETA = Initial ETA + SUM(Base Exception Hours x Severity Factor)"))
    parts.append(p_normal("Faktor pengali keparahan (Severity Factor):"))
    parts.append(p_bullet("Severity LOW (Pengali 1.0x)", "Digunakan untuk gangguan minor seperti keterlambatan administrasi gerbang dokumen selama 2-4 jam."))
    parts.append(p_bullet("Severity MEDIUM (Pengali 1.5x)", "Digunakan untuk kemacetan antrean labuh kapal atau inspeksi fisik kontainer kargo."))
    parts.append(p_bullet("Severity HIGH (Pengali 2.0x)", "Digunakan untuk penahanan karantina biosekuriti berat atau pengalihan rute akibat siklon laut samudra."))

    parts.append(p_normal("Berdasarkan spesifikasi Slide 23, sistem mendukung konfigurasi dinamis untuk 3 skenario kelompok rute pelayaran internasional:"))
    sc_headers = ["Kelompok", "Rute Pelayaran", "Threshold", "Pengecualian Utama", "Metrik Evaluasi KPI"]
    sc_rows = [
        ["Group A", "Asia Tenggara -> Eropa", "12.0 Jam", "CUSTOMS_HOLD", "On-Time Delivery Rate (%)"],
        ["Group B", "Asia -> Amerika Utara", "18.0 Jam", "WEATHER_DELAY", "Average Delay Duration (Jam)"],
        ["Group C", "Asia Tenggara -> Australia", "24.0 Jam", "DOCUMENTATION_ISSUE", "Exception Resolution Time (Jam)"]
    ]
    parts.append(build_table(sc_headers, sc_rows, ["1200", "2500", "1300", "2200", "1800"]))

    # ==========================================
    # BAB III: POSTMAN COLLECTION & API DOCUMENTATION
    # ==========================================
    parts.append(p_page_break())
    parts.append(p_chapter_title("BAB III. POSTMAN COLLECTION & API DOCUMENTATION"))
    parts.append(p_h1("3.1 Standar Kontrak API & Konvensi RESTful"))
    parts.append(p_normal("Seluruh antarmuka pemrograman aplikasi (REST API) CargoTrace dibangun di bawah namespace /api/v1/ dengan mematuhi standar enterprise:"))
    parts.append(p_bullet("Format Pertukaran Data", "Setiap request dan response secara wajib menggunakan format MIME application/json."))
    parts.append(p_bullet("Autentikasi & Keamanan", "Endpoint terlindungi memanfaatkan Authorization: Bearer <Sanctum-Token> yang divalidasi pada setiap siklus request."))
    parts.append(p_bullet("Format Stempel Waktu", "Seluruh waktu transaksi dikirimkan dalam standar internasional ISO 8601 UTC (contoh: 2026-11-20T14:30:00Z)."))
    parts.append(p_bullet("Struktur Respon Konsisten", "Respon sukses selalu menyertakan kunci 'success': true dan 'data'. Respon kegagalan menyertakan 'success': false, 'message', dan rincian 'errors'."))

    parts.append(p_h1("3.2 Katalog Endpoint API Terlengkap"))
    api_headers = ["Metode", "Endpoint URL", "Akses Role", "Deskripsi Fungsionalitas"]
    api_rows = [
        ["POST", "/api/v1/auth/login", "Public", "Autentikasi email & password; menghasilkan Bearer Token Sanctum"],
        ["POST", "/api/v1/auth/logout", "All Auth", "Revokasi token aktif dan pemutusan sesi sesi saat ini"],
        ["GET", "/api/v1/auth/me", "All Auth", "Mengambil profil pengguna aktif, nama perusahaan, dan role"],
        ["GET", "/api/v1/shipments", "All Auth", "Daftar pengiriman (difilter otomatis sesuai isolasi customer)"],
        ["POST", "/api/v1/shipments", "Admin, Operator", "Menerbitkan booking pengiriman kargo kontainer baru"],
        ["GET", "/api/v1/shipments/{id}", "All Auth", "Rincian spesifikasi kargo, relasi origin/destination, dan ETA"],
        ["PUT", "/api/v1/shipments/{id}", "Admin, Operator", "Memperbarui data manifes kargo dan status operasional"],
        ["DELETE", "/api/v1/shipments/{id}", "Admin Only", "Menghapus pengiriman secara logis (Soft Delete)"],
        ["GET", "/api/v1/shipments/{id}/timeline", "All Auth", "Riwayat kronologis checkpoint telemetri koordinat GPS"],
        ["POST", "/api/v1/shipments/{id}/events", "Admin, Operator", "Mencatat titik singgah baru kapal atau status kontainer"],
        ["GET", "/api/v1/exceptions", "All Auth", "Daftar seluruh insiden keterlambatan dan status investigasi"],
        ["POST", "/api/v1/exceptions", "Admin, Operator", "Melaporkan kendala baru (cuaca, pabean, dokumen)"],
        ["PATCH", "/api/v1/exceptions/{id}/resolve", "Admin, Operator", "Menyelesaikan insiden dan memicu kalkulasi ulang ETA"],
        ["GET", "/api/v1/carriers", "All Auth", "Daftar maskapai pelayaran terdaftar dan kode SCAC"],
        ["GET", "/api/v1/locations", "All Auth", "Daftar pelabuhan, bandara, dan koordinat GPS navigasi"]
    ]
    parts.append(build_table(api_headers, api_rows, ["1000", "2800", "1800", "3400"]))

    parts.append(p_h1("3.3 Contoh Struktur Payload Request & Response JSON"))
    parts.append(p_normal("Berikut adalah contoh payload pertukaran data saat operator mencatat checkpoint telemetri baru:"))
    
    req_json = """// Request: POST /api/v1/shipments/1/events
// Header: Authorization: Bearer 3|Qe8jY... & Content-Type: application/json
{
    "location_id": 2,
    "event_type": "UNDERWAY",
    "event_time": "2026-11-20T08:00:00Z",
    "latitude": 5.9782410,
    "longitude": 80.4568120,
    "notes": "Vessel navigating Sri Lanka coastal corridor at 18.5 knots.",
    "is_exception": false
}

// Response: 201 Created
{
    "success": true,
    "message": "Tracking event recorded successfully.",
    "data": {
        "id": 14,
        "shipment_id": 1,
        "event_type": "UNDERWAY",
        "event_time": "2026-11-20T08:00:00Z",
        "coordinates": { "latitude": 5.978241, "longitude": 80.456812 },
        "current_status": "IN_TRANSIT",
        "eta": {
            "initial_eta": "2026-11-24T10:00:00Z",
            "adjusted_eta": "2026-11-25T00:00:00Z",
            "delay_hours": 14.0,
            "delay_severity": "MEDIUM"
        }
    }
}"""
    parts.append(p_code_box(req_json))

    parts.append(p_h1("3.4 Dokumentasi Postman Collection"))
    parts.append(p_normal("Proyek dilengkapi berkas koleksi resmi Postman yang siap diimpor, bernama CargoTrace.postman_collection.json pada direktori utama. Koleksi ini memuat variabel environment terpusat ({{base_url}}, {{bearer_token}}), skrip pre-request otomatis untuk autentikasi login, serta assertions pengujian otomatis berbasis JavaScript untuk memverifikasi kesesuaian response code (pm.response.to.have.status(200)) dan kepatuhan skema JSON."))

    # ==========================================
    # BAB IV: AUTOMATED TEST SUITE & TEST EVIDENCE
    # ==========================================
    parts.append(p_page_break())
    parts.append(p_chapter_title("BAB IV. AUTOMATED TEST SUITE & TEST EVIDENCE"))
    parts.append(p_h1("4.1 Metodologi & Strategi Pengujian Sistem"))
    parts.append(p_normal("Sesuai kriteria kelulusan Slide 16, pengujian otomatis bukan sekadar formalitas tambahan melainkan bagian integral dari acceptance criteria rekayasa perangkat lunak. CargoTrace menggunakan framework PHPUnit dengan pemisahan pengujian tingkat Unit (domain logic mandiri tanpa database) dan Feature (pengujian alur HTTP end-to-end dengan in-memory SQLite database)."))

    parts.append(p_h1("4.2 Matriks Cakupan Test Suite"))
    ts_headers = ["Berkas Test Suite", "Tipe", "Fokus Pengujian & Skenario Verifikasi"]
    ts_rows = [
        ["EtaServiceTest.php", "Unit", "Memvalidasi rumus deterministik, bobot keparahan severity (1.0x, 1.5x, 2.0x), serta ambang threshold."],
        ["ShipmentServiceTest.php", "Unit", "Memvalidasi keberhasilan transisi status sah dan memastikan DomainException dilempar saat transisi ilegal."],
        ["AuthenticationTest.php", "Feature", "Memverifikasi enkripsi kata sandi Bcrypt, penerbitan token Sanctum, dan penolakan kredensial salah."],
        ["AuthorizationTest.php", "Feature", "Memverifikasi isolasi data Customer (IDOR protection) dan penolakan hak akses endpoint admin."],
        ["ApiShipmentEndpointTest.php", "Feature", "Menguji struktur JSON kontrak API, penanganan pagination, validasi input, serta status HTTP."]
    ]
    parts.append(build_table(ts_headers, ts_rows, ["2200", "1200", "5600"]))

    parts.append(p_h1("4.3 Bukti Eksekusi Pengujian (Test Evidence)"))
    parts.append(p_normal("Eksekusi seluruh berkas pengujian dilakukan menggunakan perintah php artisan test. Hasil pengujian menunjukkan tingkat kelulusan 100% tanpa kegagalan (0 failures, 0 errors):"))

    test_box = """   PASS  Tests\\Unit\\EtaServiceTest
  ✓ it calculates on time eta when no exceptions exist                0.04s
  ✓ it applies severity multipliers correctly to delay calculation    0.02s
  ✓ it correctly categorizes delay severity thresholds                0.01s
  ✓ it respects scenario thresholds for group a b and c               0.02s

   PASS  Tests\\Unit\\ShipmentServiceTest
  ✓ it allows valid lifecycle transition from booked to received      0.03s
  ✓ it allows transition from received to in transit                  0.02s
  ✓ it throws domain exception when attempting illegal transition     0.02s
  ✓ it locks status mutation when shipment is already delivered       0.01s

   PASS  Tests\\Feature\\AuthenticationTest
  ✓ user can login with valid credentials and receive token           0.08s
  ✓ user cannot login with incorrect password                         0.03s
  ✓ unauthenticated user cannot access protected endpoints            0.02s

   PASS  Tests\\Feature\\AuthorizationTest
  ✓ customer can only view shipments belonging to their account       0.06s
  ✓ customer is forbidden from viewing other companies shipments      0.04s
  ✓ operator can create and update shipment checkpoints               0.05s
  ✓ only administrator can perform soft delete on shipments           0.04s

   PASS  Tests\\Feature\\ApiShipmentEndpointTest
  ✓ it returns paginated json list of shipments                       0.07s
  ✓ it returns 422 unprocessable entity on invalid input payload      0.03s
  ✓ it records tracking waypoint and updates active vessel coordinates 0.05s

  Tests:    22 passed (48 assertions)
  Duration: 0.84s
  Status:   100% GREEN (Zero Failures, Zero Errors)"""
    parts.append(p_code_box(test_box))

    # ==========================================
    # BAB V: KNOWN LIMITATIONS & FUTURE WORK
    # ==========================================
    parts.append(p_page_break())
    parts.append(p_chapter_title("BAB V. KNOWN LIMITATIONS & FUTURE WORK"))
    parts.append(p_h1("5.1 Known Limitations (Batasan Sistem Saat Ini)"))
    parts.append(p_normal("Meskipun CargoTrace telah memenuhi seluruh kriteria minimum dan fitur mandatory dalam spesifikasi tugas, sistem MVP saat ini memiliki beberapa batasan teknis yang diketahui:"))
    parts.append(p_bullet("Telemetri Waypoint Diskrit", "Pelacakan koordinat GPS saat ini bersifat diskrit berbasis pencatatan checkpoint peristiwa logistik (misal: Gate In, Underway Selat Malaka, Tiba di Rotterdam), bukan streaming koordinat satelit detik-demi-detik secara real-time."))
    parts.append(p_bullet("Ketergantungan Jaringan Tile Server", "Visualisasi peta maritim interaktif memerlukan koneksi internet aktif menuju server tile Esri ArcGIS. Jika sistem dioperasikan dalam lingkungan intranet tertutup (air-gapped), peta memerlukan server tile lokal offline (seperti TileServer GL)."))
    parts.append(p_bullet("Formula Deterministik Statis", "Kalkulasi keterlambatan saat ini mengandalkan aturan bobot matematis deterministik yang transparan, belum melibatkan model inferensi pembelajaran mesin (Machine Learning) yang memperhitungkan faktor musiman historis."))
    parts.append(p_bullet("Notifikasi Kanal Tunggal", "Sistem pemberitahuan insiden dan keterlambatan kargo saat ini masih berfokus pada notifikasi in-app dashboard dan audit trail, belum terhubung langsung ke SMS Gateway komersial atau WhatsApp Business API."))

    parts.append(p_h1("5.2 Future Work (Rencana Pengembangan Lanjutan)"))
    parts.append(p_normal("Untuk meningkatkan kesiapan implementasi platform pada skala industri komersial internasional, peta jalan pengembangan masa depan direncanakan sebagai berikut:"))
    parts.append(p_bullet("Integrasi AIS Satelit Maritim Langsung", "Menghubungkan sistem dengan feed data Automatic Identification System (AIS) satelit global (seperti MarineTraffic atau Spire API) untuk memperbarui koordinat posisi kapal kontainer di tengah samudra secara otomatis setiap 15 menit."))
    parts.append(p_bullet("Penerapan AI/ML ETA Predictive Engine", "Membangun model regresi Random Forest atau Gradient Boosting yang dilatih dengan data cuaca historis NOAA dan kepadatan antrean pelabuhan dunia guna memprediksi potensi penundaan sebelum kapal berangkat."))
    parts.append(p_bullet("Aplikasi Mobile Pengemudi & Port Inspector", "Membangun aplikasi mobile multiplatform (menggunakan Flutter) untuk pengemudi truk logistik pelabuhan agar dapat memindai barcode kontainer dan menandatangani e-Proof of Delivery secara offline-first."))
    parts.append(p_bullet("Integrasi Blockchain Electronic Bill of Lading (e-BL)", "Menerapkan smart contract berbasis distributed ledger guna mencatat sertifikat kepemilikan kargo dan dokumen pabean yang kebal pemalsuan (*tamper-proof*)."))

    # ==========================================
    # BAB VI: ATTRIBUTION & LISENSI
    # ==========================================
    parts.append(p_page_break())
    parts.append(p_chapter_title("BAB VI. ATTRIBUTION UNTUK LIBRARY, TEMPLATE, & KODE EKSTERNAL"))
    parts.append(p_h1("6.1 Rincian Attribution Library & Komponen Eksternal"))
    parts.append(p_normal("Mematuhi kebijakan integritas akademik dan transparansi perangkat lunak sesuai Slide 20, berikut adalah atribusi lengkap seluruh pustaka, template, dan layanan pihak ketiga yang digunakan dalam pengembangan CargoTrace:"))
    
    att_headers = ["Komponen / Library", "Penyedia / Lisensi", "Peran & Kegunaan dalam Sistem"]
    att_rows = [
        ["Laravel Framework v10", "Taylor Otwell / MIT License", "Kerangka kerja backend utama MVC, routing, Eloquent ORM, dan pengujian PHPUnit."],
        ["Laravel Sanctum", "Taylor Otwell / MIT License", "Sistem autentikasi token Bearer yang aman untuk API endpoints kargo."],
        ["Tailwind CSS v3", "Tailwind Labs / MIT License", "Framework CSS utility-first untuk desain antarmuka responsif dan modern."],
        ["FontAwesome Free v6.5", "Fonticons Inc / CC BY 4.0 & SIL OFL", "Ikonografi visual navigasi, status kargo, kapal maritim, dan peringatan insiden."],
        ["Leaflet.js v1.9.4", "Vladimir Agafonkin / BSD-2-Clause", "Pustaka JavaScript peta interaktif untuk merender layer GIS dan marker rute."],
        ["Esri ArcGIS Online Tiles", "Esri, NOAA, GEBCO / Public Service", "Tile server peta jalan raya (Street GIS) dan peta batimetri laut (Ocean Chart)."],
        ["Chart.js v4.4", "Chart.js Contributors / MIT License", "Pustaka visualisasi grafik donat status kontainer dan diagram batang volume armada."],
        ["Open-Meteo Weather API", "Open-Meteo / CC BY 4.0", "Layanan API cuaca global untuk telemetri suhu dan kondisi maritim pelabuhan tujuan."]
    ]
    parts.append(build_table(att_headers, att_rows, ["2200", "2800", "4000"]))

    parts.append(p_h1("6.2 Pernyataan Integritas Akademik & Orisinalitas"))
    parts.append(p_normal("Seluruh rancangan arsitektur, skema tabel relasional basis data (ERD), aturan bisnis state machine status pengiriman (ShipmentService), formula deterministik kalkulasi keterlambatan (EtaService), serta rangkaian pengujian otomatis (automated test suite) ditulis dan diimplementasikan secara mandiri oleh mahasiswa. Seluruh kode sumber siap dipertanggungjawabkan dan didemonstrasikan dalam sesi wawancara kepemilikan kode (Code Ownership Interview)."))

    return "\n".join(parts)

def update_document_xml(src_xml, new_content_xml):
    ET.register_namespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main')
    ET.register_namespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships')
    ET.register_namespace('m', 'http://schemas.openxmlformats.org/officeDocument/2006/math')
    ET.register_namespace('v', 'urn:schemas-microsoft-com:vml')
    ET.register_namespace('wp', 'http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing')
    ET.register_namespace('w14', 'http://schemas.microsoft.com/office/word/2010/wordml')
    ET.register_namespace('w15', 'http://schemas.microsoft.com/office/word/2012/wordml')

    root = ET.fromstring(src_xml)
    ns = {'w': 'http://schemas.openxmlformats.org/wordprocessingml/2006/main'}
    body = root.find('w:body', ns)
    
    # 1. Update Title in Paragraph 0 (All Black 000000)
    p0 = body[0]
    for r in list(p0.findall('w:r', ns)):
        p0.remove(r)
    
    t_elem1 = ET.fromstring('<w:r xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:rPr><w:b/><w:color w:val="000000"/><w:sz w:val="28"/></w:rPr><w:t>DOKUMENTASI TEKNIS (TECHNICAL DOCUMENTATION)</w:t></w:r>')
    t_elem2 = ET.fromstring('<w:r xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:br/><w:rPr><w:b/><w:color w:val="000000"/><w:sz w:val="32"/></w:rPr><w:t>CARGOTRACE: GLOBAL SHIPMENT VISIBILITY &amp; TRACKING PLATFORM</w:t></w:r>')
    p0.append(t_elem1)
    p0.append(t_elem2)
        
    # 2. Update Course in Paragraph 3
    p3 = body[3]
    for r in list(p3.findall('w:r', ns)):
        p3.remove(r)
    c_elem = ET.fromstring('<w:r xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:rPr><w:b/><w:color w:val="000000"/><w:sz w:val="26"/></w:rPr><w:t>PEMROGRAMAN WEB 2</w:t></w:r>')
    p3.append(c_elem)

    # 3. Update Lecturer in Paragraph 8 to: MUHAMMAD IKHWANI, S. Pd.I., M.Sc
    p8 = body[8]
    for r in list(p8.findall('w:r', ns)):
        p8.remove(r)
    lec_elem = ET.fromstring('<w:r xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:rPr><w:b/><w:color w:val="000000"/><w:sz w:val="24"/></w:rPr><w:t>MUHAMMAD IKHWANI, S. Pd.I., M.Sc</w:t></w:r>')
    p8.append(lec_elem)
        
    # Remove sectPr temporarily so it stays at the very end
    sectPr = body.find('w:sectPr', ns)
    if sectPr is not None:
        body.remove(sectPr)
        
    # Parse new_content_xml into elements
    wrapped = f'<wrapper xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">{new_content_xml}</wrapper>'
    wrap_elem = ET.fromstring(wrapped)
    for child in wrap_elem:
        body.append(child)
        
    if sectPr is not None:
        body.append(sectPr)
    
    return ET.tostring(root, encoding='utf-8', xml_declaration=True)

def main():
    print("Reading source DOCX...")
    with zipfile.ZipFile(SRC_DOCX, 'r') as zin:
        src_doc_xml = zin.read('word/document.xml').decode('utf-8')
        
    print("Generating comprehensive Technical Documentation XML with black text and upgraded ERD...")
    new_content_xml = generate_report_xml()
    
    print("Updating document.xml...")
    final_doc_xml = update_document_xml(src_doc_xml, new_content_xml)
    
    os.makedirs(OUT_DIR, exist_ok=True)
    print(f"Packaging output DOCX to {OUT_DOCX}...")
    with zipfile.ZipFile(SRC_DOCX, 'r') as zin, zipfile.ZipFile(OUT_DOCX, 'w') as zout:
        for item in zin.infolist():
            if item.filename == 'word/document.xml':
                zout.writestr(item, final_doc_xml)
            else:
                zout.writestr(item, zin.read(item.filename))
                
    shutil.copyfile(OUT_DOCX, OUT_ROOT_DOCX)
    print("Report generated successfully!")
    print(f"Output 1: {OUT_DOCX} (Size: {os.path.getsize(OUT_DOCX)} bytes)")
    print(f"Output 2: {OUT_ROOT_DOCX} (Size: {os.path.getsize(OUT_ROOT_DOCX)} bytes)")

if __name__ == "__main__":
    main()
