@extends('layouts.app')

@section('title', 'Kuesioner Kecemasan (GAD-7) — MedikaKu')
@section('mobile_subtitle', 'GAD-7 (Bonus)')
@section('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6')

@section('header_left')
    <a href="{{ route('dashboard') }}" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Beranda">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Kuesioner Skrining Kecemasan (GAD-7)</h1>
        <span class="font-code text-[12px] text-text-muted">Kode: FRM-GAD7 · Fitur Tambahan (Bonus Assessment)</span>
    </div>
@endsection

@section('content')
    @if($apiError)
        <x-api-error-banner :error="$apiError" />
    @endif

    @if($form && count($sections) > 0)
        @php
            $apiFieldErrors = is_array(session('api_errors')) ? session('api_errors') : [];
            $persetujuan = $form['persetujuan'] ?? null;
            $teksPersetujuan = is_array($persetujuan)
                ? (string) ($persetujuan['teks'] ?? $persetujuan['label'] ?? '')
                : (string) ($persetujuan ?? '');
        @endphp

        {{-- Calm Header Banner --}}
        <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="font-code text-[12px] bg-soft-teal text-on-soft-teal font-bold px-3 py-1 rounded-full border border-secondary/20">
                    {{ $form['id'] ?? 'FRM-GAD7' }} · Generalized Anxiety Disorder (GAD-7)
                </span>
                <span class="font-label text-label-sm text-text-muted">Estimasi: {{ $form['estimasi_waktu'] ?? '3–5 Menit' }}</span>
            </div>

            <h2 class="font-headline text-headline-sm text-primary font-bold">
                {{ $form['judul'] ?? 'Kenali Gejala dan Kesejahteraan Emosional Anda' }}
            </h2>
            <p class="font-body text-body-md text-on-surface/85 leading-relaxed">
                {{ $form['deskripsi'] ?? 'Kuesioner ini memantau seberapa sering Anda terganggu oleh gejala kecemasan dalam 2 minggu terakhir. Jawablah sesuai pengalaman pribadi Anda.' }}
            </p>

            <x-medical-disclaimer
                variant="warning"
                title="Keterbatasan Hasil (Bukan Diagnosis)"
                message="Skor dan kategori GAD-7 dihitung langsung oleh server REST API Telehealth, bukan di browser. Hasil self-assessment bukan diagnosis klinis gangguan kecemasan."
            />
        </section>

        {{-- Dynamic GAD-7 Questions Form --}}
        <form method="POST"
              action="{{ route('gad7.submit') }}"
              x-data="gad7Form({
                  sections: @js($sections),
                  oldAnswers: @js(old('answers', [])),
                  initialErrors: @js($apiFieldErrors),
                  initialAgreed: @js((bool) old('persetujuan', false)),
                  validateUrl: @js(route('proxy.forms.validate', ['formId' => 'FRM-GAD7'])),
                  csrfToken: @js(csrf_token()),
              })"
              @submit="submitting = true"
              class="space-y-6">
            @csrf

            {{-- Progress Bar (kelengkapan jawaban saja, tanpa menghitung skor klinis di frontend) --}}
            <section class="bg-surface rounded-lg border border-outline-variant p-4 lg:p-5 card-subtle space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="font-label text-label-sm text-primary font-semibold">
                        Progres Pengisian: <span class="font-code text-secondary" x-text="`${answeredRequiredCount} / ${visibleRequiredCount}`"></span> pertanyaan wajib terjawab
                    </span>
                    <button type="button" @click="validateWithApi()" :disabled="validating"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-outline text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition disabled:opacity-50">
                        <span class="material-symbols-outlined text-[16px]">fact_check</span>
                        <span x-text="validating ? 'Memvalidasi...' : 'Validasi via API'"></span>
                    </button>
                </div>
                <div class="w-full bg-surface-container rounded-full h-1.5 overflow-hidden">
                    <div class="bg-secondary h-1.5 rounded-full transition-all duration-300" :style="`width: ${progressPercent}%`"></div>
                </div>
                <template x-if="validationStatus">
                    <p class="font-body text-body-sm font-medium flex items-center gap-1.5"
                       :class="validationStatus.ok ? 'text-success' : 'text-warning'">
                        <span class="material-symbols-outlined text-[16px]" x-text="validationStatus.ok ? 'check_circle' : 'warning'"></span>
                        <span x-text="validationStatus.message"></span>
                    </p>
                </template>
            </section>

            <section class="bg-surface rounded-lg border border-outline-variant p-5 lg:p-6 card-subtle space-y-6">
                @foreach($sections as $secIdx => $sec)
                    <div x-show="isSectionVisible(sections[{{ $secIdx }}])" class="space-y-6">
                        @if(count($sections) > 1)
                            <div class="border-b border-outline-variant pb-3">
                                <h3 class="font-headline text-title-lg text-primary font-bold">{{ $sec['judul'] }}</h3>
                                @if(!empty($sec['deskripsi']))
                                    <p class="font-body text-body-sm text-text-muted mt-0.5">{{ $sec['deskripsi'] }}</p>
                                @endif
                            </div>
                        @endif

                        <div class="space-y-6">
                            @foreach($sec['questions'] as $idx => $q)
                                @php
                                    $qid = (string) ($q['id'] ?? 'q_' . $idx);
                                    $required = (bool) ($q['required'] ?? $q['wajib'] ?? false);
                                    $options = \App\Support\AssessmentHelper::extractOptions($q);
                                    $oldVal = old("answers.{$qid}");
                                    $fieldErr = $apiFieldErrors[$qid] ?? null;
                                @endphp
                                <div x-show="isQuestionVisible(sections[{{ $secIdx }}].questions[{{ $idx }}])"
                                     class="space-y-3 pb-6 border-b border-outline-variant/60 last:border-b-0 last:pb-0">
                                    <label class="font-label text-label-md text-on-surface font-semibold block leading-relaxed">
                                        {{ $idx + 1 }}. {{ $q['label'] ?? $q['pertanyaan'] ?? $qid }}
                                        @if($required)
                                            <span class="text-error">*</span>
                                        @else
                                            <span class="font-normal text-text-muted text-[12px]">(Opsional)</span>
                                        @endif
                                    </label>

                                    @if(count($options) > 0)
                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                                            @foreach($options as $opt)
                                                @php
                                                    $optVal = is_array($opt) ? ($opt['value'] ?? $opt['kode'] ?? $opt['id'] ?? '') : $opt;
                                                    $optLabel = is_array($opt) ? ($opt['label'] ?? $opt['teks'] ?? (string) $optVal) : (string) $opt;
                                                    $isChecked = $oldVal !== null && (string) $oldVal === (string) $optVal;
                                                @endphp
                                                <label class="flex items-center gap-2.5 p-3 border rounded-md cursor-pointer transition hover:bg-surface-container-low has-[:checked]:border-2 has-[:checked]:border-secondary has-[:checked]:bg-soft-teal/30 border-outline-variant">
                                                    <input type="radio"
                                                           name="answers[{{ $qid }}]"
                                                           value="{{ $optVal }}"
                                                           x-model="answers['{{ $qid }}']"
                                                           @change="clearError('{{ $qid }}')"
                                                           {{ $isChecked ? 'checked' : '' }}
                                                           class="w-4 h-4 text-secondary focus:ring-secondary border-outline shrink-0">
                                                    <span class="font-body text-body-sm text-on-surface">{{ $optLabel }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    @else
                                        <input type="text"
                                               name="answers[{{ $qid }}]"
                                               value="{{ $oldVal }}"
                                               x-model="answers['{{ $qid }}']"
                                               @input="clearError('{{ $qid }}')"
                                               class="w-full px-3.5 py-2.5 bg-surface border border-outline rounded-md font-body text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none">
                                    @endif

                                    <p x-show="errors['{{ $qid }}']" x-cloak class="flex items-center gap-1.5 font-body text-body-sm text-error font-medium" role="alert">
                                        <span class="material-symbols-outlined text-[16px]">error</span>
                                        <span x-text="errors['{{ $qid }}']"></span>
                                    </p>
                                    @if($fieldErr)
                                        <noscript>
                                            <p class="flex items-center gap-1.5 font-body text-body-sm text-error font-medium">
                                                <span class="material-symbols-outlined text-[16px]">error</span>
                                                <span>{{ is_array($fieldErr) ? implode(', ', $fieldErr) : $fieldErr }}</span>
                                            </p>
                                        </noscript>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                {{-- Consent Checkbox --}}
                <div class="pt-4 border-t border-outline-variant">
                    <label class="flex items-start gap-3 p-4 rounded-md border-2 transition cursor-pointer"
                           :class="agreed ? 'border-secondary bg-soft-teal/25' : 'border-outline-variant bg-surface hover:bg-surface-container-low'">
                        <input type="checkbox" name="persetujuan" value="1" x-model="agreed" class="w-4 h-4 rounded text-secondary focus:ring-secondary border-outline mt-0.5">
                        <div class="flex-1">
                            <span class="font-label text-label-md text-primary font-semibold block leading-snug">
                                {{ $teksPersetujuan !== '' ? $teksPersetujuan : 'Saya menyetujui pengiriman jawaban kuesioner GAD-7 ini untuk persiapan konsultasi dan memahami bahwa hasilnya bukan diagnosis medis.' }}
                                <span class="text-error">*</span>
                            </span>
                            <span class="font-body text-[12px] text-text-muted block mt-1">
                                Centang persetujuan terlebih dahulu untuk mengaktifkan tombol Simpan Draf atau Kirim Jawaban.
                            </span>
                        </div>
                    </label>
                    @error('persetujuan')
                        <p class="font-body text-body-sm text-error mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- Action Buttons --}}
            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2 pb-10">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-md border border-outline text-text-muted hover:bg-surface-container font-label text-label-md transition">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Kembali ke Beranda</span>
                </a>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <button type="submit" name="mode" value="draft" :disabled="!agreed || submitting"
                            class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-md border border-outline bg-surface text-primary hover:bg-surface-container font-label text-label-md font-semibold transition disabled:opacity-50">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Simpan Sebagai Draf</span>
                    </button>

                    <button type="submit" name="mode" value="submit" :disabled="!agreed || submitting"
                            class="inline-flex items-center justify-center gap-2 px-7 py-2.5 rounded-md bg-secondary text-on-secondary hover:bg-secondary/90 font-label text-label-md font-semibold transition disabled:opacity-50">
                        <span x-text="submitting ? 'Mengirim ke API...' : 'Kirim Jawaban GAD-7 ke API'"></span>
                        <span class="material-symbols-outlined text-[18px]" x-show="!submitting">send</span>
                    </button>
                </div>
            </div>
        </form>
    @elseif(!$apiError)
        <x-empty-state icon="psychology" title="Formulir GAD-7 Tidak Tersedia" description="Tidak dapat mengambil definisi kuesioner FRM-GAD7 dari REST API." actionLabel="Kembali ke Beranda" :actionHref="route('dashboard')" />
    @endif
@endsection
