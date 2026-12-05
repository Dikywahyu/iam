@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<style>
    #pdf-container canvas { display: block; margin: 0 auto; }
    .ui-resizable-handle { background-color: #0d6efd; width: 8px; height: 8px; border-radius: 50%; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Validasi & Legalisasi Berkas</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="../dashboard">Home</a></li>
                            <li class="breadcrumb-item" aria-current="page">Validasi Dokumen</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    @if(session('success_msg'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success_msg') }}</div>
    @endif

    <div class="row">
        {{-- PANEL KIRI: FORM --}}
        <div class="col-12 col-lg-4">
            <div class="card border shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title fw-bold text-dark mb-0 fs-4">Buat Token Validasi</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('document-validations.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Berkas / Dokumen</label>
                            <input type="text" name="document_name" class="form-control" required value="{{ old('document_name') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bertindak Sebagai</label>
                            <input type="text" name="signer_role" class="form-control" required value="{{ old('signer_role') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Lengkap & Gelar</label>
                            <input type="text" name="signer_name" class="form-control" required value="{{ old('signer_name') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Jenis Identitas</label>
                            <select name="identity_type" class="form-select" required>
                                <option value="NIP">NIP</option><option value="NIDN">NIDN</option>
                                <option value="NUPTK">NUPTK</option><option value="NIY">NIY</option>
                                <option value="NIK">NIK</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nomor Identitas</label>
                            <input type="text" name="identity_number" class="form-control" required value="{{ old('identity_number') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Custom Short Link</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fs-2">/verify/</span>
                                <input type="text" name="short_code" class="form-control" value="{{ old('short_code') }}">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-key fs-4"></i> Generate Token & QR
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- PANEL KANAN: DAFTAR DOKUMEN --}}
        <div class="col-12 col-lg-8">
            <div class="card border shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="card-title fw-bold text-dark mb-0 fs-4">Daftar Dokumen Terdaftar</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Berkas & Penandatangan</th>
                                    <th>Token / Tautan</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Stempel QR</th>
                                    <th class="text-end pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($documents as $doc)
                                    @php $fullUrl = route('verify.document',$doc->short_code); @endphp
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-bold text-dark">{{ $doc->document_name }}</div>
                                            <small class="text-muted">{{ $doc->signer_role }} - {{$doc->signer_name }} ({{ $doc->identity_type }}: {{$doc->identity_number }})</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-secondary mb-1 d-block">{{ $doc->token }}</span>
                                            <a href="{{ $fullUrl }}" target="_blank" class="small text-primary">/verify/{{ $doc->short_code }}</a>
                                        </td>
                                        <td class="text-center">
                                            @if($doc->status === 'verified')
                                                <span class="badge bg-success-subtle text-success fw-bold">Verified</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning fw-bold">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-light-primary text-primary btn-qr-trigger mb-1" data-id="{{ $doc->id }}" title="Lihat/Unduh QR">
                                                <i class="ti ti-qrcode fs-4"></i>
                                            </button>
                                            <button class="btn btn-sm btn-primary btn-editor-trigger" data-id="{{ $doc->id }}" title="Bubuhi ke PDF">
                                                <i class="ti ti-drag-drop fs-4"></i> Bubuhi
                                            </button>
                                        </td>
                                        <td class="text-end pe-3">
                                            <div class="d-flex justify-content-end align-items-center gap-1">
                                                @if($doc->file_path)
                                                    {{-- Gunakan Route viewPdf Khusus agar terhindar dari 403 --}}
                                                    <a href="{{ route('document-validations.pdf', $doc->id) }}" target="_blank" class="btn btn-sm btn-light-success text-success" title="Lihat PDF Final">
                                                        <i class="ti ti-file-check fs-4"></i>
                                                    </a>
                                                @endif
                                                <button class="btn btn-sm btn-light-warning text-warning btn-upload-trigger" data-id="{{ $doc->id }}" title="Upload PDF Manual">
                                                    <i class="ti ti-upload fs-4"></i>
                                                </button>
                                                <form action="{{ route('document-validations.destroy', $doc->id) }}" method="POST" class="d-inline form-delete">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light-danger text-danger p-1" title="Hapus">
                                                        <i class="ti ti-trash fs-4"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada dokumen.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL EDITOR INTERAKTIF --}}
