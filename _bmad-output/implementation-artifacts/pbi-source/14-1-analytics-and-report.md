---
id: "14-1"
title: "Analytics and Report"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 13 SP
sprint: "5"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-14 — Analytics and Report

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 13 SP |
| Sprint | 5 |
| Referensi FSD | UC-022; FR-040, FR-041; BRULE-15, BRULE-16, BRULE-24; AC-08, AC-10, AC-12, AC-13, AC-15; NFR-01; ARC-03; FSD 5.4.2 |

## Story
Sebagai owner dan admin, saya ingin dashboard analytics yang konsisten dan dapat ditelusuri
beserta ekspor laporan, sehingga keputusan campaign dan operasional berbasis data dan dapat
dilihat dari smartphone.

## Referensi FSD
- **UC-022** Melihat Analytics dan Mengekspor Laporan (FSD 2.5).
- **FR-040** Analytics Dashboard — metrik operasional; **FR-041** Report Export — export CSV.
- **BRULE-15** contribution profit per unit transaksi; **BRULE-16** label estimate / HPP incomplete;
  **BRULE-24** sumber Direct/Unknown.
- **AC-08** metrik utama tampil; **AC-12** AOV & profit estimate benar; **AC-13** export dari dashboard;
  **AC-15** dashboard usable dari smartphone.
- **ARC-03** export job (PBI-18); **FSD 5.4.2** pola tabel layar sempit.
- Metrik (FSD 1.2 butir 6): omzet operasional, order, AOV, HPP/COGS estimate, contribution profit
  estimate, stok, retur, produk, sumber campaign.

## Acceptance Criteria
1. Dashboard menampilkan metrik: omzet operasional, jumlah order, AOV, HPP/COGS estimate,
   contribution profit estimate, stok, retur, produk, dan sumber campaign (FR-040, AC-08, FSD 1.2).
2. Metrik mendukung filter periode dan drill down ke detail yang menunjang angka tersebut (UC-022).
3. Angka konsisten dengan sumber order, inventory, retur, dan attribution; profit dengan komponen
   tidak lengkap tetap ditandai estimate / HPP incomplete (BRULE-15, BRULE-16).
4. Sumber campaign menampilkan kelompok termasuk Direct/Unknown untuk order tanpa parameter (BRULE-24).
5. Export CSV tersedia dari tampilan dashboard/tabel (FR-041, AC-13); ekspor besar berjalan sebagai
   job async (ARC-03) dan hasil dapat diunduh.
6. Dashboard dan laporan usable dari smartphone (NFR-01, AC-15, FSD 5.4.2).
7. Akses analytics hanya untuk admin/owner sesuai permission (FSD 2.4, AC-14).
8. Metric dictionary disetujui sebelum pengujian angka: basis paid/cancel/refund, shipping charged (FSD 6.3 pertanyaan 9), denominator AOV, filter waktu, label estimate/incomplete dan contoh transaksi (BRULE-25/30, ARC-P06, FSD 6.2). Filter/definisi dicantumkan pada layar dan file ekspor; hasil kosong menampilkan 0/no data (UC-022).

## Tasks
- [ ] Query agregat metrik dari order, inventory, retur, attribution, HPP snapshot (FR-040).
- [ ] Halaman dashboard dengan filter periode + drill down (UC-022).
- [ ] Label estimate / HPP incomplete pada metrik profit (BRULE-16).
- [ ] Export CSV per view + job async + unduh hasil (FR-041, AC-13).
- [ ] Layout dashboard mobile-first; tabel mengikuti pola layar sempit (FSD 5.4.2).
- [ ] Guard permission analytics (AC-14).
- [ ] Test: kebenaran angka dari data seed (AC-12), kelompok Direct/Unknown, export, permission.

## Dev Notes
- Menambah/mengubah metrik di luar daftar FSD 1.2 butir 6 tidak diperbolehkan pada story ini (FSD 6.4
  review: konsistensi angka lebih penting daripada luas metrik).
- Semua angka mengikuti snapshot order (BRULE-02/14) sehingga tidak berubah saat harga berubah.

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. Metric dictionary dan 4 contoh transaksi PRD §12A menjadi test acceptance. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-07, UC-022).
- [x] AC jelas, terukur, dapat diuji (7 butir).
- [x] Alur utama + exception jelas (UC-022, export async).
- [x] Rule, data, dependency diketahui (FR-040/041, seluruh modul sumber data, PBI-18).
- [x] Estimasi 13 SP, Must, Sprint 5 (FSD 4.4).
- [x] UI flow tersedia (FSD 5.4).
- [x] Tanpa API eksternal.
- [x] DoD dipahami.
- [x] Tanpa blocker.

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji (AC-08, AC-12, AC-13, AC-15).
- [ ] Kode lolos review dan quality gate.
- [ ] Angka konsisten dengan snapshot (BRULE-02, BRULE-15).
- [ ] Dashboard usable di smartphone (AC-15) — diverifikasi perangkat kecil.
- [ ] Migration bersih dari nol; dokumentasi definisi metrik diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
