<?php

namespace App\Http\Controllers;

use App\Services\TelehealthApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClarificationController extends Controller
{
    public function __construct(
        private readonly TelehealthApiService $api,
    ) {}

    public function show(string $id): View
    {
        $statusResponse = $this->api->getAssessmentStatus($id);
        $detailResponse = $this->api->getAssessment($id);

        $statusData = $statusResponse->ok && is_array($statusResponse->data) ? $statusResponse->data : null;
        $detail = $detailResponse->ok && is_array($detailResponse->data) ? $detailResponse->data : null;

        $clarifications = [];
        if (is_array($statusData['klarifikasi'] ?? null)) {
            $clarifications = $statusData['klarifikasi'];
        } elseif (is_array($statusData['clarifications'] ?? null)) {
            $clarifications = $statusData['clarifications'];
        } elseif (is_array($detail['klarifikasi'] ?? null)) {
            $clarifications = $detail['klarifikasi'];
        } elseif (is_array($detail['clarifications'] ?? null)) {
            $clarifications = $detail['clarifications'];
        }

        // Normalize single clarification object into a list if API returns one object
        if (! empty($clarifications) && ! array_is_list($clarifications)) {
            $clarifications = [$clarifications];
        }

        $pendingClarifications = array_values(array_filter($clarifications, static function ($item) {
            if (! is_array($item)) {
                return false;
            }
            $status = (string) ($item['status'] ?? '');
            $hasAnswer = trim((string) ($item['jawaban'] ?? $item['jawaban_pasien'] ?? '')) !== '';

            return ! $hasAnswer && $status !== 'dijawab' && $status !== 'answered';
        }));

        return view('clarification.show', [
            'assessmentId' => $id,
            'statusData' => $statusData,
            'detail' => $detail,
            'clarifications' => $clarifications,
            'pendingClarifications' => $pendingClarifications,
            'apiError' => ! $statusResponse->ok ? $statusResponse : null,
        ]);
    }

    public function reply(Request $request, string $id, string $cid): RedirectResponse
    {
        $jawaban = trim((string) $request->input('jawaban', ''));

        $response = $this->api->replyClarification($id, $cid, $jawaban);

        if (! $response->ok) {
            return redirect()
                ->route('assessments.clarification', ['id' => $id])
                ->withInput()
                ->with('error', $response->message)
                ->with('api_errors', \App\Support\AssessmentHelper::normalizeApiErrors($response->errors));
        }

        return redirect()
            ->route('assessments.clarification', ['id' => $id])
            ->with('success', $response->message ?: 'Jawaban klarifikasi berhasil dikirim ke tenaga kesehatan.');
    }
}