<div class="modal fade" id="pdfEditorModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title text-white fw-bold"><i class="ti ti-qrcode me-2"></i>Posisikan QR Code pada Berkas</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3 bg-secondary-subtle text-center">
                <div class="d-flex justify-content-between align-items-center mb-3 bg-white p-2 rounded shadow-sm">
                    <div class="d-flex align-items-center gap-2">
                        <label class="fw-semibold small mb-0">Pilih File PDF:</label>
                        <input type="file" id="input-pdf-file" class="form-control form-control-sm" accept="application/pdf">
                    </div>
                    <div class="d-flex align-items-center gap-2" id="page-controls" style="display:none !important;">
                        <button class="btn btn-sm btn-outline-secondary" id="btn-prev-page"><i class="ti ti-chevron-left"></i></button>
                        <span class="fw-bold small">Halaman <span id="current-page-num">1</span> / <span id="total-page-num">1</span></span>
                        <button class="btn btn-sm btn-outline-secondary" id="btn-next-page"><i class="ti ti-chevron-right"></i></button>
                    </div>
                </div>
                <div id="pdf-container" class="position-relative d-inline-block border shadow-sm bg-white overflow-hidden">
                    <canvas id="pdf-render-canvas"></canvas>
                    {{-- AREA DRAG & DROP: DILEBARKAN (270px) KARENA BENTUKNYA PERSEGI PANJANG --}}
                    <div id="draggable-qr" class="position-absolute border border-2 border-primary rounded" style="width: 270px; height: 100px; top: 20px; left: 20px; cursor: move; display: none; background: rgba(255,255,255,0.9); z-index: 1000;">
                        <img id="qr-preview-img-drag" src="" class="img-fluid w-100 h-100">
                        <small class="position-absolute bottom-0 start-50 translate-middle-x bg-primary text-white px-1 rounded" style="font-size: 8px;">Geser & Sesuaikan Ukuran</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btn-save-stamp" class="btn btn-success" disabled><i class="ti ti-check me-1"></i> Simpan & Bubuhi QR</button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL UPLOAD MANUAL PDF --}}
<div class="modal fade" id="uploadPdfModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary-subtle">
                <h5 class="modal-title fw-bold text-primary">Upload Berkas Terbubuh QR Manual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-upload-pdf" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Berkas PDF</label>
                        <input type="file" name="signed_file" class="form-control" accept="application/pdf" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="submit" class="btn btn-primary">Simpan Berkas</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL PREVIEW & DOWNLOAD QR --}}
<div class="modal fade" id="qrCodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg text-center">
            <div class="modal-header border-0 pb-0"><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body p-4">
                <h6 class="fw-bold mb-3">Pratinjau Stempel Validasi</h6>
                <div id="qr-loader" class="mb-3" style="min-height: 100px; display: flex; align-items: center; justify-content: center;">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
                {{-- Image width disesuaikan maksimal agar bentuk persegi panjang terlihat pas --}}
                <img id="qr-image-display" src="" alt="QR Code" class="img-fluid mb-3 w-100" style="display:none; max-width: 500px;">
                <button type="button" id="btn-download-qr" class="btn btn-sm btn-primary w-100 mt-2"><i class="ti ti-download"></i> Simpan Gambar PNG</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

