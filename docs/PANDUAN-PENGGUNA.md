# Panduan Pengguna SIMPROKER

Sistem Monitoring Progres Kerja — panduan penggunaan untuk seluruh role.

---

## 1. Masuk ke Sistem

1. Buka URL aplikasi (mis. `https://simproker.perusahaan.co.id`).
2. Masukkan **username atau email** + **password**.
3. Centang *Ingat saya* agar tetap masuk di perangkat tersebut.
4. Lupa password? Klik **Lupa password?** → masukkan email → tautan reset dikirim ke email Anda.

> Jika akun tidak aktif / ditolak, hubungi Super Admin.
> Setelah 10x gagal login, akun diblokir sementara 1 menit (proteksi sistem).

---

## 2. Super Admin

Pemilik akses penuh sistem.

### 2.1 Mengelola User
**Menu: Master Data → User**

1. Klik **+ Tambah User**.
2. Isi nama, username (unik), email, No. HP, divisi, jabatan, dan **role**:
   - `super_admin` — akses penuh
   - `admin` — supervisor, mengelola pekerjaan & verifikasi
   - `pic` — pelaksana lapangan
   - `viewer` — management, hanya melihat
3. Set password awal (user dapat menggantinya sendiri di menu Profil).
4. User nonaktif tidak bisa login. Klik ikon ✏️ untuk edit / matikan status.

### 2.2 Master Data Lain
- **Divisi** — kode, nama, penanggung jawab.
- **Wilayah** — provinsi & kota/kabupaten.
- **Jenis Pekerjaan** — Maintenance, Instalasi, Survey, dll.
- Master yang tidak dipakai sebaiknya di-nonaktifkan (bukan dihapus) agar riwayat data tetap utuh.

### 2.3 Activity Log
**Menu: Activity Log** — seluruh jejak aktivitas (siapa, kapan, apa) untuk audit. Dapat difilter per user/tipe/tanggal.

---

## 3. Admin / Supervisor

### 3.1 Membuat Pekerjaan Manual
**Menu: Pekerjaan → Buat Pekerjaan**

1. Isi **Judul** & deskripsi.
2. Pilih **jenis pekerjaan**, **divisi**, prioritas (Low/Normal/High/Urgent), wilayah & lokasi (alamat).
3. **Titik koordinat**: klik lokasi pada peta atau tombol *Gunakan lokasi saya*.
4. Isi target mulai & target selesai.
5. (Opsional) Pilih **PIC** langsung → pekerjaan otomatis berstatus *Ditugaskan* dan PIC menerima notifikasi. Jika dikosongkan → status *Menunggu Penugasan*.
6. Simpan. Nomor pekerjaan dibuat otomatis (`SPK-2026-000123`).

### 3.2 Menugaskan PIC
1. Buka detail pekerjaan → panel **Assign PIC**.
2. Pilih PIC → **Tugaskan**. PIC mendapat notifikasi *“Anda mendapatkan pekerjaan baru”*.

### 3.3 Verifikasi Pekerjaan
**Menu: Pekerjaan → Menunggu Verifikasi** (atau notifikasi)

1. Periksa: riwayat progress, foto sebelum/sesudah, titik GPS check-in/out, catatan, kendala.
2. Putuskan:
   - **Setujui** → status **Selesai**, PIC mendapat notifikasi.
   - **Tolak** → **alasan wajib diisi** → pekerjaan kembali ke PIC (status *Ditolak*), PIC dapat mengulang progress (rework).

### 3.4 Monitoring
- **Peta GPS** — sebaran seluruh pekerjaan pada peta, warna marker = status. Klik marker untuk detail.
- **Overdue** — pekerjaan melewati target; filter per PIC/divisi.
- **Performa** — ranking PIC (penyelesaian, ketepatan waktu, rata-rata progress).

### 3.5 Laporan & Export
**Menu: Laporan**

1. Pilih rentang tanggal, divisi, PIC, atau status.
2. Klik **Export Excel** (rekap .xlsx) atau **Export PDF** (laporan siap cetak).
3. Export per pekerjaan: buka detail pekerjaan → tombol **PDF**.

---

## 4. PIC / Pelaksana

### 4.1 Melihat Pekerjaan Saya
**Menu: Pekerjaan Saya** — hanya pekerjaan Anda. Tab status: Aktif / Menunggu Verifikasi / Overdue.

### 4.2 Alur Pengerjaan di Lapangan (mobile-friendly)

