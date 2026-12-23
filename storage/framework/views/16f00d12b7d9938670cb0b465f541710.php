<?php $__env->startSection('title', 'Informasi Tindak Lanjut — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Tindak Lanjut'); ?>
<?php $__env->startSection('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6'); ?>

<?php $__env->startSection('header_left'); ?>
    <a href="<?php echo e(route('follow-up.index')); ?>" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Informasi Tindak Lanjut Medis</h1>
        <span class="font-code text-[12px] text-text-muted">ID Assessment: <?php echo e($assessmentId); ?></span>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        use App\Support\AssessmentHelper;

        $src = $statusData ?? $detail ?? [];
        $revStatus = AssessmentHelper::normalizeStatus($src['status_peninjauan'] ?? '');
        $tindakLanjut = is_array($src['tindak_lanjut'] ?? null)
            ? $src['tindak_lanjut']
            : (is_array($detail['tindak_lanjut'] ?? null) ? $detail['tindak_lanjut'] : null);
        $rawJenis = $tindakLanjut['jenis'] ?? null;
        $jenis = is_array($rawJenis)
            ? AssessmentHelper::toText($rawJenis['kode'] ?? $rawJenis['code'] ?? $rawJenis['value'] ?? $rawJenis)
            : AssessmentHelper::toText($rawJenis);
        $fuMeta = AssessmentHelper::followUpMeta($jenis !== '' ? $jenis : null);
        $arahan = AssessmentHelper::toText($tindakLanjut['arahan'] ?? $tindakLanjut['instruksi'] ?? null);
        $jadwal = $tindakLanjut['jadwal_konsultasi'] ?? null;
        $dicatatOleh = AssessmentHelper::toText($tindakLanjut['dicatat_oleh'] ?? $tindakLanjut['petugas'] ?? $src['peninjau'] ?? null);
        $dicatatPada = AssessmentHelper::formatDateTime($tindakLanjut['dicatat_pada'] ?? $tindakLanjut['created_at'] ?? null);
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

    <?php if($statusData || $detail): ?>
        <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-outline-variant pb-4">
                <div>
                    <span class="font-label text-label-sm text-text-muted block">Rujukan Assessment:</span>
                    <h2 class="font-headline text-headline-sm text-primary font-bold">
                        <?php echo e($src['judul'] ?? $src['form_judul'] ?? 'Laporan Self-Assessment'); ?>

                    </h2>
                    <span class="font-code text-[12px] text-text-muted mt-0.5 block">ID: <?php echo e($assessmentId); ?></span>
                </div>

                <div class="sm:text-right space-y-1">
                    <span class="font-label text-[11px] text-text-muted uppercase tracking-wider block">Tipe Tindak Lanjut (API)</span>
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full font-label text-label-md font-bold border <?php echo e($fuMeta['classes']); ?>">
                        <span class="material-symbols-outlined text-[18px]"><?php echo e($fuMeta['icon']); ?></span>
                        <span><?php echo e(AssessmentHelper::toText($tindakLanjut['jenis_label'] ?? null, $fuMeta['label'])); ?></span>
                    </span>
                </div>
            </div>

            <?php if($tindakLanjut): ?>
                <div class="space-y-3">
                    <h3 class="font-headline text-title-lg text-primary font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-[20px]">prescriptions</span>
                        <span>Arahan Tindak Lanjut Resmi dari Tenaga Kesehatan</span>
                    </h3>

                    <div class="p-5 bg-surface-container-low rounded-lg border border-outline-variant font-body text-body-md text-on-surface leading-relaxed space-y-3">
                        <p class="whitespace-pre-line"><?php echo e($arahan !== '' ? $arahan : $fuMeta['description']); ?></p>

                        <div class="pt-3 border-t border-outline-variant flex flex-wrap items-center justify-between gap-2 text-[12px] text-text-muted">
                            <?php if($dicatatOleh !== ''): ?>
                                <span>Dicatat oleh: <strong class="text-on-surface"><?php echo e($dicatatOleh); ?></strong></span>
                            <?php endif; ?>
                            <span>Waktu pencatatan: <strong class="text-on-surface"><?php echo e($dicatatPada); ?></strong></span>
                        </div>
                    </div>
                </div>

                <?php if($jadwal): ?>
                    <div class="p-5 bg-info-container/35 rounded-lg border border-info/40 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h4 class="font-label text-label-md text-info font-bold flex items-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">videocam</span>
                                <span>Jadwal Konsultasi Terkonfirmasi</span>
                            </h4>
                            <span class="px-2.5 py-0.5 rounded-full bg-info text-on-info font-label text-[11px] font-bold">TERJADWAL</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-body text-body-sm">
                            <div>
                                <span class="text-text-muted block">Jadwal Sesi:</span>
                                <strong class="text-primary text-[15px]"><?php echo e(AssessmentHelper::formatDateTime($jadwal)); ?></strong>
                            </div>
                            <?php if($dicatatOleh !== ''): ?>
                                <div>
                                    <span class="text-text-muted block">Tenaga Kesehatan:</span>
                                    <strong class="text-primary text-[15px]"><?php echo e($dicatatOleh); ?></strong>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'hourglass_top','title' => 'Belum Ada Arahan Tindak Lanjut','description' => 'Laporan ini belum mendapatkan catatan tindak lanjut dari petugas. Status peninjauan saat ini: '.e($revStatus['label']).'.','actionLabel' => 'Lihat Status & Timeline','actionHref' => route('assessments.status', ['id' => $assessmentId])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'hourglass_top','title' => 'Belum Ada Arahan Tindak Lanjut','description' => 'Laporan ini belum mendapatkan catatan tindak lanjut dari petugas. Status peninjauan saat ini: '.e($revStatus['label']).'.','actionLabel' => 'Lihat Status & Timeline','actionHref' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('assessments.status', ['id' => $assessmentId]))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
            <?php endif; ?>

            <div class="pt-3 border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
                <a href="<?php echo e(route('assessments.status', ['id' => $assessmentId])); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md border border-outline text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition">
                    <span class="material-symbols-outlined text-[16px]">timeline</span>
                    <span>Lihat Timeline Lengkap</span>
                </a>
                <a href="<?php echo e(route('assessments.results', ['id' => $assessmentId])); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-secondary text-on-secondary hover:bg-secondary/90 font-label text-label-sm font-semibold transition">
                    <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                    <span>Lihat Hasil Assessment</span>
                </a>
            </div>
        </section>
    <?php endif; ?>

    
    <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-4">
        <h3 class="font-headline text-title-lg text-primary font-bold">Referensi 5 Klasifikasi Tindak Lanjut API Telehealth</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 font-body text-body-sm">
            <?php $__currentLoopData = ['jadwalkan_konsultasi', 'pemantauan_mandiri', 'rujuk_faskes', 'kunjungan_langsung', 'tidak_perlu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $m = AssessmentHelper::followUpMeta($code); ?>
                <div class="p-3.5 bg-surface-container-low rounded-lg border <?php echo e($jenis === $code ? 'border-secondary ring-1 ring-secondary/30' : 'border-outline-variant'); ?>">
                    <strong class="text-primary block font-label text-label-sm mb-1"><?php echo e($idx + 1); ?>. <?php echo e($m['label']); ?></strong>
                    <span class="text-text-muted text-[12px] leading-relaxed"><?php echo e($m['description']); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <?php if (isset($component)) { $__componentOriginale80283a0f02374041d4b797f08a64f80 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale80283a0f02374041d4b797f08a64f80 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.medical-disclaimer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('medical-disclaimer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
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
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/follow-up/show.blade.php ENDPATH**/ ?>