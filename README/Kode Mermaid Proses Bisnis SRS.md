# Kode Mermaid Proses Bisnis Seleksi Mitra Statistik

Diagram ini mendampingi [Proses Bisnis Berjalan dan Usulan SRS](Proses%20Bisnis%20Berjalan%20dan%20Usulan%20SRS.md). Blok Mermaid disusun sebagai **swimlane/kolom per peran** seperti contoh. Tiga aktor proses adalah **Kepala BPS**, **Admin**, dan **Panitia Seleksi**. Pada proses usulan, kolom **Sistem SPK** menunjukkan pekerjaan otomatis aplikasi dan bukan aktor keempat. Kode PlantUML di bawah setiap diagram tersedia bila laporan membutuhkan tata letak swimlane UML yang lebih persis.

## 1. Proses bisnis berjalan (as-is)

```mermaid
flowchart LR
    Mulai([Mulai])

    subgraph Kepala["Kepala BPS"]
        direction TB
        B1["Menetapkan kebutuhan mitra, periode, dan kuota"]
        B2["Meninjau usulan hasil dan draf berita acara"]
        B3{"Hasil sesuai?"}
        B4["Mengesahkan berita acara"]
    end

    subgraph Admin["Admin"]
        direction TB
        A1["Menyiapkan format pendataan dan berkas kerja"]
        A2["Memeriksa rekap dan kelengkapan administrasi"]
        A3["Menyusun draf berita acara"]
        A4["Mengarsipkan rekap dan berita acara"]
    end

    subgraph Panitia["Panitia Seleksi"]
        direction TB
        P1["Mengumpulkan data dan nilai calon mitra"]
        P2["Memeriksa serta memperbaiki data dan nilai"]
        P3["Menghitung nilai dan menyusun peringkat di spreadsheet"]
        P4["Menerapkan kuota dan mengusulkan hasil"]
    end

    Selesai([Selesai])

    Mulai --> B1 --> A1 --> P1 --> P2 --> A2
    A2 --> P3 --> P4 --> A3 --> B2 --> B3
    B3 -- "Perlu koreksi" --> P2
    B3 -- "Sesuai" --> B4 --> A4 --> Selesai

    style Kepala fill:#f7f0cf,stroke:#7b744f,stroke-width:1px
    style Admin fill:#f7f0cf,stroke:#7b744f,stroke-width:1px
    style Panitia fill:#f7f0cf,stroke:#7b744f,stroke-width:1px
```

**Keluaran:** rekap peringkat, daftar calon lolos dan cadangan, serta berita acara yang disahkan. Alur berjalan ini merupakan rekonstruksi dari dokumen proyek dan perlu dikonfirmasi terhadap praktik/SOP BPS.

### Versi swimlane UML (PlantUML)

```plantuml
@startuml
title Proses Bisnis Berjalan - Seleksi Mitra Statistik
|Kepala BPS|
start
:Menetapkan kebutuhan mitra,
periode, dan kuota;
|Admin|
:Menyiapkan format pendataan
dan berkas kerja;
|Panitia Seleksi|
:Mengumpulkan data dan nilai
calon mitra;
repeat
  :Memeriksa serta memperbaiki
  data dan nilai;
  |Admin|
  :Memeriksa rekap dan
  kelengkapan administrasi;
  |Panitia Seleksi|
  :Menghitung nilai dan menyusun
  peringkat di spreadsheet;
  :Menerapkan kuota dan
  mengusulkan hasil;
  |Admin|
  :Menyusun draf berita acara;
  |Kepala BPS|
  :Meninjau usulan hasil
  dan draf berita acara;
repeat while (Perlu koreksi?) is (Ya)
:Mengesahkan berita acara;
|Admin|
:Mengarsipkan rekap dan
berita acara;
stop
@enduml
```

## 2. Proses bisnis usulan (to-be)

