<?php

namespace App\Http\Controllers;

use App\Services\PatientContextService;
use App\Services\TelehealthApiService;
use App\Support\AssessmentHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function __construct(
        private readonly TelehealthApiService $api,
        private readonly PatientContextService $context,
    ) {}

    public function index(Request $request): View
    {
        $student = $this->context->getStudent();
        $search = trim((string) $request->query('q', ''));
        $formFilter = trim((string) $request->query('form_id', ''));
        $statusFilter = trim((string) $request->query('status', ''));

        $apiFilters = ['nim' => $student['nim']];
        if ($formFilter !== '') {
            $apiFilters['form_id'] = $formFilter;
        }
        if ($statusFilter === 'draft') {
            $apiFilters['status_pengiriman'] = 'draft';
        } elseif (in_array($statusFilter, ['menunggu_peninjauan', 'sedang_ditinjau', 'perlu_klarifikasi', 'klarifikasi_dijawab', 'sudah_ditinjau'], true)) {
            $apiFilters['status_peninjauan'] = $statusFilter;
        }

        $response = $student['nim'] !== ''
            ? $this->api->getAssessments($apiFilters)
            : null;

        $items = [];
        if ($response && $response->ok && is_array($response->data)) {
            $rawItems = $response->data['items']
                ?? $response->data['assessments']
                ?? (array_is_list($response->data) ? $response->data : []);

            if (is_array($rawItems)) {
                $items = array_values(array_filter($rawItems, function ($item) use ($search, $formFilter, $statusFilter) {
                    if (! is_array($item)) {
                        return false;
                    }

                    $itemFormId = AssessmentHelper::toText($item['form_id'] ?? $item['form']['id'] ?? $item['formulir']['id'] ?? null);
                    if ($formFilter !== '' && strtoupper($itemFormId) !== strtoupper($formFilter)) {
                        return false;
                    }

                    $subStatus = AssessmentHelper::normalizeStatus($item['status_pengiriman'] ?? '');
                    $revStatus = AssessmentHelper::normalizeStatus($item['status_peninjauan'] ?? '');

                    if ($statusFilter === 'draft' && $subStatus['kode'] !== 'draft') {
                        return false;
                    } elseif ($statusFilter === 'diproses' && ! in_array($revStatus['kode'], ['menunggu_peninjauan', 'sedang_ditinjau', 'klarifikasi_dijawab'], true)) {
                        return false;
                    } elseif (
                        $statusFilter !== ''
                        && $statusFilter !== 'draft'
                        && $statusFilter !== 'diproses'
                        && $revStatus['kode'] !== $statusFilter
                    ) {
                        return false;
                    }

                    if ($search !== '') {
                        $haystack = mb_strtolower(implode(' ', [
                            AssessmentHelper::toText($item['id'] ?? null),
                            $itemFormId,
                            AssessmentHelper::toText($item['judul'] ?? $item['form_judul'] ?? $item['form']['judul'] ?? $item['ringkasan_judul'] ?? null),
                            AssessmentHelper::toText($item['keluhan_utama'] ?? null),
                        ]));

                        if (! str_contains($haystack, mb_strtolower($search))) {
                            return false;
                        }
                    }

                    return true;
                }));
            }
        }

        return view('history.index', [
            'items' => $items,
            'search' => $search,
            'formFilter' => $formFilter,
            'statusFilter' => $statusFilter,
            'apiError' => ($response && ! $response->ok) ? $response : null,
            'nimMissing' => $student['nim'] === '',
        ]);
    }

    public function destroyDraft(string $id): RedirectResponse
    {
        $response = $this->api->deleteAssessment($id);

        if (! $response->ok) {
            return redirect()
                ->route('history.index')
                ->with('error', $response->message);
        }

        return redirect()
            ->route('history.index')
            ->with('success', $response->message ?: "Draf {$id} berhasil dihapus.");
    }
}

