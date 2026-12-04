{{-- Satu baris item template. Variabel: $template, $i (indeks atau '__I__'), $item (array) --}}
@if ($template === 'landing')
    <div class="template-item border rounded p-3 mb-2">
        <div class="row">
            <div class="col-md-4 mb-2"><input class="form-control" name="template_data[items][{{ $i }}][title]" value="{{ $item['title'] ?? '' }}" placeholder="Judul highlight"></div>
            <div class="col-md-7 mb-2"><input class="form-control" name="template_data[items][{{ $i }}][body]" value="{{ $item['body'] ?? '' }}" placeholder="Deskripsi"></div>
            <div class="col-md-1 mb-2"><button type="button" class="btn btn-icon btn-ghost-danger" data-del-row aria-label="Hapus highlight"><i class="ti ti-trash"></i></button></div>
        </div>
    </div>
@else
    <div class="card mb-3 template-item">
        <div class="card-header"><h3 class="card-title">Item</h3><div class="card-actions"><button type="button" class="btn btn-icon btn-sm btn-ghost-danger" data-del-row aria-label="Hapus item"><i class="ti ti-trash"></i></button></div></div>
        <div class="card-body">
            @if ($template === 'documents')
                <div class="row">
                    <div class="col-md-3 mb-2"><input class="form-control" name="template_data[items][{{ $i }}][category]" value="{{ $item['category'] ?? '' }}" placeholder="Kategori"></div>
                    <div class="col-md-3 mb-2"><input class="form-control" name="template_data[items][{{ $i }}][label]" value="{{ $item['label'] ?? '' }}" placeholder="Nama dokumen"></div>
                    <div class="col-md-3 mb-2"><input class="form-control" name="template_data[items][{{ $i }}][url]" value="{{ $item['url'] ?? '' }}" placeholder="URL"></div>
                    <div class="col-md-3 mb-2"><input class="form-control" name="template_data[items][{{ $i }}][description]" value="{{ $item['description'] ?? '' }}" placeholder="Deskripsi"></div>
                </div>
                <input type="file" class="form-control" name="template_data[items][{{ $i }}][file]">
            @elseif ($template === 'faq')
                <label class="form-label">Pertanyaan</label><input class="form-control mb-2" name="template_data[items][{{ $i }}][question]" value="{{ $item['question'] ?? '' }}">
                <label class="form-label">Jawaban</label><textarea class="form-control editor-template" name="template_data[items][{{ $i }}][answer]" rows="4">{{ $item['answer'] ?? '' }}</textarea>
            @else
                <div class="row">
                    <div class="col-md-3 mb-2"><label class="form-label">Tanggal/Label</label><input class="form-control" name="template_data[items][{{ $i }}][date]" value="{{ $item['date'] ?? '' }}"></div>
                    <div class="col-md-9 mb-2"><label class="form-label">Judul</label><input class="form-control" name="template_data[items][{{ $i }}][title]" value="{{ $item['title'] ?? '' }}"></div>
                </div>
                <label class="form-label">Isi</label><textarea class="form-control editor-template" name="template_data[items][{{ $i }}][body]" rows="4">{{ $item['body'] ?? '' }}</textarea>
            @endif
        </div>
    </div>
@endif
