@extends('layouts.app')

@section('title', 'Pengiriman Berhasil — MedikaKu')
@section('mobile_subtitle', 'Pengiriman Berhasil')
@section('main_container_class', 'p-4 lg:p-8 max-w-2xl mx-auto flex items-center justify-center')

@section('header_left')
    <h1 class="font-headline text-headline-sm text-primary font-bold">Konfirmasi Pengiriman</h1>
@endsection

@section('content')
    @php
        use App\Support\AssessmentHelper;

        $src = $statusData ?? $assessment ?? [];
        $subStatus = AssessmentHelper::normalizeStatus($src['status_pengiriman'] ?? 'terkirim');
        $revStatus = AssessmentHelper::normalizeStatus($src['status_peninjauan'] ?? 'menunggu_peninjauan');
        $submittedAt = AssessmentHelper::formatDateTime($src['submitted_at'] ?? $src['dikirim_pada'] ?? $src['updated_at'] ?? null);
        $pesanStatus = AssessmentHelper::toText($src['pesan_status'] ?? $src['pesan'] ?? null, 'Dokter pemeriksa akan meninjau jawaban Anda sebelum sesi konsultasi dimulai. Pantau perkembangan status secara berkala.');
    @endphp

    <div class="w-full bg-surface rounded-lg border border-outline-variant p-6 lg:p-8 text-center space-y-6 card-subtle">
        <div class="mx-auto w-20 h-20 rounded-full bg-success-container text-success flex items-center justify-center ring-8 ring-success-container/40">
            <span class="material-symbols-outlined text-[42px]">task_alt</span>
        </div>

        <div class="space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-label-sm bg-success-container text-success font-semibold border border-success/30">
                <span class="material-symbols-outlined text-[16px]">verified</span>
                <span>Pengiriman Diterima Server API</span>
            </span>
            <h2 class="font-headline text-headline-md text-primary font-bold">Formulir Anda Telah Diterima</h2>
            <p class="font-body text-body-md text-text-muted leading-relaxed">
                Terima kasih telah melengkapi data self-assessment pra-konsultasi. Jawaban Anda kini tercatat pada sistem Telehealth dan tidak dapat diubah lagi.
            </p>
        </div>

        <div class="p-5 bg-surface-container-low rounded-lg border border-outline-variant text-left space-y-3.5">
            <div class="flex items-center justify-between pb-2.5 border-b border-outline-variant gap-3">
                <span class="font-label text-label-sm text-text-muted">Nomor / ID Assessment:</span>
                <span class="font-code text-code-md text-primary font-bold">{{ $assessmentId }}</span>
            </div>

            <div class="flex items-center justify-between pb-2.5 border-b border-outline-variant gap-3">
                <span class="font-label text-label-sm text-text-muted">Waktu Pengiriman:</span>
                <span class="font-body text-body-sm text-on-surface font-semibold">{{ $submittedAt }}</span>
            </div>

            <div class="flex items-center justify-between pb-2.5 border-b border-outline-variant gap-3">
                <span class="font-label text-label-sm text-text-muted">Status Pengiriman:</span>
                <x-status-badge :status="$subStatus" />
            </div>

            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-sm text-text-muted">Status Peninjauan:</span>
                <x-status-badge :status="$revStatus" />
            </div>
        </div>

        <div class="p-4 bg-info-container/50 border border-info/30 rounded-lg text-left flex items-start gap-3">
            <span class="material-symbols-outlined text-info text-[20px] shrink-0 mt-0.5">info</span>
            <p class="font-body text-body-sm text-on-surface leading-relaxed">{{ $pesanStatus }}</p>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row gap-3">
            <a href="{{ route('assessments.results', ['id' => $assessmentId]) }}"
               class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-5 rounded-md bg-secondary text-on-secondary font-label text-label-md font-semibold hover:bg-secondary/90 transition">
                <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                <span>Lihat Hasil Assessment</span>
            </a>

            <a href="{{ route('assessments.status', ['id' => $assessmentId]) }}"
               class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-5 rounded-md border border-outline text-primary hover:bg-surface-container font-label text-label-md font-semibold transition">
                <span class="material-symbols-outlined text-[18px]">timeline</span>
                <span>Pantau Status &amp; Timeline</span>
            </a>
        </div>

        <div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 font-label text-label-sm text-text-muted hover:text-primary transition">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Beranda Pasien</span>
            </a>
        </div>
    </div>
@endsection

