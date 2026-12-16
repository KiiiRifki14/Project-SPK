# Proses Bisnis Seleksi Mitra Statistik BPS Kabupaten Subang

Dokumen pendukung **Software Requirements Specification (SRS)** untuk Sistem Pendukung Keputusan (SPK) Seleksi Mitra Statistik dengan metode *Simple Additive Weighting* (SAW).

Versi diagram per aktor yang siap disalin tersedia pada [Kode Mermaid Proses Bisnis SRS](Kode%20Mermaid%20Proses%20Bisnis%20SRS.md).

## 1. Ruang lingkup dan dasar penyusunan

Proses dimulai dari penetapan kebutuhan dan kuota mitra, dilanjutkan dengan pengumpulan data serta nilai calon mitra, penilaian, penetapan hasil, dan penyusunan berita acara. Dokumen ini membahas proses internal BPS Kabupaten Subang. Pelamar merupakan objek data seleksi, **bukan aktor pengguna sistem**.

Proses bisnis **berjalan (as-is)** di bawah adalah rekonstruksi berdasarkan gambaran proses manual pada dokumen proyek, yaitu pengolahan nilai dan pemeringkatan melalui berkas atau spreadsheet. Rincian praktik operasional di lapangan perlu dikonfirmasi kepada BPS sebelum dijadikan pernyataan hasil observasi. Proses bisnis **usulan (to-be)** mengikuti PRD final dan hak akses pada aplikasi Laravel yang ada saat dokumen ini disusun.

## 2. Aktor dan tanggung jawab

| Aktor | Proses berjalan | Proses usulan dalam SPK |
| --- | --- | --- |
| **Kepala BPS** | Menentukan kebutuhan/kuota, meninjau rekap hasil, dan memberi persetujuan atau pengesahan berita acara. | Melihat dashboard, kriteria, data pelamar, perhitungan, ranking, dan laporan; mengesahkan atau membatalkan pengesahan berita acara. |
| **Admin** | Mengelola dokumen administrasi, menyatukan data dan rekap penilaian, serta menyiapkan naskah berita acara. | Mengatur tingkat kepentingan kriteria dan identitas surat; dapat mengelola data pelamar, kuota, serta data sistem. |
| **Panitia Seleksi** | Mengumpulkan dan memeriksa data calon mitra, mencatat nilai seleksi, melakukan perhitungan/pemeringkatan, serta menyerahkan hasil kepada pimpinan. | Memasukkan atau mengimpor data dan nilai mentah pelamar, memeriksa matriks SAW dan ranking, mengatur kuota, serta menyiapkan hasil untuk ditinjau. |

Pembagian pekerjaan pada proses berjalan menggambarkan peran dalam analisis SRS; pembagian tugas resmi dapat disesuaikan dengan SOP rekrutmen yang berlaku.

## 3. Proses bisnis berjalan (as-is)

### 3.1 Kondisi umum

Data identitas dan hasil seleksi dikumpulkan dari berkas atau rekap terpisah. Panitia dan admin memeriksa kelengkapan, mengolah nilai di spreadsheet, lalu menyusun daftar calon mitra berdasarkan hasil penilaian dan kuota. Kepala BPS meninjau hasil sebelum dokumen penetapan ditandatangani. Pada tahap ini, pemindahan data, konsistensi rumus, dan pembaruan rekap bergantung pada pemeriksaan manual.

### 3.2 Alur kegiatan

| No. | Penanggung jawab | Kegiatan | Masukan | Keluaran |
| ---: | --- | --- | --- | --- |
| 1 | Kepala BPS | Menetapkan kebutuhan mitra, periode seleksi, dan kuota yang menjadi acuan panitia. | Kebutuhan kegiatan statistik | Arahan kebutuhan dan kuota |
| 2 | Admin | Menyiapkan format pendataan dan berkas administrasi seleksi. | Arahan pimpinan | Format/berkas kerja |
| 3 | Panitia Seleksi | Mengumpulkan identitas, pendidikan, pengalaman, domisili, serta hasil ujian dan uji CAPI calon mitra. | Berkas dan hasil tes | Data serta nilai mentah calon mitra |
| 4 | Panitia Seleksi, Admin | Memeriksa kelengkapan, kecocokan identitas, dan kemungkinan data ganda; memperbaiki data yang keliru. | Rekap calon mitra | Rekap data yang siap dinilai |
| 5 | Panitia Seleksi | Mengonversi nilai ke skala penilaian, menghitung skor, dan menyusun urutan calon mitra di lembar kerja. | Data mentah dan aturan penilaian | Rekap perhitungan dan peringkat |
| 6 | Panitia Seleksi, Admin | Menerapkan kuota, memisahkan calon lolos, cadangan, dan tidak lolos; menyiapkan rekap serta draf berita acara. | Peringkat dan kuota | Usulan hasil dan draf berita acara |
| 7 | Kepala BPS | Meninjau usulan hasil. Jika perlu koreksi, berkas dikembalikan kepada panitia/admin; jika sesuai, berita acara disahkan. | Usulan hasil dan draf berita acara | Berita acara yang disahkan atau catatan koreksi |
| 8 | Admin | Mengarsipkan rekap dan berita acara untuk kebutuhan administrasi seleksi. | Dokumen hasil seleksi | Arsip hasil seleksi |

