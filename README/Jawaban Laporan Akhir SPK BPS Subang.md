# Jawaban Laporan Akhir Proyek SPK
**Sistem Pendukung Keputusan (SPK) Seleksi Mitra Statistik BPS Kabupaten Subang (Metode SAW)**
Kelompok 8, D3 Sistem Informasi, Politeknik Negeri Subang

---

## Bagian 1: Arsitektur Perangkat Lunak, Teknologi, dan Antarmuka

### 1. Arsitektur Perangkat Lunak dan Teknologi yang Digunakan

Kami membangun aplikasi SPK ini memakai framework **Laravel 13** (PHP 8.5) dengan pola **MVC (Model-View-Controller)** ditambah satu lapisan khusus bernama *Service Layer*. Pemisahan ini sengaja kami buat agar rumus matematika *Simple Additive Weighting* (SAW) tidak bercampur dengan kode tampilan atau query database di controller.

Tampilan antarmuka dibuat menggunakan **Laravel Blade** dan **Tailwind CSS v4** yang dikompilasi lewat **Vite 8**. Halamannya sudah responsif untuk layar HP maupun laptop, termasuk aturan cetak khusus `@media print` supaya dokumen Berita Acara bisa langsung diprint atau disimpan ke PDF ukuran A4 dengan rapi.

Di sisi backend dan keamanan, aplikasi ini terhubung ke database **MySQL** (`spk_bps_subang`) lewat Eloquent ORM. Ada 5 tabel utama yang dipakai: `users`, `sessions`, `kriterias`, `pelamars`, dan `pengaturans`. Khusus tabel `pelamars`, kami hanya menyimpan data mentah (`c1_mentah` sampai `c5_mentah`) tanpa menyimpan nilai konversi ke database, supaya aturan konversi tidak tumpang tindih kalau suatu saat diubah. Untuk pembagian hak akses, kami memakai middleware `EnsureRole` yang membedakan tiga akun: **Admin BPS** (`admin`), **Panitia Seleksi** (`panitia`), dan **Kepala BPS** (`kepala_bps`).

Seluruh hitungan SAW kami taruh di `SawCalculatorService`. File ini yang mengurus pembobotan otomatis dari skala kepentingan 1 sampai 5, konversi data mentah ke skala crisp 1 sampai 5, perhitungan empat matriks, pemecah nilai kembar (*tie-breaker*), sampai penentuan status lolos atau cadangan. Untuk fitur impor dan ekspor data Excel (`.xlsx`), kami memakai library **PhpSpreadsheet** dengan format sel bertipe *string* pada kolom NIK dan nomor HP supaya 16 digit NIK tidak berubah jadi angka eksponensial saat dibuka di Excel. Pengujian aplikasinya sendiri dijalankan menggunakan **PHPUnit 12** dengan database sementara SQLite *in-memory*.

### 2. Cara Kerja Antarmuka Utama untuk Input Data dan Proses Keputusan

Aplikasi ini dibagi menjadi enam halaman yang alurnya mengikuti urutan kerja panitia di lapangan:

1. **Login dan Dashboard Utama**
   > *[Sisipkan Screenshot Halaman Login & Dashboard Utama di sini]*

   Pengguna masuk terlebih dahulu menggunakan akun sesuai perannya (Admin, Panitia, atau Kepala BPS). Begitu masuk ke Dashboard, layar langsung menampilkan jumlah pelamar terdaftar, kuota lolos, kuota cadangan, skor tertinggi sementara, grafik asal kecamatan di Kabupaten Subang, serta status Berita Acara SK apakah masih *Draft* atau sudah *Resmi Disahkan*.

2. **Manajemen Kriteria dan Bobot**
   > *[Sisipkan Screenshot Halaman Data Kriteria & Acuan Konversi Subkriteria di sini]*

   Di halaman ini, Admin bisa mengubah tingkat kepentingan tiap kriteria (C1 sampai C5) dengan skala 1 sampai 5. Begitu disimpan, sistem langsung menghitung bobot desimalnya (`w_j = k_j / total kepentingan`) dan memastikan jumlah total bobot tetap `1.0000`. Di bagian bawah juga ada tab acuan konversi subkriteria sebagai panduan bagaimana nilai mentah pelamar diubah ke angka 1 sampai 5. Untuk akun Panitia, halaman ini hanya bisa dilihat tanpa tombol ubah.

