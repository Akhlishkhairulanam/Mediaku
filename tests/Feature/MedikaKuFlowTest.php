<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MedikaKuFlowTest extends TestCase
{
    private const FAKE_TOKEN_P001 = 'tlh_pasien_secret_test_token_001';

    private const FAKE_TOKEN_P002 = 'tlh_pasien_secret_test_token_002';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('telehealth.base_url', 'https://telehealth.informatikaunimus.site/api');
        config()->set('telehealth.default_patient', 'P-001');
        config()->set('telehealth.patients.P-001.token', self::FAKE_TOKEN_P001);
        config()->set('telehealth.patients.P-002.token', self::FAKE_TOKEN_P002);
        config()->set('telehealth.student', [
            'nim' => 'G2A021099',
            'nama' => 'Mahasiswa Uji',
            'kelas' => 'TI-5A',
        ]);
    }

    private function sampleKeluhanForm(): array
    {
        return [
            'id' => 'FRM-KELUHAN',
            'judul' => 'Formulir Keluhan Pasien Sebelum Konsultasi',
            'deskripsi' => 'Ceritakan keluhan Anda sebelum konsultasi.',
            'estimasi_waktu' => '5 menit',
            'petunjuk' => ['Isi sesuai kondisi saat ini.', 'Dapat disimpan sebagai draf.'],
            'persetujuan' => ['teks' => 'Saya memahami hasil self-assessment bukan diagnosis.'],
            'sections' => [
                [
                    'id' => 'identitas',
                    'kode' => 'A',
                    'judul' => 'Identitas Pengisi',
                    'questions' => [
                        [
                            'id' => 'sumber_pengisi',
                            'label' => 'Siapa yang mengisi formulir ini?',
                            'type' => 'single_choice',
                            'required' => true,
                            'options' => [
                                ['value' => 'pasien', 'label' => 'Saya sendiri (pasien)'],
                                ['value' => 'pendamping', 'label' => 'Pendamping / keluarga'],
                            ],
                        ],
                    ],
                ],
                [
                    'id' => 'keluhan',
                    'kode' => 'B',
                    'judul' => 'Keluhan Utama',
                    'questions' => [
                        [
                            'id' => 'ada_keluhan',
                            'label' => 'Apakah Anda memiliki keluhan saat ini?',
                            'type' => 'single_choice',
                            'required' => true,
                            'options' => [
                                ['value' => 'ya', 'label' => 'Ya'],
                                ['value' => 'tidak', 'label' => 'Tidak'],
                            ],
                        ],
                        [
                            'id' => 'keluhan_utama',
                            'label' => 'Apa keluhan utama Anda?',
                            'type' => 'textarea',
                            'required' => true,
                            'show_if' => ['field' => 'ada_keluhan', 'equals' => 'ya'],
                        ],
                    ],
                ],
            ],
        ];
    }

    public function test_dashboard_and_mobile_render_api_data_without_leaking_token(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api' => Http::response(['message' => 'API Self-Assessment Telehealth aktif.'], 200),
            'https://telehealth.informatikaunimus.site/api/me*' => Http::response([
                'data' => [
                    'pasien' => ['id' => 'P-001', 'nama' => 'Andi Wijaya', 'no_rm' => 'RM-2026-0001'],
                    'statistik' => ['total' => 3, 'draft' => 1, 'menunggu_peninjauan' => 1, 'perlu_klarifikasi' => 1, 'sudah_ditinjau' => 0],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/forms' => Http::response([
                'data' => [
                    ['id' => 'FRM-KELUHAN', 'judul' => 'Formulir Keluhan Pasien Sebelum Konsultasi'],
                    ['id' => 'FRM-GAD7', 'judul' => 'Kuesioner Kecemasan (GAD-7)'],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments*' => Http::response([
                'data' => [
                    [
                        'id' => 'SA-0012',
                        'form_id' => 'FRM-KELUHAN',
                        'judul' => 'Nyeri lutut',
                        'status_pengiriman' => ['kode' => 'terkirim', 'label' => 'Terkirim'],
                        'status_peninjauan' => ['kode' => 'perlu_klarifikasi', 'label' => 'Perlu Klarifikasi'],
                    ],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/uts/G2A021099' => Http::response([
                'data' => [
                    'jumlah_terdeteksi' => 8,
                    'total_fitur' => 10,
                    'bukti_fitur' => ['buat' => true, 'simpan_draf' => true],
                ],
            ], 200),
        ]);

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Andi Wijaya');
        $response->assertSee('RM-2026-0001');
        $response->assertSee('SA-0012');
        $response->assertSee('8/10');
        $response->assertDontSee(self::FAKE_TOKEN_P001);

        $mobileResponse = $this->get('/mobile');
        $mobileResponse->assertOk();
        $mobileResponse->assertSee('Andi Wijaya');
        $mobileResponse->assertDontSee(self::FAKE_TOKEN_P001);

        // Pastikan Bearer token dikirim melalui header, bukan query string
        Http::assertSent(function (Request $request) {
            return str_contains($request->url(), '/me?nim=G2A021099')
                && $request->hasHeader('Authorization', 'Bearer ' . self::FAKE_TOKEN_P001)
                && ! str_contains($request->url(), self::FAKE_TOKEN_P001);
        });
    }

    public function test_instructions_start_draft_edit_proxy_review_and_submit_flow(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api/forms/FRM-KELUHAN' => Http::response(['data' => $this->sampleKeluhanForm()], 200),
            'https://telehealth.informatikaunimus.site/api/assessments' => Http::response([
                'message' => 'Draf self-assessment dibuat.',
                'data' => ['id' => 'SA-0007', 'form_id' => 'FRM-KELUHAN', 'status_pengiriman' => 'draft'],
            ], 201),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0007' => Http::response([
                'data' => [
                    'id' => 'SA-0007',
                    'form_id' => 'FRM-KELUHAN',
                    'status_pengiriman' => ['kode' => 'draft', 'label' => 'Draf'],
                    'status_peninjauan' => ['kode' => 'belum_dikirim', 'label' => 'Belum Dikirim'],
                    'answers' => ['sumber_pengisi' => 'pasien', 'ada_keluhan' => 'tidak'],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/forms/FRM-KELUHAN/validate' => Http::response([
                'data' => [
                    'valid' => true,
                    'errors' => [],
                    'kelengkapan' => ['persentase' => 100, 'terisi' => 2, 'total' => 2],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0007/submit' => Http::response([
                'message' => 'Formulir Anda telah diterima. Status: Menunggu peninjauan.',
                'data' => ['id' => 'SA-0007', 'status_pengiriman' => 'terkirim', 'status_peninjauan' => 'menunggu_peninjauan'],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0007/status' => Http::response([
                'data' => [
                    'id' => 'SA-0007',
                    'status_pengiriman' => ['kode' => 'terkirim', 'label' => 'Terkirim'],
                    'status_peninjauan' => ['kode' => 'menunggu_peninjauan', 'label' => 'Menunggu Peninjauan'],
                    'pesan_status' => 'Laporan Anda sudah diterima dan sedang menunggu peninjauan petugas.',
                    'timeline' => [],
                ],
            ], 200),
        ]);

        // 1. Petunjuk & Persetujuan
        $this->get('/forms/FRM-KELUHAN/instructions')
            ->assertOk()
            ->assertSee('Formulir Keluhan Pasien Sebelum Konsultasi');

        // 2. Mulai Assessment (buat draf)
        $startResp = $this->post('/forms/FRM-KELUHAN/start', ['persetujuan' => '1']);
        $startResp->assertRedirect(route('assessments.edit', ['id' => 'SA-0007']));

        // 3. Halaman Form Dinamis
        $this->get('/assessments/SA-0007/edit')
            ->assertOk()
            ->assertSee('SA-0007')
            ->assertDontSee(self::FAKE_TOKEN_P001);

        // 4. Proxy PATCH Simpan Draf
        $patchResp = $this->patchJson('/api-proxy/assessments/SA-0007', [
            'answers' => ['sumber_pengisi' => 'pasien', 'ada_keluhan' => 'tidak'],
        ]);
        $patchResp->assertOk()->assertJson(['ok' => true]);

        // 5. Proxy POST Validate
        $valResp = $this->postJson('/api-proxy/forms/FRM-KELUHAN/validate', [
            'answers' => ['sumber_pengisi' => 'pasien', 'ada_keluhan' => 'tidak'],
        ]);
        $valResp->assertOk()->assertJsonPath('data.valid', true);

        // 6. Halaman Peninjauan Jawaban
        $this->get('/assessments/SA-0007/review')
            ->assertOk()
            ->assertSee('Semua Pertanyaan Wajib Telah Terisi')
            ->assertSee('Tidak');

        // 7. Submit Final -> Pengiriman Berhasil
        $this->post('/assessments/SA-0007/submit')
            ->assertRedirect(route('assessments.success', ['id' => 'SA-0007']));

        $this->get('/assessments/SA-0007/success')
            ->assertOk()
            ->assertSee('SA-0007')
            ->assertSee('Menunggu Peninjauan');
    }

    public function test_history_results_status_clarification_followup_and_gad7(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api/assessments?nim=G2A021099*' => Http::response([
                'data' => [
                    [
                        'id' => 'SA-0010',
                        'form_id' => 'FRM-GAD7',
                        'judul' => 'Kuesioner Kecemasan (GAD-7)',
                        'status_pengiriman' => ['kode' => 'terkirim', 'label' => 'Terkirim'],
                        'status_peninjauan' => ['kode' => 'sudah_ditinjau', 'label' => 'Sudah Ditinjau'],
                        'hasil' => ['skor' => 10, 'kategori' => 'Sedang'],
                    ],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0008' => Http::response(['message' => 'Draf SA-0008 dihapus.'], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0010/hasil' => Http::response([
                'data' => [
                    'id' => 'SA-0010',
                    'form_id' => 'FRM-GAD7',
                    'hasil' => ['skor' => 10, 'kategori' => 'Sedang', 'interpretasi' => 'Skor 10 dari 21 termasuk kategori gejala Sedang.'],
                    'perubahan' => ['pembanding_id' => 'SA-0009', 'ringkasan' => 'Skor 7 → 10 (+3) · Ringan → Sedang'],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0010' => Http::response([
                'data' => [
                    'id' => 'SA-0010',
                    'form_id' => 'FRM-GAD7',
                    'status_pengiriman' => 'terkirim',
                    'status_peninjauan' => 'sudah_ditinjau',
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0010/status' => Http::response([
                'data' => [
                    'id' => 'SA-0010',
                    'form_id' => 'FRM-GAD7',
                    'status_pengiriman' => ['kode' => 'terkirim', 'label' => 'Terkirim'],
                    'status_peninjauan' => ['kode' => 'perlu_klarifikasi', 'label' => 'Perlu Klarifikasi'],
                    'pesan_status' => 'Petugas meminta klarifikasi tambahan.',
                    'klarifikasi' => [
                        ['id' => 'KL-0002', 'pertanyaan' => 'Apakah sulit mulai tidur?', 'status' => 'menunggu'],
                    ],
                    'tindak_lanjut' => [
                        'jenis' => 'jadwalkan_konsultasi',
                        'arahan' => 'Petugas menyarankan konsultasi.',
                        'jadwal_konsultasi' => '2026-11-20 10:00:00',
                    ],
                    'timeline' => [
                        ['event' => 'klarifikasi_diminta', 'judul' => 'Petugas meminta klarifikasi (KL-0002)', 'waktu' => '2026-11-18 10:00:00'],
                    ],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0010/clarifications/KL-0002/reply' => Http::response([
                'message' => 'Jawaban klarifikasi terkirim.',
                'data' => ['status_peninjauan' => 'klarifikasi_dijawab'],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/forms/FRM-GAD7' => Http::response([
                'data' => [
                    'id' => 'FRM-GAD7',
                    'judul' => 'Kuesioner Kecemasan (GAD-7)',
                    'sections' => [
                        [
                            'id' => 'gad7',
                            'judul' => 'Pertanyaan GAD-7',
                            'questions' => [
                                [
                                    'id' => 'gad_1',
                                    'label' => 'Merasa gugup, cemas, atau tegang',
                                    'type' => 'scale',
                                    'required' => true,
                                    'options' => [
                                        ['value' => 0, 'label' => 'Tidak sama sekali'],
                                        ['value' => 1, 'label' => 'Beberapa hari'],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments' => Http::response([
                'message' => 'Formulir Anda telah diterima.',
                'data' => ['id' => 'SA-0011', 'hasil' => ['skor' => 7, 'kategori' => 'Ringan']],
            ], 201),
        ]);

        $this->get('/history')->assertOk()->assertSee('SA-0010');
        $this->delete('/assessments/SA-0008')->assertRedirect(route('history.index'));

        $this->get('/assessments/SA-0010/results')
            ->assertOk()
            ->assertSee('Sedang')
            ->assertSee('Skor 7 → 10 (+3)');

        $this->get('/assessments/SA-0010/status')
            ->assertOk()
            ->assertSee('Status Pengiriman')
            ->assertSee('Status Peninjauan')
            ->assertSee('Petugas meminta klarifikasi tambahan.');

        $this->get('/assessments/SA-0010/clarification')
            ->assertOk()
            ->assertSee('Apakah sulit mulai tidur?');

        $this->post('/assessments/SA-0010/clarifications/KL-0002/reply', [
            'jawaban' => 'Saya sulit mulai tidur sejak 3 hari lalu.',
        ])->assertRedirect(route('assessments.clarification', ['id' => 'SA-0010']));

        $this->get('/assessments/SA-0010/follow-up')
            ->assertOk()
            ->assertSee('Jadwalkan Konsultasi')
            ->assertSee('Petugas menyarankan konsultasi.');

        $this->get('/forms/FRM-GAD7')
            ->assertOk()
            ->assertSee('Merasa gugup, cemas, atau tegang');

        $this->post('/forms/FRM-GAD7', [
            'persetujuan' => '1',
            'mode' => 'submit',
            'answers' => ['gad_1' => '1'],
        ])->assertRedirect(route('assessments.results', ['id' => 'SA-0011']));
    }

    public function test_api_error_401_unauthorized(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api' => Http::response(['message' => 'Aktif'], 200),
            '*' => Http::response(['message' => 'Token tidak valid.'], 401),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Autentikasi API Diperlukan')
            ->assertSee('Token tidak valid.')
            ->assertDontSee(self::FAKE_TOKEN_P001);
    }

    public function test_api_error_404_not_found(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api/forms/FRM-XYZ' => Http::response([
                'message' => "Formulir 'FRM-XYZ' tidak ditemukan.",
            ], 404),
        ]);

        $this->get('/forms/FRM-XYZ/instructions')
            ->assertOk()
            ->assertSee('Data Tidak Ditemukan')
            ->assertSee("Formulir 'FRM-XYZ' tidak ditemukan.");
    }

    public function test_api_error_409_conflict(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0007' => Http::response([
                'message' => 'Formulir yang sudah dikirim tidak dapat diubah.',
            ], 409),
        ]);

        $this->patchJson('/api-proxy/assessments/SA-0007', ['answers' => ['keluhan_utama' => 'x']])
            ->assertStatus(409)
            ->assertJson(['ok' => false, 'status' => 409]);
    }

    public function test_api_error_422_validation(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0007' => Http::response([
                'message' => 'Format jawaban tidak valid.',
                'errors' => ['jumlah_hari' => 'Nilai harus antara 0 sampai 7.'],
            ], 422),
        ]);

        $this->patchJson('/api-proxy/assessments/SA-0007', ['answers' => ['jumlah_hari' => 9]])
            ->assertStatus(422)
            ->assertJsonPath('errors.jumlah_hari', 'Nilai harus antara 0 sampai 7.');
    }

    public function test_api_error_500_server_error(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0099/status' => Http::response([], 500),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0099' => Http::response([], 500),
        ]);

        $this->get('/assessments/SA-0099/status')
            ->assertOk()
            ->assertSee('HTTP 500')
            ->assertSee('Coba Lagi');
    }

    public function test_api_error_connection_failure(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Connection refused');
        });

        $this->get('/')
            ->assertOk()
            ->assertSee('Server API Telehealth Tidak Dapat Dijangkau')
            ->assertSee('Coba Lagi');
    }

    public function test_settings_can_switch_patient_account_without_exposing_token(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api' => Http::response(['message' => 'Aktif'], 200),
            'https://telehealth.informatikaunimus.site/api/me*' => Http::response([
                'data' => ['pasien' => ['id' => 'P-002', 'nama' => 'Siti Lestari', 'no_rm' => 'RM-2026-0002']],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/uts/*' => Http::response(['message' => 'Belum ada'], 404),
        ]);

        $this->post('/settings/context', [
            'patient_id' => 'P-002',
            'nim' => 'G2A021099',
            'nama' => 'Mahasiswa Uji',
            'kelas' => 'TI-5A',
        ])->assertRedirect(route('settings.index'));

        $resp = $this->get('/settings');
        $resp->assertOk();
        $resp->assertSee('P-002');
        $resp->assertDontSee(self::FAKE_TOKEN_P001);
        $resp->assertDontSee(self::FAKE_TOKEN_P002);

        Http::assertSent(function (Request $request) {
            return str_contains($request->url(), '/me')
                && $request->hasHeader('Authorization', 'Bearer ' . self::FAKE_TOKEN_P002);
        });
    }

    public function test_review_handles_422_validation_response_and_followup_index_renders(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0020' => Http::response([
                'data' => [
                    'id' => 'SA-0020',
                    'form_id' => 'FRM-KELUHAN',
                    'status_pengiriman' => ['kode' => 'draft', 'label' => 'Draf'],
                    'status_peninjauan' => ['kode' => 'belum_dikirim', 'label' => 'Belum Dikirim'],
                    'answers' => ['sumber_pengisi' => 'pasien', 'ada_keluhan' => 'ya'],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/forms/FRM-KELUHAN' => Http::response(['data' => $this->sampleKeluhanForm()], 200),
            'https://telehealth.informatikaunimus.site/api/forms/FRM-KELUHAN/validate' => Http::response([
                'message' => 'Masih ada kolom wajib yang kosong.',
                'errors' => ['keluhan_utama' => 'Keluhan utama wajib diisi.'],
                'data' => ['kelengkapan' => ['persentase' => 67, 'terisi' => 2, 'total' => 3]],
            ], 422),
            'https://telehealth.informatikaunimus.site/api/assessments?nim=G2A021099*' => Http::response([
                'data' => [
                    [
                        'id' => 'SA-0030',
                        'form_id' => 'FRM-KELUHAN',
                        'judul' => 'Demam 2 hari',
                        'status_pengiriman' => ['kode' => 'terkirim', 'label' => 'Terkirim'],
                        'status_peninjauan' => ['kode' => 'sudah_ditinjau', 'label' => 'Sudah Ditinjau'],
                        'tindak_lanjut' => ['jenis' => 'pemantauan_mandiri'],
                    ],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0030/status' => Http::response([
                'data' => [
                    'id' => 'SA-0030',
                    'judul' => 'Demam 2 hari',
                    'status_pengiriman' => ['kode' => 'terkirim', 'label' => 'Terkirim'],
                    'status_peninjauan' => ['kode' => 'sudah_ditinjau', 'label' => 'Sudah Ditinjau'],
                    'tindak_lanjut' => [
                        'jenis' => 'pemantauan_mandiri',
                        'arahan' => 'Pantau suhu setiap 6 jam dan cukupi cairan.',
                    ],
                ],
            ], 200),
        ]);

        // Review menangani HTTP 422 sebagai daftar kolom yang perlu dilengkapi, bukan crash banner
        $this->get('/assessments/SA-0020/review')
            ->assertOk()
            ->assertSee('Masih Ada Bagian yang Perlu Dilengkapi')
            ->assertSee('Keluhan utama wajib diisi.')
            ->assertSee('Belum diisi')
            ->assertDontSee(self::FAKE_TOKEN_P001);

        // Ikhtisar tindak lanjut (/follow-up) memuat daftar & memanggil /status untuk bukti fitur
        $this->get('/follow-up')
            ->assertOk()
            ->assertSee('Pemantauan Mandiri')
            ->assertSee('Pantau suhu setiap 6 jam')
            ->assertDontSee(self::FAKE_TOKEN_P001);
    }

    public function test_status_clarification_and_followup_handle_nested_object_fields_in_timeline_and_actors(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0136/status' => Http::response([
                'data' => [
                    'id' => 'SA-0136',
                    'form_id' => 'FRM-KELUHAN',
                    'judul' => 'Formulir Keluhan Pasien',
                    'status_pengiriman' => ['kode' => 'terkirim', 'label' => 'Terkirim'],
                    'status_peninjauan' => ['kode' => 'perlu_klarifikasi', 'label' => 'Perlu Klarifikasi'],
                    'pesan_status' => 'Petugas meminta klarifikasi.',
                    'peninjau' => ['nama' => 'dr. Rina Wijaya', 'peran' => 'dokter'],
                    'klarifikasi' => [
                        [
                            'id' => 'KL-0010',
                            'pertanyaan' => 'Sejak kapan demam muncul?',
                            'peninjau' => ['nama' => 'dr. Rina Wijaya', 'peran' => 'dokter'],
                            'status' => 'menunggu',
                        ],
                    ],
                    'tindak_lanjut' => [
                        'jenis' => ['kode' => 'jadwalkan_konsultasi', 'label' => 'Jadwalkan Konsultasi'],
                        'arahan' => 'Silakan ikuti telekonsultasi sesuai jadwal.',
                        'dicatat_oleh' => ['nama' => 'dr. Rina Wijaya', 'peran' => 'dokter'],
                        'jadwal_konsultasi' => '2026-11-20 10:00:00',
                    ],
                    'timeline' => [
                        [
                            'event' => 'klarifikasi_diminta',
                            'judul' => 'Petugas meminta klarifikasi',
                            'detail' => ['pesan' => 'Mohon jelaskan lama demam Anda.'],
                            'waktu' => '2026-11-19 10:00:00',
                            'aktor' => ['nama' => 'dr. Rina Wijaya', 'peran' => 'dokter'],
                        ],
                        [
                            'event' => 'dikirim',
                            'judul' => 'Laporan dikirim oleh pasien',
                            'waktu' => '2026-11-19 09:30:00',
                            'aktor' => ['nama' => 'Andi Wijaya', 'peran' => 'pasien'],
                        ],
                    ],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0136' => Http::response([
                'data' => [
                    'id' => 'SA-0136',
                    'form_id' => 'FRM-KELUHAN',
                    'status_pengiriman' => 'terkirim',
                    'status_peninjauan' => 'perlu_klarifikasi',
                ],
            ], 200),
        ]);

        $this->get('/assessments/SA-0136/status')
            ->assertOk()
            ->assertSee('dr. Rina Wijaya (Dokter)')
            ->assertSee('Andi Wijaya (Pasien)')
            ->assertSee('Mohon jelaskan lama demam Anda.');

        $this->get('/assessments/SA-0136/clarification')
            ->assertOk()
            ->assertSee('dr. Rina Wijaya (Dokter)')
            ->assertSee('Sejak kapan demam muncul?');

        $this->get('/assessments/SA-0136/follow-up')
            ->assertOk()
            ->assertSee('dr. Rina Wijaya (Dokter)')
            ->assertSee('Jadwalkan Konsultasi');
    }

    public function test_history_results_and_settings_handle_api_v2_nested_score_category_and_uts_structures(): void
    {
        Http::fake([
            'https://telehealth.informatikaunimus.site/api/assessments?nim=G2A021099*' => Http::response([
                'data' => [
                    [
                        'id' => 'SA-0140',
                        'judul' => 'Kuesioner Kecemasan (GAD-7)',
                        'form' => ['id' => 'FRM-GAD7', 'judul' => 'Kuesioner Kecemasan (GAD-7)', 'versi' => '1.0'],
                        'status_pengiriman' => ['kode' => 'terkirim', 'label' => 'Terkirim'],
                        'status_peninjauan' => ['kode' => 'menunggu_peninjauan', 'label' => 'Menunggu peninjauan'],
                        'status_kelengkapan' => 'lengkap',
                        'ada_tindak_lanjut' => false,
                        'dibuat_pada' => '2026-11-20T09:00:00+07:00',
                        'dikirim_pada' => '2026-11-20T09:05:00+07:00',
                        'hasil' => [
                            'skor' => [
                                'total' => 10,
                                'maks' => 21,
                                'kategori' => ['kode' => 'sedang', 'label' => 'Sedang', 'rentang' => '10–14'],
                                'keterangan' => 'Skor 10 dari 21 termasuk kategori gejala Sedang.',
                            ],
                        ],
                    ],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0140/hasil' => Http::response([
                'data' => [
                    'id' => 'SA-0140',
                    'form_id' => 'FRM-GAD7',
                    'hasil' => [
                        'jenis' => 'skor_instrumen',
                        'judul' => 'Kuesioner Kecemasan (GAD-7)',
                        'skor' => [
                            'total' => 10,
                            'maks' => 21,
                            'kategori' => ['kode' => 'sedang', 'label' => 'Sedang', 'rentang' => '10–14'],
                            'keterangan' => 'Skor 10 dari 21 termasuk kategori gejala Sedang.',
                        ],
                        'kelengkapan' => ['status' => 'lengkap', 'label' => 'Lengkap', 'persen' => 100],
                        'ringkasan' => [
                            [
                                'question_id' => 'gad_1',
                                'label' => 'Gugup/cemas',
                                'jawaban' => 2,
                                'jawaban_teks' => 'Lebih dari separuh waktu (2)',
                                'terisi' => true,
                            ],
                        ],
                    ],
                    'perubahan' => [
                        'pembanding_id' => 'SA-0002',
                        'jumlah_perubahan' => 1,
                        'perubahan' => [
                            ['label' => 'Gugup/cemas', 'sebelumnya' => 'Beberapa hari (1)', 'sekarang' => 'Lebih dari separuh waktu (2)'],
                        ],
                        'skor' => ['sebelumnya' => 7, 'sekarang' => 10, 'selisih' => 3],
                    ],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/assessments/SA-0140' => Http::response([
                'data' => [
                    'id' => 'SA-0140',
                    'form_id' => 'FRM-GAD7',
                    'status_pengiriman' => ['kode' => 'terkirim', 'label' => 'Terkirim'],
                    'status_peninjauan' => ['kode' => 'menunggu_peninjauan', 'label' => 'Menunggu peninjauan'],
                ],
            ], 200),
            'https://telehealth.informatikaunimus.site/api' => Http::response(['message' => 'Aktif'], 200),
            'https://telehealth.informatikaunimus.site/api/me*' => Http::response([
                'data' => ['id' => 'P-001', 'nama' => 'Budi Santoso', 'no_rm' => 'RM-2026-0001'],
            ], 200),
            'https://telehealth.informatikaunimus.site/api/uts/G2A021099' => Http::response([
                'data' => [
                    'nim' => 'G2A021099',
                    'bukti_fitur' => [
                        'tercapai' => 2,
                        'total' => 10,
                        'daftar' => [
                            ['kode' => 'buat', 'label' => 'Membuat self-assessment', 'tercapai' => true],
                            ['kode' => 'gad7', 'label' => 'Bonus GAD-7', 'tercapai' => true],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->get('/history')
            ->assertOk()
            ->assertSee('SA-0140')
            ->assertSee('FRM-GAD7')
            ->assertSee('Skor 10')
            ->assertSee('Sedang');

        $this->get('/assessments/SA-0140/results')
            ->assertOk()
            ->assertSee('Sedang')
            ->assertSee('Skor 7 → 10 (+3)')
            ->assertSee('Lebih dari separuh waktu (2)');

        $this->get('/settings')
            ->assertOk()
            ->assertSee('buat')
            ->assertSee('gad7');
    }
}
