---
id: "11-1"
title: "Customer and Agent"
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

# Story PBI-11 — Customer and Agent

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 8 SP |
| Sprint | 4 |
| Referensi FSD | UC-017, UC-018; FR-032, FR-033, FR-034; BRULE-11, BRULE-12, BRULE-26; FSD 2.4 |

## Story
Sebagai admin dan owner, saya ingin mengelola pelanggan dan pipeline agen (pengajuan, approval,
level, price list, minimum order), sehingga harga dan minimum order agen diterapkan secara benar.

## Referensi FSD
- **UC-017** Mengelola Pelanggan; **UC-018** Mengelola Agen (FSD 2.5).
- **FR-032** Customer Management — daftar pelanggan, riwayat order, catatan layanan.
- **FR-033** Agent Approval and Level — pipeline approval, level, price list.
- **FR-034** Agent Order Rule — minimum order dan aturan checkout agen.
- **BRULE-11** harga agen hanya untuk agen active dengan price list efektif; **BRULE-12** minimum order
  agen divalidasi ulang di checkout; **BRULE-26** perubahan agen masuk activity log.
- **FSD 2.4** — agen = fungsi pelanggan + harga/minimum order khusus saat active; status selain active
  tidak memperoleh harga agen.

## Acceptance Criteria
1. Admin dapat melihat daftar pelanggan, riwayat order, dan mencatat catatan layanan (FR-032, UC-017).
2. Agen mengikuti pending/active/suspended/rejected dan seluruh transisi FSD 5.3.6. Admin boleh memeriksa data; hanya owner menetapkan status/level/price list/minimum order/periode efektif. Uji admin tidak dapat melakukan aksi owner tersebut (UC-018, AKS-02).
3. Agen dengan status selain active tidak memperoleh harga agen di storefront maupun checkout (FSD 2.4, BRULE-11).
4. Level agen dan price list efektif per level dapat dikelola dengan referensi harga PBI-10 (FR-033, BRULE-11).
5. Checkout agen memakai harga agen dan memvalidasi minimum order (BRULE-12, FR-034) — menyalakan rule
   yang disiapkan di PBI-05.
6. Perubahan status dan level agen tercatat di activity log (BRULE-26).
7. Pelanggan hanya melihat data miliknya; agen tidak melihat data agen lain (FSD 2.4).

## Tasks
- [ ] Halaman admin pelanggan: daftar, filter, detail riwayat order, catatan layanan (FR-032).
- [ ] Model agen: pending/active/suspended/rejected; hanya owner mengubah status, level, price list, minimum order dan periode efektif (UC-018, FSD 5.3.6, AKS-02).
- [ ] Admin memeriksa data; owner menetapkan aturan. Transisi pending → active/rejected, active → suspended, suspended → active, rejected → pending. Active wajib level, price list, minimum order dan tanggal efektif; pending/suspended/rejected memakai retail.
- [ ] Integrasi checkout: harga agen + validasi minimum order (menyalakan BRULE-11/12 di PBI-05) (FR-034).
- [ ] Tampilan harga agen pada katalog/detail untuk agen active (menuntaskan UC-003 di PBI-02).
- [ ] Activity log perubahan agen (BRULE-26).
- [ ] Test: pipeline status, harga agen hanya active, minimum order ditolak, isolasi data (FSD 2.4).

## Dev Notes
- Level agen dan benefit struktur mengikuti keputusan owner (OQ-07); implementasi mendukung level
  konfigurabel — pengisian level awal via seed sesuai arahan owner, tidak menghambat pengembangan.
- Harga agen bersumber dari model harga PBI-10 (FR-029); modul ini tidak mendefinisikan harga baru.

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. Level Silver/Gold dari PRD §12A; memakai Pricing dari PBI-10. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-05, UC-017/UC-018).
- [x] AC jelas, terukur, dapat diuji (7 butir).
- [x] Alur utama + exception jelas (UC-018, status non-active).
- [x] Rule, data, dependency diketahui (FR-032..034, PBI-05/PBI-10).
- [x] Estimasi 8 SP, Must, Sprint 4 (FSD 4.4).
- [x] UI admin flow tersedia (FSD 5.4).
- [x] Tanpa API eksternal.
- [x] DoD dipahami.
- [x] Tanpa blocker (OQ-07 dengan fallback konfigurasi).

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji.
- [ ] Kode lolos review dan quality gate.
- [ ] Perubahan agen tercatat (BRULE-26); batas akses FSD 2.4 dipatuhi.
- [ ] Layar usable di smartphone (NFR-01).
- [ ] Migration + seed bersih dari nol; dokumentasi flow agen diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
