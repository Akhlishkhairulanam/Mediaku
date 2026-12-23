<?php $__env->startSection('title', 'Kuesioner Kecemasan (GAD-7) — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'GAD-7 (Bonus)'); ?>
<?php $__env->startSection('main_container_class', 'p-4 lg:p-8 max-w-4xl mx-auto space-y-6'); ?>

<?php $__env->startSection('header_left'); ?>
    <a href="<?php echo e(route('dashboard')); ?>" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Beranda">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Kuesioner Skrining Kecemasan (GAD-7)</h1>
        <span class="font-code text-[12px] text-text-muted">Kode: FRM-GAD7 · Fitur Tambahan (Bonus Assessment)</span>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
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

    <?php if($form && count($sections) > 0): ?>
        <?php
            $apiFieldErrors = is_array(session('api_errors')) ? session('api_errors') : [];
            $persetujuan = $form['persetujuan'] ?? null;
            $teksPersetujuan = is_array($persetujuan)
                ? (string) ($persetujuan['teks'] ?? $persetujuan['label'] ?? '')
                : (string) ($persetujuan ?? '');
        ?>

        
        <section class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="font-code text-[12px] bg-soft-teal text-on-soft-teal font-bold px-3 py-1 rounded-full border border-secondary/20">
                    <?php echo e($form['id'] ?? 'FRM-GAD7'); ?> · Generalized Anxiety Disorder (GAD-7)
                </span>
                <span class="font-label text-label-sm text-text-muted">Estimasi: <?php echo e($form['estimasi_waktu'] ?? '3–5 Menit'); ?></span>
            </div>

            <h2 class="font-headline text-headline-sm text-primary font-bold">
                <?php echo e($form['judul'] ?? 'Kenali Gejala dan Kesejahteraan Emosional Anda'); ?>

            </h2>
            <p class="font-body text-body-md text-on-surface/85 leading-relaxed">
                <?php echo e($form['deskripsi'] ?? 'Kuesioner ini memantau seberapa sering Anda terganggu oleh gejala kecemasan dalam 2 minggu terakhir. Jawablah sesuai pengalaman pribadi Anda.'); ?>

            </p>

            <?php if (isset($component)) { $__componentOriginale80283a0f02374041d4b797f08a64f80 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale80283a0f02374041d4b797f08a64f80 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.medical-disclaimer','data' => ['variant' => 'warning','title' => 'Keterbatasan Hasil (Bukan Diagnosis)','message' => 'Skor dan kategori GAD-7 dihitung langsung oleh server REST API Telehealth, bukan di browser. Hasil self-assessment bukan diagnosis klinis gangguan kecemasan.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('medical-disclaimer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'warning','title' => 'Keterbatasan Hasil (Bukan Diagnosis)','message' => 'Skor dan kategori GAD-7 dihitung langsung oleh server REST API Telehealth, bukan di browser. Hasil self-assessment bukan diagnosis klinis gangguan kecemasan.']); ?>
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
        </section>

        
        <form method="POST"
              action="<?php echo e(route('gad7.submit')); ?>"
              x-data="gad7Form({
                  sections: <?php echo \Illuminate\Support\Js::from($sections)->toHtml() ?>,
                  oldAnswers: <?php echo \Illuminate\Support\Js::from(old('answers', []))->toHtml() ?>,
                  initialErrors: <?php echo \Illuminate\Support\Js::from($apiFieldErrors)->toHtml() ?>,
                  initialAgreed: <?php echo \Illuminate\Support\Js::from((bool) old('persetujuan', false))->toHtml() ?>,
                  validateUrl: <?php echo \Illuminate\Support\Js::from(route('proxy.forms.validate', ['formId' => 'FRM-GAD7']))->toHtml() ?>,
                  csrfToken: <?php echo \Illuminate\Support\Js::from(csrf_token())->toHtml() ?>,
              })"
              @submit="submitting = true"
              class="space-y-6">
            <?php echo csrf_field(); ?>

            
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
                <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $secIdx => $sec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div x-show="isSectionVisible(sections[<?php echo e($secIdx); ?>])" class="space-y-6">
                        <?php if(count($sections) > 1): ?>
                            <div class="border-b border-outline-variant pb-3">
                                <h3 class="font-headline text-title-lg text-primary font-bold"><?php echo e($sec['judul']); ?></h3>
                                <?php if(!empty($sec['deskripsi'])): ?>
                                    <p class="font-body text-body-sm text-text-muted mt-0.5"><?php echo e($sec['deskripsi']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="space-y-6">
                            <?php $__currentLoopData = $sec['questions']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $qid = (string) ($q['id'] ?? 'q_' . $idx);
                                    $required = (bool) ($q['required'] ?? $q['wajib'] ?? false);
                                    $options = \App\Support\AssessmentHelper::extractOptions($q);
                                    $oldVal = old("answers.{$qid}");
                                    $fieldErr = $apiFieldErrors[$qid] ?? null;
                                ?>
                                <div x-show="isQuestionVisible(sections[<?php echo e($secIdx); ?>].questions[<?php echo e($idx); ?>])"
                                     class="space-y-3 pb-6 border-b border-outline-variant/60 last:border-b-0 last:pb-0">
                                    <label class="font-label text-label-md text-on-surface font-semibold block leading-relaxed">
                                        <?php echo e($idx + 1); ?>. <?php echo e($q['label'] ?? $q['pertanyaan'] ?? $qid); ?>

                                        <?php if($required): ?>
                                            <span class="text-error">*</span>
                                        <?php else: ?>
                                            <span class="font-normal text-text-muted text-[12px]">(Opsional)</span>
                                        <?php endif; ?>
                                    </label>

                                    <?php if(count($options) > 0): ?>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                                            <?php $__currentLoopData = $options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $optVal = is_array($opt) ? ($opt['value'] ?? $opt['kode'] ?? $opt['id'] ?? '') : $opt;
                                                    $optLabel = is_array($opt) ? ($opt['label'] ?? $opt['teks'] ?? (string) $optVal) : (string) $opt;
                                                    $isChecked = $oldVal !== null && (string) $oldVal === (string) $optVal;
                                                ?>
                                                <label class="flex items-center gap-2.5 p-3 border rounded-md cursor-pointer transition hover:bg-surface-container-low has-[:checked]:border-2 has-[:checked]:border-secondary has-[:checked]:bg-soft-teal/30 border-outline-variant">
                                                    <input type="radio"
                                                           name="answers[<?php echo e($qid); ?>]"
                                                           value="<?php echo e($optVal); ?>"
                                                           x-model="answers['<?php echo e($qid); ?>']"
                                                           @change="clearError('<?php echo e($qid); ?>')"
                                                           <?php echo e($isChecked ? 'checked' : ''); ?>

                                                           class="w-4 h-4 text-secondary focus:ring-secondary border-outline shrink-0">
                                                    <span class="font-body text-body-sm text-on-surface"><?php echo e($optLabel); ?></span>
                                                </label>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php else: ?>
                                        <input type="text"
                                               name="answers[<?php echo e($qid); ?>]"
                                               value="<?php echo e($oldVal); ?>"
                                               x-model="answers['<?php echo e($qid); ?>']"
                                               @input="clearError('<?php echo e($qid); ?>')"
                                               class="w-full px-3.5 py-2.5 bg-surface border border-outline rounded-md font-body text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none">
                                    <?php endif; ?>

                                    <p x-show="errors['<?php echo e($qid); ?>']" x-cloak class="flex items-center gap-1.5 font-body text-body-sm text-error font-medium" role="alert">
                                        <span class="material-symbols-outlined text-[16px]">error</span>
                                        <span x-text="errors['<?php echo e($qid); ?>']"></span>
                                    </p>
                                    <?php if($fieldErr): ?>
                                        <noscript>
                                            <p class="flex items-center gap-1.5 font-body text-body-sm text-error font-medium">
                                                <span class="material-symbols-outlined text-[16px]">error</span>
                                                <span><?php echo e(is_array($fieldErr) ? implode(', ', $fieldErr) : $fieldErr); ?></span>
                                            </p>
                                        </noscript>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <div class="pt-4 border-t border-outline-variant">
                    <label class="flex items-start gap-3 p-4 rounded-md border-2 transition cursor-pointer"
                           :class="agreed ? 'border-secondary bg-soft-teal/25' : 'border-outline-variant bg-surface hover:bg-surface-container-low'">
                        <input type="checkbox" name="persetujuan" value="1" x-model="agreed" class="w-4 h-4 rounded text-secondary focus:ring-secondary border-outline mt-0.5">
                        <div class="flex-1">
                            <span class="font-label text-label-md text-primary font-semibold block leading-snug">
                                <?php echo e($teksPersetujuan !== '' ? $teksPersetujuan : 'Saya menyetujui pengiriman jawaban kuesioner GAD-7 ini untuk persiapan konsultasi dan memahami bahwa hasilnya bukan diagnosis medis.'); ?>

                                <span class="text-error">*</span>
                            </span>
                            <span class="font-body text-[12px] text-text-muted block mt-1">
                                Centang persetujuan terlebih dahulu untuk mengaktifkan tombol Simpan Draf atau Kirim Jawaban.
                            </span>
                        </div>
                    </label>
                    <?php $__errorArgs = ['persetujuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="font-body text-body-sm text-error mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </section>

            
            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2 pb-10">
                <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-md border border-outline text-text-muted hover:bg-surface-container font-label text-label-md transition">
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
    <?php elseif(!$apiError): ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'psychology','title' => 'Formulir GAD-7 Tidak Tersedia','description' => 'Tidak dapat mengambil definisi kuesioner FRM-GAD7 dari REST API.','actionLabel' => 'Kembali ke Beranda','actionHref' => route('dashboard')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'psychology','title' => 'Formulir GAD-7 Tidak Tersedia','description' => 'Tidak dapat mengambil definisi kuesioner FRM-GAD7 dari REST API.','actionLabel' => 'Kembali ke Beranda','actionHref' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('dashboard'))]); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/assessments/gad7.blade.php ENDPATH**/ ?>