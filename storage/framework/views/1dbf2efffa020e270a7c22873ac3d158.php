<?php $__env->startSection('title', 'Informasi Tindak Lanjut — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Tindak Lanjut'); ?>

<?php $__env->startSection('header_left'); ?>
    <h1 class="font-headline text-headline-sm text-primary font-bold">Arahan &amp; Tindak Lanjut Medis</h1>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'badge','title' => 'NIM Mahasiswa Belum Diisi','description' => 'Lengkapi identitas NIM mahasiswa di Pengaturan atau .env untuk memuat daftar tindak lanjut dari REST API.','actionLabel' => 'Buka Pengaturan','actionHref' => route('settings.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'badge','title' => 'NIM Mahasiswa Belum Diisi','description' => 'Lengkapi identitas NIM mahasiswa di Pengaturan atau .env untuk memuat daftar tindak lanjut dari REST API.','actionLabel' => 'Buka Pengaturan','actionHref' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('settings.index'))]); ?>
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
    <?php elseif(count($reviewedItems) > 0): ?>
        <?php if($featuredStatus && !empty($featuredStatus['tindak_lanjut'])): ?>
            <?php
                $tl = $featuredStatus['tindak_lanjut'];
                $fuMeta = AssessmentHelper::followUpMeta($tl['jenis'] ?? null);
            ?>
            <section class="bg-surface rounded-lg border-2 border-secondary/35 p-6 card-subtle space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant pb-4">
                    <div>
                        <span class="font-label text-[11px] text-secondary uppercase tracking-wider font-bold block">Tindak Lanjut Terbaru</span>
                        <h2 class="font-headline text-headline-sm text-primary font-bold"><?php echo e($featuredStatus['judul'] ?? 'Laporan Self-Assessment'); ?></h2>
                        <span class="font-code text-[12px] text-text-muted">ID: <?php echo e($featuredId); ?></span>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-label-sm font-bold border <?php echo e($fuMeta['classes']); ?>">
                        <span class="material-symbols-outlined text-[16px]"><?php echo e($fuMeta['icon']); ?></span>
                        <span><?php echo e(AssessmentHelper::toText($tl['jenis_label'] ?? null, $fuMeta['label'])); ?></span>
                    </span>
                </div>

                <p class="font-body text-body-md text-on-surface leading-relaxed">
                    <?php echo e(AssessmentHelper::toText($tl['arahan'] ?? $tl['instruksi'] ?? null, $fuMeta['description'])); ?>

                </p>

                <?php if(!empty($tl['jadwal_konsultasi'])): ?>
                    <div class="p-3.5 rounded-md bg-info-container/40 border border-info/30 flex items-center gap-2.5 text-body-sm">
                        <span class="material-symbols-outlined text-info text-[20px]">calendar_month</span>
                        <span>Jadwal konsultasi: <strong class="text-primary"><?php echo e(AssessmentHelper::formatDateTime($tl['jadwal_konsultasi'])); ?></strong></span>
                    </div>
                <?php endif; ?>

                <div class="pt-2">
                    <a href="<?php echo e(route('assessments.follow-up', ['id' => $featuredId])); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md bg-secondary text-on-secondary font-label text-label-sm font-semibold hover:bg-secondary/90 transition">
                        <span>Buka Detail Tindak Lanjut</span>
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </div>
            </section>
        <?php endif; ?>

        <section class="bg-surface rounded-lg border border-outline-variant card-subtle overflow-hidden">
            <div class="p-5 border-b border-outline-variant">
                <h3 class="font-headline text-title-lg text-primary font-bold">Semua Laporan yang Sudah Ditinjau (<?php echo e(count($reviewedItems)); ?>)</h3>
            </div>
            <div class="divide-y divide-outline-variant/60">
                <?php $__currentLoopData = $reviewedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $aid = (string) ($item['id'] ?? '');
                        $rev = AssessmentHelper::normalizeStatus($item['status_peninjauan'] ?? 'sudah_ditinjau');
                    ?>
                    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-code text-[12px] text-primary font-bold bg-soft-teal px-2 py-0.5 rounded"><?php echo e($aid); ?></span>
                                <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $rev]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($rev)]); ?>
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
                            </div>
                            <h4 class="font-label text-label-lg text-primary font-bold mt-1"><?php echo e($item['judul'] ?? $item['form_judul'] ?? 'Self-Assessment'); ?></h4>
                        </div>
                        <a href="<?php echo e(route('assessments.follow-up', ['id' => $aid])); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-md border border-outline text-primary hover:bg-surface-container font-label text-label-sm font-semibold transition shrink-0">
                            <span>Lihat Arahan</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php else: ?>
        <?php if (isset($component)) { $__componentOriginal074a021b9d42f490272b5eefda63257c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal074a021b9d42f490272b5eefda63257c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty-state','data' => ['icon' => 'medical_services','title' => 'Belum Ada Tindak Lanjut dari Petugas','description' => 'Arahan tindak lanjut akan muncul di sini setelah laporan self-assessment Anda selesai ditinjau oleh tenaga kesehatan (dosen).','actionLabel' => 'Lihat Riwayat Assessment','actionHref' => route('history.index')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty-state'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['icon' => 'medical_services','title' => 'Belum Ada Tindak Lanjut dari Petugas','description' => 'Arahan tindak lanjut akan muncul di sini setelah laporan self-assessment Anda selesai ditinjau oleh tenaga kesehatan (dosen).','actionLabel' => 'Lihat Riwayat Assessment','actionHref' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('history.index'))]); ?>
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
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/follow-up/index.blade.php ENDPATH**/ ?>