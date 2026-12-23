<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class TelehealthApiService
{
    public function __construct(
        private readonly PatientContextService $context,
    ) {}

    /**
     * A. Cek API (endpoint publik tanpa token): GET /
     */
    public function checkHealth(): ApiResponse
    {
        return $this->send('GET', '/', [], authenticated: false);
    }

    /**
     * B. Profil pasien & statistik: GET /me?nim={NIM}
     */
    public function getProfile(?string $nim = null): ApiResponse
    {
        $nimValue = $nim ?? $this->context->getStudent()['nim'];
        $query = $nimValue !== '' ? ['nim' => $nimValue] : [];

        return $this->send('GET', '/me', ['query' => $query]);
    }

    /**
     * C. Daftar formulir tersedia: GET /forms
     */
    public function getForms(): ApiResponse
    {
        return $this->send('GET', '/forms');
    }

    /**
     * D. Detail definisi formulir dinamis: GET /forms/{form_id}
     */
    public function getForm(string $formId): ApiResponse
    {
        return $this->send('GET', '/forms/' . rawurlencode($formId));
    }

    /**
     * E. Membuat draft asesmen (atau kirim langsung bila kirim=true pada GAD-7): POST /assessments
     */
    public function createAssessment(array $payload): ApiResponse
    {
        return $this->send('POST', '/assessments', ['json' => $payload]);
    }

    /**
     * F. Menyimpan sebagian jawaban draft: PATCH /assessments/{id}
     */
    public function patchAssessment(string $assessmentId, array $answers): ApiResponse
    {
        return $this->send('PATCH', '/assessments/' . rawurlencode($assessmentId), [
            'json' => ['answers' => (object) $answers],
        ]);
    }

    /**
     * F2. Mengganti seluruh jawaban draft (hanya jika diperlukan): PUT /assessments/{id}
     */
    public function putAssessment(string $assessmentId, array $answers): ApiResponse
    {
        return $this->send('PUT', '/assessments/' . rawurlencode($assessmentId), [
            'json' => ['answers' => (object) $answers],
        ]);
    }

    /**
     * F3. Menghapus draft asesmen: DELETE /assessments/{id}
     */
    public function deleteAssessment(string $assessmentId): ApiResponse
    {
        return $this->send('DELETE', '/assessments/' . rawurlencode($assessmentId));
    }

    /**
     * G. Validasi jawaban tanpa menyimpan: POST /forms/{form_id}/validate
     */
    public function validateForm(string $formId, array $answers, ?string $nim = null): ApiResponse
    {
        $nimValue = $nim ?? $this->context->getStudent()['nim'];
        $payload = [
            'answers' => (object) $answers,
        ];

        if ($nimValue !== '') {
            $payload['nim'] = $nimValue;
        }

        return $this->send('POST', '/forms/' . rawurlencode($formId) . '/validate', [
            'json' => $payload,
        ]);
    }

    /**
     * H. Submit asesmen final: POST /assessments/{id}/submit
     */
    public function submitAssessment(string $assessmentId): ApiResponse
    {
        return $this->send('POST', '/assessments/' . rawurlencode($assessmentId) . '/submit', [
            'json' => (object) [],
        ]);
    }

    /**
     * I. Riwayat asesmen dengan filter NIM wajib: GET /assessments?nim={NIM}
     */
    public function getAssessments(array $filters = []): ApiResponse
    {
        $nimValue = $filters['nim'] ?? $this->context->getStudent()['nim'];
        $query = array_filter(array_merge($filters, [
            'nim' => $nimValue,
        ]), static fn ($v) => $v !== null && $v !== '');

        return $this->send('GET', '/assessments', ['query' => $query]);
    }

    /**
     * J. Detail lengkap asesmen: GET /assessments/{id}
     */
    public function getAssessment(string $assessmentId): ApiResponse
    {
        return $this->send('GET', '/assessments/' . rawurlencode($assessmentId));
    }

    /**
     * K. Hasil resmi asesmen dari API: GET /assessments/{id}/hasil
     */
    public function getAssessmentResults(string $assessmentId): ApiResponse
    {
        return $this->send('GET', '/assessments/' . rawurlencode($assessmentId) . '/hasil');
    }

    /**
     * L. Pelacakan status, klarifikasi, tindak lanjut, dan timeline: GET /assessments/{id}/status
     */
    public function getAssessmentStatus(string $assessmentId): ApiResponse
    {
        return $this->send('GET', '/assessments/' . rawurlencode($assessmentId) . '/status');
    }

    /**
     * M. Mengirim jawaban klarifikasi pasien: POST /assessments/{id}/clarifications/{cid}/reply
     */
    public function replyClarification(string $assessmentId, string $clarificationId, string $jawaban): ApiResponse
    {
        return $this->send(
            'POST',
            '/assessments/' . rawurlencode($assessmentId) . '/clarifications/' . rawurlencode($clarificationId) . '/reply',
            ['json' => ['jawaban' => $jawaban]]
        );
    }

    /**
     * N. Status progres & bukti fitur UTS: GET /uts/{nim}
     */
    public function getUtsStatus(?string $nim = null): ApiResponse
    {
        $nimValue = $nim ?? $this->context->getStudent()['nim'];
        if ($nimValue === '') {
            return new ApiResponse(
                ok: false,
                status: 400,
                data: null,
                raw: [],
                message: 'NIM mahasiswa belum dikonfigurasi.',
            );
        }

        return $this->send('GET', '/uts/' . rawurlencode($nimValue));
    }

    private function send(string $method, string $path, array $options = [], bool $authenticated = true): ApiResponse
    {
        $baseUrl = rtrim((string) config('telehealth.base_url'), '/');
        $timeout = (int) config('telehealth.timeout', 15);
        $url = $baseUrl . '/' . ltrim($path, '/');

        if ($path === '/' || $path === '') {
            $url = $baseUrl;
        }

        if ($authenticated && ! $this->context->hasActiveToken()) {
            $activeId = $this->context->getActivePatientId();

            return new ApiResponse(
                ok: false,
                status: 401,
                data: null,
                raw: [],
                message: "Token Bearer untuk akun {$activeId} belum diisi pada file .env. Silakan lengkapi token pasien dari dosen di .env lalu muat ulang halaman.",
            );
        }

        try {
            /** @var PendingRequest $client */
            $client = Http::timeout($timeout)
                ->acceptJson()
                ->asJson();

            if ($authenticated) {
                $client = $client->withToken($this->context->getActiveToken());
            }

            /** @var Response $response */
            $response = match (strtoupper($method)) {
                'GET' => $client->get($url, $options['query'] ?? []),
                'POST' => $client->post($url, $options['json'] ?? []),
                'PATCH' => $client->patch($url, $options['json'] ?? []),
                'PUT' => $client->put($url, $options['json'] ?? []),
                'DELETE' => $client->delete($url, $options['json'] ?? []),
                default => $client->send($method, $url, $options),
            };

            return $this->parseResponse($response);
        } catch (ConnectionException $e) {
            // Jangan pernah mencatat token ke dalam log
            Log::warning('Telehealth API connection failed', [
                'method' => $method,
                'path' => $path,
                'patient' => $this->context->getActivePatientId(),
            ]);

            return new ApiResponse(
                ok: false,
                status: 0,
                data: null,
                raw: [],
                message: 'Tidak dapat terhubung ke server REST API Telehealth dosen. Periksa koneksi internet Anda lalu coba lagi.',
                errors: [],
                isConnectionError: true,
            );
        } catch (Throwable $e) {
            Log::error('Telehealth API unexpected error', [
                'method' => $method,
                'path' => $path,
                'patient' => $this->context->getActivePatientId(),
                'exception' => $e::class,
            ]);

            return new ApiResponse(
                ok: false,
                status: 500,
                data: null,
                raw: [],
                message: 'Terjadi gangguan teknis saat berkomunikasi dengan server API Telehealth. Silakan coba kembali.',
            );
        }
    }

    private function parseResponse(Response $response): ApiResponse
    {
        $status = $response->status();
        $decoded = $response->json();
        $raw = is_array($decoded) ? $decoded : [];

        $ok = $status >= 200 && $status < 300;
        $data = array_key_exists('data', $raw) ? $raw['data'] : $raw;
        $errors = is_array($raw['errors'] ?? null)
            ? $raw['errors']
            : (is_array($raw['data']['errors'] ?? null) ? $raw['data']['errors'] : []);

        $apiMessage = (string) ($raw['message'] ?? $raw['pesan'] ?? '');
        $message = $apiMessage !== '' ? $apiMessage : $this->defaultStatusMessage($status);

        return new ApiResponse(
            ok: $ok,
            status: $status,
            data: $data,
            raw: $raw,
            message: $message,
            errors: $errors,
        );
    }

    private function defaultStatusMessage(int $status): string
    {
        return match ($status) {
            200 => 'Data berhasil dimuat.',
            201 => 'Data berhasil dibuat.',
            400 => 'Format permintaan (request) tidak valid. Periksa data yang dikirim.',
            401 => 'Autentikasi gagal. Pastikan Bearer Token akun pasien pada .env sudah benar.',
            403 => 'Akses ditolak. Akun pasien tidak memiliki izin untuk mengakses endpoint ini.',
            404 => 'Data atau formulir yang diminta tidak ditemukan pada server API.',
            405 => 'Metode HTTP tidak didukung oleh endpoint API.',
            409 => 'Terjadi konflik status. Laporan mungkin sudah dikirim atau klarifikasi sudah dijawab.',
            422 => 'Validasi gagal. Mohon periksa kembali kolom jawaban yang ditandai.',
            default => $status >= 500
                ? 'Server REST API Telehealth sedang mengalami gangguan (HTTP ' . $status . '). Silakan coba kembali beberapa saat lagi.'
                : 'Permintaan tidak dapat diproses (HTTP ' . $status . ').',
        };
    }
}

