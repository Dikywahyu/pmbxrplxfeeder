<?php

return array (
  'super-admin' => 
  array (
    'file' => 'manual-super-admin.html',
    'role' => 'Super Admin',
    'icon' => '⚙️',
    'color_class' => 'ac-violet',
    'subtitle' => 'Panduan Lengkap Pengelolaan Sistem & Akun Pengguna',
    'description' => 'Super Admin memiliki akses penuh ke seluruh fitur aplikasi. Anda bertugas mengelola akun pengguna, menetapkan role, konfigurasi integrasi API, serta menangani kasus khusus seperti pemindahan pendaftar ke marketing.',
    'permissions' => 
    array (
      0 => 'Seluruh Permission Sistem',
    ),
    'pages' => 
    array (
      0 => 
      array (
        'name' => 'Manajemen Pengguna',
        'url' => '/admin/users',
        'icon' => '👥',
        'desc' => 'Kelola semua akun',
        'color' => 'ac-blue',
      ),
      1 => 
      array (
        'name' => 'Manajemen Role',
        'url' => '/admin/roles',
        'icon' => '🛡️',
        'desc' => 'Atur role & permission',
        'color' => 'ac-violet',
      ),
      2 => 
      array (
        'name' => 'API Clients',
        'url' => '/admin/api-clients',
        'icon' => '🔑',
        'desc' => 'Passport OAuth2',
        'color' => 'ac-amber',
      ),
      3 => 
      array (
        'name' => 'Admin PMB',
        'url' => '/admin/pmb',
        'icon' => '🎓',
        'desc' => 'Seluruh data PMB',
        'color' => 'ac-green',
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'title' => 'Login & Akses Awal',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Login',
            'desc' => 'Akses halaman login aplikasi melalui browser.',
            'detail' => 'Buka URL aplikasi PMB kampus Anda, lalu klik tombol <strong>Masuk</strong> atau akses langsung ke halaman login.',
            'path' => '/auth/login',
          ),
          1 => 
          array (
            'title' => 'Login dengan Akun Google',
            'desc' => 'Gunakan akun Google administrator yang telah didaftarkan.',
            'detail' => 'Klik tombol <strong>Login dengan Google</strong>. Gunakan akun Google yang alamat emailnya sudah dikonfigurasi sebagai Super Admin pada file <code>SocialiteController.php</code>. Jika ini login pertama, akun akan otomatis dibuat dan ditetapkan sebagai Super Admin.',
          ),
          2 => 
          array (
            'title' => 'Verifikasi Akses Dashboard',
            'desc' => 'Pastikan Anda berhasil masuk ke dashboard utama.',
            'detail' => 'Setelah login berhasil, Anda akan diarahkan ke halaman <strong>Dashboard</strong>. Periksa bahwa menu sidebar menampilkan seluruh menu admin termasuk Manajemen Pengguna, Role, dan Admin PMB.',
            'path' => '/dashboard',
          ),
        ),
      ),
      1 => 
      array (
        'title' => 'Menetapkan Role ke Petugas Kampus',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Manajemen Pengguna',
            'desc' => 'Akses daftar seluruh pengguna yang telah terdaftar.',
            'detail' => 'Klik menu <strong>Manajemen Pengguna</strong> di sidebar atau akses langsung melalui URL.',
            'path' => '/admin/users',
          ),
          1 => 
          array (
            'title' => 'Cari Pengguna yang Dituju',
            'desc' => 'Gunakan kolom pencarian untuk menemukan nama atau email petugas.',
            'detail' => 'Ketik nama atau alamat email petugas di kolom pencarian tabel. Pastikan petugas sudah pernah login menggunakan akun Google minimal sekali agar akunnya terdaftar di sistem.',
          ),
          2 => 
          array (
            'title' => 'Buka Pengaturan Role',
            'desc' => 'Klik tombol untuk mengatur role pengguna tersebut.',
            'detail' => 'Pada baris pengguna yang ditemukan, klik tombol <strong>Atur Role</strong>. Sistem akan menampilkan daftar seluruh role yang tersedia.',
          ),
          3 => 
          array (
            'title' => 'Pilih Role yang Sesuai',
            'desc' => 'Centang satu atau lebih role yang akan diberikan.',
            'detail' => 'Pilih role sesuai tugas petugas, misalnya:<br>• <strong>Admin PMB</strong> — untuk pengelola utama PMB<br>• <strong>Petugas Keuangan PMB</strong> — untuk verifikasi pembayaran<br>• <strong>Verifikator Berkas PMB</strong> — untuk periksa dokumen<br>• <strong>Marketing PMB</strong> — untuk agen marketing kampus<br>• <strong>Pengelola CBT</strong> — untuk pengelola ujian online',
          ),
          4 => 
          array (
            'title' => 'Simpan Perubahan',
            'desc' => 'Klik tombol Simpan untuk menerapkan role.',
            'detail' => 'Setelah memilih role yang sesuai, klik <strong>Simpan</strong>. Role akan langsung aktif dan petugas dapat mengakses fitur sesuai hak aksesnya pada login berikutnya.',
          ),
        ),
      ),
      2 => 
      array (
        'title' => 'Memindahkan Pendaftar ke Marketing (Referral)',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Data Pendaftar',
            'desc' => 'Akses tab Data Pendaftar di Admin PMB.',
            'detail' => 'Navigasi ke menu <strong>Admin PMB</strong>, lalu masuk ke tab <strong>Data Pendaftar</strong>.',
            'path' => '/admin/pmb/section/registrations',
          ),
          1 => 
          array (
            'title' => 'Cari Nama Calon Mahasiswa',
            'desc' => 'Temukan pendaftar yang perlu dipindahkan.',
            'detail' => 'Gunakan kolom pencarian untuk menemukan nama atau nomor pendaftaran calon mahasiswa yang mendaftar secara mandiri (tanpa link referral marketing).',
          ),
          2 => 
          array (
            'title' => 'Klik Tombol Edit',
            'desc' => 'Buka modal form edit data pendaftar.',
            'detail' => 'Pada kolom <strong>Aksi</strong> di baris pendaftar tersebut, klik tombol <strong>Edit</strong> (ikon pensil). Modal form edit akan muncul di layar.',
          ),
          3 => 
          array (
            'title' => 'Pilih Marketing / Referral',
            'desc' => 'Pilih agen marketing dari dropdown referral.',
            'detail' => 'Pada form edit, cari kolom <strong>Marketing / Referral</strong>. Klik dropdown dan pilih nama atau kode referral petugas marketing yang bersangkutan. Jika ingin menghapus keterikatan, pilih <em>Tanpa Referral / Mandiri</em>.',
          ),
          4 => 
          array (
            'title' => 'Simpan Perubahan',
            'desc' => 'Klik Simpan untuk mengalihkan pendaftar.',
            'detail' => 'Klik tombol <strong>Simpan perubahan</strong>. Pendaftar tersebut seketika terhubung dengan marketing yang dipilih. Badge referral biru akan muncul pada baris pendaftar dan data masuk ke dashboard panel marketing terkait.',
          ),
        ),
      ),
      3 => 
      array (
        'title' => 'Konfigurasi API Client (Passport)',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman API Clients',
            'desc' => 'Akses manajemen klien OAuth2 Passport.',
            'detail' => 'Navigasi ke menu <strong>API Clients</strong> di sidebar atau akses langsung melalui URL.',
            'path' => '/admin/api-clients',
          ),
          1 => 
          array (
            'title' => 'Buat Client Baru',
            'desc' => 'Tambahkan klien API untuk integrasi eksternal.',
            'detail' => 'Klik tombol <strong>Tambah Client</strong>. Isi nama client (misal: <em>Aplikasi Mobile Kampus</em>) dan URL redirect jika diperlukan. Klik <strong>Simpan</strong>.',
          ),
          2 => 
          array (
            'title' => 'Simpan Client Secret dengan Aman',
            'desc' => 'Catat Client ID dan Secret yang dihasilkan.',
            'detail' => 'Setelah client dibuat, sistem akan menampilkan <strong>Client ID</strong> dan <strong>Client Secret</strong>. Salin dan simpan di tempat yang aman. <strong>Secret hanya ditampilkan sekali.</strong> Jangan masukkan ke repositori atau README.',
          ),
        ),
      ),
    ),
    'tips' => 
    array (
      0 => 
      array (
        'type' => 'warning',
        'text' => '<strong>Penting:</strong> Sebelum login pertama, pastikan email Google Anda sudah dikonfigurasi sebagai Super Admin pada file <code>SocialiteController.php</code>. Setelah akun administrator berhasil dibuat, batasi atau hapus mekanisme bootstrap tersebut.',
      ),
      1 => 
      array (
        'type' => 'info',
        'text' => '<strong>Tips:</strong> Gunakan fitur <strong>Bersihkan Cache</strong> di panel admin jika ada perubahan konfigurasi role atau permission yang tidak langsung terlihat.',
      ),
    ),
    'slug' => 'super-admin',
  ),
  'admin-pmb' => 
  array (
    'file' => 'manual-admin-pmb.html',
    'role' => 'Admin PMB',
    'icon' => '🎓',
    'color_class' => 'ac-blue',
    'subtitle' => 'Panduan Lengkap Setup & Pengelolaan PMB',
    'description' => 'Admin PMB bertanggung jawab atas seluruh konfigurasi dan pengawasan proses penerimaan mahasiswa baru, termasuk pengaturan periode, jalur masuk, biaya, program studi, persyaratan berkas, dan marketing referral.',
    'permissions' => 
    array (
      0 => 'pmb-access',
      1 => 'pmb-manage',
      2 => 'pmb-review',
      3 => 'pmb-payment-review',
      4 => 'pmb-cbt-manage',
      5 => 'pmb-registration-manage',
    ),
    'pages' => 
    array (
      0 => 
      array (
        'name' => 'Dashboard Admin PMB',
        'url' => '/admin/pmb',
        'icon' => '📊',
        'desc' => 'Ringkasan & statistik',
        'color' => 'ac-blue',
      ),
      1 => 
      array (
        'name' => 'Data Pendaftar',
        'url' => '/admin/pmb/section/registrations',
        'icon' => '👤',
        'desc' => 'Kelola pendaftar',
        'color' => 'ac-green',
      ),
      2 => 
      array (
        'name' => 'Pengaturan Biaya',
        'url' => '/admin/pmb/section/fees',
        'icon' => '💰',
        'desc' => 'Atur biaya & SPP',
        'color' => 'ac-amber',
      ),
      3 => 
      array (
        'name' => 'Manajemen CBT',
        'url' => '/admin/cbt',
        'icon' => '📝',
        'desc' => 'Kelola ujian CBT',
        'color' => 'ac-violet',
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'title' => 'Membuat Periode Pendaftaran',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Tab Periode Pendaftaran',
            'desc' => 'Navigasi ke halaman pengaturan periode.',
            'detail' => 'Masuk ke <strong>Admin PMB</strong>, klik tab navigasi <strong>Periode Pendaftaran</strong>.',
            'path' => '/admin/pmb/section/periods',
          ),
          1 => 
          array (
            'title' => 'Isi Form Periode Baru',
            'desc' => 'Masukkan nama dan rentang tanggal periode.',
            'detail' => 'Isi nama periode (contoh: <em>PMB TA 2026/2027 Ganjil</em>), pilih <strong>Tanggal Mulai</strong> dan <strong>Tanggal Selesai</strong> yang mencakup hari pembukaan pendaftaran.',
          ),
          2 => 
          array (
            'title' => 'Aktifkan dan Simpan',
            'desc' => 'Aktifkan status periode lalu simpan.',
            'detail' => 'Pastikan status periode diatur ke <strong>Aktif</strong>, lalu klik tombol <strong>Simpan</strong>. Periode ini akan muncul sebagai pilihan saat mendaftarkan jalur dan biaya.',
          ),
        ),
      ),
      1 => 
      array (
        'title' => 'Menambah Jalur Pendaftaran',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Tab Jalur Pendaftaran',
            'desc' => 'Navigasi ke halaman jalur masuk.',
            'path' => '/admin/pmb/section/paths',
          ),
          1 => 
          array (
            'title' => 'Tambah Jalur Baru',
            'desc' => 'Buat jalur seleksi yang akan dibuka.',
            'detail' => 'Isi nama jalur (contoh: <em>Reguler</em>, <em>Prestasi</em>, <em>KIP-Kuliah</em>, <em>RPL</em>), tambahkan deskripsi jika diperlukan, lalu klik <strong>Simpan</strong>.',
          ),
        ),
      ),
      2 => 
      array (
        'title' => 'Mendaftarkan Program Studi',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Tab Program Studi',
            'desc' => 'Navigasi ke halaman daftar program studi.',
            'path' => '/admin/pmb/section/programs',
          ),
          1 => 
          array (
            'title' => 'Tambah Program Studi',
            'desc' => 'Masukkan data prodi yang dibuka.',
            'detail' => 'Isi <strong>ID DIKTI</strong> (format UUID resmi dari PDDikti jika ada), <strong>Kode Prodi</strong>, <strong>Nama Program Studi</strong>, dan <strong>Jenjang</strong> (S1/D3/S2). Pastikan status diatur ke <strong>Aktif</strong>.',
          ),
        ),
      ),
      3 => 
      array (
        'title' => 'Mengatur Jadwal Jalur per Periode',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Tab Pengaturan Biaya',
            'desc' => 'Jadwal jalur terletak di halaman biaya.',
            'path' => '/admin/pmb/section/fees',
          ),
          1 => 
          array (
            'title' => 'Atur Jadwal Buka-Tutup Jalur',
            'desc' => 'Tentukan kapan setiap jalur dibuka untuk setiap periode.',
            'detail' => 'Pada bagian <strong>Jadwal Jalur</strong>, pilih kombinasi periode dan jalur. Atur <strong>Tanggal Mulai</strong> dan <strong>Tanggal Tutup</strong>, aktifkan status, lalu simpan. Pendaftar hanya dapat memilih jalur yang jadwalnya sedang terbuka.',
          ),
        ),
      ),
      4 => 
      array (
        'title' => 'Konfigurasi Biaya Pendaftaran & SPP',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Tab Pengaturan Biaya',
            'desc' => 'Navigasi ke halaman biaya.',
            'path' => '/admin/pmb/section/fees',
          ),
          1 => 
          array (
            'title' => 'Tambah Biaya per Kombinasi',
            'desc' => 'Atur nominal biaya formulir dan SPP.',
            'detail' => 'Pilih <strong>Periode</strong>, <strong>Jalur</strong>, dan <strong>Program Studi</strong>. Masukkan <strong>Biaya Pendaftaran (Rp)</strong> dan <strong>Nominal SPP (Rp)</strong>. Klik <strong>Simpan</strong>.',
          ),
          2 => 
          array (
            'title' => 'Gunakan Fitur Atur Masal (Bulk)',
            'desc' => 'Tetapkan biaya seragam ke semua prodi sekaligus.',
            'detail' => 'Klik tombol <strong>Atur Masal</strong> untuk mengisi biaya pendaftaran dan SPP yang sama ke seluruh program studi pada periode dan jalur yang dipilih. Ini menghemat waktu jika nominal biaya seragam.',
          ),
        ),
      ),
      5 => 
      array (
        'title' => 'Membuat Persyaratan Berkas Dokumen',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Tab Persyaratan Berkas',
            'desc' => 'Navigasi ke pengaturan dokumen wajib.',
            'path' => '/admin/pmb/section/requirements',
          ),
          1 => 
          array (
            'title' => 'Tambah Persyaratan Baru',
            'desc' => 'Tentukan dokumen yang wajib diunggah per jalur.',
            'detail' => 'Pilih <strong>Jalur</strong> yang berlaku, isi <strong>Nama Dokumen</strong> (misal: <em>Scan KTP</em>, <em>Kartu Keluarga</em>, <em>Ijazah/SKL</em>), tentukan apakah bersifat <strong>Wajib</strong>, dan isi <strong>Format File</strong> yang diizinkan (PDF, JPG, PNG). Klik <strong>Simpan</strong>.',
          ),
        ),
      ),
      6 => 
      array (
        'title' => 'Menyiapkan Referral & Marketing',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Tab Marketing & Referral',
            'desc' => 'Navigasi ke halaman referral.',
            'path' => '/admin/pmb/section/referrals',
          ),
          1 => 
          array (
            'title' => 'Buat Kode Referral',
            'desc' => 'Buat kode referral dan tautkan ke akun petugas.',
            'detail' => 'Klik <strong>Tambah Referral</strong>. Pilih pengguna yang akan menjadi pemilik kode referral (dosen, marketing, atau mitra). Sistem akan menghasilkan kode referral unik dan tautan yang bisa dibagikan.',
          ),
          2 => 
          array (
            'title' => 'Atur Tarif SPP Khusus Marketing (Opsional)',
            'desc' => 'Tetapkan potongan harga SPP untuk jalur referral.',
            'detail' => 'Klik tombol <strong>Atur SPP</strong> pada baris referral. Pilih periode dan jalur, lalu masukkan nominal SPP khusus per program studi. Ini berguna untuk memberikan potongan harga SPP bagi pendaftar jalur marketing.',
          ),
        ),
      ),
    ),
    'tips' => 
    array (
      0 => 
      array (
        'type' => 'success',
        'text' => '<strong>Urutan Setup Wajib:</strong> Periode → Jalur → Program Studi → Jadwal Jalur → Biaya → Persyaratan Berkas → Referral. Pastikan setiap langkah selesai sebelum lanjut ke langkah berikutnya.',
      ),
      1 => 
      array (
        'type' => 'info',
        'text' => '<strong>Tips:</strong> ID DIKTI pada program studi menggunakan format UUID. Pastikan Anda memasukkan ID yang sesuai dengan data resmi dari PDDikti untuk memudahkan sinkronisasi ke Neo Feeder di kemudian hari.',
      ),
    ),
    'slug' => 'admin-pmb',
  ),
  'petugas-pendaftaran' => 
  array (
    'file' => 'manual-petugas-pendaftaran.html',
    'role' => 'Petugas Pendaftaran PMB',
    'icon' => '📋',
    'color_class' => 'ac-green',
    'subtitle' => 'Panduan Pengelolaan Data & Status Pendaftar',
    'description' => 'Petugas Pendaftaran bertugas mengelola data administratif calon mahasiswa, menetapkan status seleksi, mengatur desil ekonomi (KIP), dan melakukan koreksi data pendaftar.',
    'permissions' => 
    array (
      0 => 'pmb-access',
      1 => 'pmb-registration-manage',
      2 => 'pmb-review',
    ),
    'pages' => 
    array (
      0 => 
      array (
        'name' => 'Data Pendaftar',
        'url' => '/admin/pmb/section/registrations',
        'icon' => '👤',
        'desc' => 'Daftar calon mahasiswa',
        'color' => 'ac-green',
      ),
      1 => 
      array (
        'name' => 'Ringkasan PMB',
        'url' => '/admin/pmb',
        'icon' => '📊',
        'desc' => 'Overview statistik',
        'color' => 'ac-blue',
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'title' => 'Memeriksa Daftar Calon Mahasiswa',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Data Pendaftar',
            'desc' => 'Akses tabel daftar seluruh pendaftar.',
            'detail' => 'Masuk ke menu <strong>Admin PMB</strong>, lalu pilih tab <strong>Data Pendaftar</strong>. Tabel menampilkan seluruh calon mahasiswa beserta status seleksi, berkas, dan pembayarannya.',
            'path' => '/admin/pmb/section/registrations',
          ),
          1 => 
          array (
            'title' => 'Gunakan Pencarian & Filter',
            'desc' => 'Temukan pendaftar berdasarkan nama, nomor pendaftaran, atau email.',
            'detail' => 'Ketik kata kunci di kolom pencarian tabel untuk menemukan pendaftar yang diinginkan. Tabel dapat diurutkan berdasarkan kolom apa pun.',
          ),
        ),
      ),
      1 => 
      array (
        'title' => 'Memperbarui Status Seleksi Pendaftar',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Temukan Pendaftar di Tabel',
            'desc' => 'Cari nama atau nomor pendaftaran calon mahasiswa.',
          ),
          1 => 
          array (
            'title' => 'Ubah Status Seleksi',
            'desc' => 'Pilih status baru dari dropdown.',
            'detail' => 'Pada kolom <strong>Status Seleksi</strong>, klik dropdown dan pilih status yang sesuai:<br>• <strong>Berkas masuk</strong> — berkas awal diterima<br>• <strong>Dalam review</strong> — sedang dalam proses peninjauan<br>• <strong>Sudah ujian</strong> — telah mengikuti ujian CBT<br>• <strong>Lulus</strong> — lolos seleksi<br>• <strong>Diterima</strong> — resmi diterima<br>• <strong>Ditolak</strong> — tidak lolos seleksi<br>• <strong>Mundur</strong> — mengundurkan diri',
          ),
          2 => 
          array (
            'title' => 'Status Otomatis Tersimpan',
            'desc' => 'Perubahan status langsung tersimpan ke database.',
            'detail' => 'Setelah memilih status baru, perubahan akan otomatis disimpan. Calon mahasiswa akan melihat perubahan status ini di dashboard akun mereka.',
          ),
        ),
      ),
      2 => 
      array (
        'title' => 'Menetapkan Desil Ekonomi (KIP)',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Temukan Pendaftar Jalur KIP/Beasiswa',
            'desc' => 'Cari calon mahasiswa yang mendaftar melalui jalur KIP atau beasiswa.',
          ),
          1 => 
          array (
            'title' => 'Pilih Kategori Desil',
            'desc' => 'Gunakan dropdown Desil di kolom pendaftar.',
            'detail' => 'Pada baris pendaftar yang bersangkutan, klik dropdown <strong>Desil</strong> dan pilih nilai desil (1 sampai 10) berdasarkan verifikasi data ekonomi keluarga. Desil 1 menunjukkan kondisi ekonomi paling rendah.',
          ),
        ),
      ),
      3 => 
      array (
        'title' => 'Mengedit Data Pendaftar',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Klik Tombol Edit',
            'desc' => 'Buka form edit pada kolom Aksi.',
            'detail' => 'Pada kolom <strong>Aksi</strong> di baris pendaftar, klik tombol <strong>Edit</strong> (ikon pensil biru). Modal form edit akan terbuka.',
          ),
          1 => 
          array (
            'title' => 'Perbaiki Data yang Diperlukan',
            'desc' => 'Ubah nama, NIK, jenis kelamin, nomor HP, desil, atau status.',
            'detail' => 'Form edit menampilkan seluruh data yang dapat diubah:<br>• <strong>Nama pendaftar</strong> — perbaiki jika ada typo<br>• <strong>NIK</strong> — pastikan 16 digit<br>• <strong>Jenis kelamin</strong><br>• <strong>Nomor handphone</strong><br>• <strong>Kategori desil</strong><br>• <strong>Marketing / Referral</strong> — untuk memindahkan ke agen marketing<br>• <strong>Status pendaftaran</strong>',
          ),
          2 => 
          array (
            'title' => 'Simpan Perubahan',
            'desc' => 'Klik tombol Simpan perubahan.',
            'detail' => 'Setelah selesai mengedit, klik <strong>Simpan perubahan</strong>. Data akan langsung terperbarui di seluruh sistem.',
          ),
        ),
      ),
    ),
    'tips' => 
    array (
      0 => 
      array (
        'type' => 'warning',
        'text' => '<strong>Perhatian:</strong> Perubahan status dari <em>Diterima</em> menjadi <em>Ditolak</em> atau <em>Mundur</em> bersifat signifikan. Pastikan sudah berkonsultasi dengan pimpinan PMB sebelum mengubah status final seleksi.',
      ),
      1 => 
      array (
        'type' => 'info',
        'text' => '<strong>Tips:</strong> Jika calon mahasiswa mendaftar tanpa link referral marketing yang seharusnya, Anda dapat memindahkan pendaftar tersebut ke marketing terkait melalui form Edit pada kolom <strong>Marketing / Referral</strong>.',
      ),
    ),
    'slug' => 'petugas-pendaftaran',
  ),
  'verifikator-berkas' => 
  array (
    'file' => 'manual-verifikator-berkas.html',
    'role' => 'Verifikator Berkas PMB',
    'icon' => '📂',
    'color_class' => 'ac-cyan',
    'subtitle' => 'Panduan Pemeriksaan & Verifikasi Dokumen Pendaftar',
    'description' => 'Verifikator Berkas bertugas memastikan kelengkapan dan keabsahan setiap dokumen persyaratan yang diunggah oleh calon mahasiswa. Anda memeriksa kejelasan, keaslian, dan kesesuaian berkas dengan data pendaftar.',
    'permissions' => 
    array (
      0 => 'pmb-access',
      1 => 'pmb-review',
    ),
    'pages' => 
    array (
      0 => 
      array (
        'name' => 'Data Pendaftar',
        'url' => '/admin/pmb/section/registrations',
        'icon' => '👤',
        'desc' => 'Lihat & review berkas',
        'color' => 'ac-cyan',
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'title' => 'Membuka Panel Review Berkas',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Data Pendaftar',
            'desc' => 'Akses daftar pendaftar yang berkas-nya perlu diperiksa.',
            'detail' => 'Masuk ke menu <strong>Admin PMB</strong>, lalu pilih tab <strong>Data Pendaftar</strong>.',
            'path' => '/admin/pmb/section/registrations',
          ),
          1 => 
          array (
            'title' => 'Identifikasi Berkas yang Perlu Review',
            'desc' => 'Perhatikan kolom Berkas pada setiap pendaftar.',
            'detail' => 'Setiap pendaftar memiliki chip/badge berwarna yang menunjukkan jenis dan status berkas:<br>• <strong style=\'color:#2459a6\'>Biru</strong> — Berkas identitas (KTP)<br>• <strong style=\'color:#6842ad\'>Ungu</strong> — Berkas keluarga (KK)<br>• <strong style=\'color:#147653\'>Hijau</strong> — Ijazah/SKL<br>• <strong style=\'color:#9a5a00\'>Kuning</strong> — SKTM<br>• Status: <strong>Menunggu</strong> (belum direview), <strong>Disetujui</strong> (valid), <strong>Perbaikan</strong> (invalid)',
          ),
          2 => 
          array (
            'title' => 'Klik Chip Berkas untuk Membuka Pratinjau',
            'desc' => 'Klik chip dokumen yang ingin diperiksa.',
            'detail' => 'Klik salah satu chip berkas (misal: <em>KTP</em> atau <em>Ijazah</em>). Modal pratinjau akan terbuka dan menampilkan gambar atau dokumen PDF yang diunggah pendaftar.',
          ),
        ),
      ),
      1 => 
      array (
        'title' => 'Menyetujui Berkas yang Valid',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Periksa Kejelasan Dokumen',
            'desc' => 'Pastikan berkas terbaca dengan jelas.',
            'detail' => 'Periksa hal-hal berikut:<br>• Foto/scan tidak buram atau terpotong<br>• Data pada dokumen terbaca (nama, NIK, tanggal lahir)<br>• Dokumen sesuai dengan jenis yang diminta (KTP memang KTP, bukan KK)',
          ),
          1 => 
          array (
            'title' => 'Klik Tombol Setujui Berkas',
            'desc' => 'Validasi berkas yang memenuhi syarat.',
            'detail' => 'Jika dokumen sudah sesuai dan valid, klik tombol hijau <strong>Setujui berkas</strong> di bagian bawah modal. Status chip berkas akan berubah menjadi <strong>Disetujui</strong> (hijau).',
          ),
        ),
      ),
      2 => 
      array (
        'title' => 'Menolak Berkas yang Perlu Perbaikan',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Identifikasi Masalah pada Berkas',
            'desc' => 'Tentukan alasan berkas tidak diterima.',
            'detail' => 'Contoh masalah umum:<br>• Foto KTP buram atau tidak terbaca<br>• Berkas yang diunggah salah (mengunggah KK di slot KTP)<br>• Dokumen sudah kedaluwarsa<br>• Nama pada dokumen tidak sesuai dengan data pendaftaran',
          ),
          1 => 
          array (
            'title' => 'Tulis Catatan Perbaikan',
            'desc' => 'Berikan instruksi yang jelas kepada pendaftar.',
            'detail' => 'Pada kolom <strong>Catatan perbaikan</strong>, tulis instruksi yang spesifik agar pendaftar tahu persis apa yang harus diperbaiki. Contoh:<br>• <em>"Foto KTP buram, mohon unggah ulang scan yang lebih jelas"</em><br>• <em>"Berkas yang diunggah adalah KK, bukan KTP. Mohon unggah scan KTP asli"</em><br>• <em>"Nama pada ijazah berbeda dengan data pendaftaran, mohon klarifikasi"</em>',
          ),
          2 => 
          array (
            'title' => 'Klik Tombol Perlu Perbaikan',
            'desc' => 'Tandai berkas sebagai invalid.',
            'detail' => 'Klik tombol merah <strong>Perlu perbaikan</strong>. Status berkas akan berubah menjadi <strong>Perbaikan</strong> (merah) dan catatan Anda akan ditampilkan ke pendaftar sehingga mereka dapat mengunggah ulang berkas yang benar.',
          ),
        ),
      ),
    ),
    'tips' => 
    array (
      0 => 
      array (
        'type' => 'success',
        'text' => '<strong>Tips:</strong> Periksa berkas dari yang paling mudah terlebih dahulu (KTP dengan foto jelas) agar proses review berjalan lebih cepat. Prioritaskan pendaftar yang berstatus <em>Menunggu</em>.',
      ),
      1 => 
      array (
        'type' => 'warning',
        'text' => '<strong>Perhatian:</strong> Pastikan catatan perbaikan ditulis dengan bahasa yang sopan dan instruksi yang jelas. Catatan ini akan langsung ditampilkan kepada calon mahasiswa di dashboard pendaftaran mereka.',
      ),
    ),
    'slug' => 'verifikator-berkas',
  ),
  'petugas-keuangan' => 
  array (
    'file' => 'manual-petugas-keuangan.html',
    'role' => 'Petugas Keuangan PMB',
    'icon' => '💰',
    'color_class' => 'ac-amber',
    'subtitle' => 'Panduan Verifikasi Pembayaran Pendaftaran & SPP',
    'description' => 'Petugas Keuangan bertanggung jawab memeriksa dan memvalidasi seluruh bukti pembayaran yang diunggah oleh calon mahasiswa. Validasi pembayaran mempengaruhi kelanjutan proses seleksi pendaftar.',
    'permissions' => 
    array (
      0 => 'pmb-access',
      1 => 'pmb-payment-review',
    ),
    'pages' => 
    array (
      0 => 
      array (
        'name' => 'Data Pendaftar',
        'url' => '/admin/pmb/section/registrations',
        'icon' => '👤',
        'desc' => 'Review pembayaran',
        'color' => 'ac-amber',
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'title' => 'Melihat Status Pembayaran Pendaftar',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Data Pendaftar',
            'desc' => 'Akses daftar pendaftar untuk memeriksa pembayaran.',
            'detail' => 'Masuk ke menu <strong>Admin PMB</strong>, lalu pilih tab <strong>Data Pendaftar</strong>. Kolom <strong>Pembayaran</strong> menampilkan rincian tagihan setiap pendaftar.',
            'path' => '/admin/pmb/section/registrations',
          ),
          1 => 
          array (
            'title' => 'Identifikasi Pembayaran yang Menunggu Verifikasi',
            'desc' => 'Cari pendaftar dengan status pembayaran Menunggu Verifikasi.',
            'detail' => 'Perhatikan kolom <strong>Pembayaran</strong>. Tagihan yang telah diunggah buktinya oleh pendaftar akan memiliki status <strong>Menunggu verifikasi</strong> dan menampilkan tombol aksi <strong>Setujui</strong> dan <strong>Tolak</strong>.',
          ),
        ),
      ),
      1 => 
      array (
        'title' => 'Memverifikasi Bukti Pembayaran',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Unduh Bukti Bayar',
            'desc' => 'Lihat bukti transfer yang dikirim pendaftar.',
            'detail' => 'Pada baris pendaftar, klik tautan <strong>Unduh bukti bayar</strong> di kolom Pembayaran. File bukti transfer akan terunduh atau ditampilkan. Periksa detail berikut:<br>• <strong>Nominal transfer</strong> — sesuai dengan tagihan<br>• <strong>Tanggal transaksi</strong> — masih dalam periode aktif<br>• <strong>Nama pengirim</strong> — cocok dengan nama pendaftar atau wali<br>• <strong>Rekening tujuan</strong> — rekening resmi kampus',
          ),
          1 => 
          array (
            'title' => 'Cocokkan dengan Mutasi Rekening Koran',
            'desc' => 'Pastikan transaksi terverifikasi di sisi bank.',
            'detail' => 'Bandingkan data pada bukti transfer dengan mutasi rekening koran kampus. Pastikan nominal, tanggal, dan nomor referensi transaksi cocok.',
          ),
        ),
      ),
      2 => 
      array (
        'title' => 'Menyetujui Pembayaran yang Valid',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Klik Tombol Setujui',
            'desc' => 'Validasi pembayaran yang sudah terverifikasi.',
            'detail' => 'Jika bukti pembayaran valid dan cocok dengan mutasi rekening, klik tombol hijau <strong>Setujui</strong> pada baris tagihan tersebut. Status pembayaran akan berubah menjadi <strong>Lunas</strong>.',
          ),
          1 => 
          array (
            'title' => 'Konfirmasi Perubahan',
            'desc' => 'Status lunas langsung tersimpan di sistem.',
            'detail' => 'Setelah disetujui, pendaftar akan melihat status pembayaran <strong>Lunas</strong> di dashboard mereka dan proses seleksi dapat dilanjutkan ke tahap berikutnya.',
          ),
        ),
      ),
      3 => 
      array (
        'title' => 'Menolak Pembayaran yang Tidak Valid',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Identifikasi Masalah Pembayaran',
            'desc' => 'Tentukan alasan penolakan bukti bayar.',
            'detail' => 'Contoh alasan penolakan:<br>• Bukti transfer palsu atau diedit<br>• Nominal tidak sesuai dengan tagihan<br>• Transfer ke rekening yang salah<br>• Bukti transfer tidak terbaca',
          ),
          1 => 
          array (
            'title' => 'Klik Tombol Tolak',
            'desc' => 'Tolak pembayaran yang bermasalah.',
            'detail' => 'Klik tombol merah <strong>Tolak</strong> pada baris tagihan tersebut. Status pembayaran akan berubah menjadi <strong>Ditolak</strong> dan pendaftar perlu mengunggah ulang bukti bayar yang benar.',
          ),
        ),
      ),
    ),
    'tips' => 
    array (
      0 => 
      array (
        'type' => 'danger',
        'text' => '<strong>Peringatan:</strong> Pembayaran yang sudah berstatus <strong>Lunas</strong> atau <strong>Ditolak</strong> tidak dapat diubah kembali menjadi <em>Menunggu Verifikasi</em>. Pastikan keputusan Anda sudah benar sebelum mengklik tombol aksi.',
      ),
      1 => 
      array (
        'type' => 'info',
        'text' => '<strong>Tips:</strong> Verifikasi pembayaran sebaiknya dilakukan setiap hari kerja agar pendaftar tidak menunggu terlalu lama. Prioritaskan tagihan yang sudah lama berstatus <em>Menunggu Verifikasi</em>.',
      ),
    ),
    'slug' => 'petugas-keuangan',
  ),
  'pengelola-cbt' => 
  array (
    'file' => 'manual-pengelola-cbt.html',
    'role' => 'Pengelola CBT',
    'icon' => '📝',
    'color_class' => 'ac-violet',
    'subtitle' => 'Panduan Pembuatan Ujian, Bank Soal, dan Penilaian',
    'description' => 'Pengelola CBT bertanggung jawab membuat dan mengelola ujian seleksi online (Computer-Based Test), menyusun bank soal pilihan ganda dan esai, serta melakukan penilaian manual untuk jawaban esai.',
    'permissions' => 
    array (
      0 => 'pmb-cbt-manage',
    ),
    'pages' => 
    array (
      0 => 
      array (
        'name' => 'Manajemen CBT',
        'url' => '/admin/cbt',
        'icon' => '📝',
        'desc' => 'Daftar & buat ujian',
        'color' => 'ac-violet',
      ),
      1 => 
      array (
        'name' => 'Kelola Soal',
        'url' => '/admin/cbt/exams/{id}/questions',
        'icon' => '❓',
        'desc' => 'Bank soal ujian',
        'color' => 'ac-blue',
      ),
      2 => 
      array (
        'name' => 'Hasil Ujian',
        'url' => '/admin/cbt/exams/{id}/attempts',
        'icon' => '📊',
        'desc' => 'Lihat & nilai',
        'color' => 'ac-green',
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'title' => 'Membuat Paket Ujian Baru',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Manajemen CBT',
            'desc' => 'Akses halaman utama pengelolaan ujian.',
            'detail' => 'Navigasi ke menu <strong>Manajemen CBT</strong> melalui sidebar.',
            'path' => '/admin/cbt',
          ),
          1 => 
          array (
            'title' => 'Isi Form Pembuatan Ujian',
            'desc' => 'Masukkan detail ujian yang akan dibuat.',
            'detail' => 'Isi form berikut:<br>• <strong>Nama ujian</strong> — judul yang deskriptif (misal: <em>Tes Potensi Akademik Gel. 1</em>)<br>• <strong>Durasi (menit)</strong> — waktu pengerjaan (misal: 60 menit)<br>• <strong>Mulai</strong> — kapan ujian mulai bisa dikerjakan<br>• <strong>Berakhir</strong> — batas waktu terakhir memulai ujian<br>• <strong>Petunjuk</strong> — keterangan atau aturan ujian',
          ),
          2 => 
          array (
            'title' => 'Pilih Jalur Peserta Ujian',
            'desc' => 'Tentukan jalur masuk yang wajib mengikuti ujian ini.',
            'detail' => 'Klik tombol <strong>Pilih jalur</strong>. Pada modal yang muncul, centang satu atau lebih jalur pendaftaran. Hanya pendaftar dari jalur yang dipilih yang akan melihat ujian ini di dashboard mereka. Klik <strong>Terapkan pilihan</strong>.',
          ),
          3 => 
          array (
            'title' => 'Klik Buat Ujian',
            'desc' => 'Simpan paket ujian baru.',
            'detail' => 'Klik tombol biru <strong>Buat ujian</strong>. Ujian baru akan muncul di tabel dengan status <strong>Draft</strong>. Ujian belum bisa dikerjakan peserta sampai Anda menerbitkannya.',
          ),
        ),
      ),
      1 => 
      array (
        'title' => 'Menyusun Bank Soal',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Klik Tombol Kelola Soal',
            'desc' => 'Buka halaman bank soal untuk ujian yang telah dibuat.',
            'detail' => 'Pada baris ujian di tabel, klik tombol <strong>Kelola soal</strong>. Anda akan masuk ke halaman manajemen soal.',
          ),
          1 => 
          array (
            'title' => 'Tambah Soal Pilihan Ganda',
            'desc' => 'Buat soal dengan opsi jawaban A s.d. E.',
            'detail' => 'Isi form soal:<br>• <strong>Teks pertanyaan</strong> — tulis soal dengan jelas<br>• <strong>Gambar soal</strong> (opsional) — unggah gambar pendukung jika diperlukan<br>• <strong>Opsi A s.d. E</strong> — tulis pilihan jawaban, bisa disertai gambar per opsi<br>• <strong>Kunci jawaban</strong> — pilih opsi yang benar<br><br>Soal pilihan ganda akan <strong>dinilai otomatis</strong> oleh sistem.',
          ),
          2 => 
          array (
            'title' => 'Tambah Soal Esai',
            'desc' => 'Buat soal uraian dengan bobot nilai.',
            'detail' => 'Pilih tipe soal <strong>Esai</strong>, lalu masukkan teks pertanyaan dan <strong>bobot nilai maksimal</strong>. Jawaban esai memerlukan <strong>penilaian manual</strong> oleh petugas.',
          ),
          3 => 
          array (
            'title' => 'Ulangi untuk Semua Soal',
            'desc' => 'Tambahkan soal sebanyak yang diperlukan.',
            'detail' => 'Tambahkan seluruh soal yang dibutuhkan untuk ujian ini. Periksa kembali kunci jawaban pilihan ganda agar tidak ada kesalahan.',
          ),
        ),
      ),
      2 => 
      array (
        'title' => 'Menerbitkan Ujian',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Kembali ke Daftar Ujian',
            'desc' => 'Kembali ke halaman utama Manajemen CBT.',
            'path' => '/admin/cbt',
          ),
          1 => 
          array (
            'title' => 'Klik Tombol Terbitkan',
            'desc' => 'Ubah status ujian dari Draft menjadi Terbit.',
            'detail' => 'Pada baris ujian yang sudah selesai disusun soalnya, klik tombol hijau <strong>Terbitkan</strong>. Status ujian berubah menjadi <strong>Terbit</strong> dan peserta dari jalur yang dipilih dapat mulai mengerjakan ujian sesuai jadwal.',
          ),
        ),
      ),
      3 => 
      array (
        'title' => 'Menilai Jawaban Esai',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Klik Tombol Hasil',
            'desc' => 'Buka halaman hasil ujian.',
            'detail' => 'Pada baris ujian di tabel, klik tombol biru <strong>Hasil</strong>. Halaman ini menampilkan daftar peserta yang telah mengerjakan ujian beserta skor pilihan gandanya.',
          ),
          1 => 
          array (
            'title' => 'Periksa Jawaban Esai Peserta',
            'desc' => 'Buka jawaban esai yang perlu dinilai.',
            'detail' => 'Pada baris peserta, cari jawaban esai yang belum dinilai. Klik untuk membuka jawaban peserta. Baca jawaban uraian yang ditulis oleh peserta.',
          ),
          2 => 
          array (
            'title' => 'Berikan Nilai Manual',
            'desc' => 'Masukkan nilai sesuai rubrik penilaian.',
            'detail' => 'Masukkan nilai pada kolom <strong>Nilai</strong> (0 sampai bobot maksimal soal). Klik <strong>Simpan</strong>. Nilai akan dijumlahkan dengan skor pilihan ganda untuk menghitung total nilai ujian peserta.',
          ),
        ),
      ),
    ),
    'tips' => 
    array (
      0 => 
      array (
        'type' => 'warning',
        'text' => '<strong>Perhatian:</strong> Pastikan seluruh soal sudah lengkap dan kunci jawaban pilihan ganda sudah benar <strong>sebelum</strong> menerbitkan ujian. Mengubah soal setelah peserta mulai mengerjakan dapat menyebabkan ketidakadilan penilaian.',
      ),
      1 => 
      array (
        'type' => 'info',
        'text' => '<strong>Tips:</strong> Gunakan gambar pada soal untuk mata pelajaran yang memerlukan diagram, grafik, atau ilustrasi. Gambar disimpan di public storage dan perlu <code>php artisan storage:link</code> agar dapat diakses.',
      ),
    ),
    'slug' => 'pengelola-cbt',
  ),
  'marketing-pmb' => 
  array (
    'file' => 'manual-marketing-pmb.html',
    'role' => 'Marketing PMB',
    'icon' => '📢',
    'color_class' => 'ac-red',
    'subtitle' => 'Panduan Penggunaan Referral & Input Pendaftar Langsung',
    'description' => 'Tim Marketing bertugas menjaring calon mahasiswa baru melalui kode referral online maupun pendaftaran langsung di lapangan (sekolah, expo, pameran pendidikan). Setiap pendaftar yang masuk melalui jalur marketing Anda akan tercatat secara otomatis.',
    'permissions' => 
    array (
      0 => 'pmb-marketing',
    ),
    'pages' => 
    array (
      0 => 
      array (
        'name' => 'Input Pendaftar PMB',
        'url' => '/admin/pmb/section/marketing',
        'icon' => '📢',
        'desc' => 'Daftarkan calon mahasiswa',
        'color' => 'ac-red',
      ),
      1 => 
      array (
        'name' => 'Dashboard',
        'url' => '/dashboard',
        'icon' => '🏠',
        'desc' => 'Widget referral aktif',
        'color' => 'ac-blue',
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'title' => 'Membagikan Link Referral',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Masuk ke Dashboard Akun',
            'desc' => 'Login dan buka halaman dashboard.',
            'detail' => 'Login menggunakan akun Google Anda. Pada halaman <strong>Dashboard</strong>, Anda akan melihat widget referral yang menampilkan kode referral aktif dan tautan yang bisa dibagikan.',
            'path' => '/dashboard',
          ),
          1 => 
          array (
            'title' => 'Salin Link Referral',
            'desc' => 'Salin tautan referral unik Anda.',
            'detail' => 'Klik tombol <strong>Salin</strong> pada widget referral. Tautan ini berformat:<br><code>http://kampus.ac.id/pmb?ref=KODEANDA</code><br>Bagikan tautan ini ke calon mahasiswa melalui WhatsApp, media sosial, brosur, atau secara langsung.',
          ),
          2 => 
          array (
            'title' => 'Pantau Jumlah Pendaftar',
            'desc' => 'Lihat statistik konversi dari referral Anda.',
            'detail' => 'Dashboard widget referral juga menampilkan jumlah calon mahasiswa yang telah mendaftar melalui link referral Anda.',
          ),
        ),
      ),
      1 => 
      array (
        'title' => 'Mendaftarkan Calon Mahasiswa Secara Langsung',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Input Pendaftar PMB',
            'desc' => 'Akses form pendaftaran langsung/kolektif.',
            'detail' => 'Navigasi ke menu <strong>Input Pendaftar PMB</strong>.',
            'path' => '/admin/pmb/section/marketing',
          ),
          1 => 
          array (
            'title' => 'Isi Form Data Calon Mahasiswa',
            'desc' => 'Masukkan biodata lengkap pendaftar.',
            'detail' => 'Isi form pendaftaran:<br>• <strong>Nama lengkap</strong><br>• <strong>NIK</strong> (16 digit)<br>• <strong>Jenis kelamin</strong><br>• <strong>No. WhatsApp</strong> — untuk komunikasi lanjutan<br>• <strong>Email</strong> (opsional)<br>• <strong>Periode pendaftaran</strong><br>• <strong>Jalur masuk</strong><br>• <strong>Program studi pilihan</strong>',
          ),
          2 => 
          array (
            'title' => 'Unggah Berkas Awal (Opsional)',
            'desc' => 'Upload dokumen persyaratan jika tersedia.',
            'detail' => 'Jika calon mahasiswa sudah membawa berkas persyaratan (scan KTP, KK, Ijazah), Anda dapat langsung mengunggahnya pada form ini.',
          ),
          3 => 
          array (
            'title' => 'Unggah Bukti Bayar (Opsional)',
            'desc' => 'Upload bukti transfer jika sudah membayar.',
            'detail' => 'Jika calon mahasiswa membayar biaya pendaftaran di tempat (tunai atau transfer langsung), unggah bukti pembayarannya di bagian bukti bayar pada form.',
          ),
          4 => 
          array (
            'title' => 'Klik Daftarkan',
            'desc' => 'Simpan pendaftaran calon mahasiswa.',
            'detail' => 'Klik tombol <strong>Daftarkan Calon Mahasiswa</strong>. Sistem akan memproses pendaftaran dan menghasilkan nomor pendaftaran serta link klaim.',
          ),
        ),
      ),
      2 => 
      array (
        'title' => 'Membagikan Link Klaim Akun',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Salin Link Klaim',
            'desc' => 'Setelah pendaftaran berhasil, link klaim akan muncul.',
            'detail' => 'Setelah pendaftaran tersimpan, sistem menampilkan kotak <strong>Link klaim siap dibagikan</strong> berisi tautan token unik (64 karakter). Klik tombol <strong>Salin link</strong>.',
          ),
          1 => 
          array (
            'title' => 'Bagikan ke Calon Mahasiswa',
            'desc' => 'Kirimkan link ke pendaftar melalui WhatsApp.',
            'detail' => 'Klik tombol <strong>Bagikan lewat WhatsApp</strong> untuk langsung mengirim pesan WhatsApp berisi link klaim. Atau salin tautan dan kirim melalui media lain.',
          ),
          2 => 
          array (
            'title' => 'Pendaftar Mengklaim Akunnya',
            'desc' => 'Calon mahasiswa login Google untuk mengklaim.',
            'detail' => 'Ketika calon mahasiswa membuka link klaim dan login menggunakan akun Google pribadinya, seluruh data pendaftaran yang Anda inputkan akan otomatis berpindah ke akun Google mereka. Pendaftar kemudian dapat mengelola pendaftarannya sendiri di dashboard.',
          ),
        ),
      ),
    ),
    'tips' => 
    array (
      0 => 
      array (
        'type' => 'warning',
        'text' => '<strong>Penting:</strong> Link klaim bersifat <strong>sekali pakai</strong> dan berlaku selama <strong>14 hari</strong>. Pastikan link hanya dibagikan kepada penerima yang bersangkutan. Jika link sudah kedaluwarsa, Anda dapat menerbitkan link klaim baru dari halaman detail pendaftar.',
      ),
      1 => 
      array (
        'type' => 'success',
        'text' => '<strong>Tips:</strong> Pastikan Anda selalu membagikan link referral sebelum calon mahasiswa mendaftar secara mandiri agar pendaftaran mereka otomatis tercatat di bawah akun marketing Anda. Jika lupa, hubungi Admin PMB atau Super Admin untuk memindahkan pendaftar ke referral Anda.',
      ),
    ),
    'slug' => 'marketing-pmb',
  ),
  'pimpinan-pmb' => 
  array (
    'file' => 'manual-pimpinan-pmb.html',
    'role' => 'Pimpinan PMB',
    'icon' => '👔',
    'color_class' => 'ac-blue',
    'subtitle' => 'Panduan Pemantauan Statistik & Ringkasan Penerimaan',
    'description' => 'Pimpinan PMB (Rektor, Dekan, BAAK) memiliki hak akses untuk memantau ringkasan dan statistik penerimaan mahasiswa baru secara real-time. Halaman ini bersifat read-only dan menampilkan data agregat.',
    'permissions' => 
    array (
      0 => 'pmb-access',
    ),
    'pages' => 
    array (
      0 => 
      array (
        'name' => 'Ringkasan PMB',
        'url' => '/admin/pmb',
        'icon' => '📊',
        'desc' => 'Dashboard statistik',
        'color' => 'ac-blue',
      ),
      1 => 
      array (
        'name' => 'Data Pendaftar',
        'url' => '/admin/pmb/section/registrations',
        'icon' => '👤',
        'desc' => 'Lihat data pendaftar',
        'color' => 'ac-green',
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'title' => 'Melihat Dashboard Ringkasan PMB',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Ringkasan PMB',
            'desc' => 'Akses dashboard overview penerimaan.',
            'detail' => 'Masuk ke menu <strong>Admin PMB</strong>. Halaman default yang muncul adalah <strong>Ringkasan PMB</strong> yang menampilkan seluruh statistik penerimaan.',
            'path' => '/admin/pmb',
          ),
          1 => 
          array (
            'title' => 'Baca Kartu Statistik',
            'desc' => 'Periksa angka-angka kunci penerimaan.',
            'detail' => 'Dashboard menampilkan kartu statistik berwarna:<br>• <strong>Total Pendaftar</strong> — jumlah seluruh calon mahasiswa yang mendaftar<br>• <strong>Berkas Masuk</strong> — pendaftar yang berkasnya sudah diterima<br>• <strong>Pembayaran Lunas</strong> — total pendapatan pendaftaran yang terverifikasi<br>• <strong>Lulus Seleksi</strong> — jumlah yang dinyatakan lulus<br>• <strong>Diterima</strong> — jumlah yang resmi diterima',
          ),
          2 => 
          array (
            'title' => 'Analisis Grafik Sebaran',
            'desc' => 'Periksa tren dan distribusi pendaftar.',
            'detail' => 'Grafik menampilkan distribusi pendaftar berdasarkan tahapan seleksi (Draft, Berkas Masuk, Review, Sudah Ujian, Lulus, Diterima, Ditolak, Mundur). Gunakan data ini untuk menilai efektivitas proses seleksi.',
          ),
        ),
      ),
      1 => 
      array (
        'title' => 'Melihat Data Pendaftar (Read-Only)',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Tab Data Pendaftar',
            'desc' => 'Lihat detail pendaftar secara individual.',
            'detail' => 'Klik tab <strong>Data Pendaftar</strong> di menu navigasi PMB.',
            'path' => '/admin/pmb/section/registrations',
          ),
          1 => 
          array (
            'title' => 'Telusuri Data per Pendaftar',
            'desc' => 'Lihat biodata, jalur, prodi, status seleksi, dan berkas.',
            'detail' => 'Tabel menampilkan seluruh informasi pendaftar. Sebagai Pimpinan, Anda dapat <strong>melihat</strong> data namun <strong>tidak dapat mengubah</strong> status seleksi, berkas, atau pembayaran. Perubahan hanya dapat dilakukan oleh petugas yang berwenang.',
          ),
        ),
      ),
    ),
    'tips' => 
    array (
      0 => 
      array (
        'type' => 'info',
        'text' => '<strong>Tips:</strong> Pantau dashboard secara berkala untuk memastikan proses penerimaan berjalan lancar. Jika terdapat jumlah pendaftar yang tinggi pada status <em>Menunggu Verifikasi</em> dalam waktu lama, koordinasikan dengan Petugas Keuangan dan Verifikator Berkas.',
      ),
    ),
    'slug' => 'pimpinan-pmb',
  ),
  'calon-mahasiswa' => 
  array (
    'file' => 'manual-calon-mahasiswa.html',
    'role' => 'Calon Mahasiswa',
    'icon' => '🎒',
    'color_class' => 'ac-green',
    'subtitle' => 'Panduan Lengkap Pendaftaran Mahasiswa Baru',
    'description' => 'Panduan ini membantu Anda melalui seluruh proses pendaftaran mahasiswa baru: mulai dari membuat akun, mengisi data diri, memilih program studi, mengunggah berkas, membayar biaya pendaftaran, hingga mengikuti ujian seleksi CBT.',
    'permissions' => 
    array (
    ),
    'pages' => 
    array (
      0 => 
      array (
        'name' => 'Halaman PMB',
        'url' => '/pmb',
        'icon' => '🎓',
        'desc' => 'Pendaftaran & biodata',
        'color' => 'ac-green',
      ),
      1 => 
      array (
        'name' => 'Ujian CBT',
        'url' => '/pmb/exams',
        'icon' => '📝',
        'desc' => 'Daftar ujian seleksi',
        'color' => 'ac-violet',
      ),
      2 => 
      array (
        'name' => 'Dashboard',
        'url' => '/dashboard',
        'icon' => '🏠',
        'desc' => 'Status pendaftaran',
        'color' => 'ac-blue',
      ),
    ),
    'sections' => 
    array (
      0 => 
      array (
        'title' => 'Membuat Akun & Login',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Login PMB',
            'desc' => 'Akses portal pendaftaran mahasiswa baru.',
            'detail' => 'Buka browser Anda dan akses halaman utama PMB kampus. Klik tombol <strong>Masuk</strong> atau <strong>Daftar</strong>.',
            'path' => '/auth/login',
          ),
          1 => 
          array (
            'title' => 'Login dengan Akun Google',
            'desc' => 'Gunakan akun Google pribadi Anda.',
            'detail' => 'Klik tombol <strong>Login dengan Google</strong>. Pilih akun Google yang ingin Anda gunakan. Jika ini pertama kali Anda masuk, akun akan otomatis dibuat. Pastikan menggunakan email yang aktif karena email ini akan digunakan untuk komunikasi selanjutnya.',
          ),
          2 => 
          array (
            'title' => 'Verifikasi Email',
            'desc' => 'Verifikasi alamat email Anda jika diminta.',
            'detail' => 'Jika sistem meminta verifikasi email, periksa kotak masuk Gmail Anda dan klik tautan verifikasi yang dikirim. Ini memastikan email Anda valid dan aktif.',
          ),
        ),
      ),
      1 => 
      array (
        'title' => 'Melengkapi Data Diri (Profil)',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Pendaftaran PMB',
            'desc' => 'Akses halaman utama pendaftaran.',
            'detail' => 'Setelah login, navigasi ke halaman <strong>Penerimaan Mahasiswa Baru</strong>.',
            'path' => '/pmb',
          ),
          1 => 
          array (
            'title' => 'Isi Form Biodata Lengkap',
            'desc' => 'Masukkan seluruh data diri yang diminta.',
            'detail' => 'Lengkapi form biodata:<br>• <strong>Nama lengkap</strong> (sesuai KTP/Ijazah)<br>• <strong>NIK</strong> (16 digit sesuai KTP)<br>• <strong>Jenis kelamin</strong><br>• <strong>Tempat & tanggal lahir</strong><br>• <strong>Nomor WhatsApp</strong> aktif<br>• <strong>Alamat domisili</strong> (jalan, kelurahan, kecamatan)<br>• <strong>Data orang tua/wali</strong><br>• <strong>Agama</strong> dan <strong>alat transportasi</strong>',
          ),
          2 => 
          array (
            'title' => 'Simpan Profil',
            'desc' => 'Klik tombol Simpan untuk menyimpan biodata.',
            'detail' => 'Pastikan semua kolom wajib sudah terisi, lalu klik <strong>Simpan Profil</strong>. Progress bar di bagian atas akan menunjukkan langkah ini selesai.',
          ),
        ),
      ),
      2 => 
      array (
        'title' => 'Memilih Jalur & Program Studi',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Lihat Kartu Jalur Pendaftaran',
            'desc' => 'Periksa jalur masuk yang tersedia.',
            'detail' => 'Di halaman PMB, Anda akan melihat kartu-kartu jalur pendaftaran yang sedang dibuka (Reguler, Prestasi, KIP-Kuliah, dll). Setiap kartu menampilkan periode, jadwal, program studi yang tersedia, dan rincian biaya.',
          ),
          1 => 
          array (
            'title' => 'Pilih Jalur, Periode, dan Program Studi',
            'desc' => 'Tentukan pilihan pendaftaran Anda.',
            'detail' => 'Pilih <strong>Periode</strong> dan <strong>Jalur masuk</strong> yang diinginkan, lalu pilih <strong>Program Studi</strong> dari daftar yang tersedia. Rincian biaya pendaftaran dan SPP per semester akan ditampilkan secara transparan.',
          ),
          2 => 
          array (
            'title' => 'Kirim Pendaftaran',
            'desc' => 'Klik tombol untuk mendaftar.',
            'detail' => 'Klik tombol <strong>Daftar</strong> untuk mengirim pendaftaran Anda. Sistem akan menghasilkan nomor pendaftaran dan membuat tagihan pembayaran biaya formulir.',
          ),
        ),
      ),
      3 => 
      array (
        'title' => 'Mengunggah Berkas Persyaratan',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Lihat Daftar Berkas yang Diminta',
            'desc' => 'Periksa dokumen apa saja yang perlu diunggah.',
            'detail' => 'Setelah mendaftar, bagian berkas akan menampilkan daftar dokumen yang diminta (misal: KTP, Kartu Keluarga, Ijazah/SKL, SKTM). Berkas bertanda <strong>Wajib</strong> harus diunggah.',
          ),
          1 => 
          array (
            'title' => 'Unggah Scan Dokumen',
            'desc' => 'Upload file dalam format PDF, JPG, atau PNG.',
            'detail' => 'Klik tombol <strong>Unggah</strong> pada setiap dokumen. Pilih file scan dokumen Anda. Format yang diizinkan biasanya PDF, JPG, atau PNG. Pastikan:<br>• Scan jelas dan terbaca<br>• Dokumen tidak terpotong<br>• Ukuran file sesuai batas yang ditentukan',
          ),
          2 => 
          array (
            'title' => 'Pantau Status Verifikasi Berkas',
            'desc' => 'Periksa berkala apakah berkas sudah disetujui.',
            'detail' => 'Setelah diunggah, berkas akan berstatus <strong>Menunggu</strong> sampai tim verifikator memeriksanya.<br>• Jika <strong>Disetujui</strong> — berkas valid, tidak perlu tindakan lanjut<br>• Jika <strong>Perbaikan</strong> — baca catatan dari verifikator dan unggah ulang berkas yang benar',
          ),
        ),
      ),
      4 => 
      array (
        'title' => 'Membayar Biaya Pendaftaran',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Lihat Rincian Tagihan',
            'desc' => 'Periksa nominal dan rekening tujuan pembayaran.',
            'detail' => 'Di bagian <strong>Pembayaran</strong> pada halaman pendaftaran Anda, terdapat rincian tagihan biaya formulir/pendaftaran beserta nominal yang harus dibayar.',
          ),
          1 => 
          array (
            'title' => 'Transfer ke Rekening Resmi Kampus',
            'desc' => 'Lakukan pembayaran melalui transfer bank.',
            'detail' => 'Transfer sesuai nominal tagihan ke rekening resmi kampus yang tercantum. Pastikan:<br>• Nominal transfer tepat sesuai tagihan<br>• Transfer dari rekening atas nama Anda atau orang tua/wali<br>• Simpan bukti transfer (screenshot/struk)',
          ),
          2 => 
          array (
            'title' => 'Unggah Bukti Transfer',
            'desc' => 'Upload foto atau screenshot bukti pembayaran.',
            'detail' => 'Klik tombol <strong>Unggah Bukti Bayar</strong> pada tagihan Anda. Pilih file bukti transfer (foto struk ATM, screenshot mobile banking). Setelah diunggah, status berubah menjadi <strong>Menunggu Verifikasi</strong>.',
          ),
          3 => 
          array (
            'title' => 'Tunggu Verifikasi dari Petugas Keuangan',
            'desc' => 'Status akan berubah setelah diperiksa.',
            'detail' => 'Petugas Keuangan kampus akan memeriksa bukti transfer Anda. Jika valid, status berubah menjadi <strong>Lunas</strong>. Jika ditolak, Anda perlu mengunggah ulang bukti yang benar.',
          ),
        ),
      ),
      5 => 
      array (
        'title' => 'Mengikuti Ujian CBT Online',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Halaman Ujian CBT',
            'desc' => 'Akses daftar ujian yang tersedia untuk Anda.',
            'detail' => 'Navigasi ke menu <strong>Ujian CBT</strong>. Halaman ini menampilkan daftar ujian yang sesuai dengan jalur pendaftaran Anda.',
            'path' => '/pmb/exams',
          ),
          1 => 
          array (
            'title' => 'Periksa Jadwal Ujian',
            'desc' => 'Pastikan ujian sudah dalam periode aktif.',
            'detail' => 'Lihat jadwal mulai dan berakhir ujian. Anda hanya dapat memulai ujian jika waktu saat ini berada dalam rentang jadwal yang ditetapkan.',
          ),
          2 => 
          array (
            'title' => 'Klik Mulai Ujian',
            'desc' => 'Mulai mengerjakan ujian seleksi.',
            'detail' => 'Klik tombol <strong>Mulai Ujian</strong>. Timer durasi ujian akan berjalan. Jawab seluruh soal pilihan ganda dengan memilih opsi yang benar, dan tulis jawaban uraian untuk soal esai.',
          ),
          3 => 
          array (
            'title' => 'Kirim Jawaban',
            'desc' => 'Selesaikan ujian dan kirim jawaban.',
            'detail' => 'Setelah selesai mengerjakan atau jika waktu hampir habis, klik tombol <strong>Selesai / Kirim Jawaban</strong>. Jawaban Anda akan tersimpan dan dinilai. Nilai pilihan ganda akan langsung muncul, sedangkan esai akan dinilai kemudian oleh penguji.',
          ),
          4 => 
          array (
            'title' => 'Lihat Hasil Ujian',
            'desc' => 'Periksa nilai ujian Anda.',
            'detail' => 'Setelah ujian selesai, Anda dapat melihat hasil ujian melalui halaman <strong>Ujian CBT</strong>. Nilai pilihan ganda ditampilkan secara otomatis.',
          ),
        ),
      ),
      6 => 
      array (
        'title' => 'Memantau Status Seleksi',
        'steps' => 
        array (
          0 => 
          array (
            'title' => 'Buka Dashboard atau Halaman PMB',
            'desc' => 'Pantau status pendaftaran Anda.',
            'detail' => 'Login ke akun Anda dan buka halaman <strong>Dashboard</strong> atau <strong>Pendaftaran PMB</strong>.',
            'path' => '/pmb',
          ),
          1 => 
          array (
            'title' => 'Periksa Status Seleksi',
            'desc' => 'Lihat status terkini pendaftaran Anda.',
            'detail' => 'Status pendaftaran akan menunjukkan posisi Anda dalam proses seleksi:<br>• <strong>Draft</strong> — pendaftaran baru<br>• <strong>Berkas masuk</strong> — berkas diterima<br>• <strong>Dalam review</strong> — sedang ditinjau<br>• <strong>Sudah ujian</strong> — telah mengikuti ujian<br>• <strong>Lulus</strong> — lolos seleksi<br>• <strong>Diterima</strong> — resmi diterima, lanjutkan ke registrasi ulang',
          ),
        ),
      ),
    ),
    'tips' => 
    array (
      0 => 
      array (
        'type' => 'success',
        'text' => '<strong>Tips:</strong> Lengkapi seluruh tahapan pendaftaran sesegera mungkin. Jangan menunggu hingga mendekati batas waktu penutupan pendaftaran agar masih ada waktu jika berkas perlu diperbaiki.',
      ),
      1 => 
      array (
        'type' => 'warning',
        'text' => '<strong>Penting:</strong> Simpan baik-baik <strong>nomor pendaftaran</strong> dan <strong>email akun Google</strong> yang Anda gunakan untuk login. Jika mengalami kendala, hubungi panitia PMB kampus melalui kontak yang tersedia di halaman informasi pendaftaran.',
      ),
      2 => 
      array (
        'type' => 'info',
        'text' => '<strong>Tips Ujian CBT:</strong> Pastikan koneksi internet stabil sebelum memulai ujian. Jika terjadi kendala teknis saat ujian berlangsung, segera hubungi panitia. Jangan menutup browser saat ujian sedang berlangsung.',
      ),
    ),
    'slug' => 'calon-mahasiswa',
  ),
);
