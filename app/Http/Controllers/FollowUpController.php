<?php

namespace App\Http\Controllers;

use App\Services\PatientContextService;
use App\Services\TelehealthApiService;
use App\Support\AssessmentHelper;
use Illuminate\View\View;

class FollowUpController extends Controller
{
    public function __construct(
        private readonly TelehealthApiService $api,
        private readonly PatientContextService $context,
    ) {}

    /**
     * Ikhtisar tindak lanjut dari seluruh riwayat asesmen NIM aktif.
     */
    public function index(): View
    {
        $student = $this->context->getStudent();
        $response = $student['nim'] !== ''
            ? $this->api->getAssessments(['nim' => $student['nim']])
            : null;

        $items = [];
        $featuredStatus = null;
        $featuredId = null;

        if ($response && $response->ok && is_array($response->data)) {
            $rawItems = $response->data['items']
                ?? $response->data['assessments']
                ?? (array_is_list($response->data) ? $response->data : []);

            foreach ($rawItems as $item) {
                if (! is_array($item)) {
                    continue;
                }
                $rev = AssessmentHelper::normalizeStatus($item['status_peninjauan'] ?? '');
                if ($rev['kode'] === 'sudah_ditinjau' || ! empty($item['tindak_lanjut'])) {
                    $items[] = $item;
                }
            }

            if (! empty($items)) {
                $featuredId = (string) ($items[0]['id'] ?? '');
                if ($featuredId !== '') {
                    // Memanggil GET /assessments/{id}/status agar tercatat sebagai bukti fitur tindak_lanjut
                    $statusResp = $this->api->getAssessmentStatus($featuredId);
                    if ($statusResp->ok && is_array($statusResp->data)) {
                        $featuredStatus = $statusResp->data;
                    }
                }
            }
        }

        return view('follow-up.index', [
            'reviewedItems' => $items,
            'featuredId' => $featuredId,
            'featuredStatus' => $featuredStatus,
            'apiError' => ($response && ! $response->ok) ? $response : null,
            'nimMissing' => $student['nim'] === '',
        ]);
    }

    /**
     * Halaman detail Informasi Tindak Lanjut untuk satu asesmen tertentu.
     */
    public function show(string $id): View
    {
        // Memanggil GET /assessments/{id}/status setelah laporan ditinjau tercatat sebagai bukti fitur tindak_lanjut
        $statusResponse = $this->api->getAssessmentStatus($id);
        $detailResponse = $this->api->getAssessment($id);

        return view('follow-up.show', [
            'assessmentId' => $id,
            'statusData' => $statusResponse->ok && is_array($statusResponse->data) ? $statusResponse->data : null,
            'detail' => $detailResponse->ok && is_array($detailResponse->data) ? $detailResponse->data : null,
            'apiError' => ! $statusResponse->ok ? $statusResponse : null,
        ]);
    }
}

