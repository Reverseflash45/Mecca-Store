---
title: Mecca Store Marketplace
status: final
readiness: fixtures-recorded
created: 2026-11-24
updated: 2026-11-28
stepsCompleted: ["discovery", "draft", "review-found-gaps", "dev-fixtures-b03-b04"]
inputDocuments:
  - FSD_Kelompok4.pdf
  - fsd_extracted.txt
---

# PRD: Mecca Store Marketplace
**Proyek:** Mecca Store Marketplace — Sistem Marketplace UMKM dan Manajemen Bisnis Berbasis Website pada Butik Mecca Store

| Meta | Nilai |
|---|---|
| Status | Final untuk pengembangan — kebijakan terbuka FSD 6.3 no. 3–9 memakai fixture dev §12A (bukan nilai produksi) |
| Versi | 1.0 |
| Sumber utama | `FSD_Kelompok4.pdf` (ekstraksi: `fsd_extracted.txt`) |
| Tanggal | 2026-11-24 |
| Aturan | Tidak ada fitur atau keputusan baru di luar FSD; semua referensi menunjuk bagian FSD |

---

## 1. Ringkasan Eksekutif

Danis Boutique (Butik Mecca Store) saat ini menjual melalui Shopee, TikTok, dan Facebook sehingga bergantung pada potongan platform dan kehilangan kendali margin serta data pelanggan (FSD 1.1). Proyek ini membangun **satu website milik sendiri** sebagai kanal penjualan langsung yang menyatukan katalog, checkout, pembayaran (online dan COD), pengiriman, order, inventory per SKU, HPP dan harga, agen, retur, promosi, campaign attribution, analytics, RBAC, settings, dan audit log (FSD 1.2). Pengalaman diprioritaskan **mobile-first** untuk storefront maupun fungsi operasional inti dengan identitas warna maroon Danis Boutique (FSD 1.2 poin 7, NFR-01).

## 2. Latar Belakang dan Masalah (FSD 2.2)

| ID | Masalah / Temuan | Kebutuhan Bisnis |
|---|---|---|
| BR-01 | Potongan marketplace besar, ketergantungan platform | Website direct to customer sebagai kanal milik sendiri |
| BR-02 | HPP dan keuntungan belum diketahui konsisten | HPP versioning, pricing simulator, snapshot cost, profit estimate |
| BR-03 | Order, payment, COD, shipping, tracking belum satu proses | Checkout, payment verification, order lifecycle, invoice, tracking |
| BR-04 | Stok dan SKU berisiko tidak terkendali | Inventory balance, reservation, movement, opname, alert |
| BR-05 | Harga dan minimum order agen belum konsisten | Agent approval, level, price list, checkout validation |
| BR-06 | Retur dapat disalahgunakan | Eligibility, evidence, review, inspection, refund/replacement, controlled restock |
| BR-07 | Promosi dan kinerja channel belum terukur | Voucher, campaign attribution, dashboard, report, integrasi sosial opsional |
| BR-08 | Fungsi inti harus nyaman via smartphone | Storefront dan dashboard mobile-first tanpa kehilangan capability pada layar sempit |

## 3. Solusi yang Diusulkan

Satu aplikasi web dengan dua wilayah akses (FSD 5.1):

1. **Storefront** — katalog, pencarian, detail produk dan varian, cart, checkout, pembayaran online/COD, konfirmasi order dan invoice, tracking, ajukan retur, profil pelanggan.
2. **Dashboard admin/owner** — produk dan SKU, inventory, order dan fulfillment, retur, HPP dan harga, pelanggan dan agen, promosi, attribution, analytics dan export, RBAC, settings, activity log.

Solusi mengikuti 23 use case (UC-001..UC-023, FSD 2.3–2.5) dan 42 functional requirement (FR-001..FR-042, FSD 2.7). Integrasi pembayaran/pengiriman memakai adapter/mock selama pengembangan (FSD 1.5.1); integrasi sosial hanya API resmi dan tidak memblokir MVP (FSD 1.5.3).

## 4. Target Pengguna dan Batas Akses (FSD 2.4)

