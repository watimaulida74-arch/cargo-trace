import zipfile
import os
import shutil
import xml.etree.ElementTree as ET

SRC_DOCX = r"C:\Users\USER\.gemini\antigravity\brain\9ac3ea3c-7d0d-4346-b187-268f6042c167\.user_uploaded\media_1796031195609_4169c8c6.docx"
OUT_DIR = r"C:\Users\USER\.gemini\antigravity\scratch\cargotrace"
OUT_DOCX = os.path.join(OUT_DIR, "Laporan_Proyek_CargoTrace_WebProgramming2.docx")
OUT_ROOT_DOCX = r"C:\Users\USER\.gemini\antigravity\scratch\Laporan_Proyek_CargoTrace_WebProgramming2.docx"
ERD_PNG_PATH = os.path.join(OUT_DIR, "erd_diagram.png")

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
    <w:spacing w:before="240" w:after="180" w:line="360" w:lineRule="auto"/>
    <w:jc w:val="center"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:b/>
      <w:color w:val="000000"/>
      <w:sz w:val="28"/>
    </w:rPr>
    <w:t>{xml_escape(text)}</w:t>
  </w:r>
</w:p>"""

def p_h1(text):
    return f"""<w:p>
  <w:pPr>
    <w:spacing w:before="220" w:after="100" w:line="360" w:lineRule="auto"/>
    <w:jc w:val="left"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:b/>
      <w:color w:val="000000"/>
      <w:sz w:val="24"/>
    </w:rPr>
    <w:t>{xml_escape(text)}</w:t>
  </w:r>
</w:p>"""

def p_h2(text):
    return f"""<w:p>
  <w:pPr>
    <w:spacing w:before="160" w:after="80" w:line="360" w:lineRule="auto"/>
    <w:jc w:val="left"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:b/>
      <w:color w:val="000000"/>
      <w:sz w:val="24"/>
    </w:rPr>
    <w:t>{xml_escape(text)}</w:t>
  </w:r>
</w:p>"""

def p_normal(text, indent=False, italic=False):
    ind_xml = '<w:ind w:firstLine="480"/>' if indent else ''
    it_tag = "<w:i/>" if italic else ""
    return f"""<w:p>
  <w:pPr>
    {ind_xml}
    <w:spacing w:after="120" w:line="360" w:lineRule="auto"/>
    <w:jc w:val="both"/>
  </w:pPr>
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

def p_numbered(num_str, text):
    return f"""<w:p>
  <w:pPr>
    <w:ind w:left="420" w:hanging="280"/>
    <w:spacing w:after="80" w:line="360" w:lineRule="auto"/>
    <w:jc w:val="both"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:color w:val="000000"/>
      <w:sz w:val="24"/>
    </w:rPr>
    <w:t xml:space="preserve">{xml_escape(num_str)}  {xml_escape(text)}</w:t>
  </w:r>
</w:p>"""

def p_image_erd():
    return """<w:p>
  <w:pPr>
    <w:jc w:val="center"/>
    <w:spacing w:before="160" w:after="80"/>
  </w:pPr>
  <w:r>
    <w:drawing>
      <wp:inline distT="0" distB="0" distL="0" distR="0">
        <wp:extent cx="5760000" cy="4250000"/>
        <wp:effectExtent l="0" t="0" r="0" b="0"/>
        <wp:docPr id="100" name="ERD Diagram"/>
        <wp:cNvGraphicFramePr>
          <a:graphicFrameLocks xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main" noChangeAspect="1"/>
        </wp:cNvGraphicFramePr>
        <a:graphic xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">
          <a:graphicData uri="http://schemas.openxmlformats.org/drawingml/2006/picture">
            <pic:pic xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture">
              <pic:nvPicPr>
                <pic:cNvPr id="100" name="erd_diagram.png"/>
                <pic:cNvPicPr/>
              </pic:nvPicPr>
              <pic:blipFill>
                <a:blip xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" r:embed="rId99"/>
                <a:stretch><a:fillRect/></a:stretch>
              </pic:blipFill>
              <pic:spPr>
                <a:xfrm>
                  <a:off x="0" y="0"/>
                  <a:ext cx="5760000" cy="4250000"/>
                </a:xfrm>
                <a:prstGeom prst="rect"><a:avLst/></a:prstGeom>
              </pic:spPr>
            </pic:pic>
          </a:graphicData>
        </a:graphic>
      </wp:inline>
    </w:drawing>
  </w:r>
</w:p>
<w:p>
  <w:pPr>
    <w:jc w:val="center"/>
    <w:spacing w:before="40" w:after="160"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
      <w:i/>
      <w:color w:val="000000"/>
      <w:sz w:val="20"/>
    </w:rPr>
    <w:t>Gambar 3.1 Diagram Entity Relationship (ERD) Basis Data CargoTrace</w:t>
  </w:r>
</w:p>"""

