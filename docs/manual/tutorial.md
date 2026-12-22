# Tutorial: SPT pertama

Dalam tutorial ini Anda memasang SINTAS di komputer sendiri, mengajukan satu SPT sebagai Irban, lalu menerbitkan nomornya sebagai Bagian Umum.

**Yang dibutuhkan:** PHP 8.5.12 atau lebih baru, Composer, Node.js 24.22.1 atau lebih baru (seri 24), dan Git.

## 1. Pasang aplikasi

Dari folder proyek, jalankan:

```bash
composer setup
```

Perintah ini memasang dependensi, membuat `.env`, membuat kunci aplikasi, menjalankan migrasi, dan membangun aset. Bawaannya memakai SQLite, jadi server basis data tidak diperlukan.

## 2. Isi data contoh

```bash
php artisan migrate:fresh --seed
```

> [!WARNING]
> Perintah ini menghapus seluruh isi basis data yang ditunjuk `.env`, lalu menghapus PDF di `storage/app/private/spt` yang tidak dirujuk data baru. Jalankan hanya pada pemasangan baru tanpa data penting.

## 3. Jalankan server

```bash
composer dev
```

Biarkan terminal ini terbuka. Perintah tersebut menjalankan server web, pekerja antrean, dan Vite sekaligus. Buka <http://localhost:8000>. Beranda publik SINTAS akan tampil.

## 4. Ajukan SPT sebagai Irban

1. Buka `/masuk`. Masuk dengan nama pengguna `irban1` dan kata sandi `password`.
2. Pilih menu **Ajukan Nomor SPT**.
3. Pilih klasifikasi **REGULER**, kode arsip **700**, dan salah satu item PKPT. Jenis penugasan terisi mengikuti item.
4. Isi tanggal mulai dan selesai di dalam jadwal item itu. Bila tanggalnya di luar jadwal, SINTAS menampilkan peringatan, tetapi pengajuan tetap dapat dikirim.
5. Pilih satu objek, lalu isi periode diperiksa dan uraian. **Gunakan saran** mengisi uraian secara otomatis.
6. Pastikan penanggung jawab (PPJ) terisi.
7. Di **Pilih Tim**, centang **Tim 1**. Susunan personel terisi beserta perannya.
8. Pilih nama pada **Diinput oleh**, lalu tekan **Ajukan Nomor**.

SPT Anda sekarang berstatus **Menunggu Nomor**.

> [!NOTE]
> Bila **Diinput oleh** kosong, komposisi irban untuk tahun berjalan belum ada. Data contoh dibuat untuk tahun 2026, jadi ini terjadi bila tutorial dijalankan mulai 2027. Masuk sebagai `admin`, lalu isi **Master Data › Komposisi Irban Tahunan** untuk tahun berjalan. Isi juga **Tim** bila ingin memakai Pilih Tim.

## 5. Terbitkan nomor sebagai Bagian Umum

1. Buka jendela penyamaran, lalu masuk sebagai `bagianumum` dengan kata sandi `password`.
2. Pilih menu **Kotak Masuk Pengajuan** dan buka pengajuan tadi.
3. Tekan **Terima**. Periksa pratinjau nomor, lalu tekan **Terbitkan Nomor**.

Nomor terbit dengan bentuk seperti `700/71/INSPEKTORAT-I/SPT/2026`. Angka urutnya dapat berbeda di komputer Anda.

## 6. Lihat hasilnya

Kembali ke jendela Irban dan muat ulang halaman. Lonceng menampilkan pemberitahuan bahwa nomor sudah terbit. Status di **SPT Saya** kini mengikuti tanggal penugasan: **Siap Dilaksanakan**, **Pelaksanaan**, atau **Penyusunan Laporan**.

Anda sudah menjalankan bagian utama SINTAS.

## Langkah berikutnya

- Lanjutkan SPT itu sampai Selesai dengan [Panduan Irban](panduan-irban.md).
- Masuk sebagai `pimpinan` dan ikuti [Panduan Pimpinan](panduan-pimpinan.md).
- Pelajari susunan kodenya di [Arsitektur](arsitektur.md).
