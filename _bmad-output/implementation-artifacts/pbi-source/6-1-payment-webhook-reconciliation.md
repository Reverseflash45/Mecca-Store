---
id: "6-1"
title: "Payment Webhook Reconciliation"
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

# Story PBI-06 — Payment Webhook Reconciliation

| Meta | Nilai |
|---|---|
| Status | Ready for Dev |
| Prioritas | Must |
| Estimasi | 13 SP |
| Sprint | 2 |
| Referensi FSD | UC-006, UC-007; FR-014, FR-015; BRULE-05, BRULE-06, BRULE-28, BRULE-29; SEC-06; AC-03; FSD 5.3.3; ARC-03 |

## Story
Sebagai sistem pembayaran, saya ingin memproses pembayaran online melalui webhook yang
terverifikasi dan rekonsiliasi periodik, sehingga status pembayaran dapat dipercaya dan
tidak terjadi penggandaan transaksi.

## Referensi FSD
- **UC-006** Memproses Pembayaran Online (FSD 2.5); aktor pendukung Payment Gateway.
- **FR-014** Online Payment — instruksi pembayaran, status transaksi per order.
- **FR-015** Webhook and Reconciliation — verifikasi webhook, idempotency, rekonsiliasi periodik.
- **BRULE-05** status paid hanya dari event terverifikasi atau rekonsiliasi; **BRULE-06** idempotensi
  webhook; **BRULE-28** transisi status valid; **BRULE-29** transaction boundary.
- **SEC-06** Payment (FSD 5.5): signature, replay protection, amount/reference, dedup; SEC-08 adalah upload.
- **FSD 5.3.3** status payment/COD/refund/reconciliation; **T-O04** expired → release.
- Payment provider belum final (FSD 6.3 pertanyaan 2); mock sesuai FSD 1.5.

## Acceptance Criteria
1. Payment mengikuti initiated/pending/paid/failed/expired/cancelled/under_review/partially_refunded/refunded serta seluruh transisi FSD 5.3.3; browser redirect tidak menentukan paid.
2. Signature invalid atau event melewati replay window ditolak; referensi/amount tidak cocok → under_review dan reconciliation_items, bukan paid (SEC-06).
3. Event unik pada (provider, provider_event_id); duplikat tidak menggandakan order/payment atau efek stok (BRULE-06, AC-03).
4. Payment datang setelah order expired/cancelled → under_review; tidak menghidupkan ulang order atau memakai reservation yang sudah dilepas (FSD 5.3.3/5.3.7).
5. Rekonsiliasi periodik membandingkan provider/internal. Manual paid/penyelesaian selisih wajib approval owner, reason dan activity log (AKS-05).
6. Expiry order yang belum paid melepaskan reservation secara idempotent (T-O04, PBI-04).
7. COD: awaiting_collection → collected saat delivered → settled bila dana diterima toko dan cocok, barulah payments.status paid; delivery_failed/RTS → failed. Selisih/belum disetor → discrepancy → settled hanya melalui rekonsiliasi (UC-007, FSD 5.3.3).
8. Admin dapat melihat payment/event/COD settlement/reconciliation sesuai permission; transisi tidak valid ditolak server-side.
9. Mock gateway menguji sukses/gagal/expired/duplikat, signature/replay invalid, mismatch, late payment, COD collected/settled/discrepancy; tanpa panggilan provider asli.

## Tasks
- [ ] PaymentGatewayPort + MockPaymentGateway (sukses/gagal/expired/duplikat) (FSD 1.5).
- [ ] Endpoint webhook: raw body + signature/replay/amount/reference validation + unique (provider, provider_event_id), simpan event lalu balas cepat/proses async (SEC-06, ARC-P03).
- [ ] COD settlement dan discrepancy reconciliation mengikuti AC-7; uji COD tetap pending sampai settled dan approval AKS-05 untuk resolusi manual.
- [ ] Model transaksi pembayaran + status machine sesuai FSD 5.3.3 (BRULE-28).
- [ ] Job rekonsiliasi periodik di atas infrastruktur PBI-18; penandaan selisih (FR-015).
- [ ] Integrasi expiry payment → cancel + release reservation (T-O04).
- [ ] Halaman admin: status pembayaran + log event webhook.
- [ ] Test: duplikat webhook, tanda tangan tidak valid, expired, drift rekonsiliasi, transisi invalid.

## Dev Notes
- Adapter mengikuti provider final (FSD 6.3 pertanyaan 2); mock tidak memutuskan provider. Kontrak port perlu dilengkapi sebelum implementasi
  dipasang (ARC prinsip pemisahan provider, FSD 5.1.3).
- Tidak ada penyimpanan kredensial kartu — hanya referensi transaksi gateway (SEC-06). Panggilan provider di luar transaksi database (ARC-P02).
- Refund melebihi nominal terbayar diblokir di PBI-12 (BRULE-07, AC-05).

## Definition of Ready — historical checklist (superseded)

> **DoR aktual: PASS (2026-11-28)**: B-01 → AD-8; B-02 → AD-11/AD-12/AD-14 dan tabel kontrak `architecture.md`; B-03/B-04 → fixture dev PRD §12A. PaymentGatewayPort dan event payment sesuai tabel kontrak architecture.md (AD-11/AD-12). Checklist di bawah historis.

### Catatan historis
- [x] Nilai, aktor, outcome jelas (BR-03, UC-006).
- [x] AC jelas, terukur, dapat diuji (9 butir, termasuk AC-03).
- [x] Alur utama + exception jelas (UC-006, FSD 5.3.3).
- [x] Rule, data, dependency diketahui (FR-014/015, PBI-04/PBI-18, PBI-07 order).
- [x] Estimasi 13 SP, Must, Sprint 2 (FSD 4.4).
- [x] UI admin flow tersedia (FSD 5.4).
- [x] API eksternal (gateway) punya mock/fallback (FSD 1.5, OQ-01).
- [x] DoD dipahami.
- [x] Tanpa blocker (mock menutup ketergantungan provider).

## Definition of Done (FSD 4.7) — cek saat pengembangan
- [ ] Semua AC lolos dan teruji (AC-03 wajib).
- [ ] Kode lolos review dan quality gate.
- [ ] Idempotensi + transaction boundary dipatuhi (BRULE-06, BRULE-29).
- [ ] Transisi status mematuhi matriks FSD 5.3 (BRULE-28).
- [ ] Security baseline pembayaran diperiksa (SEC-06, FSD 6.4).
- [ ] Migration bersih dari nol; dokumentasi endpoint webhook diperbarui.

## BMAD Readiness Result

**Ready for Dev:** PASS (2026-11-28) — lihat `../../planning-artifacts/implementation-readiness.md`.