| Aktor | Akses utama | Batas akses |
|---|---|---|
| Pengunjung | Katalog, pencarian, detail produk | Tidak melihat data pribadi, order, harga agen |
| Pelanggan | Profil, cart, checkout, payment, order, invoice, tracking, return milik sendiri | Tidak melihat order pengguna lain atau fungsi admin |
| Agen | Fungsi pelanggan + harga dan minimum order khusus saat **active** | Status selain active tidak memperoleh harga agen |
| Admin Operasional | Produk, inventory, order, fulfillment, return, promo, customer sesuai permission | Tidak otomatis dapat mengubah role, secret, kebijakan owner |
| Owner | Seluruh fungsi bisnis, HPP, pricing, agent approval, analytics, permission, settings, audit | Aksi tetap tunduk pada validasi dan audit |
| Eksternal | Payment Gateway (webhook/refund), Shipping Provider (tarif/tracking), Social Platform API (publikasi campaign, opsional), layanan email/OTP | Tidak menentukan status internal tanpa verifikasi; tidak menjadi dependency transaksi inti |

## 5. Tujuan dan Metrik Keberhasilan (FSD 1.2, 3.3)

Tujuan proyek (FSD 1.2): kanal penjualan langsung; checkout–pembayaran–COD–pengiriman–order–invoice–tracking; inventory per SKU dengan reservation/movement/opname/low stock; kalkulator HPP, pricing simulator, margin guard, harga retail dan agen; pelanggan, agen, retur, refund, promosi, attribution, audit log; dashboard analytics operasional; pengalaman mobile-first dengan identitas maroon.

Keberhasilan diuji dengan 18 acceptance criteria MVP (FSD 3.3):

| ID | Kriteria |
|---|---|
| AC-01 | Customer menyelesaikan catalog → cart → checkout → payment/COD → order confirmation end-to-end dari smartphone |
| AC-02 | Pengunjung menelusuri katalog, mencari, memfilter, melihat detail produk dan varian tanpa login |
| AC-03 | Webhook duplikat tidak menggandakan payment atau order |
| AC-04 | Order lama mempertahankan snapshot harga, diskon, ongkir, HPP, dan aturan agen |
| AC-05 | Refund tidak melebihi nominal terbayar dan tercatat dengan referensi |
| AC-06 | Admin memproses fulfillment berurutan processing → shipped → delivered / failed |
| AC-07 | Stok konsisten terhadap reservation, release, movement, opname; saldo tidak negatif |
| AC-08 | Harga agen hanya terlihat dan berlaku untuk agen active dengan price list efektif dan minimum order |
| AC-09 | Retur diajukan dalam window, direview, diinspeksi, direstock hanya setelah layak, diselesaikan refund/replacement |
| AC-10 | Voucher dengan periode, kuota, minimum belanja, limit penggunaan; validasi berlaku di checkout |
| AC-11 | Attribution source tersimpan pada session dan order bila parameter tersedia; tanpa parameter masuk Direct/Unknown |
| AC-12 | Dashboard menampilkan KPI operasional: omzet, order, AOV, HPP/COGS estimate, profit estimate, stock, retur, channel |
| AC-13 | Report dapat diekspor CSV/XLSX dan mendukung drill down |
| AC-14 | RBAC membatasi menu, layar, aksi sesuai role dan permission; perubahan kritis masuk activity log |
| AC-15 | Storefront dan dashboard usable pada smartphone (target sentuh, tabel layar sempit) |
| AC-16 | Tidak ada menu, status, atau API untuk pre-order maupun purchase order |
| AC-17 | Operasi gagal menampilkan pesan jelas; operasi kritis atomic — data tidak berubah setengah jalan |
| AC-18 | PBI-17 Marketplace Sync dan fitur non-MVP tidak muncul pada rilis ini |

Prioritas MVP mengikuti matriks FSD 3.2: 16 PBI **Must**, 1 **Could** (PBI-16 Social API), 1 **Won't** (PBI-17 Marketplace Sync, rilis ini).

## 6. Ruang Lingkup MVP dan Out of Scope (FSD 1.4, 3.1)

