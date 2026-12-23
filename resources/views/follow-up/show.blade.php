@extends('layouts.app')

@section('title', 'Informasi Tindak Lanjut — MedikaKu')
@section('mobile_subtitle', 'Tindak Lanjut')
@section('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6')

@section('header_left')
    <a href="{{ route('follow-up.index') }}" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Informasi Tindak Lanjut Medis</h1>
        <span class="font-code text-[12px] text-text-muted">ID Assessment: {{ $assessmentId }}</span>
    </div>
@endsection

@section('content')
    @php
        use App\Support\AssessmentHelper;

        $src = $statusData ?? $detail ?? [];
        $revStatus = AssessmentHelper::normalizeStatus($src['status_peninjauan'] ?? '');
        $tindakLanjut = is_array($src['tindak_lanjut'] ?? null)
            ? $src['tindak_lanjut']
            : (is_array($detail['tindak_lanjut'] ?? null) ? $detail['tindak_lanjut'] : null);
        $rawJenis = $tindakLanjut['jenis'] ?? null;
        $jenis = is_array($rawJenis)
            ? AssessmentHelper::toText($rawJenis['kode'] ?? $rawJenis['code'] ?? $rawJenis['value'] ?? $rawJenis)
            : AssessmentHelper::toText($rawJenis);
        $fuMeta = AssessmentHelper::followUpMeta($jenis !== '' ? $jenis : null);
        $arahan = AssessmentHelper::toText($tindakLanjut['arahan'] ?? $tindakLanjut['instruksi'] ?? null);
        $jadwal = $tindakLanjut['jadwal_konsultasi'] ?? null;
        $dicatatOleh = AssessmentHelper::toText($tindakLanjut['dicatat_oleh'] ?? $tindakLanjut['petugas'] ?? $src['peninjau'] ?? null);
        $dicatatPada = AssessmentHelper::formatDateTime($tindakLanjut['dicatat_pada'] ?? $tindakLanjut['created_at'] ?? null);
    @endphp

    @if($apiError)
        <x-api-error-banner :error="$apiError" />
    @endif

    @if($statusData || $detail)
        <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-outline-variant pb-4">
                <div>
                    <span class="font-label text-label-sm text-text-muted block">Rujukan Assessment:</span>
                    <h2 class="font-headline text-headline-sm text-primary font-bold">
                        {{ $src['judul'] ?? $src['form_judul'] ?? 'Laporan Self-Assessment' }}
                    </h2>
                    <span class="font-code text-[12px] text-text-muted mt-0.5 block">ID: {{ $assessmentId }}</span>
                </div>

                <div class="sm:text-right space-y-1">
                    <span class="font-label text-[11px] text-text-muted uppercase tracking-wider block">Tipe Tindak Lanjut (API)</span>
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full font-label text-label-md font-bold border {{ $fuMeta['classes'] }}">
                        <span class="material-symbols-outlined text-[18px]">{{ $fuMeta['icon'] }}</span>
                        <span>{{ AssessmentHelper::toText($tindakLanjut['jenis_label'] ?? null, $fuMeta['label']) }}</span>
                    </span>
                </div>
            </div>

            @if($tindakLanjut)
                <div class="space-y-3">
                    <h3 class="font-headline text-title-lg text-primary font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-[20px]">prescriptions</span>
                        <span>Arahan Tindak Lanjut Resmi dari Tenaga Kesehatan</span>
                    </h3>

                    <div class="p-5 bg-surface-container-low rounded-lg border border-outline-variant font-body text-body-md text-on-surface leading-relaxed space-y-3">
                        <p class="whitespace-pre-line">{{ $arahan !== '' ? $arahan : $fuMeta['description'] }}</p>

                        <div class="pt-3 border-t border-outline-variant flex flex-wrap items-center justify-between gap-2 text-[12px] text-text-muted">
                            @if($dicatatOleh !== '')
                                <span>Dicatat oleh: <strong class="text-on-surface">{{ $dicatatOleh }}</strong></span>
                            @endif
                            <span>Waktu pencatatan: <strong class="text-on-surface">{{ $dicatatPada }}</strong></span>
                        </div>
                    </div>
                </div>

                @if($jadwal)
                    <div class="p-5 bg-info-container/35 rounded-lg border border-info/40 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h4 class="font-label text-label-md text-info font-bold flex items-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">videocam</span>
                                <span>Jadwal Konsultasi Terkonfirmasi</span>
                            </h4>
                            <span class="px-2.5 py-0.5 rounded-full bg-info text-on-info font-label text-[11px] font-bold">TERJADWAL</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-body text-body-sm">
                            <div>
                                <span class="text-text-muted block">Jadwal Sesi:</span>
                                <strong class="text-primary text-[15px]">{{ AssessmentHelper::formatDateTime($jadwal) }}</strong>
                            </div>
                            @if($dicatatOleh !== '')
                                <div>
                                    <span class="text-text-muted block">Tenaga Kesehatan:</span>
                                    <strong class="text-primary text-[15px]">{{ $dicatatOleh }}</strong>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            @else
                <x-empty-state
                    icon="hourglass_top"
                    title="Belum Ada Arahan Tindak Lanjut"
                    description="Laporan ini belum mendapatkan catatan tindak lanjut dari petugas. Status peninjauan saat ini: {{ $revStatus['label'] }}."
                    actionLabel="Lihat Status & Timeline"
                    :actionHref="route('assessments.status', ['id' => $assessmentId])"
                />
            @endif

            <div class="pt-3 border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('assessments.status', ['id' => $assessmentId]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md border border-outline text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition">
                    <span class="material-symbols-outlined text-[16px]">timeline</span>
                    <span>Lihat Timeline Lengkap</span>
                </a>
                <a href="{{ route('assessments.results', ['id' => $assessmentId]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-secondary text-on-secondary hover:bg-secondary/90 font-label text-label-sm font-semibold transition">
                    <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                    <span>Lihat Hasil Assessment</span>
                </a>
            </div>
        </section>
    @endif

    {{-- Reference of 5 API Follow-up Types --}}
    <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-4">
        <h3 class="font-headline text-title-lg text-primary font-bold">Referensi 5 Klasifikasi Tindak Lanjut API Telehealth</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 font-body text-body-sm">
            @foreach(['jadwalkan_konsultasi', 'pemantauan_mandiri', 'rujuk_faskes', 'kunjungan_langsung', 'tidak_perlu'] as $idx => $code)
                @php $m = AssessmentHelper::followUpMeta($code); @endphp
                <div class="p-3.5 bg-surface-container-low rounded-lg border {{ $jenis === $code ? 'border-secondary ring-1 ring-secondary/30' : 'border-outline-variant' }}">
                    <strong class="text-primary block font-label text-label-sm mb-1">{{ $idx + 1 }}. {{ $m['label'] }}</strong>
                    <span class="text-text-muted text-[12px] leading-relaxed">{{ $m['description'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <x-medical-disclaimer />
@endsection

