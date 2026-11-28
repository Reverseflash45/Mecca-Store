---
id: "12-1"
title: "Return Refund Replacement"
status: ready-for-dev
readiness: ready
priority: Must
estimate: 13 SP
sprint: "4"
stepsCompleted: ["story-created", "readiness-validation"]
inputDocuments:
  - _bmad-output/planning-artifacts/prds/prd-Mecca-Store-Marketplace-2026-11-25/prd.md
  - _bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/ARCHITECTURE-SPINE.md
  - FSD_Kelompok4.pdf
---

# Story PBI-12 — Return Refund Replacement

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 13 SP |
| Sprint | 4 |
| Referensi FSD | UC-014, UC-015; FR-035, FR-036, FR-037; BRULE-07, BRULE-19..BRULE-22, BRULE-26, BRULE-28; AC-05, AC-09; FSD 5.3.5 |

## Story
Sebagai pelanggan, saya dapat mengajukan retur dengan alasan dan bukti; sebagai admin, saya
meninjau retur, melakukan inspeksi, dan menyelesaikan refund atau replacement dengan restock
yang terkendali, sehingga retur tidak dapat disalahgunakan.

## Referensi FSD
- **UC-014** Mengajukan Retur; **UC-015** Meninjau Retur dan Menyelesaikan Refund (FSD 2.5).
- **FR-035** Return Request — window retur, alasan, evidence.
- **FR-036** Return Review and Inspection — review, inspeksi, restock terkendali.
- **FR-037** Refund and Replacement — refund gateway/manual atau replacement.
- **BRULE-07** refund tidak melebihi nominal eligible dari yang terbayar; **BRULE-19** retur hanya dalam
  return window dengan kondisi eligible; **BRULE-20** evidence dapat diwajibkan; **BRULE-21** restock
  hanya setelah inspeksi layak; **BRULE-22** replacement memiliki referensi order, shipment, movement
  tersendiri; **BRULE-26** log keputusan retur/refund; **BRULE-28** transisi valid.
- **FSD 5.3.5** status retur dan transisinya; **AC-05** refund ≤ terbayar; **AC-09** alur retur penuh.
- Job penutupan return window via PBI-18 (BRULE-19).

## Acceptance Criteria
1. Retur hanya dapat diajukan dalam return window untuk order yang eligible, dengan alasan (FR-035, BRULE-19).
2. Evidence dapat diwajibkan; admin dapat meminta informasi tambahan (BRULE-20, UC-014).
3. Admin meninjau pengajuan: setujui, tolak, atau minta bukti tambahan (UC-015).
4. Inspeksi menentukan layak/tidak; restock hanya terjadi setelah inspeksi menetapkan layak (BRULE-21, FR-036).
5. Total refunds processing + succeeded per payment tidak melebihi eligible paid amount, termasuk refund parsial/concurrent. Refund meminta reason/konfirmasi dan approval owner di atas threshold (AKS-04). Provider dipanggil di luar transaksi DB; guard/ledger atomic. failed masuk rekonsiliasi lalu retry idempotent ke processing (FSD 5.3.3, BRULE-07, AC-05).
6. Replacement memiliki referensi order, shipment, dan movement tersendiri (BRULE-22).
7. Status retur mengikuti matriks FSD 5.3.5; transisi invalid ditolak server-side (BRULE-28).
8. Return window yang lewat menutup pengajuan baru secara otomatis (job, BRULE-19).
9. Pelanggan melihat status retur miliknya; admin melihat seluruh retur dengan filter (FSD 2.4).
10. Semua keputusan retur dan refund masuk activity log (BRULE-26).

## Tasks
- [ ] Model retur + status machine sesuai FSD 5.3.5 + migrasi.
- [ ] Flow pengajuan pelanggan: pilih item, alasan, upload evidence privat (SEC-08: verifikasi isi, batas file, hapus EXIF, scan malware, signed URL dan otorisasi) (FR-035).
- [ ] Flow review admin: approve/reject/request info (UC-015).
- [ ] Flow inspeksi: hasil layak/tidak → restock movement atau tanpa restock (BRULE-21).
- [ ] Refund service: via PaymentGatewayPort (refund) atau manual record; guard jumlah eligible (BRULE-07, AC-05).
- [ ] Replacement: order terkait baru + shipment + movement (BRULE-22).
- [ ] Job penutupan window (PBI-18) (BRULE-19).
- [ ] Halaman pelanggan (status retur) + halaman admin retur (filter) (FSD 2.4).
- [ ] Activity log keputusan retur/refund (BRULE-26).
- [ ] Test: window, refund limit (AC-05), restock hanya setelah inspeksi, replacement referensi, transisi invalid.

## Dev Notes
- COD gagal kirim → RTS sudah di PBI-08 (BRULE-10); retur purnajual alurnya di story ini (FSD 5.3.5).
- Provider dipanggil di luar transaksi database; keputusan/ledger refund tetap atomic (ARC-P02, BRULE-29). Kegagalan provider → failed dan reconciliation_items, lalu retry ke processing dengan idempotency_key yang sama (FSD 5.3.3), bukan status pending yang tidak ada pada refunds.

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. Return window, bukti, ongkir retur, threshold refund dari PRD §12A; refund via event ReturnApproved. Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-06, UC-014/UC-015).
- [x] AC jelas, terukur, dapat diuji (10 butir).
- [x] Alur utama + exception jelas (UC-014, UC-015, FSD 5.3.5).
- [x] Rule, data, dependency diketahui (FR-035..037, PBI-04/PBI-06/PBI-18).
- [x] Estimasi 13 SP, Must, Sprint 4 (FSD 4.4).
- [x] UI flow tersedia (FSD 5.4).
- [x] API eksternal (refund gateway) punya mock (FSD 1.5).
- [x] DoD dipahami.
- [x] Tanpa blocker (durasi return window default konfigurasi, OQ-04).

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji (AC-05, AC-09).
- [ ] Kode lolos review dan quality gate.
- [ ] Idempotensi + transaction boundary dipatuhi (BRULE-06, BRULE-29).
- [ ] Transisi status mematuhi matriks FSD 5.3.5 (BRULE-28); log BRULE-26 lengkap.
- [ ] Layar usable di smartphone (NFR-01).
- [ ] Migration bersih dari nol; dokumentasi alur retur diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