3. **Data Pelamar (Input Manual dan Excel)**
   > *[Sisipkan Screenshot Halaman Data Pelamar & Modal Tambah Pelamar di sini]*

   Panitia atau Admin memasukkan data calon mitra lewat tombol *Tambah Pelamar*. Form inputnya memvalidasi NIK agar harus tepat 16 digit dan tidak boleh ganda, menyediakan pilihan 30 kecamatan resmi di Kabupaten Subang, serta memberi batas minimal jarak 0.1 km pada kriteria C5 agar tidak terjadi error pembagian nol saat dihitung. Kalau pelamarnya banyak, panitia tinggal mengunduh template `.xlsx`, mengisi datanya di Excel, lalu mengunggah kembali lewat fitur *Import Excel*.

4. **Dapur Hitung SAW**
   > *[Sisipkan Screenshot Halaman Dapur Hitung SAW di sini]*

   Halaman ini menampilkan rincian perhitungan SAW tahap demi tahap dalam empat tabel berurutan: Tabel 1 Data Mentah, Tabel 2 Matriks Keputusan X (hasil konversi crisp 1 sampai 5), Tabel 3 Matriks Normalisasi R lengkap dengan nilai maksimum dan minimum tiap kolom, serta Tabel 4 Vektor Preferensi V (`w_j × r_ij`). Tujuannya agar panitia maupun penguji bisa mengecek asal-usul setiap angka tanpa merasa hasilnya muncul secara tiba-tiba.

5. **Hasil Perangkingan dan Pengaturan Kuota**
   > *[Sisipkan Screenshot Halaman Hasil Perangkingan di sini]*

   Pelamar diurutkan dari skor akhir tertinggi ke terendah. Jika ada dua pelamar yang skor akhirnya sama persis, sistem memberi tanda *Tie-Breaker* dan membandingkan nilai ujian mentah (C1), lalu pengalaman survei (C2), lalu jarak terdekat (C5). Panitia bisa langsung menaikkan atau menurunkan kuota *Lolos* dan *Cadangan* memakai tombol `+` atau `-` dan status kelulusan di tabel langsung ikut berubah. Sementara itu, akun Kepala BPS hanya melihat halaman ini dalam mode tinjauan tanpa bisa mengubah kuota.

6. **Berita Acara SK dan Pengesahan Kepala BPS**
   > *[Sisipkan Screenshot Halaman Laporan Berita Acara A4 & Panel Pengesahan di sini]*

   Halaman terakhir berisi format surat Berita Acara resmi BPS Kabupaten Subang yang sudah memuat daftar pelamar Lolos Utama dan Cadangan. Admin dapat mengatur nomor SK, nama periode survei, dan kop penanda tangan. Setelah semuanya siap, Kepala BPS login untuk meninjau daftar tersebut di panel pengesahan, menuliskan catatan pimpinan jika ada, lalu menekan tombol *Sahkan Berita Acara Resmi*. Begitu disahkan, lembar cetak A4 otomatis menampilkan tanda pengesahan resmi beserta tanggal dan waktunya.

---

## Bagian 2: Pengujian Sistem dan Akurasi Metode Pengambilan Keputusan

### 1. Skenario Pengujian dan Matriks Evaluasi

Untuk memastikan perhitungan SAW di dalam kode tidak meleset dari hitungan manual, kami melakukan dua lapis pemeriksaan. Pertama, kami membandingkan hasil 8 data sampel pelamar Subang secara manual memakai rumus Bab 5 Buku Ajar SPK Polsub. Kedua, kami menulis **14 skenario pengujian otomatis di PHPUnit** (total 96 pengecekan asersi) yang mencakup perhitungan matematika di `SawCalculatorServiceTest` dan alur fitur serta hak akses di `SpkApplicationTest`. Seluruh 14 tes tersebut lolos semua (*passed*).

