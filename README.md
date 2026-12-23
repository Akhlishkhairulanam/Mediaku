# MedikaKu — Telehealth Self-Assessment Platform

**MedikaKu** adalah aplikasi web frontend telehealth self-assessment berbasis **Laravel 13 + Blade + Tailwind CSS v4 + Alpine.js** yang terintegrasi penuh dengan **REST API Telehealth Dosen** menggunakan autentikasi **Bearer Token server-side**.

> **Catatan Arsitektur Penting:**  
> Backend utama self-assessment, penyimpanan draf, validasi resmi, perhitungan skor GAD-7, peninjauan petugas, klarifikasi, dan tindak lanjut sepenuhnya dikelola oleh **REST API Telehealth Dosen** (`https://telehealth.informatikaunimus.site/api`). Laravel berperan sebagai penyaji tampilan Blade, pengelolaan session & konteks pasien, serta Backend-for-Frontend (BFF) API Proxy agar Bearer Token tetap aman di server.

---

## Fitur Utama

- **14 Halaman Lengkap Berbasis Google Stitch**: Design System, Beranda Pasien Desktop, Beranda Pasien Mobile, Petunjuk & Persetujuan, Formulir Keluhan Dinamis (`FRM-KELUHAN`), Peninjauan Jawaban, Pengiriman Berhasil, Riwayat Assessment, Hasil Assessment, Pelacakan Status & Timeline, Tanggapan Klarifikasi, Informasi Tindak Lanjut, Kuesioner Kecemasan (`FRM-GAD7`), serta Pengaturan & Diagnostik API.
- **100% Formulir Dinamis dari API (`GET /forms/{form_id}`)**: Mendukung 7 tipe pertanyaan (`text`, `textarea`, `single_choice`, `multi_choice` dengan opsi `exclusive`, `scale`, `number`, `date`), evaluasi `show_if` (`equals`, `in`, `includes`, `filled`, `any`, `all`), stepper multi-langkah, simpan draf (`PATCH`), dan validasi resmi (`POST /forms/{form_id}/validate`).
- **Keamanan Token Bearer**: Token pasien (`P-001`, `P-002`, `P-003`) disimpan eksklusif di file `.env` dan tidak pernah dikirim ke browser, JavaScript, Blade, log, maupun ZIP.
- **Siap Jalankan di Laragon Tanpa Database Lokal**: Menggunakan `SESSION_DRIVER=file` dan `CACHE_STORE=file` sehingga langsung berjalan tanpa perlu membuat tabel asesmen lokal.

---

## Panduan Instalasi & Penggunaan di Laragon (Windows)

### 1. Persiapan Laragon
1. Unduh dan instal **Laragon Full** dari situs resmi Laragon (`https://laragon.org`).
2. Jalankan aplikasi **Laragon** dan klik tombol **Start All** (minimal layanan Apache/Nginx bila ingin memakai domain virtual `.test`, atau cukup gunakan `php artisan serve`).
3. Pastikan direktori web Laragon tersedia (umumnya `C:\laragon\www`).

### 2. Persiapan PHP dan Composer
1. Pastikan versi **PHP ≥ 8.3** aktif di Laragon (*Menu Laragon → PHP → Version → pilih PHP 8.3.x*).
2. Pastikan ekstensi PHP `curl`, `openssl`, `mbstring`, `fileinfo` aktif pada `php.ini`.
3. Buka **Terminal Laragon** (*klik tombol Terminal di Laragon*) lalu verifikasi:
   ```bash
   php -v
   composer -V
   ```

### 3. Persiapan Node.js dan NPM
1. Pastikan **Node.js (v20+ / v24 LTS)** sudah terpasang (bisa dari `https://nodejs.org` atau bawaan Laragon).
2. Verifikasi versi melalui terminal:
   ```bash
   node -v
   npm -v
   ```
   *(Jika PowerShell menolak `npm` karena Execution Policy, gunakan `npm.cmd -v` atau jalankan lewat Terminal Cmder bawaan Laragon.)*

### 4. Ekstrak ZIP
1. Ekstrak file `MedikaKu-Laravel-Complete.zip` ke dalam folder Laragon:
   ```text
   C:\laragon\www\medikaku
   ```
2. Pastikan file `artisan`, `composer.json`, `package.json`, dan `.env.example` berada langsung di dalam folder `C:\laragon\www\medikaku`.

### 5. Membuka Project di VS Code
1. Buka **Visual Studio Code**.
2. Pilih **File → Open Folder...** lalu arahkan ke `C:\laragon\www\medikaku`.
3. Buka terminal terintegrasi VS Code (`Ctrl + `` `).

