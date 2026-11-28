---
id: "3-1"
title: "Cart"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 5 SP
sprint: "1"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-03 — Cart

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 5 SP |
| Sprint | 1 |
| Referensi FSD | UC-004; FR-009; DAT-17; ARC-M06; UI-01, UI-05, UI-08 |

## Story
Sebagai pelanggan atau agen, saya ingin mengelola cart (menambah, mengubah, menghapus item)
sehingga item yang akan dibeli tersimpan dan jumlahnya tetap valid sebelum checkout.

## Referensi FSD
- **UC-004** Mengelola Cart (FSD 2.5): aktor pelanggan/agen; pendukung Inventory.
- **FR-009** Cart — cart per sesi/pengguna, penggabungan SKU sama, validasi jumlah.
- **DAT-17** carts, cart_items dan **DAT-04** visitor_sessions dimiliki ARC-M06 Cart & Checkout. Campaign/attributions DAT-31 dimiliki ARC-M10; snapshot sumber dibawa ke DAT-18 saat order dibuat (FSD 5.1.2/5.2).
- Sprint 1 (FSD 4.5): cart fungsional dengan availability dari data seed.

## Acceptance Criteria
1. SKU aktif dengan jumlah lebih dari nol dapat ditambahkan ke cart (UC-004 prasyarat).
2. Item dengan SKU yang sama digabung menjadi satu baris (UC-004).
3. Pengguna dapat mengubah jumlah atau menghapus item; subtotal dihitung ulang (UC-004).
4. Jumlah yang melebihi stok tersedia dibatasi dan dijelaskan ke pengguna (UC-004 alternatif).
5. Perubahan harga atau status produk ditampilkan saat cart dibuka kembali (UC-004 alternatif).
6. Cart tersimpan untuk sesi pengunjung dan terhubung ke akun saat login (UC-004 pascakondisi).
7. Cart tidak mengurangi stok secara permanen; pengurangan hanya lewat reservation saat checkout
   (UC-004 pascakondisi, FR-022 di PBI-04).
8. Indikasi promo pada cart ditampilkan bila ada voucher yang relevan; validasi penuh voucher
   terjadi di checkout (PBI-13, FR-011).

## Tasks
- [ ] Migrasi + model: cart, cart_items (qty, harga snapshot tampilan) (DAT-17).
- [ ] Service cart: tambah/gabung/ubah/hapus + revalidasi terhadap produk dan stok tersedia.
- [ ] Penghubungan cart sesi → akun saat login (UC-004 pascakondisi).
- [ ] UI halaman cart mobile-first: daftar item, ubah jumlah, hapus, subtotal, indikasi promo (UI-01, UI-05).
- [ ] State: cart kosong dengan ajakan melanjutkan belanja; error stok dengan penjelasan (UI-08).
- [ ] Test: unit (gabung, revalidasi), feature (UC-004 utama + alternatif).

## Dev Notes
- Revalidasi terjadi setiap kali cart dibuka dan sebelum checkout (UC-004; BRULE-02 harga snapshot
  baru terbentuk saat checkout, bukan di cart).
- Kartu atribusi: session visitor (DAT-04) dan cart (DAT-17) menyimpan parameter campaign bila ada —
  dipakai PBI-13 (UC-020).
- Bukan bagian story: reservation stok (PBI-04), voucher hard validation (PBI-13).

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. Validasi stok cart memakai `StockAvailability` (AD-14); bukan dependensi maju ke PBI-04. Checklist di bawah historis.

### Catatan historis
- [x] Nilai bisnis, aktor, outcome jelas (UC-004).
- [x] AC jelas, terukur, dapat diuji (8 butir).
- [x] Alur utama + alternatif/exception jelas (UC-004).
- [x] Business rule, data, dependency diketahui (FR-009, DAT-17, tergantung PBI-02; stok via kontrak AD-14).
- [x] Estimasi 5 SP, Must, Sprint 1 (FSD 4.4).
- [x] UI flow tersedia (FSD 5.4).
- [x] Tanpa API eksternal.
- [x] DoD dipahami.
- [x] Tanpa blocker.

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji.
- [ ] Kode lolos review dan quality gate.
- [ ] Layar usable di smartphone (NFR-01).
- [ ] Error jelas, operasi atomic (AC-17).
- [ ] Tanpa fitur non-MVP (AC-16).
- [ ] Migration bersih dari nol.
- [ ] Dokumentasi endpoint diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
