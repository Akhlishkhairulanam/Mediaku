@extends('layouts.app')

@section('title', ($form['judul'] ?? 'Formulir Assessment') . ' — MedikaKu')
@section('mobile_subtitle', $formId ?? 'Formulir')
@section('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6')

@section('header_left')
    <a href="{{ route('history.index') }}" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div class="min-w-0">
        <h1 class="font-headline text-headline-sm text-primary font-bold truncate">{{ $form['judul'] ?? 'Formulir Self-Assessment' }}</h1>
        <span class="font-code text-[12px] text-text-muted">{{ $formId ?? '' }} · ID Draf: {{ $assessmentId }}</span>
    </div>
@endsection

@section('content')
    @if($apiError)
        <x-api-error-banner :error="$apiError" />
    @endif

    @if($form && count($sections) > 0)
        <div
            x-data="dynamicAssessmentForm({
                assessmentId: @js($assessmentId),
                formId: @js($formId),
                sections: @js($sections),
                answers: @js($answers),
                initialStep: @js($initialStep),
                patchUrl: @js(route('proxy.assessments.patch', ['id' => $assessmentId])),
                validateUrl: @js(route('proxy.forms.validate', ['formId' => $formId])),
                reviewUrl: @js(route('assessments.review', ['id' => $assessmentId])),
                csrfToken: @js(csrf_token()),
            })"
            x-cloak
            class="space-y-6"
        >
            {{-- Toast Feedback --}}
            <div x-show="toast" x-transition class="fixed bottom-20 lg:bottom-6 right-4 lg:right-6 z-50 max-w-sm w-full">
                <div class="p-3.5 rounded-lg border card-elevated flex items-start gap-2.5"
                     :class="{
                        'bg-success-container border-success/30 text-on-success-container': toast && toast.type === 'success',
                        'bg-warning-container border-warning/40 text-on-warning-container': toast && toast.type === 'warning',
                        'bg-error-container border-error/40 text-on-error-container': toast && toast.type === 'error',
                     }">
                    <span class="material-symbols-outlined text-[19px] shrink-0 mt-0.5"
                          x-text="toast && toast.type === 'success' ? 'check_circle' : (toast && toast.type === 'warning' ? 'warning' : 'error')"></span>
                    <p class="font-body text-body-sm font-medium flex-1" x-text="toast ? toast.message : ''"></p>
                    <button type="button" @click="toast = null" class="opacity-70 hover:opacity-100">
                        <span class="material-symbols-outlined text-[16px]">close</span>
                    </button>
                </div>
            </div>

            {{-- Active Draft Bar + Stepper --}}
            <section class="bg-surface rounded-lg border border-outline-variant p-4 lg:p-5 space-y-4 card-subtle">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="font-code text-[12px] px-2.5 py-0.5 rounded bg-soft-teal text-on-soft-teal font-bold border border-secondary/20">
                            {{ $assessmentId }}
                        </span>
                        <span class="font-body text-body-sm text-text-muted" x-text="saveStatusText"></span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="font-label text-label-sm text-primary font-semibold">
                            Bagian <span x-text="currentStepIndex + 1"></span> dari <span x-text="visibleSections.length"></span>
                        </span>
                        <button type="button" @click="saveDraft(false)" :disabled="saving"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-outline text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition disabled:opacity-50">
                            <span class="material-symbols-outlined text-[16px]">save</span>
                            <span x-text="saving ? 'Menyimpan...' : 'Simpan Draf'"></span>
                        </button>
                    </div>
                </div>

                {{-- Progress Bar --}}
                <div class="w-full bg-surface-container rounded-full h-1.5 overflow-hidden">
                    <div class="bg-secondary h-1.5 rounded-full transition-all duration-300" :style="`width: ${progressPercent}%`"></div>
                </div>

                {{-- Dynamic Stepper Nodes --}}
                <div class="flex items-center justify-between gap-1 overflow-x-auto pb-1">
                    <template x-for="(sec, idx) in visibleSections" :key="sec.id">
                        <div class="flex items-center flex-1 min-w-fit last:flex-none">
                            <button type="button" @click="goToStep(idx)" class="flex items-center gap-2 group text-left">
                                <span class="w-7 h-7 rounded-full font-bold text-[12px] flex items-center justify-center shrink-0 transition"
                                      :class="idx < currentStepIndex
                                        ? 'bg-success text-on-success'
                                        : (idx === currentStepIndex
                                            ? 'bg-primary text-on-primary'
                                            : 'bg-surface-container text-text-muted border border-outline')">
                                    <template x-if="idx < currentStepIndex">
                                        <span class="material-symbols-outlined text-[15px]">check</span>
                                    </template>
                                    <template x-if="idx >= currentStepIndex">
                                        <span x-text="sec.kode || String.fromCharCode(65 + idx)"></span>
                                    </template>
                                </span>
                                <span class="hidden sm:block">
                                    <span class="font-label text-[11px] block font-semibold"
                                          :class="idx === currentStepIndex ? 'text-primary' : 'text-text-muted'"
                                          x-text="sec.judul"></span>
                                </span>
                            </button>
                            <div x-show="idx < visibleSections.length - 1" class="flex-1 h-0.5 bg-outline-variant mx-2 min-w-[16px]"></div>
                        </div>
                    </template>
                </div>
            </section>

            {{-- Active Section Questions Card --}}
            <template x-if="activeSection">
                <section class="bg-surface rounded-lg border border-outline-variant p-5 lg:p-6 space-y-6 card-subtle">
                    <div class="border-b border-outline-variant pb-4">
                        <span class="font-label text-label-sm text-secondary font-semibold uppercase tracking-wider">
                            Bagian <span x-text="currentStepIndex + 1"></span> dari <span x-text="visibleSections.length"></span>
                        </span>
                        <h2 class="font-headline text-headline-sm text-primary font-bold mt-1" x-text="activeSection.judul"></h2>
                        <p x-show="activeSection.deskripsi" class="font-body text-body-sm text-text-muted mt-1 leading-relaxed" x-text="activeSection.deskripsi"></p>
                    </div>

                    <div class="space-y-6">
                        <template x-for="(q, qIdx) in activeSection.questions" :key="q.id">
                            <div x-show="isQuestionVisible(q)" x-transition class="space-y-2.5 pb-5 border-b border-outline-variant/60 last:border-b-0 last:pb-0">
                                {{-- Question Label --}}
                                <div class="flex flex-wrap items-baseline justify-between gap-2">
                                    <label :for="'q_' + q.id" class="font-label text-label-md text-on-surface font-semibold block leading-snug">
                                        <span x-text="q.label || q.pertanyaan || q.id"></span>
                                        <span x-show="q.required || q.wajib" class="text-error ml-0.5">*</span>
                                        <span x-show="!(q.required || q.wajib)" class="font-normal text-text-muted text-[12px] ml-1">(Opsional)</span>
                                    </label>
                                    <template x-if="questionType(q) === 'number' && (q.min !== undefined || q.max !== undefined)">
                                        <span class="font-code text-[11px] text-text-muted"
                                              x-text="`Rentang: ${q.min ?? '—'} – ${q.max ?? '—'}${q.satuan ? ' ' + q.satuan : ''}`"></span>
                                    </template>
                                </div>

                                <p x-show="q.deskripsi || q.bantuan || q.help" class="font-body text-body-sm text-text-muted" x-text="q.deskripsi || q.bantuan || q.help"></p>

                                {{-- TYPE: TEXT --}}
                                <template x-if="questionType(q) === 'text'">
                                    <input
                                        type="text"
                                        :id="'q_' + q.id"
                                        x-model="answers[q.id]"
                                        @input="clearFieldError(q.id)"
                                        :maxlength="q.max_length || null"
                                        :placeholder="q.placeholder || 'Ketik jawaban Anda...'"
                                        class="w-full px-3.5 py-2.5 bg-surface border rounded-md font-body text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition"
                                        :class="errors[q.id] ? 'border-error bg-error-container/15' : 'border-outline'"
                                    >
                                </template>

                                {{-- TYPE: TEXTAREA --}}
                                <template x-if="questionType(q) === 'textarea'">
                                    <textarea
                                        rows="3"
                                        :id="'q_' + q.id"
                                        x-model="answers[q.id]"
                                        @input="clearFieldError(q.id)"
                                        :maxlength="q.max_length || null"
                                        :placeholder="q.placeholder || 'Tuliskan jawaban Anda secara jelas...'"
                                        class="w-full p-3.5 bg-surface border rounded-md font-body text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition"
                                        :class="errors[q.id] ? 'border-error bg-error-container/15' : 'border-outline'"
                                    ></textarea>
                                </template>

                                {{-- TYPE: NUMBER --}}
                                <template x-if="questionType(q) === 'number'">
                                    <div class="flex items-center gap-2.5 max-w-xs">
                                        <input
                                            type="number"
                                            :id="'q_' + q.id"
                                            x-model="answers[q.id]"
                                            @input="clearFieldError(q.id)"
                                            :min="q.min !== undefined ? q.min : null"
                                            :max="q.max !== undefined ? q.max : null"
                                            :step="q.step || 'any'"
                                            :placeholder="q.placeholder || (q.min !== undefined && q.max !== undefined ? `${q.min}–${q.max}` : '0')"
                                            class="w-full px-3.5 py-2.5 bg-surface border rounded-md font-body text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition"
                                            :class="errors[q.id] ? 'border-error bg-error-container/15' : 'border-outline'"
                                        >
                                        <span x-show="q.satuan || q.unit" class="font-label text-label-md text-text-muted shrink-0" x-text="q.satuan || q.unit"></span>
                                    </div>
                                </template>

                                {{-- TYPE: DATE --}}
                                <template x-if="questionType(q) === 'date'">
                                    <input
                                        type="date"
                                        :id="'q_' + q.id"
                                        x-model="answers[q.id]"
                                        @change="clearFieldError(q.id)"
                                        class="w-full max-w-xs px-3.5 py-2.5 bg-surface border rounded-md font-body text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none transition"
                                        :class="errors[q.id] ? 'border-error bg-error-container/15' : 'border-outline'"
                                    >
                                </template>

                                {{-- TYPE: SINGLE_CHOICE --}}
                                <template x-if="questionType(q) === 'single_choice'">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                        <template x-for="opt in questionOptions(q)" :key="String(optionValue(opt))">
                                            <label
                                                class="flex items-start gap-3 p-3.5 rounded-lg border cursor-pointer transition"
                                                :class="isRadioSelected(q.id, optionValue(opt))
                                                    ? 'border-2 border-secondary bg-soft-teal/30'
                                                    : 'border-outline-variant bg-surface hover:bg-surface-container-low'"
                                            >
                                                <input
                                                    type="radio"
                                                    :name="'radio_' + q.id"
                                                    :value="optionValue(opt)"
                                                    :checked="isRadioSelected(q.id, optionValue(opt))"
                                                    @change="selectRadio(q.id, optionValue(opt))"
                                                    class="w-4 h-4 mt-0.5 text-secondary focus:ring-secondary border-outline shrink-0"
                                                >
                                                <div class="min-w-0">
                                                    <span class="font-label text-label-md block"
                                                          :class="isRadioSelected(q.id, optionValue(opt)) ? 'text-primary font-semibold' : 'text-on-surface'"
                                                          x-text="optionLabel(opt)"></span>
                                                    <span x-show="optionDescription(opt)" class="font-body text-[12px] text-text-muted block mt-0.5" x-text="optionDescription(opt)"></span>
                                                </div>
                                            </label>
                                        </template>
                                    </div>
                                </template>

                                {{-- TYPE: SCALE --}}
                                <template x-if="questionType(q) === 'scale'">
                                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5">
                                        <template x-for="opt in questionOptions(q)" :key="String(optionValue(opt))">
                                            <label
                                                class="flex flex-col items-center justify-center gap-1.5 p-3 rounded-lg border text-center cursor-pointer transition"
                                                :class="isRadioSelected(q.id, optionValue(opt))
                                                    ? 'border-2 border-secondary bg-soft-teal/35 text-primary font-semibold'
                                                    : 'border-outline-variant bg-surface hover:bg-surface-container-low text-on-surface'"
                                            >
                                                <input
                                                    type="radio"
                                                    :name="'scale_' + q.id"
                                                    :value="optionValue(opt)"
                                                    :checked="isRadioSelected(q.id, optionValue(opt))"
                                                    @change="selectRadio(q.id, optionValue(opt))"
                                                    class="w-4 h-4 text-secondary focus:ring-secondary border-outline"
                                                >
                                                <span class="font-body text-body-sm leading-tight" x-text="optionLabel(opt)"></span>
                                            </label>
                                        </template>
                                    </div>
                                </template>

                                {{-- TYPE: MULTI_CHOICE (supports exclusive options) --}}
                                <template x-if="questionType(q) === 'multi_choice'">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                        <template x-for="opt in questionOptions(q)" :key="String(optionValue(opt))">
                                            <label
                                                class="flex items-start gap-2.5 p-3 rounded-md border cursor-pointer transition"
                                                :class="isMultiSelected(q.id, optionValue(opt))
                                                    ? 'border-2 border-secondary bg-soft-teal/30'
                                                    : (isOptionExclusive(opt) ? 'border-outline-variant bg-surface-container-low hover:bg-surface-container' : 'border-outline-variant bg-surface hover:bg-surface-container-low')"
                                            >
                                                <input
                                                    type="checkbox"
                                                    :checked="isMultiSelected(q.id, optionValue(opt))"
                                                    @change="toggleMultiChoice(q, opt)"
                                                    class="w-4 h-4 mt-0.5 rounded text-secondary focus:ring-secondary border-outline shrink-0"
                                                >
                                                <div class="min-w-0">
                                                    <span class="font-body text-body-sm block"
                                                          :class="isMultiSelected(q.id, optionValue(opt)) ? 'text-primary font-semibold' : 'text-on-surface'"
                                                          x-text="optionLabel(opt)"></span>
                                                    <span x-show="isOptionExclusive(opt)" class="font-body text-[11px] text-text-muted block">Opsi eksklusif (melepas pilihan lain)</span>
                                                </div>
                                            </label>
                                        </template>
                                    </div>
                                </template>

                                {{-- Field Validation Error directly below field --}}
                                <p x-show="errors[q.id]" x-transition class="flex items-center gap-1.5 font-body text-body-sm text-error font-medium pt-0.5" role="alert">
                                    <span class="material-symbols-outlined text-[16px]">error</span>
                                    <span x-text="errors[q.id]"></span>
                                </p>
                            </div>
                        </template>
                    </div>
                </section>
            </template>

            {{-- Form Step Navigation Bar --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2 pb-8">
                <button type="button" @click="prevStep()" :disabled="currentStepIndex === 0"
                        :class="currentStepIndex === 0 ? 'bg-surface-container-high text-text-muted cursor-not-allowed' : 'bg-surface border border-outline text-on-surface hover:bg-surface-container'"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md font-label text-label-md font-semibold transition">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Sebelumnya</span>
                </button>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <button type="button" @click="saveDraft(false)" :disabled="saving"
                            class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-md border border-outline bg-surface text-primary hover:bg-surface-container font-label text-label-md font-semibold transition disabled:opacity-50">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span x-text="saving ? 'Menyimpan...' : 'Simpan Draf'"></span>
                    </button>

                    <button type="button" @click="nextStep()" :disabled="saving || validating"
                            class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-md bg-primary text-on-primary hover:bg-primary/90 font-label text-label-md font-semibold transition disabled:opacity-60">
                        <span x-text="validating ? 'Memvalidasi...' : (currentStepIndex < visibleSections.length - 1 ? 'Lanjut ke Bagian Berikutnya' : 'Periksa Seluruh Jawaban')"></span>
                        <span class="material-symbols-outlined text-[18px]" x-text="currentStepIndex < visibleSections.length - 1 ? 'arrow_forward' : 'verified'"></span>
                    </button>
                </div>
            </div>

            <x-medical-disclaimer />
        </div>
    @elseif(!$apiError)
        <x-empty-state icon="edit_note" title="Formulir Tidak Dapat Dimuat" description="Definisi pertanyaan dari API belum tersedia." actionLabel="Kembali ke Riwayat" :actionHref="route('history.index')" />
    @endif
@endsection
