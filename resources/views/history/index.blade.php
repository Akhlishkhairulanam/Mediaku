@extends('layouts.app')

@section('title', 'Riwayat Assessment — MedikaKu')
@section('mobile_subtitle', 'Riwayat Assessment')

@section('header_left')
    <h1 class="font-headline text-headline-sm text-primary font-bold">Riwayat Assessment Pasien</h1>
    @if(!empty($studentContext['nim']))
        <span class="font-code text-[12px] px-2 py-0.5 rounded bg-surface-container text-text-muted border border-outline-variant">NIM: {{ $studentContext['nim'] }}</span>
    @endif
@endsection

@section('header_right')
    <a href="{{ route('forms.instructions', ['formId' => 'FRM-KELUHAN']) }}"
       class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-secondary text-on-secondary rounded-md font-label text-label-sm font-semibold hover:bg-secondary/90 transition">
        <span class="material-symbols-outlined text-[17px]">add</span>
        <span>Isi Assessment Baru</span>
    </a>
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
            title="NIM Mahasiswa Belum Dikonfigurasi"
            description="Endpoint riwayat mewajibkan filter NIM (?nim=) agar laporan Anda terpisah dari mahasiswa lain. Lengkapi NIM di Pengaturan atau .env."
            actionLabel="Buka Pengaturan"
            :actionHref="route('settings.index')"
        />
    @else
        {{-- Quick Status Tabs (matching Panduan Uji API Page 6) --}}
        @php
            $tabs = [
                '' => 'Semua',
                'draft' => 'Draf',
                'diproses' => 'Diproses',
                'perlu_klarifikasi' => 'Perlu Klarifikasi',
                'sudah_ditinjau' => 'Sudah Ditinjau',
            ];
        @endphp
        <div class="flex flex-wrap items-center gap-2">
            @foreach($tabs as $val => $label)
                <a href="{{ route('history.index', array_filter(['q' => $search, 'form_id' => $formFilter, 'status' => $val])) }}"
                   class="px-3.5 py-1.5 rounded-full font-label text-label-sm font-semibold border transition {{ $statusFilter === $val ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-text-muted border-outline-variant hover:bg-surface-container hover:text-primary' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        {{-- Search & Filter Bar --}}
        <form method="GET" action="{{ route('history.index') }}" class="bg-surface rounded-lg border border-outline-variant p-4 card-subtle flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
            <div class="relative flex-1 md:max-w-sm">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-text-muted text-[19px]">search</span>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari ID, keluhan, atau nama formulir..."
                       class="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline rounded-md font-body text-body-sm text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none">
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select name="form_id" class="px-3 py-2 bg-surface-container-low border border-outline rounded-md font-body text-body-sm text-on-surface outline-none focus:border-secondary">
                    <option value="">Semua Formulir</option>
                    <option value="FRM-KELUHAN" {{ $formFilter === 'FRM-KELUHAN' ? 'selected' : '' }}>FRM-KELUHAN</option>
                    <option value="FRM-GAD7" {{ $formFilter === 'FRM-GAD7' ? 'selected' : '' }}>FRM-GAD7</option>
                </select>

                <select name="status" class="px-3 py-2 bg-surface-container-low border border-outline rounded-md font-body text-body-sm text-on-surface outline-none focus:border-secondary">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ $statusFilter === 'draft' ? 'selected' : '' }}>Draf</option>
                    <option value="diproses" {{ $statusFilter === 'diproses' ? 'selected' : '' }}>Diproses (Menunggu / Ditinjau)</option>
                    <option value="menunggu_peninjauan" {{ $statusFilter === 'menunggu_peninjauan' ? 'selected' : '' }}>Menunggu Peninjauan</option>
                    <option value="sedang_ditinjau" {{ $statusFilter === 'sedang_ditinjau' ? 'selected' : '' }}>Sedang Ditinjau</option>
                    <option value="perlu_klarifikasi" {{ $statusFilter === 'perlu_klarifikasi' ? 'selected' : '' }}>Perlu Klarifikasi</option>
                    <option value="klarifikasi_dijawab" {{ $statusFilter === 'klarifikasi_dijawab' ? 'selected' : '' }}>Klarifikasi Dijawab</option>
                    <option value="sudah_ditinjau" {{ $statusFilter === 'sudah_ditinjau' ? 'selected' : '' }}>Sudah Ditinjau</option>
                </select>

                <button type="submit" class="px-4 py-2 rounded-md bg-primary text-on-primary font-label text-label-sm font-semibold hover:bg-primary/90 transition">
                    Terapkan
                </button>
                @if($search !== '' || $formFilter !== '' || $statusFilter !== '')
                    <a href="{{ route('history.index') }}" class="px-3 py-2 rounded-md border border-outline text-text-muted hover:text-primary font-label text-label-sm transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- History List --}}
        <section class="bg-surface rounded-lg border border-outline-variant card-subtle overflow-hidden">
            <div class="p-5 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-headline text-title-lg text-primary font-bold">Daftar Riwayat Pengisian ({{ count($items) }} Catatan)</h2>
                <span class="font-body text-body-sm text-text-muted">Data langsung dari REST API Telehealth</span>
            </div>

            @if(count($items) > 0)
                <div class="divide-y divide-outline-variant/70">
                    @foreach($items as $item)
                        @php
                            $aid = AssessmentHelper::toText($item['id'] ?? null);
                            $fid = AssessmentHelper::toText($item['form_id'] ?? $item['form']['id'] ?? $item['formulir']['id'] ?? null);
                            $title = AssessmentHelper::toText(
                                $item['judul'] ?? $item['ringkasan_judul'] ?? $item['form_judul'] ?? $item['form']['judul'] ?? null,
                                $fid === 'FRM-GAD7' ? 'Kuesioner Kecemasan (GAD-7)' : 'Formulir Keluhan Pasien Pra-Konsultasi'
                            );
                            $sub = AssessmentHelper::normalizeStatus($item['status_pengiriman'] ?? '');
                            $rev = AssessmentHelper::normalizeStatus($item['status_peninjauan'] ?? '');
                            $isDraft = $sub['kode'] === 'draft';
                            $kelengkapan = $item['kelengkapan'] ?? ($item['hasil']['kelengkapan'] ?? null);
                            $kelengkapanPersen = is_array($kelengkapan) ? ($kelengkapan['persentase'] ?? $kelengkapan['persen'] ?? null) : null;
                            $kelengkapanLabel = is_array($kelengkapan)
                                ? AssessmentHelper::toText($kelengkapan['label'] ?? $kelengkapan['status'] ?? null)
                                : AssessmentHelper::toText($kelengkapan ?? $item['status_kelengkapan'] ?? null);
                            $waktu = AssessmentHelper::formatDateTime($item['submitted_at'] ?? $item['dikirim_pada'] ?? $item['updated_at'] ?? $item['created_at'] ?? $item['dibuat_pada'] ?? null);
                            $scoreInfo = AssessmentHelper::extractScore($item);
                            $skor = $scoreInfo['total'];
                            $kategori = $scoreInfo['kategori'];
                            $pesanKlarifikasi = AssessmentHelper::toText($item['pesan_status'] ?? $item['pesan'] ?? null);
                            $hasFollowUp = ! empty($item['tindak_lanjut']) || ! empty($item['ada_tindak_lanjut']);
                        @endphp

                        <article class="p-5 lg:p-6 {{ $isDraft ? 'bg-surface-container-low/50' : 'hover:bg-surface-container-low/40' }} transition flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="space-y-2 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-code text-[12px] text-primary font-bold bg-soft-teal/70 px-2 py-0.5 rounded border border-secondary/20">
                                        {{ $aid }}
                                    </span>
                                    @if($fid !== '')
                                        <span class="font-code text-[12px] text-text-muted">{{ $fid }}</span>
                                    @endif
                                    <span class="text-text-muted">·</span>
                                    <span class="font-body text-body-sm text-text-muted">{{ $waktu }}</span>
                                </div>

                                <h3 class="font-headline text-title-lg text-primary font-bold">{{ $title }}</h3>

                                {{-- Status Pengiriman & Peninjauan Terpisah --}}
                                <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                    <x-status-badge :status="$sub" prefix="Pengiriman" />
                                    <x-status-badge :status="$rev" prefix="Peninjauan" />

                                    @if($kelengkapanPersen !== null)
                                        <span class="font-label text-[11px] {{ (int) $kelengkapanPersen >= 100 ? 'text-success' : 'text-warning' }} font-semibold">
                                            Kelengkapan: {{ $kelengkapanPersen }}%
                                        </span>
                                    @elseif($kelengkapanLabel)
                                        <span class="font-label text-[11px] text-text-muted font-semibold">{{ $kelengkapanLabel }}</span>
                                    @endif

                                    @if($skor !== null)
                                        <span class="px-2 py-0.5 rounded bg-soft-teal text-on-soft-teal font-code text-[11px] font-bold">
                                            Skor {{ $skor }}@if($kategori) · {{ $kategori }}@endif
                                        </span>
                                    @endif
                                </div>

                                @if($rev['kode'] === 'perlu_klarifikasi' && $pesanKlarifikasi)
                                    <p class="font-body text-body-sm text-warning font-medium pt-0.5">{{ $pesanKlarifikasi }}</p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                @if($isDraft)
                                    <a href="{{ route('assessments.edit', ['id' => $aid]) }}"
                                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary text-on-primary rounded-md font-label text-label-sm font-semibold hover:bg-primary/90 transition">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                        <span>Lanjutkan Draf</span>
                                    </a>

                                    <form method="POST" action="{{ route('assessments.destroy', ['id' => $aid]) }}"
                                          onsubmit="return confirm('Hapus draf {{ $aid }}? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 border border-error/40 text-error hover:bg-error-container rounded-md font-label text-label-sm font-semibold transition">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                @else
                                    @if($rev['kode'] === 'perlu_klarifikasi')
                                        <a href="{{ route('assessments.clarification', ['id' => $aid]) }}"
                                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-warning text-on-warning rounded-md font-label text-label-sm font-semibold hover:bg-warning/90 transition">
                                            <span class="material-symbols-outlined text-[16px]">reply</span>
                                            <span>Jawab Klarifikasi</span>
                                        </a>
                                    @endif

                                    @if($rev['kode'] === 'sudah_ditinjau' || $hasFollowUp)
                                        <a href="{{ route('assessments.follow-up', ['id' => $aid]) }}"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-secondary text-on-secondary rounded-md font-label text-label-sm font-semibold hover:bg-secondary/90 transition">
                                            <span class="material-symbols-outlined text-[16px]">medical_services</span>
                                            <span>Tindak Lanjut</span>
                                        </a>
                                    @endif

                                    <a href="{{ route('assessments.results', ['id' => $aid]) }}"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 border border-outline bg-surface text-primary hover:bg-surface-container rounded-md font-label text-label-sm font-semibold transition">
                                        <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                                        <span>Hasil</span>
                                    </a>

                                    <a href="{{ route('assessments.status', ['id' => $aid]) }}"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 border border-outline bg-surface text-text-muted hover:text-primary hover:bg-surface-container rounded-md font-label text-label-sm font-semibold transition">
                                        <span class="material-symbols-outlined text-[16px]">timeline</span>
                                        <span>Status</span>
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="p-6">
                    <x-empty-state
                        icon="history"
                        title="Tidak Ada Catatan Riwayat"
                        description="Belum ditemukan laporan self-assessment yang sesuai dengan filter dan NIM Anda."
                        actionLabel="Mulai Formulir Keluhan"
                        :actionHref="route('forms.instructions', ['formId' => 'FRM-KELUHAN'])"
                    />
                </div>
            @endif
        </section>
    @endif
@endsection