1. **Buka detail pekerjaan** (melalui notifikasi atau daftar).
2. **Check-In** — tombol *Ambil Lokasi GPS* lalu **Check-In**. Sistem mencatat koordinat + waktu (butuh izin lokasi di browser/HP).
3. **Mulai Pekerjaan** — status berubah *Dalam Proses*.
4. **Update Progress** berkala:
   - Geser/pilih persentase (0–100, tidak bisa mundur kecuali rework).
   - Tulis catatan singkat (mis. “instalasi kabel selesai”).
   - Ambil/aktifkan GPS → koordinat tersimpan otomatis per update.
   - (Opsional) lampirkan foto.
5. **Upload Bukti** — kategori foto: `BEFORE` / `PROGRESS` / `AFTER`, atau dokumen (PDF/DOC/XLS/ZIP, maks 10MB).
6. Jika ada hambatan → **Laporkan Kendala**: pilih jenis (Material/Teknis/Perizinan/Cuaca/Vendor/Lainnya), deskripsi, estimasi penyelesaian. Supervisor otomatis menerima notifikasi.
7. Progress **100%** + foto AFTER terupload → **Submit Verifikasi**.
8. **Check-Out** saat meninggalkan lokasi.
9. Jika **Ditolak**: baca alasan di notifikasi/catatan → perbaiki → update progress ulang → submit kembali.

### 4.3 Catatan
- Tab **Catatan** pada detail pekerjaan untuk komunikasi dengan supervisor. Centang *internal* bila hanya untuk tim internal (PIC lain tak melihatnya).

---

## 5. Viewer / Management

- **Dashboard Executive**: total pekerjaan, selesai, berjalan, overdue, *completion rate*, performa PIC, peta sebaran.
- Dapat membuka semua pekerjaan (read-only), peta, laporan, dan export.
- Tidak dapat mengubah data apa pun.

---

## 6. Integrasi Google Form (Admin)

### 6.1 Persiapan Google Form
1. Hubungkan Form ke Google Sheets (tab *Responses → Link to Sheets*).
2. Di Sheets: **File → Bagikan → Publikasikan ke web → pilih CSV**.

### 6.2 Sinkronisasi Manual (CSV)
1. **Menu: Integrasi → Google Form**.
2. Tempel URL CSV → **Simpan**.
3. Klik **Sinkronkan Sekarang**. Ringkasan: N baru / N update / N duplikat / N gagal.
4. Duplikat otomatis dilewati (aman di-sync berkala).

### 6.3 Webhook Otomatis (opsional)
Generate **Webhook Token** di halaman yang sama, lalu dari Google Apps Script (trigger *onFormSubmit*):

```js
function onFormSubmit(e) {
  var data = {
    judul: e.values[1], deskripsi: e.values[2],
    jenis_pekerjaan: e.values[3], divisi: e.values[4],
    latitude: e.values[5], longitude: e.values[6]
  };
  UrlFetchApp.fetch('https://domain-anda/webhooks/google-form?token=TOKEN_ANDA', {
    method: 'post', contentType: 'application/json',
    payload: JSON.stringify({ data: data })
  });
}
```

### 6.4 Kolom yang Dikenali
`judul`*, `deskripsi`, `jenis_pekerjaan`, `divisi`, `wilayah/kota`, `nama_lokasi`, `latitude`, `longitude`, `prioritas` (low/normal/high/urgent), `tanggal_mulai`, `target_selesai`, `pic_email/email_pic` (auto-assign bila email cocok dengan user). *Judul wajib.

Hasil sync selalu tercatat di **Sync History**; baris bermasalah muncul dengan status *failed* beserta alasannya.

---

## 7. Notifikasi

- Ikon 🔔 di navbar menampilkan jumlah belum dibaca.
- Notifikasi penting: pekerjaan baru ditugaskan, submit verifikasi, hasil verifikasi (disetujui/ditolak), kendala baru, peringatan overdue (harian).

---

## 8. Pertanyaan Umum

| Masalah | Solusi |
|---|---|
| GPS tidak terbaca | Izinkan akses lokasi pada browser; pastikan HTTPS aktif (persyaratan browser untuk GPS). |
| Progress tidak bisa diubah | Progress tidak bisa mundur; pastikan pekerjaan tidak sedang *Menunggu Verifikasi*. |
| Tidak bisa login | Cek status aktif dengan admin; tunggu 1 menit bila terkunci rate-limit. |
| File gagal diupload | Format harus jpg/png/webp/gif/pdf/doc/docx/xls/xlsx/zip, maksimal 10MB. |
| Data Google Form tidak masuk | Pastikan sheet dipublish sebagai CSV publik; cek Sync Error untuk baris gagal. |
