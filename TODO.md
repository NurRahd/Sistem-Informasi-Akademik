# TODO: Sinkronisasi Data Mahasiswa/Dosen dengan User Account

## Tugas Utama
- Modifikasi metode insert, update, delete di Mahasiswa_model dan Dosen_model untuk menyinkronkan dengan tabel `user`.

## Langkah-langkah
- [x] Modifikasi Mahasiswa_model::delete($nim) untuk menghapus dari tabel `user` berdasarkan kode_peran = $nim dan role = 'mahasiswa'
- [x] Modifikasi Dosen_model::delete($nidn) untuk menghapus dari tabel `user` berdasarkan kode_peran = $nidn dan role = 'dosen'
- [x] Modifikasi Mahasiswa_model::insert($data) untuk juga insert ke tabel `user`
- [x] Modifikasi Mahasiswa_model::update($nim, $data) untuk juga update nama_user di tabel `user`
- [x] Modifikasi Dosen_model::insert($data) untuk juga insert ke tabel `user`
- [x] Modifikasi Dosen_model::update($nidn, $data) untuk juga update nama_user di tabel `user`
- [x] Test implementasi untuk memastikan sinkronisasi penuh

## Catatan
- Password default untuk akun baru: 'password' (hashed).
- Untuk admin, karena tidak ada tabel terpisah, tidak diubah.
