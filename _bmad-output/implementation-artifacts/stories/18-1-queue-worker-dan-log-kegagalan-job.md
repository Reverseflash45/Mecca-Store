---
id: "18-1"
title: "Queue, Worker, dan Log Kegagalan Job"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 3 SP
sprint: "7"
assignee: "Alan — Tech Lead & Platform"
depends_on: ["0.1"]
inputDocuments:
  - _bmad-output/planning-artifacts/epics.md
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - _bmad-output/implementation-artifacts/pbi-source/0-1-background-processing-infrastructure.md
---

# Story 18.1 — Queue, Worker, dan Log Kegagalan Job

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Epic | PBI-18 — Background Processing Infrastructure |
| Sprint | 7 |
| Estimasi | 3 SP |
| PIC | Alan — Tech Lead & Platform |
| Desainer Figma (reviewer UI) | — |
| Bergantung pada | 0.1 |

## Story

As a sistem,
I want antrian job dengan retry dan log kegagalan,
So that proses asinkron andal dan kegagalannya dapat ditelusuri.

## Acceptance Criteria

1. **AC-18.1** Terdapat antrian pekerjaan + worker dengan mekanisme retry dan isolasi kegagalan (ARC-03).
2. **AC-18.4** Kegagalan job tercatat dan dapat ditelusuri (NFR-12): nama job, referensi objek, error, jumlah percobaan.
3. **AC-18.5** Infrastruktur berjalan tanpa koneksi layanan eksternal (mode mock sesuai FSD 1.5).

## Tasks

- [ ] Queue/scheduler driver `database`, tabel `jobs`/`failed_jobs`
- [ ] Base job dengan retry/backoff dan correlation ID
- [ ] Halaman admin sederhana daftar job gagal (nama, referensi, error, attempts)
- [ ] Test: job gagal tercatat; berjalan tanpa layanan eksternal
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
