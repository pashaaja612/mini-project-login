# Portal Login PHP RPL Terapan

Mini Project Pertemuan 12. Gunakan XAMPP yang menyertakan PHP 8.1 atau lebih baru. Aplikasi praktikum lokal menggunakan satu akun demo dan sesi PHP. Tidak ada basis data.

## Windows dengan XAMPP

1. Ekstrak paket ZIP secara utuh.
2. Buka folder Portal_Login_PHP. Salin folder public ke C:\xampp\htdocs, lalu ubah nama folder hasil salinan menjadi portal-login. Biarkan folder public pada proyek asli tetap ada.
3. Pastikan berkas C:\xampp\htdocs\portal-login\index.html dan proses_login.php terlihat.
4. Buka XAMPP Control Panel, lalu klik Start pada Apache. Biarkan MySQL/MariaDB tetap berhenti.
5. Buka http://localhost/portal-login/ di browser. Jika Apache memakai port lain, misalnya 8080, buka http://localhost:8080/portal-login/.
6. Klik Buka halaman login. Masuk dengan nama pengguna mahasiswa dan kata sandi RPL12Demo!.
7. Setelah dashboard tampil, klik Keluar. Untuk menutup server, klik Stop pada Apache.

## Uji otomatis

Buka CMD dari folder asli Portal_Login_PHP, dengan mengetik cmd pada bilah alamat File Explorer. Jalankan:

    "C:\xampp\php\php.exe" uji_portal.php http://localhost/portal-login/

Jika Apache memakai port 8080, ganti URL uji menjadi http://localhost:8080/portal-login/.

## Alternatif jika port Apache terpakai

Dari CMD pada folder asli Portal_Login_PHP, jalankan server pengembangan bawaan PHP:

    "C:\xampp\php\php.exe" -S 127.0.0.1:8000 -t public

Biarkan terminal berjalan dan buka http://127.0.0.1:8000/. Untuk menjalankan skrip uji, buka terminal kedua dan jalankan perintah uji dengan URL http://127.0.0.1:8000/. Hentikan server dengan Ctrl+C.

## Bukti Git dan Trello

- Dari folder asli, jalankan git log --oneline --graph --decorate --all.
- Folder .git sudah disertakan bersama branch fitur-login dan commit merge.
- Buka bukti/rancangan-board.html untuk melihat rancangan enam kartu. Buat board di akun Trello kelas dan gunakan tangkapan layar dari board tersebut sebagai bukti pengumpulan.
