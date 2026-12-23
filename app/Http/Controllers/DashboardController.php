<?php

namespace App\Http\Controllers;

use App\Services\PatientContextService;
use App\Services\TelehealthApiService;
use App\Support\AssessmentHelper;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly TelehealthApiService $api,
        private readonly PatientContextService $context,
    ) {}

    public function index(): View
    {
        return $this->renderDashboard('dashboard.index');
    }

    public function mobile(): View
    {
        return $this->renderDashboard('dashboard.mobile');
    }

    private function renderDashboard(string $viewName): View
    {
        $student = $this->context->getStudent();
        $healthResponse = $this->api->checkHealth();
        $profileResponse = $this->api->getProfile($student['nim']);
        $formsResponse = $this->api->getForms();

        $assessmentsResponse = null;
        $utsResponse = null;

        if ($profileResponse->ok) {
            $profileData = is_array($profileResponse->data) ? $profileResponse->data : [];
            $patientInfo = $profileData['pasien'] ?? $profileData['patient'] ?? $profileData;
            if (is_array($patientInfo)) {
                Session::put('telehealth.cached_profile', $patientInfo);
            }

            if ($student['nim'] !== '') {
                $assessmentsResponse = $this->api->getAssessments(['nim' => $student['nim']]);
                $utsResponse = $this->api->getUtsStatus($student['nim']);
            }
        }

        $profileData = $profileResponse->ok && is_array($profileResponse->data) ? $profileResponse->data : [];
        $patient = is_array($profileData['pasien'] ?? null)
            ? $profileData['pasien']
            : (is_array($profileData['patient'] ?? null) ? $profileData['patient'] : $profileData);

        $statsRaw = is_array($profileData['statistik'] ?? null)
            ? $profileData['statistik']
            : (is_array($profileData['stats'] ?? null) ? $profileData['stats'] : []);

        $assessmentsList = [];
        if ($assessmentsResponse && $assessmentsResponse->ok && is_array($assessmentsResponse->data)) {
            $items = $assessmentsResponse->data['items']
                ?? $assessmentsResponse->data['assessments']
                ?? (array_is_list($assessmentsResponse->data) ? $assessmentsResponse->data : []);
            if (is_array($items)) {
                $assessmentsList = $items;
            }
        }

        // Ambil statistik resmi dari API (/me), tanpa mengarang angka dummy
        $stats = [
            'total' => $statsRaw['total'] ?? (count($assessmentsList) ?: 0),
            'draft' => $statsRaw['draft'] ?? $statsRaw['draf'] ?? 0,
            'menunggu' => $statsRaw['menunggu_peninjauan'] ?? $statsRaw['menunggu'] ?? $statsRaw['diproses'] ?? 0,
            'perlu_klarifikasi' => $statsRaw['perlu_klarifikasi'] ?? 0,
            'sudah_ditinjau' => $statsRaw['sudah_ditinjau'] ?? $statsRaw['selesai'] ?? 0,
        ];

        $formsList = [];
        if ($formsResponse->ok && is_array($formsResponse->data)) {
            $formsList = $formsResponse->data['forms']
                ?? $formsResponse->data['items']
                ?? (array_is_list($formsResponse->data) ? $formsResponse->data : []);
        }

        $pendingClarification = null;
        foreach ($assessmentsList as $item) {
            if (! is_array($item)) {
                continue;
            }
            $reviewStatus = AssessmentHelper::normalizeStatus($item['status_peninjauan'] ?? '');
            if ($reviewStatus['kode'] === 'perlu_klarifikasi') {
                $pendingClarification = $item;
                break;
            }
        }

        $apiError = null;
        if (! $profileResponse->ok) {
            $apiError = $profileResponse;
        } elseif (! $formsResponse->ok) {
            $apiError = $formsResponse;
        }

        return view($viewName, [
            'healthResponse' => $healthResponse,
            'profileResponse' => $profileResponse,
            'patient' => is_array($patient) ? $patient : [],
            'stats' => $stats,
            'forms' => is_array($formsList) ? $formsList : [],
            'recentAssessments' => array_slice($assessmentsList, 0, 4),
            'pendingClarification' => $pendingClarification,
            'utsData' => ($utsResponse && $utsResponse->ok && is_array($utsResponse->data)) ? $utsResponse->data : null,
            'apiError' => $apiError,
        ]);
    }
}

