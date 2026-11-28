---
id: "6-5"
title: "Rekonsiliasi Periodik dan Halaman Payment"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 3 SP
sprint: "8"
assignee: "Alan — Tech Lead & Platform"
depends_on: ["6.2", "6.4"]
inputDocuments:
  - _bmad-output/planning-artifacts/epics.md
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - _bmad-output/implementation-artifacts/pbi-source/6-1-payment-webhook-reconciliation.md
---

# Story 6.5 — Rekonsiliasi Periodik dan Halaman Payment

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Epic | PBI-06 — Payment Webhook Reconciliation |
| Sprint | 8 |
| Estimasi | 3 SP |
| PIC | Alan — Tech Lead & Platform |
| Desainer Figma (reviewer UI) | Sukma (FR-015) |
| Bergantung pada | 6.2, 6.4 |

## Story

As a owner,
I want melihat payment, event, dan selisih rekonsiliasi lalu menyelesaikannya,
So that laporan pembayaran cocok dengan provider.

## Acceptance Criteria

1. **AC-6.5** Rekonsiliasi periodik membandingkan provider/internal. Manual paid/penyelesaian selisih wajib approval owner, reason dan activity log (AKS-05).
2. **AC-6.8** Admin dapat melihat payment/event/COD settlement/reconciliation sesuai permission; transisi tidak valid ditolak server-side.

## Tasks

- [ ] Job rekonsiliasi via `fetchStatus`; `reconciliation_items`
- [ ] Manual paid/resolusi butuh approval owner + reason + audit (AKS-05)
- [ ] Halaman admin payment/event/COD sesuai permission
- [ ] Feature test Pest per AC (`assertInertia` untuk halaman) (AD-13)

## Dev Notes

- Detail FSD, rule, dan tasks asli PBI: `../pbi-source/6-1-payment-webhook-reconciliation.md`. Ambil hanya bagian yang menyangkut AC story ini.
- Aturan mengikat: spine AD-1..AD-14 (stack AD-8, struktur modul AD-9, uang integer AD-10, port AD-11, event AD-12, kontrak progresif AD-14). Kontrak dan event: `architecture.md`.
- Nilai kebijakan dibaca dari `Settings::get()` dengan key PRD §12A, bukan literal.

## Definition of Ready

- [x] DoR PASS 2026-11-28 (gate `../../planning-artifacts/implementation-readiness.md`); dependensi di atas selesai atau berada lebih awal di sprint yang sama.

## Definition of Done (FSD 4.7)

- [ ] Semua AC lolos; test Pest hijau di CI.
- [ ] Transisi status invalid ditolak server-side; operasi kritis atomic (BRULE-28/29, AC-17).
- [ ] Layar usable di smartphone, state loading/empty/error/success (NFR-01, UI-01..11).
- [ ] Perubahan kritis masuk activity log (BRULE-26).
- [ ] Migration + seed bersih dari nol; code review oleh anggota lain lolos.
