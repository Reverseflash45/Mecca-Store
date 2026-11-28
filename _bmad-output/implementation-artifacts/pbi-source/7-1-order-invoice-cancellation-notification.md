---
id: "7-1"
title: "Order Invoice Cancellation Notification"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 8 SP
sprint: "2"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-07 — Order Invoice Cancellation Notification

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 8 SP |
| Sprint | 2 |
| Referensi FSD | UC-008, UC-013; FR-016, FR-017, FR-018, FR-021; BRULE-01, BRULE-02, BRULE-08, BRULE-28; AC-04, AC-16; FSD 5.3.1–5.3.2 |

## Story
Sebagai pelanggan dan admin operasional, saya ingin order dengan nomor referensi unik,
konfirmasi beserta invoice, riwayat order dua sisi, pembatalan sesuai aturan, dan notifikasi,
sehingga setiap transaksi tercatat, terbukti, dan terkendali.

## Referensi FSD
- **UC-008** Melihat Konfirmasi Order dan Invoice; **UC-013** Membatalkan Order (FSD 2.5).
- **FR-016** Invoice and Receipt; **FR-017** Order Management; **FR-018** Order Cancellation;
  **FR-021** Notification (email peristiwa order utama).
- **BRULE-01** nomor referensi unik; **BRULE-02** snapshot tampil konsisten; **BRULE-08** pembatalan
  setelah shipped mengikuti kebijakan retur kecuali exception owner; **BRULE-28** transisi valid.
- **FSD 5.3.1–5.3.2** status order dan matriks transisi; **T-O04** expired.
- **AC-04** order lama mempertahankan snapshot; **AC-16** tanpa pre-order/Purchase Order.

## Acceptance Criteria
1. Order memiliki nomor referensi unik dan dapat ditelusuri end-to-end (BRULE-01).
2. Halaman konfirmasi menampilkan ringkasan order + nomor invoice; invoice dapat dilihat dan
   dicetak dengan data snapshot (FR-016, UC-008).
3. Pelanggan melihat riwayat dan detail order miliknya saja; admin melihat seluruh order dengan
   filter status/waktu (FR-017, FSD 2.4 batas akses).
4. Harga, diskon, ongkir, dan subsidi pada order tampil sesuai snapshot dan tidak berubah
   mengikuti perubahan harga berikutnya (BRULE-02, AC-04).
5. Pembatalan hanya diizinkan pada status yang diizinkan matriks; reservation dilepas; bila sudah
   dibayar, pembatalan menghasilkan jalur refund (FSD 5.3.2, FR-018).
6. Pembatalan setelah shipped mengikuti kebijakan retur kecuali owner memberi exception (BRULE-08).
7. Notifikasi email dikirim pada peristiwa order utama (order dibuat, dibayar, dibatalkan) melalui
   EmailPort dengan mock (FR-021, FSD 1.5).
8. Transisi status tidak valid ditolak server-side dengan pesan jelas (BRULE-28, AC-17).
9. Tidak ada status atau jalur untuk pre-order maupun Purchase Order (AC-16).

## Tasks
- [ ] Model order + baris order + invoice; generator nomor referensi unik (BRULE-01).
- [ ] Status machine order mengikuti matriks FSD 5.3.2 (server-side guard, BRULE-28).
- [ ] Halaman konfirmasi order + halaman invoice (print-friendly) (UC-008).
- [ ] Riwayat order pelanggan (hanya miliknya) + daftar/detail order admin dengan filter (FR-017).
- [ ] Layanan pembatalan per status: release reservation (PBI-04), jalur refund (antarmuka ke PBI-12) (FR-018).
- [ ] EmailPort + MockEmailSender + job notifikasi (PBI-18) (FR-021).
- [ ] Test: unik referensi, snapshot tidak berubah (AC-04), cancel per status, transisi invalid, notifikasi.

## Dev Notes
- Story ini merampungkan model order dari PBI-05 (draft + snapshot) menjadi order lifecycle penuh
  Sprint 2 (FSD 4.5): reservation → checkout → payment → order → invoice → cancel.
- Invoice berbasis data order, bukan dokumen terpisah yang bisa diedit (FR-016, BRULE-02).
- Retur dan refund penuh ada di PBI-12 (Sprint 4); di sini hanya jalur/antarmuka refund.

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. Transisi order hanya via listener/Action Order (AD-12); EmailPort dari PBI-01. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-03, UC-008/UC-013).
- [x] AC jelas, terukur, dapat diuji (9 butir).
- [x] Alur utama + alternatif/exception jelas (UC-008, UC-013, matriks transisi).
- [x] Rule, data, dependency diketahui (FR-016..018/021, PBI-05/PBI-04/PBI-18).
- [x] Estimasi 8 SP, Must, Sprint 2 (FSD 4.4).
- [x] UI flow konfirmasi/invoice/riwayat tersedia (FSD 5.4).
- [x] API eksternal (email) punya mock (FSD 1.5).
- [x] DoD dipahami.
- [x] Tanpa blocker.

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji (AC-04, AC-16).
- [ ] Kode lolos review dan quality gate.
- [ ] Transisi status mematuhi matriks FSD 5.3.2 (BRULE-28).
- [ ] Log perubahan kritis order (cancel, exception owner) sesuai BRULE-26.
- [ ] Layar usable di smartphone (NFR-01, AC-15).
- [ ] Error jelas, operasi atomic (AC-17).
- [ ] Migration + seed bersih dari nol; dokumentasi endpoint order diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
