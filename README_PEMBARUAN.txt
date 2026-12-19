TRUFFLE BELLY - PEMBARUAN ANTARMUKA
==================================

Pembaruan:
1. Cetak struk tersedia dari halaman bukti transaksi (tombol Cetak Struk).
2. Cetak Laporan membuka dialog cetak browser, bukan mengunduh file otomatis.
3. Tombol tambah/edit membuka formulir dalam modal popup. Setelah penyimpanan berhasil, daftar data diperbarui otomatis.
4. Tombol hapus menampilkan modal konfirmasi sebelum tindakan dijalankan.
5. Perapian visual pada navigasi, kartu, tabel, formulir, tombol, dan tampilan cetak.

Instalasi:
- Salin env.example menjadi .env lalu sesuaikan konfigurasi MySQL lokal.
- Impor database SQL yang disediakan.
- Pastikan folder writable/cache, writable/logs, writable/session dapat ditulis.
- Jalankan: php spark serve
- Buka: http://localhost:8080

Cetak laporan memakai fitur Print browser; pilih printer atau Save as PDF. Struk memakai layout thermal 80 mm.
