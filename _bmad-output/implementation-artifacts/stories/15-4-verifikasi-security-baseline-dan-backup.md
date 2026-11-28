---
id: "15-4"
title: "Verifikasi Security Baseline dan Backup"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 2 SP
sprint: "11"
assignee: "Alan — Tech Lead & Platform"
depends_on: ["15.2"]
inputDocuments:
  - _bmad-output/planning-artifacts/epics.md
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - _bmad-output/implementation-artifacts/pbi-source/15-1-settings-permission-audit-security.md
---

# Story 15.4 — Verifikasi Security Baseline dan Backup

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Epic | PBI-15 — Settings Permission Audit Security |
| Sprint | 11 |
| Estimasi | 2 SP |
| PIC | Alan — Tech Lead & Platform |
| Desainer Figma (reviewer UI) | — |
| Bergantung pada | 15.2 |

## Story

As a owner,
I want keamanan aplikasi diverifikasi dan data dapat dipulihkan,
So that risiko kebocoran dan kehilangan data rendah.

## Acceptance Criteria

1. **AC-15.4** Security baseline SEC-01..SEC-14 diterapkan dan diverifikasi pada seluruh fitur (FSD 5.5).
2. **AC-15.5** HTTPS, password hash adaptif, secure cookie, dan CSRF aktif di seluruh aplikasi (NFR-02).
3. **AC-15.6** Backup database terjadwal dan prosedur restore teruji (NFR-06).

## Tasks

- [ ] Checklist SEC-01..14 + OWASP; header keamanan, HSTS
- [ ] Backup terjadwal terenkripsi + uji restore (RPO 24 j/RTO 4 j)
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
