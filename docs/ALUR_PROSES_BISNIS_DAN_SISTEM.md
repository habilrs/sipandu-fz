# ALUR PROSES BISNIS & ARSITEKTUR SISTEM INFORMASI PERIZINAN (SIPANDU)
## Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu (DPMPTSP) Kabupaten Solok Selatan

Dokumen ini mendokumentasikan proses bisnis (probis) resmi, alur klasifikasi permohonan dinamis, struktur basis data, serta spesifikasi peran pengguna pada aplikasi **SIPANDU DPMPTSP Kabupaten Solok Selatan**.

---

## 1. ALUR WORKFLOW OTOMATIS (DETERMINED BY JENIS IZIN)

Penentuan alur perizinan diatur secara dinamis per **Jenis Izin** menggunakan dua flag boolean:
- `butuh_rekomendasi` (Ya / Tidak)
- `butuh_survey` (Ya / Tidak)

### 1. TANPA REKOMENDASI DAN TANPA SURVEY
- **Pengaturan Jenis Izin:**
  - `butuh_rekomendasi = Tidak (false)`
  - `butuh_survey = Tidak (false)`
- **Contoh Izin:** Izin Operasional Tertentu, Izin Usaha Mikro Standar.
- **Alur Kerja:**
  ```
  Pengajuan Pemohon
  ↓
  Verifikasi Administrasi (Petugas DPMPTSP)
  ↓
  Approval (Kepala Bidang)
  ↓
  Generate Surat Izin & TTE Barcode (Kepala Dinas)
  ↓
  Izin Terbit
  ```

---

### 2. DENGAN REKOMENDASI TANPA SURVEY
- **Pengaturan Jenis Izin:**
  - `butuh_rekomendasi = Ya (true)`
  - `butuh_survey = Tidak (false)`
- **Contoh Izin:** Izin Reklame, Izin Praktik Tenaga Kesehatan.
- **Alur Kerja:**
  ```
  Pengajuan Pemohon
  ↓
  Verifikasi Administrasi (Petugas DPMPTSP)
  ↓
  Rekomendasi Teknis OPD (Kajian Dokumen Teknis oleh Dinas Terkait)
  ↓
  Approval (Kepala Bidang)
  ↓
  Generate Surat Izin & TTE Barcode (Kepala Dinas)
  ↓
  Izin Terbit
  ```

---

### 3. DENGAN REKOMENDASI DAN SURVEY
- **Pengaturan Jenis Izin:**
  - `butuh_rekomendasi = Ya (true)`
  - `butuh_survey = Ya (true)`
- **Contoh Izin:** Persetujuan Bangunan Gedung (PBG), Izin Lingkungan Tertentu, Izin Trayek.
- **Alur Kerja:**
  ```
  Pengajuan Pemohon
  ↓
  Verifikasi Administrasi (Petugas DPMPTSP)
  ↓
  Survey Lapangan (Pemeriksaan Fisik Lokasi oleh Tim Teknis)
  ↓
  Upload Berita Acara Pemeriksaan (BAP)
  ↓
  Rekomendasi Teknis OPD Terbit
  ↓
  Approval (Kepala Bidang)
  ↓
  Generate Surat Izin & TTE Barcode (Kepala Dinas)
  ↓
  Izin Terbit
  ```

---

## 2. PROSES BISNIS (PROBIS) DARI DOKUMEN RESMI (PDF)

### 1. Permohonan (Registrasi & Pengajuan Permohonan)
- **Registrasi:**
  - Pemohon membuka portal layanan perizinan online.
  - Memasukkan data diri (Nama, NIK, Alamat), email aktif, dan nomor telepon seluler.
- **Pengajuan Permohonan:**
  - Login ke aplikasi, pilih menu pengajuan permohonan.
  - Pilih Jenis Perizinan yang ingin diajukan.
  - Isi data usaha dan lokasi izin (beserta titik koordinat GPS).
  - Unggah dokumen persyaratan administrasi & teknis sesuai ketentuan.
  - Simpan permohonan dengan mencentang pernyataan konfirmasi (*submit*).

### 2. Verifikasi Administrasi
- Petugas DPMPTSP memeriksa kelengkapan & keabsahan berkas pemohon.
- Jika belum lengkap/tidak valid: Dikembalikan ke pemohon (*Perlu Revisi Dokumen*) disertai catatan perbaikan.
- Jika lengkap: Lanjut ke tahapan berikutnya sesuai konfigurasi jenis izin (Survey Lapangan, Rekomendasi Teknis, atau langsung Validasi Pimpinan).

