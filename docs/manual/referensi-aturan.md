# Referensi aturan bisnis

Halaman ini memuat aturan yang diterapkan kode. Semua perhitungan tanggal memakai zona waktu Asia/Jakarta.

## Status SPT

Kolom `status_pengajuan` menyimpan keputusan. Status setelah nomor terbit dihitung saat data dibaca oleh `Spt::status()`.

| Status | Kondisi |
|---|---|
| Draf | Disimpan, belum dikirim |
| Menunggu Nomor | Dikirim, belum diputuskan |
| Perlu Revisi | Dikembalikan Bagian Umum |
| Ditolak | Ditolak Bagian Umum |
| Siap Dilaksanakan | Nomor terbit, hari ini sebelum tanggal mulai |
| Pelaksanaan | Hari ini di antara tanggal mulai dan selesai, termasuk kedua tanggal itu |
| Penyusunan Laporan | Hari ini setelah tanggal selesai, belum ditandai Selesai |
| Selesai | Ditandai Selesai oleh Irban |
| Dibatalkan | Nomor sudah terbit, lalu dibatalkan |

Siap Dilaksanakan, Pelaksanaan, dan Penyusunan Laporan disebut **On Process** pada dasbor.

## Penanda

| Penanda | Kondisi |
|---|---|
| Non-PKPT | SPT selain draf yang tidak terhubung ke item PKPT |
| Tidak Sesuai PKPT | SPT bernomor yang tanggalnya tidak seluruhnya di dalam jadwal item, atau itemnya memiliki Perubahan Penugasan yang disetujui |
| Terlambat | Penyusunan Laporan berlangsung lebih dari batas hari (bawaan 14) sejak tanggal selesai |
| SPT Final Belum Diupload | Nomor terbit, tanggal mulai sudah lewat, dan berkas final belum ada. Tidak berlaku untuk SPT impor |

Satu SPT dapat memiliki beberapa penanda.

## Penomoran

- Format bawaan: `{kode_arsip}/{nomor_urut}/{kode_irban}/SPT/{tahun}`, contohnya `700/751/INSPEKTORAT-I/SPT/2026`.
- Tahun mengikuti tanggal keputusan Bagian Umum.
- Bawaannya, satu urutan dipakai semua irban dan dimulai lagi setiap tahun. Cakupan per irban tersedia di pengaturan, dengan syarat format memuat `{kode_irban}`.
- Kode arsip tidak membuat urutan terpisah. Setelah `700/10/…`, nomor berikutnya dapat berupa `800/11/…`.
- Nomor yang dibatalkan tidak dipakai ulang.
- Bila cakupan atau pengaturan ulang tahunan diganti di tengah tahun, urutan baru melanjutkan dari nomor tertinggi tahun itu.
- Nomor lengkap yang sudah ada dilewati.

## Klasifikasi

Lima klasifikasi bawaan. Admin dapat mengubah aturannya dan menambah klasifikasi lain.

| Klasifikasi | Wajib item PKPT | Syarat Selesai | Tampil di publik |
|---|---|---|---|
| REGULER | Ya | Cover LHP, nomor LHP, dan tanggal LHP | Ya |
| KHUSUS | Tidak | Cover LHP, nomor LHP, dan tanggal LHP | Tidak |
| DIKLAT | Tidak | Konfirmasi tanpa dokumen | Tidak |
| LUAR DAERAH | Tidak | Laporan perjalanan opsional | Tidak |
| LAIN-LAIN | Tidak | Dokumen opsional | Tidak |

Untuk semua klasifikasi, SPT hanya dapat ditandai Selesai mulai tanggal pelaksanaan. SPT Tidak Sesuai PKPT harus sudah memiliki kendala. Tanggal LHP tidak boleh sebelum tanggal mulai atau di masa depan.

## Hak atas SPT