```mermaid
flowchart LR
    Mulai([Mulai])

    subgraph Kepala["Kepala BPS"]
        direction TB
        B1["Menetapkan kebutuhan mitra dan kuota"]
        B2["Meninjau ranking dan draf berita acara"]
        B3{"Hasil sesuai?"}
        B4["Mengesahkan berita acara di aplikasi"]
    end

    subgraph Admin["Admin"]
        direction TB
        A1["Mengatur tingkat kepentingan kriteria dan identitas surat"]
        A3["Melengkapi draf berita acara"]
        A4["Mencetak atau menyimpan hasil untuk arsip"]
    end

    subgraph Panitia["Panitia Seleksi"]
        direction TB
        P1["Memasukkan atau mengimpor data dan nilai mentah pelamar"]
        P2["Memeriksa data serta matriks perhitungan SAW"]
        P3{"Data dan hasil perhitungan benar?"}
        P4["Mengatur kuota dan meninjau status rekomendasi"]
    end

    subgraph Sistem["Sistem SPK (proses otomatis, bukan aktor)"]
        direction TB
        S1["Validasi data pelamar"]
        S2["Konversi crisp, normalisasi, pembobotan, dan ranking SAW"]
        S3["Menetapkan status Lolos, Cadangan, atau Tidak Lolos"]
        S4["Menyajikan berita acara dari data dan hasil aktif"]
    end

    Selesai([Selesai])

    Mulai --> B1 --> A1 --> P1 --> S1 --> S2 --> P2 --> P3
    P3 -- "Belum" --> P1
    P3 -- "Ya" --> P4 --> S3 --> A3 --> S4 --> B2 --> B3
    B3 -- "Perlu koreksi" --> P1
    B3 -- "Sesuai" --> B4 --> A4 --> Selesai

    style Kepala fill:#f7f0cf,stroke:#7b744f,stroke-width:1px
    style Admin fill:#f7f0cf,stroke:#7b744f,stroke-width:1px
    style Panitia fill:#f7f0cf,stroke:#7b744f,stroke-width:1px
    style Sistem fill:#e8f4f8,stroke:#4b7e90,stroke-width:1px
```

**Keluaran:** data pelamar tervalidasi, matriks dan peringkat SAW, status rekomendasi berdasarkan kuota, serta berita acara berstatus Disahkan. Pengesahan adalah status dokumen; implementasi saat ini belum membekukan data dan hasil perhitungan pada saat pengesahan.

### Versi swimlane UML (PlantUML)

```plantuml
@startuml
title Proses Bisnis Usulan - SPK Seleksi Mitra Statistik
|Kepala BPS|
start
:Menetapkan kebutuhan mitra
dan kuota;
|Admin|
:Mengatur tingkat kepentingan
kriteria dan identitas surat;
|Panitia Seleksi|
repeat
  |Panitia Seleksi|
  repeat
    :Memasukkan atau memperbaiki data
    dan nilai mentah pelamar;
    |Sistem SPK|
    :Memvalidasi data pelamar;
    :Mengonversi nilai crisp,
    menormalisasi, membobot,
    dan membuat ranking SAW;
    |Panitia Seleksi|
    :Memeriksa data dan matriks SAW;
  repeat while (Data atau perhitungan perlu koreksi?) is (Ya)
  :Mengatur kuota dan meninjau
  status rekomendasi;
  |Sistem SPK|
  :Menetapkan status Lolos,
  Cadangan, atau Tidak Lolos;
  |Admin|
  :Melengkapi draf berita acara;
  |Sistem SPK|
  :Menyajikan berita acara
  dari data dan hasil aktif;
  |Kepala BPS|
  :Meninjau ranking dan
  draf berita acara;
repeat while (Hasil perlu koreksi?) is (Ya)
:Mengesahkan berita acara
di aplikasi;
|Admin|
:Mencetak atau menyimpan
hasil untuk arsip;
stop
@enduml
```
