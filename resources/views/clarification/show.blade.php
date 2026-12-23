@extends('layouts.app')

@section('title', 'Tanggapan Klarifikasi — MedikaKu')
@section('mobile_subtitle', 'Klarifikasi')
@section('main_container_class', 'p-4 lg:p-8 max-w-3xl mx-auto space-y-6')

@section('header_left')
    <a href="{{ route('assessments.status', ['id' => $assessmentId]) }}" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Status">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Tanggapan Klarifikasi Petugas</h1>
        <span class="font-code text-[12px] text-text-muted">ID Assessment: {{ $assessmentId }}</span>
    </div>
@endsection

@section('content')
    @php
        use App\Support\AssessmentHelper;

        $src = $statusData ?? $detail ?? [];
        $revStatus = AssessmentHelper::normalizeStatus($src['status_peninjauan'] ?? '');
        $apiFieldErrors = is_array(session('api_errors')) ? session('api_errors') : [];
    @endphp

    @if($apiError)
        <x-api-error-banner :error="$apiError" />
    @endif

    @if($statusData || $detail)
        {{-- Context Assessment Card --}}
        <section class="bg-surface rounded-lg border border-outline-variant p-5 card-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="font-label text-label-sm text-text-muted block">Rujukan Assessment:</span>
                <h2 class="font-headline text-title-lg text-primary font-bold">
                    {{ $src['judul'] ?? $src['form_judul'] ?? 'Laporan Self-Assessment' }}
                </h2>
                <span class="font-code text-[12px] text-text-muted">ID: {{ $assessmentId }}</span>
            </div>
            <x-status-badge :status="$revStatus" size="md" />
        </section>

        {{-- Pending Clarifications (Interactive Reply Forms) --}}
        @if(count($pendingClarifications) > 0)
            @foreach($pendingClarifications as $clr)
                @php
                    $cid = AssessmentHelper::toText($clr['id'] ?? $clr['cid'] ?? $clr['clarification_id'] ?? null);
                    $pertanyaan = AssessmentHelper::toText($clr['pertanyaan'] ?? $clr['question'] ?? $clr['pesan'] ?? null);
                    $peninjau = AssessmentHelper::toText($clr['peninjau'] ?? $clr['petugas'] ?? $clr['diminta_oleh'] ?? null, 'Tenaga Kesehatan Peninjau');
                    $waktu = AssessmentHelper::formatDateTime($clr['created_at'] ?? $clr['diminta_pada'] ?? null);
                    $qRef = AssessmentHelper::toText($clr['question_id'] ?? $clr['field'] ?? null);
                @endphp

                <section class="bg-surface rounded-lg border-2 border-warning/45 p-6 card-subtle space-y-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-11 h-11 rounded-full bg-warning-container text-warning flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">contact_support</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="font-headline text-title-lg text-warning font-bold">Permintaan Klarifikasi ({{ $cid }})</h3>
                                <span class="font-code text-[11px] text-text-muted">{{ $waktu }}</span>
                            </div>
                            <p class="font-label text-label-sm text-text-muted mt-0.5">
                                Diminta oleh: <strong class="text-on-surface">{{ $peninjau }}</strong>
                                @if($qRef !== '')
                                    · Kolom terkait: <span class="font-code text-primary">{{ $qRef }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="p-4 bg-warning-container/25 rounded-lg border border-warning/30 font-body text-body-md text-on-surface leading-relaxed">
                        {{ $pertanyaan }}
                    </div>

                    <form method="POST" action="{{ route('assessments.clarification.reply', ['id' => $assessmentId, 'cid' => $cid]) }}" x-data="{ sending: false }" @submit="sending = true" class="space-y-4">
                        @csrf
                        <div class="space-y-1.5">
                            <label for="jawaban_{{ $cid }}" class="font-label text-label-md text-on-surface font-semibold block">
                                Tanggapan Anda Sebagai Pasien <span class="text-error">*</span>
                            </label>
                            <textarea
                                id="jawaban_{{ $cid }}"
                                name="jawaban"
                                rows="4"
                                required
                                placeholder="Tuliskan jawaban klarifikasi secara jelas dan sesuai kondisi Anda saat ini..."
                                class="w-full p-3.5 bg-surface border border-outline rounded-lg font-body text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none"
                            >{{ old('jawaban') }}</textarea>
                            @if(isset($apiFieldErrors['jawaban']))
                                <p class="font-body text-body-sm text-error font-medium">
                                    {{ is_array($apiFieldErrors['jawaban']) ? implode(', ', $apiFieldErrors['jawaban']) : $apiFieldErrors['jawaban'] }}
                                </p>
                            @endif
                        </div>

                        <div class="pt-2 border-t border-outline-variant flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                            <a href="{{ route('assessments.status', ['id' => $assessmentId]) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-md border border-outline text-text-muted hover:bg-surface-container font-label text-label-md transition">
                                Kembali ke Status
                            </a>
                            <button type="submit" :disabled="sending" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-md bg-primary text-on-primary hover:bg-primary/90 font-label text-label-md font-semibold transition disabled:opacity-60">
                                <span x-text="sending ? 'Mengirim Tanggapan...' : 'Kirim Tanggapan Klarifikasi'"></span>
                                <span class="material-symbols-outlined text-[18px]" x-show="!sending">send</span>
                            </button>
                        </div>
                    </form>
                </section>
            @endforeach
        @elseif(count($clarifications) === 0)
            <x-empty-state
                icon="mark_chat_read"
                title="Tidak Ada Permintaan Klarifikasi"
                description="Saat ini tidak ada pertanyaan klarifikasi dari petugas untuk laporan ini. Permintaan klarifikasi hanya muncul apabila petugas memintanya melalui dashboard peninjauan."
                actionLabel="Lihat Status & Timeline"
                :actionHref="route('assessments.status', ['id' => $assessmentId])"
            />
        @endif

        {{-- Previously Answered Clarifications --}}
        @php
            $answeredClarifications = array_values(array_filter($clarifications, static function ($c) {
                return is_array($c) && AssessmentHelper::toText($c['jawaban'] ?? $c['jawaban_pasien'] ?? null) !== '';
            }));
        @endphp
        @if(count($answeredClarifications) > 0)
            <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-4">
                <h3 class="font-headline text-title-lg text-primary font-bold">Riwayat Klarifikasi yang Sudah Dijawab</h3>
                <div class="space-y-4">
                    @foreach($answeredClarifications as $ans)
                        <div class="p-4 rounded-lg border border-success/30 bg-success-container/20 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-code text-[12px] text-primary font-bold">{{ AssessmentHelper::toText($ans['id'] ?? null, 'Klarifikasi') }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-success-container text-success font-label text-[11px] font-bold">Sudah Dijawab</span>
                            </div>
                            <p class="font-body text-body-sm text-text-muted"><strong>Pertanyaan petugas:</strong> {{ AssessmentHelper::toText($ans['pertanyaan'] ?? $ans['question'] ?? null) }}</p>
                            <div class="p-3 bg-surface rounded-md border border-outline-variant font-body text-body-sm text-on-surface">
                                <strong class="text-secondary block text-[12px] mb-0.5">Jawaban Anda:</strong>
                                {{ AssessmentHelper::toText($ans['jawaban'] ?? $ans['jawaban_pasien'] ?? null) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endif
@endsection
