@php
    // Halaman yang disimpan tanpa item menyimpan items = []; tetap tampilkan satu baris kosong
    // agar langsung bisa diisi. Baris kosong diabaikan saat disimpan.
    $items = array_values(($data['items'] ?? []) ?: [[]]);
    $periods = array_values(($data['periods'] ?? []) ?: [[]]);
    $rowLists = match ($template) {
        'akreditasi' => ['periods' => $periods, 'items' => $items],
        'landing', 'documents', 'faq', 'timeline' => ['items' => $items],
        default => [],
    };
@endphp

@if ($template === 'landing')
    <div class="card mb-3"><div class="card-body">
        <div class="row">
            <div class="col-md-4 mb-3"><label class="form-label">Eyebrow</label><input class="form-control" name="template_data[eyebrow]" value="{{ old('template_data.eyebrow', $data['eyebrow'] ?? '') }}"></div>
            <div class="col-md-8 mb-3"><label class="form-label">Judul Hero</label><input class="form-control" name="template_data[hero_title]" value="{{ old('template_data.hero_title', $data['hero_title'] ?? '') }}"></div>
        </div>
        <label class="form-label">Subjudul Hero</label><textarea class="form-control mb-3" name="template_data[hero_subtitle]" rows="2">{{ old('template_data.hero_subtitle', $data['hero_subtitle'] ?? '') }}</textarea>
        <div class="row">
            <div class="col-md-3 mb-3"><label class="form-label">Tombol Utama</label><input class="form-control" name="template_data[primary_label]" value="{{ old('template_data.primary_label', $data['primary_label'] ?? '') }}"></div>
            <div class="col-md-3 mb-3"><label class="form-label">URL Utama</label><input class="form-control" name="template_data[primary_url]" value="{{ old('template_data.primary_url', $data['primary_url'] ?? '') }}"></div>
            <div class="col-md-3 mb-3"><label class="form-label">Tombol Kedua</label><input class="form-control" name="template_data[secondary_label]" value="{{ old('template_data.secondary_label', $data['secondary_label'] ?? '') }}"></div>
            <div class="col-md-3 mb-3"><label class="form-label">URL Kedua</label><input class="form-control" name="template_data[secondary_url]" value="{{ old('template_data.secondary_url', $data['secondary_url'] ?? '') }}"></div>
        </div>
        <label class="form-label">Konten Pendukung</label><textarea class="form-control editor-template" name="template_data[body]" rows="8">{{ old('template_data.body', $data['body'] ?? '') }}</textarea>
        <div class="hr-text">Highlight</div>
        <div id="templateItems" data-template-list="items">
            @foreach ($items as $i => $item)
                @include('frontend.admin-page-template-item', ['template' => $template, 'i' => $i, 'item' => $item])
            @endforeach
        </div>
        <button type="button" class="btn btn-outline-primary mt-2" data-add-template-item="items"><i class="ti ti-plus me-1"></i>Tambah Highlight</button>
    </div></div>
@endif

@if (in_array($template, ['documents', 'faq', 'timeline'], true))
    <div class="card mb-3"><div class="card-body">
        <label class="form-label">Intro</label>
        <textarea class="form-control editor-template" name="template_data[intro]" rows="6">{{ old('template_data.intro', $data['intro'] ?? '') }}</textarea>
    </div></div>
    <div id="templateItems" data-template-list="items">
        @foreach ($items as $i => $item)
            @include('frontend.admin-page-template-item', ['template' => $template, 'i' => $i, 'item' => $item])
        @endforeach
    </div>
    <button type="button" class="btn btn-outline-primary mb-3" data-add-template-item="items"><i class="ti ti-plus me-1"></i>Tambah Item</button>
@endif

