# Prompt backend (OpenCode)
Ikuti AGENTS.md dan docs/PRD.md. Kerjakan berurutan, berhenti setelah tiap langkah:
1. Migration, model, relasi, factory, seeder (akun uji memakai password dari env).
2. Login, logout, role admin/editor, middleware hak akses.
3. CRUD jalur seleksi (slug unik, closes_at setelah opens_at, paginasi).
4. Form minat (validasi, hanya jalur dibuka, throttle 5/menit) dan kelola peminat.
5. CRUD konten lain dan pengguna.
6. Feature test sesuai bagian 6 PRD.
