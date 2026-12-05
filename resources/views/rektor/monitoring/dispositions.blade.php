@extends('layouts.app')

@section('title', 'Disposisi & Arahan Pimpinan')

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
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Disposisi Digital & Arahan Rektor</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('rektor.dashboard') }}">Rektorat</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Disposisi Pimpinan</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <h4 class="card-title mb-0">Daftar Disposisi & Tindak Lanjut</h4>
                    <select id="filter_unit_id" class="form-select form-select-sm ms-2" style="max-width: 220px;">
                        <option value="">Semua Unit Kerja</option>
                        @foreach($units as $u)
                            <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="btn-add-disp" class="btn btn-danger d-flex align-items-center gap-2">
                        <i class="ti ti-send fs-4"></i> <span>Buat Disposisi Baru</span>
                    </button>
                    <button type="button" id="btn-reload" class="btn btn-light-info text-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="w-100 overflow-hidden">
                <table id="dispositions_table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>Program & Unit Tujuan</th>
                            <th>Instruksi Pimpinan</th>
                            <th>Batas Waktu</th>
                            <th>Status Tindak Lanjut</th>
                            <th>Catatan Penyelesaian</th>
                            <th class="text-center" style="width: 70px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Buat Disposisi --}}
<div class="modal fade" id="modal-disposition" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-disposition">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kirim Disposisi Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Target Program & Unit Terkait <span class="text-danger">*</span></label>
                        <select class="form-select select2" id="select_target_unit" style="width: 100%;" required></select>
                        <input type="hidden" name="program_unit_target_id" id="input_program_unit_target_id">
                        <input type="hidden" name="recipient_unit_kerja_id" id="input_recipient_unit_kerja_id">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Instruksi / Arahan Pimpinan <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="instruction" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Batas Waktu</label>
                        <input type="date" class="form-control" name="deadline_date">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Kirim Disposisi</button>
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

    $('#select_target_unit').select2({ theme: 'bootstrap-5', dropdownParent: $('#modal-disposition'), width: '100%' });

    let targetsCache = [];
    function loadTargetsDropdown() {
        $.get("{{ route('rektor.ajax.targets.index') }}", function(res) {
            targetsCache = res.data || [];
            let sel = $('#select_target_unit');
            sel.empty().append('<option value="">Pilih Target Program & Unit...</option>');
            targetsCache.forEach(t => {
                sel.append(new Option(`[${t.unit_kerja?.nama_unit}] ${t.rector_program?.title}`, t.id));
            });
        });
    }

    $('#select_target_unit').change(function() {
        let selectedId = $(this).val();
        let found = targetsCache.find(t => t.id == selectedId);
        $('#input_program_unit_target_id').val(found ? found.id : '');
        $('#input_recipient_unit_kerja_id').val(found ? found.unit_kerja_id : '');
    });

    let table = $('#dispositions_table').DataTable({
        autoWidth: false,
        processing: true,
        ajax: {
            url: "{{ route('rektor.ajax.dispositions.index') }}",
            data: function(d) { d.recipient_unit_kerja_id = $('#filter_unit_id').val(); },
            dataSrc: res => res.data || []
        },
        columns: [
            {
                data: null,
                render: row => `
                    <span class="badge bg-primary-subtle text-primary mb-1">${row.recipient_unit_kerja?.nama_unit || '-'}</span>
                    <div class="fw-semibold">${row.program_unit_target?.rector_program?.title || '-'}</div>`
            },
            { data: 'instruction' },
            { data: 'deadline_date', render: val => val || '-' },
            {
                data: 'is_resolved',
                render: val => val
                    ? '<span class="badge bg-success-subtle text-success">Selesai Ditindaklanjuti</span>'
                    : '<span class="badge bg-danger-subtle text-danger">Menunggu Tindak Lanjut</span>'
            },
            { data: 'resolved_notes', render: val => val || '<span class="text-muted">-</span>' },
            {
                data: null, orderable: false, className: 'text-center',
                render: row => {
                    let resolveBtn = !row.is_resolved
                        ? `<li><button type="button" class="dropdown-item text-success btn-resolve" data-id="${row.id}"><i class="ti ti-check me-2"></i>Laporkan Tindak Lanjut</button></li>`
                        : '';
                    return `
                        <div class="dropdown dropstart">
                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="dropdown"><i class="ti ti-dots-vertical fs-6"></i></a>
                            <ul class="dropdown-menu">
                                ${resolveBtn}
                                <li><button type="button" class="dropdown-item text-danger btn-delete" data-id="${row.id}"><i class="ti ti-trash me-2"></i>Hapus</button></li>
                            </ul>
                        </div>`;
                }
            }
        ]
    });

    $('#filter_unit_id').change(() => table.ajax.reload());
    $('#btn-reload').click(() => table.ajax.reload(null, false));

    $('#btn-add-disp').click(function() {
        $('#form-disposition')[0].reset();
        loadTargetsDropdown();
        $('#modal-disposition').modal('show');
    });

    $('#form-disposition').submit(function(e) {
        e.preventDefault();
        $.post("{{ route('rektor.ajax.dispositions.store') }}", $(this).serialize())
            .done(res => {
                $('#modal-disposition').modal('hide');
                Toast.fire({ icon: 'success', title: res.message });
                table.ajax.reload(null, false);
            })
            .fail(xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Periksa kembali inputan', 'error'));
    });

    $(document).on('click', '.btn-resolve', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Laporkan Penyelesaian Disposisi',
            input: 'textarea',
            inputLabel: 'Catatan Tindak Lanjut Unit',
            inputPlaceholder: 'Tuliskan langkah penyelesaian yang telah dilakukan...',
            showCancelButton: true,
            confirmButtonText: 'Selesaikan',
            inputValidator: val => !val ? 'Catatan tindak lanjut wajib diisi!' : null
        }).then(res => {
            if (res.isConfirmed) {
                $.post("{{ route('rektor.ajax.dispositions.resolve', ':id') }}".replace(':id', id), {
                    resolved_notes: res.value
                }).done(r => {
                    Toast.fire({ icon: 'success', title: r.message });
                    table.ajax.reload(null, false);
                });
            }
        });
    });

    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Disposisi?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
        }).then(res => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "{{ route('rektor.ajax.dispositions.destroy', ':id') }}".replace(':id', id), type: 'DELETE',
                    success: r => { Toast.fire({ icon: 'success', title: r.message }); table.ajax.reload(null, false); }
                });
            }
        });
    });
});
</script>
@endpush