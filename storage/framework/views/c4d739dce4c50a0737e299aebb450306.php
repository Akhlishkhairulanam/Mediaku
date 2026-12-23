<?php $__env->startSection('title', 'Hasil Assessment — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Hasil Assessment'); ?>
<?php $__env->startSection('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6'); ?>

<?php $__env->startSection('header_left'); ?>
    <a href="<?php echo e(route('history.index')); ?>" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Riwayat">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Hasil Assessment Pasien</h1>
        <span class="font-code text-[12px] text-text-muted">ID: <?php echo e($assessmentId); ?> · <?php echo e($formId); ?></span>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_right'); ?>
    <a href="<?php echo e(route('assessments.status', ['id' => $assessmentId])); ?>"
       class="inline-flex items-center gap-1.5 px-4 py-2 border border-outline rounded-md text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition">
        <span class="material-symbols-outlined text-[17px]">timeline</span>
        <span>Lacak Status &amp; Timeline</span>
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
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
    ?>

    <?php if($apiError): ?>
        <?php if (isset($component)) { $__componentOriginal532c5a2f8893fa3124d4a472eb9b4f53 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal532c5a2f8893fa3124d4a472eb9b4f53 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.api-error-banner','data' => ['error' => $apiError]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('api-error-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apiError)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal532c5a2f8893fa3124d4a472eb9b4f53)): ?>
