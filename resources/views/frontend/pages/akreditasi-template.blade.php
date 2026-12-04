{{-- Halaman bentuk "Akreditasi". Variabel: $data (template _data) --}}
@php
    $periods = collect($data['periods'] ?? [])->sortByDesc(fn ($p) => $p['tahun'] ?? 0)->values();
    $current = $periods->first();
    $history = $periods->slice(1)->filter(fn ($p) => !empty($p['tahun']) || !empty($p['peringkat']));

    // Semua dokumen dalam satu daftar: tahun terbaru dulu, dokumen tanpa tahun di akhir.
    $docs = collect($data['items'] ?? [])
        ->map(fn ($d, $i) => $d + ['link' => \App\Support\DocumentLink::make($d['url'] ?? null), '_order' => $i])
        ->sortBy([fn ($a, $b) => ($b['tahun'] ?? 0) <=> ($a['tahun'] ?? 0), fn ($a, $b) => $a['_order'] <=> $b['_order']])
        ->values();
    // Tahun hanya perlu ditampilkan bila dokumen berasal dari lebih dari satu tahun.
    $showYear = $docs->pluck('tahun')->filter()->unique()->count() > 1;
@endphp

@if (!empty($data['intro']))
    <div class="markdown accr-intro">{!! $data['intro'] !!}</div>
@endif

@if ($periods->isEmpty() && $docs->isEmpty())
    <div class="empty accr-empty">
        <p class="empty-title">Dokumen akreditasi belum diunggah</p>
        <p class="empty-subtitle text-secondary">Silakan kembali lagi nanti, atau hubungi sekretariat program studi melalui halaman <a href="{{ url('/hubungi-kami') }}">Hubungi Kami</a>.</p>
    </div>
@else
    <section class="accr-current {{ $current ? '' : 'accr-current--docs-only' }}" aria-labelledby="accrDocsTitle">
        @if ($current)
            <div class="accr-status">
                <p class="accr-status-label">Status akreditasi saat ini</p>
                @if (!empty($current['peringkat']))<p class="accr-grade">{{ $current['peringkat'] }}</p>@endif
                @if (!empty($current['lembaga']))<p class="accr-agency">{{ $current['lembaga'] }}</p>@endif
                <dl class="accr-facts">
                    @if (!empty($current['nomor_sk']))<div><dt>Nomor SK</dt><dd>{{ $current['nomor_sk'] }}</dd></div>@endif
                    @if (!empty($current['tahun']))<div><dt>Tahun SK</dt><dd>{{ $current['tahun'] }}</dd></div>@endif
                    @if (!empty($current['berlaku']))<div><dt>Berlaku hingga</dt><dd>{{ $current['berlaku'] }}</dd></div>@endif
                </dl>
                @if ($history->isNotEmpty())
                    <div class="accr-history">
                        <p class="accr-history-title">Riwayat akreditasi</p>
                        <ul>
                            @foreach ($history as $p)
                                <li><span>{{ $p['tahun'] ?? '' }}</span> {{ collect([$p['peringkat'] ?? null, $p['lembaga'] ?? null])->filter()->implode(', ') }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif
        <div class="accr-current-docs">
            {{-- Judul disembunyikan secara visual; tetap dibaca pembaca layar sebagai penanda bagian. --}}
            <h2 id="accrDocsTitle" class="visually-hidden">Dokumen akreditasi</h2>
            @forelse ($docs as $doc)
                @include('frontend.pages.akreditasi-document', ['doc' => $doc, 'showYear' => $showYear])
            @empty
                <p class="text-secondary accr-none">Dokumen akreditasi belum diunggah.</p>
            @endforelse
        </div>
    </section>
@endif
