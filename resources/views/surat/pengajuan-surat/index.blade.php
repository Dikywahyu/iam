@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Header / Breadcrumb --}}
    <div class="row">
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">{{ $title }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="#">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Daftar Pengajuan</li>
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
                    <table id="tablePengajuan" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama Mahasiswa</th>
                                <th>Jenis Surat</th>
                                <th>Nomor Surat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL PENGAJUAN (KHUSUS MAHASISWA) --}}
<div class="modal fade" id="ModalAjukan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Formulir Pengajuan Surat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formAjukanSurat">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Cari Mahasiswa (NIM / Nama)</label>
                        <select class="form-select" name="user_id" id="select_user" style="width: 100%"></select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Pilih Jenis Surat</label>
                        <select class="form-select select2-ajax" name="jenis_surat_id" id="select_jenis_surat" style="width: 100%"></select>
                    </div>

                    <div id="container-input-dinamis" class="row">
                        {{-- Field dinamis akan muncul di sini --}}
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="submit" form="formAjukanSurat" class="btn btn-primary">Kirim Pengajuan</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL VERIFIKASI (KHUSUS ADMIN) --}}
<div class="modal fade" id="ModalVerifikasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Verifikasi & Penomoran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formVerifikasi">
                    @csrf
                    <input type="hidden" id="verif_id">
                    <div class="mb-3">
                        <label class="form-label">Catatan Admin</label>
                        <textarea class="form-control" name="catatan_admin" id="catatan_admin" rows="3" placeholder="Contoh: Lampiran kurang lengkap atau koreksi data"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" id="btnTolak">Tolak</button>
                <button type="button" class="btn btn-success" id="btnSetujui">Setujui & Beri Nomor</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Detail Pengajuan --}}
