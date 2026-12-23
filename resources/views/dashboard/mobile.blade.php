@extends('layouts.app')

@section('title', 'Beranda Pasien (Mobile) — MedikaKu')
@section('mobile_subtitle', 'MedikaKu Mobile')
@section('main_container_class', 'p-4 max-w-md mx-auto space-y-4')

@section('header_left')
    <a href="{{ route('dashboard') }}" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-lg transition" aria-label="Kembali">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Beranda Mobile MedikaKu</h1>
        <span class="font-body text-body-sm text-text-muted">Tata letak ringkas perangkat seluler</span>
    </div>
@endsection

@section('content')
    @php
        $patientName = (string) ($patient['nama'] ?? $patient['name'] ?? "Akun {$activePatientId}");
        $patientRm = (string) ($patient['no_rm'] ?? $patient['rm'] ?? $activePatientId);
    @endphp

    @if($apiError)
        <x-api-error-banner :error="$apiError" />
    @endif

    <section class="rounded-2xl bg-gradient-to-br from-primary to-secondary text-white p-5 space-y-2 card-elevated">
        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] bg-white/15 font-semibold">
            <span class="material-symbols-outlined text-[13px]">health_and_safety</span>
            <span>MedikaKu Pra-Konsultasi</span>
        </span>
        <h2 class="font-headline font-bold text-[18px]">Halo, {{ $patientName }}</h2>
        <p class="font-code text-indigo-200 text-[11px]">{{ $patientRm }}</p>
        <p class="font-body text-indigo-100 text-[12px] leading-relaxed">
            Lengkapi laporan self-assessment sebelum sesi konsultasi daring dimulai.
        </p>
    </section>

    <div class="grid grid-cols-3 gap-2.5">
        <div class="bg-surface p-3 rounded-xl border border-outline-variant text-center card-subtle">
            <span class="font-label text-[10px] text-text-muted block">Total</span>
            <span class="font-headline text-headline-sm text-primary font-bold tabular-nums">{{ $stats['total'] }}</span>
        </div>
        <div class="bg-surface p-3 rounded-xl border border-warning/40 text-center card-subtle">
            <span class="font-label text-[10px] text-warning font-semibold block">Klarifikasi</span>
            <span class="font-headline text-headline-sm text-warning font-bold tabular-nums">{{ $stats['perlu_klarifikasi'] }}</span>
        </div>
        <div class="bg-surface p-3 rounded-xl border border-outline-variant text-center card-subtle">
            <span class="font-label text-[10px] text-success font-semibold block">Ditinjau</span>
            <span class="font-headline text-headline-sm text-success font-bold tabular-nums">{{ $stats['sudah_ditinjau'] }}</span>
        </div>
    </div>

    <x-medical-disclaimer />

    <section class="space-y-3">
        <h3 class="font-headline text-primary font-bold text-[15px]">Formulir Tersedia</h3>

        <article class="bg-surface rounded-2xl border border-outline-variant p-4 space-y-3 card-subtle">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-0.5 rounded-full font-code text-[11px] bg-soft-teal text-on-soft-teal font-bold">FRM-KELUHAN</span>
                <span class="px-2 py-0.5 rounded-full font-label text-[10px] bg-error-container text-error font-bold">WAJIB</span>
            </div>
            <h4 class="font-headline text-primary font-bold text-[15px]">Formulir Keluhan Pasien Pra-Konsultasi</h4>
            <a href="{{ route('forms.instructions', ['formId' => 'FRM-KELUHAN']) }}" class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 bg-secondary text-on-secondary rounded-xl font-label text-label-md font-semibold">
                <span>Mulai Assessment</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </article>

        <article class="bg-surface rounded-2xl border border-outline-variant p-4 space-y-3 card-subtle">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-0.5 rounded-full font-code text-[11px] bg-info-container text-info font-bold">FRM-GAD7</span>
                <span class="px-2 py-0.5 rounded-full font-label text-[10px] bg-surface-container text-text-muted font-semibold">BONUS</span>
            </div>
            <h4 class="font-headline text-primary font-bold text-[15px]">Kuesioner Kecemasan (GAD-7)</h4>
            <a href="{{ route('gad7.show') }}" class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 border border-secondary/40 text-secondary rounded-xl font-label text-label-md font-semibold">
                <span>Isi Kuesioner</span>
                <span class="material-symbols-outlined text-[16px]">psychology</span>
            </a>
        </article>
    </section>

    @if($pendingClarification)
        <section class="p-3.5 bg-warning-container/40 border border-warning/40 rounded-xl flex items-center justify-between gap-3">
            <div class="flex items-start gap-2.5">
                <span class="material-symbols-outlined text-warning text-[20px] shrink-0 mt-0.5">help</span>
                <div>
                    <h4 class="font-label text-label-sm text-warning font-bold">Tanggapan Diperlukan</h4>
                    <p class="font-body text-text-muted text-[12px]">Laporan {{ $pendingClarification['id'] ?? '' }} menunggu klarifikasi.</p>
                </div>
            </div>
            <a href="{{ route('assessments.clarification', ['id' => $pendingClarification['id']]) }}" class="px-3 py-1.5 bg-warning text-on-warning font-label text-[11px] font-bold rounded-lg shrink-0">Jawab</a>
        </section>
    @endif
@endsection
