<?php ($isEn = (auth()->user()->preferred_lang ?? 'id') === 'en'); ?>

<?php $__env->startSection('title', ($isEn ? 'Home' : 'Beranda') . ' — Relai'); ?>

<?php $__env->startSection('content'); ?>
    
    <header class="lg:hidden bg-[#3E0F8D] text-white sticky top-0 z-20">
        <div class="px-4 pt-4 pb-3 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-3 h-3 rounded-full bg-[#E4DA72]"></span>
                <span class="text-2xl font-extrabold">Relai</span>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" onclick="document.getElementById('modal-add-class')?.classList.remove('hidden')" class="px-3 py-1.5 rounded-lg bg-[#E4DA72] text-[#3E0F8D] text-xs font-extrabold">+ <?php echo e($isEn ? 'Class' : 'Kelas'); ?></button>
                <button type="button" onclick="document.getElementById('modal-profile-settings')?.classList.remove('hidden')" class="p-2 text-xl">&#8942;</button>
            </div>
        </div>
        <div class="grid grid-cols-2 text-center text-sm font-bold">
            <a href="<?php echo e(route('relai.home', ['mode' => 'diikuti'])); ?>" class="py-3 border-b-3 <?php echo e($mode === 'diikuti' ? 'border-[#E4DA72] text-white' : 'border-transparent text-[#CDBBF0]'); ?>"><?php echo e($isEn ? 'Joined' : 'Diikuti'); ?></a>
            <a href="<?php echo e(route('relai.home', ['mode' => 'dikelola'])); ?>" class="py-3 border-b-3 <?php echo e($mode === 'dikelola' ? 'border-[#E4DA72] text-white' : 'border-transparent text-[#CDBBF0]'); ?>"><?php echo e($isEn ? 'Managed' : 'Dikelola'); ?></a>
        </div>
    </header>

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="hidden lg:flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl font-extrabold"><?php echo e($mode === 'dikelola' ? ($isEn ? 'Managed Classes' : 'Kelas yang Dikelola') : ($isEn ? 'Joined Classes' : 'Kelas yang Diikuti')); ?></h1>
                <p class="text-sm text-[#5B5670] dark:text-[#A89FC4] mt-1"><?php echo e($isEn ? 'Select a class to view tasks, groups, announcements, schedules, and members.' : 'Pilih kelas untuk melihat tugas, kelompok, informasi, jadwal, dan anggota.'); ?></p>
            </div>
            <button type="button" onclick="document.getElementById('modal-add-class').classList.remove('hidden')"
                    class="px-4 py-2.5 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer">
                + <?php echo e($isEn ? 'Add Class' : 'Tambah Kelas'); ?>

            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php $__empty_1 = true; $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cls): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('relai.class', ['classroom' => $cls->id, 'tab' => 'tugas'])); ?>"
                   class="rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-4 flex items-center gap-3.5 hover:border-[#9564DD] transition">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center font-extrabold text-sm shrink-0"
                         style="background-color: <?php echo e($cls->color); ?>; color: <?php echo e(strtoupper($cls->color) === '#E4DA72' ? '#3E0F8D' : '#FFFFFF'); ?>">
                        <?php echo e($cls->ab); ?>

                    </div>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-extrabold text-base truncate"><?php echo e($cls->name); ?></h2>
                        <p class="text-xs text-[#5B5670] dark:text-[#A89FC4] truncate mt-0.5">
                            <?php echo e($cls->members_count); ?> <?php echo e($isEn ? 'members' : 'anggota'); ?> · <?php echo e($isEn ? 'Code:' : 'Kode:'); ?> <span class="font-mono font-bold"><?php echo e($cls->code); ?></span>
                        </p>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-sm text-[#5B5670] dark:text-[#A89FC4]"><?php echo e($isEn ? 'No classes in this list yet.' : 'Belum ada kelas pada daftar ini.'); ?></p>
            <?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.relai', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\relai-laravel\resources\views/relai/home.blade.php ENDPATH**/ ?>