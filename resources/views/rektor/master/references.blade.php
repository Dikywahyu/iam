@extends('layouts.app')

@section('title', 'Master Referensi Dinamis')

@push('styles')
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
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Parameter & Kamus Referensi Dinamis</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('rektor.dashboard') }}">Rektorat</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Master Referensi</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>

    {{-- Navigasi Kategori Dinamis --}}
    <ul class="nav nav-pills mb-4 gap-2" id="category-tabs">
        @foreach($categories as $key => $label)
            <li class="nav-item">
                <button type="button" class="nav-link btn-category-tab {{ $category === $key ? 'active' : '' }}" data-category="{{ $key }}">
                    {{ $label }}
                </button>
            </li>
        @endforeach
    </ul>

    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h4 class="card-title mb-0" id="active-category-title">{{ $categories[$category] ?? 'Referensi' }}</h4>
                    <span class="text-muted fs-2">Tambah, ubah, atau nonaktifkan opsi dropdown secara dinamis</span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="btn-add" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus fs-4"></i> <span>Tambah Item</span>
                    </button>
                    <button type="button" id="btn-reload" class="btn btn-light-info text-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="w-100 overflow-hidden">
                <table id="references_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Urutan</th>
                            <th>Kode</th>
                            <th>Nama Label</th>
                            <th class="text-center">Warna Badge</th>
                            <th class="text-center">Bobot Skor</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 70px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah / Edit Referensi --}}
<div class="modal fade" id="modal-reference" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-reference">
            @csrf
            <input type="hidden" id="ref_id">
            <input type="hidden" name="category" id="input_category" value="{{ $category }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-title">Tambah Referensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kode <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="code" id="input_code" placeholder="Contoh: ON_TRACK" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Urutan Tampil</label>
                            <input type="number" class="form-control" name="sort_order" id="input_sort_order" value="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama / Label Tampil <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="name" id="input_name" placeholder="Contoh: Sesuai Target (Hijau)" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Warna Badge (Hex)</label>
                            <input type="color" class="form-control form-control-color w-100" name="color_hex" id="input_color_hex" value="#5d87ff">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Bobot Skor (Opsional)</label>
                            <input type="number" step="0.01" class="form-control" name="score_weight" id="input_score_weight" placeholder="0 - 100">
                        </div>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="input_is_active" value="1" checked>
                        <label class="form-check-label fw-semibold" for="input_is_active">Aktif Digunakan</label>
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
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });

    let currentCategory = "{{ $category }}";

    let table = $('#references_table').DataTable({
        autoWidth: false,
        processing: true,
        ajax: {
            url: "{{ route('rektor.ajax.references.index') }}",
            data: function(d) { d.category = currentCategory; },
            dataSrc: res => res.data || []
        },
        columns: [
            { data: 'sort_order', className: 'text-center' },
            { data: 'code', render: val => `<code>${val}</code>` },
            { data: 'name', render: val => `<span class="fw-semibold">${val}</span>` },
            {
                data: null, className: 'text-center',
                render: row => row.color_hex
                    ? `<span class="badge text-white" style="background-color:${row.color_hex}">${row.color_hex}</span>`
                    : '-'
            },
            { data: 'score_weight', className: 'text-center', render: val => val ?? '-' },
            {
                data: 'is_active', className: 'text-center',
                render: val => val
                    ? '<span class="badge bg-success-subtle text-success">Aktif</span>'
                    : '<span class="badge bg-secondary-subtle text-secondary">Non-Aktif</span>'
            },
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
        language: { search: "", searchPlaceholder: "Cari referensi..." }
    });

    $('.btn-category-tab').click(function() {
        $('.btn-category-tab').removeClass('active');
        $(this).addClass('active');
        currentCategory = $(this).data('category');
        $('#input_category').val(currentCategory);
        $('#active-category-title').text($(this).text().trim());
        table.ajax.reload();
    });

    $('#btn-add').click(function() {
        $('#form-reference')[0].reset();
        $('#ref_id').val('');
        $('#input_category').val(currentCategory);
        $('#input_is_active').prop('checked', true);
        $('#modal-title').text('Tambah Referensi Baru');
        $('#modal-reference').modal('show');
    });

    $(document).on('click', '.btn-edit', function() {
        let data = JSON.parse(decodeURIComponent($(this).data('json')));
        $('#ref_id').val(data.id);
        $('#modal-title').text('Edit Referensi: ' + data.name);
        $('#input_code').val(data.code);
        $('#input_name').val(data.name);
        $('#input_sort_order').val(data.sort_order);
        $('#input_color_hex').val(data.color_hex || '#5d87ff');
        $('#input_score_weight').val(data.score_weight);
        $('#input_is_active').prop('checked', !!data.is_active);
        $('#modal-reference').modal('show');
    });

    $('#form-reference').submit(function(e) {
        e.preventDefault();
        let id = $('#ref_id').val();
        let url = id ? "{{ route('rektor.ajax.references.update', ':id') }}".replace(':id', id) : "{{ route('rektor.ajax.references.store') }}";
        let method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url, type: method,
            data: {
                category: currentCategory,
                code: $('#input_code').val(),
                name: $('#input_name').val(),
                sort_order: $('#input_sort_order').val(),
                color_hex: $('#input_color_hex').val(),
                score_weight: $('#input_score_weight').val() || null,
                is_active: $('#input_is_active').is(':checked') ? 1 : 0
            },
            success: res => {
                $('#modal-reference').modal('hide');
                Toast.fire({ icon: 'success', title: res.message });
                table.ajax.reload(null, false);
            },
            error: xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Periksa inputan', 'error')
        });
    });

    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Referensi?', text: 'Histori data lama tetap terjaga.', icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
        }).then(res => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "{{ route('rektor.ajax.references.destroy', ':id') }}".replace(':id', id), type: 'DELETE',
                    success: r => { Toast.fire({ icon: 'success', title: r.message }); table.ajax.reload(null, false); }
                });
            }
        });
    });

    $('#btn-reload').click(() => table.ajax.reload(null, false));
});
</script>
@endpush