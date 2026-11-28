---
status: final
readiness: ready
stepsCompleted: ["prerequisites", "requirements-extraction", "epic-design", "story-creation", "readiness-failed", "readiness-passed-2026-11-28", "split-for-5-person-team-2026-11-28"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
  - fsd_extracted.txt
---

# Mecca Store Marketplace - Product Backlog Breakdown

## Overview

This document is the canonical BMAD BMM epic and story breakdown derived from the FSD, PRD, and architecture spine. PBI-17 remains Won't for this release and is documented in the project knowledge copy only; it is not a development story.

## Requirements Inventory

### Functional Requirements

-  FR-001 | Authentication | Login, pendaftaran pelanggan, logout, reset password, kontrol sesi aman 
-  FR-002 | Customer Profile and Address | Profil pelanggan, beberapa alamat pengiriman 
-  FR-003 | Role and Permission | RBAC server-side: owner, admin operasional, permission granular 
-  FR-004 | Category Management | Kategori produk storefront 
-  FR-005 | Product Management | Produk, deskripsi, status aktif, katalog 
-  FR-006 | SKU Variant and Media | Varian ukuran/warna, berat, media galeri 
-  FR-007 | Search Filter and Sort | Pencarian, filter, urutan hasil 
-  FR-008 | Product Availability | Ketersediaan per SKU dari saldo stok 
-  FR-009 | Cart | Cart per sesi/akun, gabung item, validasi ulang 
-  FR-010 | Checkout Validation | Validasi SKU, stok, harga snapshot, promo, aturan agen, alamat, ongkir 
-  FR-011 | Voucher and Free Shipping | Voucher potongan/subsidi ongkir dengan batasan 
-  FR-012 | Shipping Rate | Pilihan pengiriman, berat, tarif 
-  FR-013 | Cash on Delivery | COD configurable: coverage, nilai maksimum, kelayakan 
-  FR-014 | Online Payment | Pembayaran gateway, instruksi, status pembayaran 
-  FR-015 | Webhook and Reconciliation | Webhook terverifikasi, idempotent, rekonsiliasi periodik 
-  FR-016 | Invoice and Receipt | Nomor invoice, dokumen, ringkasan konsisten 
-  FR-017 | Order Management | Riwayat dan detail order pelanggan dan admin 
-  FR-018 | Order Cancellation | Pembatalan sesuai status, pemulihan stok/pembayaran 
-  FR-019 | Fulfillment | Alur processing, packing, handover 
-  FR-020 | Tracking | Status shipment dan timeline 
-  FR-021 | Notification | Notifikasi peristiwa order utama 
-  FR-022 | Stock Balance and Reservation | On hand, reserved, available; reservation berbatas waktu 
-  FR-023 | Inventory Movement | Movement append-only dengan reason 
-  FR-024 | Stock Opname | Opname, variance, approval 
-  FR-025 | Low Stock Alert | Threshold dan daftar peringatan 
-  FR-026 | HPP Component | Komponen biaya per SKU/unit/batch 
-  FR-027 | HPP Versioning | Versi HPP efektif tanggal, tidak mengubah snapshot lama 
-  FR-028 | Pricing Simulator | Simulasi harga, markup, margin 
-  FR-029 | Retail and Agent Price | Harga retail dan agen terdokumentasi 
-  FR-030 | Margin Guard | Peringatan/approval harga di bawah margin minimum 
-  FR-031 | Profit Snapshot | Snapshot HPP, ongkir, subsidi pada order 
-  FR-032 | Customer Management | Daftar pelanggan, riwayat, catatan layanan 
-  FR-033 | Agent Approval and Level | Pipeline approval, level agen, price list 
-  FR-034 | Agent Order Rule | Minimum order dan aturan checkout agen 
-  FR-035 | Return Request | Retur dalam window, alasan, evidence 
-  FR-036 | Return Review and Inspection | Review, inspeksi, keputusan, restock terkendali 
-  FR-037 | Refund and Replacement | Refund gateway/manual atau replacement 
-  FR-038 | Campaign Attribution | Parameter campaign pada session dan order 
-  FR-039 | Social Promotion Integration | Publikasi campaign via API resmi (opsional, Could) 
-  FR-040 | Dashboard Analytics | KPI operasional dan drill down 
-  FR-041 | Reports and Export | Laporan dan export CSV/XLSX async 
-  FR-042 | Settings and Activity Log | Konfigurasi toko, integrasi, permission, jejak audit 

### NonFunctional Requirements

-  NFR-01 | Mobile First | Fungsi inti customer dan admin usable pada viewport smartphone 
-  NFR-02 | Security | HTTPS, adaptive password hashing, CSRF, XSS, SQL injection protection, server-side authorization 
-  NFR-03 | Data Integrity | Transaction, locking, idempotency untuk order, payment, stock, refund 
-  NFR-04 | Performance | Optimasi media, pagination, query, cache; target respon halaman inti ditetapkan saat performance test 
-  NFR-05 | Availability | Target awal 99% per bulan di luar planned maintenance dan batas provider 
-  NFR-06 | Backup and Recovery | Backup terjadwal dan restore diuji sebelum produksi 
-  NFR-07 | Auditability | Aksi kritis menyimpan actor, time, object, reference, before-after bila relevan 
-  NFR-08 | Maintainability | Modular code, migration, environment config, logging, dokumentasi interface 
-  NFR-09 | Interoperability | Adapter dan API contract memisahkan provider eksternal dari domain 
-  NFR-10 | Accessibility | Kontras, label, keyboard focus, alt text, pesan error, target sentuh 
-  NFR-11 | Privacy | Data pelanggan dibatasi berdasarkan role dan need to know 
-  NFR-12 | Observability | Failed webhook, background job, error kritis dapat ditelusuri 

### Additional Requirements

- FSD ARC-01..ARC-08 and ARC-M01..ARC-M14 architecture boundaries.
- FSD business rules BRULE-01..BRULE-30, transaction states in FSD 5.3, security SEC-01..SEC-14, and UI rules UI-01..UI-11 / AKS-01..AKS-11.
- External providers use FSD-defined ports, mocks, or permitted manual fallbacks.

### UX Design Requirements

- Mobile-first storefront and dashboard; maroon identity; one critical action; complete loading/empty/error/success states; accessible labels, focus, alt text, contrast, and narrow-screen table pattern from FSD 5.4.

## FR Coverage Map

- FR-001..FR-003 → PBI-01 (Authentication and Profile)
- FR-004..FR-008 → PBI-02 (Catalog Product SKU)
- FR-009 → PBI-03 (Cart)
- FR-022 → PBI-04 (Stock Balance and Reservation)
- FR-010, FR-012, FR-013 → PBI-05 (Checkout Shipping COD)
- FR-014, FR-015 → PBI-06 (Payment Webhook Reconciliation)
- FR-016..FR-018, FR-021 → PBI-07 (Order Invoice Cancellation Notification)
- FR-019, FR-020 → PBI-08 (Fulfillment and Tracking)
- FR-023..FR-025 → PBI-09 (Inventory Movement Opname Low Stock)
- FR-026..FR-031 → PBI-10 (HPP and Pricing)
- FR-032..FR-034 → PBI-11 (Customer and Agent)
- FR-035..FR-037 → PBI-12 (Return Refund Replacement)
- FR-011, FR-038 → PBI-13 (Promo and Attribution)
- FR-040, FR-041 → PBI-14 (Analytics and Report)
- FR-003 granular, FR-042, NFR-02/06/07 → PBI-15 (Settings Permission Audit Security)
- FR-039 → PBI-16 (Social API Integration)
- ARC-03, BRULE-04, BRULE-06 → PBI-18 (Background Processing Infrastructure)
- AD-8, AD-9, AD-13 (spine, bukan FR) → Epic 0 (Fondasi Proyek)

**Epic index:** all FSD PBIs in scope are listed below.

### Epic 0: Fondasi Proyek
User outcome: tim memiliki kerangka aplikasi, struktur modul, tema, dan CI yang sama sebelum fitur dibangun.
**FRs / references covered:** AD-8, AD-9, AD-13 (spine); UI-01..11
**Sequence:** Sprint 7 (implementasi Sprint 1, FSD 4.5), hari pertama.

### Epic 1: PBI-01 — Authentication and Profile
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-001..FR-003
**FSD priority and sequence:** Must; 1.

### Epic 2: PBI-02 — Catalog Product SKU
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-004..FR-008
**FSD priority and sequence:** Must; 1.

### Epic 3: PBI-03 — Cart
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-009
**FSD priority and sequence:** Must; 1.

### Epic 4: PBI-04 — Stock Balance and Reservation
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-022
**FSD priority and sequence:** Must; 2.

### Epic 5: PBI-05 — Checkout Shipping COD
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-010, FR-012, FR-013
**FSD priority and sequence:** Must; 2.

### Epic 6: PBI-06 — Payment Webhook Reconciliation
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-014, FR-015
**FSD priority and sequence:** Must; 2.

### Epic 7: PBI-07 — Order Invoice Cancellation Notification
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-016..FR-018, FR-021
**FSD priority and sequence:** Must; 2.

### Epic 8: PBI-08 — Fulfillment and Tracking
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-019, FR-020
**FSD priority and sequence:** Must; 3.

### Epic 9: PBI-09 — Inventory Movement Opname Low Stock
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-023..FR-025
**FSD priority and sequence:** Must; 3.

### Epic 10: PBI-10 — HPP and Pricing
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-026..FR-031
**FSD priority and sequence:** Must; 3.

### Epic 11: PBI-11 — Customer and Agent
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-032..FR-034
**FSD priority and sequence:** Must; 4.

### Epic 12: PBI-12 — Return Refund Replacement
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-035..FR-037
**FSD priority and sequence:** Must; 4.

### Epic 13: PBI-13 — Promo and Attribution
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-011, FR-038
**FSD priority and sequence:** Must; 4.

### Epic 14: PBI-14 — Analytics and Report
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-040, FR-041
**FSD priority and sequence:** Must; 5.

### Epic 15: PBI-15 — Settings Permission Audit Security
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-003 granular, FR-042, NFR-02/06/07
**FSD priority and sequence:** Must; 5.

### Epic 16: PBI-16 — Social API Integration
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** FR-039
**FSD priority and sequence:** Could; Stabilisasi (bersyarat).

### Epic 18: PBI-18 — Background Processing Infrastructure
User outcome: deliver the complete FSD capability represented by this product backlog item.
**FRs / references covered:** ARC-03, BRULE-04, BRULE-06
**FSD priority and sequence:** Must; 1.

## Epic 0: Fondasi Proyek

Story pembuka tanpa PBI FSD: kerangka aplikasi bersama agar lima anggota mulai dari struktur yang sama (spine AD-8, AD-9, AD-13). Tidak menambah fitur produk.

### Story 0.1: Scaffold Proyek dan CI

As a anggota tim developer,
I want satu kerangka aplikasi, struktur modul, tema maroon, dan CI yang sama,
So that lima orang dapat bekerja paralel tanpa konflik struktur.

**Sprint:** 1 · **SP:** 2 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** —

**Acceptance Criteria:**

- **AC-S.1:** Repo berisi aplikasi Laravel 13 dari starter kit React (Inertia 3, React 19, TypeScript, Tailwind 4, shadcn/ui), PHP 8.4, MySQL 8.4; `php artisan migrate --seed` berjalan bersih dari nol (AD-8).
- **AC-S.2:** Kerangka `app/Modules/<Modul>/{Domain,Actions,Contracts,Infrastructure,Http,Jobs,Listeners}` untuk 14 modul dan `resources/js/pages/{storefront,admin}` tersedia sesuai Structural Seed (AD-9).
- **AC-S.3:** CI menjalankan Pest, lint PHP/TS, dan audit dependency pada setiap push; build gagal bila test gagal (AD-13, SEC-14).
- **AC-S.4:** Identitas visual maroon (token warna Tailwind) dan layout storefront/admin mobile-first tersedia untuk dipakai semua story UI (NFR-01, UI-01..11).

## Epic 1: PBI-01 — Authentication and Profile

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/1-1-authentication-and-profile.md`.

### Story 1.1: Registrasi, Login, dan Logout

As a pelanggan,
I want mendaftar, masuk, dan keluar dengan aman,
So that akses saya terlindungi dan diarahkan sesuai peran.

**Sprint:** 1 · **SP:** 3 · **PIC:** Sukma — Auth, Payment & Fulfillment · **Bergantung pada:** 0.1

**Acceptance Criteria:**

- **AC-1.2:** Kredensial salah ditolak dengan pesan umum tanpa membuka detail akun (UC-001, SEC-01).
- **AC-1.3:** Akun nonaktif atau terkunci tidak dapat masuk (UC-001).
- **AC-1.4:** Setelah login, sesi aktif tercatat dan pengguna diarahkan ke halaman sesuai perannya (UC-001).
- **AC-1.8:** Password disimpan sebagai hash adaptif; percobaan login berlebihan dibatasi; kredensial tidak pernah muncul di log (NFR-02, SEC-01/SEC-02).

### Story 1.2: Reset Password, TOTP, dan Akun Internal

As a pengguna,
I want memulihkan akun dan (untuk owner/admin) memakai TOTP,
So that akun tetap aman walau lupa password.

**Sprint:** 1 · **SP:** 3 · **PIC:** Sukma — Auth, Payment & Fulfillment · **Bergantung pada:** 1.1

**Acceptance Criteria:**

- **AC-1.1:** Pelanggan dapat mendaftar, login, logout, dan meminta reset password (tautan/OTP); tautan/OTP kedaluwarsa wajib diminta ulang (UC-001 alur alternatif).
- **AC-1.5:** Admin dan owner hanya dibuat oleh pihak berwenang (seed/CLI), tidak melalui registrasi publik (UC-001 prasyarat).

### Story 1.3: Role Dasar, Profil, dan Alamat

As a pelanggan,
I want mengelola profil dan beberapa alamat pengiriman,
So that checkout cepat dan data saya akurat.

**Sprint:** 1 · **SP:** 2 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 1.1

**Acceptance Criteria:**

- **AC-1.6:** Menu, layar, dan aksi dibatasi sesuai role dan permission di sisi server (FR-003, AC-14).
- **AC-1.7:** Pengguna dapat melihat/mengubah profil dan mengelola beberapa alamat pengiriman (FR-002).

## Epic 2: PBI-02 — Catalog Product SKU

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/2-1-catalog-product-sku.md`.

### Story 2.1: Admin Kelola Kategori dan Produk

As a admin,
I want membuat dan mengubah kategori serta produk (nama, deskripsi, status),
So that katalog dapat disiapkan sebelum toko dibuka.

**Sprint:** 1 · **SP:** 3 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 0.1

**Acceptance Criteria:**

- **AC-2.8a:** Admin dapat membuat, mengubah, dan menonaktifkan kategori dan produk (nama, deskripsi, status) dengan validasi server-side dan activity log (FR-004..FR-005, bagian kategori/produk dari AC-2.8; SKU dan media di Story 2.2).

### Story 2.2: Admin SKU Varian dan Media

As a admin,
I want mengelola SKU (ukuran/warna, berat, harga retail awal) dan media produk,
So that setiap varian dapat dijual dan tampil dengan foto.

**Sprint:** 1 · **SP:** 3 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 2.1

**Acceptance Criteria:**

- **AC-2.8:** Admin dapat mengelola kategori, produk (nama, deskripsi, status), SKU (varian, berat), dan media (FR-004..FR-006); upload media divalidasi (SEC-08).

### Story 2.3: Katalog Publik: Daftar, Cari, Filter

As a pengunjung,
I want menelusuri, mencari, memfilter, dan mengurutkan produk tanpa login,
So that saya cepat menemukan produk yang relevan.

**Sprint:** 1 · **SP:** 3 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 2.1

**Acceptance Criteria:**

- **AC-2.1:** Katalog menampilkan kategori dan daftar produk aktif; pencarian, filter, dan urutan diterapkan pada produk aktif (UC-002).
- **AC-2.2:** Hasil pencarian kosong menampilkan saran mengubah filter (UC-002 alternatif).
- **AC-2.3:** Produk nonaktif tidak ditampilkan (UC-002).
- **AC-2.7:** Pengunjung dapat melakukan semua di atas tanpa login (AC-02).

### Story 2.4: Detail Produk, Varian, dan Ketersediaan

As a pengunjung,
I want melihat detail produk dan memilih varian dengan harga, berat, dan ketersediaan yang benar,
So that saya tahu varian mana yang bisa dibeli.

**Sprint:** 1 · **SP:** 4 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 2.2

**Acceptance Criteria:**

- **AC-2.4:** Halaman detail menampilkan nama, media, deskripsi, harga, dan pilihan varian (ukuran/warna); memilih varian memperbarui harga, berat, dan ketersediaan SKU terpilih (UC-003).
- **AC-2.5:** Varian habis bertanda sold out dan tidak dapat ditambahkan ke cart (UC-003 alternatif, FR-008).
- **AC-2.6:** Harga agen hanya terlihat setelah akun agen berstatus active terverifikasi (UC-003 alternatif, FR-029, FR-033); pengunjung/pelanggan biasa tidak melihat harga agen (FSD 2.4).

## Epic 3: PBI-03 — Cart

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/3-1-cart.md`.

### Story 3.1: Cart Tamu dan Akun

As a pelanggan,
I want menambah, menggabung, mengubah, dan menghapus item cart,
So that item yang ingin saya beli tersimpan sampai checkout.

**Sprint:** 1 · **SP:** 3 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 2.2

**Acceptance Criteria:**

- **AC-3.1:** SKU aktif dengan jumlah lebih dari nol dapat ditambahkan ke cart (UC-004 prasyarat).
- **AC-3.2:** Item dengan SKU yang sama digabung menjadi satu baris (UC-004).
- **AC-3.3:** Pengguna dapat mengubah jumlah atau menghapus item; subtotal dihitung ulang (UC-004).
- **AC-3.6:** Cart tersimpan untuk sesi pengunjung dan terhubung ke akun saat login (UC-004 pascakondisi).

### Story 3.2: Validasi Cart terhadap Stok dan Harga

As a pelanggan,
I want diberi tahu bila stok, harga, atau status produk berubah,
So that saya tidak kaget saat checkout.

**Sprint:** 1 · **SP:** 2 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 3.1, 2.4

**Acceptance Criteria:**

- **AC-3.4:** Jumlah yang melebihi stok tersedia dibatasi dan dijelaskan ke pengguna (UC-004 alternatif).
- **AC-3.5:** Perubahan harga atau status produk ditampilkan saat cart dibuka kembali (UC-004 alternatif).
- **AC-3.7:** Cart tidak mengurangi stok secara permanen; pengurangan hanya lewat reservation saat checkout (UC-004 pascakondisi, FR-022 di PBI-04).
- **AC-3.8:** Indikasi promo pada cart ditampilkan bila ada voucher yang relevan; validasi penuh voucher terjadi di checkout (PBI-13, FR-011).

## Epic 4: PBI-04 — Stock Balance and Reservation

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/4-1-stock-balance-and-reservation.md`.

### Story 4.1: Saldo Stok dan Movement Dasar

As a admin,
I want melihat saldo on hand, reserved, available per SKU,
So that stok yang ditampilkan ke pelanggan akurat.

**Sprint:** 2 · **SP:** 2 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 2.4

**Acceptance Criteria:**

- **AC-4.1:** Saldo per SKU menyimpan on hand, reserved, dan available dengan aturan available = on hand − reserved dan tidak boleh negatif (BRULE-03, AC-07).
- **AC-4.4:** Setiap perubahan saldo melalui movement yang tercatat (FR-022; UI movement penuh di PBI-09).
- **AC-4.5:** Availability pada katalog/detail (PBI-02) terhubung ke kolom available riil (FR-008).
- **AC-4.7:** Admin dapat melihat dan mencari saldo per SKU (ARC-M04).

### Story 4.2: Reservasi Stok dengan Expiry

As a sistem toko,
I want mereservasi stok saat checkout dan melepasnya saat expired/batal,
So that tidak terjadi overselling.

**Sprint:** 2 · **SP:** 3 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 4.1, 18.2

**Acceptance Criteria:**

- **AC-4.2:** Checkout membuat reservation per SKU; reservation yang tidak dibayar kedaluwarsa dan dilepas otomatis secara idempotent (BRULE-04, T-O04).
- **AC-4.3:** Pembatalan atau kedaluwarsa order melepaskan reservation dan mengembalikan saldo (T-O04).
- **AC-4.6:** Operasi bersamaan (dua checkout SKU sama) menghasilkan saldo benar tanpa overselling (locking/transaksi, NFR-03, BRULE-29).

## Epic 5: PBI-05 — Checkout Shipping COD

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/5-1-checkout-shipping-cod.md`.

### Story 5.1: Checkout: Identitas, Alamat, dan Ringkasan

As a pelanggan,
I want memilih alamat dan melihat ringkasan sebelum konfirmasi,
So that saya yakin order sudah benar.

**Sprint:** 2 · **SP:** 3 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 3.2, 1.3

**Acceptance Criteria:**

- **AC-5.1:** Checkout hanya dapat dijalankan dari cart tidak kosong oleh pengguna yang telah masuk atau identitas wajib yang diisikan (UC-005 prasyarat).
- **AC-5.2:** Alamat pengiriman dapat dipilih dari alamat tersimpan atau diisi baru (UC-005; FR-002).
- **AC-5.6:** Ringkasan order ditampilkan dan dikonfirmasi sebelum order dibentuk (UC-005).

### Story 5.2: Ongkir via ShippingPort Mock

As a pelanggan,
I want melihat pilihan kurir dan ongkir berdasarkan berat dan tujuan,
So that saya bisa memilih pengiriman.

**Sprint:** 2 · **SP:** 3 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 18.2

**Acceptance Criteria:**

- **AC-5.4:** Pilihan pengiriman dihitung dari berat dan tujuan melalui ShippingPort; bila provider belum dipilih, adapter mock menyediakan tarif (FR-012, FSD 1.5).

### Story 5.3: Kelayakan COD

As a pelanggan,
I want melihat opsi COD hanya bila memenuhi aturan,
So that COD tidak dipakai di luar kebijakan toko.

**Sprint:** 2 · **SP:** 2 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 18.2, 2.2

**Acceptance Criteria:**

- **AC-5.5:** COD hanya dapat dipilih bila memenuhi aturan: coverage wilayah, nilai maksimum, kelayakan produk, dan profil pengguna (FR-013, BRULE-09, UC-007).

### Story 5.4: Pembentukan Order Atomic

As a pelanggan,
I want order dibuat sekali dari data tervalidasi,
So that order, reservasi, dan snapshot harga konsisten.

**Sprint:** 2 · **SP:** 5 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 5.1, 5.2, 5.3, 4.2, 7.1

**Acceptance Criteria:**

- **AC-5.3:** Sistem memvalidasi ulang SKU, jumlah, harga, promo, dan aturan agen sebelum order dibuat (UC-005; BRULE-02).
- **AC-5.7:** Order dibuat dalam satu transaksi: baris order + reservation stok + snapshot harga, diskon, dan ongkir (BRULE-29, BRULE-02); kegagalan di tengah tidak meninggalkan data setengah jadi (AC-17).
- **AC-5.8:** Kegagalan validasi menampilkan alasan jelas per item/baris (AC-17).
- **AC-5.9:** Aturan agen (harga agen, minimum order) divalidasi ulang di checkout; implementasi berupa rule yang menyala saat modul agen aktif (BRULE-11/12 — data agen penuh menyusul PBI-11, Sprint 4, sesuai baseline sprint FSD 4.5).

## Epic 6: PBI-06 — Payment Webhook Reconciliation

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/6-1-payment-webhook-reconciliation.md`.

### Story 6.1: PaymentGatewayPort dan Status Payment

As a pelanggan,
I want mendapat instruksi bayar online untuk order saya,
So that saya bisa membayar dengan aman.

**Sprint:** 2 · **SP:** 3 · **PIC:** Sukma — Auth, Payment & Fulfillment · **Bergantung pada:** 7.1

**Acceptance Criteria:**

- **AC-6.1:** Payment mengikuti initiated/pending/paid/failed/expired/cancelled/under_review/partially_refunded/refunded serta seluruh transisi FSD 5.3.3; browser redirect tidak menentukan paid.
- **AC-6.9:** Mock gateway menguji sukses/gagal/expired/duplikat, signature/replay invalid, mismatch, late payment, COD collected/settled/discrepancy; tanpa panggilan provider asli.

### Story 6.2: Webhook Terverifikasi dan Dedup

As a sistem pembayaran,
I want menerima webhook yang diverifikasi dan diproses sekali,
So that status paid dapat dipercaya.

**Sprint:** 2 · **SP:** 3 · **PIC:** Sukma — Auth, Payment & Fulfillment · **Bergantung pada:** 6.1

**Acceptance Criteria:**

- **AC-6.2:** Signature invalid atau event melewati replay window ditolak; referensi/amount tidak cocok → under_review dan reconciliation_items, bukan paid (SEC-06).
- **AC-6.3:** Event unik pada (provider, provider_event_id); duplikat tidak menggandakan order/payment atau efek stok (BRULE-06, AC-03).

### Story 6.3: Late Payment dan Expiry Payment

As a sistem pembayaran,
I want menangani pembayaran terlambat dan order kedaluwarsa,
So that order mati tidak hidup lagi dan stok kembali.

**Sprint:** 2 · **SP:** 2 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 6.2, 4.2

**Acceptance Criteria:**

- **AC-6.4:** Payment datang setelah order expired/cancelled → under_review; tidak menghidupkan ulang order atau memakai reservation yang sudah dilepas (FSD 5.3.3/5.3.7).
- **AC-6.6:** Expiry order yang belum paid melepaskan reservation secara idempotent (T-O04, PBI-04).

### Story 6.4: Settlement dan Discrepancy COD

As a admin keuangan,
I want mencatat setoran COD dan selisihnya,
So that COD baru dianggap paid saat dana diterima.

**Sprint:** 2 · **SP:** 2 · **PIC:** Sukma — Auth, Payment & Fulfillment · **Bergantung pada:** 6.1

**Acceptance Criteria:**

- **AC-6.7:** COD: awaiting_collection → collected saat delivered → settled bila dana diterima toko dan cocok, barulah payments.status paid; delivery_failed/RTS → failed. Selisih/belum disetor → discrepancy → settled hanya melalui rekonsiliasi (UC-007, FSD 5.3.3).

### Story 6.5: Rekonsiliasi Periodik dan Halaman Payment

As a owner,
I want melihat payment, event, dan selisih rekonsiliasi lalu menyelesaikannya,
So that laporan pembayaran cocok dengan provider.

**Sprint:** 2 · **SP:** 3 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 6.2, 6.4

**Acceptance Criteria:**

- **AC-6.5:** Rekonsiliasi periodik membandingkan provider/internal. Manual paid/penyelesaian selisih wajib approval owner, reason dan activity log (AKS-05).
- **AC-6.8:** Admin dapat melihat payment/event/COD settlement/reconciliation sesuai permission; transisi tidak valid ditolak server-side.

## Epic 7: PBI-07 — Order Invoice Cancellation Notification

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/7-1-order-invoice-cancellation-notification.md`.

### Story 7.1: Model Order dan State Machine

As a admin,
I want setiap order punya nomor unik dan status yang hanya berpindah sesuai aturan,
So that transaksi dapat ditelusuri tanpa status liar.

**Sprint:** 2 · **SP:** 2 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 18.2

**Acceptance Criteria:**

- **AC-7.1:** Order memiliki nomor referensi unik dan dapat ditelusuri end-to-end (BRULE-01).
- **AC-7.8:** Transisi status tidak valid ditolak server-side dengan pesan jelas (BRULE-28, AC-17).
- **AC-7.9:** Tidak ada status atau jalur untuk pre-order maupun Purchase Order (AC-16).

### Story 7.2: Konfirmasi, Invoice, dan Riwayat Order

As a pelanggan,
I want melihat konfirmasi, invoice, dan riwayat order saya,
So that saya punya bukti transaksi.

**Sprint:** 2 · **SP:** 3 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 7.1

**Acceptance Criteria:**

- **AC-7.2:** Halaman konfirmasi menampilkan ringkasan order + nomor invoice; invoice dapat dilihat dan dicetak dengan data snapshot (FR-016, UC-008).
- **AC-7.3:** Pelanggan melihat riwayat dan detail order miliknya saja; admin melihat seluruh order dengan filter status/waktu (FR-017, FSD 2.4 batas akses).
- **AC-7.4:** Harga, diskon, ongkir, dan subsidi pada order tampil sesuai snapshot dan tidak berubah mengikuti perubahan harga berikutnya (BRULE-02, AC-04).

### Story 7.3: Pembatalan Order

As a pelanggan atau admin,
I want membatalkan order pada status yang diizinkan,
So that pembatalan tidak merusak stok dan pembayaran.

**Sprint:** 2 · **SP:** 2 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 7.1, 4.2

**Acceptance Criteria:**

- **AC-7.5:** Pembatalan hanya diizinkan pada status yang diizinkan matriks; reservation dilepas; bila sudah dibayar, pembatalan menghasilkan jalur refund (FSD 5.3.2, FR-018).
- **AC-7.6:** Pembatalan setelah shipped mengikuti kebijakan retur kecuali owner memberi exception (BRULE-08).

### Story 7.4: Notifikasi Email Order

As a pelanggan,
I want mendapat email saat order dibuat, dibayar, dibatalkan,
So that saya tahu status order tanpa membuka web.

**Sprint:** 2 · **SP:** 1 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 7.1, 1.2

**Acceptance Criteria:**

- **AC-7.7:** Notifikasi email dikirim pada peristiwa order utama (order dibuat, dibayar, dibatalkan) melalui EmailPort dengan mock (FR-021, FSD 1.5).

## Epic 8: PBI-08 — Fulfillment and Tracking

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/8-1-fulfillment-and-tracking.md`.

### Story 8.1: Fulfillment Berurutan

As a admin operasional,
I want memproses order confirmed sampai shipped secara berurutan,
So that pengiriman terkendali.

**Sprint:** 3 · **SP:** 3 · **PIC:** Sukma — Auth, Payment & Fulfillment · **Bergantung pada:** 7.1, 6.4

**Acceptance Criteria:**

- **AC-8.1:** Admin memproses order confirmed (online sudah paid atau COD eligible dengan payment pending): confirmed → processing → packed → shipped → delivered; kegagalan memakai order_status delivery_failed dan shipment_status failed. COD tidak harus paid sebelum fulfillment. Guard/RTS mengikuti FSD 5.3.2–5.3.4; lompatan ditolak server-side (BRULE-28, AC-06, UC-012).
- **AC-8.2:** Langkah packing, pembuatan label, dan handover tercatat pada order (FR-019).
- **AC-8.7:** Fulfilled order tidak dapat dibatalkan jalur biasa; mengikuti kebijakan retur (BRULE-08, FSD 5.3.2).

### Story 8.2: Tracking dan Timeline Pengiriman

As a pelanggan,
I want melihat timeline pengiriman yang mudah dipahami,
So that saya tahu kapan paket tiba.

**Sprint:** 3 · **SP:** 2 · **PIC:** Sukma — Auth, Payment & Fulfillment · **Bergantung pada:** 8.1

**Acceptance Criteria:**

- **AC-8.3:** Pelanggan melihat status order dan timeline pengiriman dengan bahasa yang dapat dipahami (UC-009).
- **AC-8.4:** Nomor resi dapat diisi manual; polling tracking memakai TrackingPort dengan mock bila API provider belum tersedia (FR-020, FSD 1.5, OQ-02).
- **AC-8.5:** Setiap perubahan status fulfillment tercatat dan memicu notifikasi pelanggan (FR-021, via PBI-07).
- **AC-8.6:** Pengiriman COD gagal masuk proses rekonsiliasi dan pengembalian barang (RTS) (BRULE-10).

## Epic 9: PBI-09 — Inventory Movement Opname Low Stock

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/9-1-inventory-movement-opname-low-stock.md`.

### Story 9.1: Riwayat Movement Stok

As a admin,
I want melihat dan memfilter riwayat movement per SKU,
So that setiap perubahan stok dapat dijelaskan.

**Sprint:** 3 · **SP:** 2 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 4.1

**Acceptance Criteria:**

- **AC-9.1:** Semua perubahan stok terjadi melalui movement append-only dengan reason (FR-023); baris movement tidak dapat diedit atau dihapus.
- **AC-9.2:** Riwayat movement per SKU dapat dilihat dan difilter (UC-011).
- **AC-9.6:** Saldo tetap tidak negatif pada seluruh jalur (BRULE-03, AC-07).

### Story 9.2: Stock Opname dengan Approval

As a admin,
I want melakukan stock opname dan mengajukan variance,
So that selisih stok dikoreksi secara terkendali.

**Sprint:** 3 · **SP:** 4 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 9.1

**Acceptance Criteria:**

- **AC-9.3:** Stock opname berjalan: buat opname → input stok fisik → variance dihitung ulang oleh job (ARC-03) → pending_approval bila melewati threshold → keputusan owner → applied/rejected; applied saja menghasilkan movement ADJUST dan saldo berubah. Jalur cancelled tanpa mutasi saldo (FR-024, FSD 5.3.6, AKS-03).
- **AC-9.4:** Penyesuaian saldo hanya melalui movement dengan reason dan approval sesuai threshold (BRULE-23).
- **AC-9.7:** Opname yang ditolak tidak mengubah saldo (FR-024).

### Story 9.3: Low Stock Alert

As a admin,
I want daftar SKU yang stoknya menipis,
So that saya bisa restock tepat waktu.

**Sprint:** 3 · **SP:** 2 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 4.1, 18.2

**Acceptance Criteria:**

- **AC-9.5:** Low stock: threshold per SKU; job scan menghasilkan daftar SKU di bawah threshold (FR-025).

## Epic 10: PBI-10 — HPP and Pricing

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/10-1-hpp-and-pricing.md`.

### Story 10.1: Komponen dan Versi HPP

As a owner,
I want mengisi komponen HPP per SKU dengan versi berlaku tanggal,
So that biaya produk tercatat dan riwayatnya tidak hilang.

**Sprint:** 3 · **SP:** 3 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 2.2

**Acceptance Criteria:**

- **AC-10.1:** Komponen biaya per SKU dapat dikelola (bahan, operasional, komponen lain) (FR-026).
- **AC-10.2:** Versi HPP berlaku efektif tanggal dan tidak mengubah snapshot order lama (BRULE-14, FR-027, AC-04).
- **AC-10.9:** Semua perubahan harga dan HPP masuk activity log (BRULE-26).

### Story 10.2: Pricing Simulator dan Margin Guard

As a owner,
I want mensimulasikan harga dan margin, dengan peringatan di bawah floor,
So that harga jual selalu menutup biaya.

**Sprint:** 3 · **SP:** 3 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 10.1

**Acceptance Criteria:**

- **AC-10.3:** Pricing simulator menghitung margin dan profit untuk harga/markup yang dicoba, berdasarkan versi HPP aktif (FR-028).
- **AC-10.5:** Harga yang berada di bawah floor / margin minimum memicu warning atau approval owner (BRULE-13, FR-030).

### Story 10.3: Harga Retail dan Price List Agen

As a owner,
I want menetapkan harga retail dan harga agen berreferensi versi HPP,
So that checkout memakai harga resmi.

**Sprint:** 3 · **SP:** 3 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 10.2

**Acceptance Criteria:**

- **AC-10.4:** Harga retail dan harga agen terdefinisi dengan referensi versi HPP (FR-029); harga agen baru efektif untuk checkout saat modul agen aktif (PBI-11, BRULE-11).

### Story 10.4: Profit Snapshot Order

As a owner,
I want snapshot HPP, fee, ongkir, promo, dan profit estimate per order,
So that profit operasional dapat diestimasi.

**Sprint:** 3 · **SP:** 4 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 10.1, 7.1

**Acceptance Criteria:**

- **AC-10.6:** Snapshot DAT-19 menyimpan HPP, payment fee, shipping subsidy, promo, shipping charged, actual shipping, biaya transaksi tersedia, contribution profit estimate dan is_complete; snapshot harga/diskon tetap pada order (FR-031, BRULE-02/15/17).
- **AC-10.7:** Contribution profit dihitung per unit transaksi sesuai rumus BRULE-15.
- **AC-10.8:** Profit dengan komponen biaya tidak lengkap ditandai estimate / HPP incomplete (BRULE-16).

## Epic 11: PBI-11 — Customer and Agent

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/11-1-customer-and-agent.md`.

### Story 11.1: Admin Pelanggan

As a admin,
I want melihat daftar pelanggan, riwayat order, dan mencatat catatan layanan,
So that layanan pelanggan konsisten.

**Sprint:** 4 · **SP:** 2 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 7.2

**Acceptance Criteria:**

- **AC-11.1:** Admin dapat melihat daftar pelanggan, riwayat order, dan mencatat catatan layanan (FR-032, UC-017).
- **AC-11.7:** Pelanggan hanya melihat data miliknya; agen tidak melihat data agen lain (FSD 2.4).

### Story 11.2: Pengajuan dan Status Agen

As a calon agen dan owner,
I want mengajukan diri sebagai agen dan diputuskan owner,
So that hanya agen sah yang mendapat harga agen.

**Sprint:** 4 · **SP:** 3 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 1.3

**Acceptance Criteria:**

- **AC-11.2:** Agen mengikuti pending/active/suspended/rejected dan seluruh transisi FSD 5.3.6. Admin boleh memeriksa data; hanya owner menetapkan status/level/price list/minimum order/periode efektif. Uji admin tidak dapat melakukan aksi owner tersebut (UC-018, AKS-02).
- **AC-11.3:** Agen dengan status selain active tidak memperoleh harga agen di storefront maupun checkout (FSD 2.4, BRULE-11).
- **AC-11.6:** Perubahan status dan level agen tercatat di activity log (BRULE-26).

### Story 11.3: Level Agen dan Checkout Agen

As a agen active,
I want berbelanja dengan harga level saya dan minimum order yang divalidasi,
So that saya mendapat harga sesuai kesepakatan.

**Sprint:** 4 · **SP:** 3 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 11.2, 10.3

**Acceptance Criteria:**

- **AC-11.4:** Level agen dan price list efektif per level dapat dikelola dengan referensi harga PBI-10 (FR-033, BRULE-11).
- **AC-11.5:** Checkout agen memakai harga agen dan memvalidasi minimum order (BRULE-12, FR-034) — menyalakan rule yang disiapkan di PBI-05.

## Epic 12: PBI-12 — Return Refund Replacement

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/12-1-return-refund-replacement.md`.

### Story 12.1: Pengajuan Retur dengan Bukti

As a pelanggan,
I want mengajukan retur dengan alasan dan foto dalam window,
So that barang bermasalah dapat diselesaikan.

**Sprint:** 4 · **SP:** 3 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 8.2

**Acceptance Criteria:**

- **AC-12.1:** Retur hanya dapat diajukan dalam return window untuk order yang eligible, dengan alasan (FR-035, BRULE-19).
- **AC-12.2:** Evidence dapat diwajibkan; admin dapat meminta informasi tambahan (BRULE-20, UC-014).
- **AC-12.8:** Return window yang lewat menutup pengajuan baru secara otomatis (job, BRULE-19).

### Story 12.2: Review Retur dan Status

As a admin,
I want menyetujui, menolak, atau meminta bukti tambahan,
So that keputusan retur konsisten dan terjejak.

**Sprint:** 4 · **SP:** 3 · **PIC:** Sukma — Auth, Payment & Fulfillment · **Bergantung pada:** 12.1

**Acceptance Criteria:**

- **AC-12.3:** Admin meninjau pengajuan: setujui, tolak, atau minta bukti tambahan (UC-015).
- **AC-12.7:** Status retur mengikuti matriks FSD 5.3.5; transisi invalid ditolak server-side (BRULE-28).
- **AC-12.9:** Pelanggan melihat status retur miliknya; admin melihat seluruh retur dengan filter (FSD 2.4).
- **AC-12.10:** Semua keputusan retur dan refund masuk activity log (BRULE-26).

### Story 12.3: Inspeksi dan Restock

As a admin gudang,
I want menginspeksi barang retur sebelum restock,
So that stok hanya bertambah dari barang layak.

**Sprint:** 4 · **SP:** 2 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 12.2, 9.1

**Acceptance Criteria:**

- **AC-12.4:** Inspeksi menentukan layak/tidak; restock hanya terjadi setelah inspeksi menetapkan layak (BRULE-21, FR-036).

### Story 12.4: Refund Terkendali

As a owner,
I want memproses refund parsial/penuh tanpa melebihi nominal terbayar,
So that uang keluar tidak berlebih.

**Sprint:** 4 · **SP:** 3 · **PIC:** Sukma — Auth, Payment & Fulfillment · **Bergantung pada:** 12.2, 6.5

**Acceptance Criteria:**

- **AC-12.5:** Total refunds processing + succeeded per payment tidak melebihi eligible paid amount, termasuk refund parsial/concurrent. Refund meminta reason/konfirmasi dan approval owner di atas threshold (AKS-04). Provider dipanggil di luar transaksi DB; guard/ledger atomic. failed masuk rekonsiliasi lalu retry idempotent ke processing (FSD 5.3.3, BRULE-07, AC-05).

### Story 12.5: Replacement

As a pelanggan,
I want menerima barang pengganti,
So that masalah selesai tanpa refund.

**Sprint:** 4 · **SP:** 2 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 12.3, 8.1

**Acceptance Criteria:**

- **AC-12.6:** Replacement memiliki referensi order, shipment, dan movement tersendiri (BRULE-22).

## Epic 13: PBI-13 — Promo and Attribution

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/13-1-promo-and-attribution.md`.

### Story 13.1: Kelola Voucher

As a owner,
I want membuat voucher diskon dan gratis ongkir dengan periode, kuota, minimum belanja, target,
So that promosi terkontrol.

**Sprint:** 4 · **SP:** 3 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 2.1

**Acceptance Criteria:**

- **AC-13.1:** Voucher dan subsidi ongkir dapat dibuat dengan periode, kuota total, kuota per pengguna, minimum belanja, dan target produk/kategori (FR-011, BRULE-18, UC-019).
- **AC-13.7:** Perubahan promosi masuk activity log (BRULE-26).

### Story 13.2: Validasi Voucher di Checkout

As a pelanggan,
I want memakai voucher yang sah saat checkout,
So that diskon saya benar dan kuota tidak jebol.

**Sprint:** 4 · **SP:** 3 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 13.1, 5.4

**Acceptance Criteria:**

- **AC-13.2:** Kebijakan stacking dari setting `promo.max_vouchers` (fixture PRD §12A: maks. 1 voucher diskon item + 1 voucher `free_shipping`) ditegakkan; uji kombinasi yang diizinkan dan ditolak (BRULE-18, UC-019).
- **AC-13.3:** Voucher divalidasi penuh saat checkout; pengurangan kuota bersifat atomic sehingga tidak oversubscribed saat banyak checkout bersamaan (FR-011, AC-17, BRULE-29).

### Story 13.3: Atribusi Campaign

As a owner,
I want sumber campaign tersimpan di session dan order,
So that efektivitas promosi terukur.

**Sprint:** 4 · **SP:** 2 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 5.4

**Acceptance Criteria:**

- **AC-13.4:** Parameter campaign tersimpan pada session dan ditulis ke order saat checkout bila ada (FR-038, UC-020, AC-11).
- **AC-13.5:** Order tanpa parameter dikelompokkan Direct/Unknown (BRULE-24).
- **AC-13.6:** Rekap voucher dan sumber per order tersedia untuk konsumsi analytics (PBI-14) (AC-11).

## Epic 14: PBI-14 — Analytics and Report

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/14-1-analytics-and-report.md`.

### Story 14.1: Read Model Metrik dan Uji Metric Dictionary

As a owner,
I want angka metrik dihitung dari satu definisi,
So that dashboard dapat dipercaya.

**Sprint:** 5 · **SP:** 4 · **PIC:** Sukma — Auth, Payment & Fulfillment · **Bergantung pada:** 10.4, 12.4, 13.3

**Acceptance Criteria:**

- **AC-14.3:** Angka konsisten dengan sumber order, inventory, retur, dan attribution; profit dengan komponen tidak lengkap tetap ditandai estimate / HPP incomplete (BRULE-15, BRULE-16).
- **AC-14.8:** Angka diuji terhadap metric dictionary dan 4 contoh transaksi PRD §12A: basis paid/settled, refund pada periode refund, shipping charged dipisah, denominator AOV, filter waktu Asia/Jakarta, label estimate/incomplete (BRULE-25/30, ARC-P06).

### Story 14.2: Dashboard KPI dan Drill Down

As a owner,
I want dashboard KPI dengan filter periode dan drill down di smartphone,
So that keputusan berbasis data dari mana saja.

**Sprint:** 5 · **SP:** 4 · **PIC:** Fernandito — Order, Pricing & Agent · **Bergantung pada:** 14.1

**Acceptance Criteria:**

- **AC-14.1:** Dashboard menampilkan metrik: omzet operasional, jumlah order, AOV, HPP/COGS estimate, contribution profit estimate, stok, retur, produk, dan sumber campaign (FR-040, AC-08, FSD 1.2).
- **AC-14.2:** Metrik mendukung filter periode dan drill down ke detail yang menunjang angka tersebut (UC-022).
- **AC-14.6:** Dashboard dan laporan usable dari smartphone (NFR-01, AC-15, FSD 5.4.2).
- **AC-14.7:** Akses analytics hanya untuk admin/owner sesuai permission (FSD 2.4, AC-14).

### Story 14.3: Laporan Sumber Campaign

As a owner,
I want melihat performa per sumber campaign termasuk Direct/Unknown,
So that saya tahu kanal mana yang efektif.

**Sprint:** 5 · **SP:** 2 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 14.1

**Acceptance Criteria:**

- **AC-14.4:** Sumber campaign menampilkan kelompok termasuk Direct/Unknown untuk order tanpa parameter (BRULE-24).

### Story 14.4: Ekspor Laporan CSV

As a admin,
I want mengekspor tabel laporan ke CSV,
So that data dapat diolah di luar sistem.

**Sprint:** 5 · **SP:** 3 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 14.1

**Acceptance Criteria:**

- **AC-14.5:** Export CSV tersedia dari tampilan dashboard/tabel (FR-041, AC-13); ekspor besar berjalan sebagai job async (ARC-03) dan hasil dapat diunduh.

## Epic 15: PBI-15 — Settings Permission Audit Security

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/15-1-settings-permission-audit-security.md`.

### Story 15.1: Halaman Settings Owner

As a owner,
I want mengubah setting kebijakan toko,
So that kebijakan dapat diganti tanpa ubah kode.

**Sprint:** 5 · **SP:** 3 · **PIC:** Faza — Cart, Checkout & Promo · **Bergantung pada:** 18.2

**Acceptance Criteria:**

- **AC-15.1:** Owner mengelola setting PRD §12A (COD, threshold opname, return window, floor margin, stacking, nilai keamanan) melalui halaman Settings; nilai seed adalah fixture dev, bukan nilai produksi (UC-023, FR-042).
- **AC-15.7:** Semua perubahan konfigurasi dan permission masuk activity log (BRULE-26).
- **AC-15.8:** Error tetap jelas; operasi konfigurasi kritis atomic (AC-17).

### Story 15.2: Permission Granular

As a owner,
I want mengatur permission per fungsi untuk admin,
So that admin hanya bisa yang ditugaskan.

**Sprint:** 5 · **SP:** 2 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 1.3

**Acceptance Criteria:**

- **AC-15.2:** Permission granular per fungsi operasional dapat diatur untuk role admin (FR-003, AC-14); admin tidak otomatis memperoleh hak mengubah role, secret, atau kebijakan owner (FSD 2.4).

### Story 15.3: Viewer Activity Log

As a owner,
I want melihat activity log dengan filter,
So that semua perubahan kritis dapat diaudit.

**Sprint:** 5 · **SP:** 1 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 1.2

**Acceptance Criteria:**

- **AC-15.3:** Activity log menampilkan perubahan kritis (produk, harga, order, inventory, konfigurasi, permission) dengan filter objek/pengguna/waktu (BRULE-26, FR-042).

### Story 15.4: Verifikasi Security Baseline dan Backup

As a owner,
I want keamanan aplikasi diverifikasi dan data dapat dipulihkan,
So that risiko kebocoran dan kehilangan data rendah.

**Sprint:** 5 · **SP:** 2 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 15.2

**Acceptance Criteria:**

- **AC-15.4:** Security baseline SEC-01..SEC-14 diterapkan dan diverifikasi pada seluruh fitur (FSD 5.5).
- **AC-15.5:** HTTPS, password hash adaptif, secure cookie, dan CSRF aktif di seluruh aplikasi (NFR-02).
- **AC-15.6:** Backup database terjadwal dan prosedur restore teruji (NFR-06).

## Epic 16: PBI-16 — Social API Integration

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/16-1-social-api-integration.md`.

### Story 16.1: Campaign Link Manual dan SocialPublisherPort

As a Admin Operasional,
I want mendapat campaign link untuk publikasi manual,
So that promosi tetap jalan tanpa izin API.

**Sprint:** Stabilisasi · **SP:** 3 · **PIC:** Vito — Catalog & Inventory · **Bergantung pada:** 13.3

**Acceptance Criteria:**

- **AC-16.1:** SocialPublisherPort tersedia dengan implementasi mock untuk pengembangan (FSD 1.5, DoR butir 7).
- **AC-16.3:** Bila izin/kunci API resmi belum dikonfirmasi owner, fitur tampil disabled dengan penjelasan dan tidak ada panggilan keluar (OQ-11, FSD 1.5).
- **AC-16.4:** Admin Operasional dengan permission dapat memicu publikasi; tanpa izin API, tersedia campaign link untuk publikasi manual. Aktivitas/result dicatat; permission check server-side (UC-021, BRULE-26).

### Story 16.2: Publikasi Asinkron dan Riwayat

As a Admin Operasional,
I want publikasi berjalan di background dan hasilnya tercatat,
So that kegagalan sosial tidak mengganggu transaksi.

**Sprint:** Stabilisasi · **SP:** 2 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 16.1

**Acceptance Criteria:**

- **AC-16.2:** Publikasi campaign berjalan asinkron melalui job; kegagalan publikasi tidak mempengaruhi transaksi inti (FR-039, ARC-03, ARC-P04).
- **AC-16.5:** Hasil publikasi (sukses/gagal) tersimpan dan dapat dilihat admin (UC-021).
- **AC-16.6:** Integrasi asli hanya diaktifkan setelah owner memasang kredensial API resmi (OQ-11).

## Epic 18: PBI-18 — Background Processing Infrastructure

Sumber detail PBI (tasks lama, dev notes, DoD): `_bmad-output/implementation-artifacts/pbi-source/18-1-background-processing-infrastructure.md`.

### Story 18.1: Queue, Worker, dan Log Kegagalan Job

As a sistem,
I want antrian job dengan retry dan log kegagalan,
So that proses asinkron andal dan kegagalannya dapat ditelusuri.

**Sprint:** 1 · **SP:** 3 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 0.1

**Acceptance Criteria:**

- **AC-18.1:** Terdapat antrian pekerjaan + worker dengan mekanisme retry dan isolasi kegagalan (ARC-03).
- **AC-18.4:** Kegagalan job tercatat dan dapat ditelusuri (NFR-12): nama job, referensi objek, error, jumlah percobaan.
- **AC-18.5:** Infrastruktur berjalan tanpa koneksi layanan eksternal (mode mock sesuai FSD 1.5).

### Story 18.2: Idempotensi Job, Scheduler, dan Settings

As a sistem,
I want job idempotent, registry job terjadwal, dan setting kebijakan yang ter-seed,
So that job tidak menggandakan efek dan semua story membaca kebijakan dari satu sumber.

**Sprint:** 1 · **SP:** 3 · **PIC:** Alan — Tech Lead & Platform · **Bergantung pada:** 18.1

**Acceptance Criteria:**

- **AC-18.2:** Setiap job idempotent: eksekusi ulang dengan kunci yang sama tidak menduplikasi efek (BRULE-06).
- **AC-18.3:** Pekerjaan terjadwal tersedia: expiry reservation (BRULE-04), scan low stock, penutupan return window, rekonsiliasi, export job (antarmuka untuk PBI-06/09/12/14).
- **AC-18.6:** Operasi job yang menyentuh order/stock/payment/refund menggunakan transaction boundary (BRULE-29).

## Final Validation

- 57 story (PBI-01..16, PBI-18) menggantikan 17 story PBI 2026-11-25; setiap AC lama (133) dipetakan ke tepat satu story; story 0.1 (Epic 0 Fondasi Proyek) menambah AC-S.1..S.4 (scaffold, AD-8/9/13) tanpa fitur baru; Story 2.1 memecah AC-2.8 (kategori/produk) dari 2.2 (SKU/media).
- SP per sprint sama dengan baseline FSD 4.5: S1 34, S2 39, S3 26, S4 29, S5 21; Stabilisasi PBI-16 (Could) 5. PBI-17 Won't tanpa story.
- Dependensi hanya ke story di sprint sama atau sebelumnya; dependensi lintas modul memakai kontrak progresif AD-14.
- Readiness: PASS (2026-11-28); penugasan tim di `../implementation-artifacts/team-sprint-plan.md`.
