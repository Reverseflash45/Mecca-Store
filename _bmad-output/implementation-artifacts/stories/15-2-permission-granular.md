---
id: "15-2"
title: "Permission Granular"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 2 SP
sprint: "11"
assignee: "Alan — Tech Lead & Platform"
depends_on: ["1.3"]
inputDocuments:
  - _bmad-output/planning-artifacts/epics.md
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - _bmad-output/implementation-artifacts/pbi-source/15-1-settings-permission-audit-security.md
---

# Story 15.2 — Permission Granular

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Epic | PBI-15 — Settings Permission Audit Security |
| Sprint | 11 |
| Estimasi | 2 SP |
| PIC | Alan — Tech Lead & Platform |
| Desainer Figma (reviewer UI) | Vito (FR-003) |
| Bergantung pada | 1.3 |

## Story

As a owner,
I want mengatur permission per fungsi untuk admin,
So that admin hanya bisa yang ditugaskan.

## Acceptance Criteria

1. **AC-15.2** Permission granular per fungsi operasional dapat diatur untuk role admin (FR-003, AC-14); admin tidak otomatis memperoleh hak mengubah role, secret, atau kebijakan owner (FSD 2.4).

## Tasks

- [ ] Tabel permissions/role_permissions; Gate membaca permission
- [ ] UI matriks permission; last-owner guard; audit
- [ ] Feature test Pest per AC (`assertInertia` untuk halaman) (AD-13)

## Dev Notes

- Detail FSD, rule, dan tasks asli PBI: `../pbi-source/15-1-settings-permission-audit-security.md`. Ambil hanya bagian yang menyangkut AC story ini.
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