### 6. Instalasi Composer
Jalankan perintah berikut untuk mengunduh seluruh dependency PHP Laravel:
```bash
composer install
```

### 7. Instalasi NPM
Jalankan perintah berikut untuk mengunduh Tailwind CSS v4, Vite, dan Alpine.js:
```bash
npm install
```
*(Alternatif di PowerShell Windows: `npm.cmd install`)*

### 8. Konfigurasi `.env`
Salin file contoh konfigurasi dan buat kunci enkripsi aplikasi Laravel:
```bash
copy .env.example .env
php artisan key:generate
```
Pastikan baris berikut tetap menggunakan driver file (default di `.env.example`):
```env
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
TELEHEALTH_API_BASE_URL=https://telehealth.informatikaunimus.site/api
```

### 9. Pengisian NIM, Nama, dan Kelas Mahasiswa
Buka file `.env` di VS Code dan isi identitas mahasiswa Anda (terpisah dari akun pasien & token):
```env
STUDENT_NIM=G2A021001
STUDENT_NAME="Nama Lengkap Mahasiswa"
STUDENT_CLASS=TI-5A
```
*(Gunakan tanda kutip ganda jika nama mengandung spasi.)*

### 10. Pengisian Token Akun Pasien
Masukkan token resmi dari dosen (berawalan `tlh_pasien_`) pada file `.env` lokal Anda:
```env
TELEHEALTH_TOKEN_P001=tlh_pasien_isi_token_p001_dari_dosen
TELEHEALTH_TOKEN_P002=tlh_pasien_isi_token_p002_dari_dosen
TELEHEALTH_TOKEN_P003=tlh_pasien_isi_token_p003_dari_dosen
```
> **PENTING:** Jangan pernah membagikan file `.env`, mengunggah token ke GitHub/Git publik, atau menuliskannya di kode sumber!

### 11. Memilih Akun Pasien
- Anda dapat mengatur akun bawaan melalui `.env`:
  ```env
  TELEHEALTH_DEFAULT_PATIENT=P-001
  ```
- Anda juga dapat berpindah antara akun **P-001**, **P-002**, dan **P-003** langsung dari menu **Pengaturan & API** (`/settings`) pada aplikasi tanpa pernah menampilkan nilai token di browser.

### 12. Menjalankan Project
Jalankan server lokal Laravel:
```bash
php artisan serve
```
Lalu buka browser dan akses:
- `http://127.0.0.1:8000` (via `php artisan serve`), atau
- `http://medikaku.test` (bila menjalankan via Virtual Host otomatis Laragon dengan document root menunjuk ke folder `public/`).

### 13. Menguji Koneksi API
1. Buka halaman **Pengaturan & API** di `http://127.0.0.1:8000/settings`.
2. Periksa panel **Status Koneksi API**:
   - **Cek API Publik (`GET /`)** harus menunjukkan status `HTTP 200`.
   - **Profil Pasien (`GET /me`)** harus menunjukkan `HTTP 200` beserta nama pasien dari server dosen.
3. Jalankan pula suite pengujian otomatis PHPUnit untuk memverifikasi alur aplikasi:
   ```bash
   php artisan test
   ```

### 14. Menjalankan Build Produksi Frontend
Sebelum menjalankan aplikasi atau setelah melakukan perubahan CSS/JS, jalankan:
```bash
npm run build
```
*(Atau `npm.cmd run build` di PowerShell Windows.)*  
Untuk pengembangan aktif dengan Hot Module Replacement (HMR):
```bash
npm run dev
```

### 15. Troubleshooting

