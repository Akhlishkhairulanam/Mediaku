# API MAPPING — MedikaKu ↔ REST API Telehealth Dosen

Base URL Resmi: `https://telehealth.informatikaunimus.site/api`  
Autentikasi: `Authorization: Bearer <TOKEN>` (dikelola eksklusif server-side oleh Laravel `TelehealthApiService`, tidak pernah dikirim ke browser).  
Header Standar: `Accept: application/json`, `Content-Type: application/json`.

---

## 1. Pemetaan Halaman Frontend ke Endpoint API

| Halaman Frontend | Route Laravel | Endpoint API Dosen | Method | Payload / Query | Data Respons yang Dipakai | Loading State | Error State |
|---|---|---|---|---|---|---|---|
| **Beranda Pasien (Desktop & Mobile)** | `GET /` | `/` <br> `/me` <br> `/forms` <br> `/assessments` <br> `/uts/{nim}` | `GET` | `?nim={NIM}` pada `/me` & `/assessments` | Status aktif API, profil pasien (`nama`, `id`, `no_rm`), statistik (`total`, `draft`, `menunggu_peninjauan`, `perlu_klarifikasi`, `sudah_ditinjau`), daftar formulir (`FRM-KELUHAN`, `FRM-GAD7`), 3–5 riwayat terbaru, status bukti fitur UTS | Skeleton / badge sinkronisasi | Banner error 401/koneksi gagal dengan tombol *Coba Lagi* & tombol ke `/settings`; tidak menampilkan data dummy sebagai data resmi |
| **Petunjuk & Persetujuan** | `GET /forms/{formId}/instructions` | `/forms/{formId}` | `GET` | — | `judul`, `deskripsi`, `estimasi_waktu`, `periode_pelaporan`, `petunjuk`, `persetujuan`, jumlah bagian | Spinner / skeleton halaman | 404 Formulir tidak ditemukan; 401 Token tidak valid; tombol kembali ke Beranda |
| **Mulai Assessment (Buat Draf)** | `POST /forms/{formId}/start` | `/assessments` | `POST` | `{"form_id", "persetujuan": true, "mahasiswa": {"nim", "nama", "kelas"}}` | `data.id` (ID asesmen baru, HTTP 201) -> redirect ke `/assessments/{id}/edit` | Tombol disabled + spinner `"Membuat Draf..."` | 422 (data mahasiswa/persetujuan tidak valid) tampil alert spesifik; 401/500 tampil pesan error |
| **Formulir Dinamis FRM-KELUHAN** | `GET /assessments/{id}/edit` | `/assessments/{id}` <br> `/forms/{formId}` | `GET` | — | `answers` tersimpan, `status_pengiriman`, `sections[]`, `questions[]` (`id`, `label`, `type`, `required`, `options`, `show_if`, `min`, `max`, `satuan`, `max_length`, `pesan_wajib`) | Loading state saat fetch | 404 tidak ditemukan; jika `status_pengiriman == terkirim` tampil info read-only + redirect ke detail/hasil |
| **Simpan Draf (AJAX / Step)** | `PATCH /api-proxy/assessments/{id}` | `/assessments/{id}` | `PATCH` | `{"answers": {...}}` | `kelengkapan`, `answers`, pesan konfirmasi tersimpan | Indikator `"Menyimpan draf..."` pada header & tombol | 422 tampil error tepat di bawah field terkait (`errors[question_id]`); 409 tampil pesan *"Formulir sudah dikirim dan tidak dapat diubah"*; 401/500/offline tampil toast error tanpa mengklaim tersimpan |
| **Validasi Jawaban (AJAX / Review)** | `POST /api-proxy/forms/{formId}/validate` | `/forms/{formId}/validate` | `POST` | `{"nim": "{NIM}", "answers": {...}}` | `valid`, `errors`, `kelengkapan`, `pertanyaan_tampil`, `hasil_pratinjau` | Spinner validasi | Menampilkan error per field tepat di bawah pertanyaan; 400/401/500 tampil alert |
| **Peninjauan Jawaban** | `GET /assessments/{id}/review` | `/assessments/{id}` <br> `/forms/{formId}` <br> `/forms/{formId}/validate` | `GET` / `POST` | `{"nim", "answers"}` | `valid`, `errors`, `kelengkapan`, `pertanyaan_tampil`, daftar jawaban lengkap vs `"Tidak"` vs `"Belum diisi"` | Loading halaman | Jika `valid == false`, tombol Kirim dinonaktifkan dan daftar kolom belum lengkap ditautkan ke step terkait |
| **Submit Assessment** | `POST /assessments/{id}/submit` | `/assessments/{id}/submit` | `POST` | — | `id`, `status_pengiriman`, `status_peninjauan`, `submitted_at`, pesan sukses | Modal tombol loading `"Mengirim..."` | 422 tampil daftar field wajib kosong & kembali ke review; 409 tampil pesan sudah dikirim sebelumnya |
| **Pengiriman Berhasil** | `GET /assessments/{id}/success` | `/assessments/{id}` <br> `/assessments/{id}/status` | `GET` | — | ID asesmen, waktu kirim, `status_pengiriman` (`kode`/`label`), `status_peninjauan` (`kode`/`label`), `pesan_status` | Standard render | 404/401 banner error |
| **Riwayat Assessment** | `GET /history` | `/assessments` | `GET` | `?nim={NIM}` + opsional `form_id`, `status_pengiriman`, `status_peninjauan` | Daftar laporan milik NIM, judul, form_id, tanggal, status pengiriman, status peninjauan, kelengkapan, ringkasan skor GAD-7, info klarifikasi/tindak lanjut | Skeleton list | Empty state bila belum ada riwayat; error banner bila API gagal |
| **Hapus Draf** | `DELETE /assessments/{id}` | `/assessments/{id}` | `DELETE` | — | Konfirmasi penghapusan draf (HTTP 200) | Tombol loading `"Menghapus..."` | 409 jika bukan draf (*"Hanya draf yang dapat dihapus"*); 404 tidak ditemukan |
| **Hasil Assessment** | `GET /assessments/{id}/results` | `/assessments/{id}/hasil` <br> `/assessments/{id}` | `GET` | — | Ringkasan jawaban & kelengkapan (`FRM-KELUHAN`); skor resmi 0–21, kategori, interpretasi, dan perbandingan perubahan dari laporan sebelumnya (`FRM-GAD7`); keterbatasan hasil | Standard render | 404/401/500 error banner |
| **Pelacakan Status & Timeline** | `GET /assessments/{id}/status` | `/assessments/{id}/status` <br> `/assessments/{id}` | `GET` | — | `status_pengiriman`, `status_peninjauan`, `pesan_status`, `peninjau`, `klarifikasi` (menunggu & riwayat), `tindak_lanjut`, `timeline[]` | Tombol `"Muat Ulang Status"` dengan spinner | 404/401/500 error banner |
| **Tanggapan Klarifikasi** | `GET /assessments/{id}/clarification` <br> `POST /assessments/{id}/clarifications/{cid}/reply` | `/assessments/{id}/status` <br> `/assessments/{id}/clarifications/{cid}/reply` | `GET` <br> `POST` | `{"jawaban": "..."}` | Pertanyaan klarifikasi, `cid`, peninjau, waktu, status terbaru (`klarifikasi_dijawab`) | Tombol disabled + spinner `"Mengirim..."` | 422 jika jawaban kosong; 409 jika klarifikasi sudah dijawab; 404 jika tidak ada klarifikasi |
| **Informasi Tindak Lanjut** | `GET /assessments/{id}/follow-up` <br> `GET /follow-up` | `/assessments/{id}/status` <br> `/assessments?nim={NIM}` | `GET` | `?nim={NIM}` | `tindak_lanjut` (`jenis`, `label`, `arahan`, `jadwal_konsultasi`, `dicatat_oleh`, `dicatat_pada`) — membuka `/status` tercatat sebagai bukti fitur `tindak_lanjut` | Standard render | Empty state informatif jika belum ada tindak lanjut dari petugas |
| **Kuesioner GAD-7 (Bonus)** | `GET /forms/FRM-GAD7/start` <br> `POST /forms/FRM-GAD7/submit` | `/forms/FRM-GAD7` <br> `/assessments` | `GET` <br> `POST` | `{"form_id": "FRM-GAD7", "persetujuan": true, "kirim": true, "mahasiswa": {...}, "answers": {...}}` (atau alur draf + submit) | Definisi 7+1 pertanyaan GAD-7; respons 201 berisi `id` & hasil skor/kategori resmi dari API | Tombol loading | 422 tampil error per pertanyaan; 401/500 tampil pesan error |
| **Pengaturan & Uji Koneksi** | `GET /settings` <br> `POST /settings/context` <br> `GET /api-proxy/health` | `/` <br> `/me?nim={NIM}` <br> `/uts/{nim}` | `GET` | `?nim={NIM}` | Status koneksi API publik, verifikasi akun aktif (`P-001`–`P-003`), progres bukti fitur UTS (10/10) | Indikator uji koneksi | Menampilkan status 401 (token belum diisi/salah) atau gagal jaringan dengan panduan jelas |

