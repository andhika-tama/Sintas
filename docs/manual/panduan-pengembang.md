# Panduan pengembang

Pasang aplikasi dengan [tutorial](tutorial.md) dan baca [arsitektur](arsitektur.md) sebelum mengubah kode.

## Menjalankan tes

```bash
composer test                                        # semua tes
php artisan test tests/Feature/Spt                   # satu folder
php artisan test --filter=PenomoranTest              # satu kelas
```

Bawaannya memakai SQLite di memori, sehingga basis data lokal tidak tersentuh. Suite lengkap berisi lebih dari 1.500 tes dan memerlukan beberapa menit. Jalankan tanpa beban lain karena tes pembatas laju bergantung pada waktu.

### Menguji dengan MySQL atau MariaDB

Penguncian baris berbeda antara SQLite dan MySQL. Jalankan tes di MySQL bila Anda mengubah penomoran, transaksi, atau migrasi. Isi juga `DB_HOST`, `DB_USERNAME`, dan `DB_PASSWORD` bila berbeda dari `.env`.

```bash
DB_CONNECTION=mysql DB_DATABASE=sintas_uji php artisan test tests/Feature/Spt
```

```powershell
$env:DB_CONNECTION='mysql'; $env:DB_DATABASE='sintas_uji'; php artisan test tests/Feature/Spt
```

> [!CAUTION]
> Tes mengosongkan basis data yang dipakainya. Gunakan basis khusus tes, jangan basis pengembangan atau produksi. Di PowerShell, tutup terminal atau hapus kedua variabel itu setelah selesai.

## Menambah perubahan data

1. Buat kelas di `app/Actions/{Modul}` dengan metode `handle()`.
2. Periksa izin dengan `Gate::forUser($user)->authorize(...)`. Tambahkan aturannya di policy.
3. Lempar `ValidationException` dengan kunci sesuai nama isian.
4. Tulis dalam `DB::transaction`. Baca ulang baris dengan `lockForUpdate()`, lalu periksa kembali statusnya, karena tab lain mungkin sudah mengubahnya.
5. Untuk SPT, tambahkan `spt_riwayat` dengan konstanta `KejadianSpt`.
6. Untuk akun Irban, validasi **Diinput oleh** dengan `DiinputOleh`.
7. Kirim notifikasi setelah transaksi. Tentukan penerimanya di `PenerimaNotifikasi`.
8. Tambahkan tes untuk hasil yang berhasil, peran yang ditolak, dan status yang tidak sah.

Contoh yang ringkas: `app/Actions/Spt/UbahRealisasiDana.php`.

## Menambah pengaturan

1. Tambahkan kunci dan nilai bawaan di `Settings::DEFAULTS`.
2. Masukkan ke `Settings::GROUPS` dan tentukan validasinya di `Settings::rules()`.
3. Tambahkan isian di `resources/views/livewire/admin/pengaturan.blade.php`.
4. Baca dengan `app(Settings::class)->get('kunci')`.
5. Perbarui [referensi teknis](referensi-teknis.md#pengaturan-sistem).

## Menambah jenis ekspor

1. Buat kelas di `app/Services/Ekspor` yang mengimplementasikan `Pembangun`.
2. Daftarkan di `Ekspor::PEMBANGUN`.
3. Pakai trait `MintaEkspor` di komponen Livewire.

Otorisasi dan filter dijalankan lagi saat ekspor dikerjakan di antrean.

## Menambah data ke halaman publik

1. Ambil datanya lewat `app/Services/Publik` dengan kolom yang disebutkan satu per satu.
2. Simpan hanya skalar atau array di `CachePublik`. Objek seperti `CarbonImmutable` rusak saat dibaca kembali dari cache basis data.
3. Pastikan perubahan modelnya menyegarkan cache lewat `MenyegarkanCachePublik`.
4. Perluas `PrivasiPublikTest`.

## Hal yang sering menimbulkan galat

- `update()` dan `delete()` massal lewat query builder tidak tercatat di log aktivitas. Ubah per model.
- Tabel pivot tidak memicu kejadian model. Catat log dan segarkan cache secara manual.
- Kunci baris PKPT sebelum baris lain agar tidak terjadi deadlock.
- `Settings::get()` membaca cache. Di dalam transaksi yang mengubah pengaturan, pakai `Settings::segar()`.
- `php artisan serve` dapat mengabaikan `DB_DATABASE` dari terminal. Tambahkan `--no-reload`, lalu pastikan basis datanya benar sebelum menulis.
- `db:seed` di luar produksi menghapus PDF di `storage/app/private/spt` yang tidak dirujuk basis data aktif. Cadangkan folder itu bila Anda memakai lebih dari satu basis.

## Konvensi

- Nama tabel, kolom, dan kelas bisnis memakai Bahasa Indonesia. Bagian lain mengikuti konvensi Laravel.
- Antarmuka memakai Bahasa Indonesia, dengan tanggal berformat `d F Y`.
- Status dan penanda memakai `x-app.status-badge` dan `x-app.flag`, sehingga selalu ada ikon dan label.
- Rapikan kode PHP dengan `vendor/bin/pint --dirty`.
- Jangan mengubah migrasi yang sudah dirilis. Buat migrasi baru.
- Perbarui dokumentasi dalam commit yang sama.