```mermaid
flowchart TD
    A([Mulai]) --> B["Kepala BPS: menetapkan kebutuhan dan kuota"]
    B --> C["Admin: menyiapkan format dan berkas kerja"]
    C --> D["Panitia: mengumpulkan data dan nilai calon mitra"]
    D --> E["Panitia dan Admin: memeriksa serta merekap data"]
    E --> F["Panitia: menghitung nilai dan menyusun peringkat di spreadsheet"]
    F --> G["Panitia dan Admin: menyusun usulan hasil serta draf berita acara"]
    G --> H{"Kepala BPS: hasil sesuai?"}
    H -- "Perlu koreksi" --> E
    H -- "Sesuai" --> I["Kepala BPS: mengesahkan berita acara"]
    I --> J["Admin: mengarsipkan dokumen"]
    J --> K([Selesai])
```

### 3.3 Permasalahan yang menjadi dasar usulan

1. Data dan nilai dari beberapa sumber perlu disalin serta diperiksa berulang kali sehingga rawan salah input atau duplikasi.
2. Perubahan data, bobot, atau kuota mengharuskan pengecekan ulang rumus dan rekap peringkat.
3. Langkah konversi nilai, normalisasi, dan pembobotan sulit ditelusuri jika hanya tersedia skor akhir.
4. Penyusunan rekap hasil dan berita acara membutuhkan pemindahan data dari lembar kerja ke dokumen lain.

## 4. Proses bisnis usulan (to-be)

### 4.1 Aturan dan batas sistem

- Ketiga aktor masuk ke aplikasi menggunakan akun sesuai perannya. Aplikasi ini tidak menyediakan pendaftaran mandiri bagi pelamar.
- Admin mengelola **tingkat kepentingan** lima kriteria. Sistem menghitung bobot proporsional `w_j = tingkat_kepentingan_j / jumlah_seluruh_tingkat_kepentingan`. Acuan awalnya ialah C1 ujian kompetensi, C2 pengalaman lapangan, C3 kemahiran CAPI, C4 pendidikan terakhir, dan C5 jarak domisili.
- Admin atau Panitia Seleksi mengisi data mentah pelamar secara langsung atau melalui impor Excel. Data identitas, termasuk NIK 16 digit, diperiksa oleh validasi aplikasi.
- Sistem mengonversi data mentah menjadi nilai *crisp* sesuai PRD, lalu menghitung matriks normalisasi: C1–C4 sebagai **benefit** dan C5 sebagai **cost**. Skor preferensi dihitung dengan `V_i = Σ(w_j × r_ij)`.
- Sistem mengurutkan skor dari tertinggi ke terendah. Untuk skor yang sama, urutan pembandingnya adalah nilai mentah C1, nilai mentah C2, lalu jarak mentah C5 dari yang paling kecil.
- Admin atau Panitia Seleksi mengatur kuota lolos dan cadangan. Sistem memberi status **Lolos**, **Cadangan**, atau **Tidak Lolos** menurut urutan peringkat dan kuota.
- Admin melengkapi metadata surat/berita acara. Kepala BPS meninjau hasil dan mengubah status pengesahan berita acara menjadi **Disahkan** atau kembali ke **Draft**. Laporan dapat dicetak atau disimpan sebagai PDF melalui fungsi cetak browser.

### 4.2 Alur kegiatan

| No. | Penanggung jawab | Kegiatan dalam sistem | Masukan | Keluaran |
| ---: | --- | --- | --- | --- |
| 1 | Kepala BPS, Admin | Menyepakati kebutuhan dan kuota seleksi; admin menyiapkan konfigurasi periode/surat dan kriteria. | Kebutuhan kegiatan, kebijakan penilaian | Parameter awal seleksi |
| 2 | Admin | Mengatur tingkat kepentingan C1–C5 bila diperlukan; sistem memperbarui bobot otomatis. | Tingkat kepentingan skala 1–5 | Bobot kriteria aktif |
| 3 | Panitia Seleksi, Admin | Menambah, mengubah, menghapus, atau mengimpor data pelamar dan nilai mentah. | Identitas, ujian, pengalaman, CAPI, pendidikan, jarak | Data pelamar tersimpan |
| 4 | Panitia Seleksi | Memeriksa data pelamar dan hasil perhitungan pada empat tampilan: data mentah, matriks *crisp* X, matriks normalisasi R, dan matriks berbobot/skor V. Jika ada kesalahan data, kembali ke langkah 3. | Data pelamar dan bobot | Data yang siap diajukan sebagai hasil seleksi |
| 5 | Sistem | Menghitung SAW dan menyusun peringkat sesuai aturan PRD. | Data pelamar dan bobot aktif | Peringkat serta jejak perhitungan |
| 6 | Panitia Seleksi, Admin | Mengatur kuota lalu meninjau status rekomendasi; hasil dapat diekspor ke Excel. | Peringkat dan kuota | Daftar lolos, cadangan, dan tidak lolos |
| 7 | Admin | Mengisi nomor surat, periode, tanggal, dan identitas penandatangan pada berita acara. | Hasil seleksi dan identitas surat | Draf berita acara |
| 8 | Kepala BPS | Meninjau ranking dan draf berita acara. Bila sesuai, mengesahkan melalui akun Kepala BPS; bila perlu perbaikan, menyampaikan koreksi agar data atau pengaturan diperbaiki. | Draf dan rekap hasil | Status pengesahan atau koreksi |
| 9 | Admin, Panitia Seleksi | Mencetak/menyimpan PDF berita acara dan mengekspor rekap sesuai kebutuhan arsip internal. | Laporan dan ranking | Dokumen serta rekap hasil seleksi |

