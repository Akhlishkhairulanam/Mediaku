<?php

namespace App\Http\Controllers;

use App\Services\PatientContextService;
use App\Services\TelehealthApiService;
use App\Support\AssessmentHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class Gad7Controller extends Controller
{
    public function __construct(
        private readonly TelehealthApiService $api,
        private readonly PatientContextService $context,
    ) {}

    /**
     * Halaman Kuesioner GAD-7 (fitur bonus) — dirender dinamis dari GET /forms/FRM-GAD7.
     */
    public function show(): View
    {
        $formResponse = $this->api->getForm('FRM-GAD7');
        $form = $formResponse->ok && is_array($formResponse->data) ? $formResponse->data : null;
        $sections = $form ? AssessmentHelper::extractSections($form) : [];

        return view('assessments.gad7', [
            'formId' => 'FRM-GAD7',
            'form' => $form,
            'sections' => $sections,
            'apiError' => $formResponse->ok ? null : $formResponse,
        ]);
    }

    /**
     * Mengirim jawaban GAD-7 ke API (POST /assessments dengan kirim: true atau sebagai draf).
     * Skor dan kategori TIDAK dihitung di frontend — selalu berasal dari respons API resmi.
     */
    public function submit(Request $request): RedirectResponse
    {
        $request->validate([
            'persetujuan' => ['accepted'],
        ], [
            'persetujuan.accepted' => 'Mohon setujui pernyataan persetujuan sebelum mengirimkan kuesioner GAD-7.',
        ]);

        if (! $this->context->isStudentConfigured()) {
            return redirect()
                ->route('settings.index')
                ->with('error', 'Identitas mahasiswa (NIM, Nama, dan Kelas) wajib dilengkapi terlebih dahulu.');
        }

        $student = $this->context->getStudent();
        $rawAnswers = $request->input('answers', []);
        $answers = [];

        if (is_array($rawAnswers)) {
            foreach ($rawAnswers as $key => $val) {
                if ($val === null || $val === '') {
                    continue;
                }
                // Kirim angka asli (integer) jika opsi bernilai numerik seperti skor GAD-7 (0, 1, 2, 3)
                if (is_string($val) && preg_match('/^-?\d+$/', $val)) {
                    $answers[$key] = (int) $val;
                } else {
                    $answers[$key] = $val;
                }
            }
        }

        $saveAsDraft = $request->input('mode') === 'draft';

        $payload = [
            'form_id' => 'FRM-GAD7',
            'persetujuan' => true,
            'kirim' => ! $saveAsDraft,
            'mahasiswa' => [
                'nim' => $student['nim'],
                'nama' => $student['nama'],
                'kelas' => $student['kelas'],
            ],
            'answers' => (object) $answers,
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
            return redirect()
                ->route('history.index')
                ->with('success', $response->message ?: 'Kuesioner GAD-7 berhasil diproses.');
        }

        if ($saveAsDraft) {
            return redirect()
                ->route('assessments.edit', ['id' => $assessmentId])
                ->with('success', $response->message ?: 'Draf GAD-7 berhasil disimpan.');
        }

        return redirect()
            ->route('assessments.results', ['id' => $assessmentId])
            ->with('success', $response->message ?: 'Jawaban GAD-7 telah diterima. Berikut hasil resmi dari API.');
    }
}

