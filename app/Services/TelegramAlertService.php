<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * TelegramAlertService
 *
 * Bantu generate pesan Telegram yang:
 * - ringkas (header → bullet → code → rekomendasi)
 * - otomatis escape MarkdownV2 (supaya ga jadi escaped ketika user ketik underscore/asterisk)
 * - optional inline keyboard buat konfirmasi
 *
 * Contoh pemakaian:
 *   $alert = TelegramAlertService::error(...)
 *       ->inlineKeyboard([['Ya','confirm'], ['Batal','cancel']])
 *       ->build();
 */
class TelegramAlertService
{
    private string $header = '';
    private array $lines = [];
    private array $footnotes = [];
    private ?array $keyboard = null;

    // ── factory ──────────────────────────────────────────────

    public static function make(): self
    {
        return new self();
    }

    public static function error(string $title): self
    {
        return (new self())->header('🚨 ' . $title);
    }

    public static function warn(string $title): self
    {
        return (new self())->header('⚠️ ' . $title);
    }

    public static function ok(string $title): self
    {
        return (new self())->header('✅ ' . $title);
    }

    // ── builder ──────────────────────────────────────────────

    public function header(string $text): self
    {
        $this->header = $text;
        return $this;
    }

    /** Tambah baris bullet */
    public function bullet(string $text): self
    {
        $this->lines[] = '• ' . $text;
        return $this;
    }

    /** Tambah baris berdiri sendiri (tanpa bullet) */
    public function line(string $text): self
    {
        $this->lines[] = $text;
        return $this;
    }

    /** Tambah code block */
    public function code(string $text, ?string $lang = null): self
    {
        $this->lines[] = "```" . ($lang ?? '') . "\n" . $text . "\n```";
        return $this;
    }

    /** Tambah inline code */
    public function inline(string $text): self
    {
        $this->lines[] = '`' . $text . '`';
        return $this;
    }

    /** Tambah footnote (di akhir, dipisah) */
    public function footnote(string $text): self
    {
        $this->footnotes[] = $text;
        return $this;
    }

    /** Tambah collapsible quote block */
    public function quote(string $text): self
    {
        $this->lines[] = '> ' . $text;
        return $this;
    }

    /** Tambah spoiler */
    public function spoiler(string $text): self
    {
        $this->lines[] = '||' . $text . '||';
        return $this;
    }

    /** Tambah tombol inline (konfirmasi) */
    public function inlineKeyboard(array $rows): self
    {
        $this->keyboard = $rows;
        return $this;
    }

    // ── build ────────────────────────────────────────────────

    public function build(): string
    {
        $out = [];

        if ($this->header !== '') {
            $out[] = $this->header;
        }

        if ($this->lines !== []) {
            $out[] = implode("\n", $this->lines);
        }

        if ($this->footnotes !== []) {
            $out[] = "\n**Catatan:**\n" . implode("\n", $this->footnotes);
        }

        return implode("\n\n", $out);
    }

    /** Escape MarkdownV2 — escape: _ * [ ] ( ) ~ ` > # + - = | { } . ! */
    public static function escape(string $text): string
    {
        return preg_replace('/([_*\[\]\(\)~`>#\+\-=|{}\.!])/', '\\\\$1', $text);
    }
}