| Tindakan | Peran | Kondisi |
|---|---|---|
| Melihat | Irban | SPT miliknya, semua status |
| Melihat | Bagian Umum, Pimpinan, Admin | Semua selain draf |
| Mengubah isian | Irban pemilik | Draf atau Perlu Revisi |
| Memutuskan pengajuan | Bagian Umum | Menunggu Nomor |
| Mengubah tanggal, mengunggah final, mengisi kendala, menandai Selesai | Irban pemilik | Nomor terbit, belum Selesai |
| Mengisi Realisasi Dana | Irban pemilik | Penyusunan Laporan atau Selesai |
| Mengubah Nomor SPPD | Bagian Umum | Menunggu Nomor atau nomor terbit |
| Membatalkan | Bagian Umum, Irban pemilik | Nomor terbit, belum Selesai |
| Memulai komentar, menutup permintaan | Pimpinan | SPT selain draf |
| Membalas komentar | Pimpinan, Bagian Umum, Irban pemilik | SPT yang dapat dilihat |

## Rekap

### Triwulan

Triwulan SPT ditentukan oleh tanggal selesai. Admin dapat menggantinya menjadi tanggal mulai atau tanggal LHP. Bila tanggal LHP dipilih tetapi kosong, tanggal selesai yang dipakai.

### Rencana pada rekap

Rencana adalah jumlah target SPT dari item PKPT. Item tanpa target dihitung satu.

| Filter aktif | Kolom Rencana |
|---|---|
| Tanpa klasifikasi dan kode arsip | Tampil |
| Jenis Penugasan | Tampil, hanya item jenis itu |
| Kode Arsip | `–` |
| Klasifikasi yang tidak wajib item PKPT | `–` |
| Klasifikasi wajib item, saat ada lebih dari satu klasifikasi seperti itu | Tampil penuh dengan catatan |

## Halaman publik

SPT dihitung sebagai realisasi publik bila semua syarat ini terpenuhi: klasifikasinya diatur tampil di publik, statusnya Selesai, dan itemnya berada pada PKPT yang sudah disahkan.

Nama pegawai, NIP, kendala, komentar, dokumen, dan realisasi dana tidak pernah ditampilkan. Nomor SPT dan nama objek disembunyikan secara bawaan, tetapi Admin dapat menampilkannya di halaman Realisasi.

## Notifikasi

Kecuali disebutkan lain, notifikasi masuk ke lonceng dan email.

| Kejadian | Penerima |
|---|---|
| Pengajuan baru | Bagian Umum |
| Pengajuan diterima, perlu revisi, atau ditolak | Irban |
| Nomor dibatalkan Bagian Umum | Irban dan Pimpinan |
| Penugasan dibatalkan Irban | Bagian Umum dan Pimpinan |
| Tanggal realisasi diubah (lonceng saja) | Bagian Umum dan Pimpinan |
| Komentar | Irban pemilik dan penulis lain di utas |
| Balasan permintaan penjelasan | Pimpinan peminta |
| Perubahan PKPT diajukan | Pimpinan |
| Perubahan PKPT diputuskan | Admin pembuat. Bila disetujui, juga Pimpinan lain dan Irban terdampak |
| Perubahan Penugasan diajukan | Pimpinan |
| Perubahan Penugasan diputuskan | Irban pengaju |
| SPT Terlambat (sekali per SPT) | Irban |
| SPT final belum diunggah 3 hari setelah tanggal mulai (sekali per SPT) | Irban |
| Perubahan PKPT menunggu keputusan (harian) | Pimpinan |
| SK perubahan belum lengkap (harian, dapat dimatikan) | Admin |
| Nomor yang terbit kemarin (harian, lonceng saja) | Pimpinan |
| Ringkasan mingguan (Senin) | Pimpinan |
| Ekspor siap atau gagal | Peminta |

Email untuk Irban dikirim ke email notifikasi unit dan tembusannya. Bila email unit kosong, email akun yang dipakai. Untuk sebagian notifikasi, pegawai pada **Diinput oleh** juga menerima email bila alamatnya terdaftar.

## Batas

| Hal | Batas |
|---|---|
| Percobaan masuk | 5 kali gagal per nama pengguna dan IP, lalu tunggu hingga 60 detik |
| Halaman publik | 120 permintaan per menit per IP |
| Ekspor | 10 permintaan per menit per pengguna |
| Ekspor langsung | 200 baris PDF atau 1.000 baris Excel. Selebihnya lewat antrean |
| Umur berkas ekspor di antrean | 7 hari |
| Kata sandi | Minimal 8 karakter, dengan huruf besar, huruf kecil, dan angka |
| Lampiran draf | PDF, 5 MB |
| Dokumen lain | PDF, bawaan 10 MB, paling besar 12 MB |
| Impor | `.xlsx`, 2.000 baris |