| ID | Deliverable MVP | Cakupan |
|---|---|---|
| MVP-01 | Core Storefront and Catalog | Catalog, product detail, search, filter, cart |
| MVP-02 | Checkout, Payment, COD, Order | Checkout validation, pembayaran online/COD, order confirmation, invoice |
| MVP-03 | Fulfillment and Tracking | Processing → shipped → delivered, tracking |
| MVP-04 | Inventory per SKU | Saldo, reservation, movement, low stock |
| MVP-05 | HPP and Pricing | HPP versioning, simulator, margin guard, harga retail/agen |
| MVP-06 | Customer and Agent | Riwayat pelanggan, approval agen, harga dan minimum order agen |
| MVP-07 | Return, Refund, Replacement | Retur, inspeksi, refund/replacement, restock terkendali |
| MVP-08 | Promotion and Attribution | Voucher, subsidi ongkir, attribution source, rekap campaign |
| MVP-09 | Analytics and Report | Dashboard KPI, drill down, export laporan |
| MVP-10 | Admin, RBAC, Settings, Audit | Permission, konfigurasi, activity log |

**Out of scope (tidak dibangun, tidak ada menu/status/API-nya):** pre-order dan purchase order (periode, kuota, ready date, DP, pelunasan); aplikasi native Android/iOS; ERP, payroll, akuntansi double entry, perpajakan otomatis; multi-company/multi-warehouse enterprise; AI forecasting/dynamic pricing otomatis; full marketplace synchronization (FSD 1.4, AC-16, AC-18).

## 7. Functional Requirements (FSD 2.7, FR-001..FR-042)

| ID | Requirement | Ringkas |
|---|---|---|
| FR-001 | Authentication | Login, pendaftaran pelanggan, logout, reset password, kontrol sesi aman |
| FR-002 | Customer Profile and Address | Profil pelanggan, beberapa alamat pengiriman |
| FR-003 | Role and Permission | RBAC server-side: owner, admin operasional, permission granular |
| FR-004 | Category Management | Kategori produk storefront |
| FR-005 | Product Management | Produk, deskripsi, status aktif, katalog |
| FR-006 | SKU Variant and Media | Varian ukuran/warna, berat, media galeri |
| FR-007 | Search Filter and Sort | Pencarian, filter, urutan hasil |
| FR-008 | Product Availability | Ketersediaan per SKU dari saldo stok |
| FR-009 | Cart | Cart per sesi/akun, gabung item, validasi ulang |
| FR-010 | Checkout Validation | Validasi SKU, stok, harga snapshot, promo, aturan agen, alamat, ongkir |
| FR-011 | Voucher and Free Shipping | Voucher potongan/subsidi ongkir dengan batasan |
| FR-012 | Shipping Rate | Pilihan pengiriman, berat, tarif |
| FR-013 | Cash on Delivery | COD configurable: coverage, nilai maksimum, kelayakan |
| FR-014 | Online Payment | Pembayaran gateway, instruksi, status pembayaran |
| FR-015 | Webhook and Reconciliation | Webhook terverifikasi, idempotent, rekonsiliasi periodik |
| FR-016 | Invoice and Receipt | Nomor invoice, dokumen, ringkasan konsisten |
| FR-017 | Order Management | Riwayat dan detail order pelanggan dan admin |
| FR-018 | Order Cancellation | Pembatalan sesuai status, pemulihan stok/pembayaran |
| FR-019 | Fulfillment | Alur processing, packing, handover |
| FR-020 | Tracking | Status shipment dan timeline |
| FR-021 | Notification | Notifikasi peristiwa order utama |
| FR-022 | Stock Balance and Reservation | On hand, reserved, available; reservation berbatas waktu |
| FR-023 | Inventory Movement | Movement append-only dengan reason |
| FR-024 | Stock Opname | Opname, variance, approval |
| FR-025 | Low Stock Alert | Threshold dan daftar peringatan |
| FR-026 | HPP Component | Komponen biaya per SKU/unit/batch |
| FR-027 | HPP Versioning | Versi HPP efektif tanggal, tidak mengubah snapshot lama |
| FR-028 | Pricing Simulator | Simulasi harga, markup, margin |
| FR-029 | Retail and Agent Price | Harga retail dan agen terdokumentasi |
| FR-030 | Margin Guard | Peringatan/approval harga di bawah margin minimum |
| FR-031 | Profit Snapshot | Snapshot HPP, ongkir, subsidi pada order |
| FR-032 | Customer Management | Daftar pelanggan, riwayat, catatan layanan |
| FR-033 | Agent Approval and Level | Pipeline approval, level agen, price list |
| FR-034 | Agent Order Rule | Minimum order dan aturan checkout agen |
| FR-035 | Return Request | Retur dalam window, alasan, evidence |
| FR-036 | Return Review and Inspection | Review, inspeksi, keputusan, restock terkendali |
| FR-037 | Refund and Replacement | Refund gateway/manual atau replacement |
| FR-038 | Campaign Attribution | Parameter campaign pada session dan order |
| FR-039 | Social Promotion Integration | Publikasi campaign via API resmi (opsional, Could) |
| FR-040 | Dashboard Analytics | KPI operasional dan drill down |
| FR-041 | Reports and Export | Laporan dan export CSV/XLSX async |
| FR-042 | Settings and Activity Log | Konfigurasi toko, integrasi, permission, jejak audit |

