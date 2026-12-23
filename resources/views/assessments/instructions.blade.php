@extends('layouts.app')

@section('title', 'Petunjuk & Persetujuan — MedikaKu')
@section('mobile_subtitle', 'Petunjuk & Persetujuan')
@section('main_container_class', 'p-4 lg:p-8 max-w-3xl mx-auto space-y-6')

@section('header_left')
    <a href="{{ route('dashboard') }}" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Beranda">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Petunjuk &amp; Persetujuan Medis</h1>
        <span class="font-body text-body-sm text-text-muted">Persetujuan Pasien Sebelum Memulai Pengisian</span>
    </div>
@endsection

@section('content')
    @if($apiError)
        <x-api-error-banner :error="$apiError" />
    @endif

    @if($form)
        @php
            $judul = (string) ($form['judul'] ?? $form['nama'] ?? 'Formulir Self-Assessment');
            $deskripsi = (string) ($form['deskripsi'] ?? $form['description'] ?? '');
            $estimasi = (string) ($form['estimasi_waktu'] ?? '5–8 Menit');
            $periode = (string) ($form['periode_pelaporan'] ?? 'Kondisi saat ini');
            $petunjuk = $form['petunjuk'] ?? $form['instructions'] ?? [];
            if (is_string($petunjuk)) {
                $petunjuk = array_filter(array_map('trim', explode("\n", $petunjuk)));
            }
            $persetujuan = $form['persetujuan'] ?? $form['consent'] ?? null;
            $teksPersetujuan = is_array($persetujuan)
                ? (string) ($persetujuan['teks'] ?? $persetujuan['label'] ?? $persetujuan['text'] ?? '')
                : (string) ($persetujuan ?? '');
            $detailPersetujuan = is_array($persetujuan)
                ? (string) ($persetujuan['deskripsi'] ?? $persetujuan['detail'] ?? '')
                : '';
            $keterbatasan = (string) ($form['keterbatasan_hasil'] ?? $form['disclaimer'] ?? 'Hasil self-assessment bukan diagnosis. Hasil ini merupakan informasi awal untuk membantu proses peninjauan dan konsultasi.');
        @endphp

        {{-- Form Overview Card --}}
        <section class="bg-surface rounded-lg border border-outline-variant p-6 space-y-4 card-subtle">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded font-code text-[12px] bg-soft-teal text-on-soft-teal font-bold border border-secondary/20">
                    {{ $formId }}
                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded font-label text-[11px] {{ strtoupper($formId) === 'FRM-KELUHAN' ? 'bg-error-container text-error border-error/20' : 'bg-surface-container text-text-muted border-outline-variant' }} font-bold border">
                    {{ strtoupper($formId) === 'FRM-KELUHAN' ? 'WAJIB SEBELUM KONSULTASI' : 'OPSIONAL (BONUS)' }}
                </span>
            </div>

            <div>
                <h2 class="font-headline text-headline-md text-primary font-bold">{{ $judul }}</h2>
                @if($deskripsi !== '')
                    <p class="font-body text-body-md text-text-muted mt-1 leading-relaxed">{{ $deskripsi }}</p>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-outline-variant">
                <div class="p-3 bg-surface-container-low rounded-md border border-outline-variant">
                    <span class="font-label text-[11px] text-text-muted block font-medium">Estimasi Waktu:</span>
                    <strong class="font-body text-body-sm text-primary">{{ $estimasi }}</strong>
                </div>
                <div class="p-3 bg-surface-container-low rounded-md border border-outline-variant">
                    <span class="font-label text-[11px] text-text-muted block font-medium">Periode Pelaporan:</span>
                    <strong class="font-body text-body-sm text-primary">{{ $periode }}</strong>
                </div>
                <div class="p-3 bg-surface-container-low rounded-md border border-outline-variant">
                    <span class="font-label text-[11px] text-text-muted block font-medium">Struktur Formulir:</span>
                    <strong class="font-body text-body-sm text-primary">{{ count($sections) }} Bagian Bertahap</strong>
                </div>
            </div>
        </section>

        {{-- Medical Disclaimer --}}
        <x-medical-disclaimer
            variant="warning"
            title="Pernyataan Medis Penting"
            :message="$keterbatasan"
            extra="Jika mengalami kondisi gawat darurat (sesak napas parah, nyeri dada hebat, atau penurunan kesadaran), segera hubungi fasilitas gawat darurat (UGD) terdekat."
        />

        {{-- Instructions Section (from API petunjuk) --}}
        <section class="bg-surface rounded-lg border border-outline-variant p-6 space-y-4 card-subtle">
            <h3 class="font-headline text-headline-sm text-primary font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary text-[20px]">checklist</span>
                <span>Petunjuk Pengisian Formulir</span>
            </h3>

            @if(is_array($petunjuk) && count($petunjuk) > 0)
                <div class="space-y-3 font-body text-body-sm text-on-surface">
                    @foreach(array_values($petunjuk) as $idx => $item)
                        <div class="p-3 bg-surface-container-low rounded-md border border-outline-variant flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-surface-container text-primary font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5 border border-outline-variant">{{ $idx + 1 }}</span>
                            <p class="leading-relaxed">{{ is_array($item) ? ($item['teks'] ?? $item['text'] ?? json_encode($item)) : $item }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="space-y-3 font-body text-body-sm text-on-surface">
                    <div class="p-3 bg-surface-container-low rounded-md border border-outline-variant flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full bg-surface-container text-primary font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5 border border-outline-variant">1</span>
                        <p>Jawab pertanyaan sesuai kondisi yang Anda rasakan. Anda dapat mengisi secara mandiri atau dibantu keluarga/pendamping.</p>
                    </div>
                    <div class="p-3 bg-surface-container-low rounded-md border border-outline-variant flex items-start gap-3">
                        <span class="w-5 h-5 rounded-full bg-surface-container text-primary font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5 border border-outline-variant">2</span>
                        <p>Anda dapat menyimpan jawaban sebagai draf kapan saja dan melanjutkannya kembali melalui halaman Riwayat Assessment.</p>
                    </div>
                </div>
            @endif
        </section>

        {{-- Consent Agreement & Start Draft Form --}}
        <form method="POST" action="{{ route('forms.start', ['formId' => $formId]) }}" x-data="{ agreed: false, submitting: false }" @submit="submitting = true" class="space-y-6">
            @csrf

            <section class="bg-surface rounded-lg border border-outline-variant p-6 space-y-4 card-subtle">
                <h3 class="font-headline text-headline-sm text-primary font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary text-[20px]">gavel</span>
                    <span>Pernyataan Persetujuan Pasien (Informed Consent)</span>
                </h3>

                @if($detailPersetujuan !== '')
                    <div class="p-3.5 bg-surface-container-low rounded-md border border-outline-variant text-text-muted font-body text-body-sm leading-relaxed">
                        {{ $detailPersetujuan }}
                    </div>
                @else
                    <div class="p-3.5 bg-surface-container-low rounded-md border border-outline-variant text-text-muted font-body text-body-sm leading-relaxed space-y-2">
                        <p>Dengan melanjutkan pengisian formulir ini, saya menyatakan bahwa informasi kesehatan, riwayat penyakit, gejala, dan data pendukung yang saya sampaikan sesuai dengan kondisi saat ini.</p>
                        <p>Data yang saya isi digunakan untuk persiapan konsultasi, hanya dapat diakses oleh tenaga kesehatan yang berwenang, dan hasilnya bukan diagnosis.</p>
                    </div>
                @endif

                <label class="flex items-start gap-3 p-4 rounded-md border-2 transition cursor-pointer"
                       :class="agreed ? 'border-secondary bg-soft-teal/25' : 'border-outline-variant bg-surface hover:bg-surface-container-low'">
                    <input type="checkbox" name="persetujuan" value="1" x-model="agreed"
                           class="w-4 h-4 rounded text-secondary focus:ring-secondary border-outline mt-0.5">
                    <div class="flex-1">
                        <span class="font-label text-label-md text-primary font-semibold block leading-snug">
                            {{ $teksPersetujuan !== '' ? $teksPersetujuan : 'Saya memahami bahwa data yang saya isi digunakan untuk persiapan konsultasi, hanya dapat diakses oleh petugas yang berwenang, dan hasilnya bukan diagnosis.' }}
                            <span class="text-error">*</span>
                        </span>
                        <span class="font-body text-[12px] text-text-muted block mt-1">
                            Wajib dicentang sebelum sistem membuat draf self-assessment baru pada server API.
                        </span>
                    </div>
                </label>

                @error('persetujuan')
                    <p class="font-body text-body-sm text-error font-medium">{{ $message }}</p>
                @enderror
            </section>

            {{-- Action Footer --}}
            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2 pb-8">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-md border border-outline text-text-muted hover:text-primary hover:bg-surface-container font-label text-label-md transition">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Kembali ke Beranda</span>
                </a>

                <button type="submit"
                        :disabled="!agreed || submitting"
                        :class="agreed && !submitting ? 'bg-secondary text-on-secondary hover:bg-secondary/90 cursor-pointer' : 'bg-surface-container-high text-text-muted cursor-not-allowed'"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-md font-label text-label-md font-semibold transition">
                    <span x-text="submitting ? 'Membuat Draf...' : 'Saya Setuju, Mulai Assessment'"></span>
                    <span class="material-symbols-outlined text-[18px]" x-show="!submitting">arrow_forward</span>
                </button>
            </div>
        </form>
    @elseif(!$apiError)
        <x-empty-state icon="description" title="Definisi Formulir Tidak Tersedia" description="Tidak dapat memuat petunjuk dan persetujuan formulir dari API." actionLabel="Kembali ke Beranda" :actionHref="route('dashboard')" />
    @endif
@endsection

