---
id: "4-1"
title: "Stock Balance and Reservation"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 5 SP
sprint: "2"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-04 — Stock Balance and Reservation

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 5 SP |
| Sprint | 2 |
| Referensi FSD | FR-022; DAT-11..DAT-13; ARC-M04; BRULE-03, BRULE-04, BRULE-29; AC-07; T-O04 |

## Story
Sebagai sistem toko, saya ingin saldo stok per SKU (on hand, reserved, available) dengan
reservation berbatas waktu, sehingga checkout melindungi stok dan overselling terhindar.

## Referensi FSD
- **FR-022** Stock Balance and Reservation — on hand, reserved, available, reservation TTL.
- **DAT-11** inventory balance, **DAT-12** stock reservation, **DAT-13** stock movement (FSD 5.2, kelompok Inventory).
- **ARC-M04** Inventory (FSD 5.1.2).
- **BRULE-03** available = on hand − reserved, tidak negatif; **BRULE-04** expiry + release idempotent;
  **BRULE-29** transaction boundary; **T-O04** order expired → batal + release reservation (FSD 5.3).
- **AC-07** stok konsisten; saldo tidak negatif.

## Acceptance Criteria
1. Saldo per SKU menyimpan on hand, reserved, dan available dengan aturan
   available = on hand − reserved dan tidak boleh negatif (BRULE-03, AC-07).
2. Checkout membuat reservation per SKU; reservation yang tidak dibayar kedaluwarsa dan dilepas
   otomatis secara idempotent (BRULE-04, T-O04).
3. Pembatalan atau kedaluwarsa order melepaskan reservation dan mengembalikan saldo (T-O04).
4. Setiap perubahan saldo melalui movement yang tercatat (FR-022; UI movement penuh di PBI-09).
5. Availability pada katalog/detail (PBI-02) terhubung ke kolom available riil (FR-008).
6. Operasi bersamaan (dua checkout SKU sama) menghasilkan saldo benar tanpa overselling
   (locking/transaksi, NFR-03, BRULE-29).
7. Admin dapat melihat dan mencari saldo per SKU (ARC-M04).

## Tasks
- [ ] Migrasi: inventory_balance (per SKU), stock_reservation (qty, TTL, status), stock_movement (append-only) (DAT-11..13).
- [ ] Reservation service: create/confirm/release/expire — idempotent (BRULE-04, BRULE-06).
- [ ] Row locking + transaksi pada mutasi saldo (NFR-03, BRULE-29).
- [ ] Hubungkan katalog/detail ke available riil (menuntaskan hook PBI-02).
- [ ] Halaman admin: daftar saldo per SKU + filter; menu dasar inventory.
- [ ] Job expiry reservation memakai infrastruktur PBI-18.
- [ ] Test: unit rule saldo, feature reservation lifecycle, concurrency test dua checkout bersamaan.

## Dev Notes
- Hanya ARC-M04 yang menulis tabel DAT-11..DAT-13; modul lain lewat layanan inventory (kepemilikan data FSD 5.1.2).
- Movement append-only: tidak ada update/hapus baris (FR-022, BRULE-23 di PBI-09 untuk adjustment).
- Stock opname dan low stock alert penuh tetap di PBI-09 (FSD 4.5 sprint 3); story ini hanya fondasi saldo.

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. Mengganti implementasi default `StockAvailability`; expiry dari setting `checkout.*` PRD §12A. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-04, UC-011).
- [x] AC jelas, terukur, dapat diuji (7 butir, termasuk test concurrency).
- [x] Alur utama + exception (expiry, cancel, concurrent) jelas (BRULE-03/04, T-O04).
- [x] Rule, data, dependency diketahui (FR-022, DAT-11..13, tergantung PBI-02/PBI-18).
- [x] Estimasi 5 SP, Must, Sprint 2 (FSD 4.4).
- [x] UI admin flow tersedia (FSD 5.4).
- [x] Tanpa API eksternal.
- [x] DoD dipahami.
- [x] Tanpa blocker.

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji (AC-07).
- [ ] Kode lolos review dan quality gate.
- [ ] Transaction boundary + idempotensi dipatuhi (BRULE-29, BRULE-06).
- [ ] Saldo tidak pernah negatif di seluruh jalur test (BRULE-03).
- [ ] Migration bersih dari nol.
- [ ] Dokumentasi aturan saldo diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
