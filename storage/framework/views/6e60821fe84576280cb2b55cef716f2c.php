<?php $__env->startSection('title', 'Beranda Pasien — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Pra-Konsultasi Digital'); ?>

<?php $__env->startSection('header_left'); ?>
    <h1 class="font-headline text-headline-sm text-primary font-bold">Ringkasan Kesehatan Pasien</h1>
    <span class="px-2.5 py-0.5 rounded-full font-label text-[11px] bg-soft-teal text-on-soft-teal font-semibold">Portal MedikaKu</span>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_right'); ?>
    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-low border border-outline-variant font-label text-[11px] text-text-muted">
        <span class="w-2 h-2 rounded-full <?php echo e($healthResponse->ok ? 'bg-success' : 'bg-error'); ?>"></span>
        <span><?php echo e($healthResponse->ok ? 'API Telehealth Aktif' : 'API Tidak Terjangkau'); ?></span>
    </span>
    <?php if($pendingClarification): ?>
        <a href="<?php echo e(route('assessments.clarification', ['id' => $pendingClarification['id']])); ?>"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-warning-container text-warning font-label text-[12px] font-bold border border-warning/30 hover:bg-warning/20 transition">
            <span class="material-symbols-outlined text-[16px]">notifications_active</span>
            <span>Klarifikasi Baru</span>
        </a>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        use App\Support\AssessmentHelper;

        $patientName = (string) ($patient['nama'] ?? $patient['name'] ?? '');
        $patientRm = (string) ($patient['no_rm'] ?? $patient['rm'] ?? '');
        $patientCode = (string) ($patient['id'] ?? $activePatientId);

        $keluhanForm = null;
        $gad7Form = null;
        foreach ($forms as $f) {
            if (! is_array($f)) continue;
            $fid = strtoupper((string) ($f['id'] ?? $f['form_id'] ?? ''));
            if ($fid === 'FRM-KELUHAN') $keluhanForm = $f;
            if ($fid === 'FRM-GAD7') $gad7Form = $f;
        }
    ?>

    <?php if($apiError): ?>
        <?php if (isset($component)) { $__componentOriginal532c5a2f8893fa3124d4a472eb9b4f53 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal532c5a2f8893fa3124d4a472eb9b4f53 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.api-error-banner','data' => ['error' => $apiError]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('api-error-banner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($apiError)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal532c5a2f8893fa3124d4a472eb9b4f53)): ?>
