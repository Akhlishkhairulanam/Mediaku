<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'info', // info | warning
    'title' => 'Pemberitahuan Medis Penting',
    'message' => 'Hasil self-assessment bukan diagnosis medis, melainkan informasi awal untuk membantu proses peninjauan dokter sebelum konsultasi.',
    'extra' => null,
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
    'variant' => 'info', // info | warning
    'title' => 'Pemberitahuan Medis Penting',
    'message' => 'Hasil self-assessment bukan diagnosis medis, melainkan informasi awal untuk membantu proses peninjauan dokter sebelum konsultasi.',
    'extra' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $isWarning = $variant === 'warning';
?>

<div <?php echo e($attributes->merge([
    'class' => $isWarning
        ? 'p-4 bg-warning-container/70 rounded-xl border border-warning/35 flex items-start gap-3.5'
        : 'p-4 bg-soft-teal/45 rounded-xl border border-secondary/20 flex items-start gap-3.5',
])); ?>>
    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 <?php echo e($isWarning ? 'bg-warning text-on-warning' : 'bg-secondary text-on-secondary'); ?>">
        <span class="material-symbols-outlined text-[18px]">
            <?php echo e($isWarning ? 'warning' : 'info'); ?>

        </span>
    </div>
    <div class="space-y-0.5">
        <h4 class="font-headline text-label-md <?php echo e($isWarning ? 'text-warning' : 'text-primary'); ?> font-bold"><?php echo e($title); ?></h4>
        <p class="font-body text-body-sm text-on-surface/85 leading-relaxed"><?php echo e($message); ?></p>
        <?php if($extra): ?>
            <p class="font-body text-[12px] text-text-muted leading-relaxed pt-0.5"><?php echo e($extra); ?></p>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\medikaku\resources\views/components/medical-disclaimer.blade.php ENDPATH**/ ?>