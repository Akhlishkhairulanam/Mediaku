<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'status',
    'prefix' => null,
    'size' => 'sm', // sm | md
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
    'status',
    'prefix' => null,
    'size' => 'sm', // sm | md
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    use App\Support\AssessmentHelper;

    $norm = AssessmentHelper::normalizeStatus($status);
    $style = AssessmentHelper::statusBadgeStyle($norm['kode']);
    $sizeClasses = $size === 'md'
        ? 'px-3.5 py-1 text-label-md gap-1.5'
        : 'px-2.5 py-0.5 text-[11px] gap-1';
    $iconSize = $size === 'md' ? 'text-[16px]' : 'text-[14px]';
?>

<span <?php echo e($attributes->merge([
    'class' => "inline-flex items-center rounded-full font-label font-semibold border shadow-2xs {$sizeClasses} {$style['classes']}",
])); ?> data-status-kode="<?php echo e($norm['kode']); ?>">
    <span class="material-symbols-outlined <?php echo e($iconSize); ?>"><?php echo e($style['icon']); ?></span>
    <span><?php if($prefix): ?><span class="opacity-75 font-normal"><?php echo e($prefix); ?>:</span> <?php endif; ?><?php echo e($norm['label']); ?></span>
</span>
<?php /**PATH C:\laragon\www\medikaku\resources\views/components/status-badge.blade.php ENDPATH**/ ?>