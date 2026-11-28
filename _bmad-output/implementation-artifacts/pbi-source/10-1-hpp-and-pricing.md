---
id: "10-1"
title: "HPP and Pricing"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 13 SP
sprint: "3"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-10 — HPP and Pricing

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 13 SP |
| Sprint | 3 |
| Referensi FSD | UC-016; FR-026..FR-031; BRULE-13..BRULE-17; AC-04, AC-12; ARC-M05 |

## Story
Sebagai owner, saya ingin mengelola HPP berbasis komponen biaya dengan versioning, pricing
simulator, margin guard, harga retail dan agen, serta profit snapshot per order, sehingga
harga menutup biaya, margin terdokumentasi, dan profit operasional dapat diestimasi.

## Referensi FSD
- **UC-016** Mengelola HPP dan Harga (FSD 2.5).
- **FR-026** HPP Component; **FR-027** HPP Versioning; **FR-028** Pricing Simulator;
  **FR-029** Retail and Agent Price; **FR-030** Margin Guard; **FR-031** Profit Snapshot.
- **BRULE-13** harga di bawah floor/min margin → warning/approval owner; **BRULE-14** versi HPP efektif tanggal, snapshot order lama tetap.
- **BRULE-15** contribution profit estimate = net item revenue dikurangi HPP, payment fee, shipping subsidy, promo, dan biaya transaksi yang tersedia. Actual shipping, shipping charged, dan subsidy terpisah (BRULE-17); jangan menambahkan biaya atau menghitung diskon dua kali. Definisi net revenue/promo dan contoh angka menunggu metric dictionary yang disetujui (FSD 6.2/6.3 pertanyaan 9).
- **BRULE-16** biaya belum lengkap diberi label estimate/incomplete.
- **ARC-M05** HPP and Pricing (FSD 5.1.2); **AC-04** snapshot; **AC-12** metrik dashboard (konsumen PBI-14).

## Acceptance Criteria
1. Komponen biaya per SKU dapat dikelola (bahan, operasional, komponen lain) (FR-026).
2. Versi HPP berlaku efektif tanggal dan tidak mengubah snapshot order lama (BRULE-14, FR-027, AC-04).
3. Pricing simulator menghitung margin dan profit untuk harga/markup yang dicoba, berdasarkan versi
   HPP aktif (FR-028).
4. Harga retail dan harga agen terdefinisi dengan referensi versi HPP (FR-029); harga agen baru efektif
   untuk checkout saat modul agen aktif (PBI-11, BRULE-11).
5. Harga yang berada di bawah floor / margin minimum memicu warning atau approval owner (BRULE-13, FR-030).
6. Snapshot DAT-19 menyimpan HPP, payment fee, shipping subsidy, promo, shipping charged, actual shipping, biaya transaksi tersedia, contribution profit estimate dan is_complete; snapshot harga/diskon tetap pada order (FR-031, BRULE-02/15/17).
7. Contribution profit dihitung per unit transaksi sesuai rumus BRULE-15.
8. Profit dengan komponen biaya tidak lengkap ditandai estimate / HPP incomplete (BRULE-16).
9. Semua perubahan harga dan HPP masuk activity log (BRULE-26).

## Tasks
- [ ] Model komponen biaya + versi HPP (efektif tanggal) + migrasi (FR-026, FR-027).
- [ ] Simulator pricing (UI owner: input harga/markup → margin, profit per unit) (FR-028).
- [ ] Margin guard: konfigurasi floor/min margin; warning dan jalur approval owner (BRULE-13).
- [ ] Model harga retail dan harga agen (referensi versi HPP) (FR-029).
- [ ] Profit snapshot pada order: perluasan snapshot PBI-05 dengan HPP + komponen ongkir terpisah (FR-031,
      BRULE-17) — order lama tetap memakai versi saat order (BRULE-14).
- [ ] Label estimate / HPP incomplete pada data profit (BRULE-16).
- [ ] Activity log untuk perubahan harga/HPP (BRULE-26).
- [ ] Test: versioning snapshot, guard margin, rumus profit (BRULE-15), label incomplete.

## Dev Notes
- Perhitungan profit bersifat estimasi operasional sampai seluruh komponen biaya tersedia (FSD 1.5
  butir 2) — diterjemahkan menjadi label BRULE-16, bukan klaim akuntansi (BRULE-30).
- Modul lain membaca harga/HPP melalui layanan modul ini (kepemilikan data FSD 5.1.2).

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. HPP minimum dan floor margin dari PRD §12A; mengganti PriceQuote default. Tidak bergantung pada PBI-11. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-02, UC-016).
- [x] AC jelas, terukur, dapat diuji (9 butir).
- [x] Alur utama + exception jelas (UC-016, guard margin).
- [x] Rule, data, dependency diketahui (FR-026..031, PBI-05/PBI-07; PBI-11 konsumen).
- [x] Estimasi 13 SP, Must, Sprint 3 (FSD 4.4).
- [x] UI owner flow tersedia (FSD 5.4).
- [x] Tanpa API eksternal.
- [x] DoD dipahami.
- [x] Tanpa blocker (baseline HPP awal via seed, OQ-12 tidak menghambat pengembangan).

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji.
- [ ] Kode lolos review dan quality gate.
- [ ] Snapshot BRULE-14 dan log BRULE-26 dipatuhi.
- [ ] Layar usable di smartphone (NFR-01).
- [ ] Migration + seed bersih dari nol; dokumentasi rumus profit diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
