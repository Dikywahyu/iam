@extends('layouts.app')

@section('title', 'Master Jenis Cuti')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" />
<style>
    .dropdown-menu { z-index: 1060 !important; }
    .swal2-container { z-index: 2050 !important; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Master Jenis Cuti &amp; Pengaturan Kuota</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ url('/dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item">Kepegawaian</li>
                            <li class="breadcrumb-item active" aria-current="page">Master Jenis Cuti</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <img src="{{ asset('dist/assets/images/breadcrumb/ChatBc.png') }}" alt="" class="img-fluid mb-n4" />
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                    <h4 class="card-title mb-0">Daftar Jenis Cuti Pegawai</h4>
                    <span class="text-muted fs-2">Khusus Super Admin &amp; Kepegawaian untuk mengatur jenis cuti, batas per tahun, per bulan, dan per pengajuan.</span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="btn-add-jenis-cuti" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="ti ti-plus fs-4"></i> <span>Tambah Jenis Cuti</span>
                    </button>
                    <button type="button" id="btn-reload-table" class="btn btn-light-info text-info d-flex align-items-center gap-2">
                        <i class="ti ti-rotate fs-4"></i> <span>Reload</span>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="jenis_cuti_table" class="table table-striped table-bordered align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 60px;">Urutan</th>
                            <th>Nama Jenis Cuti</th>
                            <th>Kategori Kuota</th>
                            <th>Batas Aturan</th>
                            <th>Keterangan</th>
                            <th class="text-center" style="width: 100px;">Status</th>
                            <th class="text-center" style="width: 90px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit Jenis Cuti -->
<div class="modal fade" id="modal-jenis-cuti" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="form-jenis-cuti">
            @csrf
            <input type="hidden" name="id" id="jc_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold" id="modal-jc-title">Tambah Jenis Cuti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Jenis Cuti <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="nama" id="jc_nama" required placeholder="Contoh: Cuti Tahunan / Cuti Hamil / Cuti Menikah">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Urutan Tampil</label>
                            <input type="number" class="form-control" name="sort_order" id="jc_sort_order" min="0" value="1">
                        </div>
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Maks. per Tahun (Hari)</label>
                            <input type="number" class="form-control" name="max_per_year" id="jc_max_year" min="1" max="365" placeholder="Kosongkan jika bebas">
                            <small class="text-muted fs-1">Contoh: 12 untuk Cuti Tahunan</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Maks. per Bulan (Hari)</label>
                            <input type="number" class="form-control" name="max_per_month" id="jc_max_month" min="1" max="31" placeholder="Kosongkan jika bebas">
                            <small class="text-muted fs-1">Contoh: 2 untuk Cuti Tahunan</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Maks. per Pengajuan (Hari)</label>
                            <input type="number" class="form-control" name="max_days_per_request" id="jc_max_req" min="1" max="365" placeholder="Kosongkan jika bebas">
                            <small class="text-muted fs-1">Contoh: 90 (hamil), 3 (menikah)</small>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Keterangan / Aturan Singkat</label>
                        <textarea class="form-control" name="keterangan" id="jc_keterangan" rows="2" placeholder="Penjelasan singkat yang tampil saat pegawai memilih jenis cuti..."></textarea>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <div class="form-check form-switch p-3 border rounded bg-light-subtle">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="counts_toward_annual_quota" id="jc_counts_annual" value="1">
                                <label class="form-check-label fw-semibold" for="jc_counts_annual">
                                    Memotong Kuota Cuti Tahunan
                                </label>
                                <div class="fs-1 text-muted mt-1">Aktifkan hanya untuk jenis cuti yang mengurangi jatah kuota tahunan (12 hari/tahun).</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch p-3 border rounded bg-light-subtle">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="is_active" id="jc_is_active" value="1" checked>
                                <label class="form-check-label fw-semibold" for="jc_is_active">
                                    Status Aktif
                                </label>
                                <div class="fs-1 text-muted mt-1">Jika nonaktif, jenis cuti tidak akan muncul pada form pengajuan cuti pegawai.</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-save-jc">Simpan Jenis Cuti</button>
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
$(document).ready(function () {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2500 });

    let jcCache = {};

    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    const table = $('#jenis_cuti_table').DataTable({
        autoWidth: false,
        processing: true,
        ajax: {
            url: "{{ route('kepegawaian.jenis_cuti.data') }}",
            dataSrc: function (res) {
                const rows = res.data || [];
                jcCache = {};
                rows.forEach(item => { jcCache[item.id] = item; });
                return rows;
            }
        },
        columns: [
            { data: 'sort_order', className: 'text-center fw-semibold' },
            {
                data: 'nama',
                render: val => `<span class="fw-bold text-dark">${escapeHtml(val)}</span>`
            },
            {
                data: 'counts_toward_annual_quota',
                render: val => val
                    ? '<span class="badge bg-primary-subtle text-primary fw-semibold">Memotong Kuota Tahunan</span>'
                    : '<span class="badge bg-success-subtle text-success fw-semibold">Di Luar Kuota Tahunan</span>'
            },
            {
                data: null,
                render: row => {
                    const badges = [];
                    if (row.max_per_year) badges.push(`<span class="badge bg-light text-dark border">Tahun: ${row.max_per_year} hr</span>`);
                    if (row.max_per_month) badges.push(`<span class="badge bg-light text-dark border">Bulan: ${row.max_per_month} hr</span>`);
                    if (row.max_days_per_request) badges.push(`<span class="badge bg-light text-dark border">Per Ajuan: ${row.max_days_per_request} hr</span>`);
                    return badges.length ? `<div class="d-flex flex-wrap gap-1">${badges.join('')}</div>` : '<span class="text-muted fs-2">Tanpa batas angka</span>';
                }
            },
            {
                data: 'keterangan',
                render: val => val ? `<span class="fs-2 text-muted">${escapeHtml(val)}</span>` : '<span class="text-muted">-</span>'
            },
            {
                data: null,
                className: 'text-center',
                render: row => row.is_active
                    ? `<button type="button" class="btn btn-xs btn-success btn-toggle-active" data-id="${row.id}" title="Klik untuk nonaktifkan">Aktif</button>`
                    : `<button type="button" class="btn btn-xs btn-secondary btn-toggle-active" data-id="${row.id}" title="Klik untuk aktifkan">Nonaktif</button>`
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-center',
                render: row => `
                    <div class="d-flex justify-content-center gap-1">
                        <button type="button" class="btn btn-sm btn-light-warning text-warning btn-edit-jc" data-id="${row.id}" title="Edit">
                            <i class="ti ti-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-light-danger text-danger btn-del-jc" data-id="${row.id}" title="Hapus">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>`
            }
        ],
        language: { search: '', searchPlaceholder: 'Cari jenis cuti...' }
    });

    $('#btn-add-jenis-cuti').on('click', function () {
        $('#form-jenis-cuti')[0].reset();
        $('#jc_id').val('');
        $('#jc_is_active').prop('checked', true);
        $('#jc_counts_annual').prop('checked', false);
        $('#modal-jc-title').text('Tambah Jenis Cuti');
        $('#modal-jenis-cuti').modal('show');
    });

    $(document).on('click', '.btn-edit-jc', function () {
        const item = jcCache[$(this).data('id')];
        if (!item) return;

        $('#jc_id').val(item.id);
        $('#jc_nama').val(item.nama || '');
        $('#jc_sort_order').val(item.sort_order ?? 0);
        $('#jc_max_year').val(item.max_per_year || '');
        $('#jc_max_month').val(item.max_per_month || '');
        $('#jc_max_req').val(item.max_days_per_request || '');
        $('#jc_keterangan').val(item.keterangan || '');
        $('#jc_counts_annual').prop('checked', !!item.counts_toward_annual_quota);
        $('#jc_is_active').prop('checked', !!item.is_active);

        $('#modal-jc-title').text('Edit Jenis Cuti');
        $('#modal-jenis-cuti').modal('show');
    });

    $('#form-jenis-cuti').on('submit', function (e) {
        e.preventDefault();
        const btn = $('#btn-save-jc');
        btn.prop('disabled', true).text('Menyimpan...');

        $.post("{{ route('kepegawaian.jenis_cuti.store') }}", $(this).serialize())
            .done(res => {
                $('#modal-jenis-cuti').modal('hide');
                Toast.fire({ icon: 'success', title: res.message });
                table.ajax.reload(null, false);
            })
            .fail(xhr => {
                let msg = xhr.responseJSON?.message || 'Gagal menyimpan pengaturan.';
                if (xhr.responseJSON?.errors) {
                    msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                Swal.fire({ title: 'Gagal', html: msg, icon: 'error' });
            })
            .always(() => btn.prop('disabled', false).text('Simpan Jenis Cuti'));
    });

    $(document).on('click', '.btn-toggle-active', function () {
        const id = $(this).data('id');
        const url = "{{ route('kepegawaian.jenis_cuti.toggle', ':id') }}".replace(':id', id);
        $.post(url)
            .done(res => {
                Toast.fire({ icon: 'success', title: res.message });
                table.ajax.reload(null, false);
            })
            .fail(xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal mengubah status.', 'error'));
    });

    $(document).on('click', '.btn-del-jc', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Jenis Cuti?',
            text: 'Riwayat pengajuan cuti lama tidak terhapus, namun opsi ini akan hilang dari form baru.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus'
        }).then(result => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('kepegawaian.jenis_cuti.destroy', ':id') }}".replace(':id', id),
                    type: 'DELETE',
                    success: res => {
                        Toast.fire({ icon: 'success', title: res.message });
                        table.ajax.reload(null, false);
                    },
                    error: xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Gagal menghapus.', 'error')
                });
            }
        });
    });

    $('#btn-reload-table').on('click', () => table.ajax.reload(null, false));
});
</script>
@endpush