| No | Bagian yang Diuji | Skenario Uji | Cara Mengecek / Hasil yang Diharapkan | Status |
| :--- | :--- | :--- | :--- | :--- |
| 1 | Konversi nilai mentah ke crisp (1-5) | Memasukkan nilai mentah campuran angka dan teks pendidikan (`S1`, `D3`, `SMA/SMK`) serta jarak `C5`. | Data Asep (`88.5, 4, 92, S1, 3.2`) harus keluar tepat menjadi `[5, 4, 5, 5, 2]`. | Lolos |
| 2 | Normalisasi bobot dari skala kepentingan | Menguji bobot bawaan `[5, 4, 4, 3, 2]` (total 18) dan skenario saat C5 diubah Admin menjadi 4. | Bobot default harus menghasilkan `[0.2778, 0.2222, 0.2222, 0.1667, 0.1111]` dengan jumlah tepat 1.0000. | Lolos |
| 3 | Normalisasi Benefit dan Cost | Menguji kolom Benefit (`x / max`) dan Cost (`min / x`), termasuk proteksi jarak minimum 0.1 km. | Nilai R di C5 cocok 4 angka di belakang koma (`1.0000`, `0.5000`, `0.3333`) tanpa error `NaN` atau pembagian nol. | Lolos |
| 4 | Pemecah nilai kembar (*Tie-Breaker*) | Menguji dua kandidat dengan skor crisp dan nilai V sama persis, tetapi nilai ujian mentah C1 berbeda (`84` vs `80`). | Kandidat dengan nilai ujian mentah `84` otomatis naik ke peringkat 1 dan badge *Tie-Breaker* muncul. | Lolos |
| 5 | Kuota, validasi NIK, dan Excel | Input NIK kurang dari 16 digit, NIK duplikat, pembagian kuota `Lolos`/`Cadangan`, serta download `.xlsx`. | NIK pendek atau duplikat ditolak form; file template, export pelamar, dan export ranking terbaca valid sebagai `.xlsx`. | Lolos |
| 6 | Pembatasan hak akses 3 aktor | Mencoba akses fitur terlarang antar peran `admin`, `panitia`, dan `kepala_bps`. | Panitia gagal ubah bobot/SK/pengesahan; Admin gagal sahkan SK; Kepala BPS gagal input pelamar/kuota namun berhasil mengesahkan dan membatalkan SK. | Lolos |

---

## Bagian 3: Risiko Etis, Privasi Data, dan Akuntabilitas (*Human-in-the-Loop*)

### 1. Risiko Etis dan Privasi Data (Merujuk ISO/IEC 27002 dan UU PDP)

Di dalam tabel `pelamars`, sistem ini menyimpan data pribadi pelamar seperti nama lengkap, **NIK 16 digit**, nomor HP/WhatsApp, jenis kelamin, kecamatan domisili, riwayat pendidikan, dan nilai tes. Kalau merujuk pada **UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)** dan standar kontrol keamanan **ISO/IEC 27002**, ada beberapa risiko yang perlu diwaspadai:

1. **Kebocoran data identitas (NIK dan nomor HP)**: Jika akun pengelola dibobol atau file hasil ekspor Excel dibagikan sembarangan, data kependudukan pelamar bisa disalahgunakan untuk penipuan atau registrasi ilegal (terkait kontrol akses pada ISO 27002 Klausul 5.15–5.18 dan perlindungan data sensitif pada Klausul 8.11).
2. **Pengubahan bobot atau nilai secara sepihak**: Kalau semua orang bisa mengubah bobot kriteria sesuka hati tanpa pengawasan, peringkat bisa digeser demi meloloskan pihak tertentu (berkaitan dengan pemisahan tugas / *Segregation of Duties* di ISO 27002 Klausul 5.3).
3. **Potensi ketimpangan terhadap pelamar baru dan wilayah jauh**: Kriteria pengalaman survei (C2) dan jarak domisili (C5) bisa membuat pelamar *fresh graduate* (pengalaman 0 kali) atau warga kecamatan yang jauh dari pusat kota (lebih dari 25 km) kalah bersaing dengan pelamar lama di sekitar Subang Kota.

### 2. Menjaga Akuntabilitas, *Human-in-the-Loop*, dan Mencegah Diskriminasi

Agar keputusan tidak sepenuhnya diserahkan ke mesin dan tetap bisa dipertanggungjawabkan:

1. **Keputusan akhir tetap di tangan manusia lewat 3 peran terpisah**: Aplikasi hanya menghitung dan menyusun peringkat rekomendasi, bukan otomatis menetapkan kelulusan. Pembagian tugasnya jelas: **Admin BPS** mengatur bobot dan parameter SK, **Panitia Seleksi** mengelola data pelamar serta kuota, dan **Kepala BPS** meninjau hasilnya sebelum mengklik tombol *Sahkan Berita Acara Resmi*. Sistem juga mencatat siapa yang mengesahkan, jam pengesahan, serta catatan pimpinan. Jika ada hal yang dirasa kurang tepat, Kepala BPS bisa membatalkan pengesahan untuk direvisi oleh panitia.
2. **Perhitungan dibuka transparan lewat Dapur SAW**: Karena keempat matriks (Mentah, X, R, dan W×R) ditampilkan semua di halaman Dapur Hitung SAW, panitia dan pimpinan bisa memeriksa alasan mengapa seseorang berada di peringkat tertentu, termasuk saat terjadi seri (*tie-breaker*).
3. **Kriteria berbasis kompetensi dan keamanan dasar**: Jenis kelamin hanya dicatat sebagai data demografi pelamar dan tidak dimasukkan ke dalam perhitungan bobot SAW sama sekali (begitu pula tidak ada kolom suku, agama, atau latar belakang pribadi lain). Pada bobot bawaan, Nilai Ujian Kompetensi (kepentingan 5) dan Kemahiran CAPI (kepentingan 4) dibuat lebih besar dibanding Jarak Domisili (kepentingan 2), sehingga pelamar yang kompeten dari kecamatan jauh tetap punya peluang besar untuk lolos. Password akun juga di-hash memakai Bcrypt dan setiap form dilengkapi proteksi CSRF.

