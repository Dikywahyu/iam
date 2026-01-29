<!-- View: system.feeder -->
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        {{-- Header Breadcrumb --}}
        <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        {{-- Ganti Title --}}
                        <h4 class="fw-semibold mb-8">{{ $title ?? 'Manajemen Feeder' }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a class="text-muted text-decoration-none" href="#">System</a>
                                </li>
                                <li class="breadcrumb-item" aria-current="page">Feeder</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="col-3">
                        <div class="text-center mb-n5">
                            <img src="{{ asset('adm/assets/images/breadcrumb/ChatBc.png') }}" alt="modernize-img" class="img-fluid mb-n4" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Table --}}
    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    {{-- Ganti ID dan Header Tabel --}}
                    <table id="dataFeeder" class="table w-100 table-striped table-bordered display text-nowrap">
                        <thead>
                            <tr>
                                <th>Hash ID</th>
                                <th>Kode</th>
                                <th>URL</th>
                                <th>Username</th>
                                <th>Aktif</th>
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

{{-- MODAL TAMBAH/EDIT FEEDER --}}
<div class="modal fade" id="FeederModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            {{-- Ganti ID Form --}}
            <form id="feederForm">
                @csrf
                {{-- ID untuk Edit. Akan berisi hashid --}}
                <input type="hidden" name="id" id="feeder_hashid">
                <div class="modal-header">
                    <h5 class="modal-title" id="feederModalTitle">Form Feeder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="feeder_kode" class="form-label">Kode Feeder</label>
                        <input type="text" name="kode" id="feeder_kode" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="feeder_url" class="form-label">URL Endpoint</label>
                        <input type="url" name="url" id="feeder_url" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="feeder_username" class="form-label">Username</label>
                        <input type="text" name="username" id="feeder_username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="feeder_password" class="form-label">Password @if(isset($feeder)) (Kosongkan jika tidak diubah) @endif</label>
                        {{-- Password tidak wajib diisi saat Edit, tapi wajib saat Create --}}
                        <input type="password" name="password" id="feeder_password" class="form-control">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="feeder_is_active" name="is_active" value="1" checked>
                        <label class="form-check-label" for="feeder_is_active">Aktif</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- MODAL HANYA UNTUK ROLE PERMISSION DIHAPUS karena tidak relevan dengan Feeder --}}


