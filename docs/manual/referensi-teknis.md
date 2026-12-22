# Referensi teknis

## Rute

Daftar lengkap ada di `routes/web.php` atau lewat `php artisan route:list --except-vendor`.

| Awalan atau rute | Akses | Isi |
|---|---|---|
| `/`, `/jadwal`, `/realisasi` | Publik | Halaman publik |
| `/masuk`, `/lupa-kata-sandi`, `/atur-ulang-kata-sandi` | Tamu | Autentikasi |
| `/dashboard` | Masuk | Mengarahkan ke dasbor sesuai peran |
| `/profil`, `/notifikasi` | Masuk | Akun sendiri |
| `/spt/{spt}`, `/spt/{spt}/dokumen/{dokumen}` | Masuk, menurut `SptPolicy` | Detail dan unduhan dokumen |
| `/ekspor/{ekspor}` | Masuk | Unduhan ekspor dari antrean |
| `/perubahan-pkpt/{perubahan}/sk` | Masuk, menurut `PkptPerubahanPolicy` | Berkas SK |
| `/irban/*` | Irban | SPT Saya, pengajuan, jadwal, rekap |
| `/bagian-umum/*` | Bagian Umum | Kotak masuk, register |
| `/pimpinan/*` | Pimpinan | Monitoring, rekap, keputusan, log |
| `/admin/*` | Admin | Pengguna, master data, PKPT, konten, pengaturan, impor, log |
| `/up` | Publik | Pemeriksaan kesehatan bawaan Laravel |

SINTAS tidak menyediakan API publik.

## Perintah

| Perintah | Kegunaan |
|---|---|
| `composer setup` | Memasang dependensi, `.env`, kunci, migrasi, dan aset |
| `composer dev` | Menjalankan server, pendengar antrean, dan Vite |
| `composer test` | Menjalankan seluruh tes |
| `npm run build` | Membangun aset produksi |
| `php artisan sintas:buat-admin {username} [--nama=] [--email=]` | Membuat akun Admin. Email wajib diisi |
| `php artisan notifikasi:harian` | Mengirim pengingat harian |
| `php artisan notifikasi:ringkasan-mingguan` | Mengirim ringkasan ke Pimpinan |
| `php artisan ekspor:bersihkan` | Menghapus ekspor berumur lebih dari 7 hari |
| `php artisan backup:run` | Membuat cadangan |

`php artisan activitylog:clean` sengaja menolak dijalankan karena log aktivitas tidak boleh dihapus.

