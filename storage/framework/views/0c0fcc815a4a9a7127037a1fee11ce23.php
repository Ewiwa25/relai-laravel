<!DOCTYPE html>
<?php
    $user = auth()->user();
    $lang = $user->preferred_lang ?? 'id';
    $isDark = ($user->preferred_theme ?? 'light') === 'dark';
?>
<html lang="<?php echo e($lang); ?>" class="<?php echo e($isDark ? 'dark' : ''); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="vapid-public-key" content="<?php echo e(config('app.vapid.public_key', '')); ?>">
    <meta name="theme-color" content="#3E0F8D">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/svg+xml" href="/icon.svg">
    <link rel="apple-touch-icon" href="/pwa-192x192.png">
    <title><?php echo $__env->yieldContent('title', $lang === 'en' ? 'Relai — All class info, one place' : 'Relai — Semua Info Kelas, Satu Tempat'); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-[#F4F3F8] dark:bg-[#0F0B1A] text-[#1C1530] dark:text-[#F2EFF9] antialiased selection:bg-[#E4DA72] selection:text-[#3E0F8D]">
    <div class="min-h-screen flex flex-col lg:flex-row">
        
        <aside class="hidden lg:flex lg:w-72 lg:flex-col lg:fixed lg:inset-y-0 bg-white dark:bg-[#181326] border-r border-[#DDD6EC] dark:border-[#2E2647] z-30">
            <div class="h-16 px-5 flex items-center justify-between bg-[#3E0F8D] text-white">
                <a href="<?php echo e(route('relai.home')); ?>" class="flex items-center gap-2.5 font-extrabold text-xl tracking-tight">
                    <span class="w-3 h-3 rounded-full bg-[#E4DA72] inline-block"></span>
                    <span>Relai</span>
                </a>
                <button type="button" onclick="document.getElementById('modal-add-class')?.classList.remove('hidden')"
                   class="px-3 py-1.5 rounded-lg bg-[#E4DA72] text-[#3E0F8D] text-xs font-extrabold hover:brightness-95 transition cursor-pointer">
                    + <?php echo e($lang === 'en' ? 'Class' : 'Kelas'); ?>

                </button>
            </div>

            
            <div class="p-3 border-b border-[#ECE8F4] dark:border-[#2E2647]">
                <div class="grid grid-cols-2 gap-1 p-1 bg-[#F4F3F8] dark:bg-[#0F0B1A] rounded-xl text-xs font-bold">
                    <a href="<?php echo e(route('relai.home', ['mode' => 'diikuti'])); ?>"
                       class="py-2 text-center rounded-lg <?php echo e(($mode ?? 'diikuti') === 'diikuti' ? 'bg-[#3E0F8D] text-white' : 'text-[#5B5670] dark:text-[#A89FC4]'); ?>">
                        <?php echo e($lang === 'en' ? 'Joined' : 'Diikuti'); ?> (<?php echo e($diikutiCount ?? 0); ?>)
                    </a>
                    <a href="<?php echo e(route('relai.home', ['mode' => 'dikelola'])); ?>"
                       class="py-2 text-center rounded-lg <?php echo e(($mode ?? 'diikuti') === 'dikelola' ? 'bg-[#3E0F8D] text-white' : 'text-[#5B5670] dark:text-[#A89FC4]'); ?>">
                        <?php echo e($lang === 'en' ? 'Managed' : 'Dikelola'); ?> (<?php echo e($dikelolaCount ?? 0); ?>)
                    </a>
                </div>
            </div>

            
            <nav class="flex-1 overflow-y-auto p-3 space-y-1">
                <?php $__currentLoopData = ($classes ?? collect()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('relai.class', ['classroom' => $item->id, 'tab' => 'tugas'])); ?>"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition <?php echo e(isset($classroom) && $classroom->id === $item->id ? 'bg-[#E9E1F9] dark:bg-[#2B1F4E] text-[#3E0F8D] dark:text-[#F2EFF9]' : 'hover:bg-[#F4F3F8] dark:hover:bg-[#211B33]'); ?>">
                        <span class="w-10 h-10 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0"
                              style="background-color: <?php echo e($item->color); ?>; color: <?php echo e(strtoupper($item->color) === '#E4DA72' ? '#3E0F8D' : '#FFFFFF'); ?>">
                            <?php echo e($item->ab); ?>

                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold truncate"><?php echo e($item->name); ?></p>
                            <p class="text-xs text-[#5B5670] dark:text-[#A89FC4] truncate"><?php echo e($item->leader->name ?? ($lang === 'en' ? 'Leader' : 'Ketua')); ?></p>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>

            
            <div class="p-3 border-t border-[#ECE8F4] dark:border-[#2E2647] flex items-center justify-between gap-2">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-full bg-[#E4DA72] text-[#3E0F8D] font-extrabold text-sm flex items-center justify-center shrink-0">
                        <?php echo e($user->initials); ?>

                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-bold truncate"><?php echo e($user->name); ?></p>
                        <p class="text-xs text-[#5B5670] dark:text-[#A89FC4] truncate"><?php echo e($user->email); ?></p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('modal-profile-settings')?.classList.remove('hidden')"
                        aria-label="<?php echo e($lang === 'en' ? 'Profile menu' : 'Menu profil'); ?>"
                        class="w-9 h-9 rounded-xl hover:bg-[#F4F3F8] dark:hover:bg-[#211B33] flex items-center justify-center text-[#5B5670] dark:text-[#A89FC4] cursor-pointer">
                    &#8942;
                </button>
            </div>
        </aside>

        
        <main class="flex-1 lg:pl-72 pb-20 lg:pb-8">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    
    <div id="modal-profile-settings" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 shadow-2xl">
            <div class="flex items-center justify-between pb-3 border-b border-[#ECE8F4] dark:border-[#2E2647]">
                <h2 class="font-extrabold text-lg"><?php echo e($lang === 'en' ? 'Profile & Settings' : 'Profil & Pengaturan'); ?></h2>
                <button type="button" onclick="document.getElementById('modal-profile-settings').classList.add('hidden')" class="px-2 py-1 text-sm font-bold">&times;</button>
            </div>

            <div class="mt-4 space-y-4">
                <div>
                    <p class="text-xs font-extrabold text-[#3E0F8D] dark:text-[#E4DA72] mb-2"><?php echo e($lang === 'en' ? 'Appearance' : 'Tema tampilan'); ?></p>
                    <div class="grid grid-cols-2 gap-2">
                        <form method="POST" action="<?php echo e(route('relai.preferences')); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <input type="hidden" name="preferred_theme" value="light">
                            <button class="w-full py-2 rounded-xl text-xs font-bold border <?php echo e(!$isDark ? 'bg-[#3E0F8D] text-white border-[#3E0F8D]' : 'border-[#2E2647]'); ?>"><?php echo e($lang === 'en' ? 'Light' : 'Terang'); ?></button>
                        </form>
                        <form method="POST" action="<?php echo e(route('relai.preferences')); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <input type="hidden" name="preferred_theme" value="dark">
                            <button class="w-full py-2 rounded-xl text-xs font-bold border <?php echo e($isDark ? 'bg-[#3E0F8D] text-white border-[#3E0F8D]' : 'border-[#DDD6EC]'); ?>"><?php echo e($lang === 'en' ? 'Dark' : 'Gelap'); ?></button>
                        </form>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-extrabold text-[#3E0F8D] dark:text-[#E4DA72] mb-2"><?php echo e($lang === 'en' ? 'Language' : 'Bahasa'); ?></p>
                    <div class="grid grid-cols-2 gap-2">
                        <form method="POST" action="<?php echo e(route('relai.preferences')); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <input type="hidden" name="preferred_lang" value="id">
                            <button class="w-full py-2 rounded-xl text-xs font-bold border <?php echo e($lang === 'id' ? 'bg-[#3E0F8D] text-white border-[#3E0F8D]' : 'border-[#2E2647]'); ?>">Indonesia</button>
                        </form>
                        <form method="POST" action="<?php echo e(route('relai.preferences')); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                            <input type="hidden" name="preferred_lang" value="en">
                            <button class="w-full py-2 rounded-xl text-xs font-bold border <?php echo e($lang === 'en' ? 'bg-[#3E0F8D] text-white border-[#3E0F8D]' : 'border-[#DDD6EC]'); ?>">English</button>
                        </form>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-extrabold text-[#3E0F8D] dark:text-[#E4DA72] mb-2"><?php echo e($lang === 'en' ? 'Task notifications' : 'Notifikasi tugas'); ?></p>
                    <div class="rounded-xl border border-[#DDD6EC] dark:border-[#2E2647] p-3 space-y-2.5 bg-[#F4F3F8] dark:bg-[#211B33]">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-semibold text-[#5B5670] dark:text-[#A89FC4]"><?php echo e($lang === 'en' ? 'Push alerts when browser is closed' : 'Notifikasi saat browser ditutup'); ?></span>
                            <span id="push-status-label" class="px-2 py-0.5 rounded-md text-[11px] font-extrabold bg-[#E9E1F9] dark:bg-[#2B1F4E] text-[#3E0F8D] dark:text-[#E4DA72]">...</span>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" id="push-toggle-btn" onclick="toggleRelaiPush()"
                                    class="flex-1 py-2 px-3 rounded-xl bg-[#3E0F8D] text-white text-xs font-bold cursor-pointer">
                                <?php echo e($lang === 'en' ? 'Enable Notifications' : 'Aktifkan Notifikasi'); ?>

                            </button>
                            <button type="button" id="push-test-btn" onclick="sendRelaiTestPush()"
                                    class="hidden py-2 px-3 rounded-xl bg-[#E4DA72] text-[#3E0F8D] text-xs font-extrabold cursor-pointer">
                                <?php echo e($lang === 'en' ? 'Test' : 'Tes'); ?>

                            </button>
                        </div>
                        <p id="push-feedback" class="hidden text-[11px] font-semibold text-[#5B5670] dark:text-[#A89FC4]"></p>
                    </div>
                </div>

                <div id="pwa-install-wrap" class="hidden">
                    <button type="button" id="pwa-install-btn" onclick="installRelaiPwa()"
                            class="w-full py-2.5 rounded-xl border border-[#3E0F8D] dark:border-[#E4DA72] text-[#3E0F8D] dark:text-[#E4DA72] text-xs font-extrabold cursor-pointer">
                        <?php echo e($lang === 'en' ? 'Install Relai App (PWA)' : 'Pasang Aplikasi Relai (PWA)'); ?>

                    </button>
                    <p id="pwa-ios-hint" class="hidden text-[11px] text-[#5B5670] dark:text-[#A89FC4] mt-1.5 text-center">
                        <?php echo e($lang === 'en' ? 'On iPhone/iPad: tap Share then "Add to Home Screen".' : 'Di iPhone/iPad: tekan tombol Bagikan lalu pilih "Tambah ke Layar Utama".'); ?>

                    </p>
                </div>

                <form method="POST" action="<?php echo e(route('logout')); ?>" class="pt-2">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FDECEC] dark:bg-[#3A1B24] text-[#B3261E] dark:text-[#F6B2AC] text-sm font-bold">
                        <?php echo e($lang === 'en' ? 'Sign out' : 'Keluar'); ?>

                    </button>
                </form>
            </div>
        </div>
    </div>

    
    <div id="modal-add-class" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4">
        <div class="w-full max-w-md rounded-2xl bg-white dark:bg-[#181326] border border-[#DDD6EC] dark:border-[#2E2647] p-5 space-y-5 shadow-2xl">
            <div class="flex items-center justify-between">
                <h2 class="font-extrabold text-lg"><?php echo e($lang === 'en' ? 'Add / Join Class' : 'Tambah / Gabung Kelas'); ?></h2>
                <button type="button" onclick="document.getElementById('modal-add-class').classList.add('hidden')" class="px-2 py-1 text-lg font-bold">&times;</button>
            </div>
            <form method="POST" action="<?php echo e(route('relai.join')); ?>" class="space-y-3 border-b border-[#ECE8F4] dark:border-[#2E2647] pb-4">
                <?php echo csrf_field(); ?>
                <label class="block text-xs font-bold"><?php echo e($lang === 'en' ? 'Join with class code' : 'Gabung pakai kode kelas'); ?></label>
                <div class="flex gap-2">
                    <input name="code" required placeholder="<?php echo e($lang === 'en' ? 'e.g. IPA2-9X' : 'Contoh: IPA2-9X'); ?>" class="flex-1 h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm uppercase font-mono">
                    <button type="submit" class="px-4 rounded-xl bg-[#3E0F8D] text-white text-sm font-bold cursor-pointer"><?php echo e($lang === 'en' ? 'Join' : 'Gabung'); ?></button>
                </div>
            </form>
            <form method="POST" action="<?php echo e(route('relai.store')); ?>" class="space-y-3">
                <?php echo csrf_field(); ?>
                <label class="block text-xs font-bold"><?php echo e($lang === 'en' ? 'Create new class (as Leader)' : 'Buat kelas baru (jadi Ketua)'); ?></label>
                <input name="name" required placeholder="<?php echo e($lang === 'en' ? 'Class name (e.g. XII RPL 2)' : 'Nama kelas (misal: XII RPL 2)'); ?>" class="w-full h-11 px-3 rounded-xl border border-[#CFC8E0] dark:border-[#2E2647] bg-white dark:bg-[#211B33] text-sm">
                <button type="submit" class="w-full h-11 rounded-xl bg-[#E4DA72] text-[#3E0F8D] text-sm font-extrabold cursor-pointer"><?php echo e($lang === 'en' ? 'Create Class' : 'Buat Kelas Baru'); ?></button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const isEn = <?php echo json_encode($lang === 'en', 15, 512) ?>;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const vapidPublicKey = document.querySelector('meta[name="vapid-public-key"]')?.getAttribute('content') || '';
            const subscribeUrl = <?php echo json_encode(route('relai.push.subscribe'), 15, 512) ?>;
            const unsubscribeUrl = <?php echo json_encode(route('relai.push.unsubscribe'), 15, 512) ?>;
            const testPushUrl = <?php echo json_encode(route('relai.push.test'), 15, 512) ?>;

            let swRegistration = null;
            let deferredInstallPrompt = null;

            function urlBase64ToUint8Array(base64String) {
                const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
                const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
                const rawData = window.atob(base64);
                const outputArray = new Uint8Array(rawData.length);
                for (let i = 0; i < rawData.length; ++i) {
                    outputArray[i] = rawData.charCodeAt(i);
                }
                return outputArray;
            }

            function setFeedback(text, isError) {
                const el = document.getElementById('push-feedback');
                if (!el) return;
                if (!text) {
                    el.classList.add('hidden');
                    el.textContent = '';
                    return;
                }
                el.textContent = text;
                el.classList.remove('hidden', 'text-[#B3261E]', 'text-[#1B5E20]');
                el.classList.add(isError ? 'text-[#B3261E]' : 'text-[#1B5E20]');
            }

            async function refreshPushUi() {
                const statusEl = document.getElementById('push-status-label');
                const toggleBtn = document.getElementById('push-toggle-btn');
                const testBtn = document.getElementById('push-test-btn');
                if (!statusEl || !toggleBtn || !testBtn) return;

                if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
                    statusEl.textContent = isEn ? 'Unsupported' : 'Tidak didukung';
                    toggleBtn.disabled = true;
                    toggleBtn.classList.add('opacity-50');
                    return;
                }

                if (!window.isSecureContext) {
                    statusEl.textContent = 'HTTPS / localhost';
                    setFeedback(isEn ? 'Open via http://127.0.0.1:8000 or HTTPS to enable push.' : 'Buka lewat http://127.0.0.1:8000 atau HTTPS agar notifikasi aktif.', true);
                    return;
                }

                if (Notification.permission === 'denied') {
                    statusEl.textContent = isEn ? 'Blocked' : 'Diblokir';
                    setFeedback(isEn ? 'Allow notifications in browser site settings.' : 'Izinkan notifikasi di pengaturan situs browser.', true);
                    return;
                }

                const reg = swRegistration || await navigator.serviceWorker.ready;
                const sub = await reg.pushManager.getSubscription();
                if (sub) {
                    statusEl.textContent = isEn ? 'Active' : 'Aktif';
                    toggleBtn.textContent = isEn ? 'Disable Notifications' : 'Nonaktifkan Notifikasi';
                    toggleBtn.classList.remove('bg-[#3E0F8D]', 'text-white');
                    toggleBtn.classList.add('bg-white', 'dark:bg-[#181326]', 'text-[#B3261E]', 'border', 'border-[#DDD6EC]');
                    testBtn.classList.remove('hidden');
                } else {
                    statusEl.textContent = isEn ? 'Off' : 'Nonaktif';
                    toggleBtn.textContent = isEn ? 'Enable Notifications' : 'Aktifkan Notifikasi';
                    toggleBtn.classList.add('bg-[#3E0F8D]', 'text-white');
                    toggleBtn.classList.remove('bg-white', 'dark:bg-[#181326]', 'text-[#B3261E]', 'border', 'border-[#DDD6EC]');
                    testBtn.classList.add('hidden');
                }
            }

            window.toggleRelaiPush = async function () {
                setFeedback('', false);
                try {
                    const reg = swRegistration || await navigator.serviceWorker.register('/sw.js');
                    swRegistration = reg;
                    await navigator.serviceWorker.ready;

                    const existing = await reg.pushManager.getSubscription();
                    if (existing) {
                        await fetch(unsubscribeUrl, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                            body: JSON.stringify({ endpoint: existing.endpoint }),
                        });
                        await existing.unsubscribe();
                        setFeedback(isEn ? 'Task notifications disabled.' : 'Notifikasi tugas dinonaktifkan.', false);
                        await refreshPushUi();
                        return;
                    }

                    if (!vapidPublicKey) {
                        setFeedback(isEn ? 'VAPID_PUBLIC_KEY is empty. Run: php artisan relai:vapid' : 'VAPID_PUBLIC_KEY masih kosong. Jalankan: php artisan relai:vapid', true);
                        return;
                    }

                    const perm = await Notification.requestPermission();
                    if (perm !== 'granted') {
                        await refreshPushUi();
                        return;
                    }

                    const subscription = await reg.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: urlBase64ToUint8Array(vapidPublicKey),
                    });

                    const jsonSub = subscription.toJSON();
                    const res = await fetch(subscribeUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                        body: JSON.stringify({
                            endpoint: jsonSub.endpoint,
                            keys: jsonSub.keys,
                            contentEncoding: (PushManager.supportedContentEncodings && PushManager.supportedContentEncodings[0]) || 'aes128gcm',
                        }),
                    });

                    if (!res.ok) {
                        throw new Error('HTTP ' + res.status);
                    }

                    setFeedback(isEn ? 'Task notifications enabled!' : 'Notifikasi tugas berhasil diaktifkan!', false);
                    await refreshPushUi();
                } catch (err) {
                    setFeedback((isEn ? 'Failed: ' : 'Gagal: ') + (err?.message || err), true);
                }
            };

            window.sendRelaiTestPush = async function () {
                setFeedback('', false);
                try {
                    const res = await fetch(testPushUrl, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                    });
                    const data = await res.json();
                    setFeedback(data.message || (res.ok ? 'OK' : 'Error'), !res.ok || !data.ok);
                } catch (err) {
                    setFeedback((isEn ? 'Failed: ' : 'Gagal: ') + (err?.message || err), true);
                }
            };

            window.installRelaiPwa = async function () {
                if (!deferredInstallPrompt) return;
                deferredInstallPrompt.prompt();
                await deferredInstallPrompt.userChoice;
                deferredInstallPrompt = null;
                document.getElementById('pwa-install-wrap')?.classList.add('hidden');
            };

            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                deferredInstallPrompt = e;
                const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
                if (!isStandalone) {
                    document.getElementById('pwa-install-wrap')?.classList.remove('hidden');
                }
            });

            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('/sw.js').then((reg) => {
                    swRegistration = reg;
                    refreshPushUi();
                }).catch(() => {
                    refreshPushUi();
                });
            }

            const isIos = /iphone|ipad|ipod/i.test(window.navigator.userAgent);
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
            if (isIos && !isStandalone) {
                document.getElementById('pwa-install-wrap')?.classList.remove('hidden');
                document.getElementById('pwa-install-btn')?.classList.add('hidden');
                document.getElementById('pwa-ios-hint')?.classList.remove('hidden');
            }
        })();
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\relai-laravel\resources\views/layouts/relai.blade.php ENDPATH**/ ?>