@push('scripts')
<script>
    const API_URL = '{{ url("feeder/manages") }}';
    const CSRF_TOKEN = '{{ csrf_token() }}';

    $(document).ready(function() {
        // --- INISIASI DATATABLES ---
        var table = $('#dataFeeder').DataTable({
            responsive: true,
            processing: true,
            serverSide: false, // Gunakan serverSide: true jika data sangat besar
            ajax: {
                // Mengambil data dari method index yang mengembalikan JSON
                url: API_URL,
                dataSrc: 'data', // Karena controller mengembalikan {success: true, data: [...]}
            },
            buttons: [
                // ... (Tombol Copy, CSV, dll.)
                {
                    className: 'buttons-reload',
                    text: 'Reload',
                    action: function() {
                        table.ajax.reload();
                    }
                },
                {
                    className: 'btn btn-success me-1 mt-2 mb-2', // Ganti class bawaan DT
                    text: '<i class="ti ti-plus me-1"></i> Tambah Data',
                    action: function() {
                        $('#feederForm')[0].reset();
                        $('#feeder_hashid').val(''); // Kosongkan ID untuk Create
                        $('#feeder_password').attr('required', true); // Wajibkan password saat create
                        $('#feederModalTitle').text('Tambah Feeder Baru');
                        $("#FeederModal").modal('show');
                    }
                }
            ],
            columns: [
                // DATA DARI MODEL FEEDER
                {
                    data: 'hashid',
                    name: 'Hash ID'
                },
                {
                    data: 'kode',
                    name: 'Kode'
                },
                {
                    data: 'url',
                    name: 'URL'
                },
                {
                    data: 'username',
                    name: 'Username'
                },
                {
                    data: 'is_active',
                    name: 'Aktif',
                    render: function(data) {
                        return data ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Nonaktif</span>';
                    }
                },
                {
                    data: null,
                    render: function(data, type, row) {
                        return `
                            <button class="btn btn-sm btn-info testFeederBtn me-1" data-id="${row.hashid}" title="Test API">
                                 Test API
                            </button>
                            <button class="btn btn-sm btn-warning editFeederBtn" data-id="${row.hashid}">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger deleteFeederBtn" data-id="${row.hashid}">
                                Hapus
                            </button>
                        `;
                    },
                    orderable: false,
                    searchable: false
                }
            ],
            // ... (Konfigurasi Datatables lainnya)
            dom: "lBfrtip",
            lengthMenu: [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ],
        });

        $(".buttons-copy, .buttons-csv, .buttons-excel, .buttons-pdf, .buttons-print, .buttons-reload").addClass("btn btn-primary me-1 mt-2 mb-2");


        $(document).on('click', '.testFeederBtn', function() {
            const hashid = $(this).data('id');
            const testUrl = `{{ url('feeder') }}/${hashid}/token`;

            Swal.fire({
                title: 'Menguji Koneksi API...',
                text: 'Sedang mencoba mendapatkan token. Harap tunggu.',
                icon: 'info',
                showConfirmButton: false,
                allowOutsideClick: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: testUrl,
                type: 'POST', // Sesuai route POST yang kita buat
                data: {
                    _token: CSRF_TOKEN,
                },
                success: function(res) {
                    Swal.close();
                    if (res.data.data.token) {
                        // Tampilkan hasil sukses
                        Swal.fire({
                            icon: 'success',
                            title: "Token",
                            html: `<pre class="text-start p-2 border">${JSON.stringify(res.data.data.token, null, 2)}</pre>`,
                            width: 600,
                        });
                    } else {
                        // Tampilkan pesan gagal dari controller
                        console.log(res);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Tes API',
                            html: `Pesan: ${res.data.error_code}<br><small>Details: ${res.data.error_desc || 'N/A'}</small>`,
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    let errorMessage = 'Terjadi kesalahan koneksi tak terduga.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.status === 504) {
                        errorMessage = "Gateway Timeout (504). API lambat merespon.";
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Tes API Gagal Total',
                        text: errorMessage,
                    });
                }
            });
        });

        // --- LOGIC CRUD VIA AJAX ---

        // 1. OPEN MODAL EDIT
        $(document).on('click', '.editFeederBtn', function() {
            const hashid = $(this).data('id');
            // Ganti route '/roles' menjadi API_URL/{hashid}
            $.get(`${API_URL}/${hashid}`, function(res) {
                $('#feeder_hashid').val(hashid);
                $('#feeder_kode').val(res.data.kode);
                $('#feeder_url').val(res.data.url);
                $('#feeder_username').val(res.data.username);
                $('#feeder_password').attr('required', false); // Password tidak wajib saat Edit
                $('#feederModalTitle').text('Edit Feeder: ' + res.data.kode);

                // Set checkbox is_active
                $('#feeder_is_active').prop('checked', res.data.is_active);

                $('#FeederModal').modal('show');
            }).fail(function(xhr) {
                console.error("Error fetching data:", xhr);
            });
        });

        // 2. SIMPAN (INSERT/UPDATE)
        $('#feederForm').on('submit', function(e) {
            e.preventDefault();

            const hashid = $('#feeder_hashid').val();
            const url = hashid ? `${API_URL}/${hashid}` : API_URL;
            // Metode di AJAX harus POST, tapi kita tambahkan _method:PUT untuk Laravel
            const method = hashid ? 'POST' : 'POST';
            const data = $(this).serialize() + (hashid ? '&_method=PUT' : '');

            $.ajax({
                url: url,
                type: method,
                data: data,
                success: function(res) {
                    Swal.fire({
                        icon: "success",
                        title: res.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    $('#FeederModal').modal('hide');
                    table.ajax.reload();
                },
                error: function(xhr) {
                    console.log(xhr);
                    // Penanganan error validasi dari controller
                    const errors = xhr.responseJSON.errors || {
                        general: ["Terjadi kesalahan saat menyimpan data."]
                    };
                    let errorMessages = '';
                    for (const key in errors) {
                        errorMessages += errors[key].join(', ') + '<br>';
                    }
                    Swal.fire({
                        icon: "error",
                        title: "Validasi Gagal",
                        html: errorMessages,
                    });
                }
            });
        });

        // 3. HAPUS DATA
        $(document).on('click', '.deleteFeederBtn', function() {
            const hashid = $(this).data('id');
            Swal.fire({
                title: "Anda Yakin?",
                text: "Data feeder ini akan dihapus permanen!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Hapus!",
                cancelButtonText: "Batal"
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `${API_URL}/${hashid}`,
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN,
                            _method: 'DELETE' // Metode yang sebenarnya
                        },
                        success: function(res) {
                            Swal.fire("Dihapus!", res.message, "success");
                            table.ajax.reload();
                        },
                        error: function() {
                            Swal.fire("Gagal!", "Gagal menghapus data feeder.", "error");
                        }
                    });
                }
            });
        });
    });
</script>
@endpush

@endsection