<?php $__env->startSection('title', 'Tanggapan Klarifikasi — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Klarifikasi'); ?>
<?php $__env->startSection('main_container_class', 'p-4 lg:p-8 max-w-3xl mx-auto space-y-6'); ?>

<?php $__env->startSection('header_left'); ?>
    <a href="<?php echo e(route('assessments.status', ['id' => $assessmentId])); ?>" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Status">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Tanggapan Klarifikasi Petugas</h1>
        <span class="font-code text-[12px] text-text-muted">ID Assessment: <?php echo e($assessmentId); ?></span>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        use App\Support\AssessmentHelper;

        $src = $statusData ?? $detail ?? [];
        $revStatus = AssessmentHelper::normalizeStatus($src['status_peninjauan'] ?? '');
        $apiFieldErrors = is_array(session('api_errors')) ? session('api_errors') : [];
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
        
        <section class="bg-surface rounded-lg border border-outline-variant p-5 card-subtle flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="font-label text-label-sm text-text-muted block">Rujukan Assessment:</span>
                <h2 class="font-headline text-title-lg text-primary font-bold">
                    <?php echo e($src['judul'] ?? $src['form_judul'] ?? 'Laporan Self-Assessment'); ?>

                </h2>
                <span class="font-code text-[12px] text-text-muted">ID: <?php echo e($assessmentId); ?></span>
            </div>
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
        </section>

        
        <?php if(count($pendingClarifications) > 0): ?>
            <?php $__currentLoopData = $pendingClarifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $cid = AssessmentHelper::toText($clr['id'] ?? $clr['cid'] ?? $clr['clarification_id'] ?? null);
                    $pertanyaan = AssessmentHelper::toText($clr['pertanyaan'] ?? $clr['question'] ?? $clr['pesan'] ?? null);
                    $peninjau = AssessmentHelper::toText($clr['peninjau'] ?? $clr['petugas'] ?? $clr['diminta_oleh'] ?? null, 'Tenaga Kesehatan Peninjau');
                    $waktu = AssessmentHelper::formatDateTime($clr['created_at'] ?? $clr['diminta_pada'] ?? null);
                    $qRef = AssessmentHelper::toText($clr['question_id'] ?? $clr['field'] ?? null);
                ?>

                <section class="bg-surface rounded-lg border-2 border-warning/45 p-6 card-subtle space-y-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-11 h-11 rounded-full bg-warning-container text-warning flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">contact_support</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="font-headline text-title-lg text-warning font-bold">Permintaan Klarifikasi (<?php echo e($cid); ?>)</h3>
                                <span class="font-code text-[11px] text-text-muted"><?php echo e($waktu); ?></span>
                            </div>
                            <p class="font-label text-label-sm text-text-muted mt-0.5">
                                Diminta oleh: <strong class="text-on-surface"><?php echo e($peninjau); ?></strong>
                                <?php if($qRef !== ''): ?>
                                    · Kolom terkait: <span class="font-code text-primary"><?php echo e($qRef); ?></span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>

                    <div class="p-4 bg-warning-container/25 rounded-lg border border-warning/30 font-body text-body-md text-on-surface leading-relaxed">
                        <?php echo e($pertanyaan); ?>

                    </div>

                    <form method="POST" action="<?php echo e(route('assessments.clarification.reply', ['id' => $assessmentId, 'cid' => $cid])); ?>" x-data="{ sending: false }" @submit="sending = true" class="space-y-4">
                        <?php echo csrf_field(); ?>
                        <div class="space-y-1.5">
                            <label for="jawaban_<?php echo e($cid); ?>" class="font-label text-label-md text-on-surface font-semibold block">
                                Tanggapan Anda Sebagai Pasien <span class="text-error">*</span>
                            </label>
                            <textarea
                                id="jawaban_<?php echo e($cid); ?>"
                                name="jawaban"
                                rows="4"
                                required
                                placeholder="Tuliskan jawaban klarifikasi secara jelas dan sesuai kondisi Anda saat ini..."
                                class="w-full p-3.5 bg-surface border border-outline rounded-lg font-body text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none"
                            ><?php echo e(old('jawaban')); ?></textarea>
                            <?php if(isset($apiFieldErrors['jawaban'])): ?>
                                <p class="font-body text-body-sm text-error font-medium">
                                    <?php echo e(is_array($apiFieldErrors['jawaban']) ? implode(', ', $apiFieldErrors['jawaban']) : $apiFieldErrors['jawaban']); ?>

                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="pt-2 border-t border-outline-variant flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                            <a href="<?php echo e(route('assessments.status', ['id' => $assessmentId])); ?>" class="inline-flex items-center justify-center px-4 py-2 rounded-md border border-outline text-text-muted hover:bg-surface-container font-label text-label-md transition">
                                Kembali ke Status
                            </a>
                            <button type="submit" :disabled="sending" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-md bg-primary text-on-primary hover:bg-primary/90 font-label text-label-md font-semibold transition disabled:opacity-60">
                                <span x-text="sending ? 'Mengirim Tanggapan...' : 'Kirim Tanggapan Klarifikasi'"></span>
                                <span class="material-symbols-outlined text-[18px]" x-show="!sending">send</span>
                            </button>
                        </div>
                    </form>
                </section>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php elseif(count($clarifications) === 0): ?>
            <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'mark_chat_read','title' => 'Tidak Ada Permintaan Klarifikasi','description' => 'Saat ini tidak ada pertanyaan klarifikasi dari petugas untuk laporan ini. Permintaan klarifikasi hanya muncul apabila petugas memintanya melalui dashboard peninjauan.','actionLabel' => 'Lihat Status & Timeline','actionHref' => route('assessments.status', ['id' => $assessmentId])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'mark_chat_read','title' => 'Tidak Ada Permintaan Klarifikasi','description' => 'Saat ini tidak ada pertanyaan klarifikasi dari petugas untuk laporan ini. Permintaan klarifikasi hanya muncul apabila petugas memintanya melalui dashboard peninjauan.','actionLabel' => 'Lihat Status & Timeline','actionHref' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('assessments.status', ['id' => $assessmentId]))]); ?>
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

        
        <?php
            $answeredClarifications = array_values(array_filter($clarifications, static function ($c) {
                return is_array($c) && AssessmentHelper::toText($c['jawaban'] ?? $c['jawaban_pasien'] ?? null) !== '';
            }));
        ?>
        <?php if(count($answeredClarifications) > 0): ?>
            <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-4">
                <h3 class="font-headline text-title-lg text-primary font-bold">Riwayat Klarifikasi yang Sudah Dijawab</h3>
                <div class="space-y-4">
                    <?php $__currentLoopData = $answeredClarifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ans): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-4 rounded-lg border border-success/30 bg-success-container/20 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-code text-[12px] text-primary font-bold"><?php echo e(AssessmentHelper::toText($ans['id'] ?? null, 'Klarifikasi')); ?></span>
                                <span class="px-2 py-0.5 rounded-full bg-success-container text-success font-label text-[11px] font-bold">Sudah Dijawab</span>
                            </div>
                            <p class="font-body text-body-sm text-text-muted"><strong>Pertanyaan petugas:</strong> <?php echo e(AssessmentHelper::toText($ans['pertanyaan'] ?? $ans['question'] ?? null)); ?></p>
                            <div class="p-3 bg-surface rounded-md border border-outline-variant font-body text-body-sm text-on-surface">
                                <strong class="text-secondary block text-[12px] mb-0.5">Jawaban Anda:</strong>
                                <?php echo e(AssessmentHelper::toText($ans['jawaban'] ?? $ans['jawaban_pasien'] ?? null)); ?>

                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/clarification/show.blade.php ENDPATH**/ ?>