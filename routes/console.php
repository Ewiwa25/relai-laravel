<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('relai:vapid', function () {
    if (! class_exists(\Minishlink\WebPush\VAPID::class)) {
        $this->error('minishlink/web-push belum terpasang. Jalankan "composer update" terlebih dahulu.');
        return 1;
    }

    $keys = \Minishlink\WebPush\VAPID::createVapidKeys();
    $envPath = base_path('.env');
    if (! file_exists($envPath)) {
        $this->error('.env tidak ditemukan.');
        return 1;
    }

    $content = (string) file_get_contents($envPath);
    $pairs = [
        'VAPID_SUBJECT' => 'mailto:admin@relai.id',
        'VAPID_PUBLIC_KEY' => $keys['publicKey'],
        'VAPID_PRIVATE_KEY' => $keys['privateKey'],
    ];

    foreach ($pairs as $k => $v) {
        if (preg_match('/^' . preg_quote($k, '/') . '=.*/m', $content)) {
            if ($k === 'VAPID_SUBJECT' && ! preg_match('/^VAPID_SUBJECT=\s*$/m', $content)) {
                continue;
            }
            $content = (string) preg_replace('/^' . preg_quote($k, '/') . '=.*/m', $k . '=' . $v, $content);
        } else {
            $content = rtrim($content) . "\n" . $k . '=' . $v . "\n";
        }
    }

    file_put_contents($envPath, $content);
    $this->info('Kunci VAPID berhasil dibuat dan disimpan ke .env!');
    $this->line('VAPID_PUBLIC_KEY=' . $keys['publicKey']);
    return 0;
})->purpose('Generate VAPID keys for Relai Web Push notifications');