| Gejala / Error | Penyebab Umum | Solusi |
|---|---|---|
| `npm.ps1 cannot be loaded because running scripts is disabled` | Execution Policy PowerShell Windows memblokir skrip `.ps1`. | Gunakan `npm.cmd install` dan `npm.cmd run build`, atau gunakan **Terminal Laragon (Cmder)**. |
| `HTTP 401 — Autentikasi API Diperlukan` | Token pada `.env` kosong atau salah salin. | Periksa `TELEHEALTH_TOKEN_P001`..`P003` di `.env`, pastikan tidak ada spasi ekstra, lalu jalankan `php artisan config:clear`. |
| `HTTP 422 — Data mahasiswa belum lengkap` | `STUDENT_NIM`, `STUDENT_NAME`, atau `STUDENT_CLASS` kosong. | Lengkapi di `.env` atau isi melalui menu `/settings`. |
| `HTTP 409 — Konflik Status Laporan` | Mencoba mengubah/menghapus laporan yang sudah dikirim, atau menjawab klarifikasi dua kali. | Perilaku ini sesuai aturan API dosen. Buat asesmen baru bila ingin menguji pengisian ulang. |
| `Vite manifest not found` | Asset frontend belum dibuild. | Jalankan `npm run build` (atau `npm.cmd run build`). |
| `could not find driver (sqlite)` | `SESSION_DRIVER` masih menunjuk ke `database`. | Pastikan pada `.env` tertulis `SESSION_DRIVER=file` dan `CACHE_STORE=file`, lalu jalankan `php artisan config:clear`. |
| `cURL error 60: SSL certificate problem` | Sertifikat CA belum terkonfigurasi di PHP Laragon. | Aktifkan `curl.cainfo` dan `openssl.cafile` di `php.ini` Laragon menunjuk ke `cacert.pem`. |

---

## Struktur Folder Proyek

```text
medikaku/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php        # Beranda Desktop (/), Mobile (/mobile), Design System (/design-system)
│   │   ├── AssessmentController.php       # Petunjuk & Persetujuan, Buat Draf, Form Dinamis, Review, Submit, Success
│   │   ├── AssessmentProxyController.php  # BFF JSON Proxy (/api-proxy/*) untuk PATCH/PUT draft, validate, & health
│   │   ├── Gad7Controller.php             # Kuesioner Kecemasan GAD-7 (FRM-GAD7)
│   │   ├── HistoryController.php          # Riwayat Assessment (?nim=) & Hapus Draf (DELETE)
│   │   ├── ResultController.php           # Hasil Assessment resmi dari API (/hasil)
│   │   ├── TrackingController.php         # Pelacakan Status terpisah & Timeline (/status)
│   │   ├── ClarificationController.php    # Daftar & Balasan Klarifikasi Petugas (/clarifications/{cid}/reply)
│   │   ├── FollowUpController.php         # Ikhtisar & Detail Tindak Lanjut Medis (/follow-up)
│   │   └── SettingsController.php         # Switcher Pasien (P-001..P-003), Identitas Mahasiswa, Diagnostik API & UTS
│   ├── Providers/
│   │   └── AppServiceProvider.php         # Singleton Service + View Composer konteks pasien & mahasiswa (tanpa token)
│   ├── Services/
│   │   ├── TelehealthApiService.php       # Laravel HTTP Client ke REST API dosen dengan Bearer Token server-side
│   │   ├── PatientContextService.php      # Manajemen akun aktif (P-001..P-003) & identitas NIM/Nama/Kelas
│   │   └── ApiResponse.php                # DTO respons standar & helper kode HTTP (401/403/404/409/422/500/offline)
│   └── Support/
│       └── AssessmentHelper.php           # Normalisasi status, evaluasi show_if, format jawaban, ekstraksi opsi/error
├── config/
│   └── telehealth.php                     # Konfigurasi Base URL, timeout, 3 akun pasien (.env), & identitas mahasiswa
├── resources/
│   ├── css/app.css                        # Token warna & tipografi Tailwind CSS v4 (Plus Jakarta Sans & Spline Sans Mono)
│   ├── js/app.js                          # Alpine.js dynamicAssessmentForm & gad7Form (show_if, exclusive, AJAX proxy)
│   └── views/
│       ├── layouts/app.blade.php          # Layout responsif (Sidebar Desktop + Sticky Header + Mobile Bottom Nav)
│       ├── components/                    # status-badge, medical-disclaimer, api-error-banner, empty-state
│       ├── design-system/index.blade.php  # Halaman Design System
│       ├── dashboard/                     # index.blade.php (Desktop) & mobile.blade.php (Mobile)
│       ├── assessments/                   # instructions, form, review, success, gad7
│       ├── history/index.blade.php        # Riwayat Assessment
│       ├── results/show.blade.php         # Hasil Assessment (FRM-KELUHAN & GAD-7)
│       ├── tracking/status.blade.php      # Status Terpisah & Timeline
│       ├── clarification/show.blade.php   # Tanggapan Klarifikasi
│       ├── follow-up/                     # index.blade.php & show.blade.php
│       └── settings/index.blade.php       # Pengaturan & Diagnostik API
├── routes/web.php                         # 29 route aplikasi web & BFF proxy
├── tests/
│   ├── Unit/AssessmentHelperTest.php      # Pengujian evaluator show_if, normalisasi status, scale & error
│   └── Feature/MedikaKuFlowTest.php      # Pengujian seluruh alur halaman, API error, & proteksi kebocoran token
└── .env.example                           # Template konfigurasi environment (tanpa token asli)
```

