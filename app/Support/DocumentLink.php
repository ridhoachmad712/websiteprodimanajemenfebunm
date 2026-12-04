<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Info tampilan untuk tautan dokumen di halaman publik: jenis file, ukuran
 * (bila file tersimpan di disk public), dan apakah bisa dibuka di browser.
 */
final class DocumentLink
{
    private ?string $path;

    public function __construct(public readonly string $url)
    {
        $this->path = $this->resolveLocalPath($url);
    }

    public static function make(?string $url): ?self
    {
        $url = trim((string) $url);

        return $url === '' || $url === '#' ? null : new self($url);
    }

    /** Alamat untuk tautan; file lokal memakai path relatif agar tidak bergantung pada APP_URL. */
    public function href(): string
    {
        if (! $this->isLocal()) {
            return $this->url;
        }

        $prefix = rtrim((string) parse_url(Storage::disk('public')->url(''), PHP_URL_PATH), '/');

        return $prefix.'/'.implode('/', array_map('rawurlencode', explode('/', $this->path)));
    }

    /** File diunggah ke situs ini (bukan tautan luar). */
    public function isLocal(): bool
    {
        return $this->path !== null;
    }

    /** Ekstensi huruf besar, mis. PDF; null bila tidak diketahui. */
    public function extension(): ?string
    {
        $ext = pathinfo((string) parse_url($this->url, PHP_URL_PATH), PATHINFO_EXTENSION);

        return $ext !== '' && strlen($ext) <= 5 ? strtoupper($ext) : null;
    }

    /** Ukuran file lokal yang mudah dibaca, mis. "2,4 MB". */
    public function sizeLabel(): ?string
    {
        if (! $this->isLocal() || ! Storage::disk('public')->exists($this->path)) {
            return null;
        }

        $bytes = Storage::disk('public')->size($this->path);

        return $bytes >= 1048576
            ? number_format($bytes / 1048576, 1, ',', '.').' MB'
            : max(1, (int) round($bytes / 1024)).' KB';
    }

    /** PDF dan gambar bisa dilihat langsung di tab baru. */
    public function isViewable(): bool
    {
        return in_array($this->extension(), ['PDF', 'JPG', 'JPEG', 'PNG', 'WEBP'], true);
    }

    public function isGoogleDrive(): bool
    {
        return in_array(parse_url($this->url, PHP_URL_HOST), ['drive.google.com', 'docs.google.com'], true);
    }

    private function resolveLocalPath(string $url): ?string
    {
        $host = parse_url($url, PHP_URL_HOST);
        if ($host !== null && $host !== parse_url(Storage::disk('public')->url(''), PHP_URL_HOST) && $host !== request()->getHost()) {
            return null;
        }

        $path = (string) parse_url($url, PHP_URL_PATH);
        $prefix = (string) parse_url(Storage::disk('public')->url(''), PHP_URL_PATH);
        $prefix = rtrim($prefix, '/').'/';

        if (! str_starts_with($path, $prefix)) {
            return null;
        }

        $relative = rawurldecode(substr($path, strlen($prefix)));

        return $relative !== '' && ! str_contains($relative, '..') ? $relative : null;
    }
}
