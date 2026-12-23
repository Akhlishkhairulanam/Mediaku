<?php $__env->startSection('title', 'Riwayat Assessment — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Riwayat Assessment'); ?>

<?php $__env->startSection('header_left'); ?>
    <h1 class="font-headline text-headline-sm text-primary font-bold">Riwayat Assessment Pasien</h1>
    <?php if(!empty($studentContext['nim'])): ?>
        <span class="font-code text-[12px] px-2 py-0.5 rounded bg-surface-container text-text-muted border border-outline-variant">NIM: <?php echo e($studentContext['nim']); ?></span>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('header_right'); ?>
    <a href="<?php echo e(route('forms.instructions', ['formId' => 'FRM-KELUHAN'])); ?>"
       class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-secondary text-on-secondary rounded-md font-label text-label-sm font-semibold hover:bg-secondary/90 transition">
        <span class="material-symbols-outlined text-[17px]">add</span>
        <span>Isi Assessment Baru</span>
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        use App\Support\AssessmentHelper;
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

    <?php if($nimMissing): ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'badge','title' => 'NIM Mahasiswa Belum Dikonfigurasi','description' => 'Endpoint riwayat mewajibkan filter NIM (?nim=) agar laporan Anda terpisah dari mahasiswa lain. Lengkapi NIM di Pengaturan atau .env.','actionLabel' => 'Buka Pengaturan','actionHref' => route('settings.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'badge','title' => 'NIM Mahasiswa Belum Dikonfigurasi','description' => 'Endpoint riwayat mewajibkan filter NIM (?nim=) agar laporan Anda terpisah dari mahasiswa lain. Lengkapi NIM di Pengaturan atau .env.','actionLabel' => 'Buka Pengaturan','actionHref' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('settings.index'))]); ?>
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
    <?php else: ?>
        
        <?php
            $tabs = [
                '' => 'Semua',
                'draft' => 'Draf',
                'diproses' => 'Diproses',
                'perlu_klarifikasi' => 'Perlu Klarifikasi',
                'sudah_ditinjau' => 'Sudah Ditinjau',
            ];
        ?>
        <div class="flex flex-wrap items-center gap-2">
            <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('history.index', array_filter(['q' => $search, 'form_id' => $formFilter, 'status' => $val]))); ?>"
                   class="px-3.5 py-1.5 rounded-full font-label text-label-sm font-semibold border transition <?php echo e($statusFilter === $val ? 'bg-primary text-on-primary border-primary' : 'bg-surface text-text-muted border-outline-variant hover:bg-surface-container hover:text-primary'); ?>">
                    <?php echo e($label); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <form method="GET" action="<?php echo e(route('history.index')); ?>" class="bg-surface rounded-lg border border-outline-variant p-4 card-subtle flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
            <div class="relative flex-1 md:max-w-sm">
                <span class="material-symbols-outlined absolute left-3 top-2.5 text-text-muted text-[19px]">search</span>
                <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Cari ID, keluhan, atau nama formulir..."
                       class="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline rounded-md font-body text-body-sm text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none">
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <select name="form_id" class="px-3 py-2 bg-surface-container-low border border-outline rounded-md font-body text-body-sm text-on-surface outline-none focus:border-secondary">
                    <option value="">Semua Formulir</option>
                    <option value="FRM-KELUHAN" <?php echo e($formFilter === 'FRM-KELUHAN' ? 'selected' : ''); ?>>FRM-KELUHAN</option>
                    <option value="FRM-GAD7" <?php echo e($formFilter === 'FRM-GAD7' ? 'selected' : ''); ?>>FRM-GAD7</option>
                </select>

                <select name="status" class="px-3 py-2 bg-surface-container-low border border-outline rounded-md font-body text-body-sm text-on-surface outline-none focus:border-secondary">
                    <option value="">Semua Status</option>
                    <option value="draft" <?php echo e($statusFilter === 'draft' ? 'selected' : ''); ?>>Draf</option>
                    <option value="diproses" <?php echo e($statusFilter === 'diproses' ? 'selected' : ''); ?>>Diproses (Menunggu / Ditinjau)</option>
                    <option value="menunggu_peninjauan" <?php echo e($statusFilter === 'menunggu_peninjauan' ? 'selected' : ''); ?>>Menunggu Peninjauan</option>
                    <option value="sedang_ditinjau" <?php echo e($statusFilter === 'sedang_ditinjau' ? 'selected' : ''); ?>>Sedang Ditinjau</option>
                    <option value="perlu_klarifikasi" <?php echo e($statusFilter === 'perlu_klarifikasi' ? 'selected' : ''); ?>>Perlu Klarifikasi</option>
                    <option value="klarifikasi_dijawab" <?php echo e($statusFilter === 'klarifikasi_dijawab' ? 'selected' : ''); ?>>Klarifikasi Dijawab</option>
                    <option value="sudah_ditinjau" <?php echo e($statusFilter === 'sudah_ditinjau' ? 'selected' : ''); ?>>Sudah Ditinjau</option>
                </select>

                <button type="submit" class="px-4 py-2 rounded-md bg-primary text-on-primary font-label text-label-sm font-semibold hover:bg-primary/90 transition">
                    Terapkan
                </button>
                <?php if($search !== '' || $formFilter !== '' || $statusFilter !== ''): ?>
                    <a href="<?php echo e(route('history.index')); ?>" class="px-3 py-2 rounded-md border border-outline text-text-muted hover:text-primary font-label text-label-sm transition">
                        Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>

        
        <section class="bg-surface rounded-lg border border-outline-variant card-subtle overflow-hidden">
            <div class="p-5 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-headline text-title-lg text-primary font-bold">Daftar Riwayat Pengisian (<?php echo e(count($items)); ?> Catatan)</h2>
                <span class="font-body text-body-sm text-text-muted">Data langsung dari REST API Telehealth</span>
            </div>

            <?php if(count($items) > 0): ?>
                <div class="divide-y divide-outline-variant/70">
                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $aid = AssessmentHelper::toText($item['id'] ?? null);
                            $fid = AssessmentHelper::toText($item['form_id'] ?? $item['form']['id'] ?? $item['formulir']['id'] ?? null);
                            $title = AssessmentHelper::toText(
                                $item['judul'] ?? $item['ringkasan_judul'] ?? $item['form_judul'] ?? $item['form']['judul'] ?? null,
                                $fid === 'FRM-GAD7' ? 'Kuesioner Kecemasan (GAD-7)' : 'Formulir Keluhan Pasien Pra-Konsultasi'
                            );
                            $sub = AssessmentHelper::normalizeStatus($item['status_pengiriman'] ?? '');
                            $rev = AssessmentHelper::normalizeStatus($item['status_peninjauan'] ?? '');
                            $isDraft = $sub['kode'] === 'draft';
                            $kelengkapan = $item['kelengkapan'] ?? ($item['hasil']['kelengkapan'] ?? null);
                            $kelengkapanPersen = is_array($kelengkapan) ? ($kelengkapan['persentase'] ?? $kelengkapan['persen'] ?? null) : null;
                            $kelengkapanLabel = is_array($kelengkapan)
                                ? AssessmentHelper::toText($kelengkapan['label'] ?? $kelengkapan['status'] ?? null)
                                : AssessmentHelper::toText($kelengkapan ?? $item['status_kelengkapan'] ?? null);
                            $waktu = AssessmentHelper::formatDateTime($item['submitted_at'] ?? $item['dikirim_pada'] ?? $item['updated_at'] ?? $item['created_at'] ?? $item['dibuat_pada'] ?? null);
                            $scoreInfo = AssessmentHelper::extractScore($item);
                            $skor = $scoreInfo['total'];
                            $kategori = $scoreInfo['kategori'];
                            $pesanKlarifikasi = AssessmentHelper::toText($item['pesan_status'] ?? $item['pesan'] ?? null);
                            $hasFollowUp = ! empty($item['tindak_lanjut']) || ! empty($item['ada_tindak_lanjut']);
                        ?>

                        <article class="p-5 lg:p-6 <?php echo e($isDraft ? 'bg-surface-container-low/50' : 'hover:bg-surface-container-low/40'); ?> transition flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div class="space-y-2 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-code text-[12px] text-primary font-bold bg-soft-teal/70 px-2 py-0.5 rounded border border-secondary/20">
                                        <?php echo e($aid); ?>

                                    </span>
                                    <?php if($fid !== ''): ?>
                                        <span class="font-code text-[12px] text-text-muted"><?php echo e($fid); ?></span>
                                    <?php endif; ?>
                                    <span class="text-text-muted">·</span>
                                    <span class="font-body text-body-sm text-text-muted"><?php echo e($waktu); ?></span>
                                </div>

                                <h3 class="font-headline text-title-lg text-primary font-bold"><?php echo e($title); ?></h3>

                                
                                <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $sub,'prefix' => 'Pengiriman']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($sub),'prefix' => 'Pengiriman']); ?>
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
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $rev,'prefix' => 'Peninjauan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rev),'prefix' => 'Peninjauan']); ?>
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

                                    <?php if($kelengkapanPersen !== null): ?>
                                        <span class="font-label text-[11px] <?php echo e((int) $kelengkapanPersen >= 100 ? 'text-success' : 'text-warning'); ?> font-semibold">
                                            Kelengkapan: <?php echo e($kelengkapanPersen); ?>%
                                        </span>
                                    <?php elseif($kelengkapanLabel): ?>
                                        <span class="font-label text-[11px] text-text-muted font-semibold"><?php echo e($kelengkapanLabel); ?></span>
                                    <?php endif; ?>

                                    <?php if($skor !== null): ?>
                                        <span class="px-2 py-0.5 rounded bg-soft-teal text-on-soft-teal font-code text-[11px] font-bold">
                                            Skor <?php echo e($skor); ?><?php if($kategori): ?> · <?php echo e($kategori); ?><?php endif; ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if($rev['kode'] === 'perlu_klarifikasi' && $pesanKlarifikasi): ?>
                                    <p class="font-body text-body-sm text-warning font-medium pt-0.5"><?php echo e($pesanKlarifikasi); ?></p>
                                <?php endif; ?>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <?php if($isDraft): ?>
                                    <a href="<?php echo e(route('assessments.edit', ['id' => $aid])); ?>"
                                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary text-on-primary rounded-md font-label text-label-sm font-semibold hover:bg-primary/90 transition">
                                        <span class="material-symbols-outlined text-[16px]">edit</span>
                                        <span>Lanjutkan Draf</span>
                                    </a>

                                    <form method="POST" action="<?php echo e(route('assessments.destroy', ['id' => $aid])); ?>"
                                          onsubmit="return confirm('Hapus draf <?php echo e($aid); ?>? Tindakan ini tidak dapat dibatalkan.');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-2 border border-error/40 text-error hover:bg-error-container rounded-md font-label text-label-sm font-semibold transition">
                                            <span class="material-symbols-outlined text-[16px]">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <?php if($rev['kode'] === 'perlu_klarifikasi'): ?>
                                        <a href="<?php echo e(route('assessments.clarification', ['id' => $aid])); ?>"
                                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-warning text-on-warning rounded-md font-label text-label-sm font-semibold hover:bg-warning/90 transition">
                                            <span class="material-symbols-outlined text-[16px]">reply</span>
                                            <span>Jawab Klarifikasi</span>
                                        </a>
                                    <?php endif; ?>

                                    <?php if($rev['kode'] === 'sudah_ditinjau' || $hasFollowUp): ?>
                                        <a href="<?php echo e(route('assessments.follow-up', ['id' => $aid])); ?>"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-secondary text-on-secondary rounded-md font-label text-label-sm font-semibold hover:bg-secondary/90 transition">
                                            <span class="material-symbols-outlined text-[16px]">medical_services</span>
                                            <span>Tindak Lanjut</span>
                                        </a>
                                    <?php endif; ?>

                                    <a href="<?php echo e(route('assessments.results', ['id' => $aid])); ?>"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 border border-outline bg-surface text-primary hover:bg-surface-container rounded-md font-label text-label-sm font-semibold transition">
                                        <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                                        <span>Hasil</span>
                                    </a>

                                    <a href="<?php echo e(route('assessments.status', ['id' => $aid])); ?>"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 border border-outline bg-surface text-text-muted hover:text-primary hover:bg-surface-container rounded-md font-label text-label-sm font-semibold transition">
                                        <span class="material-symbols-outlined text-[16px]">timeline</span>
                                        <span>Status</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php else: ?>
                <div class="p-6">
                    <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'history','title' => 'Tidak Ada Catatan Riwayat','description' => 'Belum ditemukan laporan self-assessment yang sesuai dengan filter dan NIM Anda.','actionLabel' => 'Mulai Formulir Keluhan','actionHref' => route('forms.instructions', ['formId' => 'FRM-KELUHAN'])]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'history','title' => 'Tidak Ada Catatan Riwayat','description' => 'Belum ditemukan laporan self-assessment yang sesuai dengan filter dan NIM Anda.','actionLabel' => 'Mulai Formulir Keluhan','actionHref' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('forms.instructions', ['formId' => 'FRM-KELUHAN']))]); ?>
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
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/history/index.blade.php ENDPATH**/ ?>