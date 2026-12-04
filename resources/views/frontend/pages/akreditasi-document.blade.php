{{-- Satu baris dokumen akreditasi. Variabel: $doc (dengan 'link' => DocumentLink|null),
     $showYear (opsional, tampilkan tahun), $category (opsional, untuk filter) --}}
@php
    $link = $doc['link'];
    $ext = $link?->extension();
    $size = $link?->sizeLabel();
    $icon = match ($ext) {
        'PDF' => 'ti-file-type-pdf',
        'DOC', 'DOCX' => 'ti-file-type-doc',
        'XLS', 'XLSX' => 'ti-file-spreadsheet',
        'PPT', 'PPTX' => 'ti-file-type-ppt',
        'ZIP' => 'ti-file-zip',
        'JPG', 'JPEG', 'PNG', 'WEBP' => 'ti-photo',
        default => 'ti-file-text',
    };
    $title = $doc['label'] ?: ($doc['category'] ?? 'Dokumen akreditasi');
@endphp
<div class="modern-document accr-doc" @isset($category) data-collection-item data-category="{{ $category }}" @endisset>
    <i class="ti {{ $icon }}" aria-hidden="true"></i>
    <div>
        @php
            $eyebrow = collect([
                !empty($doc['category']) && $doc['category'] !== $title ? $doc['category'] : null,
                ($showYear ?? false) && !empty($doc['tahun']) ? $doc['tahun'] : null,
            ])->filter()->implode(', ');
        @endphp
        @if ($eyebrow !== '')<span class="eyebrow">{{ $eyebrow }}</span>@endif
        <h3>{{ $title }}</h3>
        @if (!empty($doc['description']))<p>{{ $doc['description'] }}</p>@endif
        @if ($link && $link->isLocal() && ($ext || $size))<p class="accr-doc-meta">{{ collect([$ext, $size])->filter()->implode(', ') }}</p>@endif
    </div>
    <div class="accr-doc-actions">
        @if (! $link)
            <span class="text-secondary small">File belum tersedia</span>
        @elseif ($link->isLocal())
            @if ($link->isViewable())
                <a class="btn btn-outline-primary" href="{{ $link->href() }}" target="_blank" rel="noopener">Lihat<span class="visually-hidden"> {{ $title }} di tab baru</span></a>
            @endif
            <a class="btn btn-primary" href="{{ $link->href() }}" download="{{ Str::slug($title) }}{{ $ext ? '.'.strtolower($ext) : '' }}"><i class="ti ti-download me-2" aria-hidden="true"></i>Unduh {{ $ext ?? 'file' }}<span class="visually-hidden">: {{ $title }}</span></a>
        @else
            <a class="btn btn-primary" href="{{ $link->href() }}" target="_blank" rel="noopener"><i class="ti ti-external-link me-2" aria-hidden="true"></i>{{ $link->isGoogleDrive() ? 'Buka di Google Drive' : 'Buka dokumen' }}<span class="visually-hidden">: {{ $title }} (tab baru)</span></a>
        @endif
    </div>
</div>
