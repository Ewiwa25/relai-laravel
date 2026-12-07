<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Relai</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-[#3E0F8D] lg:bg-[#F4F3F8] flex flex-col lg:grid lg:grid-cols-2">
    <div class="relative overflow-hidden bg-[#3E0F8D] text-white px-7 pt-12 pb-10 lg:p-16 flex flex-col justify-between">
        <div class="flex items-center gap-3">
            <span class="w-4 h-4 rounded-full bg-[#E4DA72]"></span>
            <span class="text-3xl lg:text-4xl font-extrabold tracking-tight">Relai</span>
        </div>
        <div class="mt-6 lg:mt-auto max-w-md">
            <h1 class="text-xl lg:text-4xl font-extrabold leading-tight">Semua info kelas, satu tempat.</h1>
            <p class="hidden lg:block mt-4 text-[#DCCFF6] text-base leading-relaxed">
                Kelola tugas individu, tugas kelompok, pengumuman poling, jadwal pelajaran, dan anggota kelas dengan Relai.
            </p>
        </div>
    </div>

    <div class="flex-1 bg-white rounded-t-[28px] lg:rounded-none px-6 py-8 lg:p-16 flex items-center justify-center">
        <div class="w-full max-w-md">
            <h2 class="text-2xl font-extrabold text-[#1C1530]">Masuk</h2>

            <?php if($errors->any()): ?>
                <p class="mt-4 p-3 rounded-xl bg-[#FDECEC] text-xs font-bold text-[#B3261E]"><?php echo e($errors->first()); ?></p>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login.attempt')); ?>" class="mt-6 space-y-4">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="email" class="block text-sm font-bold text-[#1C1530] mb-1">Email</label>
                    <input id="email" name="email" type="email" value="<?php echo e(old('email')); ?>" required
                           class="w-full h-12 px-4 rounded-xl border border-[#CFC8E0] outline-none">
                </div>
                <div>
                    <label for="password" class="block text-sm font-bold text-[#1C1530] mb-1">Kata sandi</label>
                    <input id="password" name="password" type="password" required
                           class="w-full h-12 px-4 rounded-xl border border-[#CFC8E0] outline-none">
                </div>
                <button type="submit" class="w-full h-12 rounded-xl bg-[#3E0F8D] text-white font-bold">Masuk</button>
            </form>
            <p class="mt-5 text-sm text-center text-[#5B5670]">
                Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="font-bold text-[#3E0F8D]">Daftar</a>
            </p>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\laragon\www\relai-laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>