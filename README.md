# PMB XRPL Feeder

Sistem Informasi **Penerimaan Mahasiswa Baru (PMB)** dan **Identity and Access Management (IAM)** berbasis Laravel 12. Sistem ini dirancang untuk mengelola seluruh siklus penerimaan mahasiswa baru: mulai dari registrasi akun, pendaftaran online, skema biaya dan potongan SPP marketing, ujian berbasis komputer (CBT), verifikasi berkas dan pembayaran, hingga integrasi data feeder PDDIKTI dengan ID eksternal berformat UUID.

---

## Daftar Isi
1. [Fitur Utama](#fitur-utama)
2. [Struktur Diagram Sistem & Alur](#struktur-diagram-sistem--alur)
3. [Tumpukan Teknologi & Persyaratan](#tumpukan-teknologi--persyaratan)
4. [Instalasi Lokal & Konfigurasi](#instalasi-lokal--konfigurasi)
5. [Matriks Hak Akses & Role](#matriks-hak-akses--role)
6. [Tutorial Operasional Lengkap Berdasarkan Role](#tutorial-operasional-lengkap-berdasarkan-role)
   - [1. Super Admin](#1-role-super-admin)
   - [2. Admin PMB](#2-role-admin-pmb)
   - [3. Petugas Pendaftaran PMB](#3-role-petugas-pendaftaran-pmb)
   - [4. Verifikator Berkas PMB](#4-role-verifikator-berkas-pmb)
   - [5. Petugas Keuangan PMB & BAUK](#5-role-petugas-keuangan-pmb--bauk)
   - [6. Pengelola CBT](#6-role-pengelola-cbt)
   - [7. Marketing PMB](#7-role-marketing-pmb)
   - [8. Pimpinan PMB](#8-role-pimpinan-pmb)
   - [9. Calon Mahasiswa (Pendaftar)](#9-calon-mahasiswa-pendaftar)
7. [Fitur Khusus: Pemindahan Pendaftar ke Marketing (Referral)](#fitur-khusus-pemindahan-pendaftar-ke-marketing-referral)
8. [API & Integrasi Passport](#api--integrasi-passport)
9. [Pengujian](#pengujian)

---

## Fitur Utama

- **Identity and Access Management (IAM)**: Login SSO Google OAuth, Two-Factor Authentication (2FA TOTP), verifikasi email, vault kredensial, dan manajemen pengguna berbasis Spatie Permission.
- **Master Data PMB Terintegrasi**: Pengaturan periode aktif, jalur seleksi, jadwal jalur (`pmb_period_path_schedules`), serta program studi dengan pemetaan ID Eksternal DIKTI berformat UUID.
- **Skema Biaya Fleksibel & Sinkronisasi Otomatis**: Pengaturan biaya formulir pendaftaran dan SPP per kombinasi periode, jalur, dan prodi dengan dukungan pengisian masal (*bulk update*) serta sinkronisasi otomatis ke tagihan pendaftar yang belum lunas saat tarif diperbarui.
- **Pembayaran Cicilan & Kwitansi Otomatis**: Mendukung transfer awal oleh marketing maupun cicilan bertahap oleh mahasiswa/marketing (`pmb_payment_installments`), penerbitan nomor kwitansi otomatis (`KW-PMB-YYYYMM-XXXXXX`) siap cetak/PDF, serta pelacakan nominal terverifikasi vs sisa tagihan.
- **Menu Konfirmasi Pembayaran & Notifikasi BAUK / Super Admin**: Notifikasi *real-time* (database notification) ke role `Super Admin` dan `BAUK` setiap kali bukti transfer diunggah, dilengkapi halaman khusus `/admin/pmb/section/payments` berisi widget **Total Perolehan** yang dapat difilter berdasarkan **Periode** dan **Jalur**.
- **Referral & Marketing Kampus**: Pelacakan pendaftar lewat kode referral, tautan referral, penetapan nominal SPP khusus promo referral, pendaftaran langsung oleh marketing (dengan validasi form visual & *SweetAlert*), penautan akun marketing ke email yang sudah terdaftar (via admin maupun verifikasi password saat klaim), serta tautan klaim akun mahasiswa.
- **Ujian Berbasis Komputer (CBT)**: Penjadwalan ujian per jalur masuk, bank soal pilihan ganda (penilaian otomatis) dan esai, dukungan gambar pada soal dan opsi, serta penilaian esai manual.
- **Verifikasi Dua Arah**: Panel review berkas (KTP, KK, Ijazah, KIP) dengan pratinjau dokumen & catatan perbaikan, serta verifikasi bukti transfer per cicilan maupun tagihan penuh.
- **Dashboard & Analitik**: Grafik sebaran pendaftar per program studi, pemantauan konversi tahapan seleksi, dan data pendaftar yang dapat dicari dan difilter.

---

## Struktur Diagram Sistem & Alur

### 1. Diagram Relasi Data PMB & Pembayaran Cicilan

```mermaid
erDiagram
    PMB_PERIODS ||--o{ PMB_PERIOD_PATH_SCHEDULES : "memiliki jadwal"
    PMB_PATHS ||--o{ PMB_PERIOD_PATH_SCHEDULES : "dibuka pada"
    PMB_PERIODS ||--o{ PMB_FEES : "tarif periode"
    PMB_PATHS ||--o{ PMB_FEES : "tarif jalur"
    PMB_STUDY_PROGRAMS ||--o{ PMB_FEES : "tarif prodi"
    USERS ||--o| PMB_REFERRALS : "owner_id"
    PMB_REFERRALS ||--o{ PMB_REFERRAL_SPP_RATES : "tarif SPP khusus"
    PMB_FEES ||--o{ PMB_REFERRAL_SPP_RATES : "acuan fee"
    USERS ||--o| PMB_CANDIDATES : "user_id"
    PMB_CANDIDATES ||--o{ PMB_REGISTRATIONS : "mendaftar"
    PMB_REFERRALS ||--o{ PMB_REGISTRATIONS : "referral_id"
    PMB_REGISTRATIONS ||--o{ PMB_PAYMENTS : "tagihan"
    PMB_PAYMENTS ||--o{ PMB_PAYMENT_INSTALLMENTS : "riwayat cicilan & kwitansi"
```

### 2. Diagram Alur Pembayaran Cicilan, Kwitansi Otomatis & Notifikasi BAUK / Super Admin

```mermaid
flowchart TD
    A["Input Pendaftar Marketing / Halaman Mahasiswa"] --> B{"Nominal Transfer Awal / Cicilan > 0?"}
    B -- "Tidak" --> C["Tagihan pmb_payments berstatus pending"]
    B -- "Ya + Bukti Transfer" --> D["Buat Record pmb_payment_installments"]
    D --> E["Generate Nomor Kwitansi Otomatis KW-PMB-YYYYMM-XXXXXX"]
    E --> F["Kirim SystemNotification ke Role Super Admin & BAUK"]
    F --> G["BAUK / Super Admin buka Menu Konfirmasi Pembayaran"]
    G --> H["Filter Periode & Jalur -> Cek Widget Total Perolehan & Bukti"]
    H --> I{"Keputusan Verifikasi"}
    I -- "Setujui" --> J["Status Cicilan = lunas"]
    J --> K{"Total Cicilan Lunas >= Nominal Tagihan?"}
    K -- "Ya" --> L["Status Tagihan Induk = lunas"]
    K -- "Belum" --> M["Status Tagihan Induk = pending (Menunggu Pelunasan)"]
    I -- "Tolak" --> N["Status Cicilan = ditolak (Unggah Ulang)"]
```

### 3. Diagram Alur Penautan & Klaim Akun Marketing

```mermaid
flowchart LR
    A["Admin buat data Marketing & Referral"] --> B{"Akun Email Sudah Terdaftar?"}
    B -- "Ditautkan Admin" --> C["Admin klik Tautkan Email di Daftar Marketing"]
    C --> D["Sistem beri permission pmb-marketing & isi owner_id"]
    B -- "Via Link Klaim /marketing/claim/{token}" --> E{"Email Ada di tabel users?"}
    E -- "Belum Ada" --> F["Buat User Baru + Beri pmb-marketing + Login"]
    E -- "Sudah Ada" --> G{"Sedang Login / Password Cocok?"}
    G -- "Ya" --> H["Otomatis Beri pmb-marketing & Tautkan Referral"]
    G -- "Tidak" --> I["Validasi Minta Password Akun Terdaftar"]
```

---

## Tumpukan Teknologi & Persyaratan

- **Bahasa & Framework**: PHP 8.2+, Laravel 12
- **Database**: MySQL / MariaDB atau SQLite
- **Autentikasi & Keamanan**: Laravel Socialite (Google OAuth), Spatie Laravel Permission, Laravel Passport (OAuth2/API)
- **Frontend**: Blade Templating, Bootstrap 5, Vite, Select2, DataTables, Font Icons Tabler
- **Peralatan**: Composer, Node.js & npm

---

## Instalasi Lokal & Konfigurasi

1. **Clone repositori**:
   ```bash
   git clone https://github.com/Dikywahyu/pmbxrplxfeeder.git
   cd pmbxrplxfeeder
   ```

2. **Pasang dependensi PHP dan inisialisasi lingkungan**:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
   *(Untuk Windows PowerShell, gunakan `Copy-Item .env.example .env`).*

3. **Konfigurasi Database & Google OAuth pada `.env`**:
   - Atur koneksi database (`DB_CONNECTION`, `DB_DATABASE`, dll).
   - Masukkan kredensial Google OAuth:
     ```env
     GOOGLE_CLIENT_ID=your-client-id.apps.googleusercontent.com
     GOOGLE_CLIENT_SECRET=your-client-secret
     GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
     ```

4. **Migrasi Database & Seeder**:
   ```bash
   php artisan migrate --seed
   ```
   *Seeder menyiapkan role dan permission kampus serta role PMB.*

5. **Pasang dependensi Node dan Build Frontend**:
   ```bash
   npm install
   npm run build
   ```

6. **Tautkan Storage Publik**:
   ```bash
   php artisan storage:link
   ```
   *Gambar soal CBT disimpan di public storage, sedangkan berkas bukti bayar dan dokumen kependudukan pendaftar disimpan di storage privat.*

7. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Akses melalui browser di `http://localhost:8000`.

---

## Matriks Hak Akses & Role

| Role | Guard | Hak Akses (Permissions) | Deskripsi Tanggung Jawab |
| :--- | :---: | :--- | :--- |
| **Super Admin** | `web`, `api` | *Seluruh Permission Sistem* | Konfigurasi sistem global, manajemen akun, assign role, kredensial, API client. |
| **Admin PMB** | `web`, `api` | `pmb-access`, `pmb-manage`, `pmb-review`, `pmb-payment-review`, `pmb-cbt-manage`, `pmb-registration-manage` | Setup periode, jalur, prodi, biaya, syarat berkas, referral, CBT, dan monitoring pendaftar. |
| **Petugas Pendaftaran PMB** | `web`, `api` | `pmb-access`, `pmb-registration-manage`, `pmb-review` | Mengubah data pendaftar, penetapan status seleksi, ubah desil KIP, pindah marketing. |
| **Verifikator Berkas PMB** | `web`, `api` | `pmb-access`, `pmb-review` | Memeriksa berkas kependudukan/ijazah pendaftar (Setujui / Perlu Perbaikan). |
| **BAUK / Petugas Keuangan PMB** | `web`, `api` | `pmb-access`, `pmb-payment-review`, `payment-*` | Menerima notifikasi bukti transfer, memvalidasi pembayaran/cicilan, dan memantau widget Total Perolehan per periode & jalur. |
| **Pengelola CBT** | `web`, `api` | `pmb-cbt-manage` | Mengelola bank soal, membuat paket ujian CBT per jalur, koreksi nilai esai. |
| **Marketing PMB** | `web`, `api` | `pmb-marketing` | Menggunakan link referral, input pendaftaran langsung, membagikan link klaim token. |
| **Pimpinan PMB** | `web`, `api` | `pmb-access` | Memantau ringkasan statistik dan grafik penerimaan (read-only). |
| **Calon Mahasiswa** | `web` | *User Terautentikasi Dasar* | Mengisi biodata, memilih prodi, upload dokumen, bayar biaya, mengikuti ujian CBT. |

---

## Tutorial Operasional Lengkap Berdasarkan Role

### 1. Role: Super Admin

Super Admin memegang kendali penuh atas akun dan infrastruktur integrasi.

- **Akses Awal & Bootstrap**: Login pertama kali melalui Google di `/auth/login`. Email administrator awal disesuaikan pada `app/Http/Controllers/Auth/SocialiteController.php`.
- **Menetapkan Role Petugas**:
  1. Buka menu **Manajemen Pengguna** (`/admin/users/data` atau `/admin/users`).
  2. Cari user petugas yang bersangkutan.
  3. Buka opsi role dan centang role yang ditugaskan (contoh: `Admin PMB`, `Petugas Keuangan PMB`, `Marketing PMB`), lalu simpan.
- **Konfigurasi Klien API (Passport)**:
  - Buka `/admin/api-clients` untuk membuat kredensial API bila diintegrasikan dengan aplikasi mobile kampus atau SIAKAD eksternal.
- **Penanganan Khusus Mahasiswa Tanpa Referral**:
  - Super Admin memiliki hak penuh untuk memindahkan pendaftar mandiri ke agen marketing tertentu (lihat panduan [Fitur Khusus](#fitur-khusus-pemindahan-pendaftar-ke-marketing-referral)).

---

### 2. Role: Admin PMB

Admin PMB bertugas menyiapkan seluruh konfigurasi sebelum penerimaan dibuka ke publik di `/admin/pmb`.

- **Langkah 1: Setup Periode Pendaftaran (`/admin/pmb/section/periods`)**:
  - Tambah periode baru (contoh: *Tahun Akademik 2026/2027 Ganjil*), isi rentang tanggal, aktifkan status.
- **Langkah 2: Tambah Jalur Pendaftaran (`/admin/pmb/section/paths`)**:
  - Buat jalur seperti *Reguler*, *Prestasi*, *KIP-Kuliah*, atau *RPL*.
- **Langkah 3: Kelola Program Studi (`/admin/pmb/section/programs`)**:
  - Masukkan kode prodi, nama prodi, jenjang (S1/D3), dan ID DIKTI resmi berformat UUID.
- **Langkah 4: Atur Jadwal Buka Jalur**:
  - Di tab Periode/Jadwal, tentukan kapan masing-masing jalur mulai dan selesai dibuka untuk periode aktif.
- **Langkah 5: Pengaturan Biaya Formulir & SPP (`/admin/pmb/section/fees`)**:
  - Tentukan nominal biaya formulir pendaftaran dan SPP per kombinasi jalur dan program studi.
  - Manfaatkan fitur **Atur Masal (Bulk)** untuk menetapkan nominal ke semua program studi sekaligus.
  - Setiap perubahan tarif otomatis menyinkronkan `nominal_spp` dan tagihan `pendaftaran` yang belum lunas pada pendaftar terkait.
- **Langkah 6: Persyaratan Berkas Dokumen (`/admin/pmb/section/requirements`)**:
  - Buat syarat dokumen yang wajib diunggah calon mahasiswa pada jalur terkait (KTP, KK, Ijazah, SKTM, dll) beserta format yang diizinkan (PDF/JPG/PNG).
- **Langkah 7: Manajemen Referral & Tarif SPP Marketing (`/admin/pmb/section/referrals`)**:
  - Buat kode referral dan bagikan link klaim WhatsApp, atau gunakan tombol **Tautkan Email** pada baris marketing yang belum diklaim untuk langsung menautkan akun ke email yang sudah terdaftar dan memberikan akses `pmb-marketing`.
  - Atur nominal potongan atau tarif SPP khusus untuk pendaftar jalur referral tersebut jika berlaku.

---

### 3. Role: Petugas Pendaftaran PMB

Petugas pendaftaran mengelola data administratif dan kelulusan calon mahasiswa di `/admin/pmb/section/registrations`.

- **Pembaruan Status Seleksi**:
  - Di kolom *Status Seleksi*, perbarui status pendaftar: `Berkas Masuk` ➔ `Review` ➔ `Sudah Ujian` ➔ `Lulus` / `Diterima` / `Ditolak` / `Mundur`.
- **Penetapan Desil KIP/Ekonomi**:
  - Pada dropdown *Desil* di baris pendaftar, tetapkan nilai desil (1 s.d. 10) berdasarkan verifikasi kondisi ekonomi calon penerima beasiswa/KIP.
- **Koreksi Biodata Mahasiswa**:
  - Klik tombol **Edit** pada baris pendaftar untuk memperbaiki kesalahan penulisan nama, NIK, jenis kelamin, nomor handphone, atau status pendaftaran.

---

### 4. Role: Verifikator Berkas PMB

Verifikator berkas memeriksa dokumen persyaratan yang diunggah peserta di `/admin/pmb/section/registrations`.

- **Pemeriksaan Dokumen**:
  1. Klik salah satu **Chip Berkas** (misal: *KTP*, *Ijazah*, *Kartu Keluarga*) pada baris calon mahasiswa.
  2. Modal peninjauan dokumen akan menampilkan pratinjau gambar atau dokumen PDF.
- **Penetapan Status Berkas**:
  - **Setujui Berkas**: Klik tombol hijau jika dokumen asli, jelas, dan valid (status berubah menjadi `Disetujui`).
  - **Perlu Perbaikan**: Jika berkas buram atau salah unggah, masukkan instruksi perbaikan pada kolom *Catatan Perbaikan* (misal: *"Foto KTP buram, mohon unggah scan asli"*), lalu klik **Perlu Perbaikan** (status menjadi `Perbaikan`). Mahasiswa akan melihat catatan ini untuk perbaikan berkas.

---

### 5. Role: Petugas Keuangan PMB & BAUK

Super Admin, BAUK, dan Petugas Keuangan memvalidasi seluruh transaksi pembayaran/cicilan serta memantau perolehan dana PMB melalui menu **Konfirmasi Pembayaran** (`/admin/pmb/section/payments`) maupun tab **Data Pendaftar** (`/admin/pmb/section/registrations`).

- **Notifikasi Otomatis**:
  - Setiap kali mahasiswa atau marketing mengunggah bukti transfer / mencatat transfer awal, sistem otomatis mengirimkan notifikasi ke user ber-role **Super Admin** dan **BAUK** pada ikon lonceng notifikasi. Klik notifikasi untuk langsung menuju halaman **Konfirmasi Pembayaran**.
- **Widget Total Perolehan & Filter Periode/Jalur (`/admin/pmb/section/payments`)**:
  1. Gunakan filter **Periode**, **Jalur Pendaftaran**, dan **Status** lalu klik **Terapkan**.
  2. Pantau 4 widget ringkasan: **Total Perolehan (Terverifikasi)**, **Menunggu Konfirmasi**, **Sisa Tagihan Belum Lunas**, dan **Total Data Ditampilkan**.
- **Validasi Bukti Transfer & Cicilan**:
  1. Pada tabel *Daftar Konfirmasi Bukti Transfer*, klik tombol **Bukti** untuk memeriksa struk/mutasi dan **Kwitansi** untuk melihat kwitansi otomatis (`KW-PMB-...`).
  2. Klik **Setujui** jika dana valid, atau **Tolak** jika tidak sesuai.
  3. Untuk pembayaran cicilan, tagihan induk otomatis berubah menjadi **Lunas** apabila total cicilan yang disetujui telah mencapai nominal tagihan.

---

### 6. Role: Pengelola CBT

Pengelola CBT mengoperasikan ujian online berbasis komputer di `/admin/cbt`.

- **Membuat Ujian (`/admin/cbt`)**:
  - Isi form: Judul Ujian, Durasi (menit), Jadwal Mulai & Berakhir, dan Petunjuk Ujian.
  - Klik **Pilih Jalur**: Centang jalur pendaftaran yang diwajibkan mengikuti ujian (peserta jalur lain tidak akan melihat ujian ini).
  - Klik **Buat Ujian**.
- **Menyusun Bank Soal (`/admin/cbt/exams/{id}/questions`)**:
  - **Pilihan Ganda**: Masukkan pertanyaan, gambar (opsional), pilihan opsi A s.d. E beserta gambar opsi, lalu pilih kunci jawaban yang benar. Nilai pilihan ganda akan dihitung otomatis oleh sistem.
  - **Esai**: Masukkan pertanyaan esai dan bobot nilai maksimalnya.
- **Menerbitkan Ujian**:
  - Setelah soal siap, klik tombol **Terbitkan** agar ujian muncul di dashboard peserta jalur terkait saat jadwalnya tiba.
- **Pemeriksaan Hasil & Penilaian Esai (`/admin/cbt/exams/{id}/attempts`)**:
  - Buka daftar peserta ujian untuk melihat nilai otomatis pilihan ganda.
  - Klik jawaban esai peserta untuk memberikan nilai manual sesuai rubrik penilaian.

---

### 7. Role: Marketing PMB

Tim marketing bertugas menjaring calon mahasiswa baru di `/admin/pmb/section/marketing`.

- **Klaim Akun Marketing (Termasuk Email Sudah Terdaftar)**:
  - Buka link klaim `/marketing/claim/{token}` yang dikirim admin. Jika email Anda belum terdaftar, isi email dan kata sandi baru. Jika email sudah pernah terdaftar, masukkan kata sandi akun tersebut (atau klaim langsung saat sedang login) agar sistem otomatis menautkan referral dan memberikan akses `pmb-marketing`.
- **Membagikan Link Referral**:
  - Masuk ke dashboard akun Anda, salin tautan referral resmi (contoh: `http://kampus.ac.id/pmb?ref=KODEMARKETING`). Calon mahasiswa yang mendaftar melalui link ini otomatis tercatat di bawah akun marketing Anda.
- **Input Pendaftar Langsung & Transfer Awal / Cicilan**:
  1. Buka menu **Input Pendaftar PMB** (`/admin/pmb/section/marketing`) dan klik **Tambah calon mahasiswa**.
  2. Isi biodata calon mahasiswa serta pilih kombinasi **Periode, jalur, dan program studi**. (Jika ada kolom wajib yang belum terisi/salah format, sistem akan menandai kolom dengan warna merah, catatan error, dan peringatan *SweetAlert*).
  3. *(Opsional)* Pada bagian **Pembayaran awal / cicilan**, isi **Nominal transfer awal (Rp)**, unggah **Bukti transfer awal**, dan isi catatan pembayaran.
  4. Klik **Daftarkan calon mahasiswa**. Sistem otomatis membuat record pembayaran, menerbitkan **Kwitansi Otomatis** (`KW-PMB-...`), mengirim notifikasi ke BAUK/Super Admin, serta menampilkan tombol **Lihat / Cetak Kwitansi** dan **Link Klaim**.
- **Unggah Cicilan Lanjutan & Lihat Kwitansi**:
  - Klik tombol **Detail** pada baris pendaftar di tabel marketing ➔ tab **Pembayaran**, tentukan nominal cicilan hingga sisa tagihan, unggah bukti transfer, lalu cetak kwitansi kapan saja.
- **Membagikan Link Klaim Akun**:
  - Setelah pendaftaran tersimpan, salin **Link Klaim** atau klik **Bagikan lewat WhatsApp** untuk dikirim ke calon mahasiswa agar mereka dapat mengakses akun pribadinya.

---

### 8. Role: Pimpinan PMB (Rektor / Dekan / BAAK)

Pimpinan memantau progres penerimaan mahasiswa baru di `/admin/pmb/section/overview`.

- **Pemantauan Real-time**:
  - Meninjau statistik total calon mahasiswa, perbandingan berkas yang masuk vs selesai diverifikasi, dan total penerimaan dana pendaftaran lunas.
  - Membaca grafik sebaran minat calon mahasiswa per program studi dan evaluasi performa jalur seleksi.

---

### 9. Calon Mahasiswa (Pendaftar)

Alur panduan yang dijalani calon mahasiswa baru:

1. **Registrasi Akun**: Masuk ke portal PMB di `/auth/login` menggunakan akun **Google**.
2. **Pengisian Profil Biodata**: Lengkapi data diri (NIK, tempat/tgl lahir, jenis kelamin, nomor WhatsApp, alamat domisili, data orang tua/wali).
3. **Pemilihan Pendaftaran**: Pilih jalur masuk dan program studi yang diminati pada periode yang aktif.
4. **Unggah Dokumen Persyaratan**: Unggah scan dokumen yang diwajibkan (KTP, KK, Ijazah/SKL). Pantau status berkas secara berkala; jika berstatus *Perbaikan*, unggah kembali dokumen sesuai catatan perbaikan petugas.
5. **Pembayaran Biaya Formulir (Cicilan / Lunas) & Kwitansi**: Transfer ke nomor rekening kampus yang tercantum, tentukan nominal bayar (dapat dicicil sebagian atau langsung lunas), lalu unggah bukti transfer pada panel pembayaran di `/pmb`. Sistem otomatis menerbitkan **Kwitansi** (`KW-PMB-...`) yang dapat dicetak/disimpan sebagai PDF dan mengirim notifikasi ke BAUK untuk diverifikasi.
6. **Mengikuti Ujian CBT**: Buka menu `/pmb/exams` sesuai jadwal jalur yang dipilih, kerjakan soal hingga selesai, lalu kirim jawaban.
7. **Pengumuman Seleksi**: Pantau pengumuman kelulusan di dashboard untuk melanjutkan ke tahap registrasi ulang dan pembayaran SPP.

---

## Fitur Khusus: Pemindahan Pendaftar ke Marketing (Referral)

### Kasus:
Calon mahasiswa mendaftar secara mandiri karena agen marketing **lupa membagikan link referral-nya**, sehingga pendaftaran tersebut tidak tercatat di bawah marketing yang bersangkutan.

### Solusi & Langkah Super Admin / Admin PMB:
1. Masuk ke menu **Admin PMB** ➔ tab **Data Pendaftar** (`/admin/pmb/section/registrations`).
2. Cari nama calon mahasiswa yang ingin dipindahkan.
3. Klik tombol **Edit** pada kolom *Aksi* baris pendaftar tersebut.
4. Pada modal form edit yang muncul, cari kolom **Marketing / Referral**:
   - Pilih nama atau kode referral petugas marketing yang bersangkutan dari daftar dropdown.
   - *(Jika ingin menghapus keterikatan marketing, pilih opsi "Tanpa Referral / Mandiri")*.
5. Klik tombol **Simpan perubahan**.
6. **Hasil Otomatis**:
   - Pendaftaran calon mahasiswa tersebut seketika terhubung dengan `referral_id` dan `referral_by` agen marketing terpilih.
   - Pada baris data pendaftar akan muncul lencana biru: `Ref: KODE (Nama Marketing)`.
   - Data pendaftar langsung muncul di dashboard panel marketing (`/admin/pmb/section/marketing`) milik agen terkait dan masuk ke perhitungan komisi/konversi marketing.

---

## API & Integrasi Passport

Modul API PMB dilindungi melalui token OAuth2 Laravel Passport. Beberapa endpoint utama yang tersedia:

| Endpoint | Method | Keterangan |
| :--- | :---: | :--- |
| `/api/v1/login-client` | `POST` | Autentikasi klien eksternal untuk mendapatkan access token |
| `/api/user-profile` | `GET` | Membaca profil user beserta role & permission aktif |
| `/api/v1/sync-role-siakad` | `POST` | Sinkronisasi role antara sistem PMB dan SIAKAD kampus |
| `/api/spp-marketing` | `GET` | Membaca daftar tarif SPP marketing terdaftar |

---

## Pengujian

Untuk menjalankan rangkaian pengujian otomatis (*automated feature tests*):

```bash
php artisan test
```

---

## Lisensi & Kontribusi

Sistem ini dikembangkan untuk kebutuhan internal administrasi kampus dan integrasi Feeder PDDikti. Pastikan untuk selalu mengamankan berkas `.env`, kredensial OAuth, dan kunci enkripsi aplikasi.
