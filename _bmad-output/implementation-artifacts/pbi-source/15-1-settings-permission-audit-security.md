---
id: "15-1"
title: "Settings Permission Audit Security"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 8 SP
sprint: "5"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-15 — Settings Permission Audit Security

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 8 SP |
| Sprint | 5 |
| Referensi FSD | UC-023; FR-003 granular, FR-042; NFR-02, NFR-06, NFR-07, NFR-12; SEC-01..SEC-14; BRULE-26; AC-14, AC-17; FSD 5.5 |

## Story
Sebagai owner, saya ingin mengelola konfigurasi toko, permission granular, melihat activity log,
dan menuntaskan security baseline, sehingga akses dan perubahan kritis terkendali dan terjejak.

## Referensi FSD
- **UC-023** Mengelola Pengguna Konfigurasi dan Audit (FSD 2.5).
- **FR-042** Settings and Activity Log — halaman settings dan jejak perubahan kritis.
- **FR-003** Role and Permission — permission granular per fungsi operasional.
- **NFR-02** security dasar; **NFR-06** backup and recovery; **NFR-07** reliability; **NFR-12** observability.
- **SEC-01..SEC-14** security baseline (FSD 5.5): rate limit, session, input validation, upload, XSS,
  authorization, secrets, payment security, dependency.
- **BRULE-26** setiap perubahan kritis pada produk, harga, order, inventory, konfigurasi, permission
  masuk activity log; **AC-14** RBAC membatasi menu/layar/aksi.
- **FSD 2.4** — admin tidak otomatis dapat mengubah role, secret, atau kebijakan owner.

## Acceptance Criteria
1. Konfigurasi toko dikelola owner melalui halaman settings: aturan COD (coverage, nilai maksimum),
   threshold approval opname, return window, floor margin, kebijakan voucher stacking (UC-023, FR-042;
   tidak ada default bisnis baru yang dianggap disetujui. Nilai mengikuti keputusan owner, bukan nomor OQ rekaan).
2. Permission granular per fungsi operasional dapat diatur untuk role admin (FR-003, AC-14); admin
   tidak otomatis memperoleh hak mengubah role, secret, atau kebijakan owner (FSD 2.4).
3. Activity log menampilkan perubahan kritis (produk, harga, order, inventory, konfigurasi, permission)
   dengan filter objek/pengguna/waktu (BRULE-26, FR-042).
4. Security baseline SEC-01..SEC-14 diterapkan dan diverifikasi pada seluruh fitur (FSD 5.5).
5. HTTPS, password hash adaptif, secure cookie, dan CSRF aktif di seluruh aplikasi (NFR-02).
6. Backup database terjadwal dan prosedur restore teruji (NFR-06).
7. Semua perubahan konfigurasi dan permission masuk activity log (BRULE-26).
8. Error tetap jelas; operasi konfigurasi kritis atomic (AC-17).

## Tasks
- [ ] Halaman owner settings di atas fondasi konfigurasi/audit yang sudah persisten sejak pemakaian pertama; nilai produksi memerlukan keputusan owner. Simpan secret_ref, bukan secret di database (FR-042, ARC-P07).
- [ ] Matriks permission granular + enforcement server-side menyeluruh (FR-003, AC-14).
- [ ] Viewer activity log dengan filter (BRULE-26).
- [ ] Security hardening + checklist SEC-01..SEC-14 per fitur; review kepatuhan (FSD 5.5).
- [ ] Job backup terjadwal + dokumentasi dan latihan restore (NFR-06).
- [ ] Audit tampilan: seluruh layar usable mobile sebelum Release Candidate (FSD 4.5 Sprint 5).
- [ ] Test: permission matrix (deny/allow), settings atomic + log, rate limit, upload validation, XSS escape.

## Dev Notes
- Ini story hardening Sprint 5 menuju Release Candidate (FSD 4.5); perubahan fungsional baru di luar
  FSD tetap dilarang (FSD 6.4, AC-16).
- Secret dan kredensial hanya lewat environment variable, tidak pernah di source (SEC secrets).

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. Menambah UI Settings dan viewer audit di atas kontrak yang sudah ada sejak Sprint 1 (AD-14). Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (UC-023, FSD 5.5).
- [x] AC jelas, terukur, dapat diuji (8 butir).
- [x] Alur utama + exception jelas (UC-023).
- [x] Rule, data, dependency diketahui (FR-003/042, seluruh modul, NFR/SEC).
- [x] Estimasi 8 SP, Must, Sprint 5 (FSD 4.4).
- [x] UI flow tersedia (FSD 5.4).
- [x] Tanpa API eksternal baru.
- [x] DoD dipahami.
- [x] Tanpa blocker (OQ terkait sudah punya fallback konfigurasi).

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji (AC-14, AC-17).
- [ ] Kode lolos review dan quality gate (lint, test, audit dependency) (NFR-09).
- [ ] Security baseline SEC-01..SEC-14 terverifikasi (FSD 6.4 review).
- [ ] Activity log lengkap untuk semua perubahan kritis (BRULE-26).
- [ ] Restore teruji (NFR-06).
- [ ] Migration + seed bersih dari nol; dokumentasi settings/permission diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
