---
id: "2-1"
title: "Catalog Product SKU"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 13 SP
sprint: "1"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-02 — Catalog Product SKU

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 13 SP |
| Sprint | 1 |
| Referensi FSD | UC-002, UC-003, UC-010; FR-004..FR-008, FR-029, FR-033; AC-02; ARC-M03; DAT-10; UI-01..UI-11; SEC-08 |

## Story
Sebagai pengunjung, pelanggan, atau agen, saya ingin menelusuri katalog, mencari, memfilter,
dan melihat detail produk beserta varian dan ketersediaan per SKU, sehingga saya menemukan
produk yang relevan dan siap dibeli.

## Referensi FSD
- **UC-002** Menelusuri dan Mencari Produk; **UC-003** Melihat Detail Produk dan Varian (FSD 2.5).
- **FR-004** Category Management; **FR-005** Product Management; **FR-006** SKU Variant and Media;
  **FR-007** Search Filter and Sort; **FR-008** Product Availability.
- **AC-02** — pengunjung dapat menelusuri katalog tanpa login.
- **ARC-M03** Catalog — DAT-10 (FSD 5.1.2/5.2).
- Sprint 1 (FSD 4.5): availability ditampilkan dari data seed; penguatan saldo riil di PBI-04.

## Acceptance Criteria
1. Katalog menampilkan kategori dan daftar produk aktif; pencarian, filter, dan urutan diterapkan
   pada produk aktif (UC-002).
2. Hasil pencarian kosong menampilkan saran mengubah filter (UC-002 alternatif).
3. Produk nonaktif tidak ditampilkan (UC-002).
4. Halaman detail menampilkan nama, media, deskripsi, harga, dan pilihan varian (ukuran/warna);
   memilih varian memperbarui harga, berat, dan ketersediaan SKU terpilih (UC-003).
5. Varian habis bertanda sold out dan tidak dapat ditambahkan ke cart (UC-003 alternatif, FR-008).
6. Harga agen hanya terlihat setelah akun agen berstatus active terverifikasi (UC-003 alternatif,
   FR-029, FR-033); pengunjung/pelanggan biasa tidak melihat harga agen (FSD 2.4).
7. Pengunjung dapat melakukan semua di atas tanpa login (AC-02).
8. Admin dapat mengelola kategori, produk (nama, deskripsi, status), SKU (varian, berat), dan media
   (FR-004..FR-006); upload media divalidasi (SEC-08).

## Tasks
- [ ] Migrasi + model: category, product, product_sku (varian, berat), media (DAT-10); status produk aktif/nonaktif.
- [ ] Admin: CRUD kategori/produk/SKU + upload dengan validasi isi/ukuran/ekstensi, nama acak, hapus EXIF dan pemisahan storage sesuai SEC-08.
- [ ] Storefront: halaman katalog dengan kategori, pencarian, filter, urutan; state hasil kosong (UC-002).
- [ ] Halaman detail produk: galeri media, pilihan varian, harga, berat, ketersediaan, indikator sold out.
- [ ] Sumber ketersediaan: available per SKU (BRULE-03) — sprint 1 dari seed, antarmuka siap dihubungkan PBI-04.
- [ ] Harga tampil: retail default; harga agen hanya untuk agen active (FR-029/FR-033).
- [ ] UI mobile-first: grid katalog, tombol target sentuh (UI-01), status badge konsisten (UI-05),
      loading/empty/error state (UI-08).
- [ ] Test: unit (filter/status), feature (UC-002/UC-003 utama + exception), akses harga agen.

## Dev Notes
- Endpoint publik hanya membuka produk aktif; data sensitif (HPP, harga agen nonaktif) tidak pernah
  dikirim ke klien (SEC, FSD 2.4).
- Pencarian sprint 1 berbasis query relational; tanpa engine pencarian eksternal (tidak ada di FSD).
- Media: simpan referensi file; tidak ada CDN eksternal baru di luar FSD.

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. Availability dari `StockAvailability` default (AD-14), diganti PBI-04 tanpa ubah signature. Checklist di bawah historis.

### Catatan historis
- [x] Nilai bisnis, aktor, outcome jelas (UC-002/UC-003, BR-01).
- [x] AC jelas, terukur, dapat diuji (8 butir).
- [x] Alur utama + alternatif/exception jelas (UC-002, UC-003).
- [x] Business rule, data, dependency diketahui (FR-004..008, DAT-10, saldo riil diganti PBI-04 lewat kontrak AD-14).
- [x] Estimasi 13 SP, prioritas Must, Sprint 1 (FSD 4.4).
- [x] UI flow tersedia (FSD 5.4).
- [x] Tanpa API eksternal baru; media lokal.
- [x] DoD dipahami.
- [x] Tanpa blocker.

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji.
- [ ] Kode lolos review dan quality gate (lint, test).
- [ ] Perubahan katalog kritis tercatat sesuai BRULE-26 (via antarmuka log PBI-01/PBI-15).
- [ ] Layar usable di smartphone (NFR-01, AC-15).
- [ ] Error jelas, operasi atomic (AC-17).
- [ ] Tanpa fitur non-MVP (AC-16).
- [ ] Migration + seed bersih dari nol.
- [ ] Security baseline terkait diperiksa (SEC-08, FSD 6.4).
- [ ] Dokumentasi endpoint/fitur diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
