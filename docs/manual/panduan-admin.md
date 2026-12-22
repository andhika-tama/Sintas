# Panduan Admin

## Menyiapkan sistem pertama kali

Kerjakan berurutan, karena setiap langkah memakai data dari langkah sebelumnya.

1. Buat akun Admin di server: `php artisan sintas:buat-admin {username} --email={alamat}`. Kata sandi diminta tanpa ditampilkan.
2. Periksa **Pengaturan Sistem**, terutama format nomor, cakupan nomor urut, dan pengaturan ulang tahunan.
3. Isi **Master Data**: Pegawai, Irban, Komposisi Irban Tahunan, Tim, Objek Pemeriksaan, Wilayah Irban, Jenis Penugasan, Kode Arsip, serta Klasifikasi & Aturan.
4. Buat akun di **Pengguna**.
5. Buat dan sahkan PKPT.
6. Minta Bagian Umum [mengatur nomor awal](panduan-bagian-umum.md#mengatur-nomor-awal) sebelum nomor pertama terbit.

## Memulai tahun baru

1. Isi **Komposisi Irban Tahunan** untuk tahun itu. Tanpa komposisi, akun Irban tidak dapat memilih **Diinput oleh**, sehingga tidak dapat menyimpan SPT.
2. Isi **Tim** dan **Wilayah Irban**.
3. Buat PKPT tahun itu.
4. Bila susunan anggota berubah, buka **Pengguna**, lalu tekan **Wajibkan semua akun Irban mengganti kata sandi**.

## Mengelola akun

- **Menambah:** tekan **Tambah pengguna**. Pengguna wajib mengganti kata sandi sementara saat pertama masuk.
- **Mengatur ulang kata sandi:** pilih **Atur ulang kata sandi** pada akun. Semua sesi akun itu berakhir.

Buat satu akun bersama untuk tiap irban dan satu akun per orang untuk Pimpinan. Anda tidak dapat mengubah peran akun sendiri, dan harus selalu ada setidaknya satu Admin.

## Membuat dan mengesahkan PKPT

1. Buka **PKPT**, tekan **Tambah PKPT**, lalu isi tahun.
2. Tambahkan item satu per satu atau impor dari Excel. Tanggal item harus berada di tahun PKPT.
3. Lengkapi nomor dan tanggal SK Bupati.
4. Periksa item bertanda **Target kosong**. Item tanpa target dihitung satu SPT pada rekap.
5. Tekan **Sahkan PKPT**.

> [!IMPORTANT]
> Pengesahan tidak dapat dibatalkan. Setelah disahkan, item hanya dapat berubah lewat Perubahan PKPT.

## Mengubah PKPT yang sudah disahkan

1. Buka detail PKPT, pilih tab **Perubahan**, lalu buat perubahan beserta jenis dan alasannya.
2. Tambahkan operasi dengan **Tambah item**, **Ubah item**, atau **Hapus item**.
3. Tekan **Ajukan ke Pimpinan**.
4. Setelah disetujui, lengkapi nomor, tanggal, dan berkas SK, lalu tekan **Simpan SK**.

Batasannya:

- Satu PKPT hanya boleh memiliki satu paket yang belum disetujui.
- Item yang sudah dipakai SPT tidak dapat dihapus, dan irban serta jenis penugasannya tidak dapat diubah.
- Paket yang ditolak dapat diperbaiki dan diajukan lagi, atau dibuang.

## Mengubah klasifikasi

Buka **Klasifikasi & Aturan** untuk mengatur kewajiban item PKPT, syarat Selesai, dan tampil di publik. Kode klasifikasi tidak dapat diubah setelah dibuat. Klasifikasi yang sudah dipakai tidak dapat dihapus, jadi nonaktifkan saja.

## Mengimpor data

Unduh templat dari halaman impor, isi, lalu unggah kembali. SINTAS menampilkan pratinjau dan galat per baris sebelum menyimpan.

| Data | Lokasi | Kunci pencocokan |
|---|---|---|
| Pegawai | Master Data › Pegawai | NIP. Pegawai yang sudah terdaftar diperbarui |
| Item PKPT | Detail PKPT | Nama irban dan jenis penugasan |
| SPT lama | Impor Excel | Nama irban, klasifikasi, jenis, dan objek, serta NIP personel |

Hal yang perlu diperhatikan:

- Berkas harus `.xlsx`, dengan paling banyak 2.000 baris data. Untuk SPT, ukurannya paling besar 5 MB.
- Format kolom nomor SPT dan NIP sebagai **teks**. NIP yang tersimpan sebagai angka ditolak.
- Tulis tanggal sebagai `dd/mm/yyyy`. Pisahkan beberapa objek atau NIP anggota dengan titik koma.
- SPT lama tetap memakai nomor aslinya, dan impornya tidak mengirim notifikasi.
- Bila muncul peringatan bahwa nomor melebihi register, minta Bagian Umum mengatur nomor awal sebelum menerbitkan nomor baru.

## Mengatur halaman publik

- **Slide Beranda**, **Kontak & Footer**, dan **Latar Halaman Masuk** mengatur isi tampilan.
- **Pengaturan Sistem** memiliki opsi **Tampilkan nomor SPT** dan **Tampilkan nama objek** untuk halaman Realisasi. Keduanya mati secara bawaan.

> [!CAUTION]
> Mengaktifkan kedua opsi itu membuat nomor SPT dan nama objek terbuka bagi siapa pun di internet. Pastikan ada persetujuan instansi sebelum mengaktifkannya.
