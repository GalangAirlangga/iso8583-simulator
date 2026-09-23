<?php

use App\Services\TelegramAlertService;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// ──────────────────────────────────────────
// Contoh 1: Health check OK
// ──────────────────────────────────────────
echo "=== HEALTH CHECK OK ===\n\n";
echo TelegramAlertService::ok('Health check')
    ->bullet('Gateway running, PID 132057, uptime 1d8h')
    ->bullet('Disk: 46 % | Mem: 73 %')
    ->bullet('Error log (5 menit): 0 file → bersih')
    ->footnote('Lanjut monitoring jam 21:00')
    ->footnote('Error? cek ~/.hermes/logs/errors.log')
    ->build();

// ──────────────────────────────────────────
// Contoh 2: Error dengan spoiler (response code sensitif)
// ──────────────────────────────────────────
echo "\n=== ERROR ALERT ===\n\n";
echo TelegramAlertService::error('ISO8583 simulator')
    ->bullet('TCP server gagal bind port 9001')
    ->bullet('Error: Address already in use')
    ->code("php artisan simulator:serve --port=9001\nPort 9001 already in use. Use --port=9002")
    ->spoiler('RC=05 Do Not Honor')  // sensitif
    ->footnote('Fix: kill proses lama atau ganti port')
    ->build();

// ──────────────────────────────────────────
// Contoh 3: Warning + inline keyboard untuk konfirmasi
// ──────────────────────────────────────────
echo "\n=== WARNING + KONFIRMASI ===\n\n";
echo TelegramAlertService::warn('Restart diperlukan')
    ->bullet('Gateway update config baru')
    ->bullet('Harus restart agar apply')
    ->line('')
    ->line('**Apakah lo mau restart sekarang?**')
    ->build();

// ──────────────────────────────────────────
// Contoh 4: Raw ISO8583 request/response
// ──────────────────────────────────────────
echo "\n=== ISO8583 RAW ===\n\n";
echo TelegramAlertService::make()
    ->header('ISO8583 Transaction')
    ->bullet('MTI: `0200` → `0210`')
    ->bullet('PAN: `1111111111111111`')
    ->bullet('Amount: `000000010000`')
    ->bullet('RC: `00` (Approved)')
    ->code("02007220000008C000001641111111111111110000000000000100000915151200123456987654321012TERM0001MERCHANT123    ")
    ->footnote('Profile: Echo Demo (mode=echo)')
    ->build();

// ──────────────────────────────────────────
// Contoh 5: Escape MarkdownV2
// ──────────────────────────────────────────
echo "\n=== ESCAPE TEST ===\n\n";
$raw = "Path: /home/gengar/.hermes/logs/errors.log (has _underscore_ *asterisk* `code`)";
echo TelegramAlertService::escape($raw);