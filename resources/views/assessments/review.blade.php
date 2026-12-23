@extends('layouts.app')

@section('title', 'Peninjauan Jawaban Sebelum Pengiriman — MedikaKu')
@section('mobile_subtitle', 'Periksa Jawaban')
@section('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6')

@section('header_left')
    <a href="{{ route('assessments.edit', ['id' => $assessmentId]) }}" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Formulir">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Peninjauan Jawaban Sebelum Pengiriman</h1>
        <span class="font-code text-[12px] text-text-muted">{{ $formId ?? '' }} · ID: {{ $assessmentId }}</span>
    </div>
@endsection

@section('content')
    @php
        use App\Support\AssessmentHelper;

        $isValid = (bool) ($validation['valid'] ?? false);
        $validationErrors = is_array($validation['errors'] ?? null) ? $validation['errors'] : [];
        $kelengkapan = is_array($validation['kelengkapan'] ?? null) ? $validation['kelengkapan'] : [];
        $persen = $kelengkapan['persentase'] ?? $kelengkapan['persen'] ?? ($isValid ? 100 : 0);
        $terisi = $kelengkapan['terisi'] ?? $kelengkapan['wajib_terisi'] ?? null;
        $totalWajib = $kelengkapan['total'] ?? $kelengkapan['total_wajib'] ?? null;

        // Filter section & map visible step indices so "Ubah Jawaban" lands on exact step
        $visibleSections = [];
        $questionStepMap = [];
        $stepCounter = 0;
        foreach ($sections as $sec) {
            if (! AssessmentHelper::evaluateShowIf($sec['show_if'] ?? null, $answers)) {
                continue;
            }
            $visQuestions = [];
            foreach ($sec['questions'] as $q) {
                if (AssessmentHelper::evaluateShowIf($q['show_if'] ?? null, $answers)) {
                    $visQuestions[] = $q;
                    $questionStepMap[$q['id']] = $stepCounter;
                }
            }
            if (count($visQuestions) > 0) {
                $visibleSections[] = array_merge($sec, ['visible_questions' => $visQuestions, 'step_index' => $stepCounter]);
                $stepCounter++;
            }
        }
    @endphp

    @if($apiError)
        <x-api-error-banner :error="$apiError" />
    @endif

    @if($form)
        <div x-data="{ confirmOpen: false, submitting: false }" class="space-y-6">
            {{-- Completion & Validation Summary Card --}}
            <section class="bg-surface rounded-lg border {{ $isValid ? 'border-success/40' : 'border-warning/50' }} p-6 card-subtle space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <span class="font-label text-label-sm {{ $isValid ? 'text-secondary' : 'text-warning' }} font-semibold uppercase tracking-wider block">
                            Status Validasi Resmi API
                        </span>
                        <h2 class="font-headline text-headline-sm text-primary font-bold mt-0.5">
                            {{ $isValid ? 'Semua Pertanyaan Wajib Telah Terisi' : 'Masih Ada Bagian yang Perlu Dilengkapi' }}
                        </h2>
                        <p class="font-body text-body-sm text-text-muted mt-1">
                            @if($terisi !== null && $totalWajib !== null)
                                {{ $terisi }} dari {{ $totalWajib }} pertanyaan wajib terisi.
                            @else
                                Periksa kembali seluruh ringkasan jawaban di bawah sebelum mengirim ke tenaga kesehatan.
                            @endif
                        </p>
                    </div>

                    <div class="flex items-center gap-3.5 shrink-0">
                        <div class="text-right">
                            <span class="font-headline text-headline-md {{ $isValid ? 'text-success' : 'text-warning' }} font-bold block tabular-nums">{{ $persen }}%</span>
                            <span class="font-label text-label-sm text-text-muted">Kelengkapan</span>
                        </div>
                        <div class="w-12 h-12 rounded-full {{ $isValid ? 'bg-success-container text-success' : 'bg-warning-container text-warning' }} flex items-center justify-center">
                            <span class="material-symbols-outlined text-[26px]">{{ $isValid ? 'task_alt' : 'pending_actions' }}</span>
                        </div>
                    </div>
                </div>

                @if(count($validationErrors) > 0)
                    <div class="p-4 rounded-md bg-warning-container/40 border border-warning/40 space-y-2">
                        <h3 class="font-label text-label-md text-warning font-bold">Masih ada yang perlu dilengkapi:</h3>
                        <ul class="space-y-1.5 font-body text-body-sm">
                            @foreach($validationErrors as $fieldId => $errMsg)
                                @php
                                    $targetStep = $questionStepMap[$fieldId] ?? 0;
                                    $msgText = is_array($errMsg) ? implode(', ', $errMsg) : (string) $errMsg;
                                @endphp
                                <li class="flex items-center justify-between gap-2">
                                    <span class="text-on-warning-container">• {{ $msgText }}</span>
                                    <a href="{{ route('assessments.edit', ['id' => $assessmentId, 'step' => $targetStep]) }}"
                                       class="font-label text-label-sm text-secondary hover:underline font-semibold shrink-0">
                                        Lengkapi →
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>

            {{-- Medical Disclaimer --}}
            <x-medical-disclaimer />

            {{-- Grouped Sections Review --}}
            @foreach($visibleSections as $sec)
                <section class="bg-surface rounded-lg border border-outline-variant p-5 lg:p-6 card-subtle">
                    <div class="flex items-center justify-between border-b border-outline-variant pb-3 mb-4 gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-soft-teal text-on-soft-teal font-bold text-label-sm flex items-center justify-center shrink-0">
                                {{ $sec['kode'] }}
                            </span>
                            <h3 class="font-headline text-title-lg text-primary font-bold">{{ $sec['judul'] }}</h3>
                        </div>
                        <a href="{{ route('assessments.edit', ['id' => $assessmentId, 'step' => $sec['step_index']]) }}"
                           class="inline-flex items-center gap-1 text-secondary hover:underline font-label text-label-sm font-semibold shrink-0">
                            <span class="material-symbols-outlined text-[15px]">edit</span>
                            <span>Ubah Jawaban</span>
                        </a>
                    </div>

                    <div class="divide-y divide-outline-variant/60 font-body text-body-sm">
                        @foreach($sec['visible_questions'] as $q)
                            @php
                                $qid = $q['id'];
                                $rawVal = $answers[$qid] ?? null;
                                $formatted = AssessmentHelper::formatAnswerDisplay($q, $rawVal);
                                $hasErr = array_key_exists($qid, $validationErrors);
                            @endphp
                            <div class="py-3 flex flex-col sm:flex-row sm:items-start justify-between gap-2 {{ $hasErr ? 'bg-error-container/25 -mx-2 px-2 rounded' : '' }}">
                                <div class="sm:max-w-[50%]">
                                    <span class="text-text-muted">{{ $q['label'] ?? $q['pertanyaan'] ?? $qid }}</span>
                                    @if($hasErr)
                                        <span class="block text-[12px] text-error font-medium mt-0.5">
                                            {{ is_array($validationErrors[$qid]) ? implode(', ', $validationErrors[$qid]) : $validationErrors[$qid] }}
                                        </span>
                                    @endif
                                </div>

                                <div class="sm:text-right sm:max-w-[48%]">
                                    @if($formatted['state'] === 'empty')
                                        {{-- Bedakan jelas antara "Belum diisi" dan jawaban "Tidak" --}}
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-surface-container text-text-muted italic text-[12px]">
                                            Belum diisi
                                        </span>
                                    @elseif($formatted['state'] === 'no')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded bg-surface-container-low border border-outline text-on-surface font-semibold">
                                            {{ $formatted['text'] }}
                                        </span>
                                    @elseif(count($formatted['items']) > 0)
                                        <div class="flex flex-wrap sm:justify-end gap-1.5">
                                            @foreach($formatted['items'] as $chip)
                                                <span class="px-2.5 py-0.5 rounded bg-soft-teal/60 text-on-soft-teal font-semibold text-[12px]">{{ $chip }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="font-semibold text-on-surface whitespace-pre-line">{{ $formatted['text'] }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            {{-- Footer Actions --}}
            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2 pb-10">
                <a href="{{ route('assessments.edit', ['id' => $assessmentId]) }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md border border-outline bg-surface text-on-surface hover:bg-surface-container font-label text-label-md font-semibold transition">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Kembali ke Formulir</span>
                </a>

                <button type="button"
                        @click="confirmOpen = true"
                        {{ $isValid ? '' : 'disabled' }}
                        class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-md font-label text-label-md font-semibold transition {{ $isValid ? 'bg-primary text-on-primary hover:bg-primary/90 cursor-pointer' : 'bg-surface-container-high text-text-muted cursor-not-allowed' }}">
                    <span>Kirim Formulir ke Tenaga Kesehatan</span>
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </div>

            {{-- Confirmation Modal --}}
            <div x-show="confirmOpen" x-cloak x-transition.opacity
                 class="fixed inset-0 bg-on-surface/50 z-50 flex items-center justify-center p-4"
                 @keydown.escape.window="confirmOpen = false">
                <div @click.outside="confirmOpen = false" class="bg-surface rounded-lg border border-outline-variant card-elevated max-w-lg w-full overflow-hidden">
                    <header class="p-6 border-b border-outline-variant flex items-start gap-3.5">
                        <div class="w-11 h-11 rounded-full bg-info-container text-info flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">send</span>
                        </div>
                        <div class="flex-1">
                            <h2 class="font-headline text-headline-sm text-primary font-bold">Kirimkan Formulir Assessment?</h2>
                            <p class="font-body text-body-sm text-text-muted mt-1">
                                Laporan <span class="font-code font-semibold text-primary">{{ $assessmentId }}</span> akan dikirim ke server API Telehealth.
                            </p>
                        </div>
                    </header>

                    <div class="p-6 space-y-4">
                        <p class="font-body text-body-sm text-on-surface leading-relaxed">
                            Setelah dikirim, jawaban Anda <strong>tidak dapat diubah kembali</strong> dan status peninjauan akan beralih menjadi <em>Menunggu Peninjauan</em>.
                        </p>
                        <x-medical-disclaimer variant="warning" title="Peringatan Medis" message="Hasil self-assessment bukan diagnosis. Hasil ini merupakan informasi awal untuk membantu proses peninjauan dan konsultasi dokter." />
                    </div>

                    <footer class="p-4 bg-surface-container-low border-t border-outline-variant flex items-center justify-end gap-3">
                        <button type="button" @click="confirmOpen = false" class="px-4 py-2 text-text-muted hover:bg-surface-container font-label text-label-md rounded-md transition">
                            Periksa Kembali
                        </button>
                        <form method="POST" action="{{ route('assessments.submit', ['id' => $assessmentId]) }}" @submit="submitting = true">
                            @csrf
                            <button type="submit" :disabled="submitting" class="inline-flex items-center gap-1.5 px-6 py-2.5 bg-primary text-on-primary font-label text-label-md rounded-md hover:bg-primary/90 transition font-semibold disabled:opacity-60">
                                <span x-text="submitting ? 'Mengirim...' : 'Ya, Kirim Sekarang'"></span>
                                <span class="material-symbols-outlined text-[18px]" x-show="!submitting">check</span>
                            </button>
                        </form>
                    </footer>
                </div>
            </div>
        </div>
    @endif
@endsection

