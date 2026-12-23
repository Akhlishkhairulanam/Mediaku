<?php $__env->startSection('title', 'Pelacakan Status & Timeline — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Status & Timeline'); ?>
<?php $__env->startSection('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6'); ?>

<?php $__env->startSection('header_left'); ?>
    <a href="<?php echo e(route('history.index')); ?>" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Riwayat">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Pelacakan Status &amp; Timeline Peninjauan</h1>
        <span class="font-code text-[12px] text-text-muted">ID: <?php echo e($assessmentId); ?></span>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_right'); ?>
    <a href="<?php echo e(route('assessments.status', ['id' => $assessmentId])); ?>"
       class="inline-flex items-center gap-1.5 px-3.5 py-2 border border-outline rounded-md text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition">
        <span class="material-symbols-outlined text-[17px]">refresh</span>
        <span>Muat Ulang Status</span>
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        use App\Support\AssessmentHelper;

        $src = $statusData ?? $detail ?? [];
        $subStatus = AssessmentHelper::normalizeStatus($src['status_pengiriman'] ?? '');
        $revStatus = AssessmentHelper::normalizeStatus($src['status_peninjauan'] ?? '');
        $pesanStatus = AssessmentHelper::toText($src['pesan_status'] ?? $src['pesan'] ?? null);
        $peninjauNama = AssessmentHelper::toText($src['peninjau'] ?? $src['petugas'] ?? null);
        $timeline = is_array($src['timeline'] ?? null) ? $src['timeline'] : (is_array($detail['timeline'] ?? null) ? $detail['timeline'] : []);
        $tindakLanjut = $src['tindak_lanjut'] ?? ($detail['tindak_lanjut'] ?? null);
        $submittedAt = AssessmentHelper::formatDateTime($src['submitted_at'] ?? $src['dikirim_pada'] ?? ($detail['submitted_at'] ?? null));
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
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-5 border-b border-outline-variant">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="font-code text-[12px] text-primary font-bold bg-soft-teal px-2.5 py-0.5 rounded border border-secondary/20">
                            <?php echo e($assessmentId); ?>

                        </span>
                        <span class="font-code text-[12px] text-text-muted"><?php echo e(AssessmentHelper::toText($src['form_id'] ?? ($detail['form_id'] ?? null))); ?></span>
                    </div>
                    <h2 class="font-headline text-headline-sm text-primary font-bold">
                        <?php echo e(AssessmentHelper::toText($src['judul'] ?? $src['form_judul'] ?? ($detail['form_judul'] ?? null), 'Laporan Self-Assessment')); ?>

                    </h2>
                </div>

                <?php if($peninjauNama !== ''): ?>
                    <div class="sm:text-right">
                        <span class="font-label text-[11px] text-text-muted uppercase tracking-wider block">Tenaga Kesehatan Peninjau</span>
                        <span class="font-label text-label-md text-primary font-semibold"><?php echo e($peninjauNama); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 bg-surface-container-low rounded-lg border border-outline-variant space-y-2">
                    <span class="font-label text-[11px] text-text-muted uppercase tracking-wider font-semibold block">Status Pengiriman (Submission)</span>
                    <div class="flex flex-wrap items-center gap-2">
                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $subStatus,'size' => 'md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($subStatus),'size' => 'md']); ?>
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
                    </div>
                    <p class="font-body text-body-sm text-text-muted">
                        <?php if($subStatus['kode'] === 'terkirim'): ?>
                            Dikirim pada <?php echo e($submittedAt); ?>.
                        <?php else: ?>
                            Formulir masih berstatus draf dan belum dikirimkan.
                        <?php endif; ?>
                    </p>
                </div>

                <div class="p-4 rounded-lg border space-y-2 <?php echo e($revStatus['kode'] === 'perlu_klarifikasi' ? 'bg-warning-container/25 border-warning/40' : ($revStatus['kode'] === 'sudah_ditinjau' ? 'bg-success-container/25 border-success/30' : 'bg-surface-container-low border-outline-variant')); ?>">
                    <span class="font-label text-[11px] uppercase tracking-wider font-semibold block <?php echo e($revStatus['kode'] === 'perlu_klarifikasi' ? 'text-warning' : 'text-text-muted'); ?>">
                        Status Peninjauan (Review)
                    </span>
                    <div class="flex flex-wrap items-center gap-2">
                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $revStatus,'size' => 'md']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($revStatus),'size' => 'md']); ?>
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
                    </div>
                    <?php if($pesanStatus !== ''): ?>
                        <p class="font-body text-body-sm text-on-surface leading-relaxed"><?php echo e($pesanStatus); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            
            <?php if($revStatus['kode'] === 'perlu_klarifikasi'): ?>
                <div class="p-4 rounded-lg bg-warning-container/40 border border-warning/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-warning text-[22px] shrink-0">contact_support</span>
                        <div>
                            <h3 class="font-label text-label-md text-warning font-bold">Petugas Meminta Klarifikasi Tambahan</h3>
                            <p class="font-body text-body-sm text-on-surface">Silakan buka halaman klarifikasi untuk membaca pertanyaan dan mengirim tanggapan Anda.</p>
                        </div>
                    </div>
                    <a href="<?php echo e(route('assessments.clarification', ['id' => $assessmentId])); ?>"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-warning text-on-warning rounded-md font-label text-label-sm font-semibold hover:bg-warning/90 transition shrink-0">
                        <span class="material-symbols-outlined text-[16px]">reply</span>
                        <span>Jawab Klarifikasi</span>
                    </a>
                </div>
            <?php endif; ?>

            <?php if(is_array($tindakLanjut) && !empty($tindakLanjut)): ?>
                <?php
                    $fuMeta = AssessmentHelper::followUpMeta($tindakLanjut['jenis'] ?? null);
                ?>
                <div class="p-4 rounded-lg bg-info-container/35 border border-info/35 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="font-label text-label-sm text-info font-bold uppercase tracking-wider">Tindak Lanjut Tersedia</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-label font-semibold border <?php echo e($fuMeta['classes']); ?>">
                                <?php echo e(AssessmentHelper::toText($tindakLanjut['jenis_label'] ?? null, $fuMeta['label'])); ?>

                            </span>
                        </div>
                        <p class="font-body text-body-sm text-on-surface"><?php echo e(AssessmentHelper::toText($tindakLanjut['arahan'] ?? $tindakLanjut['instruksi'] ?? null)); ?></p>
                    </div>
                    <a href="<?php echo e(route('assessments.follow-up', ['id' => $assessmentId])); ?>"
                       class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-primary text-on-primary rounded-md font-label text-label-sm font-semibold hover:bg-primary/90 transition shrink-0">
                        <span>Detail Tindak Lanjut</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            <?php endif; ?>
        </section>

        
        <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="font-headline text-headline-sm text-primary font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary text-[22px]">timeline</span>
                    <span>Kronologi Status (Timeline API)</span>
                </h3>
                <a href="<?php echo e(route('assessments.results', ['id' => $assessmentId])); ?>" class="font-label text-label-sm text-secondary hover:underline font-semibold">
                    Lihat Ringkasan Hasil →
                </a>
            </div>

            <?php if(count($timeline) > 0): ?>
                <div class="relative pl-7 sm:pl-8 space-y-5 before:absolute before:left-3 before:top-2 before:bottom-2 before:w-0.5 before:bg-outline-variant">
                    <?php $__currentLoopData = $timeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if(! is_array($event)): ?>
                            <?php continue; ?>
                        <?php endif; ?>
                        <?php
                            $isLatest = $idx === 0;
                            $rawEvType = $event['event'] ?? $event['kode'] ?? $event['tipe'] ?? null;
                            $evType = is_array($rawEvType)
                                ? AssessmentHelper::toText($rawEvType['kode'] ?? $rawEvType['code'] ?? $rawEvType)
                                : AssessmentHelper::toText($rawEvType);
                            $evTypeLower = strtolower($evType);
                            $evDeskripsi = AssessmentHelper::toText($event['deskripsi'] ?? null);
                            $evTitle = AssessmentHelper::toText(
                                $event['judul'] ?? $event['label'] ?? $event['deskripsi'] ?? $event['keterangan'] ?? null,
                                $evType !== '' ? ucwords(str_replace('_', ' ', $evType)) : 'Aktivitas Status'
                            );
                            $evDescRaw = $event['detail'] ?? $event['pesan'] ?? ($evDeskripsi !== '' && $evTitle !== $evDeskripsi ? $evDeskripsi : null);
                            $evDesc = AssessmentHelper::toText($evDescRaw);
                            $evTime = AssessmentHelper::formatDateTime($event['waktu'] ?? $event['created_at'] ?? $event['timestamp'] ?? null);
                            $evActor = AssessmentHelper::toText($event['aktor'] ?? $event['oleh'] ?? $event['actor'] ?? null);
                            $dotClass = match (true) {
                                str_contains($evTypeLower, 'klarifikasi_diminta') => 'bg-warning text-on-warning ring-warning-container',
                                str_contains($evTypeLower, 'tindak_lanjut') || str_contains($evTypeLower, 'selesai') => 'bg-success text-on-success ring-success-container',
                                str_contains($evTypeLower, 'ditinjau') => 'bg-info text-on-info ring-info-container',
                                default => $isLatest ? 'bg-secondary text-on-secondary ring-soft-teal' : 'bg-surface-container-high text-text-muted border border-outline ring-surface',
                            };
                        ?>
                        <div class="relative">
                            <div class="absolute -left-7 sm:-left-8 top-0.5 w-6 h-6 rounded-full flex items-center justify-center ring-4 <?php echo e($dotClass); ?>">
                                <span class="material-symbols-outlined text-[14px]">
                                    <?php echo e(str_contains($evTypeLower, 'klarifikasi') ? 'help' : (str_contains($evTypeLower, 'tindak_lanjut') ? 'verified' : 'check')); ?>

                                </span>
                            </div>
                            <div class="p-4 rounded-lg border <?php echo e($isLatest ? 'border-secondary/35 bg-soft-teal/20' : 'border-outline-variant bg-surface-container-low'); ?>">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h4 class="font-label text-label-md text-primary font-bold"><?php echo e($evTitle); ?></h4>
                                    <span class="font-code text-[11px] text-text-muted"><?php echo e($evTime); ?></span>
                                </div>
                                <?php if($evDesc !== ''): ?>
                                    <p class="font-body text-body-sm text-on-surface/85 mt-1 leading-relaxed"><?php echo e($evDesc); ?></p>
                                <?php endif; ?>
                                <?php if($evActor !== ''): ?>
                                    <span class="font-body text-[12px] text-text-muted block mt-1">Oleh: <?php echo e($evActor); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <p class="font-body text-body-sm text-text-muted">Belum ada catatan timeline pada respons API untuk laporan ini.</p>
            <?php endif; ?>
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
    <?php endif; ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/tracking/status.blade.php ENDPATH**/ ?>