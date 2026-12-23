<?php

return [
    /*
    |--------------------------------------------------------------------------
    | REST API Telehealth Dosen Configuration
    |--------------------------------------------------------------------------
    | Seluruh komunikasi ke API dosen dilakukan server-side melalui Laravel
    | HTTP Client. Token Bearer TIDAK BOLEH dikirim ke browser, Blade, JS,
    | log aplikasi, maupun dikemas dalam arsip ZIP.
    */

    'base_url' => rtrim((string) env('TELEHEALTH_API_BASE_URL', 'https://telehealth.informatikaunimus.site/api'), '/'),

    'timeout' => (int) env('TELEHEALTH_API_TIMEOUT', 15),

    'default_patient' => (string) env('TELEHEALTH_DEFAULT_PATIENT', 'P-001'),

    /*
    |--------------------------------------------------------------------------
    | Daftar Akun Pasien Simulasi (Token Terpusat dari .env)
    |--------------------------------------------------------------------------
    */
    'patients' => [
        'P-001' => [
            'id' => 'P-001',
            'label' => 'Pasien P-001',
            'token' => (string) env('TELEHEALTH_TOKEN_P001', ''),
        ],
        'P-002' => [
            'id' => 'P-002',
            'label' => 'Pasien P-002',
            'token' => (string) env('TELEHEALTH_TOKEN_P002', ''),
        ],
        'P-003' => [
            'id' => 'P-003',
            'label' => 'Pasien P-003',
            'token' => (string) env('TELEHEALTH_TOKEN_P003', ''),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Identitas Mahasiswa (Terpisah dari Akun Pasien & Token)
    |--------------------------------------------------------------------------
    */
    'student' => [
        'nim' => trim((string) env('STUDENT_NIM', '')),
        'nama' => trim((string) env('STUDENT_NAME', '')),
        'kelas' => trim((string) env('STUDENT_CLASS', '')),
    ],
];

