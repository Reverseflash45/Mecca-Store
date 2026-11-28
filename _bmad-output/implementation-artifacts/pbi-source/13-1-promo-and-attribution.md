---
id: "13-1"
title: "Promo and Attribution"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 8 SP
sprint: "4"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-13 — Promo and Attribution

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 8 SP |
| Sprint | 4 |
| Referensi FSD | UC-019, UC-020; FR-011, FR-038; BRULE-18, BRULE-24, BRULE-26; AC-11; ARC-M10 |

## Story
Sebagai owner dan admin, saya dapat membuat voucher dan subsidi ongkir dengan batas penggunaan
terkontrol, dan sistem mencatat atribusi sumber campaign pada session dan order, sehingga
promosi dan sumber traffic menjadi terukur.

## Referensi FSD
- **UC-019** Mengelola Promosi; **UC-020** Mencatat Atribusi Campaign (FSD 2.5).
- **FR-011** Voucher and Free Shipping — voucher potongan atau subsidi ongkir dengan kuota.
- **FR-038** Campaign Attribution — parameter campaign (utm) pada session dan order.
- **BRULE-18** voucher tunduk pada periode, kuota total, kuota per pengguna, minimum belanja, target
  produk/kategori, dan kebijakan stacking; **BRULE-24** sumber tanpa parameter dikelompokkan
  Direct/Unknown; **BRULE-26** perubahan promosi masuk activity log.
- **ARC-M10** Promotion & Campaign memiliki DAT-30..32. Cart/visitor_sessions milik ARC-M06 (DAT-04, DAT-17); atribusi DAT-31 dan snapshot order DAT-18 mengikuti batas FSD 5.1.2/5.2.
- **AC-11** attribution tersimpan pada session dan order; tanpa parameter → Direct/Unknown.

## Acceptance Criteria
1. Voucher dan subsidi ongkir dapat dibuat dengan periode, kuota total, kuota per pengguna, minimum
   belanja, dan target produk/kategori (FR-011, BRULE-18, UC-019).
2. Kebijakan stacking yang dikonfigurasi ditegakkan; uji kombinasi yang diizinkan/ditolak. FSD tidak menetapkan default satu voucher/order; jangan menganggap nilai produksi sudah disetujui (BRULE-18, UC-019).
3. Voucher divalidasi penuh saat checkout; pengurangan kuota bersifat atomic sehingga tidak
   oversubscribed saat banyak checkout bersamaan (FR-011, AC-17, BRULE-29).
4. Parameter campaign tersimpan pada session dan ditulis ke order saat checkout bila ada (FR-038,
   UC-020, AC-11).
5. Order tanpa parameter dikelompokkan Direct/Unknown (BRULE-24).
6. Rekap voucher dan sumber per order tersedia untuk konsumsi analytics (PBI-14) (AC-11).
7. Perubahan promosi masuk activity log (BRULE-26).

## Tasks
- [ ] Model voucher/subsidi ongkir: jenis, nilai, periode, kuota total, kuota per user, min belanja,
      target produk/kategori, flag stacking (FR-011).
- [ ] Validasi penuh voucher di checkout (menggantikan indikasi dasar PBI-03/PBI-05) (BRULE-18).
- [ ] Redemption atomic: transaksi + lock kuota saat order dibuat (BRULE-29, AC-17).
- [ ] Attribution capture: parameter utm pada session → ditulis ke order saat checkout (FR-038).
- [ ] Pengelompokan Direct/Unknown untuk order tanpa parameter (BRULE-24).
- [ ] Admin UI: kelola voucher (aktif/nonaktif, kuota) (UC-019).
- [ ] Activity log perubahan promosi (BRULE-26).
- [ ] Test: kuota habis, kuota per user, periode, stacking, concurrency redemption, attribution dengan/
      tanpa parameter (AC-11).

## Dev Notes
- Publikasi campaign ke platform sosial bukan bagian story ini — hanya PBI-16 (FR-039, Could,
  bersyarat izin API, FSD 1.5 butir 3).
- Attribute source di cart/session sudah disiapkan PBI-03; story ini menuntutkannya ke order.

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. Stacking dan kuota dari PRD §12A; mengganti PromotionEvaluator default. PBI-14 adalah konsumen, bukan dependensi. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-07, UC-019/UC-020).
- [x] AC jelas, terukur, dapat diuji (7 butir).
- [x] Alur utama + exception jelas (UC-019, UC-020).
- [x] Rule, data, dependency diketahui (FR-011/038, PBI-03/PBI-05; PBI-14 konsumen).
- [x] Estimasi 8 SP, Must, Sprint 4 (FSD 4.4).
- [x] UI admin flow tersedia (FSD 5.4).
- [x] Tanpa API eksternal (publikasi sosial terpisah di PBI-16).
- [x] DoD dipahami.
- [x] Tanpa blocker (kebijakan stacking pakai fallback OQ-06).

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji (AC-11).
- [ ] Kode lolos review dan quality gate.
- [ ] Redemption atomic dan terlog (BRULE-29, BRULE-26).
- [ ] Layar usable di smartphone (NFR-01).
- [ ] Migration + seed bersih dari nol; dokumentasi aturan voucher diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
