# Sprint Plan dan Penugasan Tim — Mecca Store Marketplace

Dibuat 2026-11-28 dari `../planning-artifacts/epics.md` (57 story). Baseline sprint: FSD 4.5.

Penomoran sprint melanjutkan papan Notion "Papan Proyek Mecca Store": Sprint 1–4 riset & prototipe, Sprint 5 dokumentasi, Sprint 6 UI/UX Figma. Implementasi = Sprint 7–11 (= FSD 4.5 Sprint 1–5) + Sprint 12 Stabilisasi. Implementasi Sprint 7 dimulai setelah paket Figma Auth, Katalog, dan Cart selesai. Tracking status: `sprint-status.yaml`.

## Peran

| Kode | Nama | Domain utama (pemilik modul, AD-9) |
|---|---|---|
| A1 | Alan | Platform (queue, settings, CI), shipping/payment support, security, deployment |
| A2 | Vito | Catalog admin, Inventory, opname, retur fisik, ekspor |
| A3 | Faza | Storefront katalog, Cart, Checkout, Pricing UI, Promo |
| A4 | Sukma | Auth, Payment, Fulfillment, retur & refund, read model analytics |
| A5 | Fernandito | Profil, detail produk, Order, HPP & profit, Agen, dashboard |

Aturan kerja: satu branch per story (`story/<key>`), PR di-review minimal satu anggota lain; PR yang menyentuh UI wajib di-review desainer Figma FR terkait (kolom "Reviewer UI", dari PIC Notion Sprint 6; bila sama dengan PIC, minta reviewer lain), merge hanya bila CI hijau. Story dikerjakan sesuai urutan di tabel; story yang bergantung pada story lain di sprint yang sama dimulai setelah dependensinya merge.

## Ringkasan beban (SP)

| Sprint | Alan | Vito | Faza | Sukma | Fernandito | Total |
|---|---|---|---|---|---|---|
| 7 | 8 | 6 | 8 | 6 | 6 | 34 |
| 8 | 8 | 7 | 8 | 8 | 8 | 39 |
| 9 | 2 | 6 | 6 | 5 | 7 | 26 |
| 10 | 5 | 6 | 6 | 6 | 6 | 29 |
| 11 | 4 | 4 | 5 | 4 | 4 | 21 |
| 12 Stabilisasi | 2 | 3 | 0 | 0 | 0 | 5 |
| **Total** | **29** | **32** | **33** | **29** | **31** | **154** |

## Sprint 7 (Minggu 1–2) — Pengguna dapat menemukan produk dan menyiapkan pembelian

| Urutan | Story | SP | PIC | Reviewer UI | Bergantung pada |
|---|---|---|---|---|---|
| 1 | [0.1 Scaffold Proyek dan CI](stories/0-1-scaffold-proyek-dan-ci.md) | 2 | Alan | Sukma (design system T-06, komponen T-07) | — |
| 2 | [18.1 Queue, Worker, dan Log Kegagalan Job](stories/18-1-queue-worker-dan-log-kegagalan-job.md) | 3 | Alan | — | 0.1 |
| 3 | [18.2 Idempotensi Job, Scheduler, dan Settings](stories/18-2-idempotensi-job-scheduler-dan-settings.md) | 3 | Alan | — | 18.1 |
| 4 | [1.1 Registrasi, Login, dan Logout](stories/1-1-registrasi-login-dan-logout.md) | 3 | Sukma | Sukma (FR-001) | 0.1 |
| 5 | [1.2 Reset Password, TOTP, dan Akun Internal](stories/1-2-reset-password-totp-dan-akun-internal.md) | 3 | Sukma | Sukma (FR-001) | 1.1 |
| 6 | [1.3 Role Dasar, Profil, dan Alamat](stories/1-3-role-dasar-profil-dan-alamat.md) | 2 | Fernandito | Faza (FR-002), Vito (FR-003) | 1.1 |
| 7 | [2.1 Admin Kelola Kategori dan Produk](stories/2-1-admin-kelola-kategori-dan-produk.md) | 3 | Vito | Faza (FR-004), Alan (FR-005) | 0.1 |
| 8 | [2.2 Admin SKU Varian dan Media](stories/2-2-admin-sku-varian-dan-media.md) | 3 | Vito | Sukma (FR-006) | 2.1 |
| 9 | [2.3 Katalog Publik: Daftar, Cari, Filter](stories/2-3-katalog-publik-daftar-cari-filter.md) | 3 | Faza | Faza (FR-007) | 2.1 |
| 10 | [2.4 Detail Produk, Varian, dan Ketersediaan](stories/2-4-detail-produk-varian-dan-ketersediaan.md) | 4 | Fernandito | Vito (FR-008) | 2.2 |
| 11 | [3.1 Cart Tamu dan Akun](stories/3-1-cart-tamu-dan-akun.md) | 3 | Faza | Alan (FR-009) | 2.2 |
| 12 | [3.2 Validasi Cart terhadap Stok dan Harga](stories/3-2-validasi-cart-terhadap-stok-dan-harga.md) | 2 | Faza | Alan (FR-009), Sukma (FR-010) | 3.1, 2.4 |

