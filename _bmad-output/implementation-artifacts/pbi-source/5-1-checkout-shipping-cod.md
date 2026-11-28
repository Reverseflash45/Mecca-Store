---
id: "5-1"
title: "Checkout Shipping COD"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 13 SP
sprint: "2"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-05 — Checkout Shipping COD

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 13 SP |
| Sprint | 2 |
| Referensi FSD | UC-005, UC-007; FR-010, FR-012, FR-013; BRULE-02, BRULE-09, BRULE-11, BRULE-12, BRULE-29; AC-01; DAT-17, DAT-18 |

## Story
Sebagai pelanggan atau agen, saya ingin checkout yang memvalidasi cart, alamat, pengiriman,
promo, dan aturan agen, lalu memilih pembayaran online atau COD, sehingga order terbentuk
dari data yang valid.

## Referensi FSD
- **UC-005** Melakukan Checkout (FSD 2.5); pendukung Inventory, Shipping, Promotion.
- **UC-007** Membuat Order COD (FSD 2.5) — aturan risiko dan layanan COD.
- **FR-010** Checkout Validation; **FR-012** Shipping Rate; **FR-013** Cash on Delivery.
- **BRULE-02** snapshot harga/diskon/ongkir di order; **BRULE-09** kelayakan COD (coverage, nilai maksimum,
  produk, profil); **BRULE-11/12** harga agen aktif + minimum order divalidasi ulang;
  **BRULE-29** transaction boundary.
- **AC-01** alur belanja end-to-end dari smartphone; **AC-17** kegagalan jelas dan atomic.
- Provider pengiriman belum final (FSD 6.3 pertanyaan 4) → ShippingPort + mock adapter (FSD 1.5 butir 1).

## Acceptance Criteria
1. Checkout hanya dapat dijalankan dari cart tidak kosong oleh pengguna yang telah masuk atau
   identitas wajib yang diisikan (UC-005 prasyarat).
2. Alamat pengiriman dapat dipilih dari alamat tersimpan atau diisi baru (UC-005; FR-002).
3. Sistem memvalidasi ulang SKU, jumlah, harga, promo, dan aturan agen sebelum order dibuat (UC-005; BRULE-02).
4. Pilihan pengiriman dihitung dari berat dan tujuan melalui ShippingPort; bila provider belum
   dipilih, adapter mock menyediakan tarif (FR-012, FSD 1.5).
5. COD hanya dapat dipilih bila memenuhi aturan: coverage wilayah, nilai maksimum, kelayakan produk,
   dan profil pengguna (FR-013, BRULE-09, UC-007).
6. Ringkasan order ditampilkan dan dikonfirmasi sebelum order dibentuk (UC-005).
7. Order dibuat dalam satu transaksi: baris order + reservation stok + snapshot harga, diskon,
   dan ongkir (BRULE-29, BRULE-02); kegagalan di tengah tidak meninggalkan data setengah jadi (AC-17).
8. Kegagalan validasi menampilkan alasan jelas per item/baris (AC-17).
9. Aturan agen (harga agen, minimum order) divalidasi ulang di checkout; implementasi berupa rule
   yang menyala saat modul agen aktif (BRULE-11/12 — data agen penuh menyusul PBI-11, Sprint 4,
   sesuai baseline sprint FSD 4.5).

## Tasks
- [ ] Pipeline validasi checkout: cart → SKU/stok → harga snapshot → promo → alamat → pengiriman → metode bayar.
- [ ] ShippingPort + MockShippingProvider (tarif dari konfigurasi) (FR-012, FSD 1.5).
- [ ] COD eligibility service berbasis konfigurasi toko (coverage, nilai maks, kelayakan) (BRULE-09).
- [ ] Pembentukan draft order transaksional + reservation (koordinasi PBI-04) (BRULE-29).
- [ ] UI checkout mobile-first bertahap: alamat → pengiriman → pembayaran → ringkasan → konfirmasi pesan (UC-005), loading/error per langkah. AKS-01 khusus price list/HPP, bukan checkout.
- [ ] Sambungan voucher: validasi dasar voucher di checkout (FR-011 antarmuka; aturan penuh PBI-13).
- [ ] Test: feature UC-005 (utama + exception), UC-007 (COD ditolak bila tidak layak), atomicity.

## Dev Notes
- Snapshot harga, diskon, ongkir, subsidi ongkir ditulis saat order dibuat (BRULE-02, FR-031
  memperluas dengan HPP di PBI-10 — Sprint 3).
- Agen: BRULE-11/12 diimplementasikan sebagai rule; bila PBI-11 belum aktif, semua pembeli diperlakukan
  retail (baseline sprint FSD 4.5 menempatkan agen di Sprint 4).
- Order model penuh (invoice, pembatalan, notifikasi) di PBI-07; story ini menghasilkan order draft +
  baris + snapshot yang dipakai PBI-07.

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. PriceQuote/PromotionEvaluator default AD-14; COD, ongkir, stacking dari PRD §12A. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-03, UC-005).
- [x] AC jelas, terukur, dapat diuji (9 butir).
- [x] Alur utama + alternatif/exception jelas (UC-005, UC-007).
- [x] Rule, data, dependency diketahui (FR-010/012/013, DAT-17/18, PBI-04; mock untuk provider).
- [x] Estimasi 13 SP, Must, Sprint 2 (FSD 4.4).
- [x] UI flow checkout tersedia (FSD 5.4, AKS-01).
- [x] API eksternal (shipping) punya mock/fallback (FSD 1.5, OQ-02).
- [x] DoD dipahami.
- [x] Tanpa blocker (provider belum final ditangani mock; tidak menghambat kontrak).

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji (AC-01 dapat ditunjukkan dari smartphone).
- [ ] Kode lolos review dan quality gate.
- [ ] Snapshot BRULE-02 dan transaksi BRULE-29 dipatuhi.
- [ ] Transisi status order mematuhi matriks FSD 5.3 (BRULE-28).
- [ ] Layar usable di smartphone (NFR-01).
- [ ] Error jelas dan atomic (AC-17).
- [ ] Migration + seed bersih dari nol.
- [ ] Security baseline terkait diperiksa (SEC-03/SEC-04, FSD 6.4).
- [ ] Dokumentasi endpoint checkout diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
