<?php $__env->startSection('title', 'Peninjauan Jawaban Sebelum Pengiriman — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Periksa Jawaban'); ?>
<?php $__env->startSection('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6'); ?>

<?php $__env->startSection('header_left'); ?>
    <a href="<?php echo e(route('assessments.edit', ['id' => $assessmentId])); ?>" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Formulir">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Peninjauan Jawaban Sebelum Pengiriman</h1>
        <span class="font-code text-[12px] text-text-muted"><?php echo e($formId ?? ''); ?> · ID: <?php echo e($assessmentId); ?></span>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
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

    <?php if($form): ?>
        <div x-data="{ confirmOpen: false, submitting: false }" class="space-y-6">
            
            <section class="bg-surface rounded-lg border <?php echo e($isValid ? 'border-success/40' : 'border-warning/50'); ?> p-6 card-subtle space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <span class="font-label text-label-sm <?php echo e($isValid ? 'text-secondary' : 'text-warning'); ?> font-semibold uppercase tracking-wider block">
                            Status Validasi Resmi API
                        </span>
                        <h2 class="font-headline text-headline-sm text-primary font-bold mt-0.5">
                            <?php echo e($isValid ? 'Semua Pertanyaan Wajib Telah Terisi' : 'Masih Ada Bagian yang Perlu Dilengkapi'); ?>

                        </h2>
                        <p class="font-body text-body-sm text-text-muted mt-1">
                            <?php if($terisi !== null && $totalWajib !== null): ?>
                                <?php echo e($terisi); ?> dari <?php echo e($totalWajib); ?> pertanyaan wajib terisi.
                            <?php else: ?>
                                Periksa kembali seluruh ringkasan jawaban di bawah sebelum mengirim ke tenaga kesehatan.
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="flex items-center gap-3.5 shrink-0">
                        <div class="text-right">
                            <span class="font-headline text-headline-md <?php echo e($isValid ? 'text-success' : 'text-warning'); ?> font-bold block tabular-nums"><?php echo e($persen); ?>%</span>
                            <span class="font-label text-label-sm text-text-muted">Kelengkapan</span>
                        </div>
                        <div class="w-12 h-12 rounded-full <?php echo e($isValid ? 'bg-success-container text-success' : 'bg-warning-container text-warning'); ?> flex items-center justify-center">
                            <span class="material-symbols-outlined text-[26px]"><?php echo e($isValid ? 'task_alt' : 'pending_actions'); ?></span>
                        </div>
                    </div>
                </div>

                <?php if(count($validationErrors) > 0): ?>
                    <div class="p-4 rounded-md bg-warning-container/40 border border-warning/40 space-y-2">
                        <h3 class="font-label text-label-md text-warning font-bold">Masih ada yang perlu dilengkapi:</h3>
                        <ul class="space-y-1.5 font-body text-body-sm">
                            <?php $__currentLoopData = $validationErrors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fieldId => $errMsg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $targetStep = $questionStepMap[$fieldId] ?? 0;
                                    $msgText = is_array($errMsg) ? implode(', ', $errMsg) : (string) $errMsg;
                                ?>
                                <li class="flex items-center justify-between gap-2">
                                    <span class="text-on-warning-container">• <?php echo e($msgText); ?></span>
                                    <a href="<?php echo e(route('assessments.edit', ['id' => $assessmentId, 'step' => $targetStep])); ?>"
                                       class="font-label text-label-sm text-secondary hover:underline font-semibold shrink-0">
                                        Lengkapi →
                                    </a>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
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

            
            <?php $__currentLoopData = $visibleSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <section class="bg-surface rounded-lg border border-outline-variant p-5 lg:p-6 card-subtle">
                    <div class="flex items-center justify-between border-b border-outline-variant pb-3 mb-4 gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-full bg-soft-teal text-on-soft-teal font-bold text-label-sm flex items-center justify-center shrink-0">
                                <?php echo e($sec['kode']); ?>

                            </span>
                            <h3 class="font-headline text-title-lg text-primary font-bold"><?php echo e($sec['judul']); ?></h3>
                        </div>
                        <a href="<?php echo e(route('assessments.edit', ['id' => $assessmentId, 'step' => $sec['step_index']])); ?>"
                           class="inline-flex items-center gap-1 text-secondary hover:underline font-label text-label-sm font-semibold shrink-0">
                            <span class="material-symbols-outlined text-[15px]">edit</span>
                            <span>Ubah Jawaban</span>
                        </a>
                    </div>

                    <div class="divide-y divide-outline-variant/60 font-body text-body-sm">
                        <?php $__currentLoopData = $sec['visible_questions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $qid = $q['id'];
                                $rawVal = $answers[$qid] ?? null;
                                $formatted = AssessmentHelper::formatAnswerDisplay($q, $rawVal);
                                $hasErr = array_key_exists($qid, $validationErrors);
                            ?>
                            <div class="py-3 flex flex-col sm:flex-row sm:items-start justify-between gap-2 <?php echo e($hasErr ? 'bg-error-container/25 -mx-2 px-2 rounded' : ''); ?>">
                                <div class="sm:max-w-[50%]">
                                    <span class="text-text-muted"><?php echo e($q['label'] ?? $q['pertanyaan'] ?? $qid); ?></span>
                                    <?php if($hasErr): ?>
                                        <span class="block text-[12px] text-error font-medium mt-0.5">
                                            <?php echo e(is_array($validationErrors[$qid]) ? implode(', ', $validationErrors[$qid]) : $validationErrors[$qid]); ?>

                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="sm:text-right sm:max-w-[48%]">
                                    <?php if($formatted['state'] === 'empty'): ?>
                                        
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-surface-container text-text-muted italic text-[12px]">
                                            Belum diisi
                                        </span>
                                    <?php elseif($formatted['state'] === 'no'): ?>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded bg-surface-container-low border border-outline text-on-surface font-semibold">
                                            <?php echo e($formatted['text']); ?>

                                        </span>
                                    <?php elseif(count($formatted['items']) > 0): ?>
                                        <div class="flex flex-wrap sm:justify-end gap-1.5">
                                            <?php $__currentLoopData = $formatted['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="px-2.5 py-0.5 rounded bg-soft-teal/60 text-on-soft-teal font-semibold text-[12px]"><?php echo e($chip); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="font-semibold text-on-surface whitespace-pre-line"><?php echo e($formatted['text']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2 pb-10">
                <a href="<?php echo e(route('assessments.edit', ['id' => $assessmentId])); ?>"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-md border border-outline bg-surface text-on-surface hover:bg-surface-container font-label text-label-md font-semibold transition">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Kembali ke Formulir</span>
                </a>

                <button type="button"
                        @click="confirmOpen = true"
                        <?php echo e($isValid ? '' : 'disabled'); ?>

                        class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-md font-label text-label-md font-semibold transition <?php echo e($isValid ? 'bg-primary text-on-primary hover:bg-primary/90 cursor-pointer' : 'bg-surface-container-high text-text-muted cursor-not-allowed'); ?>">
                    <span>Kirim Formulir ke Tenaga Kesehatan</span>
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </div>

            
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
                                Laporan <span class="font-code font-semibold text-primary"><?php echo e($assessmentId); ?></span> akan dikirim ke server API Telehealth.
                            </p>
                        </div>
                    </header>

                    <div class="p-6 space-y-4">
                        <p class="font-body text-body-sm text-on-surface leading-relaxed">
                            Setelah dikirim, jawaban Anda <strong>tidak dapat diubah kembali</strong> dan status peninjauan akan beralih menjadi <em>Menunggu Peninjauan</em>.
                        </p>
                        <?php if (isset($component)) { $__componentOriginale80283a0f02374041d4b797f08a64f80 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale80283a0f02374041d4b797f08a64f80 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.medical-disclaimer','data' => ['variant' => 'warning','title' => 'Peringatan Medis','message' => 'Hasil self-assessment bukan diagnosis. Hasil ini merupakan informasi awal untuk membantu proses peninjauan dan konsultasi dokter.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('medical-disclaimer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'warning','title' => 'Peringatan Medis','message' => 'Hasil self-assessment bukan diagnosis. Hasil ini merupakan informasi awal untuk membantu proses peninjauan dan konsultasi dokter.']); ?>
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
                    </div>

                    <footer class="p-4 bg-surface-container-low border-t border-outline-variant flex items-center justify-end gap-3">
                        <button type="button" @click="confirmOpen = false" class="px-4 py-2 text-text-muted hover:bg-surface-container font-label text-label-md rounded-md transition">
                            Periksa Kembali
                        </button>
                        <form method="POST" action="<?php echo e(route('assessments.submit', ['id' => $assessmentId])); ?>" @submit="submitting = true">
                            <?php echo csrf_field(); ?>
                            <button type="submit" :disabled="submitting" class="inline-flex items-center gap-1.5 px-6 py-2.5 bg-primary text-on-primary font-label text-label-md rounded-md hover:bg-primary/90 transition font-semibold disabled:opacity-60">
                                <span x-text="submitting ? 'Mengirim...' : 'Ya, Kirim Sekarang'"></span>
                                <span class="material-symbols-outlined text-[18px]" x-show="!submitting">check</span>
                            </button>
                        </form>
                    </footer>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/assessments/review.blade.php ENDPATH**/ ?>