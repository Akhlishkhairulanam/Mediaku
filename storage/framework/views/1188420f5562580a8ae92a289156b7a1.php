<?php $__env->startSection('title', 'Pengaturan Akun & Koneksi API — MedikaKu'); ?>
<?php $__env->startSection('mobile_subtitle', 'Pengaturan & API'); ?>

<?php $__env->startSection('header_left'); ?>
    <h1 class="font-headline text-headline-sm text-primary font-bold">Pengaturan Akun &amp; Koneksi API</h1>
    <span class="font-code text-code-md text-text-muted">Konfigurasi Server-Side (.env)</span>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-6">
            <form method="POST" action="<?php echo e(route('settings.context')); ?>" class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-6">
                <?php echo csrf_field(); ?>

                <div class="border-b border-outline-variant pb-4">
                    <h2 class="font-headline text-headline-sm text-primary font-bold">1. Pilih Akun Pasien Aktif (Lingkungan Lokal)</h2>
                    <p class="font-body text-body-sm text-text-muted mt-1">
                        Token Bearer masing-masing akun disimpan aman di server pada file <code class="font-code">.env</code> dan <strong>tidak pernah dikirim ke browser</strong>.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <?php $__currentLoopData = $availablePatients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="p-4 rounded-lg border-2 cursor-pointer transition <?php echo e($p['is_active'] ? 'border-secondary bg-soft-teal/30' : 'border-outline-variant hover:bg-surface-container-low'); ?>">
                            <div class="flex items-center justify-between mb-2">
                                <span class="font-code text-code-md font-bold text-primary"><?php echo e($p['id']); ?></span>
                                <input type="radio" name="patient_id" value="<?php echo e($p['id']); ?>" <?php echo e($p['is_active'] ? 'checked' : ''); ?> class="w-4 h-4 text-secondary">
                            </div>
                            <span class="font-label text-label-md text-on-surface font-semibold block"><?php echo e($p['label']); ?></span>
                            <span class="mt-2 inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-label font-semibold <?php echo e($p['has_token'] ? 'bg-success-container text-success' : 'bg-warning-container text-warning'); ?>">
                                <span class="material-symbols-outlined text-[13px]"><?php echo e($p['has_token'] ? 'verified_user' : 'key_off'); ?></span>
                                <span><?php echo e($p['has_token'] ? 'Token terkonfigurasi' : 'Token .env kosong'); ?></span>
                            </span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="border-t border-outline-variant pt-5">
                    <h2 class="font-headline text-headline-sm text-primary font-bold">2. Identitas Mahasiswa (Pemisah Data per NIM)</h2>
                    <p class="font-body text-body-sm text-text-muted mt-1">
                        Identitas mahasiswa berbeda dengan akun pasien dan token. Data ini dikirim dalam objek <code class="font-code">mahasiswa</code> saat membuat asesmen dan sebagai query <code class="font-code">?nim=</code> saat mengambil riwayat.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-sm text-on-surface font-semibold">NIM Mahasiswa</span>
                            <input type="text" name="nim" value="<?php echo e(old('nim', $studentContext['nim'])); ?>" placeholder="Contoh: G2A021001"
                                   class="px-3.5 py-2.5 bg-surface border border-outline rounded-md font-code text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none">
                        </label>
                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-sm text-on-surface font-semibold">Nama Mahasiswa</span>
                            <input type="text" name="nama" value="<?php echo e(old('nama', $studentContext['nama'])); ?>" placeholder="Nama lengkap mahasiswa"
                                   class="px-3.5 py-2.5 bg-surface border border-outline rounded-md font-body text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none">
                        </label>
                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-sm text-on-surface font-semibold">Kelas</span>
                            <input type="text" name="kelas" value="<?php echo e(old('kelas', $studentContext['kelas'])); ?>" placeholder="Contoh: TI-5A"
                                   class="px-3.5 py-2.5 bg-surface border border-outline rounded-md font-body text-body-md text-on-surface focus:border-secondary focus:ring-1 focus:ring-secondary outline-none">
                        </label>
                    </div>
                </div>

                <div class="pt-4 border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
                    <span class="font-body text-body-sm text-text-muted">Nilai bawaan dibaca dari <code class="font-code">.env</code>.</span>
                    <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-secondary text-on-secondary font-label text-label-md font-semibold hover:bg-secondary/90 transition">
                        <span class="material-symbols-outlined text-[18px]">check_circle</span>
                        <span>Simpan &amp; Uji Koneksi API</span>
                    </button>
                </div>
            </form>

            
            <section id="status-uts" class="bg-surface rounded-lg border border-outline-variant p-6 card-subtle space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant pb-3">
                    <div>
                        <h3 class="font-headline text-headline-sm text-primary font-bold">Bukti Fitur Tugas UTS</h3>
                        <span class="font-code text-[12px] text-text-muted">GET /api/uts/<?php echo e($studentContext['nim'] ?: '{NIM}'); ?></span>
                    </div>
                    <?php if($utsResponse && $utsResponse->ok): ?>
                        <span class="px-2.5 py-1 rounded-full bg-success-container text-success font-label text-label-sm font-bold border border-success/30">
                            Tersinkronisasi
                        </span>
                    <?php endif; ?>
                </div>

                <?php if($utsResponse && $utsResponse->ok && is_array($utsResponse->data)): ?>
                    <?php
                        $buktiRaw = is_array($utsResponse->data['bukti_fitur'] ?? null) ? $utsResponse->data['bukti_fitur'] : [];
                        $buktiItems = [];
                        if (is_array($buktiRaw['daftar'] ?? null)) {
                            foreach ($buktiRaw['daftar'] as $row) {
                                if (! is_array($row)) {
                                    continue;
                                }
                                $buktiItems[] = [
                                    'label' => (string) ($row['kode'] ?? $row['label'] ?? 'fitur'),
                                    'done' => ! empty($row['tercapai']),
                                ];
                            }
                        } else {
                            foreach ($buktiRaw as $fitur => $status) {
                                $buktiItems[] = [
                                    'label' => (string) $fitur,
                                    'done' => is_bool($status) ? $status : ! empty($status),
                                ];
                            }
                        }
                    ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <?php $__currentLoopData = $buktiItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="p-3 rounded-md border <?php echo e($bItem['done'] ? 'border-success/30 bg-success-container/30' : 'border-outline-variant bg-surface-container-low'); ?> flex items-center justify-between">
                                <span class="font-code text-[12px] text-on-surface font-medium"><?php echo e($bItem['label']); ?></span>
                                <span class="inline-flex items-center gap-1 font-label text-[11px] font-bold <?php echo e($bItem['done'] ? 'text-success' : 'text-text-muted'); ?>">
                                    <span class="material-symbols-outlined text-[15px]"><?php echo e($bItem['done'] ? 'check_circle' : 'radio_button_unchecked'); ?></span>
                                    <span><?php echo e($bItem['done'] ? 'Tercatat' : 'Belum'); ?></span>
                                </span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php elseif($utsResponse && $utsResponse->isNotFound()): ?>
                    <p class="font-body text-body-md text-text-muted">
                        <?php echo e($utsResponse->message); ?> — Lakukan pengisian asesmen pertama Anda agar bukti fitur mulai tercatat.
                    </p>
                <?php else: ?>
                    <p class="font-body text-body-sm text-text-muted">
                        Lengkapi token Bearer pada <code class="font-code">.env</code> dan isi NIM mahasiswa untuk melihat progres bukti fitur UTS dari server dosen.
                    </p>
                <?php endif; ?>
            </section>
        </div>

        
        <div class="space-y-5">
            <section class="bg-surface rounded-lg border border-outline-variant p-5 card-subtle space-y-4">
                <h3 class="font-headline text-title-lg text-primary font-bold">Status Koneksi API</h3>

                <div class="space-y-3 font-body text-body-sm">
                    <div class="p-3 rounded-md bg-surface-container-low border border-outline-variant">
                        <span class="text-text-muted block text-[11px] font-label font-semibold uppercase">Base URL API</span>
                        <span class="font-code text-[12px] text-primary break-all"><?php echo e($apiBaseUrl); ?></span>
                    </div>

                    <div class="p-3 rounded-md border <?php echo e($healthResponse->ok ? 'border-success/30 bg-success-container/30' : 'border-error/30 bg-error-container/40'); ?>">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-label text-label-sm font-semibold text-on-surface">1. Cek API Publik (<code class="font-code">GET /</code>)</span>
                            <span class="font-code text-[11px] font-bold <?php echo e($healthResponse->ok ? 'text-success' : 'text-error'); ?>">
                                <?php echo e($healthResponse->isConnectionError ? 'OFFLINE' : 'HTTP ' . $healthResponse->status); ?>

                            </span>
                        </div>
                        <p class="text-[12px] text-text-muted"><?php echo e($healthResponse->message); ?></p>
                    </div>

                    <div class="p-3 rounded-md border <?php echo e(($profileResponse && $profileResponse->ok) ? 'border-success/30 bg-success-container/30' : 'border-warning/30 bg-warning-container/30'); ?>">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-label text-label-sm font-semibold text-on-surface">2. Profil Pasien (<code class="font-code">GET /me</code>)</span>
                            <span class="font-code text-[11px] font-bold <?php echo e(($profileResponse && $profileResponse->ok) ? 'text-success' : 'text-warning'); ?>">
                                <?php if(!$profileResponse): ?>
                                    TOKEN KOSONG
                                <?php elseif($profileResponse->isConnectionError): ?>
                                    OFFLINE
                                <?php else: ?>
                                    HTTP <?php echo e($profileResponse->status); ?>

                                <?php endif; ?>
                            </span>
                        </div>
                        <p class="text-[12px] text-text-muted">
                            <?php if($profileResponse && $profileResponse->ok): ?>
                                Terautentikasi sebagai <strong><?php echo e($profileResponse->data['pasien']['nama'] ?? $profileResponse->data['nama'] ?? $activePatientId); ?></strong>.
                            <?php elseif($profileResponse): ?>
                                <?php echo e($profileResponse->message); ?>

                            <?php else: ?>
                                Isi <code class="font-code">TELEHEALTH_TOKEN_<?php echo e(str_replace('-', '', $activePatientId)); ?></code> pada <code class="font-code">.env</code>.
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <form method="POST" action="<?php echo e(route('settings.reset-student')); ?>" class="pt-2 border-t border-outline-variant">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full px-3.5 py-2 rounded-md border border-outline text-text-muted hover:text-primary hover:bg-surface-container font-label text-label-sm transition">
                        Reset Identitas ke Bawaan .env
                    </button>
                </form>
            </section>

            <section class="bg-surface rounded-lg border border-outline-variant p-5 card-subtle space-y-2.5">
                <div class="flex items-center gap-2 text-primary font-label text-label-md font-bold">
                    <span class="material-symbols-outlined text-secondary text-[19px]">shield_lock</span>
                    <span>Keamanan Token Bearer</span>
                </div>
                <p class="font-body text-body-sm text-text-muted leading-relaxed">
                    Seluruh request ke API dosen dikirim melalui <strong>Laravel Server-Side HTTP Client</strong>. Token pasien tidak pernah ditanam di JavaScript, HTML Blade, localStorage browser, maupun log aplikasi.
                </p>
            </section>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\medikaku\resources\views/settings/index.blade.php ENDPATH**/ ?>