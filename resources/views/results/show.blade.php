@extends('layouts.app')

@section('title', 'Hasil Assessment — MedikaKu')
@section('mobile_subtitle', 'Hasil Assessment')
@section('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6')

@section('header_left')
    <a href="{{ route('history.index') }}" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Riwayat">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Hasil Assessment Pasien</h1>
        <span class="font-code text-[12px] text-text-muted">ID: {{ $assessmentId }} · {{ $formId }}</span>
    </div>
@endsection

@section('header_right')
    <a href="{{ route('assessments.status', ['id' => $assessmentId]) }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 border border-outline rounded-md text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition">
        <span class="material-symbols-outlined text-[17px]">timeline</span>
        <span>Lacak Status &amp; Timeline</span>
    </a>
@endsection

@section('content')
    @php
        use App\Support\AssessmentHelper;

        $src = $result ?? $detail ?? [];
        $hasil = is_array($result['hasil'] ?? null) ? $result['hasil'] : (is_array($detail['hasil'] ?? null) ? $detail['hasil'] : $src);
        $subStatus = AssessmentHelper::normalizeStatus($src['status_pengiriman'] ?? ($detail['status_pengiriman'] ?? 'terkirim'));
        $revStatus = AssessmentHelper::normalizeStatus($src['status_peninjauan'] ?? ($detail['status_peninjauan'] ?? ''));

        $scoreInfo = AssessmentHelper::extractScore(is_array($result) ? $result : [], is_array($detail) ? $detail : []);
        $isGad7 = strtoupper($formId) === 'FRM-GAD7' || $scoreInfo['total'] !== null;
        $skor = $scoreInfo['total'];
        $skorMaks = $scoreInfo['maks'];
        $kategori = $scoreInfo['kategori'] !== '' ? $scoreInfo['kategori'] : null;
        $interpretasi = $scoreInfo['keterangan'] !== '' ? $scoreInfo['keterangan'] : null;
        $keterbatasan = AssessmentHelper::toText($hasil['keterbatasan'] ?? $result['keterbatasan_hasil'] ?? null, 'Hasil self-assessment bukan diagnosis dan tidak menggantikan pemeriksaan tenaga kesehatan.');
        $langkahBerikutnya = AssessmentHelper::toText($hasil['langkah_berikutnya'] ?? $result['langkah_berikutnya'] ?? null, 'Tunggu hasil peninjauan petugas. Anda dapat memantau status laporan melalui menu Riwayat atau Pelacakan Status.');

        $kelengkapan = is_array($hasil['kelengkapan'] ?? null)
            ? $hasil['kelengkapan']
            : (is_array($result['kelengkapan'] ?? null)
                ? $result['kelengkapan']
                : (is_array($detail['kelengkapan'] ?? null) ? $detail['kelengkapan'] : []));
        $kelengkapanPersen = $kelengkapan['persentase'] ?? $kelengkapan['persen'] ?? null;

        // Ringkasan jawaban dari API
        $ringkasan = $hasil['ringkasan'] ?? $result['ringkasan'] ?? $result['jawaban'] ?? $detail['ringkasan'] ?? $detail['answers'] ?? [];
        $perubahan = $result['perubahan'] ?? $hasil['perubahan'] ?? $detail['perubahan'] ?? null;
        $submittedAt = AssessmentHelper::formatDateTime($src['submitted_at'] ?? $src['dikirim_pada'] ?? ($detail['submitted_at'] ?? $detail['dikirim_pada'] ?? null));
    @endphp

    @if($apiError)
        <x-api-error-banner :error="$apiError" />
    @endif

    {{-- MANDATORY MEDICAL DISCLAIMER --}}
    <x-medical-disclaimer
        variant="warning"
        title="Pernyataan Medis Penting (Keterbatasan Hasil)"
        :message="$keterbatasan"
        extra="Seluruh ringkasan, skor, dan kategori di bawah ini diambil langsung dari respons resmi REST API Telehealth."
    />

    @if($result || $detail)
        <article class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-6">
            {{-- Header Card --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-outline-variant pb-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-code text-[12px] bg-soft-teal text-on-soft-teal font-bold px-2.5 py-0.5 rounded border border-secondary/20">
                            {{ $formId }}
                        </span>
                        <span class="font-code text-[12px] text-text-muted">ID: {{ $assessmentId }}</span>
                    </div>
                    <h2 class="font-headline text-headline-sm text-primary font-bold">
                        {{ $src['judul'] ?? $src['form_judul'] ?? ($isGad7 ? 'Kuesioner Tingkat Kecemasan (GAD-7)' : 'Formulir Keluhan Pasien Sebelum Konsultasi') }}
                    </h2>
                    <span class="font-body text-body-sm text-text-muted">Waktu kirim: {{ $submittedAt }}</span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <x-status-badge :status="$subStatus" />
                    <x-status-badge :status="$revStatus" />
                    @if($kelengkapanPersen !== null)
                        <span class="px-2.5 py-0.5 rounded-full bg-success-container text-success border border-success/30 font-label text-[11px] font-bold">
                            Kelengkapan {{ $kelengkapanPersen }}%
                        </span>
                    @endif
                </div>
            </div>

            {{-- GAD-7 OFFICIAL API SCORE & CATEGORY SECTION --}}
            @if($isGad7 && $skor !== null)
                <div class="bg-surface-container-low p-5 lg:p-6 rounded-lg border border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 rounded-full bg-soft-teal text-primary border-4 border-secondary/40 flex flex-col items-center justify-center shrink-0">
                            <span class="font-headline text-headline-md font-bold leading-none tabular-nums">{{ $skor }}</span>
                            <span class="font-code text-[11px] text-text-muted">/ {{ $skorMaks }}</span>
                        </div>
                        <div>
                            <span class="font-label text-label-sm text-text-muted block">Kategori Resmi API:</span>
                            <h3 class="font-headline text-headline-sm text-secondary font-bold">{{ $kategori ?: 'Tersedia di API' }}</h3>
                            <p class="font-body text-body-sm text-text-muted mt-0.5">Dihitung oleh server REST API berdasarkan ambang instrumen GAD-7.</p>
                        </div>
                    </div>

                    <div class="bg-surface p-3.5 rounded-lg border border-outline-variant text-[12px] space-y-1 font-body shrink-0">
                        <div class="text-primary font-semibold mb-1">Rentang Kategori GAD-7:</div>
                        <div class="text-text-muted">0–4 : Minimal</div>
                        <div class="text-text-muted">5–9 : Ringan</div>
                        <div class="text-text-muted">10–14 : Sedang</div>
                        <div class="text-text-muted">15–21 : Berat</div>
                    </div>
                </div>

                @if($interpretasi)
                    <div class="space-y-2">
                        <h4 class="font-label text-label-md text-primary font-semibold">Interpretasi Respons API:</h4>
                        <p class="p-4 bg-surface-container-low rounded-lg border border-outline-variant font-body text-body-sm text-on-surface leading-relaxed">
                            {{ $interpretasi }}
                        </p>
                    </div>
                @endif
            @endif

            {{-- PERUBAHAN DIBANDING LAPORAN SEBELUMNYA (PDF Page 7) --}}
            @if(is_array($perubahan) && !empty($perubahan))
                <div class="p-5 rounded-lg border border-secondary/30 bg-soft-teal/20 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h4 class="font-headline text-title-lg text-primary font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary text-[20px]">compare_arrows</span>
                            <span>Perubahan dari Laporan Sebelumnya</span>
                        </h4>
                        @if(!empty($perubahan['pembanding_id'] ?? $perubahan['sebelumnya_id'] ?? null))
                            <span class="font-code text-[12px] text-text-muted">
                                Dibandingkan dengan {{ $perubahan['pembanding_id'] ?? $perubahan['sebelumnya_id'] }}
                            </span>
                        @endif
                    </div>

                    @php
                        $perubahanRingkasan = AssessmentHelper::toText($perubahan['ringkasan'] ?? $perubahan['pesan'] ?? null);
                        $perubahanSkor = is_array($perubahan['skor'] ?? null) ? $perubahan['skor'] : null;
                        $daftarPerubahan = $perubahan['perubahan'] ?? $perubahan['detail'] ?? $perubahan['items'] ?? $perubahan['perbedaan'] ?? [];
                    @endphp
                    @if($perubahanRingkasan !== '')
                        <p class="font-body text-body-md text-primary font-semibold">
                            {{ $perubahanRingkasan }}
                        </p>
                    @elseif($perubahanSkor && isset($perubahanSkor['sebelumnya'], $perubahanSkor['sekarang']))
                        @php
                            $selisih = $perubahanSkor['selisih'] ?? ((int) $perubahanSkor['sekarang'] - (int) $perubahanSkor['sebelumnya']);
                            $selisihStr = is_numeric($selisih) && $selisih > 0 ? '+' . $selisih : (string) $selisih;
                        @endphp
                        <p class="font-body text-body-md text-primary font-semibold">
                            Skor {{ $perubahanSkor['sebelumnya'] }} → {{ $perubahanSkor['sekarang'] }} ({{ $selisihStr }})
                        </p>
                    @endif

                    @if(is_array($daftarPerubahan) && count($daftarPerubahan) > 0)
                        <div class="divide-y divide-outline-variant bg-surface rounded-md border border-outline-variant font-body text-body-sm">
                            @foreach($daftarPerubahan as $chg)
                                @if(is_array($chg))
                                    <div class="p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                        <span class="text-text-muted font-medium">{{ AssessmentHelper::toText($chg['label'] ?? $chg['pertanyaan'] ?? $chg['field'] ?? null, 'Perubahan') }}</span>
                                        <span class="font-semibold text-on-surface">
                                            {{ AssessmentHelper::toText($chg['sebelumnya'] ?? $chg['sebelum'] ?? $chg['lama'] ?? null, '—') }} → {{ AssessmentHelper::toText($chg['sekarang'] ?? $chg['sesudah'] ?? $chg['baru'] ?? null, '—') }}
                                        </span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            {{-- STRUCTURED SUMMARY / ANSWERS TABLE --}}
            @php
                // Bangun peta definisi pertanyaan jika $form dimuat untuk menerjemahkan kode ke label asli
                $questionMap = [];
                if (is_array($form ?? null)) {
                    foreach (AssessmentHelper::extractSections($form) as $sec) {
                        foreach ($sec['questions'] as $fq) {
                            if (isset($fq['id'])) {
                                $questionMap[$fq['id']] = $fq;
                            }
                        }
                    }
                }
            @endphp
            <div class="space-y-3">
                <h4 class="font-headline text-title-lg text-primary font-bold">Ringkasan Jawaban Pasien</h4>

                @if(is_array($ringkasan) && count($ringkasan) > 0)
                    <div class="border border-outline-variant rounded-lg overflow-hidden font-body text-body-sm">
                        <div class="bg-surface-container-low px-4 py-2.5 border-b border-outline-variant font-label text-label-sm text-text-muted flex justify-between">
                            <span>Pertanyaan / Field</span>
                            <span>Jawaban Pasien</span>
                        </div>
                        <div class="divide-y divide-outline-variant/60">
                            @foreach($ringkasan as $key => $entry)
                                @if(is_array($entry) && isset($entry['items']) && is_array($entry['items']))
                                    <div class="px-4 py-2 bg-surface-container-low/70 font-label text-label-sm text-primary font-bold">
                                        {{ $entry['judul'] ?? $entry['bagian'] ?? $key }}
                                    </div>
                                    @foreach($entry['items'] as $subKey => $subEntry)
                                        @php
                                            $sqLabel = is_array($subEntry) ? AssessmentHelper::toText($subEntry['label'] ?? $subEntry['pertanyaan'] ?? null, (string) $subKey) : (string) $subKey;
                                            $sqVal = is_array($subEntry) ? ($subEntry['jawaban_teks'] ?? $subEntry['jawaban_label'] ?? $subEntry['label_jawaban'] ?? $subEntry['jawaban'] ?? $subEntry['nilai'] ?? $subEntry['value'] ?? null) : $subEntry;
                                            $sEmpty = (is_array($subEntry) && array_key_exists('terisi', $subEntry) && $subEntry['terisi'] === false) || ! AssessmentHelper::isFilled($sqVal);
                                        @endphp
                                        <div class="p-3.5 px-4 flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                            <span class="text-text-muted sm:max-w-[48%]">{{ $sqLabel }}</span>
                                            <div class="sm:text-right sm:max-w-[50%]">
                                                @if($sEmpty)
                                                    <span class="inline-flex px-2 py-0.5 rounded bg-surface-container text-text-muted italic text-[12px]">Belum diisi</span>
                                                @elseif(is_array($sqVal))
                                                    <span class="font-semibold text-on-surface">{{ AssessmentHelper::toText($sqVal) }}</span>
                                                @else
                                                    <span class="font-semibold text-on-surface whitespace-pre-line">{{ $sqVal }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    @php
                                        $formattedDisplay = null;
                                        if (is_array($entry) && (isset($entry['label']) || isset($entry['pertanyaan']))) {
                                            $qLabel = AssessmentHelper::toText($entry['label'] ?? $entry['pertanyaan'] ?? null, (string) $key);
                                            $qVal = $entry['jawaban_teks'] ?? $entry['jawaban_label'] ?? $entry['label_jawaban'] ?? $entry['jawaban'] ?? $entry['nilai'] ?? $entry['value'] ?? null;
                                        } elseif (isset($questionMap[(string) $key])) {
                                            $qDef = $questionMap[(string) $key];
                                            $qLabel = AssessmentHelper::toText($qDef['label'] ?? $qDef['pertanyaan'] ?? null, (string) $key);
                                            $formattedDisplay = AssessmentHelper::formatAnswerDisplay($qDef, $entry);
                                            $qVal = $formattedDisplay['text'];
                                        } else {
                                            $qLabel = ucwords(str_replace('_', ' ', (string) $key));
                                            $qVal = $entry;
                                        }
                                        $isEmpty = $formattedDisplay
                                            ? ($formattedDisplay['state'] === 'empty')
                                            : ((is_array($entry) && array_key_exists('terisi', $entry) && $entry['terisi'] === false) || ! AssessmentHelper::isFilled($qVal));
                                    @endphp
                                    <div class="p-3.5 px-4 flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                        <span class="text-text-muted sm:max-w-[48%]">{{ $qLabel }}</span>
                                        <div class="sm:text-right sm:max-w-[50%]">
                                            @if($isEmpty)
                                                <span class="inline-flex px-2 py-0.5 rounded bg-surface-container text-text-muted italic text-[12px]">Belum diisi</span>
                                            @elseif($formattedDisplay && $formattedDisplay['state'] === 'no')
                                                <span class="inline-flex px-2.5 py-0.5 rounded bg-surface-container-low border border-outline text-on-surface font-semibold">{{ $formattedDisplay['text'] }}</span>
                                            @elseif(is_array($qVal))
                                                <span class="font-semibold text-on-surface">{{ AssessmentHelper::toText($qVal) }}</span>
                                            @else
                                                <span class="font-semibold text-on-surface whitespace-pre-line">{{ $qVal }}</span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @else
                    <p class="font-body text-body-sm text-text-muted">Ringkasan jawaban belum tersedia pada respons API.</p>
                @endif
            </div>

            {{-- Next Steps Box --}}
            <div class="p-4 bg-info-container/40 rounded-lg border border-info/30 flex items-start gap-3">
                <span class="material-symbols-outlined text-info text-[22px] shrink-0">check_circle</span>
                <div>
                    <h5 class="font-label text-label-md text-info font-bold">Langkah Berikutnya</h5>
                    <p class="font-body text-body-sm text-on-surface mt-0.5 leading-relaxed">{{ $langkahBerikutnya }}</p>
                </div>
            </div>

            {{-- Footer Links --}}
            <div class="pt-4 border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('history.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md border border-outline text-text-muted hover:text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Kembali ke Riwayat</span>
                </a>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('assessments.status', ['id' => $assessmentId]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-secondary text-on-secondary hover:bg-secondary/90 font-label text-label-sm font-semibold transition">
                        <span class="material-symbols-outlined text-[17px]">timeline</span>
                        <span>Pantau Status Laporan</span>
                    </a>
                    @if($revStatus['kode'] === 'sudah_ditinjau')
                        <a href="{{ route('assessments.follow-up', ['id' => $assessmentId]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-primary text-on-primary hover:bg-primary/90 font-label text-label-sm font-semibold transition">
                            <span class="material-symbols-outlined text-[17px]">medical_services</span>
                            <span>Lihat Tindak Lanjut</span>
                        </a>
                    @endif
                </div>
            </div>
        </article>
    @endif
@endsection
