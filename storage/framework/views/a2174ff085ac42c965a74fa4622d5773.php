<?php $__env->startSection('title', 'Petunjuk & Persetujuan — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Petunjuk & Persetujuan'); ?>
<?php $__env->startSection('main_container_class', 'p-4 lg:p-8 max-w-3xl mx-auto space-y-6'); ?>

<?php $__env->startSection('header_left'); ?>
    <a href="<?php echo e(route('dashboard')); ?>" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-md transition" aria-label="Kembali ke Beranda">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Petunjuk &amp; Persetujuan Medis</h1>
        <span class="font-body text-body-sm text-text-muted">Persetujuan Pasien Sebelum Memulai Pengisian</span>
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

    <?php if($form): ?>
        <?php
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
        ?>

        
        <section class="bg-surface rounded-lg border border-outline-variant p-6 space-y-4 card-subtle">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded font-code text-[12px] bg-soft-teal text-on-soft-teal font-bold border border-secondary/20">
                    <?php echo e($formId); ?>

                </span>
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded font-label text-[11px] <?php echo e(strtoupper($formId) === 'FRM-KELUHAN' ? 'bg-error-container text-error border-error/20' : 'bg-surface-container text-text-muted border-outline-variant'); ?> font-bold border">
                    <?php echo e(strtoupper($formId) === 'FRM-KELUHAN' ? 'WAJIB SEBELUM KONSULTASI' : 'OPSIONAL (BONUS)'); ?>

                </span>
            </div>

            <div>
                <h2 class="font-headline text-headline-md text-primary font-bold"><?php echo e($judul); ?></h2>
                <?php if($deskripsi !== ''): ?>
                    <p class="font-body text-body-md text-text-muted mt-1 leading-relaxed"><?php echo e($deskripsi); ?></p>
                <?php endif; ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-4 border-t border-outline-variant">
                <div class="p-3 bg-surface-container-low rounded-md border border-outline-variant">
                    <span class="font-label text-[11px] text-text-muted block font-medium">Estimasi Waktu:</span>
                    <strong class="font-body text-body-sm text-primary"><?php echo e($estimasi); ?></strong>
                </div>
                <div class="p-3 bg-surface-container-low rounded-md border border-outline-variant">
                    <span class="font-label text-[11px] text-text-muted block font-medium">Periode Pelaporan:</span>
                    <strong class="font-body text-body-sm text-primary"><?php echo e($periode); ?></strong>
                </div>
                <div class="p-3 bg-surface-container-low rounded-md border border-outline-variant">
                    <span class="font-label text-[11px] text-text-muted block font-medium">Struktur Formulir:</span>
                    <strong class="font-body text-body-sm text-primary"><?php echo e(count($sections)); ?> Bagian Bertahap</strong>
                </div>
            </div>
        </section>

        
        <?php if (isset($component)) { $__componentOriginale80283a0f02374041d4b797f08a64f80 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale80283a0f02374041d4b797f08a64f80 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.medical-disclaimer','data' => ['variant' => 'warning','title' => 'Pernyataan Medis Penting','message' => $keterbatasan,'extra' => 'Jika mengalami kondisi gawat darurat (sesak napas parah, nyeri dada hebat, atau penurunan kesadaran), segera hubungi fasilitas gawat darurat (UGD) terdekat.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('medical-disclaimer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['variant' => 'warning','title' => 'Pernyataan Medis Penting','message' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($keterbatasan),'extra' => 'Jika mengalami kondisi gawat darurat (sesak napas parah, nyeri dada hebat, atau penurunan kesadaran), segera hubungi fasilitas gawat darurat (UGD) terdekat.']); ?>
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

        
        <section class="bg-surface rounded-lg border border-outline-variant p-6 space-y-4 card-subtle">
            <h3 class="font-headline text-headline-sm text-primary font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary text-[20px]">checklist</span>
                <span>Petunjuk Pengisian Formulir</span>
            </h3>

            <?php if(is_array($petunjuk) && count($petunjuk) > 0): ?>
                <div class="space-y-3 font-body text-body-sm text-on-surface">
                    <?php $__currentLoopData = array_values($petunjuk); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="p-3 bg-surface-container-low rounded-md border border-outline-variant flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-surface-container text-primary font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5 border border-outline-variant"><?php echo e($idx + 1); ?></span>
                            <p class="leading-relaxed"><?php echo e(is_array($item) ? ($item['teks'] ?? $item['text'] ?? json_encode($item)) : $item); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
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
            <?php endif; ?>
        </section>

        
        <form method="POST" action="<?php echo e(route('forms.start', ['formId' => $formId])); ?>" x-data="{ agreed: false, submitting: false }" @submit="submitting = true" class="space-y-6">
            <?php echo csrf_field(); ?>

            <section class="bg-surface rounded-lg border border-outline-variant p-6 space-y-4 card-subtle">
                <h3 class="font-headline text-headline-sm text-primary font-semibold flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary text-[20px]">gavel</span>
                    <span>Pernyataan Persetujuan Pasien (Informed Consent)</span>
                </h3>

                <?php if($detailPersetujuan !== ''): ?>
                    <div class="p-3.5 bg-surface-container-low rounded-md border border-outline-variant text-text-muted font-body text-body-sm leading-relaxed">
                        <?php echo e($detailPersetujuan); ?>

                    </div>
                <?php else: ?>
                    <div class="p-3.5 bg-surface-container-low rounded-md border border-outline-variant text-text-muted font-body text-body-sm leading-relaxed space-y-2">
                        <p>Dengan melanjutkan pengisian formulir ini, saya menyatakan bahwa informasi kesehatan, riwayat penyakit, gejala, dan data pendukung yang saya sampaikan sesuai dengan kondisi saat ini.</p>
                        <p>Data yang saya isi digunakan untuk persiapan konsultasi, hanya dapat diakses oleh tenaga kesehatan yang berwenang, dan hasilnya bukan diagnosis.</p>
                    </div>
                <?php endif; ?>

                <label class="flex items-start gap-3 p-4 rounded-md border-2 transition cursor-pointer"
                       :class="agreed ? 'border-secondary bg-soft-teal/25' : 'border-outline-variant bg-surface hover:bg-surface-container-low'">
                    <input type="checkbox" name="persetujuan" value="1" x-model="agreed"
                           class="w-4 h-4 rounded text-secondary focus:ring-secondary border-outline mt-0.5">
                    <div class="flex-1">
                        <span class="font-label text-label-md text-primary font-semibold block leading-snug">
                            <?php echo e($teksPersetujuan !== '' ? $teksPersetujuan : 'Saya memahami bahwa data yang saya isi digunakan untuk persiapan konsultasi, hanya dapat diakses oleh petugas yang berwenang, dan hasilnya bukan diagnosis.'); ?>

                            <span class="text-error">*</span>
                        </span>
                        <span class="font-body text-[12px] text-text-muted block mt-1">
                            Wajib dicentang sebelum sistem membuat draf self-assessment baru pada server API.
                        </span>
                    </div>
                </label>

                <?php $__errorArgs = ['persetujuan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="font-body text-body-sm text-error font-medium"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </section>

            
            <div class="flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3 pt-2 pb-8">
                <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-md border border-outline text-text-muted hover:text-primary hover:bg-surface-container font-label text-label-md transition">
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
    <?php elseif(!$apiError): ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'description','title' => 'Definisi Formulir Tidak Tersedia','description' => 'Tidak dapat memuat petunjuk dan persetujuan formulir dari API.','actionLabel' => 'Kembali ke Beranda','actionHref' => route('dashboard')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'description','title' => 'Definisi Formulir Tidak Tersedia','description' => 'Tidak dapat memuat petunjuk dan persetujuan formulir dari API.','actionLabel' => 'Kembali ke Beranda','actionHref' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('dashboard'))]); ?>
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


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/assessments/instructions.blade.php ENDPATH**/ ?>