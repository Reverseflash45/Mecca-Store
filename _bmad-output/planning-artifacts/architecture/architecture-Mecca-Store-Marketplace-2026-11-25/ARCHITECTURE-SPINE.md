---
name: Mecca Store Marketplace
type: architecture-spine
purpose: build-substrate
altitude: initiative
paradigm: modular monolith Laravel (ARC-P01, diadopsi)
scope: FSD-defined marketplace and business management MVP
status: final
created: 2026-11-25
updated: 2026-11-28
binds: [FR-001..FR-042, NFR-01..NFR-12, ARC-01..ARC-08, ARC-M01..ARC-M14, PBI-01..PBI-16, PBI-18]
sources:
  - FSD_Kelompok4.pdf
  - fsd_extracted.txt
companions:
  - architecture.md
---

# Architecture Spine — Mecca Store Marketplace

## Design Paradigm

Modular monolith berlapis (ARC-P01) diadopsi di atas Laravel 13; satu deployable, satu database, batas modul dijaga oleh konvensi AD-9. Application/API mengorkestrasi use case; domain independen dari UI/provider; worker menjalankan proses asinkron; database relasional dan file storage menyimpan data sesuai pemilik modul. Layer resmi: Presentation ARC-01, Application/API ARC-02, Background ARC-03, Domain ARC-04, Data ARC-05, Integration ARC-06, Security ARC-07, Observability/Ops ARC-08.

## Invariants & Rules

### AD-1 — Kepemilikan modul [FSD]

- **Binds:** ARC-M01..14, DAT-01..39
- **Prevents:** Dua modul menulis objek yang sama tanpa otoritas.
- **Rule:** Pemilik mengikuti tabel `architecture.md` (FSD 5.1.2); modul lain memakai service pemilik. DAT-38 terbagi content_pages untuk Administration dan notifications untuk Notification. Analytics hanya membaca data sumber.

### AD-2 — State machine server-side [FSD]

- **Binds:** FSD 5.3, BRULE-28..29
- **Prevents:** Lompatan status, COD dianggap paid sebelum settlement, saldo negatif.
- **Rule:** Order, payment/COD/refund, shipment, return, agen, reservation, opname, approval, export mengikuti enum/guard/efek matriks FSD. Operasi kritis memakai transaksi/locking; panggilan provider di luar transaksi database. Hanya service pemilik mengubah status.

### AD-3 — Idempotensi [FSD]

- **Binds:** BRULE-04, BRULE-06, AC-03, AC-05, DAT-23, DAT-27
- **Prevents:** Efek webhook, refund, expiry/release, atau adjustment ganda.
- **Rule:** Dedup webhook pada (provider, provider_event_id); signature/replay/reference/amount diperiksa. Refund memakai kunci unik dan total processing+succeeded tidak melebihi eligible paid amount. Late/mismatch payment masuk under_review.

### AD-4 — Batas provider [FSD]

- **Binds:** FSD 1.5, ARC-P03..04, SEC-06..07
- **Prevents:** Provider mengunci pengembangan atau kegagalannya merusak transaksi.
- **Rule:** Adapter/mock tersedia untuk dependency eksternal; fallback manual shipping/social mengikuti FSD. Browser redirect tidak menetapkan paid. Tanpa izin social API, sediakan campaign link untuk publikasi manual. Secret hanya environment/secret store; database menyimpan secret_ref.

### AD-5 — Akses dan audit [FSD]

- **Binds:** FR-003, FR-042, SEC-01..14, AKS-01..11
- **Prevents:** IDOR, eskalasi role, kebocoran secret/PII, aksi tanpa jejak.
- **Rule:** RBAC route/service/data scope; perubahan status/level/rule agen hanya owner. Aksi kritis mengikuti konfirmasi/reason/approval FSD; audit persisten append-only sejak aksi tersebut tersedia, bukan no-op sampai Sprint 5. Log hanya diakses owner, tanpa secret/PII terbuka.

### AD-6 — UI mobile-first [FSD]

- **Binds:** NFR-01, NFR-10, UI-01..11, AKS-01..11
- **Prevents:** Operasi hanya usable desktop atau aksi kritis ambigu.
- **Rule:** Identitas maroon; satu aksi utama per layar; loading/empty/error/success; label/fokus/kontras/alt text. Pola tabel <768 px dan dialog aksi kritis mengikuti FSD 5.4.

### AD-7 — Background dan operasi [FSD]

- **Binds:** ARC-03, ARC-08, SEC-12..14, NFR-06, NFR-12
- **Prevents:** Expiry, rekonsiliasi, notifikasi, tracking, export atau backup gagal diam-diam.
- **Rule:** Queue/worker/scheduler mendukung retry idempotent, log terstruktur/correlation ID, monitoring kegagalan dan pemulihan. Backup database serta file/evidence terenkripsi, restore diuji.

### AD-8 — Stack [ADOPTED 2026-11-28, keputusan teknis pelengkap atas izin user]

