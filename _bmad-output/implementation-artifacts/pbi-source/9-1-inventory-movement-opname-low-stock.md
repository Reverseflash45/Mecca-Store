---
id: "9-1"
title: "Inventory Movement Opname Low Stock"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 8 SP
sprint: "3"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-09 — Inventory Movement Opname Low Stock

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 8 SP |
| Sprint | 3 |
| Referensi FSD | UC-011; FR-023, FR-024, FR-025; BRULE-03, BRULE-23; AC-07; ARC-M04; ARC-03 (job) |

## Story
Sebagai admin operasional, saya ingin mengelola inventory lengkap dengan movement append-only,
stock opname berikut variance dan approval, serta low stock alert, sehingga stok akurat dan
selisih terkendali.

## Referensi FSD
- **UC-011** Mengelola Inventory (FSD 2.5).
- **FR-023** Inventory Movement — movement append-only dengan reason.
- **FR-024** Stock Opname — opname, variance, approval.
- **FR-025** Low Stock Alert — threshold dan daftar alert.
- **BRULE-03** saldo tidak negatif; **BRULE-23** adjustment/variance wajib reason + approval sesuai threshold.
- **ARC-03** job recompute variance opname dan scan low stock (PBI-18); **ARC-M04** Inventory.
- **AC-07** stok konsisten dengan movement dan opname; saldo tidak negatif.

## Acceptance Criteria
1. Semua perubahan stok terjadi melalui movement append-only dengan reason (FR-023); baris movement
   tidak dapat diedit atau dihapus.
2. Riwayat movement per SKU dapat dilihat dan difilter (UC-011).
3. Stock opname berjalan: buat opname → input stok fisik → variance dihitung ulang oleh job (ARC-03) →
   pending_approval bila melewati threshold → keputusan owner → applied/rejected; applied saja
   menghasilkan movement ADJUST dan saldo berubah. Jalur cancelled tanpa mutasi saldo (FR-024, FSD 5.3.6, AKS-03).
4. Penyesuaian saldo hanya melalui movement dengan reason dan approval sesuai threshold (BRULE-23).
5. Low stock: threshold per SKU; job scan menghasilkan daftar SKU di bawah threshold (FR-025).
6. Saldo tetap tidak negatif pada seluruh jalur (BRULE-03, AC-07).
7. Opname yang ditolak tidak mengubah saldo (FR-024).

## Tasks
- [ ] Model opname (draft/submitted/pending_approval/applied/rejected/cancelled sesuai FSD 5.3.6), baris hitung fisik, variance; saat applied buat movement ADJUST per baris dengan reason, bukan saat sekadar disetujui.
- [ ] Flow opname admin + job recompute variance (PBI-18).
- [ ] Approval opname berdasarkan threshold konfigurasi (BRULE-23); penolakan tanpa efek saldo.
- [ ] Halaman riwayat movement per SKU (filter jenis/reason/waktu) (UC-011).
- [ ] Konfigurasi threshold low stock per SKU + job scan + daftar alert admin (FR-025).
- [ ] Test: append-only movement, variance benar, approve/reject, saldo tidak negatif, scan alert.

## Dev Notes
- Menyempurnakan fondasi PBI-04 (saldo, reservation, movement dasar) sesuai Sprint 3 (FSD 4.5).
- Threshold approval opname adalah konfigurasi owner (FR-024, AKS-03). FSD tidak menetapkan angka default; fixture uji bukan persetujuan nilai produksi. Fondasi konfigurasi harus tersedia sebelum hardening PBI-15.

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. Threshold variance dan low stock dari PRD §12A. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-04, UC-011).
- [x] AC jelas, terukur, dapat diuji (7 butir).
- [x] Alur utama + exception jelas (opname approve/reject, movement rules).
- [x] Rule, data, dependency diketahui (FR-023..025, BRULE-23, PBI-04/PBI-18).
- [x] Estimasi 8 SP, Must, Sprint 3 (FSD 4.4).
- [x] UI admin flow tersedia (FSD 5.4).
- [x] Tanpa API eksternal.
- [x] DoD dipahami.
- [ ] Tidak lulus: threshold belum ditetapkan; FSD tidak memberi default. Rujukan OQ-05 fallback lama salah dan dibatalkan.

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji (AC-07).
- [ ] Kode lolos review dan quality gate.
- [ ] Perubahan kritis stok (opname approve, adjustment) masuk activity log (BRULE-26).
- [ ] Transaction boundary dipatuhi (BRULE-29).
- [ ] Migration bersih dari nol; dokumentasi proses opname diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
