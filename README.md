# ISO8583 Simulator

Simulator ISO8583 berbasis **Laravel 12** + library [`terminalhero/iso8583`](https://github.com/TerminalHero/parser-iso8583).

Terima request ISO8583 via **TCP**, balikin response sesuai profile yang diset lewat **UI web** — tiap bit (2-128) bisa di-set nilainya, mode **echo** (balikin semua field request) atau **custom** (cuma field yang diset).

## Fitur

- **UI Web** — daftar profile, grid bit 2-128, enable/disable per bit, set nilai per bit, response MTI + RC.
- **TCP Server** — `php artisan simulator:serve` listen port 9001, parse request ISO8583, kirim response.
- **Echo Mode** — balikin semua field request, MTI jadi response, RC dari profile.
- **Custom Mode** — cuma field bit yang enabled & bernilai yang dikirim, sisanya drop.
- **Logging** — semua request/response tercatat (raw + parsed JSON), status error.
- **Test Parse** — tempel raw message di UI buat inspect tanpa server.

## Setup

```bash
composer install
cp .env.example .env
touch database/database.sqlite
php artisan migrate
php artisan serve   # web UI di :8000
```

## Jalankan TCP Simulator

```bash
# pakai profile aktif pertama
php artisan simulator:serve --port=9001

# atau profile spesifik
php artisan simulator:serve --port=9001 --profile=3
```

Kirim request:

```bash
printf '02007220000008C000001641111111111111110000000000000100000915151200123456987654321012TERM0001MERCHANT123    ' | nc 127.0.0.1 9001
```

Response echo (0210 + bit 39 = 00):

```
0210722000000AC00000164111111111111111000000000000010000091515120012345698765432101200TERM0001MERCHANT123
```

## Profile

| Field | Keterangan |
|---|---|
| name | Nama profile |
| mode | `echo` / `custom` |
| response_mti | MTI response (default `0210`) |
| response_code | Bit 39 (default `00`) |
| active | Profile aktif untuk TCP server |

### Konfigurasi Bit

Setiap bit 2-128 bisa:
- **Enabled** — bit masuk ke response
- **Value** — nilai field (kosong = bit tidak dikirim)
- Di **echo mode**, bit di luar yang di-set otomatis di-copy dari request; bit 39 selalu dari `response_code` profile.
- Di **custom mode**, cuma field yang enabled & bernilai yang dikirim + bit 39 dari profile.

## Dependencies

- Laravel 12
- `terminalhero/iso8583` (local path, `composer config repositories.terminalhero path ~/th-parser`)