Mulai: Alan menyelesaikan 0.1 (scaffold) di hari pertama; anggota lain menyiapkan desain halaman dan migrasi di branch masing-masing lalu rebase setelah 0.1 merge. 1.2 (AuditLog, EmailPort) diprioritaskan karena dipakai 2.1.

## Sprint 8 (Minggu 3) — Pengguna dapat bertransaksi end-to-end

| Urutan | Story | SP | PIC | Reviewer UI | Bergantung pada |
|---|---|---|---|---|---|
| 1 | [4.1 Saldo Stok dan Movement Dasar](stories/4-1-saldo-stok-dan-movement-dasar.md) | 2 | Vito | Alan (FR-022) | 2.4 |
| 2 | [4.2 Reservasi Stok dengan Expiry](stories/4-2-reservasi-stok-dengan-expiry.md) | 3 | Vito | Alan (FR-022) | 4.1, 18.2 |
| 3 | [5.1 Checkout: Identitas, Alamat, dan Ringkasan](stories/5-1-checkout-identitas-alamat-dan-ringkasan.md) | 3 | Faza | Sukma (FR-010), Faza (FR-002) | 3.2, 1.3 |
| 4 | [5.2 Ongkir via ShippingPort Mock](stories/5-2-ongkir-via-shippingport-mock.md) | 3 | Alan | Faza (FR-012) | 18.2 |
| 5 | [5.3 Kelayakan COD](stories/5-3-kelayakan-cod.md) | 2 | Vito | Faza (FR-013) | 18.2, 2.2 |
| 6 | [7.1 Model Order dan State Machine](stories/7-1-model-order-dan-state-machine.md) | 2 | Fernandito | Fernandito (FR-017) | 18.2 |
| 7 | [5.4 Pembentukan Order Atomic](stories/5-4-pembentukan-order-atomic.md) | 5 | Faza | Sukma (FR-010) | 5.1, 5.2, 5.3, 4.2, 7.1 |
| 8 | [6.1 PaymentGatewayPort dan Status Payment](stories/6-1-paymentgatewayport-dan-status-payment.md) | 3 | Sukma | Alan (FR-014) | 7.1 |
| 9 | [6.2 Webhook Terverifikasi dan Dedup](stories/6-2-webhook-terverifikasi-dan-dedup.md) | 3 | Sukma | Sukma (FR-015) | 6.1 |
| 10 | [6.3 Late Payment dan Expiry Payment](stories/6-3-late-payment-dan-expiry-payment.md) | 2 | Alan | Alan (FR-014) | 6.2, 4.2 |
| 11 | [6.4 Settlement dan Discrepancy COD](stories/6-4-settlement-dan-discrepancy-cod.md) | 2 | Sukma | Faza (FR-013), Sukma (FR-015) | 6.1 |
| 12 | [6.5 Rekonsiliasi Periodik dan Halaman Payment](stories/6-5-rekonsiliasi-periodik-dan-halaman-payment.md) | 3 | Alan | Sukma (FR-015) | 6.2, 6.4 |
| 13 | [7.2 Konfirmasi, Invoice, dan Riwayat Order](stories/7-2-konfirmasi-invoice-dan-riwayat-order.md) | 3 | Fernandito | Fernandito (FR-017), Vito (FR-016) | 7.1 |
| 14 | [7.3 Pembatalan Order](stories/7-3-pembatalan-order.md) | 2 | Fernandito | Vito (FR-018) | 7.1, 4.2 |
| 15 | [7.4 Notifikasi Email Order](stories/7-4-notifikasi-email-order.md) | 1 | Fernandito | Sukma (FR-021) | 7.1, 1.2 |