---

## Daftar Halaman & Fitur

| No | Halaman | Route Laravel | Fitur Utama |
|---|---|---|---|
| 1 | **Design System** | `GET /design-system` | Palet warna Healthcare SaaS, tipografi, badge status pengiriman vs peninjauan terpisah, tombol & disclaimer medis |
| 2 | **Beranda Pasien (Desktop)** | `GET /` | Profil pasien, 5 kartu statistik, banner klarifikasi, daftar formulir (`FRM-KELUHAN` & `FRM-GAD7`), riwayat terbaru, progres UTS |
| 3 | **Beranda Pasien (Mobile)** | `GET /mobile` (& responsif `/`) | Tata letak kompak 360px–430px, 3 statistik cepat, kartu formulir, alert klarifikasi, bottom navigation bar |
| 4 | **Petunjuk & Persetujuan** | `GET /forms/{formId}/instructions` | Petunjuk dinamis dari API, disclaimer medis, informed consent wajib centang sebelum `POST /assessments` |
| 5 | **Formulir Keluhan (`FRM-KELUHAN`)** | `GET /assessments/{id}/edit` | Renderer dinamis bagian A–E, 7 tipe input, `show_if` (`equals`, `in`, `includes`, `filled`, `any`, `all`), `multi_choice` eksklusif, stepper, Simpan Draf (`PATCH`), validasi inline |
| 6 | **Peninjauan Jawaban** | `GET /assessments/{id}/review` | Validasi resmi `POST /forms/{formId}/validate`, persentase kelengkapan, pembedaan jelas *Terisi* vs *"Tidak"* vs *"Belum diisi"*, tautan edit per bagian, modal konfirmasi submit |
| 7 | **Pengiriman Berhasil** | `GET /assessments/{id}/success` | Konfirmasi ID asesmen, waktu kirim, status pengiriman & status peninjauan terpisah |
| 8 | **Riwayat Assessment** | `GET /history` | Filter wajib `?nim={NIM}`, tab status, pencarian, filter jenis formulir, lanjutkan draf & hapus draf (`DELETE`) |
| 9 | **Hasil Assessment** | `GET /assessments/{id}/results` | Ringkasan `FRM-KELUHAN` tanpa skor, skor/kategori/interpretasi & perbandingan `FRM-GAD7` resmi dari API, disclaimer medis |
| 10 | **Pelacakan Status & Timeline** | `GET /assessments/{id}/status` | Pemisahan eksplisit `status_pengiriman` dan `status_peninjauan`, `pesan_status`, timeline vertikal kronologis, muat ulang status |
| 11 | **Tanggapan Klarifikasi** | `GET /assessments/{id}/clarification` | Daftar permintaan klarifikasi menunggu & riwayat dijawab, form pengiriman balasan (`POST .../reply`) |
| 12 | **Informasi Tindak Lanjut** | `GET /follow-up` & `GET /assessments/{id}/follow-up` | Arahan petugas, jadwal konsultasi terkonfirmasi, referensi 5 tipe tindak lanjut resmi API |
| 13 | **Kuesioner Kecemasan (`FRM-GAD7`)** | `GET /forms/FRM-GAD7` | Skrining dinamis dari API, progres pengisian, validasi via API, simpan draf atau kirim langsung (skor resmi dihitung API) |
| 14 | **Pengaturan & Diagnostik API** | `GET /settings` | Switcher akun pasien lokal (`P-001`–`P-003`), pengaturan NIM/Nama/Kelas, cek koneksi API & status bukti fitur UTS |

---

## Daftar Endpoint REST API yang Diintegrasikan

Base URL: `https://telehealth.informatikaunimus.site/api` (Header: `Authorization: Bearer <token>`, `Accept: application/json`)

