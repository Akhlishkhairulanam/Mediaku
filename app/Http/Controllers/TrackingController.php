<?php

namespace App\Http\Controllers;

use App\Services\TelehealthApiService;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function __construct(
        private readonly TelehealthApiService $api,
    ) {}

    /**
     * Menampilkan pelacakan status terpisah (pengiriman vs peninjauan), pesan_status, dan timeline dari GET /assessments/{id}/status.
     */
    public function status(string $id): View
    {
        $statusResponse = $this->api->getAssessmentStatus($id);
        $detailResponse = $this->api->getAssessment($id);

        return view('tracking.status', [
            'assessmentId' => $id,
            'statusData' => $statusResponse->ok && is_array($statusResponse->data) ? $statusResponse->data : null,
            'detail' => $detailResponse->ok && is_array($detailResponse->data) ? $detailResponse->data : null,
            'apiError' => ! $statusResponse->ok ? $statusResponse : null,
        ]);
    }
}