## 8. Business Rules Kunci (FSD 2.8, BRULE-01..BRULE-30)

| ID | Aturan |
|---|---|
| BRULE-01 | Order memiliki nomor referensi unik dan dapat ditelusuri end-to-end |
| BRULE-02 | Harga, diskon, ongkir, subsidi di-snapshot pada order; tidak berubah oleh perubahan harga berikutnya |
| BRULE-03 | Available stock = on hand − reserved; tidak boleh negatif |
| BRULE-04 | Reservation belum dibayar punya expiry dan dilepas otomatis secara idempotent |
| BRULE-05 | Status paid hanya dari event pembayaran terverifikasi atau hasil rekonsiliasi |
| BRULE-06 | Webhook, refund, dan operasi kritis idempotent terhadap event duplikat |
| BRULE-07 | Refund tidak melebihi jumlah eligible dari nominal terbayar |
| BRULE-08 | Pembatalan setelah shipped mengikuti kebijakan retur kecuali exception owner |
| BRULE-09 | COD hanya pada coverage, nilai maksimum, kelayakan produk, dan profil yang diizinkan |
| BRULE-10 | Pengiriman COD gagal masuk rekonsiliasi dan pengembalian (RTS) |
| BRULE-11 | Harga agen hanya untuk agen active dengan price list efektif |
| BRULE-12 | Minimum order agen divalidasi ulang di checkout |
| BRULE-13 | Harga di bawah floor/min margin memicu warning atau approval owner |
| BRULE-14 | Versi HPP efektif tanggal; tidak mengubah snapshot order lama |
| BRULE-15 | Contribution profit = harga − HPP − diskon − ongkir aktual − subsidi + komponen biaya lain, level transaksi |
| BRULE-16 | Profit dengan komponen biaya tidak lengkap ditandai estimate / HPP incomplete |
| BRULE-17 | Actual shipping cost, charged shipping, dan subsidi ongkir dicatat terpisah |
| BRULE-18 | Voucher tunduk periode, kuota total/per pengguna, minimum belanja, target, kebijakan stacking |
| BRULE-19 | Retur hanya diterima dalam return window dengan kondisi eligible |
| BRULE-20 | Evidence retur dapat diwajibkan; admin dapat meminta informasi tambahan |
| BRULE-21 | Restock hanya setelah inspeksi menetapkan layak |
| BRULE-22 | Replacement punya referensi order, shipment, dan movement tersendiri |
| BRULE-23 | Stock adjustment/variance wajib reason dan approval sesuai threshold |
| BRULE-24 | Campaign source tanpa parameter dikelompokkan Direct atau Unknown |
| BRULE-25 | Definisi omzet dan metrik konsisten terhadap paid, cancel, refund, filter waktu |
| BRULE-26 | Perubahan kritis (price, HPP, stock, refund, return, agen, role, settings) masuk activity log |
| BRULE-27 | API secret tidak disimpan di source code atau settings biasa |
| BRULE-28 | Transisi status tidak valid ditolak server-side |
| BRULE-29 | Operasi order, stock, payment, refund memakai transaction boundary |
| BRULE-30 | Metrik operasional tidak menggantikan laporan akuntansi formal |