---

## 2. Matriks Penanganan HTTP Status Code

| Kode HTTP | Penanganan pada `TelehealthApiService` & UI MedikaKu |
|---|---|
| `200 OK` | Mengembalikan payload asli API dan merender data/status sukses. |
| `201 Created` | Mengembalikan data asesmen/draf baru beserta `id` dan notifikasi berhasil dibuat. |
| `400 Bad Request` | Menampilkan pesan kesalahan format request (`message` dari API). |
| `401 Unauthorized` | Menampilkan pesan autentikasi gagal / token `.env` kosong atau tidak valid + tautan ke halaman Pengaturan. |
| `403 Forbidden` | Menampilkan pesan akses ditolak sesuai peran akun pasien. |
| `404 Not Found` | Menampilkan pesan data/formulir/asesmen tidak ditemukan (termasuk pemisahan antar akun pasien). |
| `405 Method Not Allowed` | Menampilkan pesan metode HTTP tidak didukung endpoint. |
| `409 Conflict` | Menampilkan pesan konflik status (mis. asesmen sudah dikirim / klarifikasi sudah dijawab / bukan draf saat dihapus). |
| `422 Unprocessable Entity` | Memetakan `errors` per field ke masing-masing input formulir dan menampilkan `message` API. |
| `500+ Server Error` | Menampilkan pesan gangguan pada server API dosen beserta opsi *Coba Lagi*. |
| `ConnectionException / Timeout` | Menampilkan pesan koneksi tidak tersedia, tidak mengarang hasil/status, tidak mengklaim tersimpan, dan menyediakan tombol *Coba Lagi*. |

