# Implementation Readiness — Mecca Store Marketplace

Tanggal gate: 2026-11-28. Menggantikan verdict FAIL 2026-11-25 (riwayat ada di memlog PRD/arsitektur).

Pertanyaan gate: dapatkah developer membangun epic ini tanpa mengarang keputusan yang belum tercatat?

## Verdict: PASS

## Blocker sebelumnya dan penutupnya

| ID | Gap | Ditutup oleh |
|---|---|---|
| B-01 | Stack belum dipilih | Spine AD-8: Laravel 13 + Inertia 3/React 19 (starter kit React), PHP 8.4, MySQL 8.4 LTS, queue/scheduler driver database, Pest. Keputusan teknis pelengkap atas izin user 2026-11-28 |
| B-02 | Kontrak port, antar modul, fixture, DAG | AD-9..AD-14 + `architecture.md`: tabel kontrak port (payload, error, skenario mock), kontrak sinkron, katalog event, implementasi default |
| B-03 | Kebijakan PO (FSD 6.3 no. 3–8) | PRD §12A fixture dev berlabel bukan-produksi, di-seed sebagai Settings yang dapat diganti PO |
| B-04 | Metric dictionary (no. 9) | PRD §12A: definisi omzet/AOV/refund/HPP/profit/incomplete dan 4 contoh transaksi sebagai test acceptance |

## Temuan gate ini (sudah diperbaiki)

| Temuan | Perbaikan |
|---|---|
| Dependensi maju PBI-03 → PBI-04, PBI-02 → PBI-04 | AD-14: `StockAvailability` default dari seed, diganti PBI-04 |
| PBI-05 (Sprint 2) memakai Pricing (Sprint 3) dan Promo (Sprint 4) | AD-14: `PriceQuote` retail + HPP null, `PromotionEvaluator` tanpa diskon |
| Siklus PBI-10 ↔ PBI-11 | Arah tunggal PBI-10 → PBI-11 |
| PBI-13 mencantumkan PBI-14 sebagai dependensi | PBI-14 konsumen; PBI-13 tidak bergantung |
| Settings/audit/email dibutuhkan sejak Sprint 1, pemiliknya Sprint 5/2 | Dibuat di PBI-18/PBI-01, UI ditambah PBI-15/PBI-07 |
| TOTP/lockout menunggu keputusan | Usulan FSD 5.5 diadopsi sebagai nilai dev (PRD §12A) |
| Duplikasi jalur transisi order dan refund | AD-12: lintas modul hanya via event + listener pemilik |

## Catatan non-blocking

- Koreksi 2026-11-28 (cek papan Notion): artefak UX sudah ada di Figma — design system (T-06), komponen inti (T-07), prototipe storefront desktop/mobile (T-08, T-09); desain per FR-001..042 sedang diselesaikan di Notion Sprint 6. Story UI mengikuti frame Figma FR terkait, ditambah FSD 5.4 (UI-01..11, AKS-01..11) dan shadcn/ui; desainer Figma menjadi reviewer UI (kolom di story). Tambahkan link frame ke story saat Sprint 6 selesai.
- Penomoran sprint implementasi: Sprint 7–11 (= FSD 4.5 Sprint 1–5) + Sprint 12 Stabilisasi, melanjutkan papan Notion.
- FSD 6.3 no. 1, 2, 10, 11, 12 (domain, provider payment, kanal notifikasi, API sosial, tanggal UAS) tetap terbuka; ditutup mock/fallback dan tidak memblokir.
- Semua nilai §12A adalah fixture dev. Product Owner perlu meninjau sebelum UAT.

## Story disposition

Diperbarui 2026-11-28: 17 story PBI dipecah menjadi 57 story (1–5 SP) untuk tim 5 orang. SP per sprint tetap sesuai FSD 4.5 (34/39/26/29/21, Stabilisasi 5). Semua 133 AC lama dipetakan ke tepat satu story; story 0.1 (Epic 0 Fondasi Proyek, scaffold) menambah AC-S.1..S.4 dari AD-8/9/13. Semua story `ready-for-dev`. File PBI lama menjadi referensi di `../implementation-artifacts/pbi-source/`. Penugasan: `../implementation-artifacts/team-sprint-plan.md`. PBI-16 tetap Could; PBI-17 Won't tanpa story.
