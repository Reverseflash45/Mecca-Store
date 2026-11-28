---
id: "18-2"
title: "Idempotensi Job, Scheduler, dan Settings"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 3 SP
sprint: "7"
assignee: "Alan — Tech Lead & Platform"
depends_on: ["18.1"]
inputDocuments:
  - _bmad-output/planning-artifacts/epics.md
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - _bmad-output/implementation-artifacts/pbi-source/0-1-background-processing-infrastructure.md
---

# Story 18.2 — Idempotensi Job, Scheduler, dan Settings

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Epic | PBI-18 — Background Processing Infrastructure |
| Sprint | 7 |
| Estimasi | 3 SP |
| PIC | Alan — Tech Lead & Platform |
| Desainer Figma (reviewer UI) | — |
| Bergantung pada | 18.1 |

## Story

As a sistem,
I want job idempotent, registry job terjadwal, dan setting kebijakan yang ter-seed,
So that job tidak menggandakan efek dan semua story membaca kebijakan dari satu sumber.

## Acceptance Criteria

1. **AC-18.2** Setiap job idempotent: eksekusi ulang dengan kunci yang sama tidak menduplikasi efek (BRULE-06).
2. **AC-18.3** Pekerjaan terjadwal tersedia: expiry reservation (BRULE-04), scan low stock, penutupan return window, rekonsiliasi, export job (antarmuka untuk PBI-06/09/12/14).
3. **AC-18.6** Operasi job yang menyentuh order/stock/payment/refund menggunakan transaction boundary (BRULE-29).

## Tasks

- [ ] Tabel `job_executions` unik per idempotency key
- [ ] Registry scheduler: expiry reservation, low stock scan, return window, rekonsiliasi, export (handler kosong untuk diisi story pemilik)
- [ ] `Settings::get()` + tabel `settings` + seeder nilai PRD §12A (AD-14)
- [ ] Helper transaksi + `lockForUpdate` untuk job order/stock/payment/refund
- [ ] Feature test Pest per AC (`assertInertia` untuk halaman) (AD-13)

## Dev Notes

- Detail FSD, rule, dan tasks asli PBI: `../pbi-source/0-1-background-processing-infrastructure.md`. Ambil hanya bagian yang menyangkut AC story ini.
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
