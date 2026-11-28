---
id: "1-1"
title: "Authentication and Profile"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 8 SP
sprint: "1"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-01 — Authentication and Profile

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 8 SP |
| Sprint | 1 |
| Referensi FSD | UC-001; FR-001, FR-002, FR-003; AC-14; SEC-01, SEC-02; NFR-02; ARC-M01; DAT-01..DAT-03; BRULE-26 |

## Story
Sebagai pengguna sistem (pelanggan, agen, admin, owner), saya ingin mendaftar, masuk, keluar,
memulihkan akun, dan mengelola profil beserta alamat, sehingga akses sesuai identitas dan peran saya.

## Referensi FSD
- **UC-001** Autentikasi dan Pemulihan Akun (FSD 2.5): aktor semua peran; pendukung layanan email/OTP.
- **FR-001** Authentication — login, pendaftaran pelanggan, logout, reset password, kontrol sesi aman.
- **FR-002** Customer Profile and Address — profil pelanggan + beberapa alamat pengiriman.
- **FR-003** Role and Permission — RBAC server-side (owner, admin, fungsi operasional); permission granular menyusul PBI-15.
- **AC-14** — RBAC membatasi menu/layar/aksi; perubahan kritis masuk activity log.
- **SEC-01** (rate limit percobaan login, pesan umum), **SEC-02** (session, secure cookie).
- **NFR-02** — HTTPS, password hash adaptif, sesi aman.
- **ARC-M01** Identity & Access: DAT-01 users/roles/permissions/role_permissions; DAT-02 auth_sessions; DAT-03 auth_tokens (reset/OTP hash, sekali pakai, expiry). Profil/alamat DAT-05 milik ARC-M02; log DAT-36 milik ARC-M14, ditulis lewat kontrak audit sejak aksi kritis pertama.

## Acceptance Criteria
1. Pelanggan dapat mendaftar, login, logout, dan meminta reset password (tautan/OTP); tautan/OTP
   kedaluwarsa wajib diminta ulang (UC-001 alur alternatif).
2. Kredensial salah ditolak dengan pesan umum tanpa membuka detail akun (UC-001, SEC-01).
3. Akun nonaktif atau terkunci tidak dapat masuk (UC-001).
4. Setelah login, sesi aktif tercatat dan pengguna diarahkan ke halaman sesuai perannya (UC-001).
5. Admin dan owner hanya dibuat oleh pihak berwenang (seed/CLI), tidak melalui registrasi publik (UC-001 prasyarat).
6. Menu, layar, dan aksi dibatasi sesuai role dan permission di sisi server (FR-003, AC-14).
7. Pengguna dapat melihat/mengubah profil dan mengelola beberapa alamat pengiriman (FR-002).
8. Password disimpan sebagai hash adaptif; percobaan login berlebihan dibatasi; kredensial tidak
   pernah muncul di log (NFR-02, SEC-01/SEC-02).

## Tasks
- [ ] Migrasi + model users/roles/permissions/role_permissions (DAT-01), auth_sessions (DAT-02), auth_tokens (DAT-03), customers/addresses (DAT-05 melalui ARC-M02), dan fondasi activity_logs (DAT-36 melalui ARC-M14).
- [ ] Service auth: register pelanggan, login, logout, reset password (token kedaluwarsa), status akun.
- [ ] Rate limiting percobaan login; pesan error generik (SEC-01).
- [ ] Middleware RBAC server-side per route; guard menu di UI mengikuti permission (FR-003).
- [ ] Seeder akun admin + owner (prasyarat UC-001).
- [ ] UI: halaman masuk, daftar, lupa kata sandi, profil, alamat — mobile-first (UI-01), label di atas
      field + error inline (UI-06), satu aksi primer (UI-03), identitas maroon (UI-02).
- [ ] Fondasi audit persisten DAT-36 sejak Sprint 1, pemilik ARC-M14: actor/time/object/reference/before-after/IP dimasking; append-only, bukan no-op. PBI-15 menambahkan viewer/hardening, bukan menunda log (FSD 4.7, SEC-11).
- [ ] Test validasi/hash, UC-001 utama/exception, RBAC dan audit tersimpan.

## Dev Notes
- ARC-M01 memiliki DAT-01..03; profil/alamat DAT-05 melalui ARC-M02; audit DAT-36 melalui ARC-M14.
- Sesi secure/HttpOnly/SameSite dan rotasi/revoke (SEC-02). Token reset/OTP hash, sekali pakai, expiry (SEC-01).
- TOTP Owner/Admin adalah usulan SEC-01, bukan fitur yang tidak ada dalam FSD. Adopsi/parameter menunggu keputusan; SSO tidak ditambahkan.

## Definition of Ready (FSD 4.6)
- [x] Nilai bisnis, aktor dan outcome jelas (UC-001).
- [x] AC utama/exception dicatat dan prioritas/estimasi mengikuti FSD.
- [x] B-01: stack AD-8 (Laravel 13 + Inertia/React, PHP 8.4, MySQL 8.4).
- [x] B-02: EmailPort dan AuditLog di architecture.md (AD-11, AD-14).
- [x] Dependency: tidak ada; story ini membuat kontrak default AD-14.
- [x] Tidak ada blocker; gate 2026-11-28 PASS. TOTP/lockout memakai nilai keamanan PRD §12A; AuditLog dan EmailPort dibuat di story ini (AD-14).

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos; unit/feature test lulus.
- [ ] HTTPS + hash + session + CSRF aman (NFR-02).
- [ ] Log perubahan kritis sesuai BRULE-26.
- [ ] Transisi status mematuhi matriks FSD 5.3; transisi invalid ditolak server-side (BRULE-28).
- [ ] Layar usable di smartphone (NFR-01, AC-15).
- [ ] Error jelas dan operasi atomic (AC-17).
- [ ] Tanpa fitur pre-order/Purchase Order (AC-16).
- [ ] Migration + seed berjalan bersih dari nol.
- [ ] Code review lolos dan security baseline terkait diperiksa (FSD 5.5, hasil review FSD 6.4).
- [ ] Dokumentasi endpoint/fitur diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
