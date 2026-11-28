---
id: "12-2"
title: "Review Retur dan Status"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 3 SP
sprint: "10"
assignee: "Sukma — Auth, Payment & Fulfillment"
depends_on: ["12.1"]
inputDocuments:
  - _bmad-output/planning-artifacts/epics.md
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - _bmad-output/implementation-artifacts/pbi-source/12-1-return-refund-replacement.md
---

# Story 12.2 — Review Retur dan Status

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Epic | PBI-12 — Return Refund Replacement |
| Sprint | 10 |
| Estimasi | 3 SP |
| PIC | Sukma — Auth, Payment & Fulfillment |
| Desainer Figma (reviewer UI) | Fernandito (FR-036) |
| Bergantung pada | 12.1 |

## Story

As a admin,
I want menyetujui, menolak, atau meminta bukti tambahan,
So that keputusan retur konsisten dan terjejak.

## Acceptance Criteria

1. **AC-12.3** Admin meninjau pengajuan: setujui, tolak, atau minta bukti tambahan (UC-015).
2. **AC-12.7** Status retur mengikuti matriks FSD 5.3.5; transisi invalid ditolak server-side (BRULE-28).
3. **AC-12.9** Pelanggan melihat status retur miliknya; admin melihat seluruh retur dengan filter (FSD 2.4).
4. **AC-12.10** Semua keputusan retur dan refund masuk activity log (BRULE-26).

## Tasks

- [ ] State machine retur FSD 5.3.5
- [ ] Daftar retur admin + status retur pelanggan
- [ ] Audit setiap keputusan; event `ReturnApproved`
- [ ] Feature test Pest per AC (`assertInertia` untuk halaman) (AD-13)

## Dev Notes

- Detail FSD, rule, dan tasks asli PBI: `../pbi-source/12-1-return-refund-replacement.md`. Ambil hanya bagian yang menyangkut AC story ini.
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
