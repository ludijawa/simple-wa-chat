# simple-wa-chat
Simple WA Chat adalah plugin WordPress ringan yang menampilkan tombol WhatsApp mengambang di website Anda. Pengunjung cukup sekali klik untuk langsung membuka percakapan WhatsApp dengan pesan pembuka yang sudah terisi. Semua pengaturan tersedia di dashboard admin.

Simple WA Chat membantu Anda terhubung dengan pelanggan lewat WhatsApp. Plugin menampilkan tombol di pojok kiri atau kanan bawah layar. Saat diklik, tombol membuka WhatsApp dengan nomor tujuan dan pesan awal yang Anda tentukan.
Plugin ini sengaja dibuat sederhana. Tidak ada file CSS atau JavaScript eksternal di frontend, jadi dampaknya pada kecepatan website sangat kecil.


Fitur Utama

Tombol WhatsApp mengambang di kiri atau kanan bawah.
Nomor tujuan dan pesan pembuka yang bisa diubah.
Teks tombol yang bisa diubah, dan bisa disembunyikan sehingga hanya ikon yang tampil.
Pilihan warna tombol lewat color picker.
Opsi tampil hanya di perangkat mobile.
Opsi menyembunyikan tombol di halaman atau post tertentu berdasarkan ID.
Aktif atau nonaktif dengan satu centang.
Kode aman: sanitasi input, escaping output, dan pembatasan akses hanya untuk administrator.


Persyaratan

WordPress 6.0 atau lebih baru
PHP 8.3 atau lebih baru
Instalasi
Unggah folder simple-wa-chat ke /wp-content/plugins/, atau pasang lewat menu Plugins → Add New → Upload Plugin.
Aktifkan plugin.
Buka Settings → WA Chat, isi nomor WhatsApp dengan format internasional tanpa tanda + (contoh: 6281234567890), lalu simpan.


FAQ

Format nomor apa yang dipakai?
Format internasional tanpa +, spasi, atau tanda hubung. Untuk Indonesia, awali dengan 62 dan hilangkan angka 0 di depan.

Apakah plugin ini memakai layanan pihak ketiga?
Tidak. Tombol hanya membuka tautan wa.me milik WhatsApp saat diklik, dan plugin tidak menyimpan data pengunjung.

Apakah tombol bisa disembunyikan di halaman tertentu?
Bisa. Masukkan ID halaman atau post, dipisah koma, di kolom "Sembunyikan di ID Halaman".


Changelog
1.0.0
Rilis pertama.