Urutan kritis: 7.1 dan 4.2 sebelum 5.4; 6.1 setelah 7.1. Demo akhir sprint: beli sampai invoice dari smartphone (AC-01).

## Sprint 9 (Minggu 4) — Operasional inti siap: fulfillment, stok, harga

| Urutan | Story | SP | PIC | Reviewer UI | Bergantung pada |
|---|---|---|---|---|---|
| 1 | [8.1 Fulfillment Berurutan](stories/8-1-fulfillment-berurutan.md) | 3 | Sukma | Faza (FR-019) | 7.1, 6.4 |
| 2 | [8.2 Tracking dan Timeline Pengiriman](stories/8-2-tracking-dan-timeline-pengiriman.md) | 2 | Sukma | Alan (FR-020), Sukma (FR-021) | 8.1 |
| 3 | [9.1 Riwayat Movement Stok](stories/9-1-riwayat-movement-stok.md) | 2 | Vito | Fernandito (FR-023) | 4.1 |
| 4 | [9.2 Stock Opname dengan Approval](stories/9-2-stock-opname-dengan-approval.md) | 4 | Vito | Sukma (FR-024) | 9.1 |
| 5 | [9.3 Low Stock Alert](stories/9-3-low-stock-alert.md) | 2 | Alan | Vito (FR-025) | 4.1, 18.2 |
| 6 | [10.1 Komponen dan Versi HPP](stories/10-1-komponen-dan-versi-hpp.md) | 3 | Fernandito | Faza (FR-026), Sukma (FR-027) | 2.2 |
| 7 | [10.2 Pricing Simulator dan Margin Guard](stories/10-2-pricing-simulator-dan-margin-guard.md) | 3 | Faza | Vito (FR-028), Fernandito (FR-030) | 10.1 |
| 8 | [10.3 Harga Retail dan Price List Agen](stories/10-3-harga-retail-dan-price-list-agen.md) | 3 | Faza | Alan (FR-029) | 10.2 |
| 9 | [10.4 Profit Snapshot Order](stories/10-4-profit-snapshot-order.md) | 4 | Fernandito | Sukma (FR-031) | 10.1, 7.1 |

## Sprint 10 (Minggu 5) — Kontrol bisnis: agen, retur, promosi