## 9. Non-Functional Requirements (FSD 2.9, NFR-01..NFR-12)

| ID | Atribut | Requirement |
|---|---|---|
| NFR-01 | Mobile First | Fungsi inti customer dan admin usable pada viewport smartphone |
| NFR-02 | Security | HTTPS, adaptive password hashing, CSRF, XSS, SQL injection protection, server-side authorization |
| NFR-03 | Data Integrity | Transaction, locking, idempotency untuk order, payment, stock, refund |
| NFR-04 | Performance | Optimasi media, pagination, query, cache; target respon halaman inti ditetapkan saat performance test |
| NFR-05 | Availability | Target awal 99% per bulan di luar planned maintenance dan batas provider |
| NFR-06 | Backup and Recovery | Backup terjadwal dan restore diuji sebelum produksi |
| NFR-07 | Auditability | Aksi kritis menyimpan actor, time, object, reference, before-after bila relevan |
| NFR-08 | Maintainability | Modular code, migration, environment config, logging, dokumentasi interface |
| NFR-09 | Interoperability | Adapter dan API contract memisahkan provider eksternal dari domain |
| NFR-10 | Accessibility | Kontras, label, keyboard focus, alt text, pesan error, target sentuh |
| NFR-11 | Privacy | Data pelanggan dibatasi berdasarkan role dan need to know |
| NFR-12 | Observability | Failed webhook, background job, error kritis dapat ditelusuri |

## 10. UI Design Goals (FSD 5.4)

- Mobile-first (NFR-01) dengan identitas maroon Danis Boutique; storefront dan dashboard memakai token visual yang sama.
- Prinsip UI teruji UI-01..UI-11: satu aksi primer per layar, status badge konsisten, label form di atas field, pesan error inline, state loading/empty/error selalu tersedia.
- Aksi kritis mengikuti definisi tunggal AKS-01..AKS-11 (publikasi price list/HPP; status/level/rule agen; adjustment/opname; refund; paid manual/rekonsiliasi; cancel/on_hold; exception shipped; inspeksi/restock/penolakan retur; role/permission; settings; ekspor PII) dengan konfirmasi sesuai risiko.
- Pola tabel pada layar sempit (< 768 px): kolom kunci tetap tampil, kolom lain dikelompokkan tanpa menghilangkan data.
- Accessibility (NFR-10): kontras, label, keyboard focus, alt text, target sentuh.

## 11. Epic dan Sprint Overview (FSD 4.4–4.5)

Detail epic/story aktif: `_bmad-output/planning-artifacts/epics.md` dan `_bmad-output/implementation-artifacts/stories/`. `docs/` dipertahankan sebagai arsip/project knowledge.

| Sprint | PBI | Fokus | SP |
|---|---|---|---|
| Sprint 1 (Mg 1–2) | PBI-01, PBI-02, PBI-03, PBI-18 | Auth, role dasar, katalog + SKU, storefront, cart, infrastruktur background | 34 |
| Sprint 2 (Mg 3) | PBI-04..PBI-07 | Reservation, checkout, shipping, COD, payment + webhook, order, invoice, cancellation | 39 |
| Sprint 3 (Mg 4) | PBI-08..PBI-10 | Fulfillment, tracking, movement, opname, low stock, HPP, pricing | 26 |
| Sprint 4 (Mg 5) | PBI-11..PBI-13 | Agen, retur, refund, voucher, attribution | 29 |
| Sprint 5 (Mg 6) | PBI-14, PBI-15 | Analytics, report, permission, security, audit (RC) | 21 |
| Stabilisasi (Mg 7–8) | PBI-16 (Could, bila kapasitas) | UAT, hardening, deployment, PBI-16 hanya bila izin API + kapasitas | — |

Total Must: 149 story point. PBI-17 Marketplace Sync = Won't (rilis ini), tidak dibuatkan story (FSD 4.4, AC-18).

## 12. Risiko dan Open Questions (FSD 6.2–6.3)

