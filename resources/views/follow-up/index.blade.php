@extends('layouts.app')

@section('title', 'Informasi Tindak Lanjut — MedikaKu')
@section('mobile_subtitle', 'Tindak Lanjut')

@section('header_left')
    <h1 class="font-headline text-headline-sm text-primary font-bold">Arahan &amp; Tindak Lanjut Medis</h1>
@endsection

@section('content')
    @php
        use App\Support\AssessmentHelper;
    @endphp

    @if($apiError)
        <x-api-error-banner :error="$apiError" />
    @endif

    @if($nimMissing)
        <x-empty-state
            icon="badge"
            title="NIM Mahasiswa Belum Diisi"
            description="Lengkapi identitas NIM mahasiswa di Pengaturan atau .env untuk memuat daftar tindak lanjut dari REST API."
            actionLabel="Buka Pengaturan"
            :actionHref="route('settings.index')"
        />
    @elseif(count($reviewedItems) > 0)
        @if($featuredStatus && !empty($featuredStatus['tindak_lanjut']))
            @php
                $tl = $featuredStatus['tindak_lanjut'];
                $fuMeta = AssessmentHelper::followUpMeta($tl['jenis'] ?? null);
            @endphp
            <section class="bg-surface rounded-lg border-2 border-secondary/35 p-6 card-subtle space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant pb-4">
                    <div>
                        <span class="font-label text-[11px] text-secondary uppercase tracking-wider font-bold block">Tindak Lanjut Terbaru</span>
                        <h2 class="font-headline text-headline-sm text-primary font-bold">{{ $featuredStatus['judul'] ?? 'Laporan Self-Assessment' }}</h2>
                        <span class="font-code text-[12px] text-text-muted">ID: {{ $featuredId }}</span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-label-sm font-bold border {{ $fuMeta['classes'] }}">
                        <span class="material-symbols-outlined text-[16px]">{{ $fuMeta['icon'] }}</span>
                        <span>{{ AssessmentHelper::toText($tl['jenis_label'] ?? null, $fuMeta['label']) }}</span>
                    </span>
                </div>

                <p class="font-body text-body-md text-on-surface leading-relaxed">
                    {{ AssessmentHelper::toText($tl['arahan'] ?? $tl['instruksi'] ?? null, $fuMeta['description']) }}
                </p>

                @if(!empty($tl['jadwal_konsultasi']))
                    <div class="p-3.5 rounded-md bg-info-container/40 border border-info/30 flex items-center gap-2.5 text-body-sm">
                        <span class="material-symbols-outlined text-info text-[20px]">calendar_month</span>
                        <span>Jadwal konsultasi: <strong class="text-primary">{{ AssessmentHelper::formatDateTime($tl['jadwal_konsultasi']) }}</strong></span>
                    </div>
                @endif

                <div class="pt-2">
                    <a href="{{ route('assessments.follow-up', ['id' => $featuredId]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-secondary text-on-secondary font-label text-label-sm font-semibold hover:bg-secondary/90 transition">
                        <span>Buka Detail Tindak Lanjut</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </section>
        @endif

        <section class="bg-surface rounded-lg border border-outline-variant card-subtle overflow-hidden">
            <div class="p-5 border-b border-outline-variant">
                <h3 class="font-headline text-title-lg text-primary font-bold">Semua Laporan yang Sudah Ditinjau ({{ count($reviewedItems) }})</h3>
            </div>
            <div class="divide-y divide-outline-variant/60">
                @foreach($reviewedItems as $item)
                    @php
                        $aid = (string) ($item['id'] ?? '');
                        $rev = AssessmentHelper::normalizeStatus($item['status_peninjauan'] ?? 'sudah_ditinjau');
                    @endphp
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-code text-[12px] text-primary font-bold bg-soft-teal px-2 py-0.5 rounded">{{ $aid }}</span>
                                <x-status-badge :status="$rev" />
                            </div>
                            <h4 class="font-label text-label-lg text-primary font-bold mt-1">{{ $item['judul'] ?? $item['form_judul'] ?? 'Self-Assessment' }}</h4>
                        </div>
                        <a href="{{ route('assessments.follow-up', ['id' => $aid]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md border border-outline text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition shrink-0">
                            <span>Lihat Arahan</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @else
        <x-empty-state
            icon="medical_services"
            title="Belum Ada Tindak Lanjut dari Petugas"
            description="Arahan tindak lanjut akan muncul di sini setelah laporan self-assessment Anda selesai ditinjau oleh tenaga kesehatan (dosen)."
            actionLabel="Lihat Riwayat Assessment"
            :actionHref="route('history.index')"
        />
    @endif
@endsection

