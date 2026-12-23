<?php

namespace App\Http\Controllers;

use App\Services\PatientContextService;
use App\Services\TelehealthApiService;
use App\Support\AssessmentHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function __construct(
        private readonly TelehealthApiService $api,
        private readonly PatientContextService $context,
    ) {}

    /**
     * Halaman Petunjuk & Persetujuan berdasarkan definisi API GET /forms/{formId}.
     */
    public function instructions(string $formId = 'FRM-KELUHAN'): View
    {
        $formResponse = $this->api->getForm($formId);
        $form = $formResponse->ok && is_array($formResponse->data) ? $formResponse->data : null;
        $sections = $form ? AssessmentHelper::extractSections($form) : [];

        return view('assessments.instructions', [
            'formId' => $formId,
            'form' => $form,
            'sections' => $sections,
            'apiError' => $formResponse->ok ? null : $formResponse,
        ]);
    }

    /**
     * Membuat draf asesmen baru melalui POST /assessments setelah pasien menyetujui informed consent.
     */
    public function start(Request $request, string $formId = 'FRM-KELUHAN'): RedirectResponse
    {
        $request->validate([
            'persetujuan' => ['accepted'],
        ], [
            'persetujuan.accepted' => 'Anda wajib menyetujui pernyataan persetujuan sebelum memulai self-assessment.',
        ]);

        $student = $this->context->getStudent();
        if (! $this->context->isStudentConfigured()) {
            return redirect()
                ->route('settings.index')
                ->with('error', 'Identitas mahasiswa (NIM, Nama, dan Kelas) wajib dilengkapi terlebih dahulu sebelum memulai self-assessment.');
        }

        $payload = [
            'form_id' => $formId,
            'persetujuan' => true,
            'mahasiswa' => [
                'nim' => $student['nim'],
                'nama' => $student['nama'],
                'kelas' => $student['kelas'],
            ],
        ];

        $response = $this->api->createAssessment($payload);

        if (! $response->ok) {
            return back()
                ->withInput()
                ->with('error', $response->message)
                ->with('api_errors', $response->errors);
        }

        $assessmentId = (string) ($response->data['id'] ?? $response->raw['id'] ?? '');
        if ($assessmentId === '') {
            return back()->with('error', 'Server API tidak mengembalikan ID asesmen baru.');
        }

        return redirect()
            ->route('assessments.edit', ['id' => $assessmentId])
            ->with('success', $response->message ?: 'Draf self-assessment berhasil dibuat.');
    }

    /**
     * Halaman Pengisian Formulir Dinamis (FRM-KELUHAN / FRM-GAD7) dari GET /forms/{formId} & GET /assessments/{id}.
     */
    public function edit(Request $request, string $id): View|RedirectResponse
    {
        $assessmentResponse = $this->api->getAssessment($id);
        if (! $assessmentResponse->ok || ! is_array($assessmentResponse->data)) {
            return view('assessments.form', [
                'assessmentId' => $id,
                'assessment' => null,
                'form' => null,
                'sections' => [],
                'answers' => [],
                'initialStep' => 0,
                'apiError' => $assessmentResponse,
            ]);
        }

        $assessment = $assessmentResponse->data;
        $submissionStatus = AssessmentHelper::normalizeStatus($assessment['status_pengiriman'] ?? 'draft');

        if ($submissionStatus['kode'] === 'terkirim') {
            return redirect()
                ->route('assessments.results', ['id' => $id])
                ->with('info', 'Formulir ini sudah dikirim dan tidak dapat diubah lagi. Berikut adalah ringkasan hasil Anda.');
        }

        $formId = (string) ($assessment['form_id'] ?? $assessment['formulir']['id'] ?? 'FRM-KELUHAN');
        $formResponse = $this->api->getForm($formId);
        $form = $formResponse->ok && is_array($formResponse->data) ? $formResponse->data : null;
        $sections = $form ? AssessmentHelper::extractSections($form) : [];
        $answers = is_array($assessment['answers'] ?? null) ? $assessment['answers'] : [];

        return view('assessments.form', [
            'assessmentId' => $id,
            'assessment' => $assessment,
            'formId' => $formId,
            'form' => $form,
            'sections' => $sections,
            'answers' => $answers,
            'initialStep' => max(0, (int) $request->query('step', 0)),
            'apiError' => $formResponse->ok ? null : $formResponse,
        ]);
    }

    /**
     * Halaman Peninjauan Jawaban menggunakan validasi resmi POST /forms/{formId}/validate.
     */
    public function review(string $id): View|RedirectResponse
    {
        $assessmentResponse = $this->api->getAssessment($id);
        if (! $assessmentResponse->ok || ! is_array($assessmentResponse->data)) {
            return view('assessments.review', [
                'assessmentId' => $id,
                'assessment' => null,
                'form' => null,
                'sections' => [],
                'answers' => [],
                'validation' => null,
                'apiError' => $assessmentResponse,
            ]);
        }

        $assessment = $assessmentResponse->data;
        $submissionStatus = AssessmentHelper::normalizeStatus($assessment['status_pengiriman'] ?? 'draft');

        if ($submissionStatus['kode'] === 'terkirim') {
            return redirect()
                ->route('assessments.results', ['id' => $id])
                ->with('info', 'Formulir ini sudah dikirim sebelumnya.');
        }

        $formId = (string) ($assessment['form_id'] ?? $assessment['formulir']['id'] ?? 'FRM-KELUHAN');
        $answers = is_array($assessment['answers'] ?? null) ? $assessment['answers'] : [];

        $formResponse = $this->api->getForm($formId);
        $validateResponse = $this->api->validateForm($formId, $answers);

        $form = $formResponse->ok && is_array($formResponse->data) ? $formResponse->data : null;
        $sections = $form ? AssessmentHelper::extractSections($form) : [];

        // Tangani baik HTTP 200 {valid: false, errors: ...} maupun HTTP 422 {errors: ...} sebagai hasil validasi terstruktur
        $validation = null;
        $validationFatalError = null;
        if ($validateResponse->ok && is_array($validateResponse->data)) {
            $validation = $validateResponse->data;
            $validation['errors'] = AssessmentHelper::normalizeApiErrors($validation['errors'] ?? $validateResponse->errors);
        } elseif ($validateResponse->isValidationError()) {
            $rawData = is_array($validateResponse->data) ? $validateResponse->data : [];
            $validation = array_merge($rawData, [
                'valid' => false,
                'errors' => AssessmentHelper::normalizeApiErrors($validateResponse->errors ?: ($rawData['errors'] ?? [])),
            ]);
        } else {
            $validationFatalError = $validateResponse;
        }

        return view('assessments.review', [
            'assessmentId' => $id,
            'formId' => $formId,
            'assessment' => $assessment,
            'form' => $form,
            'sections' => $sections,
            'answers' => $answers,
            'validation' => $validation,
            'apiError' => ! $formResponse->ok ? $formResponse : $validationFatalError,
        ]);
    }

    /**
     * Submit akhir asesmen melalui POST /assessments/{id}/submit.
     */
    public function submit(string $id): RedirectResponse
    {
        $response = $this->api->submitAssessment($id);

        if (! $response->ok) {
            return redirect()
                ->route('assessments.review', ['id' => $id])
                ->with('error', $response->message)
                ->with('api_errors', $response->errors);
        }

        return redirect()
            ->route('assessments.success', ['id' => $id])
            ->with('success', $response->message ?: 'Formulir Anda telah diterima.');
    }

    /**
     * Halaman Pengiriman Berhasil.
     */
    public function success(string $id): View
    {
        $assessmentResponse = $this->api->getAssessment($id);
        $statusResponse = $this->api->getAssessmentStatus($id);

        $assessment = $assessmentResponse->ok && is_array($assessmentResponse->data) ? $assessmentResponse->data : null;
        $statusData = $statusResponse->ok && is_array($statusResponse->data) ? $statusResponse->data : null;

        return view('assessments.success', [
            'assessmentId' => $id,
            'assessment' => $assessment,
            'statusData' => $statusData,
            'apiError' => (! $assessmentResponse->ok && ! $statusResponse->ok) ? $statusResponse : null,
        ]);
    }
}
