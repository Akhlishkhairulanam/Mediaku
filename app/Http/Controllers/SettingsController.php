<?php

namespace App\Http\Controllers;

use App\Services\PatientContextService;
use App\Services\TelehealthApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(
        private readonly TelehealthApiService $api,
        private readonly PatientContextService $context,
    ) {}

    public function index(): View
    {
        $student = $this->context->getStudent();
        $healthResponse = $this->api->checkHealth();
        $profileResponse = $this->context->hasActiveToken()
            ? $this->api->getProfile($student['nim'])
            : null;
        $utsResponse = ($this->context->hasActiveToken() && $student['nim'] !== '')
            ? $this->api->getUtsStatus($student['nim'])
            : null;

        return view('settings.index', [
            'healthResponse' => $healthResponse,
            'profileResponse' => $profileResponse,
            'utsResponse' => $utsResponse,
        ]);
    }

    public function updateContext(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'string', 'in:P-001,P-002,P-003'],
            'nim' => ['nullable', 'string', 'max:50'],
            'nama' => ['nullable', 'string', 'max:120'],
            'kelas' => ['nullable', 'string', 'max:50'],
        ]);

        $this->context->setActivePatient($validated['patient_id']);
        $this->context->setStudent(
            (string) ($validated['nim'] ?? ''),
            (string) ($validated['nama'] ?? ''),
            (string) ($validated['kelas'] ?? ''),
        );

        // Uji koneksi dengan akun pasien terpilih bila token sudah dikonfigurasi di .env
        if ($this->context->hasActiveToken()) {
            $profileResponse = $this->api->getProfile($validated['nim'] ?? '');
            if ($profileResponse->ok && is_array($profileResponse->data)) {
                $patientInfo = $profileResponse->data['pasien'] ?? $profileResponse->data['patient'] ?? $profileResponse->data;
                if (is_array($patientInfo)) {
                    Session::put('telehealth.cached_profile', $patientInfo);
                }

                return redirect()
                    ->route('settings.index')
                    ->with('success', "Konteks diperbarui ke {$validated['patient_id']} dan terhubung ke API Telehealth.");
            }

            return redirect()
                ->route('settings.index')
                ->with('error', "Konteks disimpan ke {$validated['patient_id']}, namun verifikasi API gagal: {$profileResponse->message}");
        }

        return redirect()
            ->route('settings.index')
            ->with('info', "Konteks disimpan ke {$validated['patient_id']}. Lengkapi token Bearer akun tersebut pada file .env untuk menghubungkan ke API.");
    }

    public function resetStudent(): RedirectResponse
    {
        $this->context->resetStudentToEnv();

        return redirect()
            ->route('settings.index')
            ->with('success', 'Identitas mahasiswa dikembalikan ke nilai bawaan file .env.');
    }
}

