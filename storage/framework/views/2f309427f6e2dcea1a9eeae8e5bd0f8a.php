<?php $__env->startSection('title', 'Pengiriman Berhasil — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Pengiriman Berhasil'); ?>
<?php $__env->startSection('main_container_class', 'p-4 lg:p-8 max-w-2xl mx-auto flex items-center justify-center'); ?>

<?php $__env->startSection('header_left'); ?>
    <h1 class="font-headline text-headline-sm text-primary font-bold">Konfirmasi Pengiriman</h1>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        use App\Support\AssessmentHelper;

        $src = $statusData ?? $assessment ?? [];
        $subStatus = AssessmentHelper::normalizeStatus($src['status_pengiriman'] ?? 'terkirim');
        $revStatus = AssessmentHelper::normalizeStatus($src['status_peninjauan'] ?? 'menunggu_peninjauan');
        $submittedAt = AssessmentHelper::formatDateTime($src['submitted_at'] ?? $src['dikirim_pada'] ?? $src['updated_at'] ?? null);
        $pesanStatus = AssessmentHelper::toText($src['pesan_status'] ?? $src['pesan'] ?? null, 'Dokter pemeriksa akan meninjau jawaban Anda sebelum sesi konsultasi dimulai. Pantau perkembangan status secara berkala.');
    ?>

    <div class="w-full bg-surface rounded-lg border border-outline-variant p-6 lg:p-8 text-center space-y-6 card-subtle">
        <div class="mx-auto w-20 h-20 rounded-full bg-success-container text-success flex items-center justify-center ring-8 ring-success-container/40">
            <span class="material-symbols-outlined text-[42px]">task_alt</span>
        </div>

        <div class="space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-label-sm bg-success-container text-success font-semibold border border-success/30">
                <span class="material-symbols-outlined text-[16px]">verified</span>
                <span>Pengiriman Diterima Server API</span>
            </span>
            <h2 class="font-headline text-headline-md text-primary font-bold">Formulir Anda Telah Diterima</h2>
            <p class="font-body text-body-md text-text-muted leading-relaxed">
                Terima kasih telah melengkapi data self-assessment pra-konsultasi. Jawaban Anda kini tercatat pada sistem Telehealth dan tidak dapat diubah lagi.
            </p>
        </div>

        <div class="p-5 bg-surface-container-low rounded-lg border border-outline-variant text-left space-y-3.5">
            <div class="flex items-center justify-between pb-2.5 border-b border-outline-variant gap-3">
                <span class="font-label text-label-sm text-text-muted">Nomor / ID Assessment:</span>
                <span class="font-code text-code-md text-primary font-bold"><?php echo e($assessmentId); ?></span>
            </div>

            <div class="flex items-center justify-between pb-2.5 border-b border-outline-variant gap-3">
                <span class="font-label text-label-sm text-text-muted">Waktu Pengiriman:</span>
                <span class="font-body text-body-sm text-on-surface font-semibold"><?php echo e($submittedAt); ?></span>
            </div>

            <div class="flex items-center justify-between pb-2.5 border-b border-outline-variant gap-3">
                <span class="font-label text-label-sm text-text-muted">Status Pengiriman:</span>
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
            </div>

            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-sm text-text-muted">Status Peninjauan:</span>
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
            </div>
        </div>

        <div class="p-4 bg-info-container/50 border border-info/30 rounded-lg text-left flex items-start gap-3">
            <span class="material-symbols-outlined text-info text-[20px] shrink-0 mt-0.5">info</span>
            <p class="font-body text-body-sm text-on-surface leading-relaxed"><?php echo e($pesanStatus); ?></p>
        </div>

        <div class="pt-2 flex flex-col sm:flex-row gap-3">
            <a href="<?php echo e(route('assessments.results', ['id' => $assessmentId])); ?>"
               class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-5 rounded-md bg-secondary text-on-secondary font-label text-label-md font-semibold hover:bg-secondary/90 transition">
                <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                <span>Lihat Hasil Assessment</span>
            </a>

            <a href="<?php echo e(route('assessments.status', ['id' => $assessmentId])); ?>"
               class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-5 rounded-md border border-outline text-primary hover:bg-surface-container font-label text-label-md font-semibold transition">
                <span class="material-symbols-outlined text-[18px]">timeline</span>
                <span>Pantau Status &amp; Timeline</span>
            </a>
        </div>

        <div>
            <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex items-center gap-1.5 font-label text-label-sm text-text-muted hover:text-primary transition">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke Beranda Pasien</span>
            </a>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/assessments/success.blade.php ENDPATH**/ ?>