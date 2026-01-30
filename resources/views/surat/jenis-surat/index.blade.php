@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">{{ $title ?? 'Master Jenis Surat' }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none" href="#">Home</a>
                                </li>
                                <li class="breadcrumb-item" aria-current="page">Jenis Surat</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-3 text-center mb-n5">
                        <img src="{{ asset('adm/assets/images/breadcrumb/ChatBc.png') }}" alt="image" class="img-fluid mb-n4" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="dataJenisSurat" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Surat</th>
                                <th>Kode</th>
                                <th>Inputan (Fields)</th>
                                <th>Format Nomor</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal --}}
<div class="modal fade" id="JenisSuratModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Form Jenis Surat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="jenisSuratForm">
                    @csrf
                    <input type="hidden" name="id" id="jenis_id">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Nama Surat</label>
                            <input type="text" name="nama_surat" id="nama_surat" class="form-control" placeholder="Contoh: Surat Keterangan Aktif Kuliah" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Kode Surat</label>
                            <input type="text" name="kode_surat" id="kode_surat" class="form-control" placeholder="Contoh: SKAK" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Format Nomor Surat</label>
                        <input type="text" name="format_nomor_surat" id="format_nomor_surat" class="form-control" placeholder="Contoh: {no}/{kode}/KM/{year}" required>
                        <small class="text-muted">Gunakan placeholder: <code>{no}</code>, <code>{kode}</code>, <code>{month}</code>, <code>{year}</code></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-flex justify-content-between">
                            Inputan Yang Dibutuhkan (Fields)
                            <button type="button" class="btn btn-xs btn-success" id="add-field">
                                <i class="ti ti-plus"></i> Tambah Field
                            </button>
                        </label>
                        <div id="fields-container">
                        </div>
                        <small class="text-muted">Contoh: nama_perusahaan, alamat, tgl_mulai</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Path File Template PDF</label>
                        <input type="text" name="file_template" id="file_template" class="form-control" placeholder="Contoh: surat.templates.skak">
                        <small class="text-muted">Lokasi file di <code>resources/views/surat/templates/skak.blade.php</code></small>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" checked>
                        <label class="form-check-label" for="is_active">Aktifkan Jenis Surat</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary" form="jenisSuratForm">Simpan</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function() {

        // Fungsi untuk menambah baris input baru
        function addFieldRow(value = '') {
            const row = `
            <div class="input-group mb-2 field-row">
                <input type="text" name="fields[]" class="form-control" value="${value}" placeholder="Nama field (contoh: alamat_pangkalan)" required>
                <button class="btn btn-danger remove-field" type="button">
                    <i class="ti ti-trash"></i>
                </div>
            </div>`;
            $('#fields-container').append(row);
        }

        // Klik tombol Tambah Field
        $('#add-field').on('click', function() {
            addFieldRow();
        });

        // Klik tombol Hapus Field
        $(document).on('click', '.remove-field', function() {
            $(this).closest('.field-row').remove();
        });

        // Saat tombol Tambah Jenis Surat diklik (Reset Form)
        $('.buttons-add').on('click', function() { // sesuaikan dengan class tombol tambah Anda
            $('#fields-container').empty();
            addFieldRow(); // Beri satu baris kosong sebagai default
        });

        // Inisialisasi DataTable
        const table = $('#dataJenisSurat').DataTable({
            responsive: true,
            ajax: {
                url: '{{ url("layanan-surat/jenis-surat") }}', // Sesuaikan dengan route resource Anda
                dataSrc: 'data'
            },
            columns: [{
                    data: null,
                    render: (data, type, row, meta) => meta.row + 1
                },
                {
                    data: 'nama_surat'
                },
                {
                    data: 'kode_surat'
                },
                {
                    data: 'fields',
                    render: function(data) {
                        if (!data || data.length === 0) return '<span class="text-muted small">Tanpa Inputan</span>';

                        // Mengubah array fields menjadi badge-badge kecil
                        return data.map(field => {
                            // Mengubah underscore menjadi spasi agar enak dibaca
                            let label = field.replace(/_/g, ' ').toUpperCase();
                            return `<span class="badge bg-primary  " style="font-size: 10px;">${label}</span>`;
                        }).join(' ');
                    }
                },
                {
                    data: 'format_nomor_surat'
                },
                {
                    data: 'is_active',
                    render: function(data) {
                        return data ?
                            '<span class="badge bg-success">Aktif</span>' :
                            '<span class="badge bg-danger">Non-Aktif</span>';
                    }
                },
                {
                    data: null,
                    render: function(data) {
                        return `
                            <button class="btn btn-warning btn-sm editBtn" data-id="${data.hashid}">Edit</button>
                            <button class="btn btn-danger btn-sm deleteBtn" data-id="${data.hashid}">Hapus</button>
                        `;
                    },
                    orderable: false,
                    searchable: false
                }
            ],
            dom: "lBfrtip",
            buttons: [{
                    text: 'Reload',
                    className: 'btn btn-light-secondary',
                    action: () => table.ajax.reload()
                },
                {
                    text: 'Tambah Jenis Surat',
                    className: 'btn btn-primary',
                    action: function() {
                        $('#jenisSuratForm')[0].reset();
                        $('#jenis_id').val('');
                        $('#fields-container').empty();
                        addFieldRow();
                        $('#modalTitle').text('Tambah Jenis Surat');
                        $('#JenisSuratModal').modal('show');
                    }
                }
            ]
        });

        // Submit Form (Tambah/Edit)
        $('#jenisSuratForm').on('submit', function(e) {
            e.preventDefault();
            const id = $('#jenis_id').val();
            const url = id ? `{{ url('layanan-surat/jenis-surat') }}/${id}` : `{{ url('layanan-surat/jenis-surat') }}`;
            const method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: 'POST', // Laravel butuh POST untuk spoofing method
                data: $(this).serialize() + (id ? '&_method=PUT' : ''),
                success: function(res) {
                    Swal.fire('Berhasil!', res.message, 'success');
                    $('#JenisSuratModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    console.log(xhr);
                    const errors = xhr.responseJSON.errors;
                    let msg = errors ? Object.values(errors).join('<br>') : 'Gagal menyimpan data.';
                    Swal.fire('Gagal!', msg, 'error');
                }
            });
        });

        // Event Edit
        $(document).on('click', '.editBtn', function() {
            const id = $(this).data('id');
            $('#modalTitle').text('Edit Jenis Surat');
            $.get(`{{ url('layanan-surat/jenis-surat') }}/${id}/edit`, function(res) {
                const d = res.data;
                $('#jenis_id').val(d.hashid);
                $('#file_template').val(d.file_template);
                $('#nama_surat').val(d.nama_surat);
                $('#kode_surat').val(d.kode_surat);
                $('#format_nomor_surat').val(d.format_nomor_surat);
                $('#fields_tags').val(d.fields ? d.fields.join(', ') : '');
                $('#is_active').prop('checked', d.is_active);
                $('#fields-container').empty(); // Kosongkan container
                if (d.fields && d.fields.length > 0) {
                    d.fields.forEach(field => addFieldRow(field));
                } else {
                    addFieldRow();
                }
                $('#JenisSuratModal').modal('show');
            });
        });

        // Event Hapus
        $(document).on('click', '.deleteBtn', function() {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ url('layanan-surat/jenis-surat') }}/${id}`,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'DELETE'
                        },
                        success: function(res) {
                            Swal.fire('Terhapus!', res.message, 'success');
                            table.ajax.reload();
                        }
                    });
                }
            });
        });
    });
</script>
@endpush