<div class="modal fade" id="ModalShow" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Data Pengajuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="wrapper-detail-pengajuan" class="row">
                    {{-- Hasil inputan JSON akan di-render di sini --}}
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function() {
        // 1. DATA TABLE
        const table = $('#tablePengajuan').DataTable({
            responsive: true,
            ajax: {
                url: "{{ url('layanan-surat/pengajuan') }}",
                dataSrc: 'data'
            },
            columns: [{
                    data: null,
                    render: (data, type, row, meta) => meta.row + 1
                },
                {
                    data: 'created_at',
                    render: (data) => data.split('T')[0]
                },
                {
                    data: 'user.name'
                },
                {
                    data: 'jenis_surat.nama_surat'
                },
                {
                    data: 'nomor_surat',
                    render: (data) => data ? `<b>${data}</b>` : '<span class="text-muted small">Belum ada</span>'
                },
                {
                    data: 'status',
                    render: (data) => {
                        let cls = {
                            'pending': 'warning',
                            'disetujui': 'success',
                            'ditolak': 'danger'
                        } [data] || 'info';
                        return `<span class="badge bg-${cls}">${data.toUpperCase()}</span>`;
                    }
                },
                {
                    data: 'hashid',
                    render: (data, type, row) => {
                        let btn = `<button class="btn btn-sm btn-info me-1 btnShow" data-id="${data}"><i class="ti ti-eye"></i></button>`;
                        btn += `<button class="btn btn-sm btn-success me-1 btnVerif" data-id="${data}"><i class="ti ti-check"></i></button>`;
                        btn += `<a href="{{ url('layanan-surat/pengajuan') }}/${data}/download" class="btn btn-sm me-1 btn-primary"><i class="ti ti-download"></i></a>`;
                        return btn;
                    }
                }
            ],
            dom: "lBfrtip",
            buttons: [{
                    text: 'Refresh',
                    className: 'btn btn-light',
                    action: () => table.ajax.reload()
                },
                {
                    text: 'Ajukan Surat Baru',
                    className: 'btn btn-primary',
                    action: () => {
                        $('#formAjukanSurat')[0].reset();
                        fetchUsers()
                        $('#container-input-dinamis').html('');
                        $('#ModalAjukan').modal('show');
                    }
                }
            ]
        });

        $(document).on('click', '.btnShow', function() {
            let id = $(this).data('id');

            // Tampilkan loading sebentar
            $('#wrapper-detail-pengajuan').html('<div class="col-12 text-center">Memuat data...</div>');
            $('#ModalShow').modal('show');

            $.get(`{{ url('layanan-surat/pengajuan') }}/${id}`, function(res) {
                const d = res.data;
                let html = '';

                // Cek apakah data_input tersedia (Format JSON dari model)
                if (d.data_input) {
                    // Karena data_input adalah objek { "key": "value" }
                    Object.keys(d.data_input).forEach(key => {
                        let label = key.replace(/_/g, ' ').toUpperCase();
                        let value = d.data_input[key];

                        html += `
                    <div class="col-12 mb-3 border-bottom pb-2">
                        <label class="text-muted small mb-0">${label}</label>
                        <h6 class="fw-semibold mb-0">${value || '-'}</h6>
                    </div>`;
                    });
                } else {
                    html = '<div class="col-12 text-center text-muted">Tidak ada data tambahan.</div>';
                }

                $('#wrapper-detail-pengajuan').html(html);
            }).fail(function() {
                Swal.fire('Error', 'Gagal mengambil detail data', 'error');
            });
        });

        $('#select_user, #select_jenis_surat').select2({
            dropdownParent: $('#ModalAjukan'),
            placeholder: 'Pilih data...',
            allowClear: true,
            width: '100%'
        });


        function fetchUsers() {
            $.ajax({
                url: "{{ route('users.json') }}",
                type: "GET",
                dataType: 'json',
                success: function(data) {
                    let options = '<option value="">-- Pilih Mahasiswa --</option>';
                    $.each(data, function(index, item) {
                        let label = (item.nim ? item.nim + " - " : "") + item.name;
                        options += `<option value="${item.id}">${label}</option>`;
                    });
                    $('#select_user').html(options).trigger('change');
                }
            });
        }

        // 2. LOAD JENIS SURAT & GENERATE FORM DINAMIS (Select2 AJAX)
        $('#select_jenis_surat').select2({
            dropdownParent: $('#ModalAjukan'),
            ajax: {
                url: "{{ url('layanan-surat/jenis-surat') }}",
                dataType: 'json',
                processResults: (res) => ({
                    results: res.data.map(i => ({
                        id: i.id,
                        text: i.nama_surat,
                        fields: i.fields
                    }))
                })
            }
        }).on('select2:select', function(e) {
            const fields = e.params.data.fields;
            let html = '';
            if (fields) {
                fields.forEach(f => {
                    let label = f.replace(/_/g, ' ').toUpperCase();
                    html += `
                        <div class="col-md-6 mb-3">
                            <label class="form-label">${label}</label>
                            <input type="text" name="data_input[${f}]" class="form-control" placeholder="Masukkan ${label}" required>
                        </div>`;
                });
            }
            $('#container-input-dinamis').html(html);
        });

        // 3. STORE PENGAJUAN
        $('#formAjukanSurat').on('submit', function(e) {
            e.preventDefault();
            $.post("{{ route('surat.pengajuan.store') }}", $(this).serialize(), function(res) {
                Swal.fire('Berhasil', res.message, 'success');
                $('#ModalAjukan').modal('hide');
                table.ajax.reload();
            });
        });

        // 4. VERIFIKASI (ADMIN)
        $(document).on('click', '.btnVerif', function() {
            $('#verif_id').val($(this).data('id'));
            $('#ModalVerifikasi').modal('show');
        });

        $('#btnSetujui').click(function() {
            let id = $('#verif_id').val();
            $.ajax({
                url: `{{ url('layanan-surat/pengajuan') }}/${id}/setujui`,
                type: 'PATCH',
                data: {
                    _token: "{{ csrf_token() }}",
                    catatan_admin: $('#catatan_admin').val()
                },
                success: (res) => {
                    Swal.fire('Disetujui', res.message, 'success');
                    $('#ModalVerifikasi').modal('hide');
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

        $('#btnTolak').click(function() {
            let id = $('#verif_id').val();
            if (!$('#catatan_admin').val()) return Swal.fire('Error', 'Alasan tolak wajib diisi di catatan', 'error');
            $.ajax({
                url: `{{ url('layanan-surat/pengajuan') }}/${id}/tolak`,
                type: 'PATCH',
                data: {
                    _token: "{{ csrf_token() }}",
                    catatan_admin: $('#catatan_admin').val()
                },
                success: (res) => {
                    Swal.fire('Ditolak', res.message, 'warning');
                    $('#ModalVerifikasi').modal('hide');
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
    });
</script>
@endpush