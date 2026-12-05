@extends('layouts.app')

@section('title', 'Pilar Strategis & IKU')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<style>
    .dropdown-menu { z-index: 1060 !important; }
    .swal2-container { z-index: 2000 !important; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="fw-semibold mb-8">Pilar Strategis, Sasaran & Indikator Kinerja Utama (IKU)</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('rektor.dashboard') }}">Rektorat</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Pilar & IKU</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-md-4 mt-3 mt-md-0 text-md-end">
                    <select id="filter_renstra_id" class="form-select form-select-sm bg-white d-inline-block" style="max-width: 260px;">
                        <option value="">Semua Periode Renstra</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}" {{ $p->is_active ? 'selected' : '' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h4 class="card-title mb-0">Daftar Pilar Strategis & Indikator Kinerja</h4>
                <div class="d-flex gap-2">
                    <button type="button" id="btn-add" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus fs-4"></i> <span>Tambah Pilar / IKU</span>
                    </button>
                    <button type="button" id="btn-reload" class="btn btn-light-info text-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="w-100 overflow-hidden">
                <table id="pillars_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pilar / Sasaran / Indikator</th>
                            <th>Induk (Parent)</th>
                            <th>Kategori IKU</th>
                            <th>Periode Renstra</th>
                            <th class="text-center" style="width: 70px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah / Edit Pilar --}}
<div class="modal fade" id="modal-pillar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-pillar">
            @csrf
            <input type="hidden" id="pillar_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Tambah Pilar / IKU</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Periode Renstra <span class="text-danger">*</span></label>
                            <select class="form-select" name="renstra_period_id" id="input_renstra_period_id" required>
                                @foreach($periods as $p)
                                    <option value="{{ $p->id }}" {{ $p->is_active ? 'selected' : '' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kategori Indikator</label>
                            <select class="form-select" name="iku_category_id" id="input_iku_category_id">
                                <option value="">-- Pilar / Tujuan Umum --</option>
                                @foreach($ikuCategories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->code }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Induk Pilar / Sasaran (Opsional)</label>
                            <select class="form-select select2" name="parent_id" id="input_parent_id" style="width: 100%;">
                                <option value="">-- Tingkat Utama (Root) --</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">Kode <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="code" id="input_code" placeholder="Contoh: IKU-1.1" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-semibold">Urutan</label>
                            <input type="number" class="form-control" name="sort_order" id="input_sort_order" value="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Judul Pilar / Rumusan IKU <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="title" id="input_title" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Deskripsi / Definisi Operasional</label>
                        <textarea class="form-control" name="description" id="input_description" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });

    $('#input_parent_id').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-pillar'), width: '100%' });

    let allPillarsCache = [];

    let table = $('#pillars_table').DataTable({
        autoWidth: false,
        processing: true,
        ajax: {
            url: "{{ route('rektor.ajax.pillars.index') }}",
            data: function(d) { d.renstra_period_id = $('#filter_renstra_id').val(); },
            dataSrc: function(res) {
                allPillarsCache = res.data || [];
                return allPillarsCache;
            }
        },
        columns: [
            { data: 'code', render: val => `<code>${val}</code>` },
            {
                data: null,
                render: row => `<span class="fw-semibold d-block">${row.title}</span><small class="text-muted">${row.description || ''}</small>`
            },
            { data: null, render: row => row.parent ? `<span class="badge bg-light text-dark border">${row.parent.code}</span>` : '<span class="text-muted">Root</span>' },
            {
                data: null,
                render: row => row.iku_category
                    ? `<span class="badge text-white" style="background-color:${row.iku_category.color_hex || '#5d87ff'}">${row.iku_category.name}</span>`
                    : '-'
            },
            { data: null, render: row => row.renstra_period?.name || '-' },
            {
                data: null, orderable: false, className: 'text-center',
                render: row => {
                    let json = encodeURIComponent(JSON.stringify(row));
                    return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                <li><button type="button" class="dropdown-item btn-edit" data-json="${json}"><i class="ti ti-edit me-2"></i>Edit</button></li>
                                <li><button type="button" class="dropdown-item text-danger btn-delete" data-id="${row.id}"><i class="ti ti-trash me-2"></i>Hapus</button></li>
                            </ul>
                        </div>`;
                }
            }
        ],
        language: { search: "", searchPlaceholder: "Cari pilar / IKU..." }
    });

    function populateParentSelect(selectedId = '', excludeId = null) {
        let sel = $('#input_parent_id');
        sel.empty().append('<option value="">-- Tingkat Utama (Root) --</option>');
        allPillarsCache.forEach(p => {
            if (p.id != excludeId) {
                sel.append(new Option(`${p.code} - ${p.title}`, p.id, false, p.id == selectedId));
            }
        });
        sel.trigger('change');
    }

    $('#filter_renstra_id').change(() => table.ajax.reload());
    $('#btn-reload').click(() => table.ajax.reload(null, false));

    $('#btn-add').click(function() {
        $('#form-pillar')[0].reset();
        $('#pillar_id').val('');
        $('#modal-title').text('Tambah Pilar / IKU Baru');
        populateParentSelect('');
        $('#modal-pillar').modal('show');
    });

    $(document).on('click', '.btn-edit', function() {
        let data = JSON.parse(decodeURIComponent($(this).data('json')));
        $('#pillar_id').val(data.id);
        $('#modal-title').text('Edit Pilar: ' + data.code);
        $('#input_renstra_period_id').val(data.renstra_period_id);
        $('#input_iku_category_id').val(data.iku_category_id || '');
        $('#input_code').val(data.code);
        $('#input_sort_order').val(data.sort_order);
        $('#input_title').val(data.title);
        $('#input_description').val(data.description || '');
        populateParentSelect(data.parent_id || '', data.id);
        $('#modal-pillar').modal('show');
    });

    $('#form-pillar').submit(function(e) {
        e.preventDefault();
        let id = $('#pillar_id').val();
        let url = id ? "{{ route('rektor.ajax.pillars.update', ':id') }}".replace(':id', id) : "{{ route('rektor.ajax.pillars.store') }}";
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url, type: method, data: $(this).serialize(),
            success: res => {
                $('#modal-pillar').modal('hide');
                Toast.fire({ icon: 'success', title: res.message });
                table.ajax.reload(null, false);
            },
            error: xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Periksa kembali inputan', 'error')
        });
    });

    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Pilar / IKU?', text: 'Data akan diarsipkan.', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
        }).then(res => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "{{ route('rektor.ajax.pillars.destroy', ':id') }}".replace(':id', id), type: 'DELETE',
                    success: r => { Toast.fire({ icon: 'success', title: r.message }); table.ajax.reload(null, false); }
                });
            }
        });
    });
});
</script>
@endpush