# TP-Modul-10

Pengertian AJAX: AJAX (Asynchronous JavaScript and XML) adalah teknik pengembangan web yang memungkinkan halaman web untuk memperbarui konten secara asinkron (tanpa harus me-reload seluruh halaman) dengan bertukar data dengan server di belakang layar.

Cara Kerja:
1. Terjadi sebuah event pada halaman web (misalnya pengguna mengklik tombol atau mengetik).
2. JavaScript membuat objek XMLHttpRequest (atau menggunakan fetch API modern).
3. Objek tersebut mengirimkan request (permintaan) ke server secara asynchronous (di latar belakang).
4. Server (dalam hal ini PHP) memproses permintaan tersebut dan mengirimkan response (balasan) kembali ke browser.
5. JavaScript menerima response tersebut dan memperbarui bagian tertentu dari halaman web (menggunakan DOM) tanpa perlu me-reload seluruh halaman.

Kasus nyata yang dimana AJAX digunakan untuk meningkatkan pengalaman pengguna:
- Pencarian Otomatis (Autocomplete): Saat mengetik di kolom pencarian Google atau Tokopedia, saran kata kunci muncul secara instan tanpa reload halaman.
- Validasi Formulir Real-time: Saat mendaftar akun, sistem langsung mengecek apakah username atau email sudah digunakan atau belum saat pengguna selesai mengetik, tanpa harus menekan tombol submit terlebih dahulu.
- Memuat Konten Tanpa Batas (Infinite Scroll): Pada media sosial seperti Instagram atau Twitter, saat pengguna scroll ke bawah, konten baru akan dimuat secara otomatis menggunakan AJAX tanpa me-reload halaman.
- Notifikasi Chat: Pada aplikasi web-based messaging (seperti WhatsApp Web), pesan baru muncul secara real-time tanpa perlu me-refresh tab browser.
