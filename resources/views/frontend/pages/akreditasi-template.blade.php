{{-- Halaman bentuk "Akreditasi". Variabel: $data (template _data) --}}
@php
    $periods = collect($data['periods'] ?? [])->sortByDesc(fn ($p) => $p['tahun'] ?? 0)->values();
    $docs = collect($data['items'] ?? [])->map(fn ($d) => $d + ['link' => \App\Support\DocumentLink::make($d['url'] ?? null)]);

    $current = $periods->first();
    $years = $periods->pluck('tahun')->merge($docs->pluck('tahun'))->filter()->unique()->sortDesc()->values();
    $currentYear = $current['tahun'] ?? $years->first();

    $currentDocs = $docs->filter(fn ($d) => $currentYear === null || ($d['tahun'] ?? null) === $currentYear);
    $archiveYears = $years->reject(fn ($y) => $y === $currentYear)->values();
    $periodByYear = $periods->filter(fn ($p) => ! empty($p['tahun']))->keyBy('tahun');
    $docsByYear = $docs->filter(fn ($d) => ! empty($d['tahun']))->groupBy('tahun');
    $undatedDocs = $currentYear === null ? collect() : $docs->filter(fn ($d) => empty($d['tahun']));

    $archiveDocCount = $docs->count() - $currentDocs->count();
    $showFilter = $archiveDocCount > 4;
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
    <section class="accr-current {{ $current ? '' : 'accr-current--docs-only' }}" aria-labelledby="accrCurrentTitle">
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
            </div>
        @endif
        <div class="accr-current-docs">
            {{-- Judul disembunyikan secara visual; tetap dibaca pembaca layar sebagai penanda bagian. --}}
            <h2 id="accrCurrentTitle" class="visually-hidden">Dokumen akreditasi {{ $currentYear ?? 'terbaru' }}</h2>
            @forelse ($currentDocs as $doc)
                @include('frontend.pages.akreditasi-document', ['doc' => $doc])
            @empty
                <p class="text-secondary accr-none">Dokumen untuk periode ini belum diunggah.</p>
            @endforelse
        </div>
    </section>

    @if ($archiveYears->isNotEmpty() || $undatedDocs->isNotEmpty())
        <section class="accr-archive" aria-labelledby="accrArchiveTitle" @if ($showFilter) data-local-collection @endif>
            <h2 id="accrArchiveTitle" class="section-title">Arsip akreditasi sebelumnya</h2>
            @if ($showFilter)
                @include('frontend.partials.collection-filter', [
                    'searchLabel' => 'Cari dokumen arsip',
                    'categoryLabel' => 'Tahun',
                    'categoryAll' => 'Semua tahun',
                    'filterCategories' => $archiveYears->mapWithKeys(fn ($y) => [$y => $y])->when($undatedDocs->isNotEmpty(), fn ($c) => $c->put('lainnya', 'Dokumen lain')),
                ])
            @endif

            @foreach ($archiveYears as $year)
                @php($period = $periodByYear->get($year))
                <div class="accr-year" data-collection-group>
                    <h3 class="accr-year-head">
                        <span class="accr-year-num">{{ $year }}</span>
                        @if ($period)
                            <span class="accr-year-meta">{{ collect([$period['peringkat'] ?? null, $period['lembaga'] ?? null])->filter()->implode(', ') }}@if (!empty($period['nomor_sk']))<span class="accr-year-sk">SK {{ $period['nomor_sk'] }}</span>@endif</span>
                        @endif
                    </h3>
                    @forelse ($docsByYear->get($year, collect()) as $doc)
                        @include('frontend.pages.akreditasi-document', ['doc' => $doc, 'category' => $year])
                    @empty
                        <p class="text-secondary accr-none" data-collection-item data-category="{{ $year }}">Dokumen periode ini belum diunggah.</p>
                    @endforelse
                </div>
            @endforeach

            @if ($undatedDocs->isNotEmpty())
                <div class="accr-year" data-collection-group>
                    <h3 class="accr-year-head"><span class="accr-year-num accr-year-num--text">Dokumen lain</span></h3>
                    @foreach ($undatedDocs as $doc)
                        @include('frontend.pages.akreditasi-document', ['doc' => $doc, 'category' => 'lainnya'])
                    @endforeach
                </div>
            @endif
        </section>
    @endif
@endif