```mermaid
flowchart TD
    A([Mulai]) --> B["Kepala BPS: menetapkan kebutuhan dan kuota"]
    B --> C["Admin: menyiapkan kriteria dan identitas surat"]
    C --> D["Panitia/Admin: memasukkan atau mengimpor data pelamar"]
    D --> E{"Data dan nilai sudah benar?"}
    E -- Belum --> D
    E -- Ya --> F["Sistem: konversi crisp, normalisasi, pembobotan, dan ranking SAW"]
    F --> G["Panitia/Admin: memeriksa matriks dan mengatur kuota"]
    G --> H["Sistem: memberi status lolos, cadangan, tidak lolos"]
    H --> I["Admin: menyiapkan draf berita acara"]
    I --> J{"Kepala BPS: hasil sesuai?"}
    J -- "Perlu koreksi" --> D
    J -- "Sesuai" --> K["Kepala BPS: mengesahkan berita acara"]
    K --> L["Admin/Panitia: mencetak dan mengarsipkan hasil"]
    L --> M([Selesai])
```

### 4.3 Hak akses pada aplikasi

| Kegiatan | Kepala BPS | Admin | Panitia Seleksi |
| --- | :---: | :---: | :---: |
| Melihat dashboard, kriteria, pelamar, perhitungan, ranking, dan laporan | ✓ | ✓ | ✓ |
| Mengubah atau mereset tingkat kepentingan kriteria | — | ✓ | — |
| Mengelola dan mengimpor/mengekspor data pelamar | — | ✓ | ✓ |
| Mengatur kuota lolos dan cadangan | — | ✓ | ✓ |
| Mengekspor ranking ke Excel | ✓ | ✓ | ✓ |
| Mengubah identitas surat/berita acara | — | ✓ | — |
| Mengesahkan atau membatalkan pengesahan berita acara | ✓ | — | — |
| Mereset seluruh data sistem | — | ✓ | — |

### 4.4 Keluaran proses

1. Data pelamar dan nilai mentah yang tersimpan serta dapat diekspor.
2. Bobot kriteria, matriks *crisp* X, matriks normalisasi R, dan hasil pembobotan yang dapat diperiksa.
3. Peringkat calon mitra dengan skor preferensi dan status rekomendasi berdasarkan kuota.
4. Berita acara seleksi berstatus Draft atau Disahkan yang dapat dicetak/disimpan sebagai PDF.

**Catatan batas implementasi:** Status pengesahan saat ini disimpan pada pengaturan berita acara. Aplikasi belum membuat salinan tetap (*snapshot*) data pelamar, bobot, kuota, dan ranking pada saat pengesahan; perubahan data setelah itu dapat mengubah isi laporan yang dihitung ulang. Jika SRS mensyaratkan hasil final yang tidak berubah, mekanisme pembekuan hasil dan riwayat persetujuan perlu ditambahkan sebagai kebutuhan terpisah.

## 5. Perbandingan proses

| Aspek | Proses berjalan | Proses usulan |
| --- | --- | --- |
| Pendataan | Berkas dan rekap spreadsheet yang dihimpun manual | Input terpusat atau impor Excel ke aplikasi |
| Validasi | Pemeriksaan manual oleh panitia/admin | Validasi input aplikasi disertai pemeriksaan substantif oleh panitia |
| Perhitungan | Rumus dan urutan diperiksa dalam lembar kerja | SAW dihitung otomatis dan matriksnya ditampilkan |
| Kuota dan status | Penandaan hasil pada rekap manual | Status rekomendasi mengikuti peringkat dan kuota aktif |
| Persetujuan | Peninjauan dan tanda tangan dokumen | Peninjauan hasil serta pengesahan status berita acara oleh akun Kepala BPS |
| Laporan | Rekap dipindahkan ke naskah berita acara | Berita acara dibentuk dari data sistem dan dicetak melalui browser |

## 6. Rujukan

- [PRD final SPK](product_requirement_document_prd_final_spk.md), khususnya spesifikasi matematis SAW dan enam modul aplikasi.
- [Gambaran dan Alur Sistem SPK BPS Subang](Gambaran%20dan%20Alur%20Sistem%20SPK%20BPS%20Subang.md), sebagai dasar rekonstruksi proses manual.
- Implementasi aplikasi: `routes/web.php`, `app/Services/SawCalculatorService.php`, dan pengendali modul pada `app/Http/Controllers/`.
