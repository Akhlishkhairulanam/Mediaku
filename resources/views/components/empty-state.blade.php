@props([
    'icon' => 'inbox',
    'title' => 'Belum Ada Data',
    'description' => 'Data dari REST API Telehealth belum tersedia untuk ditampilkan.',
    'actionLabel' => null,
    'actionHref' => null,
])

<div class="bg-surface rounded-lg border border-outline-variant p-8 text-center space-y-3 card-subtle">
    <div class="mx-auto w-12 h-12 rounded-full bg-surface-container text-text-muted flex items-center justify-center">
        <span class="material-symbols-outlined text-[24px]">{{ $icon }}</span>
    </div>
    <div class="max-w-md mx-auto space-y-1">
        <h3 class="font-headline text-title-lg text-primary font-semibold">{{ $title }}</h3>
        <p class="font-body text-body-md text-text-muted leading-relaxed">{{ $description }}</p>
    </div>
    @if($actionLabel && $actionHref)
        <div class="pt-2">
            <a href="{{ $actionHref }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-secondary text-on-secondary font-label text-label-md font-semibold hover:bg-secondary/90 transition">
                <span>{{ $actionLabel }}</span>
                <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
            </a>
        </div>
    @endif
</div>