- **Binds:** semua story; ARC-01..ARC-08
- **Prevents:** Story berbeda memilih runtime, ORM, queue, atau UI toolkit berbeda.
- **Rule:** Laravel 13 dengan starter kit React resmi (Inertia 3 + React 19 + TypeScript + Tailwind 4 + shadcn/ui + Vite); PHP 8.4; MySQL 8.4 LTS (InnoDB, utf8mb4); queue, scheduler, cache dan session driver `database`; file di disk `private` (evidence/export) dan `public` (media katalog). UI hanya lewat Inertia page yang dirender controller Laravel; tidak ada REST/GraphQL API publik terpisah, state client global (Redux dsb.), Redis, atau microservice tanpa AD baru. Endpoint JSON hanya untuk webhook provider.

### AD-9 — Struktur modul [ADOPTED]

- **Binds:** ARC-M01..14, AD-1, ARC-P05
- **Prevents:** Modul menulis tabel modul lain atau dua story membuat folder berbeda untuk modul yang sama.
- **Rule:** `app/Modules/<Modul>/{Domain,Actions,Contracts,Infrastructure,Http,Jobs,Listeners}`. Modul lain hanya memanggil kelas di `Contracts/` milik pemilik; query Eloquent lintas modul hanya baca dan hanya di Analytics. Props Inertia dibentuk oleh `Http/Resources` modul pemilik (bukan model Eloquent mentah) dan punya tipe padanan di `resources/js/types/<modul>.ts`; halaman di `resources/js/pages/{storefront,admin}/<modul>/`. Perubahan status hanya melalui `Actions/` pemilik, di dalam `DB::transaction` dengan `lockForUpdate` untuk order/stok/payment/refund.

### AD-10 — Uang, waktu, identitas [ADOPTED]

- **Binds:** DAT-01..39, BRULE-02, BRULE-15
- **Prevents:** Pembulatan, zona waktu atau format nomor berbeda antar modul.
- **Rule:** Nominal rupiah = integer `BIGINT UNSIGNED` (tanpa float/decimal); persentase = basis poin integer, pembulatan half-up satu kali di Domain pemilik. Timestamp disimpan UTC, ditampilkan `Asia/Jakarta`. PK `bigint`; nomor publik (`order_number`, `invoice_number`, `return_number`) string unik terpisah dari PK. Enum status = PHP backed enum string, nilainya persis nama status FSD 5.3. Client React hanya memformat (`Intl.NumberFormat('id-ID')`) dan tidak pernah menghitung harga, diskon, ongkir, atau total; semua angka datang dari server (SEC-03).

### AD-11 — Kontrak port provider [ADOPTED]

- **Binds:** AD-4, PaymentGatewayPort, ShippingPort, TrackingPort, EmailPort, SocialPublisherPort
- **Prevents:** Tiap story mendefinisikan port, payload, atau error sendiri.
- **Rule:** Interface di `Contracts/` modul pemilik (tabel kontrak `architecture.md`); input/output DTO `readonly`; driver dipilih `config('services.<port>.driver')` = `mock` (default dev/test) atau nama provider. Kegagalan dilempar `ProviderException{code, retryable}`. Panggilan yang mengubah state di provider membawa `idempotency_key`. Mock deterministik: skenario dipilih dari nilai input, tanpa jaringan.

### AD-12 — Integrasi antar modul [ADOPTED]

- **Binds:** ARC-03, ARC-P03..04, AD-2, AD-7
- **Prevents:** Efek sama dijalankan sinkron di satu story dan asinkron di story lain, atau efek terjadi sebelum commit.
- **Rule:** Pemilik mendispatch domain event (katalog di `architecture.md`) dengan `afterCommit`; efek sekunder (notifikasi, tracking, analytics, audit turunan) memakai listener `ShouldQueue` yang idempotent terhadap `event_id`. Efek yang menentukan konsistensi transaksi (reservasi stok saat checkout, release saat expired/cancel) dipanggil sinkron via `Contracts/` di dalam transaksi pemilik. Modul lain tidak pernah memanggil transisi status modul lain secara sinkron; mereka mendispatch event yang ditangani listener milik pemilik status.

### AD-13 — Testing [ADOPTED]

- **Binds:** DoD FSD 4.7, semua AC
- **Prevents:** Story memakai runner atau gaya fixture berbeda.
- **Rule:** Pest (pilihan starter kit). Minimal satu Feature test per AC story, memakai `assertInertia` untuk halaman; provider selalu lewat driver `mock` atau `Http::fake()`; factory per model di `database/factories`; nilai kebijakan bisnis diambil dari fixture dev PRD, bukan literal di test.

### AD-14 — Kontrak progresif [ADOPTED 2026-11-28, readiness gate]

- **Binds:** urutan sprint FSD 4.5, AD-9, AD-11, semua story yang memakai modul yang belum dibangun
- **Prevents:** Story awal mengarang perilaku modul yang dijadwalkan belakangan, atau story pemilik mengubah signature yang sudah dipakai.
- **Rule:** Story konsumen pertama membuat kontrak di `Contracts/` modul pemilik beserta implementasi default yang tercatat di tabel *Implementasi default* `architecture.md`. Story pemilik mengganti implementasi, tidak mengubah signature; perubahan signature butuh `bmad-correct-course`. Settings, audit log, dan EmailPort dibuat sejak Sprint 1 karena dipakai lintas sprint.