---

## Bagian 4: Kendala Pengerjaan dan Rencana Pengembangan Lanjutan (*Future Work*)

### 1. Kendala yang Dihadapi dan Cara Mengatasinya

Kendala pertama muncul saat spesifikasi proyek diperbarui ke PRD v2.0. Di prototipe awal berbasis React dan `LocalStorage`, bobot masih diinput langsung sebagai desimal dan data mentah langsung masuk ke matriks tanpa konversi crisp. Selain itu, penyimpanan `LocalStorage` hanya menempel di satu browser dan tidak bisa memisahkan hak akses antar aktor. Untuk mengatasinya, kami migrasi penuh ke **Laravel 13 dan MySQL**, memindahkan seluruh rumus ke `SawCalculatorService`, lalu mengarsipkan kode React lama agar tidak bentrok.

Kendala kedua berkaitan dengan format NIK di Excel dan konfigurasi server lokal. Pada awalnya saat mencoba ekspor `.xlsx`, NIK 16 digit rawan terbaca sebagai angka ilmiah (`3.213E+15`) oleh Excel, dan di sisi laptop sempat terjadi kendala Apache XAMPP tidak mau menyala. Solusinya, kami memaksa kolom NIK dan nomor HP ditulis sebagai tipe string (`DataType::TYPE_STRING`) di PhpSpreadsheet, menyediakan tombol unduh template Excel, menambahkan validasi tepat 16 digit NIK unik, serta menjalankan aplikasi lewat `php artisan serve` yang langsung terhubung ke MySQL XAMPP.

Kendala ketiga ada pada alur otorisasi. Awalnya sistem hanya memiliki dua aktor (Admin dan Panitia), sehingga proses pengesahan oleh pimpinan belum terakomodasi di dalam aplikasi. Kami akhirnya merombak middleware menjadi `EnsureRole` untuk 3 aktor dengan menambah akun khusus Kepala BPS dan fitur pengesahan pada tabel `pengaturans`.

### 2. Rencana Pengembangan Lanjutan (*Future Work*)

Jika sistem ini ingin dipakai langsung untuk operasional rutin di BPS Kabupaten Subang, ada beberapa pengembangan lanjutan yang paling realistis untuk ditambahkan:

1. **Pengelolaan multi-periode survei.** Saat ini data pelamar dan kuota berlaku untuk satu periode aktif. Ke depannya perlu tabel periode kegiatan (misalnya memisahkan data Sensus Pertanian, Susenas, dan Sakernas) supaya riwayat seleksi tiap kegiatan tidak tertimpa saat periode baru dibuka.
2. **Manajemen pengguna dan log aktivitas.** Menambahkan menu kelola akun serta ganti password langsung dari halaman Admin, menyembunyikan tombol akun uji coba login saat sudah masuk mode produksi (`APP_DEBUG=false`), dan menambah catatan riwayat (*audit log*) untuk melacak siapa yang mengubah nilai pelamar atau bobot kriteria.
3. **Kuota per kecamatan dan integrasi peta jarak.** Karena kebutuhan mitra BPS biasanya tersebar per wilayah tugas di 30 kecamatan Kabupaten Subang, sistem sebaiknya mendukung kuota per kecamatan, bukan hanya peringkat umum se-kabupaten. Jarak domisili (C5) juga bisa dihitung otomatis lewat koordinat peta agar panitia tidak perlu mengukur manual.
4. **Masking NIK dan tanda tangan elektronik.** Untuk keamanan data pribadi yang lebih kuat saat dipakai online, tampilan NIK pada daftar umum sebaiknya disamarkan sebagian (misalnya `321301******0001`) dan aplikasi dijalankan lewat HTTPS. Pada dokumen Berita Acara cetak, ke depannya juga bisa disisipkan QR Code verifikasi atau Tanda Tangan Elektronik (TTE) resmi instansi.