$(document).ready(function() {
    let pdfDoc = null, pageNum = 1, canvas = document.getElementById('pdf-render-canvas'),
        ctx = canvas.getContext('2d'), activeDocId = null, selectedFile = null;

    // PREVIEW QR
    $('.btn-qr-trigger').click(function() {
        let id = $(this).data('id');$('#qr-image-display').hide(); $('#qr-loader').show(); $('#qrCodeModal').modal('show');
        $.ajax({
            url: `/document-validations/${id}/qr-data`, type: 'GET',
            success: function(res) {
                $('#qr-loader').hide();
                $('#qr-image-display').attr('src', res.data).show();
            }
        });
    });

    // DOWNLOAD QR
    $('#btn-download-qr').click(function() {
        let imgElement = $('#qr-image-display')[0];
        let c = document.createElement('canvas'), cx = c.getContext('2d');
        // Resolusi disesuaikan dengan aspek rasio 2.7
        c.width = 810; c.height = 300;
        let img = new Image(); img.src = imgElement.src;
        img.onload = function() {
            cx.fillStyle = "#ffffff"; cx.fillRect(0, 0, c.width, c.height);
            cx.drawImage(img, 0, 0, c.width, c.height);
            let link = document.createElement('a');
            link.download = 'Stempel_Validasi_' + new Date().getTime() + '.png';
            link.href = c.toDataURL('image/png'); link.click();
        };
    });

    // BUKA EDITOR DRAG DROP
    $('.btn-editor-trigger').click(function() {
        activeDocId = $(this).data('id');$('#input-pdf-file').val(''); $('#draggable-qr').hide(); $('#btn-save-stamp').prop('disabled', true);
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        $.ajax({
            url: `/document-validations/${activeDocId}/qr-data`, type: 'GET',
            success: function(res) {
                $('#qr-preview-img-drag').attr('src', res.data);
                $('#pdfEditorModal').modal('show');
            }
        });
    });

    // LOAD PDF & INISIALISASI KOTAK DRAG
    $('#input-pdf-file').change(function(e) {
        selectedFile = e.target.files[0];
        if (selectedFile && selectedFile.type === "application/pdf") {
            let fileReader = new FileReader();
            fileReader.onload = function() {
                pdfjsLib.getDocument(new Uint8Array(this.result)).promise.then(function(pdf) {
                    pdfDoc = pdf; pageNum = 1;
                    $('#total-page-num').text(pdf.numPages);
                    $('#page-controls').attr('style', 'display: flex !important');
                    renderPage(pageNum);
                    
                    // Ratio 2.7 digunakan agar resize mempertahankan proporsi stempel persegi panjang
                    $('#draggable-qr').show().draggable({ containment: "#pdf-container" }).resizable({ aspectRatio: 2.7, containment: "#pdf-container" });
                    $('#btn-save-stamp').prop('disabled', false);
                });
            };
            fileReader.readAsArrayBuffer(selectedFile);
        }
    });

    function renderPage(num) {
        pdfDoc.getPage(num).then(function(page) {
            let viewport = page.getViewport({ scale: 1.2 });
            canvas.height = viewport.height; canvas.width = viewport.width;
            page.render({ canvasContext: ctx, viewport: viewport });
            $('#current-page-num').text(num);
        });
    }

    $('#btn-prev-page').click(function() { if (pageNum > 1) { pageNum--; renderPage(pageNum); }});
    $('#btn-next-page').click(function() { if (pageNum < pdfDoc.numPages) { pageNum++; renderPage(pageNum); }});

    // SUBMIT FPDI (PENYIMPANAN PDF FINAL)
    $('#btn-save-stamp').click(function() {
        let qrBox = $('#draggable-qr'), container = $('#pdf-container'), pos = qrBox.position();
        let formData = new FormData();
        formData.append('_token', '{{ csrf_token() }}');
        formData.append('signed_file', selectedFile);
        formData.append('page_number', pageNum);
        formData.append('x', pos.left); formData.append('y', pos.top);
        formData.append('qr_width', qrBox.width());
        formData.append('pdf_width', container.width()); formData.append('pdf_height', container.height());

        Swal.fire({ title: 'Menyimpan & Membubuhi Berkas...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        $.ajax({
            url: `/document-validations/${activeDocId}/stamp-qr`, type: 'POST', data: formData, contentType: false, processData: false,
            success: function(res) {
                Swal.fire('Berhasil!', res.message, 'success').then(() => location.reload());
            },
            error: function(err) {
                Swal.fire('Gagal!', err.responseJSON?.message || 'Sistem sibuk/error', 'error');
            }
        });
    });

    // TRIGGER MODAL MANUAL UPLOAD
    $('.btn-upload-trigger').click(function() {$('#form-upload-pdf').attr('action', `/document-validations/${$(this).data('id')}/upload`);
        $('#uploadPdfModal').modal('show');
    });

    // KONFIRMASI HAPUS
    $('.form-delete').submit(function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Hapus Dokumen?', text: "Data dan berkas PDF terlampir akan dihapus permanen.", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#dc3545', confirmButtonText: 'Ya, Hapus!'
        }).then((result) => { if (result.isConfirmed) this.submit(); });
    });
});
</script>
@endpush