| Method | Endpoint | Penggunaan di MedikaKu |
|---|---|---|
| `GET` | `/` | Cek kesehatan API publik (tanpa token) pada Beranda & Pengaturan |
| `GET` | `/me?nim={NIM}` | Profil pasien (`nama`, `no_rm`) dan statistik asesmen pasien |
| `GET` | `/forms` | Daftar formulir tersedia (`FRM-KELUHAN`, `FRM-GAD7`) |
| `GET` | `/forms/{form_id}` | Definisi formulir dinamis (termasuk `GET /forms/FRM-KELUHAN` & `GET /forms/FRM-GAD7`) |
| `POST` | `/assessments` | Membuat draf baru atau mengirim langsung `FRM-GAD7` (`kirim: true`) |
| `PATCH` | `/assessments/{id}` | Menyimpan sebagian jawaban draf (melalui BFF `/api-proxy/assessments/{id}`) |
| `PUT` | `/assessments/{id}` | Mengganti seluruh jawaban draf bila diperlukan (`/api-proxy/assessments/{id}`) |
| `DELETE` | `/assessments/{id}` | Menghapus asesmen yang masih berstatus draf |
| `POST` | `/forms/{form_id}/validate` | Validasi jawaban tanpa menyimpan (step form, GAD-7, & halaman Review) |
| `POST` | `/assessments/{id}/submit` | Pengiriman final asesmen dari halaman Review |
| `GET` | `/assessments?nim={NIM}` | Daftar riwayat asesmen khusus NIM mahasiswa aktif |
| `GET` | `/assessments/{id}` | Detail lengkap asesmen dan jawaban tersimpan |
| `GET` | `/assessments/{id}/hasil` | Hasil resmi asesmen (ringkasan keluhan / skor & kategori GAD-7 + perbandingan) |
| `GET` | `/assessments/{id}/status` | Status pengiriman vs peninjauan, `pesan_status`, klarifikasi, tindak lanjut, & timeline |
| `POST` | `/assessments/{id}/clarifications/{cid}/reply` | Mengirim jawaban pasien atas permintaan klarifikasi petugas |
| `GET` | `/uts/{nim}` | Memantau status bukti fitur UTS dari server dosen |

---

## Catatan Pengujian & Keterbatasan

### 1. Hasil Pengujian Lokal Otomatis (Terverifikasi)
- **Laravel Route Verification (`php artisan route:list`)**: 29 route terdaftar dan valid.
- **PHPUnit Feature & Unit Tests (`php artisan test`)**: 17 pengujian lulus (114 assertions) menggunakan `Http::fake()` yang memverifikasi seluruh 14 halaman, alur `FRM-KELUHAN` (instructions → create draft → edit → PATCH draft → validate → review → submit → success), `FRM-GAD7`, riwayat + hapus draf, hasil, pelacakan status, klarifikasi, tindak lanjut, switcher akun `P-001`–`P-003`, penanganan status HTTP (`401`, `409`, `422`, `ConnectionException`), evaluator `show_if` (semua operator), serta jaminan **Bearer Token tidak bocor** ke HTML/JS/query URL.
- **Frontend Asset Build (`vite build`)**: Build produksi Tailwind CSS v4 + Alpine.js berhasil menghasilkan `public/build/manifest.json` dan bundle CSS/JS.

### 2. Pengujian Integrasi Live API & Keterbatasan
- **Integrasi Live dengan Token Asli**: Token Bearer asli pasien (`P-001`, `P-002`, `P-003`) dan NIM asli mahasiswa **tidak disertakan** di dalam source code maupun paket ZIP demi keamanan. Oleh karena itu, pengujian transaksi end-to-end dengan akun asli terhadap `https://telehealth.informatikaunimus.site/api` perlu dijalankan mahasiswa setelah mengisi `.env` lokal dan membuka menu `/settings`.
- **Aksi Petugas Peninjau**: Permintaan klarifikasi (`perlu_klarifikasi`) dan pencatatan tindak lanjut (`sudah_ditinjau`) berasal dari peran petugas/dosen pada backend REST API. Halaman Klarifikasi dan Tindak Lanjut akan menampilkan *empty state* informatif bila petugas belum membuat klarifikasi/arahan untuk laporan tersebut.
- **Ketergantungan Font & Ikon Eksternal**: Font `Plus Jakarta Sans`, `Spline Sans Mono`, dan ikon `Material Symbols Outlined` dimuat dari Google Fonts CDN. Saat lingkungan benar-benar offline, browser akan otomatis menggunakan fallback font sistem (`ui-sans-serif`, `ui-monospace`).

---

## Dokumentasi Pendukung

- [`PROJECT_AUDIT.md`](PROJECT_AUDIT.md) — Hasil audit halaman Google Stitch, field, komponen, dan kebutuhan API.
- [`API_MAPPING.md`](API_MAPPING.md) — Pemetaan lengkap halaman frontend ke endpoint REST API dosen & matriks penanganan status HTTP.
- [`IMPLEMENTATION_PLAN.md`](IMPLEMENTATION_PLAN.md) — Tahapan pengembangan aplikasi MedikaKu.
