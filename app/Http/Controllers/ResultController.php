<?php

namespace App\Http\Controllers;

use App\Services\TelehealthApiService;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function __construct(
        private readonly TelehealthApiService $api,
    ) {}

    /**
     * Menampilkan hasil resmi dari GET /assessments/{id}/hasil (tanpa pernah menghitung ulang skor di frontend).
     */
    public function show(string $id): View
    {
        $resultResponse = $this->api->getAssessmentResults($id);
        $detailResponse = $this->api->getAssessment($id);

        $result = $resultResponse->ok && is_array($resultResponse->data) ? $resultResponse->data : null;
        $detail = $detailResponse->ok && is_array($detailResponse->data) ? $detailResponse->data : null;

        $formId = (string) (
            $result['form_id']
            ?? $detail['form_id']
            ?? $result['formulir']['id']
            ?? $detail['formulir']['id']
            ?? 'FRM-KELUHAN'
        );

        // Jika API hanya mengembalikan answers mentah tanpa ringkasan berlabel, muat definisi formulir untuk memetakan label asli
        $hasLabeledSummary = is_array($result['ringkasan'] ?? null) && count($result['ringkasan']) > 0;
        $form = null;
        if (! $hasLabeledSummary && ($result || $detail)) {
            $formResponse = $this->api->getForm($formId);
            if ($formResponse->ok && is_array($formResponse->data)) {
                $form = $formResponse->data;
            }
        }

        return view('results.show', [
            'assessmentId' => $id,
            'formId' => $formId,
            'result' => $result,
            'detail' => $detail,
            'form' => $form,
            'apiError' => ! $resultResponse->ok ? $resultResponse : null,
        ]);
    }
}
