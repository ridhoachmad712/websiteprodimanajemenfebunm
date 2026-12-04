{{-- Satu baris item template.
     Variabel: $template, $i (indeks atau '__I__'), $item (array), $list ('items' | 'periods', default 'items') --}}
@php($list = $list ?? 'items')
@if ($template === 'akreditasi' && $list === 'periods')
    <div class="template-item border rounded p-3 mb-2">
        <div class="row g-2 align-items-end">
            <div class="col-6 col-md-2"><label class="form-label">Tahun SK</label><input type="number" min="1990" max="2100" class="form-control" name="template_data[periods][{{ $i }}][tahun]" value="{{ $item['tahun'] ?? '' }}" placeholder="2023"></div>
            <div class="col-6 col-md-3"><label class="form-label">Peringkat</label><input class="form-control" name="template_data[periods][{{ $i }}][peringkat]" value="{{ $item['peringkat'] ?? '' }}" placeholder="Unggul / Baik Sekali / A"></div>
            <div class="col-md-3"><label class="form-label">Lembaga</label><input class="form-control" name="template_data[periods][{{ $i }}][lembaga]" value="{{ $item['lembaga'] ?? '' }}" placeholder="LAMEMBA / BAN-PT"></div>
            <div class="col-md-4"><label class="form-label">Berlaku hingga</label><input class="form-control" name="template_data[periods][{{ $i }}][berlaku]" value="{{ $item['berlaku'] ?? '' }}" placeholder="12 Mei 2028"></div>
            <div class="col-md-11"><label class="form-label">Nomor SK</label><input class="form-control" name="template_data[periods][{{ $i }}][nomor_sk]" value="{{ $item['nomor_sk'] ?? '' }}"></div>
            <div class="col-md-1 text-end"><button type="button" class="btn btn-icon btn-ghost-danger" data-del-row aria-label="Hapus periode"><i class="ti ti-trash"></i></button></div>
        </div>
    </div>
@elseif ($template === 'akreditasi')
    <div class="template-item border rounded p-3 mb-2">
        <div class="row g-2">
            <div class="col-4 col-md-2"><label class="form-label">Tahun</label><input type="number" min="1990" max="2100" class="form-control" name="template_data[items][{{ $i }}][tahun]" value="{{ $item['tahun'] ?? '' }}"></div>
            <div class="col-8 col-md-3"><label class="form-label">Jenis</label><input class="form-control" list="akreditasiJenis" name="template_data[items][{{ $i }}][category]" value="{{ $item['category'] ?? '' }}" placeholder="Sertifikat, SK, LED"></div>
            <div class="col-md-7"><label class="form-label">Nama dokumen</label><input class="form-control" name="template_data[items][{{ $i }}][label]" value="{{ $item['label'] ?? '' }}"></div>
            <div class="col-md-5"><label class="form-label">Unggah file</label><input type="file" class="form-control" name="template_data[items][{{ $i }}][file]" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.jpg,.jpeg,.png,.webp"></div>
            <div class="col-md-7"><label class="form-label">atau tautan (Google Drive, dsb.)</label><input class="form-control" name="template_data[items][{{ $i }}][url]" value="{{ $item['url'] ?? '' }}" placeholder="https://"></div>
            <div class="col-md-11"><label class="form-label">Keterangan singkat</label><input class="form-control" name="template_data[items][{{ $i }}][description]" value="{{ $item['description'] ?? '' }}"></div>
            <div class="col-md-1 d-flex align-items-end justify-content-end"><button type="button" class="btn btn-icon btn-ghost-danger" data-del-row aria-label="Hapus dokumen"><i class="ti ti-trash"></i></button></div>
        </div>
    </div>
@elseif ($template === 'landing')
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
