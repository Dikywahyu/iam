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
                         <h4 class="fw-semibold mb-8">{{ $title ?? 'Manajemen Gaji' }}</h4>
                         <nav aria-label="breadcrumb">
                             <ol class="breadcrumb">
                                 <li class="breadcrumb-item">
                                     <a class="text-muted text-decoration-none" href="#">System</a>
                                 </li>
                                 <li class="breadcrumb-item" aria-current="page">Gaji</li>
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
                     <table id="dataGaji" class="table w-100 table-striped table-bordered display text-nowrap">
                         <thead>
                             <tr>
                                 <th>No</th>
                                 <th>Nama</th>
                                 <th>start </th>
                                 <th>end </th>
                                 <th>is closed</th>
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
 <div class="modal fade" id="GajiModal" tabindex="-1" aria-hidden="true">
     <div class="modal-dialog modal-dialog-scrollable">
         <div class="modal-content">
             {{-- Ganti ID Form --}}
             <form id="periodsForm">
                 @csrf
                 {{-- ID untuk Edit. Akan berisi hashid --}}
                 <input type="hidden" name="id" id="periods_hashid">
                 <div class="modal-header">
                     <h5 class="modal-title" id="periodsModalTitle">Form Gaji</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                 </div>
                 <div class="modal-body">

                     {{-- 1. Nama Periode --}}
                     <div class="mb-3">
                         <label for="period_name" class="form-label">Nama Periode</label>
                         <input type="text" name="name" id="period_name" class="form-control" required placeholder="Contoh: Gaji November 2025">
                     </div>

                     {{-- 2. Tanggal Mulai --}}
                     <div class="mb-3">
                         <label for="period_start_date" class="form-label">Tanggal Mulai</label>
                         <input type="date" name="start_date" id="period_start_date" class="form-control" required>
                     </div>

                     {{-- 3. Tanggal Akhir --}}
                     <div class="mb-3">
                         <label for="period_end_date" class="form-label">Tanggal Akhir</label>
                         <input type="date" name="end_date" id="period_end_date" class="form-control" required>
                     </div>

                     {{-- 4. Status Ditutup (is_closed) --}}
                     <div class="mb-3">
                         <label for="period_is_closed" class="form-label">Status Periode</label>
                         <select name="is_closed" id="period_is_closed" class="form-select" required>
                             <option value="0">Terbuka (Siap Proses)</option>
                             <option value="1">Ditutup (Locked / Sudah Dibayar)</option>
                         </select>
                         <small class="form-text text-muted">Periode tertutup tidak dapat diubah dan diproses lagi.</small>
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
 {{-- MODAL HANYA UNTUK ROLE PERMISSION DIHAPUS karena tidak relevan dengan Gaji --}}


 @push('scripts')
 <script>
     const API_URL = '{{ url("gaji/payroll-periods") }}';
     const CSRF_TOKEN = '{{ csrf_token() }}';

     $(document).ready(function() {
         // --- INISIASI DATATABLES ---
         var table = $('#dataGaji').DataTable({
             responsive: true,
             processing: true,
             serverSide: false, // Gunakan serverSide: true jika data sangat besar
             ajax: {
                 // Mengambil data dari method index yang mengembalikan JSON
                 url: API_URL,
                 dataSrc: '', // Karena controller mengembalikan {success: true, data: [...]}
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
                         $('#periodsForm')[0].reset();
                         $('#periods_hashid').val(''); // Kosongkan ID untuk Create
                         $('#periods_name').attr('required', true); // Wajibkan password saat create
                         $('#periodsModalTitle').text('Tambah Periodes Baru');
                         $("#GajiModal").modal('show');
                     }
                 }
             ],
             columns: [
                 // DATA DARI MODEL FEEDER
                 {
                     data: 'nomor',
                     name: 'No'
                 },
                 {
                     data: 'name',
                     name: 'Nama'
                 },
                 {
                     data: 'start_date',
                     name: 'Start'
                 },
                 {
                     data: 'end_date',
                     name: 'End'
                 },
                 {
                     data: 'is_closed',
                     name: 'is_closed'
                 },
                 {
                     data: null,
                     render: function(data, type, row) {
                         return ` 
                            <button class="btn btn-sm btn-warning editGajiBtn" data-id="${row.hashid}">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger deleteGajiBtn" data-id="${row.hashid}">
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



         // --- LOGIC CRUD VIA AJAX ---

         // 1. OPEN MODAL EDIT
         $(document).on('click', '.editGajiBtn', function() {
             const hashid = $(this).data('id');
             // Ganti route '/roles' menjadi API_URL/{hashid}
             $.get(`${API_URL}/${hashid}`, function(res) {
                 $('#periods_hashid').val(res.hashid);
                 $('#period_name').val(res.name);
                 $('#period_start_date').val(res.start_date);
                 $('#period_end_date').val(res.end_date);
                 $('#period_is_closed').val(res.is_closed);
                 $('#periodsModalTitle').text('Edit Gaji: ' + res.name);

                 // Set checkbox is_active
                 $('#periods_is_active').prop('checked', res.is_active);

                 $('#GajiModal').modal('show');
             }).fail(function(xhr) {
                 console.error("Error fetching data:", xhr);
             });
         });

         // 2. SIMPAN (INSERT/UPDATE)
         $('#periodsForm').on('submit', function(e) {
             e.preventDefault();

             const hashid = $('#periods_hashid').val();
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
                     $('#GajiModal').modal('hide');
                     table.ajax.reload();
                 },
                 error: function(xhr) {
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
         $(document).on('click', '.deleteGajiBtn', function() {
             const hashid = $(this).data('id');
             Swal.fire({
                 title: "Anda Yakin?",
                 text: "Data periods ini akan dihapus permanen!",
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
                             Swal.fire("Gagal!", "Gagal menghapus data periods.", "error");
                         }
                     });
                 }
             });
         });
     });
 </script>
 @endpush

 @endsection