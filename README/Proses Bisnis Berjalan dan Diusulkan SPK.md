# Proses Bisnis (Probis) Berjalan & Diusulkan — Laporan SRS
**Sistem Pendukung Keputusan (SPK) Seleksi Mitra Statistik BPS Kabupaten Subang (Metode SAW)**

File ini berisi kode **Mermaid Flowmap (Swimlane)** siap salin untuk keperluan dokumen **SRS (Software Requirements Specification)** dengan **3 Aktor**:
1. **Admin BPS** (`admin`)
2. **Panitia Seleksi** (`panitia`)
3. **Kepala BPS** (`kepala_bps`)

Cara pakai:
1. Salin isi di dalam blok ```` ```mermaid ```` (tanpa tanda backtick ```` ``` ````).
2. Tempel ke [Mermaid Live Editor](https://mermaid.live/) atau import Mermaid ke **draw.io / diagrams.net** (`Arrange -> Insert -> Advanced -> Mermaid`) jika ingin merapikan garis secara manual.

---

## 1. Proses Bisnis Berjalan (As-Is / Sebelum Menggunakan SPK)

Menggambarkan alur seleksi mitra statistik secara manual menggunakan rekapitulasi kertas/spreadsheet tanpa pembobotan matematis SAW dan tanpa pengesahan digital terpusat.

```mermaid
flowchart TB
    subgraph Admin["Admin BPS"]
        A0(["Mulai"])
        A1[\Menyiapkan pedoman kriteria & kuota survei secara manual/]
        A0 --> A1
    end

    subgraph Panitia["Panitia Seleksi"]
        P1[\Menerima berkas pendaftaran & nilai C1-C5 pelamar/]
        P2[\Merekap data pelamar secara manual di spreadsheet / berkas/]
        P3[\Menghitung & mengurutkan calon mitra manual tanpa bobot SAW/]
        P4{"Rekapitulasi & urutan sesuai?"}
        P5[\Memperbaiki kesalahan input / perhitungan manual/]
        P6[\Menyusun draft Berita Acara secara manual/]
        P7[/"Draft Berita Acara (Cetak/Kertas)"/]

        P1 --> P2 --> P3 --> P4
        P4 -->|Tidak| P5 --> P3
        P4 -->|Ya| P6 --> P7
    end

    subgraph Kepala["Kepala BPS"]
        K1[\Menerima & meninjau draft Berita Acara/]
        K2{"Hasil seleksi disetujui?"}
        K3[\Memberikan catatan revisi lisan / tertulis/]
        K4[\Menandatangani Berita Acara secara manual/]
        K5[/"Berita Acara SK Resmi (Hardcopy)"/]
        K6(["Selesai"])

        K1 --> K2
        K2 -->|Tidak| K3
        K2 -->|Ya| K4 --> K5 --> K6
    end

    A1 --> P1
    P7 --> K1
    K3 --> P5
```

---

## 2. Proses Bisnis Diusulkan (To-Be / Menggunakan Sistem SPK SAW)

Menggambarkan alur seleksi mitra statistik terkomputerisasi menggunakan **Aplikasi Web SPK Metode SAW (Laravel 13 + MySQL)** dengan pemisahan hak akses 3 aktor, konversi otomatis Data Mentah → Crisp (1–5), Dapur Hitung 4 Matriks, kuota dinamis, serta pengesahan resmi Berita Acara oleh Kepala BPS.

```mermaid
flowchart TB
    subgraph Admin["Admin BPS"]
        A0(["Mulai"])
        A1["Login sebagai Admin BPS"]
        A2["Atur kepentingan kriteria C1-C5 (skala 1-5) & normalisasi bobot otomatis"]
        A3["Atur periode survei, nomor SK & kop surat Berita Acara"]
        A4[("Database MySQL: Kriteria & Pengaturan SK")]

        A0 --> A1 --> A2 --> A3 --> A4
    end

    subgraph Panitia["Panitia Seleksi"]
        P1["Login sebagai Panitia Seleksi"]
        P2["Input data mentah pelamar C1-C5 / Import Excel (.xlsx)"]
        P3{"NIK 16 digit unik & nilai valid?"}
        P4["Perbaiki data pelamar yang ditolak"]
        P5[("Database MySQL: Data Pelamar")]
        P6["Tinjau Dapur Hitung SAW 4 Matriks (Mentah, X, R, WxR) & Tie-Breaker"]
        P7["Atur kuota Lolos & Cadangan pada Ranking"]
        P8[/"Draft Berita Acara SK & Export Excel (.xlsx)"/]

        P1 --> P2 --> P3
        P3 -->|Tidak| P4 --> P2
        P3 -->|Ya| P5 --> P6 --> P7 --> P8
    end

    subgraph Kepala["Kepala BPS"]
        K1["Login sebagai Kepala BPS Subang"]
        K2["Tinjau Dashboard, Dapur SAW, Ranking & Draft Berita Acara"]
        K3{"Disetujui untuk disahkan?"}
        K4["Sampaikan catatan revisi ke Panitia"]
        K5["Isi catatan pimpinan (opsional) & klik Sahkan Berita Acara Resmi"]
        K6[/"Berita Acara SK Resmi Disahkan (Siap Cetak A4 / PDF)"/]
        K7(["Selesai"])

        K1 --> K2 --> K3
        K3 -->|Tidak| K4
        K3 -->|Ya| K5 --> K6 --> K7
    end

    A4 --> P1
    P8 --> K1
    K4 --> P7
```

---

## 3. Ringkasan Perbandingan (Siap Salin ke Tabel SRS)

| Aspek | Proses Bisnis Berjalan (As-Is) | Proses Bisnis Diusulkan (To-Be) |
| :--- | :--- | :--- |
| **Pengaturan Kriteria & Bobot** | Disusun manual oleh Admin tanpa validasi total bobot (`Σw = 1`). | Diatur oleh **Admin BPS** memakai skala kepentingan 1–5 dan otomatis dinormalisasi (`w_j = k_j / Σk`). |
| **Pendataan Pelamar** | Rekap manual di kertas/spreadsheet, rawan duplikasi NIK dan salah ketik. | Dikelola **Panitia Seleksi** lewat form web atau **Import Excel (.xlsx)** dengan validasi NIK 16 digit unik. |
| **Perhitungan & Perangkingan** | Dihitung manual, berisiko subjektif, sulit diaudit, dan tidak ada aturan pemecah nilai kembar. | Otomatis oleh mesin **SAW 4 Matriks** (Mentah → Crisp X → Normalisasi R → Vektor V) + **Tie-Breaker (C1 → C2 → C5)**. |
| **Penetapan Kuota** | Penyesuaian daftar lolos/cadangan harus menyalin ulang tabel manual. | Pengaturan kuota **Lolos** & **Cadangan** dinamis langsung memperbarui status seluruh peringkat. |
| **Pengesahan Berita Acara** | Dokumen draft diserahkan fisik dan ditandatangani manual tanpa jejak status digital. | **Kepala BPS** meninjau hasil secara read-only dan melakukan **Pengesahan Resmi** di sistem (tercatat status `disahkan`, waktu, dan catatan pimpinan) lalu dicetak format A4/PDF. |

---

## 4. Keterangan Simbol Flowmap yang Digunakan

- **Oval** `(["..."])`: Terminator (*Mulai* / *Selesai*).
- **Trapesium Terbalik** `[\.../]`: Operasi Manual (kegiatan tanpa sistem komputerisasi pada Probis Berjalan).
- **Persegi Panjang** `["..."]`: Proses Terkomputerisasi (aksi di dalam aplikasi SPK pada Probis Diusulkan).
- **Belah Ketupat** `{"..."}`: Keputusan / Percabangan (*Decision* `Ya` / `Tidak`).
- **Jajar Genjang** `[/"..."/]`: Dokumen / Output (Draft Berita Acara, Export Excel, SK Resmi).
- **Tabung** `[("...")]`: Penyimpanan Basis Data (MySQL `spk_bps_subang`).
