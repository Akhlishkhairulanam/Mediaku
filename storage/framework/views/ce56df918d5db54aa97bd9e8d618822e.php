<?php
    use App\Support\AssessmentHelper;

    $profileName = is_array($cachedPatientProfile ?? null)
        ? (string) ($cachedPatientProfile['nama'] ?? $cachedPatientProfile['name'] ?? "Akun {$activePatientId}")
        : "Akun {$activePatientId}";
    $profileRm = is_array($cachedPatientProfile ?? null)
        ? (string) ($cachedPatientProfile['no_rm'] ?? $cachedPatientProfile['rm'] ?? $cachedPatientProfile['id'] ?? $activePatientId)
        : $activePatientId;
    $profileInitials = AssessmentHelper::initials($profileName);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'MedikaKu — Layanan Pra-Konsultasi Digital'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Outfit:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="bg-surface-container-low text-on-surface antialiased font-body min-h-screen flex flex-col">

    
    <header class="bg-primary text-on-primary sticky top-0 z-30 shadow-md">
        <div class="max-w-6xl mx-auto px-4 lg:px-8 h-16 flex items-center justify-between gap-4">
            
            <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-2.5 shrink-0 group">
                <div class="w-9 h-9 rounded-xl bg-secondary text-on-secondary flex items-center justify-center shadow-sm ring-1 ring-white/20 group-hover:scale-105 transition">
                    <span class="material-symbols-outlined text-[20px]">health_and_safety</span>
                </div>
                <div>
                    <span class="font-headline font-bold tracking-tight text-[18px] leading-tight block text-white">MedikaKu</span>
                    <span class="font-body text-[10px] text-indigo-200 block tracking-wide">Pra-Konsultasi Digital</span>
                </div>
            </a>

            
            <nav class="hidden lg:flex items-center gap-1 bg-white/10 p-1 rounded-xl border border-white/10" aria-label="Navigasi Utama">
                <a href="<?php echo e(route('dashboard')); ?>"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg font-label text-label-md transition <?php echo e(request()->routeIs('dashboard') ? 'bg-white text-primary font-bold shadow-sm' : 'text-indigo-100 hover:bg-white/10 hover:text-white'); ?>">
                    <span class="material-symbols-outlined text-[17px]">dashboard</span>
                    <span>Beranda</span>
                </a>

                <a href="<?php echo e(route('forms.instructions', ['formId' => 'FRM-KELUHAN'])); ?>"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg font-label text-label-md transition <?php echo e(request()->routeIs('forms.*', 'assessments.edit', 'assessments.review', 'assessments.success', 'gad7.*') ? 'bg-white text-primary font-bold shadow-sm' : 'text-indigo-100 hover:bg-white/10 hover:text-white'); ?>">
                    <span class="material-symbols-outlined text-[17px]">edit_document</span>
                    <span>Formulir</span>
                </a>

                <a href="<?php echo e(route('history.index')); ?>"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg font-label text-label-md transition <?php echo e(request()->routeIs('history.*', 'assessments.results', 'assessments.status', 'assessments.clarification') ? 'bg-white text-primary font-bold shadow-sm' : 'text-indigo-100 hover:bg-white/10 hover:text-white'); ?>">
                    <span class="material-symbols-outlined text-[17px]">history</span>
                    <span>Riwayat</span>
                </a>

                <a href="<?php echo e(route('follow-up.index')); ?>"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg font-label text-label-md transition <?php echo e(request()->routeIs('follow-up.*', 'assessments.follow-up') ? 'bg-white text-primary font-bold shadow-sm' : 'text-indigo-100 hover:bg-white/10 hover:text-white'); ?>">
                    <span class="material-symbols-outlined text-[17px]">clinical_notes</span>
                    <span>Tindak Lanjut</span>
                </a>

                <a href="<?php echo e(route('settings.index')); ?>"
                   class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg font-label text-label-md transition <?php echo e(request()->routeIs('settings.*') ? 'bg-white text-primary font-bold shadow-sm' : 'text-indigo-100 hover:bg-white/10 hover:text-white'); ?>">
                    <span class="material-symbols-outlined text-[17px]">tune</span>
                    <span>Pengaturan</span>
                </a>
            </nav>

            
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="<?php echo e(route('settings.index')); ?>"
                   class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-code font-semibold border transition <?php echo e($hasActiveToken ? 'bg-emerald-500/20 text-emerald-100 border-emerald-400/30 hover:bg-emerald-500/30' : 'bg-amber-500/20 text-amber-100 border-amber-400/30 hover:bg-amber-500/30'); ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?php echo e($hasActiveToken ? 'bg-emerald-400' : 'bg-amber-400'); ?>"></span>
                    <span><?php echo e($activePatientId); ?></span>
                </a>

                <div class="hidden sm:flex items-center gap-2.5 pl-2.5 border-l border-white/15">
                    <div class="text-right">
                        <span class="block font-label text-[12px] text-white font-semibold leading-tight max-w-[130px] truncate"><?php echo e($profileName); ?></span>
                        <span class="block font-code text-[10px] text-indigo-200"><?php echo e(!empty($studentContext['nim']) ? $studentContext['nim'] : $profileRm); ?></span>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-secondary text-white ring-2 ring-white/25 flex items-center justify-center font-label text-label-sm font-bold">
                        <?php echo e($profileInitials); ?>

                    </div>
                </div>
            </div>
        </div>
    </header>

    
    <div class="bg-surface border-b border-outline-variant">
        <div class="max-w-6xl mx-auto px-4 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <?php if (! empty(trim($__env->yieldContent('header_left')))): ?>
                    <?php echo $__env->yieldContent('header_left'); ?>
                <?php else: ?>
                    <h1 class="font-headline text-headline-sm text-primary font-bold truncate"><?php echo $__env->yieldContent('page_title', 'MedikaKu'); ?></h1>
                <?php endif; ?>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <?php echo $__env->yieldContent('header_right'); ?>
            </div>
        </div>
    </div>

    
    <?php echo $__env->yieldContent('subheader'); ?>

    
    <?php if(session('success') || session('error') || session('info')): ?>
        <div class="px-4 lg:px-8 pt-4 max-w-6xl w-full mx-auto space-y-2">
            <?php if(session('success')): ?>
                <div x-data="{ open: true }" x-show="open" class="p-3.5 rounded-xl bg-success-container border border-success/30 text-on-success-container flex items-start justify-between gap-3 shadow-xs">
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-success text-[20px] shrink-0 mt-0.5">check_circle</span>
                        <p class="font-body text-body-md font-medium"><?php echo e(session('success')); ?></p>
                    </div>
                    <button type="button" @click="open = false" class="text-on-success-container/70 hover:text-on-success-container">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div x-data="{ open: true }" x-show="open" class="p-3.5 rounded-xl bg-error-container border border-error/30 text-on-error-container flex items-start justify-between gap-3 shadow-xs">
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-error text-[20px] shrink-0 mt-0.5">error</span>
                        <div class="space-y-1">
                            <p class="font-body text-body-md font-semibold"><?php echo e(session('error')); ?></p>
                            <?php if(is_array(session('api_errors')) && count(session('api_errors')) > 0): ?>
                                <ul class="list-disc list-inside text-body-sm space-y-0.5">
                                    <?php $__currentLoopData = session('api_errors'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $field => $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><span class="font-code"><?php echo e($field); ?></span>: <?php echo e(is_array($msg) ? implode(', ', $msg) : $msg); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                    <button type="button" @click="open = false" class="text-on-error-container/70 hover:text-on-error-container">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            <?php endif; ?>

            <?php if(session('info')): ?>
                <div x-data="{ open: true }" x-show="open" class="p-3.5 rounded-xl bg-info-container border border-info/30 text-on-info-container flex items-start justify-between gap-3 shadow-xs">
                    <div class="flex items-start gap-2.5">
                        <span class="material-symbols-outlined text-info text-[20px] shrink-0 mt-0.5">info</span>
                        <p class="font-body text-body-md"><?php echo e(session('info')); ?></p>
                    </div>
                    <button type="button" @click="open = false" class="text-on-info-container/70 hover:text-on-info-container">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    
    <main class="flex-1 w-full pb-24 lg:pb-12 <?php echo $__env->yieldContent('main_container_class', 'p-4 lg:p-8 max-w-6xl mx-auto space-y-6'); ?>">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <footer class="hidden lg:block border-t border-outline-variant bg-surface/80 py-4">
        <div class="max-w-6xl mx-auto px-8 flex items-center justify-between text-[12px] text-text-muted font-body">
            <span><strong class="text-primary">MedikaKu</strong> · Layanan Self-Assessment Pra-Konsultasi Telehealth</span>
            <span>Hasil self-assessment bukan diagnosis medis.</span>
        </div>
    </footer>

    
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 bg-surface/95 backdrop-blur border-t border-outline-variant px-2 py-2 flex items-center justify-around z-30 shadow-lg" aria-label="Navigasi Mobile">
        <a href="<?php echo e(route('dashboard')); ?>" class="flex flex-col items-center gap-0.5 px-2 py-0.5 <?php echo e(request()->routeIs('dashboard', 'dashboard.mobile') ? 'text-secondary font-bold' : 'text-text-muted'); ?>">
            <span class="material-symbols-outlined text-[20px]">dashboard</span>
            <span class="font-label text-[10px]">Beranda</span>
        </a>
        <a href="<?php echo e(route('forms.instructions', ['formId' => 'FRM-KELUHAN'])); ?>" class="flex flex-col items-center gap-0.5 px-2 py-0.5 <?php echo e(request()->routeIs('forms.*', 'assessments.edit', 'assessments.review', 'gad7.*') ? 'text-secondary font-bold' : 'text-text-muted'); ?>">
            <span class="material-symbols-outlined text-[20px]">edit_document</span>
            <span class="font-label text-[10px]">Formulir</span>
        </a>
        <a href="<?php echo e(route('history.index')); ?>" class="flex flex-col items-center gap-0.5 px-2 py-0.5 <?php echo e(request()->routeIs('history.*', 'assessments.results', 'assessments.status', 'assessments.clarification') ? 'text-secondary font-bold' : 'text-text-muted'); ?>">
            <span class="material-symbols-outlined text-[20px]">history</span>
            <span class="font-label text-[10px]">Riwayat</span>
        </a>
        <a href="<?php echo e(route('follow-up.index')); ?>" class="flex flex-col items-center gap-0.5 px-2 py-0.5 <?php echo e(request()->routeIs('follow-up.*', 'assessments.follow-up') ? 'text-secondary font-bold' : 'text-text-muted'); ?>">
            <span class="material-symbols-outlined text-[20px]">clinical_notes</span>
            <span class="font-label text-[10px]">Arahan</span>
        </a>
        <a href="<?php echo e(route('settings.index')); ?>" class="flex flex-col items-center gap-0.5 px-2 py-0.5 <?php echo e(request()->routeIs('settings.*') ? 'text-secondary font-bold' : 'text-text-muted'); ?>">
            <span class="material-symbols-outlined text-[20px]">tune</span>
            <span class="font-label text-[10px]">Akun</span>
        </a>
    </nav>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\medikaku\resources\views/layouts/app.blade.php ENDPATH**/ ?>