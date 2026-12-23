@props([
    'error', // App\Services\ApiResponse
    'retryUrl' => null,
])

@if($error)
    @php
        $isConnection = $error->isConnectionError;
        $isAuth = $error->isAuthError();
        $isConflict = $error->isConflict();
        $badgeText = $isConnection ? 'Koneksi API Gagal' : 'HTTP ' . $error->status;
    @endphp
    <div class="bg-surface rounded-lg border-2 {{ $isAuth ? 'border-warning/50' : 'border-error/40' }} p-5 card-subtle space-y-3" role="alert">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-lg {{ $isAuth ? 'bg-warning-container text-warning' : 'bg-error-container text-error' }} flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[22px]">
                        {{ $isConnection ? 'wifi_off' : ($isAuth ? 'key_off' : ($isConflict ? 'lock' : 'error')) }}
                    </span>
                </div>
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-headline text-title-lg {{ $isAuth ? 'text-warning' : 'text-error' }} font-bold">
                            @if($isConnection)
                                Server API Telehealth Tidak Dapat Dijangkau
                            @elseif($isAuth)
                                Autentikasi API Diperlukan
                            @elseif($error->isForbidden())
                                Akses Ditolak oleh API
                            @elseif($error->isNotFound())
                                Data Tidak Ditemukan
                            @elseif($isConflict)
                                Konflik Status Laporan
                            @elseif($error->isValidationError())
                                Validasi Data API Gagal
                            @else
                                Permintaan ke API Tidak Berhasil
                            @endif
                        </h3>
                        <span class="font-code text-[11px] px-2 py-0.5 rounded {{ $isAuth ? 'bg-warning-container text-warning' : 'bg-error-container text-error' }} font-semibold">
                            {{ $badgeText }}
                        </span>
                    </div>
                    <p class="font-body text-body-md text-on-surface/85 leading-relaxed">{{ $error->message }}</p>
                    @if($isConnection)
                        <p class="font-body text-body-sm text-text-muted">
                            MedikaKu tidak mengubah status atau mengarang data secara lokal saat API tidak tersedia.
                        </p>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ $retryUrl ?? url()->full() }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md border border-outline bg-surface hover:bg-surface-container text-primary font-label text-label-sm font-semibold transition">
                    <span class="material-symbols-outlined text-[16px]">refresh</span>
                    <span>Coba Lagi</span>
                </a>
                @if($isAuth || $isConnection)
                    <a href="{{ route('settings.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-secondary text-on-secondary hover:bg-secondary/90 font-label text-label-sm font-semibold transition">
                        <span class="material-symbols-outlined text-[16px]">tune</span>
                        <span>Pengaturan API</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
@endif

