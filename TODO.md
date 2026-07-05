# TODO: Tambahkan Pagination ke Tabel Master Data dan Transaksi

## Deskripsi Tugas
Tambahkan pagination ke setiap tabel master data (buku, kategori, rak, anggota, user) dan tabel transaksi (peminjaman, denda). Pagination akan aktif jika data mencapai 10 item per halaman, dengan navigasi ke halaman berikutnya.

## Langkah-langkah Implementasi
- [ ] Edit admin/buku/index.php: Tambahkan logika pagination dengan limit 10 per halaman
- [ ] Edit admin/kategori/index.php: Tambahkan logika pagination dengan limit 10 per halaman
- [ ] Edit admin/rak/index.php: Tambahkan logika pagination dengan limit 10 per halaman
- [ ] Edit admin/anggota/index.php: Tambahkan logika pagination dengan limit 10 per halaman
- [ ] Edit admin/user/index.php: Tambahkan logika pagination dengan limit 10 per halaman
- [ ] Edit admin/peminjaman/index.php: Tambahkan logika pagination dengan limit 10 per halaman
- [ ] Edit admin/denda/index.php: Tambahkan logika pagination dengan limit 10 per halaman

## Detail Perubahan per File
Untuk setiap file:
- Tambahkan parameter halaman dari $_GET['page'], default 1
- Hitung offset = (halaman - 1) * limit, dengan limit = 10
- Modifikasi query untuk menambahkan LIMIT offset, limit
- Hitung total records untuk pagination
- Hitung total halaman
- Tambahkan navigasi pagination di bawah tabel
- Sesuaikan nomor urut ($no) mulai dari (halaman-1)*limit + 1

## Penjelasan dalam Bahasa Indonesia
Pagination ini akan memudahkan navigasi data ketika jumlah data melebihi 10 item. Setiap halaman menampilkan maksimal 10 data, dengan tombol navigasi untuk berpindah halaman.
