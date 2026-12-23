@props([
    'status',
    'prefix' => null,
    'size' => 'sm', // sm | md
])

@php
    use App\Support\AssessmentHelper;

    $norm = AssessmentHelper::normalizeStatus($status);
    $style = AssessmentHelper::statusBadgeStyle($norm['kode']);
    $sizeClasses = $size === 'md'
        ? 'px-3.5 py-1 text-label-md gap-1.5'
        : 'px-2.5 py-0.5 text-[11px] gap-1';
    $iconSize = $size === 'md' ? 'text-[16px]' : 'text-[14px]';
@endphp

<span {{ $attributes->merge([
    'class' => "inline-flex items-center rounded-full font-label font-semibold border shadow-2xs {$sizeClasses} {$style['classes']}",
]) }} data-status-kode="{{ $norm['kode'] }}">
    <span class="material-symbols-outlined {{ $iconSize }}">{{ $style['icon'] }}</span>
    <span>@if($prefix)<span class="opacity-75 font-normal">{{ $prefix }}:</span> @endif{{ $norm['label'] }}</span>
</span>
