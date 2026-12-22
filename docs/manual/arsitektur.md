# Arsitektur

SINTAS adalah satu aplikasi Laravel. Halamannya dirender di server dengan Blade dan Livewire, sedangkan Alpine.js menangani interaksi kecil di peramban.

```mermaid
flowchart LR
    P[Publik] --> W
    I[Irban] --> W
    B[Bagian Umum] --> W
    M[Pimpinan] --> W
    A[Admin] --> W
    W[SINTAS<br/>Laravel + Livewire] --> D[(MariaDB / MySQL)]
    W --> F[Penyimpanan berkas]
    C[Cron] --> W
    D --> Q[Pekerja antrean]
    Q --> S[Server SMTP]
    Q --> F
```

## Lapisan kode

```mermaid
flowchart TD
    L[Livewire dan Controller<br/>input dan tampilan] --> AC[Actions<br/>satu kelas per perubahan data]
    L --> SV[Services<br/>aturan dan pembacaan bersama]
    AC --> PO[Policies<br/>izin per peran]
    AC --> SV
    AC --> MO[Models]
    SV --> MO
    AC --> NO[Notifications]
```

- **Livewire dan Controller** menerima input dan menampilkan hasil. Aturan bisnis tidak ditulis di sini.
- **Actions** menangani setiap perubahan data: memeriksa izin, memvalidasi, menulis dalam transaksi, mencatat riwayat, lalu mengirim notifikasi.
- **Services** memuat aturan yang dipakai beberapa tempat, seperti `Penomoran`, `PenandaSpt`, `KesesuaianPkpt`, dan `RekapTriwulan`.

Dengan susunan ini, aturan tetap berlaku dari mana pun action dipanggil: layar, impor, atau tes.

## Contoh alur: menerbitkan nomor

```mermaid
sequenceDiagram
    actor BU as Bagian Umum
    participant L as Livewire Pengajuan
    participant T as TerimaPengajuan
    participant N as Penomoran
    participant DB as Basis data
    BU->>L: Terbitkan Nomor
    L->>T: handle(user, spt)
    T->>T: periksa izin
    T->>DB: mulai transaksi, kunci SPT
    T->>N: ambil(irban, tanggal, klasifikasi, kode arsip)
    N->>DB: kunci baris nomor_counter
    N-->>T: nomor berikutnya
    T->>DB: simpan nomor, status, dan riwayat
    T->>DB: commit
    T-->>L: SPT bernomor
    L-->>BU: nomor tampil
    Note over T: setelah commit, notifikasi dikirim ke Irban
```

## Keputusan utama

### Nomor diambil dari baris penghitung yang dikunci

Dua petugas dapat menerima pengajuan pada saat yang sama. Cara `MAX(nomor_urut) + 1` dapat memberi keduanya nomor yang sama. Karena itu, `Penomoran::ambil()` mengunci satu baris `nomor_counter` di dalam transaksi. `PenomoranKonkurensiTest` mengujinya dengan 20 proses bersamaan.

*Konsekuensi:* setiap penerbitan nomor pada urutan yang sama harus bergantian, dan `ambil()` harus dipanggil di dalam transaksi.

### Status dihitung, tidak disimpan

Status setelah nomor terbit bergantung pada tanggal hari ini. Bila disimpan, status akan salah setiap kali cron gagal berjalan. Kode menyimpan keputusan dan tanggalnya, lalu menghitung statusnya saat dibaca.

*Konsekuensi:* aturan ditulis dua kali, yaitu `Spt::status()` untuk satu data dan `Spt::scopeBerstatus()` untuk kueri. Keduanya harus diubah bersama.

### PKPT yang disahkan tidak diubah langsung

PKPT ditetapkan dengan SK Bupati, sehingga perubahannya melewati paket yang disetujui Pimpinan. Jadwal semula tetap tersimpan. Perubahan Penugasan dipisahkan karena hanya mencatat penyimpangan pelaksanaan, tanpa mengubah rencana resmi.

*Konsekuensi:* item PKPT yang dihapus tetap ada di basis data. Kueri untuk item aktif harus memakai scope `aktif()`.

### Akun Irban dipakai bersama

Satu unit memakai satu akun, sehingga akun saja tidak menunjukkan siapa yang bekerja. **Diinput oleh** mencatat pegawainya pada data, riwayat, dan log.

*Konsekuensi:* pencatatan ini bergantung pada kejujuran pemilihnya. SINTAS tidak membuktikan bahwa pegawai tersebut yang memakai akun.

### Halaman publik memiliki kueri sendiri

Halaman publik membaca data SPT lewat `App\Services\Publik`, yang memilih kolom satu per satu dan mengembalikan array. Kolom baru pada model SPT tidak ikut terbuka ke publik. `PrivasiPublikTest` menjaganya.

*Konsekuensi:* data publik baru harus ditambahkan secara sengaja di layanan itu.

### Cache publik memakai nomor versi

`CachePublik` memasukkan nomor versi ke dalam kunci cache. Saat data berubah, versinya naik dan semua entri lama tidak dipakai lagi. Kode tidak perlu mendaftar kunci yang harus dihapus.

*Konsekuensi:* entri lama menumpuk sampai dipangkas penjadwal setiap hari.

### Ekspor besar dikerjakan di antrean

PDF besar membutuhkan memori dan waktu melebihi batas permintaan web. Ekspor kecil langsung diunduh, sedangkan sisanya dikerjakan `BuatEkspor`.

*Konsekuensi:* pekerja antrean harus selalu berjalan. Bila mati, ekspor besar tetap berstatus `menunggu` dan email tidak terkirim.

## Keamanan

- Peran diperiksa di rute (`role:`), lalu izin atas data diperiksa lagi di policy.
- Dokumen berada di disk privat dan diunduh lewat rute yang memeriksa izin.
- Mengganti atau mengatur ulang kata sandi mengakhiri sesi di perangkat lain.
- `HeaderKeamanan` menambahkan header keamanan dasar. Content Security Policy belum diterapkan karena Alpine dan Livewire perlu diperiksa lebih dulu.
- Perubahan data penting masuk ke log aktivitas, dan perintah pembersihannya dinonaktifkan.
