---
id: "8-1"
title: "Fulfillment and Tracking"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 5 SP
sprint: "3"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-08 — Fulfillment and Tracking

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 5 SP |
| Sprint | 3 |
| Referensi FSD | UC-009, UC-012; FR-019, FR-020; BRULE-10, BRULE-28; AC-06; FSD 5.3.4 (status shipment) |

## Story
Sebagai admin operasional, saya ingin memproses fulfillment secara berurutan dan mengelola
pengiriman dengan tracking, sehingga order terkendali dari pembayaran hingga diterima dan
pelanggan dapat melacak statusnya.

## Referensi FSD
- **UC-012** Mengelola Order dan Fulfillment; **UC-009** Melacak Order (FSD 2.5).
- **FR-019** Fulfillment — alur packing, label, handover; **FR-020** Tracking — status shipment dan
  timeline; polling/manual bila API belum tersedia.
- **FSD 5.3.4** status shipment; **BRULE-28** transisi valid; **BRULE-10** pengiriman COD gagal masuk
  proses rekonsiliasi dan pengembalian (RTS).
- **AC-06** admin memproses fulfillment berurutan processing → shipped → delivered / failed.
- Provider shipping (OQ-02) → ShippingPort/TrackingPort + mock (FSD 1.5).

## Acceptance Criteria
1. Admin memproses order confirmed (online sudah paid atau COD eligible dengan payment pending): confirmed → processing → packed → shipped → delivered; kegagalan memakai order_status delivery_failed dan shipment_status failed. COD tidak harus paid sebelum fulfillment. Guard/RTS mengikuti FSD 5.3.2–5.3.4; lompatan ditolak server-side (BRULE-28, AC-06, UC-012).
2. Langkah packing, pembuatan label, dan handover tercatat pada order (FR-019).
3. Pelanggan melihat status order dan timeline pengiriman dengan bahasa yang dapat dipahami (UC-009).
4. Nomor resi dapat diisi manual; polling tracking memakai TrackingPort dengan mock bila API provider
   belum tersedia (FR-020, FSD 1.5, OQ-02).
5. Setiap perubahan status fulfillment tercatat dan memicu notifikasi pelanggan (FR-021, via PBI-07).
6. Pengiriman COD gagal masuk proses rekonsiliasi dan pengembalian barang (RTS) (BRULE-10).
7. Fulfilled order tidak dapat dibatalkan jalur biasa; mengikuti kebijakan retur (BRULE-08, FSD 5.3.2).

## Tasks
- [ ] Aksi fulfillment admin: pack, label, handover, ship, deliver, fail — dengan guard status (BRULE-28).
- [ ] Model shipment + timeline event per transisi (FSD 5.3.4).
- [ ] TrackingPort + MockTrackingProvider (resi manual + simulasi status) (FR-020).
- [ ] Halaman pelanggan: lacak order (status + timeline) (UC-009).
- [ ] Halaman admin: antrian fulfillment dengan filter status (UC-012).
- [ ] Alur COD gagal → rekonsiliasi + RTS (BRULE-10, FSD 5.3.3–5.3.4).
- [ ] Test: urutan fulfillment (AC-06), transisi invalid, COD gagal, tampilan tracking pelanggan.

## Dev Notes
- Timeline tracking hanya memperlihatkan event yang relevan pelanggan; detail internal (HPP, cost)
  tidak pernah tampil (FSD 2.4, SEC).
- Handover dan delivered dapat diisi manual oleh admin saat provider belum terintegrasi (FSD 1.5).

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. ShippingPort/TrackingPort mock sesuai architecture.md; commit stok COD pada ShipmentCreated. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-03, UC-012).
- [x] AC jelas, terukur, dapat diuji (7 butir).
- [x] Alur utama + exception jelas (UC-012, UC-009, FSD 5.3.4).
- [x] Rule, data, dependency diketahui (FR-019/020, PBI-07, PBI-18).
- [x] Estimasi 5 SP, Must, Sprint 3 (FSD 4.4).
- [x] UI flow tersedia (FSD 5.4, tabel layar sempit 5.4.2).
- [x] API eksternal (tracking) punya mock (OQ-02).
- [x] DoD dipahami.
- [x] Tanpa blocker.

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji (AC-06).
- [ ] Kode lolos review dan quality gate.
- [ ] Transisi status mematuhi matriks FSD 5.3 (BRULE-28); perubahan kritis tercatat (BRULE-26).
- [ ] Layar usable di smartphone (NFR-01).
- [ ] Error jelas, operasi atomic (AC-17).
- [ ] Migration bersih dari nol; dokumentasi endpoint fulfillment diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
