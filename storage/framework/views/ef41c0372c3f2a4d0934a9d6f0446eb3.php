<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'icon' => 'inbox',
    'title' => 'Belum Ada Data',
    'description' => 'Data dari REST API Telehealth belum tersedia untuk ditampilkan.',
    'actionLabel' => null,
    'actionHref' => null,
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
    'icon' => 'inbox',
    'title' => 'Belum Ada Data',
    'description' => 'Data dari REST API Telehealth belum tersedia untuk ditampilkan.',
    'actionLabel' => null,
    'actionHref' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="bg-surface rounded-lg border border-outline-variant p-8 text-center space-y-3 card-subtle">
    <div class="mx-auto w-12 h-12 rounded-full bg-surface-container text-text-muted flex items-center justify-center">
        <span class="material-symbols-outlined text-[24px]"><?php echo e($icon); ?></span>
    </div>
    <div class="max-w-md mx-auto space-y-1">
        <h3 class="font-headline text-title-lg text-primary font-semibold"><?php echo e($title); ?></h3>
        <p class="font-body text-body-md text-text-muted leading-relaxed"><?php echo e($description); ?></p>
    </div>
    <?php if($actionLabel && $actionHref): ?>
        <div class="pt-2">
            <a href="<?php echo e($actionHref); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-secondary text-on-secondary font-label text-label-md font-semibold hover:bg-secondary/90 transition">
                <span><?php echo e($actionLabel); ?></span>
                <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
            </a>
        </div>
    <?php endif; ?>
</div>

<?php /**PATH C:\laragon\www\medikaku\resources\views/components/empty-state.blade.php ENDPATH**/ ?>