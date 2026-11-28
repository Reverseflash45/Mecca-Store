---
id: "5-4"
title: "Pembentukan Order Atomic"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 5 SP
sprint: "8"
assignee: "Faza — Cart, Checkout & Promo"
depends_on: ["5.1", "5.2", "5.3", "4.2", "7.1"]
inputDocuments:
  - _bmad-output/planning-artifacts/epics.md
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - _bmad-output/implementation-artifacts/pbi-source/5-1-checkout-shipping-cod.md
---

# Story 5.4 — Pembentukan Order Atomic

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Epic | PBI-05 — Checkout Shipping COD |
| Sprint | 8 |
| Estimasi | 5 SP |
| PIC | Faza — Cart, Checkout & Promo |
| Desainer Figma (reviewer UI) | Sukma (FR-010) |
| Bergantung pada | 5.1, 5.2, 5.3, 4.2, 7.1 |

## Story

As a pelanggan,
I want order dibuat sekali dari data tervalidasi,
So that order, reservasi, dan snapshot harga konsisten.

## Acceptance Criteria

1. **AC-5.3** Sistem memvalidasi ulang SKU, jumlah, harga, promo, dan aturan agen sebelum order dibuat (UC-005; BRULE-02).
2. **AC-5.7** Order dibuat dalam satu transaksi: baris order + reservation stok + snapshot harga, diskon, dan ongkir (BRULE-29, BRULE-02); kegagalan di tengah tidak meninggalkan data setengah jadi (AC-17).
3. **AC-5.8** Kegagalan validasi menampilkan alasan jelas per item/baris (AC-17).
4. **AC-5.9** Aturan agen (harga agen, minimum order) divalidasi ulang di checkout; implementasi berupa rule yang menyala saat modul agen aktif (BRULE-11/12 — data agen penuh menyusul PBI-11, Sprint 4, sesuai baseline sprint FSD 4.5).

## Tasks

- [ ] `PriceQuote` default (retail, HPP null) & `PromotionEvaluator` default (AD-14)
- [ ] Validasi ulang SKU/qty/harga; hook rule agen (no-op sampai 11.3)
- [ ] Satu transaksi: order + item snapshot + reserve via Contracts; event `OrderPlaced`
- [ ] Test rollback bila reservasi gagal; pesan per baris
- [ ] Feature test Pest per AC (`assertInertia` untuk halaman) (AD-13)

## Dev Notes

- Detail FSD, rule, dan tasks asli PBI: `../pbi-source/5-1-checkout-shipping-cod.md`. Ambil hanya bagian yang menyangkut AC story ini.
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
