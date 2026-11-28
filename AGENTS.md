# AGENTS.md — Guideline untuk Agen AI

Berlaku untuk semua agen (Claude Code, Codex, Cursor, Copilot, dll.) yang bekerja di repo ini. Jika aturan di sini bertentangan dengan permintaan user, tanyakan dulu; jangan diam-diam melanggar.

## Konteks

Mecca Store Marketplace: website penjualan langsung Danis Boutique (Laravel 13 + React/Inertia). Proyek kuliah Kelompok 4, 5 developer manusia. Perencanaan selesai; implementasi berjalan per story di Sprint 7–12.

## Sumber kebenaran (urutan prioritas)

1. `FSD_Kelompok4.pdf` — requirement bisnis. Jangan menambah fitur atau keputusan di luar FSD.
2. `_bmad-output/planning-artifacts/architecture/.../ARCHITECTURE-SPINE.md` — aturan AD-1..AD-14 (mengikat). Kontrak port, kontrak antar modul, katalog event, dan tabel *Implementasi default*: `architecture.md` di folder yang sama.
3. `_bmad-output/planning-artifacts/prds/.../prd.md` — nilai kebijakan dev di §12A (COD, ongkir, margin, agen, retur, promo, metrik, keamanan).
4. File story di `_bmad-output/implementation-artifacts/stories/` — AC, tasks, dependensi, DoD story yang sedang dikerjakan.
5. `pbi-source/` — detail PBI asli; referensi saja, bukan story aktif.

Sebelum menulis kode, baca story yang ditugaskan + spine. Jika story ambigu atau bertentangan dengan spine/FSD, berhenti dan tanyakan.

## Stack (AD-8) — jangan diganti

PHP 8.4, Laravel 13, starter kit React (Inertia 3, React 19, TypeScript, Tailwind 4, shadcn/ui, Vite), MySQL 8.4, queue/scheduler/cache/session driver `database`, Pest.
**Dilarang** tanpa AD baru: REST/GraphQL API publik, Redux/state global client, Redis, microservice, ORM/runner lain. Endpoint JSON hanya untuk webhook provider (`routes/webhooks.php`).

## Aturan kode wajib

- **Modul (AD-9):** `app/Modules/<Modul>/{Domain,Actions,Contracts,Infrastructure,Http,Jobs,Listeners}`. Modul lain hanya memanggil `Contracts/` milik pemilik; query lintas modul hanya baca dan hanya di Analytics. Pemilik tiap tabel: `architecture.md`.
- **Status (AD-2):** transisi hanya lewat `Actions/` pemilik, enum/guard sesuai FSD 5.3, di dalam `DB::transaction` + `lockForUpdate` untuk order/stok/payment/refund. Panggilan provider di luar transaksi DB.
- **Uang & waktu (AD-10):** rupiah = integer `BIGINT UNSIGNED` (tanpa float/decimal); persen = basis poin integer; simpan UTC, tampil `Asia/Jakarta`; enum = PHP backed enum string dengan nama status persis FSD 5.3. React **tidak pernah** menghitung harga/diskon/ongkir/total — hanya memformat angka dari server.
- **Provider (AD-4, AD-11):** lewat port (`PaymentGatewayPort`, `ShippingPort`, `TrackingPort`, `EmailPort`, `SocialPublisherPort`), DTO `readonly`, driver `mock` default dev/test, `ProviderException{code, retryable}`, `idempotency_key` untuk panggilan yang mengubah state.
- **Event (AD-12):** efek sekunder via domain event `afterCommit` + listener `ShouldQueue` idempotent terhadap `event_id`. Jangan memanggil transisi status modul lain secara sinkron.
- **Idempotensi (AD-3):** webhook dedup `(provider, provider_event_id)`; refund tidak boleh melebihi eligible paid amount.
- **Akses & audit (AD-5):** RBAC di route/service/data scope; aksi kritis tercatat di audit log append-only; jangan log secret/PII.
- **Kontrak progresif (AD-14):** jika modul pemilik belum dibangun, buat kontrak di `Contracts/` pemiliknya dengan implementasi default sesuai tabel di `architecture.md`. Jangan mengubah signature kontrak yang sudah ada.
- **Kebijakan bisnis:** baca dari `Settings::get('<key>')` (key PRD §12A), bukan literal di kode atau test.
- **UI (AD-6):** mobile-first, identitas maroon dari design system Figma, satu aksi utama per layar, state loading/empty/error/success, aksesibilitas dasar. Ikuti frame Figma FR terkait (desainer tercantum di story). Props Inertia dibentuk `Http/Resources` + tipe di `resources/js/types/<modul>.ts`; halaman di `resources/js/pages/{storefront,admin}/<modul>/`.
- **Secret:** hanya di `.env`/environment; database menyimpan `secret_ref`. Repo ini **public** — jangan commit kredensial, data pelanggan, atau email pribadi.

## Testing (AD-13)

- Minimal satu Feature test Pest per AC story; `assertInertia` untuk halaman.
- Provider selalu lewat driver `mock` atau `Http::fake()`; tidak ada panggilan jaringan nyata di test.
- Factory per model di `database/factories`; nilai kebijakan dari fixture PRD §12A.
- Jangan klaim selesai tanpa menjalankan `php artisan test` dan melihat hasilnya hijau.

## Alur kerja Git

- `main` diproteksi: **tidak ada push langsung**, tidak ada force push. Semua perubahan lewat PR yang disetujui code owner (`.github/CODEOWNERS`).
- Satu branch per story: `story/<key>` (mis. `story/1-1`); perbaikan dokumen: `docs/<topik>`.
- Commit kecil dengan pesan jelas (bahasa Indonesia atau Inggris, konsisten per PR). Jangan menyertakan file di luar cakupan story.
- Jangan commit file yang di-ignore (`.agents/`, `_bmad/`, draft, arsip). Jangan menghapus `.gitignore` entry.
- Jangan menjalankan `git push --force`, `git reset --hard` pada branch bersama, atau mengubah ruleset repo.

## Dokumen perencanaan

- **Jangan** mengubah teks AC, nomor epic/story, atau nomor sprint. Epic mengikuti nomor PBI FSD (Epic 0 = fondasi, PBI-17 Won't). Sprint implementasi = 7–12 (Sprint 1–6 milik riset/desain di Notion).
- Perubahan lingkup/signature/AC butuh `bmad-correct-course`, bukan edit langsung.
- Saat status story berubah, perbarui `sprint-status.yaml` (`ready-for-dev` → `in-progress` → `review` → `done`), lalu jalankan:
  ```bash
  python .sharrowkin/scripts/verify_bmad_readiness.py
  cd .sharrowkin/scripts && python -m unittest test_bmad_artifacts
  ```
  Keduanya harus PASS/OK sebelum PR.
- Board Notion tim memakai ID `S-<key>` (mis. `S-1.1`); status di sana diperbarui manusia atau agen yang punya akses Notion.

## Definition of Done (ringkas, FSD 4.7)

Semua AC lolos test Pest di CI · transisi invalid ditolak server-side · operasi kritis atomic · layar usable di smartphone dengan semua state · perubahan kritis masuk activity log · `migrate --seed` bersih dari nol · PR di-review anggota lain (dan reviewer UI bila ada tampilan).

## Gaya respons agen

Bahasa Indonesia untuk penjelasan ke tim. Sebut file sebagai `path:line`. Laporkan hasil test apa adanya; jika ada langkah yang dilewati, katakan.
