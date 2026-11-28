---
id: "16-1"
title: "Social API Integration"
status: ready-for-dev
readiness: ready
priority: Could
estimate: 5 SP
sprint: "Stabilisasi (bersyarat)"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-16 — Social API Integration

| Meta | Nilai |
|---|---|
| Status | Ready for Dev; integrasi asli tetap opsional/bersyarat |
| Prioritas | Could |
| Estimasi | 5 SP |
| Sprint | Stabilisasi, hanya bila kapasitas dan izin API tersedia |
| Referensi FSD | UC-021; FR-039; ARC-03; FSD 1.5 butir 3; FSD 6.3 pertanyaan 11; FSD 2.4 |

## Story
Sebagai Admin Operasional dengan permission publikasi, saya ingin mempublikasikan promosi melalui API resmi bila akses tersedia, atau memperoleh campaign link untuk publikasi manual, tanpa memblokir transaksi inti (UC-021).

## Referensi FSD
- **UC-021** Mempublikasikan Promosi melalui API Resmi (FSD 2.5).
- **FR-039** Social Media API Integration — integrasi opsional.
- API resmi, async, tidak memblokir transaksi inti (FR-039, ARC-03, FSD 1.5/UC-021); BRULE-25 mengatur konsistensi metrik, bukan izin publikasi.
- FSD 6.3 pertanyaan 11: akses API belum dikonfirmasi. Admin Operasional menjalankan UC-021 sesuai permission; konfigurasi secret tetap owner (UC-023/AKS-10). Tanpa izin, sediakan campaign link untuk publikasi manual (UC-021).

## Acceptance Criteria
1. SocialPublisherPort tersedia dengan implementasi mock untuk pengembangan (FSD 1.5, DoR butir 7).
2. Publikasi campaign berjalan asinkron melalui job; kegagalan publikasi tidak mempengaruhi transaksi
   inti (FR-039, ARC-03, ARC-P04).
3. Bila izin/kunci API resmi belum dikonfirmasi owner, fitur tampil disabled dengan penjelasan dan
   tidak ada panggilan keluar (OQ-11, FSD 1.5).
4. Admin Operasional dengan permission dapat memicu publikasi; tanpa izin API, tersedia campaign link untuk publikasi manual. Aktivitas/result dicatat; permission check server-side (UC-021, BRULE-26).
5. Hasil publikasi (sukses/gagal) tersimpan dan dapat dilihat admin (UC-021).
6. Integrasi asli hanya diaktifkan setelah owner memasang kredensial API resmi (OQ-11).

## Tasks
- [ ] SocialPublisherPort + MockSocialPublisher (kontrak siap tanpa layanan eksternal) (FSD 1.5).
- [ ] Job publikasi async + status hasil (PBI-18, ARC-03, UC-021).
- [ ] UI Admin Operasional sesuai permission: publikasi API disabled tanpa konfigurasi, dengan penjelasan dan campaign link untuk publikasi manual (UC-021).
- [ ] Activity log publikasi (BRULE-26).
- [ ] Dokumentasi: langkah mengaktifkan integrasi asli bila izin tersedia (OQ-11).
- [ ] Test: mock publisher, disabled tanpa kredensial, kegagalan tidak memblokir transaksi inti.

## Dev Notes
- Story Could (FSD 4.4): dikembangkan pada Sprint stabilisasi hanya bila kapasitas tersedia; scope
  ready to dev = kontrak port + mock + UI disabled + job. Integrasi asli adalah tindak lanjut
  bersyarat setelah keputusan owner atas OQ-11 — bukan blocker untuk rilis (FSD 1.4/1.5).
- Tanpa scraping atau API tidak resmi (FSD 1.5).

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. SocialPublisherPort mock selalu `manual` (campaign link UC-021); API asli tetap opsional. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-07 opsional, UC-021).
- [x] AC jelas, terukur, dapat diuji (6 butir, semua teruji dengan mock).
- [x] Alur utama + exception jelas (UC-021, tanpa izin → disabled).
- [x] Rule, data, dependency diketahui (FR-039, PBI-13/PBI-18).
- [x] Estimasi 5 SP, Could, Sprint stabilisasi (FSD 4.4).
- [x] UI flow tersedia (FSD 5.4).
- [x] API eksternal punya mock/fallback (FSD 1.5, DoR butir 7).
- [x] DoD dipahami.
- [x] Tanpa blocker untuk scope yang disepakati (mock + kontrak); integrasi asli menunggu keputusan
    owner atas OQ-11 dan diperlakukan sebagai follow-up bersyarat, bukan blocker.

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji dengan mock.
- [ ] Kode lolos review dan quality gate.
- [ ] Publikasi async dan tidak memblokir transaksi inti; campaign link manual tersedia tanpa izin API (UC-021, ARC-P04).
- [ ] Activity log lengkap (BRULE-26).
- [ ] Dokumentasi aktivasi integrasi asli diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
