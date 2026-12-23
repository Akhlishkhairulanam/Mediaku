<?php $__env->startSection('title', 'Beranda Pasien (Mobile) — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'MedikaKu Mobile'); ?>
<?php $__env->startSection('main_container_class', 'p-4 max-w-md mx-auto space-y-4'); ?>

<?php $__env->startSection('header_left'); ?>
    <a href="<?php echo e(route('dashboard')); ?>" class="p-1.5 text-text-muted hover:text-primary hover:bg-surface-container rounded-lg transition" aria-label="Kembali">
        <span class="material-symbols-outlined text-[19px]">arrow_back</span>
    </a>
    <div>
        <h1 class="font-headline text-headline-sm text-primary font-bold">Beranda Mobile MedikaKu</h1>
        <span class="font-body text-body-sm text-text-muted">Tata letak ringkas perangkat seluler</span>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $patientName = (string) ($patient['nama'] ?? $patient['name'] ?? "Akun {$activePatientId}");
        $patientRm = (string) ($patient['no_rm'] ?? $patient['rm'] ?? $activePatientId);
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

    <section class="rounded-2xl bg-gradient-to-br from-primary to-secondary text-white p-5 space-y-2 card-elevated">
        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] bg-white/15 font-semibold">
            <span class="material-symbols-outlined text-[13px]">health_and_safety</span>
            <span>MedikaKu Pra-Konsultasi</span>
        </span>
        <h2 class="font-headline font-bold text-[18px]">Halo, <?php echo e($patientName); ?></h2>
        <p class="font-code text-indigo-200 text-[11px]"><?php echo e($patientRm); ?></p>
        <p class="font-body text-indigo-100 text-[12px] leading-relaxed">
            Lengkapi laporan self-assessment sebelum sesi konsultasi daring dimulai.
        </p>
    </section>

    <div class="grid grid-cols-3 gap-2.5">
        <div class="bg-surface p-3 rounded-xl border border-outline-variant text-center card-subtle">
            <span class="font-label text-[10px] text-text-muted block">Total</span>
            <span class="font-headline text-headline-sm text-primary font-bold tabular-nums"><?php echo e($stats['total']); ?></span>
        </div>
        <div class="bg-surface p-3 rounded-xl border border-warning/40 text-center card-subtle">
            <span class="font-label text-[10px] text-warning font-semibold block">Klarifikasi</span>
            <span class="font-headline text-headline-sm text-warning font-bold tabular-nums"><?php echo e($stats['perlu_klarifikasi']); ?></span>
        </div>
        <div class="bg-surface p-3 rounded-xl border border-outline-variant text-center card-subtle">
            <span class="font-label text-[10px] text-success font-semibold block">Ditinjau</span>
            <span class="font-headline text-headline-sm text-success font-bold tabular-nums"><?php echo e($stats['sudah_ditinjau']); ?></span>
        </div>
    </div>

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

    <section class="space-y-3">
        <h3 class="font-headline text-primary font-bold text-[15px]">Formulir Tersedia</h3>

        <article class="bg-surface rounded-2xl border border-outline-variant p-4 space-y-3 card-subtle">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-0.5 rounded-full font-code text-[11px] bg-soft-teal text-on-soft-teal font-bold">FRM-KELUHAN</span>
                <span class="px-2 py-0.5 rounded-full font-label text-[10px] bg-error-container text-error font-bold">WAJIB</span>
            </div>
            <h4 class="font-headline text-primary font-bold text-[15px]">Formulir Keluhan Pasien Pra-Konsultasi</h4>
            <a href="<?php echo e(route('forms.instructions', ['formId' => 'FRM-KELUHAN'])); ?>" class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 bg-secondary text-on-secondary rounded-xl font-label text-label-md font-semibold">
                <span>Mulai Assessment</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </article>

        <article class="bg-surface rounded-2xl border border-outline-variant p-4 space-y-3 card-subtle">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-0.5 rounded-full font-code text-[11px] bg-info-container text-info font-bold">FRM-GAD7</span>
                <span class="px-2 py-0.5 rounded-full font-label text-[10px] bg-surface-container text-text-muted font-semibold">BONUS</span>
            </div>
            <h4 class="font-headline text-primary font-bold text-[15px]">Kuesioner Kecemasan (GAD-7)</h4>
            <a href="<?php echo e(route('gad7.show')); ?>" class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 border border-secondary/40 text-secondary rounded-xl font-label text-label-md font-semibold">
                <span>Isi Kuesioner</span>
                <span class="material-symbols-outlined text-[16px]">psychology</span>
            </a>
        </article>
    </section>

    <?php if($pendingClarification): ?>
        <section class="p-3.5 bg-warning-container/40 border border-warning/40 rounded-xl flex items-center justify-between gap-3">
            <div class="flex items-start gap-2.5">
                <span class="material-symbols-outlined text-warning text-[20px] shrink-0 mt-0.5">help</span>
                <div>
                    <h4 class="font-label text-label-sm text-warning font-bold">Tanggapan Diperlukan</h4>
                    <p class="font-body text-text-muted text-[12px]">Laporan <?php echo e($pendingClarification['id'] ?? ''); ?> menunggu klarifikasi.</p>
                </div>
            </div>
            <a href="<?php echo e(route('assessments.clarification', ['id' => $pendingClarification['id']])); ?>" class="px-3 py-1.5 bg-warning text-on-warning font-label text-[11px] font-bold rounded-lg shrink-0">Jawab</a>
        </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/dashboard/mobile.blade.php ENDPATH**/ ?>