@if ($template === 'akreditasi')
    <div class="card mb-3"><div class="card-body">
        <label class="form-label">Pengantar</label>
        <textarea class="form-control editor-template" name="template_data[intro]" rows="5">{{ old('template_data.intro', $data['intro'] ?? '') }}</textarea>
        <div class="form-hint">Tampil di bawah judul halaman. Cukup satu atau dua kalimat.</div>
    </div></div>

    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Riwayat status akreditasi</h3></div>
        <div class="card-body">
            <p class="text-secondary">Periode dengan tahun SK terbaru otomatis ditampilkan sebagai status saat ini. Periode sebelumnya tampil sebagai riwayat singkat di bawahnya.</p>
            <div data-template-list="periods">
                @foreach ($periods as $i => $item)
                    @include('frontend.admin-page-template-item', ['template' => $template, 'list' => 'periods', 'i' => $i, 'item' => $item])
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary mt-2" data-add-template-item="periods"><i class="ti ti-plus me-1"></i>Tambah Periode</button>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><h3 class="card-title">Dokumen</h3></div>
        <div class="card-body">
            <p class="text-secondary">Semua dokumen tampil dalam satu daftar, diurutkan dari tahun terbaru. Unggah file (maks. 10 MB) atau tempel tautan Google Drive untuk file yang lebih besar.</p>
            <div id="templateItems" data-template-list="items">
                @foreach ($items as $i => $item)
                    @include('frontend.admin-page-template-item', ['template' => $template, 'i' => $i, 'item' => $item])
                @endforeach
            </div>
            <button type="button" class="btn btn-outline-primary mt-2" data-add-template-item="items"><i class="ti ti-plus me-1"></i>Tambah Dokumen</button>
            <datalist id="akreditasiJenis">
                <option value="Sertifikat Akreditasi"><option value="SK Akreditasi"><option value="Laporan Evaluasi Diri (LED)"><option value="Laporan Kinerja Program Studi (LKPS)"><option value="Dokumen Pendukung">
            </datalist>
        </div>
    </div>
@endif

@foreach ($rowLists as $list => $rows)
    <template data-template-row="{{ $list }}" @if ($list === 'items') id="tplTemplateItem" @endif>
        @include('frontend.admin-page-template-item', ['template' => $template, 'list' => $list, 'i' => '__I__', 'item' => []])
    </template>
@endforeach

@if ($template === 'embed')
    <div class="card mb-3"><div class="card-body">
        <label class="form-label">Intro</label><textarea class="form-control editor-template mb-3" name="template_data[intro]" rows="6">{{ old('template_data.intro', $data['intro'] ?? '') }}</textarea>
        <div class="row">
            <div class="col-md-8 mb-3"><label class="form-label">URL Embed</label><input class="form-control" name="template_data[embed_url]" value="{{ old('template_data.embed_url', $data['embed_url'] ?? '') }}"></div>
            <div class="col-md-4 mb-3"><label class="form-label">Tinggi iframe</label><input type="number" min="300" max="1200" class="form-control" name="template_data[height]" value="{{ old('template_data.height', $data['height'] ?? 640) }}"></div>
        </div>
    </div></div>
@endif

@push('scripts')
<script>
    (function () {
        // Indeks berikutnya per daftar, agar nama field baris baru tidak bentrok.
        var next = @json(collect($rowLists)->map(fn ($rows) => count($rows)));
        document.addEventListener('click', function (e) {
            var add = e.target.closest('[data-add-template-item]');
            if (add) {
                var list = add.getAttribute('data-add-template-item') || 'items';
                var wrap = document.querySelector('[data-template-list="' + list + '"]');
                var tpl = document.querySelector('template[data-template-row="' + list + '"]');
                if (!wrap || !tpl) return;
                next[list] = (next[list] || 0);
                wrap.insertAdjacentHTML('beforeend', tpl.innerHTML.replaceAll('__I__', next[list]++));
                var row = wrap.lastElementChild;
                if (window.adminEditorInit) row.querySelectorAll('textarea.editor-template').forEach(window.adminEditorInit);
                var first = row.querySelector('input:not([type=file]), textarea');
                if (first) first.focus();
            }
            var del = e.target.closest('[data-del-row]');
            if (del) {
                var item = del.closest('.template-item');
                if (!item) return;
                if (window.adminEditorRemove) window.adminEditorRemove(item);
                item.remove();
            }
        });
    })();
</script>
@endpush
