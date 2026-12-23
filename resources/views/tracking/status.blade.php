@extends('layouts.app')

@section('title', 'Pelacakan Status & Timeline — MedikaKu')
@section('mobile_subtitle', 'Status & Timeline')
@section('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6')

@section('header_left')
    <a href="{{ route('history.index') }}" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Riwayat">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Pelacakan Status &amp; Timeline Peninjauan</h1>
        <span class="font-code text-[12px] text-text-muted">ID: {{ $assessmentId }}</span>
    </div>
@endsection

@section('header_right')
    <a href="{{ route('assessments.status', ['id' => $assessmentId]) }}"
       class="inline-flex items-center gap-1.5 px-3.5 py-2 border border-outline rounded-md text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition">
        <span class="material-symbols-outlined text-[17px]">refresh</span>
        <span>Muat Ulang Status</span>
    </a>
@endsection

@section('content')
    @php
        use App\Support\AssessmentHelper;

        $src = $statusData ?? $detail ?? [];
        $subStatus = AssessmentHelper::normalizeStatus($src['status_pengiriman'] ?? '');
        $revStatus = AssessmentHelper::normalizeStatus($src['status_peninjauan'] ?? '');
        $pesanStatus = AssessmentHelper::toText($src['pesan_status'] ?? $src['pesan'] ?? null);
        $peninjauNama = AssessmentHelper::toText($src['peninjau'] ?? $src['petugas'] ?? null);
        $timeline = is_array($src['timeline'] ?? null) ? $src['timeline'] : (is_array($detail['timeline'] ?? null) ? $detail['timeline'] : []);
        $tindakLanjut = $src['tindak_lanjut'] ?? ($detail['tindak_lanjut'] ?? null);
        $submittedAt = AssessmentHelper::formatDateTime($src['submitted_at'] ?? $src['dikirim_pada'] ?? ($detail['submitted_at'] ?? null));
    @endphp

    @if($apiError)
        <x-api-error-banner :error="$apiError" />
    @endif

    @if($statusData || $detail)
        {{-- Top Card: Separate Submission vs Review Status --}}
        <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-5 border-b border-outline-variant">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-code text-[12px] text-primary font-bold bg-soft-teal px-2.5 py-0.5 rounded border border-secondary/20">
                            {{ $assessmentId }}
                        </span>
                        <span class="font-code text-[12px] text-text-muted">{{ AssessmentHelper::toText($src['form_id'] ?? ($detail['form_id'] ?? null)) }}</span>
                    </div>
                    <h2 class="font-headline text-headline-sm text-primary font-bold">
                        {{ AssessmentHelper::toText($src['judul'] ?? $src['form_judul'] ?? ($detail['form_judul'] ?? null), 'Laporan Self-Assessment') }}
                    </h2>
                </div>

                @if($peninjauNama !== '')
                    <div class="sm:text-right">
                        <span class="font-label text-[11px] text-text-muted uppercase tracking-wider block">Tenaga Kesehatan Peninjau</span>
                        <span class="font-label text-label-md text-primary font-semibold">{{ $peninjauNama }}</span>
                    </div>
                @endif
            </div>

            {{-- Dual Status Separation (REQUIRED BY API CONTRACT) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 bg-surface-container-low rounded-lg border border-outline-variant space-y-2">
                    <span class="font-label text-[11px] text-text-muted uppercase tracking-wider font-semibold block">Status Pengiriman (Submission)</span>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status-badge :status="$subStatus" size="md" />
                    </div>
                    <p class="font-body text-body-sm text-text-muted">
                        @if($subStatus['kode'] === 'terkirim')
                            Dikirim pada {{ $submittedAt }}.
                        @else
                            Formulir masih berstatus draf dan belum dikirimkan.
                        @endif
                    </p>
                </div>

                <div class="p-4 rounded-lg border space-y-2 {{ $revStatus['kode'] === 'perlu_klarifikasi' ? 'bg-warning-container/25 border-warning/40' : ($revStatus['kode'] === 'sudah_ditinjau' ? 'bg-success-container/25 border-success/30' : 'bg-surface-container-low border-outline-variant') }}">
                    <span class="font-label text-[11px] uppercase tracking-wider font-semibold block {{ $revStatus['kode'] === 'perlu_klarifikasi' ? 'text-warning' : 'text-text-muted' }}">
                        Status Peninjauan (Review)
                    </span>
                    <div class="flex flex-wrap items-center gap-2">
                        <x-status-badge :status="$revStatus" size="md" />
                    </div>
                    @if($pesanStatus !== '')
                        <p class="font-body text-body-sm text-on-surface leading-relaxed">{{ $pesanStatus }}</p>
                    @endif
                </div>
            </div>

            {{-- Contextual Action Banners --}}
            @if($revStatus['kode'] === 'perlu_klarifikasi')
                <div class="p-4 rounded-lg bg-warning-container/40 border border-warning/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-warning text-[22px] shrink-0">contact_support</span>
                        <div>
                            <h3 class="font-label text-label-md text-warning font-bold">Petugas Meminta Klarifikasi Tambahan</h3>
                            <p class="font-body text-body-sm text-on-surface">Silakan buka halaman klarifikasi untuk membaca pertanyaan dan mengirim tanggapan Anda.</p>
                        </div>
                    </div>
                    <a href="{{ route('assessments.clarification', ['id' => $assessmentId]) }}"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-warning text-on-warning rounded-md font-label text-label-sm font-semibold hover:bg-warning/90 transition shrink-0">
                        <span class="material-symbols-outlined text-[16px]">reply</span>
                        <span>Jawab Klarifikasi</span>
                    </a>
                </div>
            @endif

            @if(is_array($tindakLanjut) && !empty($tindakLanjut))
                @php
                    $fuMeta = AssessmentHelper::followUpMeta($tindakLanjut['jenis'] ?? null);
                @endphp
                <div class="p-4 rounded-lg bg-info-container/35 border border-info/35 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="font-label text-label-sm text-info font-bold uppercase tracking-wider">Tindak Lanjut Tersedia</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-label font-semibold border {{ $fuMeta['classes'] }}">
                                {{ AssessmentHelper::toText($tindakLanjut['jenis_label'] ?? null, $fuMeta['label']) }}
                            </span>
                        </div>
                        <p class="font-body text-body-sm text-on-surface">{{ AssessmentHelper::toText($tindakLanjut['arahan'] ?? $tindakLanjut['instruksi'] ?? null) }}</p>
                    </div>
                    <a href="{{ route('assessments.follow-up', ['id' => $assessmentId]) }}"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-primary text-on-primary rounded-md font-label text-label-sm font-semibold hover:bg-primary/90 transition shrink-0">
                        <span>Detail Tindak Lanjut</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            @endif
        </section>

        {{-- Vertical Timeline --}}
        <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="font-headline text-headline-sm text-primary font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary text-[22px]">timeline</span>
                    <span>Kronologi Status (Timeline API)</span>
                </h3>
                <a href="{{ route('assessments.results', ['id' => $assessmentId]) }}" class="font-label text-label-sm text-secondary hover:underline font-semibold">
                    Lihat Ringkasan Hasil →
                </a>
            </div>

            @if(count($timeline) > 0)
                <div class="relative pl-7 sm:pl-8 space-y-5 before:absolute before:left-3 before:top-2 before:bottom-2 before:w-0.5 before:bg-outline-variant">
                    @foreach($timeline as $idx => $event)
                        @if(! is_array($event))
                            @continue
                        @endif
                        @php
                            $isLatest = $idx === 0;
                            $rawEvType = $event['event'] ?? $event['kode'] ?? $event['tipe'] ?? null;
                            $evType = is_array($rawEvType)
                                ? AssessmentHelper::toText($rawEvType['kode'] ?? $rawEvType['code'] ?? $rawEvType)
                                : AssessmentHelper::toText($rawEvType);
                            $evTypeLower = strtolower($evType);
                            $evDeskripsi = AssessmentHelper::toText($event['deskripsi'] ?? null);
                            $evTitle = AssessmentHelper::toText(
                                $event['judul'] ?? $event['label'] ?? $event['deskripsi'] ?? $event['keterangan'] ?? null,
                                $evType !== '' ? ucwords(str_replace('_', ' ', $evType)) : 'Aktivitas Status'
                            );
                            $evDescRaw = $event['detail'] ?? $event['pesan'] ?? ($evDeskripsi !== '' && $evTitle !== $evDeskripsi ? $evDeskripsi : null);
                            $evDesc = AssessmentHelper::toText($evDescRaw);
                            $evTime = AssessmentHelper::formatDateTime($event['waktu'] ?? $event['created_at'] ?? $event['timestamp'] ?? null);
                            $evActor = AssessmentHelper::toText($event['aktor'] ?? $event['oleh'] ?? $event['actor'] ?? null);
                            $dotClass = match (true) {
                                str_contains($evTypeLower, 'klarifikasi_diminta') => 'bg-warning text-on-warning ring-warning-container',
                                str_contains($evTypeLower, 'tindak_lanjut') || str_contains($evTypeLower, 'selesai') => 'bg-success text-on-success ring-success-container',
                                str_contains($evTypeLower, 'ditinjau') => 'bg-info text-on-info ring-info-container',
                                default => $isLatest ? 'bg-secondary text-on-secondary ring-soft-teal' : 'bg-surface-container-high text-text-muted border border-outline ring-surface',
                            };
                        @endphp
                        <div class="relative">
                            <div class="absolute -left-7 sm:-left-8 top-0.5 w-6 h-6 rounded-full flex items-center justify-center ring-4 {{ $dotClass }}">
                                <span class="material-symbols-outlined text-[14px]">
                                    {{ str_contains($evTypeLower, 'klarifikasi') ? 'help' : (str_contains($evTypeLower, 'tindak_lanjut') ? 'verified' : 'check') }}
                                </span>
                            </div>
                            <div class="p-4 rounded-lg border {{ $isLatest ? 'border-secondary/35 bg-soft-teal/20' : 'border-outline-variant bg-surface-container-low' }}">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h4 class="font-label text-label-md text-primary font-bold">{{ $evTitle }}</h4>
                                    <span class="font-code text-[11px] text-text-muted">{{ $evTime }}</span>
                                </div>
                                @if($evDesc !== '')
                                    <p class="font-body text-body-sm text-on-surface/85 mt-1 leading-relaxed">{{ $evDesc }}</p>
                                @endif
                                @if($evActor !== '')
                                    <span class="font-body text-[12px] text-text-muted block mt-1">Oleh: {{ $evActor }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="font-body text-body-sm text-text-muted">Belum ada catatan timeline pada respons API untuk laporan ini.</p>
            @endif
        </section>

        <x-medical-disclaimer />
    @endif
@endsection

