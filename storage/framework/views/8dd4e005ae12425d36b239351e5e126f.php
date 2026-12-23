<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'error', // App\Services\ApiResponse
    'retryUrl' => null,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'error', // App\Services\ApiResponse
    'retryUrl' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if($error): ?>
    <?php
        $isConnection = $error->isConnectionError;
        $isAuth = $error->isAuthError();
        $isConflict = $error->isConflict();
        $badgeText = $isConnection ? 'Koneksi API Gagal' : 'HTTP ' . $error->status;
    ?>
    <div class="bg-surface rounded-lg border-2 <?php echo e($isAuth ? 'border-warning/50' : 'border-error/40'); ?> p-5 card-subtle space-y-3" role="alert">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg <?php echo e($isAuth ? 'bg-warning-container text-warning' : 'bg-error-container text-error'); ?> flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">
                        <?php echo e($isConnection ? 'wifi_off' : ($isAuth ? 'key_off' : ($isConflict ? 'lock' : 'error'))); ?>

                    </span>
                </div>
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-headline text-title-lg <?php echo e($isAuth ? 'text-warning' : 'text-error'); ?> font-bold">
                            <?php if($isConnection): ?>
                                Server API Telehealth Tidak Dapat Dijangkau
                            <?php elseif($isAuth): ?>
                                Autentikasi API Diperlukan
                            <?php elseif($error->isForbidden()): ?>
                                Akses Ditolak oleh API
                            <?php elseif($error->isNotFound()): ?>
                                Data Tidak Ditemukan
                            <?php elseif($isConflict): ?>
                                Konflik Status Laporan
                            <?php elseif($error->isValidationError()): ?>
                                Validasi Data API Gagal
                            <?php else: ?>
                                Permintaan ke API Tidak Berhasil
                            <?php endif; ?>
                        </h3>
                        <span class="font-code text-[11px] px-2 py-0.5 rounded <?php echo e($isAuth ? 'bg-warning-container text-warning' : 'bg-error-container text-error'); ?> font-semibold">
                            <?php echo e($badgeText); ?>

                        </span>
                    </div>
                    <p class="font-body text-body-md text-on-surface/85 leading-relaxed"><?php echo e($error->message); ?></p>
                    <?php if($isConnection): ?>
                        <p class="font-body text-body-sm text-text-muted">
                            MedikaKu tidak mengubah status atau mengarang data secara lokal saat API tidak tersedia.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="<?php echo e($retryUrl ?? url()->full()); ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md border border-outline bg-surface hover:bg-surface-container text-primary font-label text-label-sm font-semibold transition">
                    <span class="material-symbols-outlined text-[16px]">refresh</span>
                    <span>Coba Lagi</span>
                </a>
                <?php if($isAuth || $isConnection): ?>
                    <a href="<?php echo e(route('settings.index')); ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-secondary text-on-secondary hover:bg-secondary/90 font-label text-label-sm font-semibold transition">
                        <span class="material-symbols-outlined text-[16px]">tune</span>
                        <span>Pengaturan API</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php /**PATH C:\laragon\www\medikaku\resources\views/components/api-error-banner.blade.php ENDPATH**/ ?>