<?php $attributes = $__attributesOriginal532c5a2f8893fa3124d4a472eb9b4f53; ?>
<?php unset($__attributesOriginal532c5a2f8893fa3124d4a472eb9b4f53); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal532c5a2f8893fa3124d4a472eb9b4f53)): ?>
<?php $component = $__componentOriginal532c5a2f8893fa3124d4a472eb9b4f53; ?>
<?php unset($__componentOriginal532c5a2f8893fa3124d4a472eb9b4f53); ?>
<?php endif; ?>
    <?php endif; ?>

    
    <?php if (isset($component)) { $__componentOriginale80283a0f02374041d4b797f08a64f80 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale80283a0f02374041d4b797f08a64f80 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.medical-disclaimer','data' => ['variant' => 'warning','title' => 'Pernyataan Medis Penting (Keterbatasan Hasil)','message' => $keterbatasan,'extra' => 'Seluruh ringkasan, skor, dan kategori di bawah ini diambil langsung dari respons resmi REST API Telehealth.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('medical-disclaimer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'warning','title' => 'Pernyataan Medis Penting (Keterbatasan Hasil)','message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($keterbatasan),'extra' => 'Seluruh ringkasan, skor, dan kategori di bawah ini diambil langsung dari respons resmi REST API Telehealth.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale80283a0f02374041d4b797f08a64f80)): ?>
<?php $attributes = $__attributesOriginale80283a0f02374041d4b797f08a64f80; ?>
<?php unset($__attributesOriginale80283a0f02374041d4b797f08a64f80); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale80283a0f02374041d4b797f08a64f80)): ?>
<?php $component = $__componentOriginale80283a0f02374041d4b797f08a64f80; ?>
<?php unset($__componentOriginale80283a0f02374041d4b797f08a64f80); ?>
<?php endif; ?>

    <?php if($result || $detail): ?>
        <article class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-outline-variant pb-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-code text-[12px] bg-soft-teal text-on-soft-teal font-bold px-2.5 py-0.5 rounded border border-secondary/20">
                            <?php echo e($formId); ?>

                        </span>
                        <span class="font-code text-[12px] text-text-muted">ID: <?php echo e($assessmentId); ?></span>
                    </div>
                    <h2 class="font-headline text-headline-sm text-primary font-bold">
                        <?php echo e($src['judul'] ?? $src['form_judul'] ?? ($isGad7 ? 'Kuesioner Tingkat Kecemasan (GAD-7)' : 'Formulir Keluhan Pasien Sebelum Konsultasi')); ?>

                    </h2>
                    <span class="font-body text-body-sm text-text-muted">Waktu kirim: <?php echo e($submittedAt); ?></span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $subStatus]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($subStatus)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $revStatus]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($revStatus)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                    <?php if($kelengkapanPersen !== null): ?>
                        <span class="px-2.5 py-0.5 rounded-full bg-success-container text-success border border-success/30 font-label text-[11px] font-bold">
                            Kelengkapan <?php echo e($kelengkapanPersen); ?>%
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            
            <?php if($isGad7 && $skor !== null): ?>
                <div class="bg-surface-container-low p-5 lg:p-6 rounded-lg border border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 rounded-full bg-soft-teal text-primary border-4 border-secondary/40 flex flex-col items-center justify-center shrink-0">
                            <span class="font-headline text-headline-md font-bold leading-none tabular-nums"><?php echo e($skor); ?></span>
                            <span class="font-code text-[11px] text-text-muted">/ <?php echo e($skorMaks); ?></span>
                        </div>
                        <div>
                            <span class="font-label text-label-sm text-text-muted block">Kategori Resmi API:</span>
                            <h3 class="font-headline text-headline-sm text-secondary font-bold"><?php echo e($kategori ?: 'Tersedia di API'); ?></h3>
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

                <?php if($interpretasi): ?>
                    <div class="space-y-2">
                        <h4 class="font-label text-label-md text-primary font-semibold">Interpretasi Respons API:</h4>
                        <p class="p-4 bg-surface-container-low rounded-lg border border-outline-variant font-body text-body-sm text-on-surface leading-relaxed">
                            <?php echo e($interpretasi); ?>

                        </p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            
            <?php if(is_array($perubahan) && !empty($perubahan)): ?>
                <div class="p-5 rounded-lg border border-secondary/30 bg-soft-teal/20 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h4 class="font-headline text-title-lg text-primary font-bold flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary text-[20px]">compare_arrows</span>
                            <span>Perubahan dari Laporan Sebelumnya</span>
                        </h4>
                        <?php if(!empty($perubahan['pembanding_id'] ?? $perubahan['sebelumnya_id'] ?? null)): ?>
                            <span class="font-code text-[12px] text-text-muted">
                                Dibandingkan dengan <?php echo e($perubahan['pembanding_id'] ?? $perubahan['sebelumnya_id']); ?>

                            </span>
                        <?php endif; ?>
                    </div>

                    <?php
                        $perubahanRingkasan = AssessmentHelper::toText($perubahan['ringkasan'] ?? $perubahan['pesan'] ?? null);
                        $perubahanSkor = is_array($perubahan['skor'] ?? null) ? $perubahan['skor'] : null;
                        $daftarPerubahan = $perubahan['perubahan'] ?? $perubahan['detail'] ?? $perubahan['items'] ?? $perubahan['perbedaan'] ?? [];
                    ?>
                    <?php if($perubahanRingkasan !== ''): ?>
                        <p class="font-body text-body-md text-primary font-semibold">
                            <?php echo e($perubahanRingkasan); ?>

                        </p>
                    <?php elseif($perubahanSkor && isset($perubahanSkor['sebelumnya'], $perubahanSkor['sekarang'])): ?>
                        <?php
                            $selisih = $perubahanSkor['selisih'] ?? ((int) $perubahanSkor['sekarang'] - (int) $perubahanSkor['sebelumnya']);
                            $selisihStr = is_numeric($selisih) && $selisih > 0 ? '+' . $selisih : (string) $selisih;
                        ?>
                        <p class="font-body text-body-md text-primary font-semibold">
                            Skor <?php echo e($perubahanSkor['sebelumnya']); ?> → <?php echo e($perubahanSkor['sekarang']); ?> (<?php echo e($selisihStr); ?>)
                        </p>
                    <?php endif; ?>

                    <?php if(is_array($daftarPerubahan) && count($daftarPerubahan) > 0): ?>
                        <div class="divide-y divide-outline-variant bg-surface rounded-md border border-outline-variant font-body text-body-sm">
                            <?php $__currentLoopData = $daftarPerubahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(is_array($chg)): ?>
                                    <div class="p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                                        <span class="text-text-muted font-medium"><?php echo e(AssessmentHelper::toText($chg['label'] ?? $chg['pertanyaan'] ?? $chg['field'] ?? null, 'Perubahan')); ?></span>
                                        <span class="font-semibold text-on-surface">
                                            <?php echo e(AssessmentHelper::toText($chg['sebelumnya'] ?? $chg['sebelum'] ?? $chg['lama'] ?? null, '—')); ?> → <?php echo e(AssessmentHelper::toText($chg['sekarang'] ?? $chg['sesudah'] ?? $chg['baru'] ?? null, '—')); ?>

                                        </span>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            
            <?php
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
            ?>
            <div class="space-y-3">
                <h4 class="font-headline text-title-lg text-primary font-bold">Ringkasan Jawaban Pasien</h4>

                <?php if(is_array($ringkasan) && count($ringkasan) > 0): ?>
                    <div class="border border-outline-variant rounded-lg overflow-hidden font-body text-body-sm">
                        <div class="bg-surface-container-low px-4 py-2.5 border-b border-outline-variant font-label text-label-sm text-text-muted flex justify-between">
                            <span>Pertanyaan / Field</span>
                            <span>Jawaban Pasien</span>
                        </div>
                        <div class="divide-y divide-outline-variant/60">
                            <?php $__currentLoopData = $ringkasan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(is_array($entry) && isset($entry['items']) && is_array($entry['items'])): ?>
                                    <div class="px-4 py-2 bg-surface-container-low/70 font-label text-label-sm text-primary font-bold">
                                        <?php echo e($entry['judul'] ?? $entry['bagian'] ?? $key); ?>

                                    </div>
                                    <?php $__currentLoopData = $entry['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subKey => $subEntry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $sqLabel = is_array($subEntry) ? AssessmentHelper::toText($subEntry['label'] ?? $subEntry['pertanyaan'] ?? null, (string) $subKey) : (string) $subKey;
                                            $sqVal = is_array($subEntry) ? ($subEntry['jawaban_teks'] ?? $subEntry['jawaban_label'] ?? $subEntry['label_jawaban'] ?? $subEntry['jawaban'] ?? $subEntry['nilai'] ?? $subEntry['value'] ?? null) : $subEntry;
                                            $sEmpty = (is_array($subEntry) && array_key_exists('terisi', $subEntry) && $subEntry['terisi'] === false) || ! AssessmentHelper::isFilled($sqVal);
                                        ?>
                                        <div class="p-3.5 px-4 flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                            <span class="text-text-muted sm:max-w-[48%]"><?php echo e($sqLabel); ?></span>
                                            <div class="sm:text-right sm:max-w-[50%]">
                                                <?php if($sEmpty): ?>
                                                    <span class="inline-flex px-2 py-0.5 rounded bg-surface-container text-text-muted italic text-[12px]">Belum diisi</span>
                                                <?php elseif(is_array($sqVal)): ?>
                                                    <span class="font-semibold text-on-surface"><?php echo e(AssessmentHelper::toText($sqVal)); ?></span>
                                                <?php else: ?>
                                                    <span class="font-semibold text-on-surface whitespace-pre-line"><?php echo e($sqVal); ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <?php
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
                                    ?>
                                    <div class="p-3.5 px-4 flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                        <span class="text-text-muted sm:max-w-[48%]"><?php echo e($qLabel); ?></span>
                                        <div class="sm:text-right sm:max-w-[50%]">
                                            <?php if($isEmpty): ?>
                                                <span class="inline-flex px-2 py-0.5 rounded bg-surface-container text-text-muted italic text-[12px]">Belum diisi</span>
                                            <?php elseif($formattedDisplay && $formattedDisplay['state'] === 'no'): ?>
                                                <span class="inline-flex px-2.5 py-0.5 rounded bg-surface-container-low border border-outline text-on-surface font-semibold"><?php echo e($formattedDisplay['text']); ?></span>
                                            <?php elseif(is_array($qVal)): ?>
                                                <span class="font-semibold text-on-surface"><?php echo e(AssessmentHelper::toText($qVal)); ?></span>
                                            <?php else: ?>
                                                <span class="font-semibold text-on-surface whitespace-pre-line"><?php echo e($qVal); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php else: ?>
                    <p class="font-body text-body-sm text-text-muted">Ringkasan jawaban belum tersedia pada respons API.</p>
                <?php endif; ?>
            </div>

            
            <div class="p-4 bg-info-container/40 rounded-lg border border-info/30 flex items-start gap-3">
                <span class="material-symbols-outlined text-info text-[22px] shrink-0">check_circle</span>
                <div>
                    <h5 class="font-label text-label-md text-info font-bold">Langkah Berikutnya</h5>
                    <p class="font-body text-body-sm text-on-surface mt-0.5 leading-relaxed"><?php echo e($langkahBerikutnya); ?></p>
                </div>
            </div>

            
            <div class="pt-4 border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
                <a href="<?php echo e(route('history.index')); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md border border-outline text-text-muted hover:text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition">
                    <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                    <span>Kembali ke Riwayat</span>
                </a>
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="<?php echo e(route('assessments.status', ['id' => $assessmentId])); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-secondary text-on-secondary hover:bg-secondary/90 font-label text-label-sm font-semibold transition">
                        <span class="material-symbols-outlined text-[17px]">timeline</span>
                        <span>Pantau Status Laporan</span>
                    </a>
                    <?php if($revStatus['kode'] === 'sudah_ditinjau'): ?>
                        <a href="<?php echo e(route('assessments.follow-up', ['id' => $assessmentId])); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-primary text-on-primary hover:bg-primary/90 font-label text-label-sm font-semibold transition">
                            <span class="material-symbols-outlined text-[17px]">medical_services</span>
                            <span>Lihat Tindak Lanjut</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/results/show.blade.php ENDPATH**/ ?>