<?php $attributes = $__attributesOriginal532c5a2f8893fa3124d4a472eb9b4f53; ?>
<?php unset($__attributesOriginal532c5a2f8893fa3124d4a472eb9b4f53); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal532c5a2f8893fa3124d4a472eb9b4f53)): ?>
<?php $component = $__componentOriginal532c5a2f8893fa3124d4a472eb9b4f53; ?>
<?php unset($__componentOriginal532c5a2f8893fa3124d4a472eb9b4f53); ?>
<?php endif; ?>
    <?php endif; ?>

    <?php if(!$isStudentConfigured): ?>
        <div class="p-4 bg-info-container/70 border border-info/30 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-2.5">
                <span class="material-symbols-outlined text-info text-[20px] shrink-0 mt-0.5">badge</span>
                <div>
                    <h4 class="font-label text-label-md text-on-info-container font-semibold">Identitas Mahasiswa Belum Dilengkapi</h4>
                    <p class="font-body text-body-sm text-on-surface/80">
                        Isi <strong>NIM, Nama, dan Kelas</strong> pada <code class="font-code">.env</code> atau melalui menu Pengaturan agar riwayat asesmen terfilter berdasarkan NIM Anda.
                    </p>
                </div>
            </div>
            <a href="<?php echo e(route('settings.index')); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary text-on-primary font-label text-label-sm font-semibold hover:bg-primary/90 transition shrink-0">
                <span>Atur Identitas</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    <?php endif; ?>

    
    <section class="rounded-2xl bg-gradient-to-r from-primary via-[#2E2A72] to-secondary text-white p-6 lg:p-8 card-elevated relative overflow-hidden">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-3 max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur text-indigo-100 font-label text-[11px] font-semibold border border-white/20">
                    <span class="material-symbols-outlined text-[14px]">verified_user</span>
                    <span>Self-Assessment Pra-Konsultasi Terintegrasi</span>
                </span>
                <h2 class="font-headline text-headline-lg font-bold tracking-tight text-white">
                    <?php if($patientName !== ''): ?>
                        Halo, <?php echo e($patientName); ?>

                    <?php else: ?>
                        Selamat Datang di MedikaKu
                    <?php endif; ?>
                </h2>
                <p class="font-body text-body-md text-indigo-100/90 leading-relaxed">
                    Siapkan informasi keluhan dan kondisi terkini Anda sebelum sesi telekonsultasi dimulai agar dokter dapat memberikan peninjauan yang tepat dan terarah.
                </p>
                <div class="pt-1 flex flex-wrap items-center gap-3">
                    <a href="<?php echo e(route('forms.instructions', ['formId' => 'FRM-KELUHAN'])); ?>"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-primary font-label text-label-md font-bold hover:bg-indigo-50 transition shadow-sm">
                        <span>Mulai Formulir Keluhan</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                    <a href="<?php echo e(route('gad7.show')); ?>"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 text-white border border-white/25 font-label text-label-md font-semibold hover:bg-white/25 transition">
                        <span class="material-symbols-outlined text-[18px]">psychology</span>
                        <span>Skrining GAD-7</span>
                    </a>
                </div>
            </div>

            <div class="bg-white/10 backdrop-blur border border-white/20 rounded-xl p-4 lg:min-w-[260px] space-y-2">
                <div class="flex items-center justify-between">
                    <span class="font-label text-[10px] uppercase tracking-wider text-indigo-200 font-semibold">Rekam Medis Aktif</span>
                    <span class="font-code text-[11px] px-2 py-0.5 rounded bg-white/20 text-white font-bold"><?php echo e($patientCode); ?></span>
                </div>
                <div class="font-headline text-title-lg font-bold text-white">
                    <?php echo e($patientName !== '' ? $patientName : 'Belum terhubung'); ?>

                </div>
                <div class="font-code text-[12px] text-indigo-100">
                    <?php echo e($patientRm !== '' ? 'No. RM: ' . $patientRm : 'Akun Simulasi: ' . $patientCode); ?>

                </div>
                <div class="pt-2 border-t border-white/15 text-[12px] text-indigo-100/90">
                    <?php if($isStudentConfigured): ?>
                        <span class="font-semibold block text-white"><?php echo e($studentContext['nama']); ?></span>
                        <span class="font-code text-[11px] text-indigo-200"><?php echo e($studentContext['nim']); ?> · <?php echo e($studentContext['kelas']); ?></span>
                    <?php else: ?>
                        <span>Identitas mahasiswa belum diatur</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    
    <?php if($pendingClarification): ?>
        <section class="p-4 bg-warning-container/60 border border-warning/40 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-warning text-on-warning flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">contact_support</span>
                </div>
                <div>
                    <h4 class="font-label text-label-md text-warning font-bold">Petugas Meminta Klarifikasi Tambahan</h4>
                    <p class="font-body text-body-sm text-on-surface/85">
                        Laporan <span class="font-code font-bold text-primary"><?php echo e($pendingClarification['id'] ?? ''); ?></span> menunggu tanggapan Anda agar peninjauan dapat dilanjutkan.
                    </p>
                </div>
            </div>
            <a href="<?php echo e(route('assessments.clarification', ['id' => $pendingClarification['id']])); ?>"
               class="inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-warning text-on-warning rounded-lg font-label text-label-sm font-semibold hover:bg-warning/90 transition shrink-0">
                <span>Jawab Sekarang</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </section>
    <?php endif; ?>

    
    <section class="bg-surface rounded-2xl border border-outline-variant p-4 lg:p-5 card-subtle">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 divide-y sm:divide-y-0 lg:divide-x divide-outline-variant/80 gap-y-4 lg:gap-y-0">
            <div class="px-3 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-soft-teal text-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">folder_open</span>
                </div>
                <div>
                    <span class="font-label text-[11px] text-text-muted block">Total Laporan</span>
                    <span class="font-headline text-headline-md text-primary font-bold tabular-nums"><?php echo e($stats['total']); ?></span>
                </div>
            </div>

            <div class="px-3 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-surface-container text-text-muted flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">edit_note</span>
                </div>
                <div>
                    <span class="font-label text-[11px] text-text-muted block">Draf Tersimpan</span>
                    <span class="font-headline text-headline-md text-on-surface font-bold tabular-nums"><?php echo e($stats['draft']); ?></span>
                </div>
            </div>

            <div class="px-3 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-info-container text-info flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">hourglass_top</span>
                </div>
                <div>
                    <span class="font-label text-[11px] text-text-muted block">Menunggu Tinjau</span>
                    <span class="font-headline text-headline-md text-info font-bold tabular-nums"><?php echo e($stats['menunggu']); ?></span>
                </div>
            </div>

            <div class="px-3 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-warning-container text-warning flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">help_center</span>
                </div>
                <div>
                    <span class="font-label text-[11px] text-warning font-semibold block">Perlu Klarifikasi</span>
                    <span class="font-headline text-headline-md text-warning font-bold tabular-nums"><?php echo e($stats['perlu_klarifikasi']); ?></span>
                </div>
            </div>

            <div class="px-3 flex items-center gap-3 col-span-2 sm:col-span-1">
                <div class="w-10 h-10 rounded-xl bg-success-container text-success flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]">task_alt</span>
                </div>
                <div>
                    <span class="font-label text-[11px] text-success font-semibold block">Sudah Ditinjau</span>
                    <span class="font-headline text-headline-md text-success font-bold tabular-nums"><?php echo e($stats['sudah_ditinjau']); ?></span>
                </div>
            </div>
        </div>
    </section>

    <?php if (isset($component)) { $__componentOriginale80283a0f02374041d4b797f08a64f80 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale80283a0f02374041d4b797f08a64f80 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.medical-disclaimer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('medical-disclaimer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale80283a0f02374041d4b797f08a64f80)): ?>
<?php $attributes = $__attributesOriginale80283a0f02374041d4b797f08a64f80; ?>
<?php unset($__attributesOriginale80283a0f02374041d4b797f08a64f80); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale80283a0f02374041d4b797f08a64f80)): ?>
<?php $component = $__componentOriginale80283a0f02374041d4b797f08a64f80; ?>
<?php unset($__componentOriginale80283a0f02374041d4b797f08a64f80); ?>
<?php endif; ?>

    
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <div class="lg:col-span-5 space-y-4">
            <h3 class="font-headline text-headline-sm text-primary font-bold">Pilih Formulir Asesmen</h3>

            
            <article class="bg-surface rounded-2xl border border-outline-variant overflow-hidden card-subtle flex flex-col">
                <div class="h-1.5 bg-gradient-to-r from-primary to-secondary"></div>
                <div class="p-5 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-code text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-soft-teal text-on-soft-teal">FRM-KELUHAN</span>
                        <span class="font-label text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-error-container text-error">WAJIB</span>
                    </div>
                    <h4 class="font-headline text-title-lg text-primary font-bold">
                        <?php echo e($keluhanForm['judul'] ?? $keluhanForm['nama'] ?? 'Formulir Keluhan Pasien Sebelum Konsultasi'); ?>

                    </h4>
                    <p class="font-body text-body-sm text-text-muted leading-relaxed">
                        <?php echo e($keluhanForm['deskripsi'] ?? 'Sampaikan keluhan utama, durasi, riwayat, dan pengukuran vital sebelum berkonsultasi dengan dokter.'); ?>

                    </p>
                    <div class="flex flex-wrap gap-3 text-[12px] text-text-muted pt-1">
                        <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px] text-secondary">schedule</span><?php echo e($keluhanForm['estimasi_waktu'] ?? '5–8 Menit'); ?></span>
                        <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px] text-secondary">save</span>Simpan Draf</span>
                    </div>
                    <div class="pt-2">
                        <a href="<?php echo e(route('forms.instructions', ['formId' => 'FRM-KELUHAN'])); ?>"
                           class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-secondary text-on-secondary font-label text-label-md font-semibold hover:bg-secondary/90 transition">
                            <span>Isi Formulir Keluhan</span>
                            <span class="material-symbols-outlined text-[17px]">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </article>

            
            <article class="bg-surface rounded-2xl border border-outline-variant overflow-hidden card-subtle flex flex-col">
                <div class="h-1.5 bg-gradient-to-r from-accent to-secondary"></div>
                <div class="p-5 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-code text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-info-container text-info">FRM-GAD7</span>
                        <span class="font-label text-[10px] font-semibold px-2.5 py-0.5 rounded-full bg-surface-container text-text-muted">BONUS</span>
                    </div>
                    <h4 class="font-headline text-title-lg text-primary font-bold">
                        <?php echo e($gad7Form['judul'] ?? $gad7Form['nama'] ?? 'Kuesioner Kecemasan (GAD-7)'); ?>

                    </h4>
                    <p class="font-body text-body-sm text-text-muted leading-relaxed">
                        <?php echo e($gad7Form['deskripsi'] ?? 'Skrining 7 pertanyaan singkat untuk memantau tingkat kecemasan dalam 2 minggu terakhir dengan skor resmi API.'); ?>

                    </p>
                    <div class="flex flex-wrap gap-3 text-[12px] text-text-muted pt-1">
                        <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px] text-accent">schedule</span><?php echo e($gad7Form['estimasi_waktu'] ?? '3–5 Menit'); ?></span>
                        <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px] text-accent">analytics</span>Skor 0–21 API</span>
                    </div>
                    <div class="pt-2">
                        <a href="<?php echo e(route('gad7.show')); ?>"
                           class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl border border-secondary/40 text-secondary hover:bg-soft-teal/40 font-label text-label-md font-semibold transition">
                            <span>Mulai Kuesioner GAD-7</span>
                            <span class="material-symbols-outlined text-[17px]">psychology</span>
                        </a>
                    </div>
                </div>
            </article>
        </div>

        
        <div class="lg:col-span-7 space-y-5">
            <div class="bg-surface rounded-2xl border border-outline-variant p-5 lg:p-6 space-y-4 card-subtle">
                <div class="flex items-center justify-between">
                    <h3 class="font-headline text-headline-sm text-primary font-bold">Aktivitas Asesmen Terbaru</h3>
                    <a href="<?php echo e(route('history.index')); ?>" class="font-label text-label-sm text-secondary hover:underline font-semibold inline-flex items-center gap-0.5">
                        <span>Lihat Semua</span>
                        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    </a>
                </div>

                <?php if(count($recentAssessments) > 0): ?>
                    <div class="space-y-3">
                        <?php $__currentLoopData = $recentAssessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $aid = AssessmentHelper::toText($item['id'] ?? null);
                                $fid = AssessmentHelper::toText($item['form_id'] ?? $item['form']['id'] ?? null);
                                $sub = AssessmentHelper::normalizeStatus($item['status_pengiriman'] ?? '');
                                $rev = AssessmentHelper::normalizeStatus($item['status_peninjauan'] ?? '');
                                $title = AssessmentHelper::toText($item['judul'] ?? $item['ringkasan_judul'] ?? $item['form_judul'] ?? $item['form']['judul'] ?? ($fid !== '' ? $fid : null), 'Self-Assessment');
                                $timestamp = AssessmentHelper::formatDateTime($item['submitted_at'] ?? $item['dikirim_pada'] ?? $item['updated_at'] ?? $item['created_at'] ?? $item['dibuat_pada'] ?? null);
                            ?>
                            <div class="p-4 rounded-xl border <?php echo e($rev['kode'] === 'perlu_klarifikasi' ? 'border-warning/40 bg-warning-container/30' : 'border-outline-variant bg-surface-container-low/50 hover:bg-surface-container-low'); ?> flex flex-col sm:flex-row sm:items-center justify-between gap-3 transition">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-code text-[11px] font-bold text-secondary bg-soft-teal px-2 py-0.5 rounded"><?php echo e($aid); ?></span>
                                        <span class="font-code text-[11px] text-text-muted"><?php echo e($fid); ?></span>
                                        <span class="font-body text-[11px] text-text-muted">· <?php echo e($timestamp); ?></span>
                                    </div>
                                    <h4 class="font-headline text-title-md text-primary font-bold truncate"><?php echo e($title); ?></h4>
                                </div>
                                <div class="flex sm:flex-col items-center sm:items-end justify-between gap-1.5 shrink-0">
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $sub['kode'] === 'draft' ? $sub : $rev]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sub['kode'] === 'draft' ? $sub : $rev)]); ?>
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
                                    <?php if($sub['kode'] === 'draft'): ?>
                                        <a href="<?php echo e(route('assessments.edit', ['id' => $aid])); ?>" class="font-label text-label-sm text-secondary hover:underline font-semibold">Lanjutkan Draf →</a>
                                    <?php elseif($rev['kode'] === 'perlu_klarifikasi'): ?>
                                        <a href="<?php echo e(route('assessments.clarification', ['id' => $aid])); ?>" class="font-label text-label-sm text-warning hover:underline font-semibold">Tanggapi →</a>
                                    <?php elseif($rev['kode'] === 'sudah_ditinjau'): ?>
                                        <a href="<?php echo e(route('assessments.follow-up', ['id' => $aid])); ?>" class="font-label text-label-sm text-secondary hover:underline font-semibold">Lihat Arahan →</a>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('assessments.status', ['id' => $aid])); ?>" class="font-label text-label-sm text-text-muted hover:text-primary hover:underline">Lacak Status →</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'assignment','title' => 'Belum Ada Riwayat Assessment','description' => ''.e($isStudentConfigured ? 'Belum ada draf atau laporan terkirim untuk NIM ' . $studentContext['nim'] . '. Mulai pengisian melalui kartu formulir di samping.' : 'Lengkapi identitas mahasiswa dan token pada menu Pengaturan untuk memuat riwayat.').'','actionLabel' => ''.e($isStudentConfigured ? 'Mulai FRM-KELUHAN' : 'Buka Pengaturan').'','actionHref' => ''.e($isStudentConfigured ? route('forms.instructions', ['formId' => 'FRM-KELUHAN']) : route('settings.index')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'assignment','title' => 'Belum Ada Riwayat Assessment','description' => ''.e($isStudentConfigured ? 'Belum ada draf atau laporan terkirim untuk NIM ' . $studentContext['nim'] . '. Mulai pengisian melalui kartu formulir di samping.' : 'Lengkapi identitas mahasiswa dan token pada menu Pengaturan untuk memuat riwayat.').'','actionLabel' => ''.e($isStudentConfigured ? 'Mulai FRM-KELUHAN' : 'Buka Pengaturan').'','actionHref' => ''.e($isStudentConfigured ? route('forms.instructions', ['formId' => 'FRM-KELUHAN']) : route('settings.index')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $attributes = $__attributesOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__attributesOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal074a021b9d42f490272b5eefda63257c)): ?>