| ID | Risiko | Mitigasi |
|---|---|---|
| R-01 | Ketergantungan provider payment/shipping | Mock adapter, kontrak port, integrasi di akhir sprint terkait |
| R-02 | Kompleksitas status 3 dimensi | State machine + matriks transisi FSD 5.3 + test transisi |
| R-03 | Overselling saat trafik tinggi | Reservation + expiry + monitoring + alert |
| R-04 | Profit estimate menyesatkan | Label estimate/HPP incomplete, sinkronisasi komponen biaya |
| R-05 | Scope creep fitur non-MVP | Patuhi out-of-scope; PBI-17 Won't; review backlog |
| R-06 | Adopsi operasional | Training admin, onboarding, dukungan UAT |
| R-07 | Kualitas data awal (stok, HPP) | Stock opname awal, baseline HPP, seeding, validasi |
| R-08 | Keamanan dan akses | RBAC, activity log, secret management, hardening |

Pertanyaan 3–9 memakai fixture dev §12A (bukan keputusan produksi); pertanyaan 1, 2, 10, 11, 12 tetap terbuka dan tidak memblokir pengembangan (mock/fallback). Mock/adapter dan fallback manual dapat menutup dependency provider, tetapi tidak otomatis menyetujui kebijakan bisnis atau metric dictionary.

1. Nama/domain final website.
2. Provider dan metode pembayaran.
3. Aturan COD berdasarkan wilayah, nilai, produk, histori pelanggan.
4. Kurir, origin, gratis ongkir/subsidi.
5. Komponen minimum HPP dan alokasi overhead/tenaga kerja.
6. Floor/minimum margin retail dan agen.
7. Level agen, minimum order, price list, visibility stok.
8. Return window, bukti, ongkir retur, refund, replacement.
9. Definisi omzet dan perlakuan shipping charged.
10. Kanal notifikasi prioritas.
11. Izin API resmi Facebook/TikTok (opsional, fallback publikasi manual).
12. Tanggal UAS untuk mengunci timeline.

Sumber: FSD 6.3. Keputusan yang menentukan hasil uji harus disetujui atau dinyatakan sebagai fixture/stub pengembangan yang tidak mengikat kebijakan produksi. Status readiness aktual tercatat di `_bmad-output/implementation-artifacts/implementation-readiness.md`.

## 12A. Kebijakan Fixture Pengembangan (FSD 6.3 no. 3–9)

> **FIXTURE DEV — BUKAN NILAI PRODUKSI.** Diisi 2026-11-28 atas izin user agar story dapat diuji (blocker B-03/B-04). Product Owner dapat mengganti nilai kapan saja melalui Settings (FR-042) tanpa mengubah kode; kontrak dan rumus tetap. Setiap nilai di-seed sebagai setting dengan key di kolom kedua dan dipakai test lewat key tersebut (AD-13), bukan literal.

Satuan: rupiah integer; persen dalam basis poin (bps, 100 bps = 1%); waktu Asia/Jakarta.

### Transaksi dan reservasi (BRULE-04, BRULE-23)

| Kebijakan | Key setting | Fixture |
|---|---|---|
| Expiry reservasi + pembayaran online | `checkout.online_payment_expiry_minutes` | 60 |
| COD belum dikonfirmasi admin dilepas setelah | `checkout.cod_confirm_expiry_hours` | 24 |
| Ambang low stock default per SKU | `inventory.low_stock_threshold` | 3 |
| Variance opname yang butuh approval `stock_variance` | `inventory.variance_approval_qty` / `inventory.variance_approval_value` | > 2 pcs per SKU **atau** > Rp200.000 per opname |

### COD — pertanyaan 3 (BRULE-09, BRULE-10)

| Kebijakan | Key setting | Fixture |
|---|---|---|
| Wilayah COD | `cod.areas` | daftar kode area di seed (`AREA-COD-1`, `AREA-COD-2`); di luar daftar → COD disembunyikan |
| Nilai order maksimum (item setelah diskon + ongkir) | `cod.max_order_value` | Rp1.500.000 |
| Kelayakan produk | flag `cod_eligible` per produk | default `true`; satu item `false` → COD tidak tersedia |
| Profil pelanggan | `cod.max_failed_history` / `cod.failed_window_days` | ≥ 2 COD `delivery_failed`/RTS dalam 90 hari → COD nonaktif untuk pelanggan itu |
| Toleransi selisih setoran | `cod.settlement_tolerance` | Rp0 (selisih berapa pun → `discrepancy`) |

