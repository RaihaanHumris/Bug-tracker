# DESIGN.md — QA Bug Tracker (Clean White Utility)

## 1. Filosofi Visual
Antarmuka dirancang dengan pendekatan **Clean White Utility**—bersih, terang, presisi, dan bebas dari dekorasi berlebihan. Dominasi warna putih digunakan untuk menjaga keterbacaan data teknis (laporan bug, status, dan bukti screenshot) agar nyaman dipresentasikan saat sidang maupun dipakai kerja harian.

**Prinsip Utama:**
- **White-First Surface:** Latar utama dan kartu menggunakan putih murni (`#FFFFFF`) dengan pemisah berupa garis tipis (`1px solid`), bukan bayangan tebal (*heavy drop shadow*).
- **Zero Visual Noise:** Hindari gradien mencolok, warna neon, atau kartu melayang berlebihan.
- **High Scannability:** ID bug, prioritas, dan status harus langsung terbaca dalam 2 detik lewat tipografi monospace dan badge berstatus lembut.

---

## 2. Sistem Warna (White-Dominant Palette)

### Permukaan & Latar (Surfaces)
- **Primary Canvas:** `#FFFFFF` (Area konten utama, kartu, modal, tabel)
- **Secondary Surface:** `#F8FAFC` (Sidebar, header tabel, area filter, latar belakang halaman login)
- **Subtle Hover:** `#F1F5F9` (Hover baris tabel dan tombol sekunder)
- **Border / Divider:** `#E2E8F0` (Garis pembatas 1px yang rapi)

### Tipografi (Text)
- **Primary Text:** `#0F172A` (Judul, isi utama, angka metrik)
- **Secondary Text:** `#475569` (Label form, deskripsi, metadata)
- **Muted Text:** `#94A3B8` (Placeholder, timestamp, teks bantuan)

### Aksen & Status (Semantic Colors)
- **Primary Action (Brand):** `#0F172A` (Hitam pekat elegan untuk tombol utama) dengan hover `#1E293B`, atau aksen biru teknis `#2563EB` untuk tautan dan state aktif.
- **Status Open (Merah Lembut):** Background `#FEF2F2`, Text `#B91C1C`, Border `#FECACA`
- **Status On Progress (Kuning/Amber Lembut):** Background `#FFFBEB`, Text `#B45309`, Border `#FDE68A`
- **Status Fixed (Hijau Lembut):** Background `#ECFDF5`, Text `#047857`, Border `#A7F3D0`
- **Severity High/Critical:** Dot indikator `#DC2626`
- **Severity Medium:** Dot indikator `#D97706`
- **Severity Low:** Dot indikator `#64748B`

---

## 3. Tipografi
- **UI & Headings:** `Plus Jakarta Sans` atau `Inter`
  - Page Title: `24px`, SemiBold (`600`), tracking `-0.02em`
  - Section Title: `16px`, SemiBold (`600`)
  - Body / Table Cell: `14px`, Regular (`400`)
  - Label / Badge: `12px`, Medium (`500`)
- **Data Teknis (Monospace):** `JetBrains Mono`
  - Digunakan khusus untuk Kode Bug (`BUG-001`), tanggal (`2026-12-01`), dan log aktivitas.

---

## 4. Tata Letak & Responsivitas

### Desktop (`>= 1024px`)
- **Sidebar Kiri (Fixed, lebar `240px`):** Latar `#F8FAFC` dengan border kanan `#E2E8F0`. Menu sederhana: Dashboard, Laporan Bug, Proyek/Aplikasi, Pengguna (khusus Admin), dan Ekspor Laporan.
- **Topbar (`64px`):** Latar `#FFFFFF` dengan border bawah `#E2E8F0`. Menampilkan breadcrumb di kiri dan profil user + badge role (`Admin` / `QA Tester`) di kanan.
- **Area Konten:** Latar `#FFFFFF` atau `#F8FAFC` dengan padding lega (`24px`–`32px`). Tabel data menggunakan tampilan bersih tanpa garis vertikal, hanya garis horizontal tipis antar baris.

### Mobile (`< 1024px`)
- Sidebar berubah menjadi **Slide-over Drawer** dari kiri lewat tombol menu di topbar.
- **Tabel Data:** Jangan memaksakan tabel lebar yang sulit di-scroll; ubah setiap baris laporan bug menjadi **Stacked Card** putih dengan border `#E2E8F0` yang menampilkan Kode Bug, Judul, Badge Status, dan tombol aksi cepat.

---

## 5. Komponen Kunci
- **Halaman Login:** Layout bersih berlatar putih `#FFFFFF` dengan pola grid halus (`bg-[size:24px_24px]`) berwarna `#F1F5F9`, kartu login di tengah dengan border `#E2E8F0`.
- **Statistik Dashboard:** 4 kartu horizontal putih (`Total Bug`, `Open`, `On Progress`, `Fixed`) dengan angka besar di kiri dan indikator warna tipis di atas/samping.
- **Preview Bukti Screenshot:** Thumbnail rapi di halaman detail; saat diklik membuka modal lightbox bersih untuk melihat gambar ukuran penuh.
- **Layout Cetak PDF:** Kertas putih polos, kop perusahaan formal di bagian atas (Nama Instansi PKL, Alamat, Tanggal Cetak), tabel hitam-putih/abu tipis yang rapi, dan kolom tanda tangan di pojok kanan bawah.