### 3. Proses Izin & Pertimbangan Teknis
- Petugas melakukan entri data perizinan.
- Jika butuh survey: Sistem mendisposisikan tugas ke OPD Teknis untuk pelaksanaan survei lapangan dan unggah BAP.
- Jika butuh rekomendasi: OPD Teknis menerbitkan surat rekomendasi teknis (Disetujui / Ditolak / Perlu Perbaikan).
- Validasi Pimpinan (Kepala Bidang) memberikan persetujuan akhir (*approval*).

### 4. Tahap Penerbitan Dokumen
- Kepala Dinas melakukan Tanda Tangan Elektronik (**TTE**) berbasis QR Code / barcode resmi.
- Sistem menerbitkan **Nomor Izin Otomatis**, tanggal terbit, dan masa berlaku.
- Pemohon menerima notifikasi email & dasbor, serta dapat mengunduh dokumen SK Izin format PDF ber-barcode secara mandiri.

---

## 3. ROLE DAN HAK AKSES PENGGUNA

1. **Super Admin**: Akses penuh ke seluruh konfigurasi sistem, database, manajemen user, role, dan backup.
2. **Admin**: Pengelolaan master data (Sektor, OPD, Jenis Izin, Syarat Dokumen, Template Surat, Pengaturan Sistem).
3. **Petugas (DPMPTSP)**: Front Office & Back Office, verifikasi berkas administrasi pemohon, entri data izin, disposisi ke OPD Teknis.
4. **OPD (Organisasi Perangkat Daerah Teknis)**: Menerima disposisi perizinan teknis, melaksanakan dan menginput hasil survei lapangan (BAP), menerbitkan surat rekomendasi teknis.
5. **Kepala Bidang (Kabid DPMPTSP)**: Memvalidasi draf izin dan memberikan persetujuan akhir (*approval*).
6. **Kepala Dinas (Kadis DPMPTSP)**: Melakukan pengesahan akhir dan Tanda Tangan Elektronik (TTE) ber-barcode untuk penerbitan izin.
7. **Pemohon (Pelaku Usaha / Masyarakat)**: Registrasi akun, mengajukan izin, upload dokumen persyaratan, tracking status izin secara real-time, revisi berkas jika dikembalikan, download sertifikat/dokumen izin ber-barcode TTE.

---

## 4. TOTAL 14 TABEL BASIS DATA (DATABASE SCHEMA TERBARU)

1. **`users`**: id, role_id, opd_id, name, email, phone, password, nik, alamat, foto, is_active, created_at, updated_at.
2. **`roles`**: id, name (Super Admin, Admin, Petugas, OPD, Kepala Bidang, Kepala Dinas, Pemohon), created_at, updated_at.
3. **`opds`**: id, nama, alamat, telepon, email, created_at, updated_at.
4. **`sektor`**: id, nama, slug, keterangan, created_at, updated_at.
5. **`jenis_izin`**: id, sektor_id, opd_id, nama, slug, keterangan, masa_berlaku, estimasi_waktu, biaya, **butuh_rekomendasi** (boolean), **butuh_survey** (boolean), is_active, created_at, updated_at.
6. **`syarat_dokumen`**: id, jenis_izin_id, nama, keterangan, is_required, urutan, created_at, updated_at.
7. **`permohonan`**: id, user_id, jenis_izin_id, no_registrasi, slug, nama_usaha, alamat_usaha, latitude_usaha, longitude_usaha, lokasi_izin, latitude_izin, longitude_izin, status, catatan, tanggal_pengajuan, tanggal_verifikasi, tanggal_selesai, created_at, updated_at.
   - Status: Draft, Diajukan, Verifikasi Administrasi, Menunggu Rekomendasi Teknis, Menunggu Survey Lapangan, Menunggu Approval, Izin Terbit, Ditolak, Perlu Revisi Dokumen.
8. **`dokumen_permohonan`**: id, permohonan_id, syarat_dokumen_id, nama_file, file_path, status (Menunggu Verifikasi, Disetujui, Perlu Revisi, Ditolak), catatan, created_at, updated_at.
9. **`rekomendasi_teknis`**: id, permohonan_id, opd_id, nomor_rekomendasi, file_rekomendasi, status (Menunggu, Disetujui, Ditolak, Perlu Perbaikan), catatan, tanggal_rekomendasi, created_at, updated_at.
10. **`survey_lapangan`**: id, permohonan_id, petugas_id, tanggal_survey, hasil_survey, catatan, file_bap, status (Menunggu, Sudah Survey, Disetujui, Ditolak), created_at, updated_at.
11. **`riwayat_permohonan`**: id, permohonan_id, user_id, status, catatan, created_at.
12. **`izin_terbit`**: id, permohonan_id, nomor_izin, tanggal_terbit, tanggal_expired, qr_code, file_izin, created_at, updated_at.
13. **`template_surat`**: id, jenis_izin_id, nama_template, isi_template, created_at, updated_at.
14. **`notifikasi`**: id, user_id, judul, pesan, is_read, created_at, updated_at.