def p_code_box(code_text):
    lines = code_text.strip().split("\n")
    p_xmls = []
    for idx, l in enumerate(lines):
        before = "80" if idx == 0 else "0"
        after = "80" if idx == len(lines)-1 else "0"
        p_xmls.append(f"""<w:p>
  <w:pPr>
    <w:pBdr>
      <w:left w:val="single" w:sz="12" w:space="10" w:color="000000"/>
    </w:pBdr>
    <w:shd w:val="clear" w:color="auto" w:fill="F5F5F5"/>
    <w:spacing w:before="{before}" w:after="{after}" w:line="240" w:lineRule="auto"/>
  </w:pPr>
  <w:r>
    <w:rPr>
      <w:rFonts w:ascii="Consolas" w:hAnsi="Consolas"/>
      <w:color w:val="000000"/>
      <w:sz w:val="18"/>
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
    <w:shd w:val="clear" w:color="auto" w:fill="E5E7EB"/>
    <w:tcMar><w:top w:w="100"/><w:bottom w:w="100"/><w:left w:w="120"/><w:right w:w="120"/></w:tcMar>
  </w:tcPr>
  <w:p>
    <w:pPr><w:jc w:val="center"/><w:spacing w:after="0" w:line="240" w:lineRule="auto"/></w:pPr>
    <w:r>
      <w:rPr>
        <w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/>
        <w:b/>
        <w:color w:val="000000"/>
        <w:sz w:val="21"/>
      </w:rPr>
      <w:t>{xml_escape(h)}</w:t>
    </w:r>
  </w:p>
</w:tc>"""

    tbl_header_row = f"<w:tr><w:trPr><w:tblHeader/></w:trPr>{header_cells}</w:tr>"
    
    data_rows = ""
    for row in rows:
        cells = ""
        for c_idx, cell_text in enumerate(row):
            w = col_widths[c_idx]
            align = "center" if (cell_text in ["PK", "FK", "UK", "Ya", "Tidak", "Unit", "Feature", "Public", "Admin Only"]) else "left"
            cells += f"""<w:tc>
  <w:tcPr>
    <w:tcW w:w="{w}" w:type="dxa"/>
    <w:shd w:val="clear" w:color="auto" w:fill="FFFFFF"/>
    <w:tcMar><w:top w:w="80"/><w:bottom w:w="80"/><w:left w:w="120"/><w:right w:w="120"/></w:tcMar>
  </w:tcPr>
  <w:p>
    <w:pPr><w:jc w:val="{align}"/><w:spacing w:after="0" w:line="240" w:lineRule="auto"/></w:pPr>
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
      <w:top w:val="single" w:sz="6" w:space="0" w:color="000000"/>
      <w:bottom w:val="single" w:sz="6" w:space="0" w:color="000000"/>
      <w:left w:val="single" w:sz="6" w:space="0" w:color="000000"/>
      <w:right w:val="single" w:sz="6" w:space="0" w:color="000000"/>
      <w:insideH w:val="single" w:sz="4" w:space="0" w:color="000000"/>
      <w:insideV w:val="single" w:sz="4" w:space="0" w:color="000000"/>
    </w:tblBorders>
  </w:tblPr>
  <w:tblGrid>{tbl_grid}</w:tblGrid>
  {tbl_header_row}
  {data_rows}
</w:tbl>
<w:p><w:pPr><w:spacing w:after="120"/></w:pPr></w:p>"""

def build_cover_identity_table():
    # Clean formal Word table on Cover: Photo Slot (3x4) + Name + NIM + Hosting URL
    return """<w:tbl xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:tblPr>
    <w:tblW w:w="7600" w:type="dxa"/>
    <w:jc w:val="center"/>
    <w:tblBorders>
      <w:top w:val="single" w:sz="6" w:space="0" w:color="000000"/>
      <w:bottom w:val="single" w:sz="6" w:space="0" w:color="000000"/>
      <w:left w:val="single" w:sz="6" w:space="0" w:color="000000"/>
      <w:right w:val="single" w:sz="6" w:space="0" w:color="000000"/>
      <w:insideV w:val="single" w:sz="4" w:space="0" w:color="000000"/>
    </w:tblBorders>
  </w:tblPr>
  <w:tblGrid>
    <w:gridCol w:w="2100"/>
    <w:gridCol w:w="5500"/>
  </w:tblGrid>
  <w:tr>
    <w:trPr><w:trHeight w:val="2200" w:hRule="atLeast"/></w:trPr>
    <w:tc>
      <w:tcPr>
        <w:tcW w:w="2100" w:type="dxa"/>
        <w:vAlign w:val="center"/>
        <w:tcMar><w:top w:w="100"/><w:bottom w:w="100"/><w:left w:w="100"/><w:right w:w="100"/></w:tcMar>
      </w:tcPr>
      <w:p>
        <w:pPr><w:jc w:val="center"/><w:spacing w:after="0"/></w:pPr>
        <w:r>
          <w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:color w:val="666666"/><w:sz w:val="20"/></w:rPr>
          <w:t>[Tempel Foto</w:t>
        </w:r>
      </w:p>
      <w:p>
        <w:pPr><w:jc w:val="center"/><w:spacing w:after="0"/></w:pPr>
        <w:r>
          <w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:color w:val="666666"/><w:sz w:val="20"/></w:rPr>
          <w:t>Mahasiswa 3x4]</w:t>
        </w:r>
      </w:p>
    </w:tc>
    <w:tc>
      <w:tcPr>
        <w:tcW w:w="5500" w:type="dxa"/>
        <w:vAlign w:val="center"/>
        <w:tcMar><w:top w:w="120"/><w:bottom w:w="120"/><w:left w:w="180"/><w:right w:w="180"/></w:tcMar>
      </w:tcPr>
      <w:p>
        <w:pPr><w:spacing w:after="80" w:line="276" w:lineRule="auto"/></w:pPr>
        <w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:color w:val="000000"/><w:sz w:val="24"/></w:rPr><w:t>Nama  : Maulida Wati</w:t></w:r>
      </w:p>
      <w:p>
        <w:pPr><w:spacing w:after="120" w:line="276" w:lineRule="auto"/></w:pPr>
        <w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:color w:val="000000"/><w:sz w:val="24"/></w:rPr><w:t>NIM    : 250180101</w:t></w:r>
      </w:p>
      <w:p>
        <w:pPr><w:spacing w:after="40" w:line="240" w:lineRule="auto"/></w:pPr>
        <w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:b/><w:color w:val="000000"/><w:sz w:val="22"/></w:rPr><w:t>Link Hosting (URL) :</w:t></w:r>
      </w:p>
      <w:p>
        <w:pPr><w:spacing w:after="0" w:line="240" w:lineRule="auto"/></w:pPr>
        <w:r><w:rPr><w:rFonts w:ascii="Times New Roman" w:hAnsi="Times New Roman"/><w:i/><w:color w:val="000000"/><w:sz w:val="22"/></w:rPr><w:t>https://[isi-link-hosting-anda].com</w:t></w:r>
      </w:p>
    </w:tc>
  </w:tr>
</w:tbl>"""

def generate_report_xml():
    parts = []
    parts.append(p_page_break())

    # ==========================================
    # BAB I: PENDAHULUAN & GAMBARAN UMUM PROYEK
    # ==========================================
    parts.append(p_chapter_title("BAB I. PENDAHULUAN DAN GAMBARAN UMUM PROYEK"))
    
    parts.append(p_h1("1.1 Latar Belakang"))
    parts.append(p_normal("Dalam proses pengiriman barang lintas negara, baik melalui jalur laut maupun udara, informasi mengenai keberadaan muatan sering kali tidak tersampaikan secara terpusat. Pemilik barang, pihak pelayaran, dan petugas lapangan kerap menggunakan catatan yang terpisah-pisah. Akibatnya, ketika terjadi keterlambatan karena cuaca buruk atau pemeriksaan bea cukai, pemilik barang kesulitan mengetahui posisi terkini kontainer dan perkiraan waktu tiba yang baru.", indent=True))
    parts.append(p_normal("Berdasarkan permasalahan tersebut, proyek mata kuliah Pemrograman Web 2 ini dibangun dalam bentuk aplikasi web bernama CargoTrace (Global Shipment Visibility and Tracking Platform). Aplikasi ini berfungsi sebagai pusat pemantauan pengiriman barang yang menggabungkan pengelolaan jadwal pengiriman, pemetaan rute kapal secara geografis, pencatatan riwayat perjalanan, serta perhitungan keterlambatan jadwal secara teratur.", indent=True))

    parts.append(p_h1("1.2 Fitur-Fitur Utama Aplikasi"))
    parts.append(p_normal("Aplikasi CargoTrace dirancang untuk dapat digunakan oleh tiga jenis pengguna dengan hak akses yang berbeda, yaitu Administrator, Logistics Operator, dan Customer. Berikut adalah gambaran fitur utama yang tersedia di dalam web:", indent=True))
    
    parts.append(p_numbered("1.", "Halaman Login dan Pengaturan Hak Akses (RBAC): Ketika pertama kali dibuka, pengguna diminta masuk terlebih dahulu melalui halaman login. Administrator memiliki hak penuh termasuk mengelola data master dan menghapus data secara lunak (soft delete). Operator bertugas membuat jadwal pengiriman baru, menambah titik lokasi perjalanan, serta mencatat kendala di lapangan. Sementara itu, Customer hanya diperbolehkan melihat pengiriman miliknya sendiri sehingga data antar perusahaan tetap terjaga kerahasiaannya."))
    parts.append(p_numbered("2.", "Dashboard Ringkasan dan Grafik Analitik: Setelah masuk ke aplikasi, pengguna melihat ringkasan jumlah pengiriman aktif, jumlah kargo yang sedang berada di perjalanan (In Transit), persentase ketepatan waktu, serta jumlah kendala yang belum selesai. Data tersebut dilengkapi dengan grafik status pengiriman dan grafik volume barang per maskapai menggunakan bantuan pustaka Chart.js."))
    parts.append(p_numbered("3.", "Daftar Pengiriman (Shipments) dan Aturan Status: Halaman ini menampilkan tabel seluruh pengiriman beserta nomor pelacakan (tracking number), pelabuhan asal dan tujuan, berat barang, dan status keterlambatan. Perpindahan status tidak dapat dilakukan sembarangan karena dibatasi aturan urutan proses pengiriman dari CREATED, BOOKED, PICKED_UP, IN_TRANSIT, hingga DELIVERED atau CANCELLED."))
    parts.append(p_numbered("4.", "Peta Pemantauan Langsung (Live Map) dan Timeline Perjalanan: Pengguna dapat memantau jalur pelayaran pada peta interaktif. Peta ini menampilkan pin pelabuhan asal dengan ikon jangkar, posisi kapal terkini beserta animasi radar, jalur rute kapal, serta pin pelabuhan tujuan. Di samping peta terdapat informasi cuaca pelabuhan tujuan, dan di bawah peta terdapat daftar riwayat lokasi singgah secara berurutan waktu (UTC)."))
    parts.append(p_numbered("5.", "Pusat Penanganan Kendala (Exceptions Hub): Menu ini digunakan untuk mencatat gangguan pengiriman seperti pemeriksaan bea cukai (Customs Hold), cuaca buruk (Weather Delay), atau kendala dokumen. Setiap insiden memiliki status penanganan dari OPEN, INVESTIGATING, sampai RESOLVED."))
    parts.append(p_numbered("6.", "Dua Cara Menjalankan Aplikasi: Proyek ini menyediakan versi penuh berbasis Laravel dengan database SQLite/MySQL dan REST API, sekaligus menyediakan satu berkas demo mandiri (index.html) yang bisa langsung dibuka melalui browser tanpa harus menyalakan server lokal."))

    # ==========================================
    # BAB II: AI, PLUGIN, API, & TEKNOLOGI YANG DIGUNAKAN
    # ==========================================
    parts.append(p_page_break())
    parts.append(p_chapter_title("BAB II. TEKNOLOGI, AI, PLUGIN, DAN API YANG DIGUNAKAN"))

    parts.append(p_h1("2.1 Pemanfaatan AI dalam Pengerjaan Proyek"))
    parts.append(p_normal("Dalam proses pengerjaan proyek ini, penyusun memanfaatkan asisten kecerdasan buatan (AI) berbasis Large Language Model seperti Gemini sebagai alat bantu diskusi teknis dan pencarian referensi. Penggunaan AI difokuskan untuk membantu menyusun struktur awal kode Laravel agar lebih rapi, mencari contoh penulisan pengujian unit test, serta membantu menelusuri penyebab kendala teknis saat pengembangan.", indent=True))
    parts.append(p_normal("Salah satu kendala yang berhasil diselesaikan saat pengembangan adalah pemblokiran tampilan peta OpenStreetMap (kode galat 403) ketika file demo dibuka langsung melalui browser, serta munculnya tulisan API Key pada penyedia peta CartoDB. Dari penelusuran tersebut, sumber peta dialihkan ke layanan Esri ArcGIS Online agar peta tampil bersih tanpa watermark. Seluruh rancangan sistem, penyesuaian logika bisnis, serta pengujian fungsionalitas tetap diperiksa dan dipahami secara langsung oleh penyusun.", indent=True))

    parts.append(p_h1("2.2 Framework dan Plugin Backend"))
    parts.append(p_normal("Pada sisi server (backend), aplikasi dibangun menggunakan bahasa pemrograman PHP versi 8.2 ke atas dengan kerangka kerja Laravel (versi 10/11). Laravel dipilih karena sudah menyediakan pola arsitektur Model-View-Controller (MVC), migrasi tabel database, serta sistem validasi formulir yang terstruktur.", indent=True))
    parts.append(p_normal("Selain kerangka kerja utama Laravel, beberapa paket dan plugin pendukung yang terpasang melalui Composer meliputi Laravel Sanctum untuk autentikasi token REST API, GuzzleHTTP sebagai klien pengirim permintaan HTTP ke layanan luar, serta PHPUnit, Mockery, dan FakerPHP untuk menjalankan pengujian program secara otomatis.", indent=True))

    parts.append(p_h1("2.3 Library, Plugin, dan Teknologi Frontend"))
    parts.append(p_normal("Untuk membangun tampilan antarmuka web agar nyaman dilihat dan responsif di berbagai ukuran layar, penyusun menggunakan Tailwind CSS versi 3. Pengaturan tata letak menggunakan pendekatan utility class sehingga komponen kartu, tabel, dan menu navigasi lebih mudah disesuaikan. Ikon pada tombol dan penanda pelabuhan menggunakan FontAwesome versi 6.5.", indent=True))
    parts.append(p_normal("Bagian visualisasi grafik di halaman dashboard memanfaatkan plugin Chart.js versi 4.4 untuk menggambar diagram donat status pengiriman dan diagram batang jumlah muatan per maskapai. Sementara itu, komponen peta rute pelayaran dibangun menggunakan pustaka Leaflet.js versi 1.9.4 yang mendukung pembuatan pin kustom, garis rute, dan popup keterangan titik singgah.", indent=True))

    parts.append(p_h1("2.4 API Eksternal dan Database"))
    parts.append(p_normal("Aplikasi terhubung dengan beberapa layanan API eksternal untuk memperkaya data pemantauan. Pertama, layanan peta Esri ArcGIS Online Tiles digunakan untuk menampilkan tiga jenis tampilan peta, yaitu peta jalan (World Street Map), peta kontur kedalaman laut (World Ocean Base), dan citra satelit (World Imagery). Kedua, Open-Meteo Weather API dipakai oleh kelas ExternalApiService untuk mengambil data suhu dan kondisi cuaca di pelabuhan tujuan, lengkap dengan data cadangan (fallback) apabila komputer sedang tidak terhubung ke internet. Ketiga, OpenStreetMap Nominatim API disediakan untuk mencari titik koordinat lintang dan bujur berdasarkan nama kota atau pelabuhan.", indent=True))
    parts.append(p_normal("Untuk penyimpanan data, proyek mendukung penggunaan database SQLite 3 sebagai pengaturan bawaan agar mudah dijalankan tanpa konfigurasi rumit, serta mendukung MySQL melalui XAMPP. Perkakas tambahan yang digunakan selama pengembangan meliputi Postman untuk menguji endpoint API, Git untuk pencatatan riwayat perubahan kode, dan Docker untuk pengemasan aplikasi.", indent=True))

    parts.append(p_h2("Tabel 2.1 Daftar Teknologi, AI, Plugin, dan API Proyek CargoTrace"))
    tech_headers = ["Kelompok", "Nama Teknologi / Plugin / API", "Fungsi Penggunaan dalam Proyek"]
    tech_rows = [
        ["Asisten AI", "AI Generatif (Gemini)", "Alat bantu referensi sintaks, diskusi arsitektur MVC, dan penelusuran kendala bug peta."],
        ["Backend", "PHP 8.2+ & Laravel 10/11", "Kerangka kerja utama web, routing, Eloquent ORM, migrasi database, dan validasi input."],
        ["Keamanan API", "Laravel Sanctum", "Pengelolaan token autentikasi Bearer untuk mengakses endpoint REST API secara aman."],
        ["HTTP Client", "GuzzleHTTP", "Mengirim request dari server Laravel ke API cuaca dan geocoding dengan batas timeout."],
        ["Tampilan UI", "Tailwind CSS v3 & FontAwesome", "Mengatur gaya tata letak halaman web responsif dan menyediakan ikon antarmuka."],
        ["Peta & Grafik", "Leaflet.js v1.9.4 & Chart.js v4.4", "Menampilkan peta jalur pelayaran interaktif dan grafik analitik dashboard."],
        ["Layanan Peta", "Esri ArcGIS Online Tiles", "Menyediakan layer peta jalan, peta laut (Ocean Chart), dan satelit tanpa watermark."],
        ["API Cuaca", "Open-Meteo Weather API", "Menampilkan prakiraan suhu dan cuaca pelabuhan tujuan beserta fallback offline."],
        ["API Lokasi", "OpenStreetMap Nominatim", "Mengubah nama lokasi pelabuhan menjadi titik koordinat latitude dan longitude."],
        ["Database", "SQLite 3 & MySQL 8+ (XAMPP)", "Menyimpan seluruh data pengguna, pengiriman, rute tracking, kendala, dan log audit."],
        ["Pengujian & Dev", "PHPUnit, Postman, Git, Docker", "Pengujian otomatis kode, dokumentasi API Postman, manajemen versi, dan container."]
    ]
    parts.append(build_table(tech_headers, tech_rows, ["1600", "2800", "4600"]))

    # ==========================================
    # BAB III: PERANCANGAN DATABASE & ERD
    # ==========================================
    parts.append(p_page_break())
    parts.append(p_chapter_title("BAB III. PERANCANGAN DATABASE DAN ENTITY RELATIONSHIP DIAGRAM"))

    parts.append(p_h1("3.1 Entity Relationship Diagram (ERD)"))
    parts.append(p_normal("Struktur penyimpanan data pada CargoTrace disusun dalam bentuk basis data relasional yang saling terhubung melalui kunci utama (Primary Key) dan kunci asing (Foreign Key). Tabel utama bernama shipments menjadi penghubung antara data pemilik barang (users), data maskapai pelayaran (carriers), serta data lokasi pelabuhan (locations). Selain itu, riwayat perjalanan disimpan di tabel tracking_events agar catatan lokasi sebelumnya tidak tertimpa ketika kapal berpindah posisi.", indent=True))
    parts.append(p_normal("Gambaran lengkap relasi antar sembilan tabel utama pada sistem ini dapat dilihat pada Gambar 3.1 di bawah ini:", indent=True))
    parts.append(p_image_erd())

    parts.append(p_h1("3.2 Penjelasan Tabel Basis Data (Kamus Data)"))
    parts.append(p_normal("Selain tabel personal_access_tokens bawaan Laravel Sanctum, terdapat sembilan tabel utama yang dibuat melalui berkas migrasi di folder database/migrations/. Ringkasan isi dari masing-masing tabel dirangkum pada Tabel 3.1 berikut:", indent=True))

    dd_headers = ["Nama Tabel", "Kunci Utama & Relasi", "Isi Kolom dan Kegunaan"]
    dd_rows = [
        ["users", "PK: id | UK: email", "Menyimpan nama, email, kata sandi (Bcrypt), peran (admin, operator, customer), nama perusahaan, dan nomor telepon."],
        ["locations", "PK: id | UK: code", "Menyimpan kode pelabuhan (misal IDTPP, NLRTM), nama lokasi, tipe (PORT/AIRPORT/HUB), kota, negara, koordinat GPS, dan zona waktu."],
        ["carriers", "PK: id | UK: code", "Menyimpan kode maskapai, nama perusahaan pelayaran (Maersk, MSC, dll), jenis layanan, email kontak, dan status aktif."],
        ["shipments", "PK: id | UK: shipment_number; FK: customer_id, carrier_id, origin_id, destination_id", "Menyimpan informasi inti pengiriman: jenis muatan, berat (kg), jadwal berangkat, jadwal tiba awal (expected_arrival), estimasi terbaru (estimated_arrival), status, status delay, dan soft delete."],
        ["shipment_items", "PK: id | FK: shipment_id", "Merinci nama barang, jumlah koli, berat satuan, dimensi, kategori muatan, dan kode HS bea cukai."],
        ["tracking_events", "PK: id | FK: shipment_id, location_id, created_by", "Mencatat riwayat checkpoint perjalanan secara kronologis meliputi status, jenis kejadian, koordinat latitude/longitude, catatan, penanda insiden, dan waktu UTC."],
        ["shipment_exceptions", "PK: id | FK: shipment_id, reported_by, resolved_by", "Menyimpan laporan kendala (CUSTOMS_HOLD, WEATHER_DELAY, dll), tingkat keparahan, status penanganan (OPEN/INVESTIGATING/RESOLVED), serta catatan penyelesaian."],
        ["notifications", "PK: id | FK: user_id, shipment_id", "Menyimpan daftar pesan peringatan kepada pengguna apabila ada keterlambatan atau perubahan status pengiriman."],
        ["audit_logs", "PK: id | FK: user_id", "Mencatat riwayat aksi penting sistem meliputi jenis aksi, entitas yang diubah, data lama dan baru (JSON), serta alamat IP pelaku."]
    ]
    parts.append(build_table(dd_headers, dd_rows, ["1700", "2500", "4800"]))

    # ==========================================
    # BAB IV: ARSITEKTUR, STATE MACHINE, & PERHITUNGAN ETA
    # ==========================================
    parts.append(p_page_break())
    parts.append(p_chapter_title("BAB IV. ARSITEKTUR SISTEM DAN LOGIKA BISNIS"))

    parts.append(p_h1("4.1 Pembagian Lapisan Kode Program"))
    parts.append(p_normal("Agar kode program mudah dipelihara dan tidak menumpuk di dalam Controller, proyek ini memisahkan bagian penerima permintaan HTTP dari bagian pengolah aturan bisnis. Semua permintaan dari browser maupun aplikasi API melewati rute dan middleware keamanan (RoleMiddleware) serta pemeriksaan validasi input (FormRequest) sebelum masuk ke Controller.", indent=True))
    parts.append(p_normal("Selanjutnya, Controller memanggil kelas-kelas yang ada di folder app/Services/. Kelas ShipmentService bertugas mengatur perubahan status pengiriman, TrackingService mengatur penambahan titik perjalanan, EtaService menghitung durasi keterlambatan, ExceptionService menangani laporan gangguan, ExternalApiService mengambil data cuaca dan koordinat, sedangkan AuditService mencatat jejak perubahan data.", indent=True))

    parts.append(p_h1("4.2 Aturan Perpindahan Status (State Machine)"))
    parts.append(p_normal("Pada file app/Services/ShipmentService.php, terdapat fungsi isValidTransition() yang mengatur urutan status pengiriman yang diperbolehkan. Pengaturan ini mencegah kesalahan input, misalnya barang yang baru dibuat tidak bisa langsung diubah statusnya menjadi sudah diterima (DELIVERED) tanpa melalui proses pengiriman.", indent=True))

    sm_headers = ["Status Awal", "Status Tujuan yang Sah", "Penjelasan Alur"]
    sm_rows = [
        ["CREATED", "BOOKED, CANCELLED", "Pengiriman baru dibuat dan siap dikonfirmasi pemesanannya atau dibatalkan."],
        ["BOOKED", "PICKED_UP, CANCELLED", "Pesanan pengiriman sudah terdaftar dan menunggu pengambilan kargo."],
        ["PICKED_UP", "IN_TRANSIT, EXCEPTION, CANCELLED", "Muatan sudah dijemput dan mulai dikirim atau ditandai jika ada kendala."],
        ["IN_TRANSIT", "DELIVERED, EXCEPTION, CANCELLED", "Kargo sedang dalam perjalanan laut/udara menuju tujuan."],
        ["EXCEPTION", "IN_TRANSIT, DELIVERED, CANCELLED", "Kargo mengalami kendala sementara dan dapat dilanjutkan setelah masalah selesai."],
        ["DELIVERED / CANCELLED", "(Tidak bisa diubah lagi)", "Merupakan status akhir yang sudah dikunci secara permanen."]
    ]
    parts.append(build_table(sm_headers, sm_rows, ["2000", "2800", "4200"]))

    parts.append(p_h1("4.3 Perhitungan Keterlambatan Jadwal (EtaService)"))
    parts.append(p_normal("Perhitungan keterlambatan pada kelas EtaService menggunakan selisih waktu antara jadwal kedatangan awal (expected_arrival) dan perkiraan kedatangan terkini (estimated_arrival). Jika estimasi terkini melewati jadwal awal, selisih menit akan dihitung dan diubah menjadi satuan jam desimal.", indent=True))
    parts.append(p_normal("Hasil selisih jam tersebut lalu dikelompokkan tingkat keparahannya menjadi LOW, MEDIUM, atau HIGH berdasarkan batas jam (threshold) pada file konfigurasi .env. Untuk menyesuaikan kebutuhan variasi skenario rute, sistem menyediakan tiga pengaturan kelompok: Group A untuk rute Asia Tenggara ke Eropa dengan batas 12 jam (kendala utama Customs Hold), Group B untuk Asia ke Amerika Utara dengan batas 18 jam (kendala utama Weather Delay), dan Group C untuk Asia Tenggara ke Australia dengan batas 24 jam (kendala utama Documentation Issue).", indent=True))

    # ==========================================
    # BAB V: API, PENGUJIAN, BATASAN, & PENUTUP
    # ==========================================
    parts.append(p_page_break())
    parts.append(p_chapter_title("BAB V. REST API, PENGUJIAN SISTEM, DAN PENUTUP"))

    parts.append(p_h1("5.1 Daftar Endpoint REST API dan Postman"))
    parts.append(p_normal("Selain tampilan halaman web, aplikasi menyediakan endpoint REST API berbasis JSON di dalam file routes/api.php dan dilengkapi berkas koleksi siap pakai bernama CargoTrace.postman_collection.json. Endpoint dilindungi oleh middleware auth:sanctum sehingga klien harus mengirim Bearer Token hasil login terlebih dahulu.", indent=True))

    api_headers = ["Method", "Alamat Endpoint", "Hak Akses", "Kegunaan"]
    api_rows = [
        ["POST", "/api/register & /api/login", "Umum", "Mendaftar akun baru dan masuk untuk mendapatkan token akses."],
        ["POST / GET", "/api/logout & /api/user", "Terautentikasi", "Keluar dari sesi token dan melihat profil pengguna."],
        ["GET / POST", "/api/shipments", "Terautentikasi / Op & Adm", "Melihat daftar pengiriman (khusus milik sendiri bagi Customer) atau membuat data baru."],
        ["GET / PUT / PATCH", "/api/shipments/{id}", "Terautentikasi / Op & Adm", "Melihat rincian pengiriman atau memperbarui jadwal dan status."],
        ["DELETE", "/api/shipments/{id}", "Admin", "Menghapus data pengiriman secara lunak (soft delete)."],
        ["GET / POST", "/api/shipments/{id}/tracking", "Terautentikasi / Op & Adm", "Mengambil riwayat checkpoint peta atau menambah posisi baru."],
        ["GET / POST / PATCH", "/api/shipments/{id}/exceptions", "Terautentikasi / Op & Adm", "Melihat laporan gangguan, melapor insiden baru, atau memperbarui status resolusi."],
        ["GET", "/api/weather & /api/geocode", "Umum", "Mengambil informasi cuaca pelabuhan dan koordinat lokasi."]
    ]
    parts.append(build_table(api_headers, api_rows, ["1400", "2600", "2000", "3000"]))

    parts.append(p_h1("5.2 Rancangan Pengujian Otomatis (PHPUnit)"))
    parts.append(p_normal("Untuk memastikan logika program dan aturan pembatasan akses bekerja sesuai rencana, di dalam folder tests/ disertakan lima berkas pengujian otomatis. Berkas EtaServiceTest.php dan ShipmentServiceTest.php menguji ketepatan rumus keterlambatan dan aturan transisi status. Sementara itu, AuthenticationTest.php, AuthorizationTest.php, dan ApiShipmentEndpointTest.php menguji proses login, perlindungan agar Customer tidak dapat membuka data Customer lain, serta kesesuaian format respon JSON API. Pengujian ini dapat dijalankan dengan perintah php artisan test setelah paket Composer terpasang.", indent=True))

    parts.append(p_h1("5.3 Batasan Sistem dan Pengembangan Selanjutnya"))
    parts.append(p_normal("Saat ini sistem masih memiliki beberapa batasan yang dapat dikembangkan lebih lanjut di masa depan. Titik koordinat kapal pada peta diperbarui melalui input checkpoint oleh operator dan belum terhubung langsung ke sinyal satelit AIS kapal komersial secara otomatis. Selain itu, peta interaktif Esri ArcGIS dan cuaca Open-Meteo masih membutuhkan koneksi internet agar dapat dimuat dengan sempurna. Ke depannya, aplikasi ini dapat dikembangkan dengan integrasi pelacakan satelit maritim langsung, notifikasi pesan ke WhatsApp atau email secara otomatis, serta aplikasi mobile untuk petugas gudang dan pelabuhan.", indent=True))

    parts.append(p_h1("5.4 Penutup"))
    parts.append(p_normal("Proyek aplikasi CargoTrace telah disusun mencakup sisi backend Laravel, perancangan database relasional sembilan entitas, antarmuka pemantauan interaktif, serta dokumentasi instalasi dan pengujian. Diharapkan aplikasi dan laporan ini dapat memenuhi seluruh ketentuan tugas akhir mata kuliah Pemrograman Web 2.", indent=True))

    return "\n".join(parts)

def update_document_xml(src_xml, new_content_xml):
    ET.register_namespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main')
    ET.register_namespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships')
    ET.register_namespace('m', 'http://schemas.openxmlformats.org/officeDocument/2006/math')
    ET.register_namespace('v', 'urn:schemas-microsoft-com:vml')
    ET.register_namespace('wp', 'http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing')
    ET.register_namespace('a', 'http://schemas.openxmlformats.org/drawingml/2006/main')
    ET.register_namespace('pic', 'http://schemas.openxmlformats.org/drawingml/2006/picture')
    ET.register_namespace('w14', 'http://schemas.microsoft.com/office/word/2010/wordml')
    ET.register_namespace('w15', 'http://schemas.microsoft.com/office/word/2012/wordml')

    root = ET.fromstring(src_xml)
    ns = {'w': 'http://schemas.openxmlformats.org/wordprocessingml/2006/main'}
    body = root.find('w:body', ns)
    
    # 1. Update Title in Paragraph 0 (Black)
    p0 = body[0]
    for r in list(p0.findall('w:r', ns)):
        p0.remove(r)
    t1 = ET.fromstring('<w:r xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:rPr><w:b/><w:color w:val="000000"/><w:sz w:val="28"/></w:rPr><w:t>LAPORAN PROYEK AKHIR</w:t></w:r>')
    t2 = ET.fromstring('<w:r xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:br/><w:rPr><w:b/><w:color w:val="000000"/><w:sz w:val="28"/></w:rPr><w:t>CARGOTRACE: GLOBAL SHIPMENT VISIBILITY &amp; TRACKING PLATFORM</w:t></w:r>')
    p0.append(t1)
    p0.append(t2)
        
    # 2. Update Course in Paragraph 3
    p3 = body[3]
    for r in list(p3.findall('w:r', ns)):
        p3.remove(r)
    c_elem = ET.fromstring('<w:r xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:rPr><w:b/><w:color w:val="000000"/><w:sz w:val="26"/></w:rPr><w:t>PEMROGRAMAN WEB 2</w:t></w:r>')
    p3.append(c_elem)

    # 3. Update Lecturer in Paragraph 8
    p8 = body[8]
    for r in list(p8.findall('w:r', ns)):
        p8.remove(r)
    lec_elem = ET.fromstring('<w:r xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:rPr><w:b/><w:color w:val="000000"/><w:sz w:val="24"/></w:rPr><w:t>MUHAMMAD IKHWANI, S. Pd.I., M.Sc</w:t></w:r>')
    p8.append(lec_elem)

    # 4. Replace element 14 (old table Maulida Wati) with Cover Identity Table (Foto 3x4 + Nama + NIM + Hosting URL)
    # Also trim several blank paragraphs from 15..26 so the bottom UNIMAL footer fits neatly on Page 1
    cover_tbl_elem = ET.fromstring(build_cover_identity_table())
    old_tbl = body[14]
    idx_14 = list(body).index(old_tbl)
    body.remove(old_tbl)
    body.insert(idx_14, cover_tbl_elem)

    # Remove 7 excessive blank spacer paragraphs right after index 14 so Page 1 doesn't spill onto Page 2
    removed_blanks = 0
    for elem in list(body)[15:26]:
        texts = ''.join([t.text for t in elem.iter('{http://schemas.openxmlformats.org/wordprocessingml/2006/main}t') if t.text])
        if not texts.strip() and removed_blanks < 8:
            body.remove(elem)
            removed_blanks += 1

    sectPr = body.find('w:sectPr', ns)
    if sectPr is not None:
        body.remove(sectPr)
        
    wrapped = f'''<wrapper xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"
                         xmlns:wp="http://schemas.openxmlformats.org/drawingml/2006/wordprocessingDrawing"
                         xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"
                         xmlns:pic="http://schemas.openxmlformats.org/drawingml/2006/picture"
                         xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
{new_content_xml}
</wrapper>'''
    wrap_elem = ET.fromstring(wrapped)
    for child in wrap_elem:
        body.append(child)
        
    if sectPr is not None:
        body.append(sectPr)
    
    return ET.tostring(root, encoding='utf-8', xml_declaration=True)

def update_rels_xml(src_rels_xml):
    root = ET.fromstring(src_rels_xml)
    rel_type = "http://schemas.openxmlformats.org/officeDocument/2006/relationships/image"
    
    exists = False
    for child in root:
        if child.attrib.get('Id') == 'rId99':
            exists = True
            break
            
    if not exists:
        new_rel = ET.SubElement(root, '{http://schemas.openxmlformats.org/package/2006/relationships}Relationship')
        new_rel.attrib['Id'] = 'rId99'
        new_rel.attrib['Type'] = rel_type
        new_rel.attrib['Target'] = 'media/erd_diagram.png'
        
    return ET.tostring(root, encoding='utf-8', xml_declaration=True)

def main():
    with zipfile.ZipFile(SRC_DOCX, 'r') as zin:
        src_doc_xml = zin.read('word/document.xml').decode('utf-8')
        src_rels_xml = zin.read('word/_rels/document.xml.rels').decode('utf-8')
        
    new_content_xml = generate_report_xml()
    final_doc_xml = update_document_xml(src_doc_xml, new_content_xml)
    final_rels_xml = update_rels_xml(src_rels_xml)
    
    with open(ERD_PNG_PATH, 'rb') as f:
        erd_png_bytes = f.read()
        
    os.makedirs(OUT_DIR, exist_ok=True)
    with zipfile.ZipFile(SRC_DOCX, 'r') as zin, zipfile.ZipFile(OUT_DOCX, 'w') as zout:
        for item in zin.infolist():
            if item.filename == 'word/document.xml':
                zout.writestr(item, final_doc_xml)
            elif item.filename == 'word/_rels/document.xml.rels':
                zout.writestr(item, final_rels_xml)
            else:
                zout.writestr(item, zin.read(item.filename))
        zout.writestr('word/media/erd_diagram.png', erd_png_bytes)
                
    shutil.copyfile(OUT_DOCX, OUT_ROOT_DOCX)
    print(f"Word DOCX generated successfully: {OUT_DOCX} ({os.path.getsize(OUT_DOCX)} bytes)")

if __name__ == "__main__":
    main()
