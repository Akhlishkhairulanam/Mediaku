<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class PatientContextService
{
    private const SESSION_PATIENT_KEY = 'telehealth.active_patient';

    private const SESSION_STUDENT_KEY = 'telehealth.student';

    public function getActivePatientId(): string
    {
        $patients = config('telehealth.patients', []);
        $default = (string) config('telehealth.default_patient', 'P-001');
        $selected = (string) Session::get(self::SESSION_PATIENT_KEY, $default);

        if (! array_key_exists($selected, $patients)) {
            return array_key_exists($default, $patients) ? $default : (string) array_key_first($patients);
        }

        return $selected;
    }

    public function setActivePatient(string $patientId): bool
    {
        $patients = config('telehealth.patients', []);
        if (! array_key_exists($patientId, $patients)) {
            return false;
        }

        Session::put(self::SESSION_PATIENT_KEY, $patientId);
        Session::forget('telehealth.cached_profile');

        return true;
    }

    /**
     * Mengambil token Bearer aktif HANYA untuk digunakan server-side pada TelehealthApiService.
     * Jangan pernah mengembalikan atau meneruskan token ke view, browser, maupun log.
     */
    public function getActiveToken(): string
    {
        $patientId = $this->getActivePatientId();
        $patients = config('telehealth.patients', []);

        return trim((string) ($patients[$patientId]['token'] ?? ''));
    }

    public function hasActiveToken(): bool
    {
        return $this->getActiveToken() !== '';
    }

    /**
     * Daftar akun pasien yang aman untuk ditampilkan di UI (tanpa nilai token).
     */
    public function getAvailablePatients(): array
    {
        $activeId = $this->getActivePatientId();
        $patients = config('telehealth.patients', []);
        $result = [];

        foreach ($patients as $id => $info) {
            $result[] = [
                'id' => (string) ($info['id'] ?? $id),
                'label' => (string) ($info['label'] ?? "Pasien {$id}"),
                'has_token' => trim((string) ($info['token'] ?? '')) !== '',
                'is_active' => $id === $activeId,
            ];
        }

        return $result;
    }

    /**
     * Identitas mahasiswa (NIM, Nama, Kelas) — terpisah dari akun pasien dan token.
     */
    public function getStudent(): array
    {
        $envStudent = config('telehealth.student', []);
        $sessionStudent = Session::get(self::SESSION_STUDENT_KEY, []);

        return [
            'nim' => trim((string) ($sessionStudent['nim'] ?? $envStudent['nim'] ?? '')),
            'nama' => trim((string) ($sessionStudent['nama'] ?? $envStudent['nama'] ?? '')),
            'kelas' => trim((string) ($sessionStudent['kelas'] ?? $envStudent['kelas'] ?? '')),
        ];
    }

    public function setStudent(string $nim, string $nama, string $kelas): void
    {
        Session::put(self::SESSION_STUDENT_KEY, [
            'nim' => trim($nim),
            'nama' => trim($nama),
            'kelas' => trim($kelas),
        ]);
    }

    public function resetStudentToEnv(): void
    {
        Session::forget(self::SESSION_STUDENT_KEY);
    }

    public function isStudentConfigured(): bool
    {
        $student = $this->getStudent();

        return $student['nim'] !== '' && $student['nama'] !== '' && $student['kelas'] !== '';
    }
}