Jadwal otomatis ada di [README](../../README.md#penjadwal).

## Variabel lingkungan

Variabel yang khusus atau penting bagi SINTAS. Nilai produksi ada di [DEPLOY.md](../../DEPLOY.md#5-konfigurasi-env).

| Variabel | Bawaan contoh | Kegunaan |
|---|---|---|
| `APP_URL` | `http://localhost:8000` | Dasar tautan email. Harus sama dengan alamat yang dibuka pengguna |
| `APP_TIMEZONE` | `Asia/Jakarta` | Zona waktu aplikasi |
| `DB_CONNECTION` | `sqlite` | `mysql` atau `mariadb` di produksi |
| `DB_DUMP_BINARY_PATH` | kosong | Folder `mysqldump` bila tidak ada di `PATH` |
| `QUEUE_CONNECTION` | `database` | Antrean email dan ekspor besar |
| `CACHE_STORE` | `database` | Cache publik, pengaturan, dan pembatas laju |
| `MAIL_MAILER` | `log` | `smtp` di produksi |
| `TRUSTED_PROXIES` | kosong | Alamat proxy, dipisah koma, atau `*` |
| `BACKUP_MAIL_TO` | kosong | Penerima laporan cadangan. Kosong berarti tanpa laporan |
| `BACKUP_ARCHIVE_PASSWORD` | kosong | Kata sandi enkripsi cadangan. Kosong berarti **tidak terenkripsi** |

## Pengaturan sistem

Disimpan di tabel `settings` dan dibaca lewat `App\Services\Settings`. Nilai bawaannya ada di `Settings::DEFAULTS`.

| Kunci | Bawaan |
|---|---|
| `penomoran.format` | `{kode_arsip}/{nomor_urut}/{kode_irban}/SPT/{tahun}` |
| `penomoran.scope` | `global` (pilihan lain: `per_irban`) |
| `penomoran.reset_tahunan` | `true` |
| `penomoran.klasifikasi_di_nomor` | `false` |
| `penugasan.hitungan_hari` | `kalender` (pilihan lain: `kerja`) |
| `penanda.batas_terlambat_hari` | `14` (1–365) |
| `rekap.dasar_triwulan` | `tanggal_selesai` (pilihan lain: `tanggal_mulai`, `tanggal_lhp`) |
| `pkpt.draf_memblokir` | `false` |
| `publik.tampilkan_nomor_spt` | `false` |
| `publik.tampilkan_nama_objek` | `false` |
| `upload.maks_mb` | `10` (1–12) |
| `kendala.kategori` | Lima kategori. `Lainnya` wajib ada |
| `kontak.*` | Kosong. Diatur di Kontak & Footer |
| `masuk.latar` | Kosong. Diatur di Latar Halaman Masuk |

## Basis data

Diagram ini memuat relasi inti. Definisi lengkap ada di `database/migrations`.

```mermaid
erDiagram
    irban ||--o{ users : "akun bersama"
    irban ||--o{ irban_tahunan : "komposisi per tahun"
    irban ||--o{ tim : memiliki
    tim ||--|{ tim_anggota : berisi
    pegawai ||--o{ tim_anggota : menjadi
    pkpt ||--o{ pkpt_item : berisi
    irban ||--o{ pkpt_item : melaksanakan
    jenis_penugasan ||--o{ pkpt_item : menggolongkan
    pkpt ||--o{ pkpt_perubahan : diubah
    pkpt_perubahan ||--o{ pkpt_perubahan_item : operasi
    pkpt_item ||--o{ perubahan_penugasan : diajukan
    pkpt_item |o--o{ spt : mendasari
    irban ||--o{ spt : mengajukan
    klasifikasi ||--o{ spt : mengatur
    kode_arsip |o--o{ spt : menandai
    nomor_counter |o--o{ spt : menomori
    spt ||--o{ spt_personel : menugaskan
    pegawai ||--o{ spt_personel : ditugaskan
    spt ||--o{ spt_objek : memeriksa
    objek ||--o{ spt_objek : diperiksa
    spt ||--o{ spt_dokumen : melampirkan
    spt ||--o| spt_kendala : menjelaskan
    spt ||--o{ spt_riwayat : mencatat
    spt ||--o{ komentar : dibahas
```

| Tabel | Yang perlu diketahui |
|---|---|
| `spt` | `status_pengajuan` bukan status tampilan. Pakai `Spt::status()` |
| `spt.realisasi_dana` | Rupiah utuh. `NULL` berarti belum diisi, `0` berarti nol |
| `nomor_counter` | Satu baris per urutan, dikunci saat nomor diambil. `tahun` bernilai 0 bila nomor tidak diulang tiap tahun |
| `pkpt_item` | `tanggal_*_disahkan` menyimpan jadwal semula. Item terhapus tetap ada dengan status `dihapus` |
| `pkpt_item.perubahan_penugasan_id` | Terisi berarti SPT item itu selalu Tidak Sesuai PKPT |
| `spt_dokumen` | Jenis `draf`, `final`, `cover_lhp`, atau `laporan`. Menyimpan SHA-256 |
| `spt_riwayat` | Kejadian satu SPT, ditampilkan di halaman detail |
| `activity_log` | Log seluruh sistem, termasuk penginput dan IP |

## Penyimpanan berkas

| Lokasi | Isi | Akses |
|---|---|---|
| `storage/app/private/spt` | Dokumen SPT | Rute berotorisasi |
| `storage/app/private/perubahan-pkpt` | SK perubahan | Rute berotorisasi |
| `storage/app/private/ekspor` | Ekspor dari antrean | Rute berotorisasi |
| `storage/app/public` | Slide, foto profil, latar halaman masuk | Publik lewat `storage:link` |
| `storage/app/backup` | Arsip cadangan | Server saja |