### Pengiriman — pertanyaan 4 (BRULE-17)

| Kebijakan | Key setting | Fixture |
|---|---|---|
| Origin | `shipping.origin_area` | satu gudang/toko, kode area seed `AREA-ORIGIN` |
| Kurir mock | `shipping.couriers` | `MOCK-REG` (2–3 hari), `MOCK-EXPRESS` (1 hari) |
| Tarif mock | `shipping.mock_rates` | REG Rp10.000/kg area sama dengan origin, Rp18.000/kg area lain; EXPRESS ×1,5; berat dibulatkan ke atas per kg |
| Gratis ongkir / subsidi | — | tidak ada subsidi otomatis; subsidi hanya dari voucher tipe `free_shipping` dengan plafon per voucher (seed: Rp20.000) |
| Ongkir aktual | — | sama dengan tarif quote, kecuali admin mengisi biaya aktual saat fulfillment |

### HPP dan harga — pertanyaan 5–6 (BRULE-13, BRULE-14, BRULE-16)

| Kebijakan | Key setting | Fixture |
|---|---|---|
| Komponen HPP minimum | `hpp.required_components` | bahan, aksesori, tenaga kerja/jasa jahit, packaging; satu hilang → `HPP incomplete` |
| Alokasi overhead | — | nominal tetap per unit yang diisi owner pada versi HPP; tidak ada alokasi otomatis |
| Rumus margin | — | margin = (harga − HPP) ÷ harga, dibulatkan ke bps |
| Floor margin retail | `pricing.floor_margin_retail_bps` | 3000 (30%) |
| Floor margin agen | `pricing.floor_margin_agent_bps` | 1500 (15%) |
| Di bawah floor | — | publikasi harga butuh approval `price_below_floor` oleh owner; tanpa approval harga lama tetap berlaku |

### Agen — pertanyaan 7 (BRULE-11, BRULE-12)

| Level (seed) | Default price list | Minimum order (total qty per order) | Visibilitas stok |
|---|---|---|---|
| Silver | retail − 1500 bps per SKU, dapat dioverride per SKU | 6 pcs | status saja: tersedia / menipis / habis |
| Gold | retail − 2500 bps per SKU, dapat dioverride per SKU | 12 pcs | jumlah available per SKU |

Harga agen tetap tunduk pada floor agen; voucher retail tidak berlaku pada order dengan harga agen.

### Retur, refund, replacement — pertanyaan 8 (BRULE-07, BRULE-19..22)

| Kebijakan | Key setting | Fixture |
|---|---|---|
| Return window | `return.window_days` | 7 hari sejak `delivered` |
| Bukti wajib | `return.min_photos` | ≥ 1 foto + alasan; video opsional |
| Alasan kesalahan toko (cacat, salah kirim) | — | ongkir retur ditanggung toko; pilihan refund (item + ongkir asli yang dibayar) atau replacement |
| Alasan pelanggan (ukuran, berubah pikiran) | — | ongkir retur ditanggung pelanggan; pilihan replacement atau refund nilai item saja |
| Approval refund | `refund.approval_threshold` | refund > Rp500.000 → approval `refund_over_threshold` oleh owner |
| Kanal refund | — | online: via `PaymentGatewayPort::refund`; COD: transfer manual dicatat dengan referensi |

### Promosi — UC-019 / BRULE-18

| Kebijakan | Key setting | Fixture |
|---|---|---|
| Stacking | `promo.max_vouchers` | maks. 1 voucher diskon item + 1 voucher `free_shipping` per order |
| Kuota per pengguna default | `promo.default_per_user_limit` | 1 |
| Basis minimum belanja | — | subtotal item sebelum diskon, tanpa ongkir |
| Alokasi diskon order ke item | — | proporsional terhadap nilai item, sisa pembulatan ke item bernilai terbesar (dipakai untuk refund parsial) |

