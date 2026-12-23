@props([
    'variant' => 'info', // info | warning
    'title' => 'Pemberitahuan Medis Penting',
    'message' => 'Hasil self-assessment bukan diagnosis medis, melainkan informasi awal untuk membantu proses peninjauan dokter sebelum konsultasi.',
    'extra' => null,
])

@php
    $isWarning = $variant === 'warning';
@endphp

<div {{ $attributes->merge([
    'class' => $isWarning
        ? 'p-4 bg-warning-container/70 rounded-xl border border-warning/35 flex items-start gap-3.5'
        : 'p-4 bg-soft-teal/45 rounded-xl border border-secondary/20 flex items-start gap-3.5',
]) }}>
    <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isWarning ? 'bg-warning text-on-warning' : 'bg-secondary text-on-secondary' }}">
        <span class="material-symbols-outlined text-[18px]">
            {{ $isWarning ? 'warning' : 'info' }}
        </span>
    </div>
    <div class="space-y-0.5">
        <h4 class="font-headline text-label-md {{ $isWarning ? 'text-warning' : 'text-primary' }} font-bold">{{ $title }}</h4>
        <p class="font-body text-body-sm text-on-surface/85 leading-relaxed">{{ $message }}</p>
        @if($extra)
            <p class="font-body text-[12px] text-text-muted leading-relaxed pt-0.5">{{ $extra }}</p>
        @endif
    </div>
</div>