<?php $component = $__componentOriginal074a021b9d42f490272b5eefda63257c; ?>
<?php unset($__componentOriginal074a021b9d42f490272b5eefda63257c); ?>
<?php endif; ?>
                <?php endif; ?>
            </div>

            <?php if($utsData): ?>
                <?php
                    $buktiFitur = is_array($utsData['bukti_fitur'] ?? null) ? $utsData['bukti_fitur'] : [];
                    $daftarFitur = is_array($buktiFitur['daftar'] ?? null) ? $buktiFitur['daftar'] : null;
                    $terdeteksi = $utsData['jumlah_terdeteksi']
                        ?? $utsData['terdeteksi']
                        ?? $buktiFitur['tercapai']
                        ?? ($daftarFitur !== null
                            ? count(array_filter($daftarFitur, static fn ($row) => is_array($row) && ! empty($row['tercapai'])))
                            : count(array_filter($buktiFitur)));
                    $totalFitur = $utsData['total_fitur']
                        ?? $buktiFitur['total']
                        ?? ($daftarFitur !== null ? count($daftarFitur) : (count($buktiFitur) ?: 10));
                    $pctUts = $totalFitur > 0 ? min(100, (int) round(($terdeteksi / $totalFitur) * 100)) : 0;
                ?>
                <div class="bg-surface rounded-2xl border border-outline-variant p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 card-subtle">
                    <div class="space-y-1.5 flex-1">
                        <div class="flex items-center justify-between">
                            <h3 class="font-headline text-title-md text-primary font-bold">Progres Bukti Fitur UTS</h3>
                            <span class="font-code text-[12px] font-bold text-secondary"><?php echo e($terdeteksi); ?>/<?php echo e($totalFitur); ?></span>
                        </div>
                        <div class="w-full bg-surface-container h-2.5 rounded-full overflow-hidden">
                            <div class="bg-gradient-to-r from-primary to-secondary h-2.5 rounded-full" style="width: <?php echo e($pctUts); ?>%"></div>
                        </div>
                    </div>
                    <a href="<?php echo e(route('settings.index')); ?>#status-uts" class="inline-flex items-center gap-1 px-3.5 py-2 rounded-lg border border-outline text-primary hover:bg-surface-container font-label text-label-sm font-semibold shrink-0">
                        <span>Rincian</span>
                        <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/dashboard/index.blade.php ENDPATH**/ ?>