### Nilai keamanan dev — usulan FSD 5.5 yang diadopsi

| Kebijakan | Key setting | Nilai (dari usulan FSD) |
|---|---|---|
| Lockout login | `security.lockout_attempts` / `security.lockout_minutes` | 5 percobaan / 15 menit (SEC-01) |
| Token reset/OTP | `security.reset_token_minutes` | 30 menit, hash, sekali pakai (SEC-01) |
| TOTP | `security.totp_roles` | wajib untuk Owner dan Admin (SEC-01); SSO tidak ada |
| Upload evidence | `upload.max_mb` / `upload.max_files` | 5 MB / 5 file (SEC-08) |
| Backup | — | RPO ≤ 24 jam, RTO ≤ 4 jam, retensi 14 hari (SEC-12) |

### Metric dictionary — pertanyaan 9 (BRULE-15, BRULE-16, BRULE-25, BRULE-30)

Jawaban fixture untuk pertanyaan 9: **shipping charged dipisahkan dari omzet.**

| Metrik | Definisi |
|---|---|
| Order diakui | Order online dengan payment `paid`, atau order COD dengan settlement `settled`; diakui pada `paid_at`/`settled_at` (tanggal Asia/Jakarta) |
| Omzet operasional | Σ (harga snapshot × qty − diskon item teralokasi) dari order diakui, tanpa shipping charged |
| Pendapatan ongkir | Σ shipping charged dari order diakui, dilaporkan terpisah |
| Refund | Nominal refund `succeeded` dikurangkan pada periode refund berhasil (periode lalu tidak diubah). Cancel sebelum diakui tidak pernah masuk omzet |
| Omzet bersih | Omzet operasional − bagian item dari refund pada periode itu |
| Jumlah order | Jumlah order diakui pada periode |
| AOV | Omzet operasional ÷ jumlah order (tanpa ongkir) |
| HPP/COGS | Σ HPP snapshot × qty item diakui; item yang di-refund dan direstock membalik HPP-nya |
| Biaya ongkir toko | max(0, ongkir aktual − shipping charged); sudah mencakup subsidi voucher sehingga tidak dikurangkan dua kali |
| Contribution profit estimate | Omzet bersih − HPP/COGS − payment fee − biaya ongkir toko − biaya transaksi lain yang tercatat. Diskon promo sudah ada di omzet, tidak dikurangkan lagi |
| Label incomplete | `is_complete = false` bila HPP incomplete, payment fee belum diketahui, atau ongkir aktual belum diisi; dashboard menampilkan "estimate" |

**Contoh transaksi** (dipakai sebagai test acceptance analytics):

| Kasus | Data | Hasil |
|---|---|---|
| Paid | 2 item @Rp150.000, voucher Rp30.000, shipping charged Rp15.000, ongkir aktual Rp18.000, payment fee Rp4.000, HPP Rp80.000/item | omzet Rp270.000; pendapatan ongkir Rp15.000; HPP Rp160.000; biaya ongkir toko Rp3.000; profit Rp103.000; AOV Rp270.000 |
| Refund parsial | kasus di atas; 1 item diretur alasan pelanggan, direstock, refund Rp135.000 (diskon teralokasi Rp15.000) | omzet bersih Rp135.000; HPP Rp80.000; profit Rp48.000 (fee dan ongkir tidak kembali) |
| Cancel sebelum paid | order expired | tidak masuk metrik apa pun |
| COD belum settled | delivered, `collected` | belum diakui; masuk setelah `settled` |

Metrik ini bersifat operasional, bukan laporan akuntansi formal (BRULE-30).

## 13. Referensi FSD

Bagian FSD yang menjadi dasar PRD: 1.1–1.5 (overview, scope), 2.2 (BR), 2.3–2.5 (use case), 2.7 (FR), 2.8 (BRULE), 2.9 (NFR), 3.1–3.3 (MVP, prioritas, AC), 4.4–4.5 (backlog, sprint), 6.2–6.3 (risiko, open questions). Arsitektur aktif: `_bmad-output/planning-artifacts/architecture/architecture-Mecca-Store-Marketplace-2026-11-25/`; story plan aktif: `_bmad-output/planning-artifacts/epics.md`.
