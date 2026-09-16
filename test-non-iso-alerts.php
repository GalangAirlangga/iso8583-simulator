<?php

use App\Services\TelegramAlertService;

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// ── Non-ISO8583 alerts ──────────────────────────────────────

echo "=== CRON GAGAL ===\n\n";
echo TelegramAlertService::error('Cron health-check-hourly gagal')
    ->bullet('Script exit code 1')
    ->bullet('Error log: 8 file fresh ERROR dalam 5 menit')
    ->code("🚨 HEALTH CHECK\n\n● Fresh error logs: 8 file(s) dalam 5 menit terakhir")
    ->footnote('Root cause: pattern HH:MM tanpa tanggal → log lama keanggap fresh')
    ->footnote('Fix: update script cek YYYY-MM-DD HH:MM (done)')
    ->build();

echo "\n=== GATEWAY DOWN ===\n\n";
echo TelegramAlertService::error('Hermes gateway DOWN')
    ->bullet('Process hermes_cli.main gateway run: NOT RUNNING')
    ->bullet('Port 18789: no listener')
    ->line('')
    ->line('**Restart otomatis? (y/n)**')
    ->build();

echo "\n=== DISK FULL ===\n\n";
echo TelegramAlertService::warn('Disk usage tinggi')
    ->bullet('/home/gengar: 92 % (1.8 TB / 2.0 TB)')
    ->bullet('Top folders:')
    ->inline('~/.hermes/logs: 2.1 GB')
    ->inline('~/.cache: 890 MB')
    ->inline('docker overlay2: 4.2 GB')
    ->footnote('Cleanup: du -sh ~/.hermes/logs ~/.cache && rm rotated logs')
    ->build();

echo "\n=== MODEL QUOTA ===\n\n";
echo TelegramAlertService::warn('Model quota habis')
    ->bullet('antigravity/claude-sonnet-4-6: 429 (reset 21 Sep)')
    ->bullet('kiro/claude-sonnet-4.5: 402 (monthly limit)')
    ->bullet('gemini-cli/gemini-3-flash: 403')
    ->line('')
    ->line('9router auto-failover ke oc-only ✅')
    ->build();

echo "\n=== DEPLOY SUCCESS ===\n\n";
echo TelegramAlertService::ok('Deploy iso8583-simulator')
    ->bullet('Commit: 8f3c6cc (em dash fix 51 instance)')
    ->bullet('Vercel: https://iso8583-simulator.vercel.app')
    ->bullet('Tests: 12 pass, 0 fail')
    ->build();

echo "\n=== TUNNEL URL ===\n\n";
echo TelegramAlertService::ok('Tunnel aktif')
    ->bullet('loca.lt: https://little-singers-design.loca.lt')
    ->bullet('Port: 8080 → HTTP 200')
    ->bullet('Buka di HP (mobile data OK)')
    ->build();

echo "\n=== MEMORY FULL ===\n\n";
echo TelegramAlertService::warn('Memory 99 %')
    ->bullet('2,183 / 2,200 chars')
    ->bullet('14 entry basi dihapus → 17 %')
    ->footnote('Auto-cleanup jalan saat penuh')
    ->build();