# Lab PBO — Design Pattern Dasar (Factory & Strategy)

- **Nama:** Muhammad Fitriannur Akbar
- **NIM:** 24.24.031635
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa, Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Analisis Singkat (Pertemuan 14)
- **Masalah 1 (Pembuatan objek notifikasi):** Instansiasi `EmailNotifikasi` / `WhatsAppNotifikasi` tersebar di kode pemanggil.
  - **Pattern:** Factory Method (`NotifikasiFactory::buat()`).
  - **Alasan & Dampak:** Memusatkan pembuatan objek dan melempar `InvalidArgumentException` untuk jenis tidak dikenal; menambah kanal baru tidak mengubah logika pemanggil.
- **Masalah 2 (Perhitungan nilai akhir):** Aturan rata-rata dan berbobot berpotensi bercabang di satu kelas.
  - **Pattern:** Strategy (`StrategiNilai`, `RataRata`, `Berbobot`, `Rekap`).
  - **Alasan & Dampak:** Algoritma perhitungan dapat diganti saat runtime tanpa mengubah kelas `Rekap`.