| Urutan | Story | SP | PIC | Reviewer UI | Bergantung pada |
|---|---|---|---|---|---|
| 1 | [11.1 Admin Pelanggan](stories/11-1-admin-pelanggan.md) | 2 | Vito | Faza (FR-032) | 7.2 |
| 2 | [11.2 Pengajuan dan Status Agen](stories/11-2-pengajuan-dan-status-agen.md) | 3 | Fernandito | Alan (FR-033) | 1.3 |
| 3 | [11.3 Level Agen dan Checkout Agen](stories/11-3-level-agen-dan-checkout-agen.md) | 3 | Fernandito | Alan (FR-033), Vito (FR-034) | 11.2, 10.3 |
| 4 | [12.1 Pengajuan Retur dengan Bukti](stories/12-1-pengajuan-retur-dengan-bukti.md) | 3 | Alan | Faza (FR-035) | 8.2 |
| 5 | [12.2 Review Retur dan Status](stories/12-2-review-retur-dan-status.md) | 3 | Sukma | Fernandito (FR-036) | 12.1 |
| 6 | [12.3 Inspeksi dan Restock](stories/12-3-inspeksi-dan-restock.md) | 2 | Vito | Fernandito (FR-036) | 12.2, 9.1 |
| 7 | [12.4 Refund Terkendali](stories/12-4-refund-terkendali.md) | 3 | Sukma | Sukma (FR-037) | 12.2, 6.5 |
| 8 | [12.5 Replacement](stories/12-5-replacement.md) | 2 | Vito | Sukma (FR-037) | 12.3, 8.1 |
| 9 | [13.1 Kelola Voucher](stories/13-1-kelola-voucher.md) | 3 | Faza | Vito (FR-011) | 2.1 |
| 10 | [13.2 Validasi Voucher di Checkout](stories/13-2-validasi-voucher-di-checkout.md) | 3 | Faza | Vito (FR-011) | 13.1, 5.4 |
| 11 | [13.3 Atribusi Campaign](stories/13-3-atribusi-campaign.md) | 2 | Alan | Alan (FR-038) | 5.4 |

## Sprint 11 (Minggu 6) — Analytics dan hardening menuju Release Candidate

| Urutan | Story | SP | PIC | Reviewer UI | Bergantung pada |
|---|---|---|---|---|---|
| 1 | [14.1 Read Model Metrik dan Uji Metric Dictionary](stories/14-1-read-model-metrik-dan-uji-metric-dictionary.md) | 4 | Sukma | — | 10.4, 12.4, 13.3 |
| 2 | [14.2 Dashboard KPI dan Drill Down](stories/14-2-dashboard-kpi-dan-drill-down.md) | 4 | Fernandito | Faza (FR-040) | 14.1 |
| 3 | [14.3 Laporan Sumber Campaign](stories/14-3-laporan-sumber-campaign.md) | 2 | Faza | Faza (FR-040) | 14.1 |
| 4 | [14.4 Ekspor Laporan CSV](stories/14-4-ekspor-laporan-csv.md) | 3 | Vito | Alan (FR-041) | 14.1 |
| 5 | [15.1 Halaman Settings Owner](stories/15-1-halaman-settings-owner.md) | 3 | Faza | Fernandito (FR-042) | 18.2 |
| 6 | [15.2 Permission Granular](stories/15-2-permission-granular.md) | 2 | Alan | Vito (FR-003) | 1.3 |
| 7 | [15.3 Viewer Activity Log](stories/15-3-viewer-activity-log.md) | 1 | Vito | Fernandito (FR-042) | 1.2 |
| 8 | [15.4 Verifikasi Security Baseline dan Backup](stories/15-4-verifikasi-security-baseline-dan-backup.md) | 2 | Alan | — | 15.2 |

## Sprint 12 — Stabilisasi (Minggu 7–8) — UAT, hardening, deployment; PBI-16 bila kapasitas

| Urutan | Story | SP | PIC | Reviewer UI | Bergantung pada |
|---|---|---|---|---|---|
| 1 | [16.1 Campaign Link Manual dan SocialPublisherPort](stories/16-1-campaign-link-manual-dan-socialpublisherport.md) | 3 | Vito | Vito (FR-039) | 13.3 |
| 2 | [16.2 Publikasi Asinkron dan Riwayat](stories/16-2-publikasi-asinkron-dan-riwayat.md) | 2 | Alan | Vito (FR-039) | 16.1 |

Di luar story: Alan deployment staging/produksi dan uji restore; Vito data awal stok/HPP (R-07); Faza skrip UAT; Sukma checklist OWASP bersama Alan; Fernandito materi training admin (R-06). Semua anggota: perbaikan bug UAT.

## Definisi sprint selesai

Semua story sprint memenuhi DoD, demo sprint goal berjalan dari smartphone, migration + seed bersih dari nol, tidak ada regresi sprint sebelumnya.
