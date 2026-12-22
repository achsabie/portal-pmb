# PRD: Portal Penerimaan Mahasiswa Baru (PMB)
Achmad Syabila, C030325107. Project 25. Nama kampus contoh: Politeknik Nusantara (fiktif).

## 1. Tujuan
Calon mahasiswa dapat mengenal kampus, membandingkan jalur seleksi, dan mengirim minat daftar. Panitia mengelola konten dan menindaklanjuti peminat.

## 2. Fitur publik
- Beranda: hero, sambutan, berita dan pengumuman terbaru, visi-misi, program studi, fasilitas, footer.
- Berita dan pengumuman: daftar berpaginasi dan detail (URL slug).
- Program studi dan fasilitas.
- **Jalur seleksi (modul khusus):** daftar berpaginasi, detail berisi syarat, kuota, biaya, tanggal buka-tutup, status (Akan dibuka / Dibuka / Ditutup).
- **Form minat (modul khusus):** nama, email, no. WhatsApp, asal sekolah, prodi diminati, jalur, pesan (opsional), persetujuan penggunaan data.

## 3. Fitur admin
Login, dashboard ringkas, CRUD konten, CRUD jalur seleksi, kelola peminat (lihat, filter jalur/status, ubah status: baru, dihubungi, selesai; hapus), manajemen pengguna.

## 4. Hak akses
| Modul | Admin | Editor |
|---|---|---|
| Berita, pengumuman, fasilitas | ya | ya |
| Prodi, profil, jalur seleksi | ya | tidak |
| Peminat (data pribadi) | ya | tidak |
| Pengguna | ya | tidak (403) |

## 5. Data
- users: name, email, password, role (admin/editor)
- study_programs: name, slug, degree, description
- admission_paths: name, slug, description, requirements, quota, fee, opens_at, closes_at, is_published
- inquiries: admission_path_id, study_program_id, name, email, phone, school, message, status
- news / announcements: title, slug, body, image, published_at
- facilities: name, slug, description, image
- site_settings: key, value (sambutan, visi, misi)

## 6. Kriteria selesai
- Validasi server; slug unik; paginasi.
- Form hanya menerima jalur yang berstatus Dibuka; dibatasi 5 kiriman per menit.
- Minimal 5 feature test: (1) halaman jalur tampil, (2) form valid tersimpan, (3) form tidak valid ditolak, (4) jalur ditutup ditolak, (5) editor mendapat 403 di manajemen pengguna.
- Rapi pada 360 px dan 1366 px.
- Online di Vercel dengan PostgreSQL Supabase, gambar di Supabase Storage, Data API nonaktif.
