# Panduan Pimpinan

Akun Pimpinan dapat melihat semua SPT yang sudah diajukan, tetapi tidak dapat mengubah datanya.

## Memantau SPT

Buka **Monitoring SPT** dan pilih tampilan:

- **Per PKPT** mengelompokkan SPT menurut item PKPT. SPT tanpa item berada di kelompok di luar PKPT.
- **Per SPT** menampilkan daftar biasa yang dapat diurutkan menurut tenggat terdekat atau nomor terbaru.

Gunakan filter Penanda untuk mencari SPT Terlambat atau Tidak Sesuai PKPT. Arti tiap penanda ada di [referensi aturan](referensi-aturan.md#penanda).

## Meminta penjelasan

1. Buka SPT, lalu tulis komentar.
2. Aktifkan **Tandai sebagai Minta Penjelasan** bila Irban harus menjawab.
3. Tekan **Kirim komentar**.
4. Setelah Irban membalas, tekan **Tutup permintaan**.

Permintaan tidak dapat ditutup sebelum Irban membalas. Pimpinan mana pun dapat menutupnya.

## Memutuskan Perubahan PKPT

Perubahan PKPT adalah paket resmi dari Admin yang mengubah jadwal PKPT.

1. Buka **Perubahan PKPT** dan pilih paket.
2. Periksa daftar operasi dan dampaknya terhadap SPT.
3. Tekan **Setujui**, atau **Tolak** dengan alasan.

Bila disetujui, semua operasi langsung diterapkan, meskipun SK belum dilampirkan. Admin diingatkan setiap hari sampai SK lengkap, kecuali pengingatnya dimatikan.

## Memutuskan Perubahan Penugasan

Perubahan Penugasan diajukan Irban untuk satu item PKPT. Buka menunya, lalu pilih **Setujui** atau **Tolak**. Catatan wajib diisi bila menolak.

Persetujuan tidak mengubah jadwal PKPT. Semua SPT bernomor pada item itu akan ditandai Tidak Sesuai PKPT.

| | Perubahan PKPT | Perubahan Penugasan |
|---|---|---|
| Diajukan oleh | Admin | Irban |
| Cakupan | Satu atau lebih item | Satu item |
| Jadwal PKPT | Berubah | Tetap |
| SK | Dilampirkan setelah disetujui | Tidak ada |
| Kesesuaian SPT | Dihitung ulang dengan jadwal baru | Selalu Tidak Sesuai PKPT |

## Mengunduh rekap

1. Buka **Rekap Triwulanan** dan atur tahun, triwulan, dan irban. Klasifikasi, Kode Arsip, dan Jenis Penugasan ada di **Filter lainnya**.
2. Pilih Excel atau PDF, lalu centang bagian yang diperlukan.

Pada filter tertentu, kolom Rencana menampilkan `–` karena item PKPT tidak memiliki kode arsip atau klasifikasi. Lihat [aturan Rencana](referensi-aturan.md#rencana-pada-rekap).

## Menelusuri perubahan data

Buka **Log Aktivitas** untuk melihat siapa mengubah apa, kapan, dari alamat IP mana, dan siapa penginputnya.
