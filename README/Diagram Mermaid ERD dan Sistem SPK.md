# Kumpulan Kode Mermaid — SPK Mitra Statistik BPS Kabupaten Subang

File ini berisi kode Mermaid siap salin untuk dokumentasi / laporan / sidang proyek **SPK Seleksi Mitra Statistik BPS Kabupaten Subang (Metode SAW — Laravel 13)** dengan **3 Aktor RBAC**:
- **Admin BPS** (`admin`)
- **Panitia Seleksi** (`panitia`)
- **Kepala BPS Subang** (`kepala_bps`)

Cara pakai:
1. Pilih salah satu blok ```` ```mermaid ```` di bawah ini (salin isinya saja tanpa tanda backtick ```` ``` ````).
2. Tempel ke [Mermaid Live Editor](https://mermaid.live/) atau editor diagram lain yang mendukung Mermaid.

---

## 1. ERD Crow's Foot (Sesuai Skema Database Aktual Laravel)

Mencakup seluruh tabel inti SPK ditambah tabel `sessions` yang memiliki Foreign Key fisik (`user_id` -> `users.id`) serta relasi pengesahan Berita Acara (`pengaturans.disahkan_oleh` -> `users.id`):

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar role "admin | panitia | kepala_bps"
        varchar jabatan
        timestamp email_verified_at
        varchar password
        varchar remember_token
        timestamp created_at
        timestamp updated_at
    }

    sessions {
        varchar id PK
        bigint user_id FK
        varchar ip_address
        text user_agent
        longtext payload
        int last_activity
    }

    kriterias {
        bigint id PK
        varchar kode UK "C1 - C5"
        varchar nama
        varchar sifat "benefit | cost"
        tinyint tingkat_kepentingan "skala 1 - 5"
        decimal bobot "w_j = k_j / sum(k)"
        varchar satuan
        text keterangan
        timestamp created_at
        timestamp updated_at
    }

    pelamars {
        bigint id PK
        varchar kode_pelamar UK
        varchar nik "16 digit (indexed)"
        varchar nama
        varchar jenis_kelamin "L | P"
        varchar no_hp
        varchar kecamatan
        decimal c1_mentah "Nilai Ujian Kompetensi"
        smallint c2_mentah "Pengalaman Survei"
        decimal c3_mentah "Kemahiran CAPI"
        varchar c4_mentah "S1 | D3 | SMA/SMK"
        decimal c5_mentah "Jarak Domisili (KM)"
        timestamp created_at
        timestamp updated_at
    }

    pengaturans {
        bigint id PK
        int kuota_lolos
        int kuota_cadangan
        varchar nama_periode
        varchar nomor_sk
        date tanggal_sk
        varchar kepala_bps_nama
        varchar kepala_bps_nip
        varchar ketua_panitia_nama
        varchar instansi
        text alamat_instansi
        varchar status_pengesahan "draft | disahkan"
        bigint disahkan_oleh FK
        timestamp disahkan_pada
        text catatan_pengesahan
        timestamp created_at
        timestamp updated_at
    }

    users ||--o{ sessions : "memiliki"
    users ||--o{ pengaturans : "mengesahkan (kepala_bps)"
    users ||..o{ pelamars : "mengelola (admin/panitia)"
    users ||..o{ kriterias : "mengatur (admin)"
    kriterias }o..o{ pelamars : "menilai (kalkulasi SAW)"
    pengaturans ||..o{ pelamars : "menentukan kuota & SK"
```

---

## 2. ERD Crow's Foot (Versi Ringkas 4 Tabel Inti SPK)

Gunakan versi ini jika laporan hanya ingin menampilkan 4 tabel bisnis utama (tanpa tabel autentikasi sesi bawaan Laravel `sessions`):

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar role "admin | panitia | kepala_bps"
        varchar jabatan
        varchar password
        timestamp created_at
        timestamp updated_at
    }

    kriterias {
        bigint id PK
        varchar kode UK "C1 - C5"
        varchar nama
        varchar sifat "benefit | cost"
        tinyint tingkat_kepentingan "skala 1 - 5"
        decimal bobot "w_j = k_j / sum(k)"
        varchar satuan
        text keterangan
        timestamp created_at
        timestamp updated_at
    }

    pelamars {
        bigint id PK
        varchar kode_pelamar UK
        varchar nik "16 digit"
        varchar nama
        varchar jenis_kelamin "L | P"
        varchar no_hp
        varchar kecamatan
        decimal c1_mentah "Nilai Ujian Kompetensi"
        smallint c2_mentah "Pengalaman Survei"
        decimal c3_mentah "Kemahiran CAPI"
        varchar c4_mentah "S1 | D3 | SMA/SMK"
        decimal c5_mentah "Jarak Domisili (KM)"
        timestamp created_at
        timestamp updated_at
    }

    pengaturans {
        bigint id PK
        int kuota_lolos
        int kuota_cadangan
        varchar nama_periode
        varchar nomor_sk
        date tanggal_sk
        varchar kepala_bps_nama
        varchar kepala_bps_nip
        varchar ketua_panitia_nama
        varchar instansi
        text alamat_instansi
        varchar status_pengesahan "draft | disahkan"
        bigint disahkan_oleh FK
        timestamp disahkan_pada
        text catatan_pengesahan
        timestamp created_at
        timestamp updated_at
    }

    users ||--o{ pengaturans : "mengesahkan (kepala_bps)"
    users ||..o{ pelamars : "mengelola (admin/panitia)"
    users ||..o{ kriterias : "mengatur (admin)"
    kriterias }o..o{ pelamars : "menilai (kalkulasi SAW)"
    pengaturans ||..o{ pelamars : "menentukan kuota & SK"
```

---

## 3. Diagram Aktor & Hak Akses Fitur (Pengganti Use Case)

Menjelaskan pembagian hak akses antara **Admin BPS**, **Panitia Seleksi**, dan **Kepala BPS Subang** sesuai route `routes/web.php`:

```mermaid
flowchart LR
    A(["Admin BPS"])
    P(["Panitia Seleksi"])
    K(["Kepala BPS Subang"])

    subgraph SPK["Sistem SPK Mitra Statistik BPS Subang"]
        direction TB
        UC1(["Login & Logout"])
        UC2(["Lihat Dashboard, Dapur SAW & Ranking"])
        UC3(["Lihat & Cetak Berita Acara SK"])

        UC4(["Kelola Data Pelamar & Import/Export Excel"])
        UC5(["Muat Data Sampel & Atur Kuota Seleksi"])

        UC6(["Ubah & Reset Kepentingan/Bobot Kriteria"])
        UC7(["Ubah Pengaturan Nomor SK & Kop Surat"])
        UC8(["Reset Seluruh Data Sistem"])

        UC9(["Tinjau & Sahkan / Batalkan Pengesahan Berita Acara"])
    end

    A --> UC1
    A --> UC2
    A --> UC3
    A --> UC4
    A --> UC5
    A --> UC6
    A --> UC7
    A --> UC8

    P --> UC1
    P --> UC2
    P --> UC3
    P --> UC4
    P --> UC5

    K --> UC1
    K --> UC2
    K --> UC3
    K --> UC9
```

---

## 4. Sequence Diagram Alur Kerja Utama SPK (3 Aktor)

Menunjukkan alur interaksi berurutan dari konfigurasi bobot oleh Admin, input pelamar & penetapan kuota oleh Panitia, hingga peninjauan dan pengesahan resmi Berita Acara oleh Kepala BPS:

```mermaid
sequenceDiagram
    actor A as Admin BPS
    actor P as Panitia Seleksi
    actor K as Kepala BPS Subang
    participant Web as Aplikasi Laravel SPK
    participant SAW as SawCalculatorService
    database DB as MySQL spk_bps_subang

    Note over A,DB: Tahap 1 - Konfigurasi Kriteria & Pengaturan SK (Admin)
    A->>Web: Login & atur tingkat kepentingan kriteria (C1-C5)
    Web->>SAW: Hitung bobot w_j = k_j / sum(k)
    SAW-->>Web: Bobot ternormalisasi (sum = 1.0000)
    Web->>DB: Simpan ke tabel kriterias & pengaturans (status: draft)

    Note over P,DB: Tahap 2 - Input Pelamar & Kalkulasi SAW (Panitia / Admin)
    P->>Web: Login, input pelamar / import Excel (.xlsx)
    Web->>DB: Simpan data mentah (c1_mentah - c5_mentah) ke pelamars
    P->>Web: Buka Dapur SAW / Ranking & atur kuota lulus
    Web->>DB: Ambil data kriterias, pelamars, pengaturans
    Web->>SAW: Proses 4 matriks (Mentah -> X -> R -> WxR) + Tie-Breaker
    SAW-->>Web: Hasil skor V_i, peringkat, & status Lolos/Cadangan
    Web-->>P: Tampilkan Ranking & export Excel

    Note over K,DB: Tahap 3 - Tinjauan & Pengesahan Akhir (Kepala BPS)
    K->>Web: Login, tinjau Dashboard, Ranking & Berita Acara
    K->>Web: Klik Sahkan Berita Acara Resmi (+ catatan opsional)
    Web->>DB: Update status_pengesahan = disahkan, disahkan_oleh, disahkan_pada
    DB-->>Web: Tersimpan
    Web-->>K: Dokumen Berita Acara sah & siap cetak (A4 / PDF)
```
