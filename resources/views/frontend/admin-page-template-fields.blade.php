@php
    // Halaman yang disimpan tanpa item menyimpan items = []; tetap tampilkan satu baris kosong
    // agar langsung bisa diisi. Baris kosong diabaikan saat disimpan.
    $items = array_values(($data['items'] ?? []) ?: [[]]);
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
        <div id="templateItems">
            @foreach ($items as $i => $item)
                @include('frontend.admin-page-template-item', ['template' => $template, 'i' => $i, 'item' => $item])
            @endforeach
        </div>
        <button type="button" class="btn btn-outline-primary mt-2" data-add-template-item><i class="ti ti-plus me-1"></i>Tambah Highlight</button>
    </div></div>
@endif

@if (in_array($template, ['documents', 'faq', 'timeline'], true))
    <div class="card mb-3"><div class="card-body">
        <label class="form-label">Intro</label>
        <textarea class="form-control editor-template" name="template_data[intro]" rows="6">{{ old('template_data.intro', $data['intro'] ?? '') }}</textarea>
    </div></div>
    <div id="templateItems">
        @foreach ($items as $i => $item)
            @include('frontend.admin-page-template-item', ['template' => $template, 'i' => $i, 'item' => $item])
        @endforeach
    </div>
    <button type="button" class="btn btn-outline-primary mb-3" data-add-template-item><i class="ti ti-plus me-1"></i>Tambah Item</button>
@endif

@if (in_array($template, ['landing', 'documents', 'faq', 'timeline'], true))
    <template id="tplTemplateItem">
        @include('frontend.admin-page-template-item', ['template' => $template, 'i' => '__I__', 'item' => []])
    </template>
@endif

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
        var index = {{ count($items) }};
        document.addEventListener('click', function (e) {
            if (e.target.closest('[data-add-template-item]')) {
                var wrap = document.getElementById('templateItems');
                var tpl = document.getElementById('tplTemplateItem');
                if (!wrap || !tpl) return;
                wrap.insertAdjacentHTML('beforeend', tpl.innerHTML.replaceAll('__I__', index++));
                if (window.adminEditorInit) wrap.lastElementChild.querySelectorAll('textarea.editor-template').forEach(window.adminEditorInit);
            }
            var del = e.target.closest('[data-del-row]');
            if (del) {
                var row = del.closest('.template-item');
                if (!row) return;
                if (window.adminEditorRemove) window.adminEditorRemove(row);
                row.remove();
            }
        });
    })();
</script>
@endpush
