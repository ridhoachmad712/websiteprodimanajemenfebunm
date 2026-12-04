<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Halaman /akreditasi berubah dari konten tunggal menjadi bentuk "Akreditasi"
 * (status terkini + arsip dokumen). Teks yang sudah ditulis admin dipindah ke
 * pengantar; placeholder bawaan seeder dibuang.
 */
return new class extends Migration
{
    private const PLACEHOLDER = 'Konten halaman Akreditasi akan diisi melalui panel admin.';

    public function up(): void
    {
        $page = DB::table('pages')->where('slug', 'akreditasi')->first();

        if (! $page || $page->sections !== null) {
            return; // belum ada, atau sudah memakai bentuk section/template
        }

        $content = (string) $page->content;
        $intro = trim(strip_tags($content)) === self::PLACEHOLDER ? '' : $content;

        DB::table('pages')->where('id', $page->id)->update([
            'sections' => json_encode([
                '_template' => 'akreditasi',
                '_data' => ['intro' => $intro, 'periods' => [], 'items' => []],
            ]),
            'content' => null,
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        $page = DB::table('pages')->where('slug', 'akreditasi')->first();
        $sections = $page ? json_decode((string) $page->sections, true) : null;

        if (($sections['_template'] ?? null) !== 'akreditasi') {
            return;
        }

        DB::table('pages')->where('id', $page->id)->update([
            'content' => $sections['_data']['intro'] ?? '',
            'sections' => null,
            'updated_at' => now(),
        ]);
    }
};
