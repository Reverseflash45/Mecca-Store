---
id: "5-2"
title: "Ongkir via ShippingPort Mock"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 3 SP
sprint: "8"
assignee: "Alan — Tech Lead & Platform"
depends_on: ["18.2"]
inputDocuments:
  - _bmad-output/planning-artifacts/epics.md
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - _bmad-output/implementation-artifacts/pbi-source/5-1-checkout-shipping-cod.md
---

# Story 5.2 — Ongkir via ShippingPort Mock

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Epic | PBI-05 — Checkout Shipping COD |
| Sprint | 8 |
| Estimasi | 3 SP |
| PIC | Alan — Tech Lead & Platform |
| Desainer Figma (reviewer UI) | Faza (FR-012) |
| Bergantung pada | 18.2 |

## Story

As a pelanggan,
I want melihat pilihan kurir dan ongkir berdasarkan berat dan tujuan,
So that saya bisa memilih pengiriman.

## Acceptance Criteria

1. **AC-5.4** Pilihan pengiriman dihitung dari berat dan tujuan melalui ShippingPort; bila provider belum dipilih, adapter mock menyediakan tarif (FR-012, FSD 1.5).

## Tasks

- [ ] `ShippingPort::quote` + `MockShipping` dari `shipping.mock_rates` (AD-11)
- [ ] Pembulatan berat ke atas per kg; EXPRESS ×1,5
- [ ] Test tarif area sama/beda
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