## Consistency Conventions

| Concern | Convention |
|---|---|
| Identitas | ID UC/FR/BRULE/DAT/ARC/SEC asli FSD dipertahankan; PBI-18 tetap 18.1; PBI-17 Won't. |
| Snapshot | Harga/diskon/HPP/biaya/rule agen pada order tidak berubah saat master berubah; available=on_hand-reserved≥0. |
| Profit | Rumus dan definisi metrik mengikuti metric dictionary PRD §12A (fixture dev): promo sudah di omzet, subsidi masuk biaya ongkir toko, tidak ada double-count. |

## Stack

| Name | Version |
|---|---|
| PHP | 8.4 |
| Laravel framework | 13.x |
| Laravel starter kit | React (Inertia 3, React 19, TypeScript, Tailwind 4, shadcn/ui) |
| MySQL | 8.4 LTS |
| Test runner | Pest (bawaan starter kit) |
| BMAD Method (tooling) | 6.12.4 |

## Structural Seed

```text
app/Modules/
  Identity/ Customer/ Catalog/ Inventory/ Pricing/ Checkout/ Order/
  Payment/ Shipping/ Promotion/ Return/ Notification/ Analytics/ Administration/
    Domain/ Actions/ Contracts/ Infrastructure/ Http/ Jobs/ Listeners/
database/migrations/   # prefix nama file per modul, mis. 2026_..._inventory_create_stock_balances
resources/js/pages/    # storefront/<modul>/, admin/<modul>/ (Inertia page)
resources/js/types/    # <modul>.ts, padanan Http/Resources
routes/web.php         # storefront + admin; routes/webhooks.php tanpa CSRF, dengan verifikasi signature
```

```mermaid
graph TD
  UI[ARC-01 Inertia + React] --> API[ARC-02 Controller + Actions]
  API --> Domain[ARC-04 Domain]
  Jobs[ARC-03 Queue database + scheduler] --> Domain
  Domain --> Data[ARC-05 MySQL 8.4 + disk private/public]
  API --> Adapters[ARC-06 Port + driver mock/provider]
  Jobs --> Adapters
  Security[ARC-07 Policy/Gate, middleware] -.-> API
  Ops[ARC-08 log JSON + correlation ID] -.-> Jobs
```

## Capability → Architecture Map

| Capability / Area | Lives in | Governed by |
|---|---|---|
| UC-001 identity | ARC-M01 | AD-5 |
| UC-002/003/010 catalog | ARC-M03 | AD-1, AD-6 |
| UC-004/005 cart/checkout | ARC-M06, dengan M04/M05/M09/M10 | AD-1..4 |
| UC-006/007 payment/COD | ARC-M08, M07 | AD-2..5 |
| UC-008/013 order/invoice/cancel | ARC-M07, M12 | AD-2..5 |
| UC-009/012 shipping/fulfillment | ARC-M09, M07 | AD-2, AD-4, AD-7 |
| UC-011 inventory | ARC-M04 | AD-1..3 |
| UC-014/015 return | ARC-M11, M08 | AD-2..5 |
| UC-016 pricing/HPP | ARC-M05 | AD-1, AD-5 |
| UC-017/018 customer/agent | ARC-M02 | AD-2, AD-5 |
| UC-019..021 promotion/campaign | ARC-M10 | AD-4..6 |
| UC-022 analytics | ARC-M13 | AD-1, AD-7 |
| UC-023 administration | ARC-M14 | AD-5, AD-7 |

## Deferred / Open Questions

- **Ditutup 2026-11-28:** stack (B-01) oleh AD-8; kontrak port/event (B-02) oleh AD-11/AD-12 dan tabel `architecture.md`.
- **Ditutup 2026-11-28 (fixture dev):** metric dictionary dan contoh transaksi di PRD §12A; jawaban fixture pertanyaan 9 = shipping charged dipisah dari omzet.
- Kebijakan COD, HPP minimum, margin, agen, retur, threshold approval dan stacking memakai fixture dev PRD §12A sebagai setting yang dapat diganti Product Owner; bukan nilai produksi. Revisit sebelum UAT.
- Provider payment (pertanyaan 2), shipping (4), notifikasi (10) dapat dikembangkan dengan mock; social (11) opsional dengan link manual. PBI-17 tetap Won't.
- Hosting produksi, object storage produksi (S3-compatible) dan mailer produksi Deferred: dev memakai disk lokal dan mailer `log`. Revisit sebelum staging Sprint 2 (SEC-04 webhook HTTPS publik).
- Deploy/environment/security mengikuti FSD; produk hosting, jadwal/tanggal final dan nilai usulan security tetap menunggu penetapan, bukan klaim telah disetujui.
