@extends('layouts.app')

@section('title', 'Program Kerja Unit & Kanban Realisasi')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    /* Card Program Kerja Delegasi */
    .program-delegation-card {
        border: 1px solid #e5eaef;
        border-radius: 12px;
        transition: all 0.2s ease;
        cursor: pointer;
        background: #ffffff;
    }
    .program-delegation-card:hover {
        transform: translateY(-4px);
        border-color: #5d87ff;
        box-shadow: 0 10px 24px rgba(93, 135, 255, 0.12) !important;
    }

    /* Kanban Board di dalam Modal Kerja */
    .kanban-board-wrapper {
        display: flex;
        gap: 1.1rem;
        overflow-x: auto;
        padding-bottom: 0.75rem;
        align-items: flex-start;
    }
    .kanban-column {
        min-width: 310px;
        max-width: 340px;
        flex: 1 0 310px;
        background-color: #f6f8fb;
        border-radius: 10px;
        border: 1px solid #e5eaef;
        display: flex;
        flex-direction: column;
        max-height: 62vh;
    }
    .kanban-column-header {
        padding: 0.8rem 1rem;
        border-bottom: 1px solid #e5eaef;
        background: #ffffff;
        border-radius: 10px 10px 0 0;
    }
    .kanban-cards-container {
        padding: 0.75rem;
        overflow-y: auto;
        min-height: 220px;
        flex-grow: 1;
    }
    .kanban-card {
        background: #ffffff;
        border-radius: 8px;
        border: 1px solid #dfe5ef;
        padding: 0.9rem;
        margin-bottom: 0.75rem;
        transition: box-shadow 0.15s ease;
    }
    .kanban-card.draggable-card {
        cursor: grab;
    }
    .kanban-card.draggable-card:active {
        cursor: grabbing;
    }
    .kanban-card:hover {
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
    }
    .kanban-ghost {
        opacity: 0.45;
        background: #eef2ff;
        border: 2px dashed #5d87ff;
    }
    .swal2-container { z-index: 2050 !important; }
</style>
@endpush

@section('content')
<div class="container-fluid">

    {{-- Banner Aktif Saat Super Admin / Rektor Bertindak Sebagai User Lain --}}
    @if(session()->has('impersonator_id'))
    <div class="alert alert-danger border-0 shadow-sm d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4" role="alert">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 bg-danger text-white rounded-circle d-flex align-items-center justify-content-center">
                <i class="ti ti-user-exclamation fs-5"></i>
            </div>
            <div>
                <div class="fw-bold text-danger">Mode Simulasi / Bertindak Sebagai Pejabat Unit Aktif</div>
                <div class="fs-3 text-dark">
                    Akun Asli: <strong>{{ session('impersonator_name') }}</strong> &rarr;
                    Sedang melihat sebagai: <span class="badge bg-danger text-white fw-semibold">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </div>
        <button type="button" id="btn-leave-impersonate" class="btn btn-danger fw-semibold d-flex align-items-center gap-1">
            <i class="ti ti-logout fs-4"></i> <span>Kembali ke Akun Asli</span>
        </button>
    </div>
    @endif

    {{-- Header, Switch User (Super Admin/Rektor) & Filter Unit --}}
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center g-3">
                <div class="col-lg-5">
                    <h4 class="fw-semibold mb-8">Delegasi Program Kerja Unit</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('rektor.dashboard') }}">Rektorat</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Program Kerja & Kanban</li>
                        </ol>
                    </nav>
                </div>

                <div class="col-lg-7">
                    <div class="d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                        {{-- Switch User Khusus Super Admin / Rektor --}}
                        @if(auth()->user()->hasAnyRole(['Super Admin', 'Rektor']) || session()->has('impersonator_id'))
                            @php
                                $originalId = session('impersonator_id', auth()->id());
                                $switchableUsers = \App\Models\User::with('unitKerjaYangDipegang')
                                    ->where('id', '!=', $originalId)
                                    ->orderBy('name')
                                    ->get();
                            @endphp
                            <div class="d-flex align-items-center gap-1 bg-white p-1 rounded border shadow-2xs">
                                <select id="select-impersonate-user" class="form-select form-select-sm border-0" style="width: 220px;">
                                    <option value="">-- Bertindak Sebagai User --</option>
                                    @foreach($switchableUsers as $u)
                                        @php $unitNames = $u->unitKerjaYangDipegang->pluck('nama_unit')->implode(', '); @endphp
                                        <option value="{{ $u->id }}" {{ auth()->id() === $u->id ? 'selected' : '' }}>
                                            {{ $u->name }} {{ $unitNames ? "({$unitNames})" : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" id="btn-start-impersonate" class="btn btn-sm btn-warning text-dark fw-semibold text-nowrap">
                                    <i class="ti ti-switch-horizontal me-1"></i> Masuk
                                </button>
                            </div>
                        @endif

                        {{-- Filter Unit Kerja Delegasi --}}
                        <select id="filter_unit_id" class="form-select form-select-sm bg-white" style="max-width: 240px;">
                            @if($units->count() > 1)
                                <option value="">Semua Unit Diampu ({{ $units->count() }})</option>
                            @endif
                            @foreach($units as $u)
                                <option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
                            @endforeach
                        </select>

                        {{-- Filter Tahun Anggaran --}}
                        <select id="filter_fiscal_year" class="form-select form-select-sm bg-white" style="max-width: 125px;">
                            @for($y = date('Y') + 2; $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>Tahun {{ $y }}</option>
                            @endfor
                        </select>

                        <button type="button" id="btn-reload-cards" class="btn btn-sm btn-primary d-flex align-items-center gap-1">
                            <i class="ti ti-rotate"></i> Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================================================================== --}}
    {{-- TAMPILAN AWAL: GRID CARD PROGRAM KERJA YANG DIDELEGASIKAN KE USER      --}}
    {{-- ===================================================================== --}}
    <div class="row g-4" id="delegated-programs-container">
        <div class="col-12 text-center py-5 text-muted">
            <div class="spinner-border text-primary mb-2" role="status"></div>
            <div>Memuat daftar program kerja unit...</div>
        </div>
    </div>
</div>

{{-- ========================================================================= --}}
{{-- MODAL KERJA: KANBAN REALISASI & BUKTI + FORM TAMBAH/EDIT                  --}}
{{-- ========================================================================= --}}
<div class="modal fade" id="modal-kerja-kanban" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-xl-down modal-xl" style="max-width: 92%;">
        <div class="modal-content">
            <div class="modal-header bg-light-subtle border-bottom">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-primary text-white" id="mk-prog-code">-</span>
                        <span class="badge bg-info-subtle text-info fw-semibold" id="mk-unit-name">-</span>
                        <span class="badge bg-secondary-subtle text-secondary" id="mk-target-summary">-</span>
                    </div>
                    <h5 class="modal-title fw-bold text-dark" id="mk-prog-title">Modal Kerja Program</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="btn-toggle-form-realization" class="btn btn-primary d-flex align-items-center gap-1">
                        <i class="ti ti-plus fs-4"></i> <span>Tambah Realisasi & Bukti</span>
                    </button>
                    <button type="button" class="btn-close ms-2" data-bs-dismiss="modal"></button>
                </div>
            </div>

            <div class="modal-body">
                <input type="hidden" id="active_target_id">

                {{-- Info Hak Akses Drag & Drop --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div class="fs-2 text-muted">
                        <i class="ti ti-info-circle text-primary me-1"></i>
                        Klik tombol <strong>Tambah Realisasi & Bukti</strong> untuk melapor, atau klik ikon <strong>Edit</strong> pada kartu untuk memperbarui data.
                    </div>
                    @if($canVerifyLpm)
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">
                            <i class="ti ti-arrows-move me-1"></i>Mode Verifikator LPM Aktif (Kartu dapat digeser)
                        </span>
                    @else
                        <span class="badge bg-light text-muted border px-3 py-1">
                            <i class="ti ti-lock me-1"></i>Perpindahan status verifikasi hanya oleh tim LPM
                        </span>
                    @endif
                </div>

                {{-- ========================================================= --}}
                {{-- FORM TAMBAH / EDIT REALISASI (COLLAPSIBLE DI MODAL KERJA) --}}
                {{-- ========================================================= --}}
                <div class="collapse mb-4" id="collapse-form-realization">
                    <div class="card border border-primary-subtle bg-light-subtle shadow-none mb-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                                <h6 class="fw-bold text-primary mb-0" id="form-realization-title">
                                    <i class="ti ti-file-plus me-1"></i>Tambah Laporan Realisasi Baru
                                </h6>
                                <button type="button" class="btn btn-sm btn-light text-muted" id="btn-cancel-form-realization">
                                    <i class="ti ti-x"></i> Tutup Form
                                </button>
                            </div>

                            <form id="form-modal-realization" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" id="edit_realization_id">
                                <input type="hidden" name="program_unit_target_id" id="form_target_id">

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tarik dari Rencana Kerja Unit (Opsional)</label>
                                    <select class="form-select" name="action_plan_id" id="f_action_plan_id">
                                        <option value="">-- Tidak ditautkan ke rencana kerja tertentu --</option>
                                    </select>
                                    <small class="text-muted">Pilih rencana kerja agar realisasi tercatat pada log rencana kerja &amp; pelaksana terkait.</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-semibold">Bulan Pelaporan <span class="text-danger">*</span></label>
                                        <select class="form-select" name="period_month" id="f_period_month" required>
                                            @for($m = 1; $m <= 12; $m++)
                                                <option value="{{ $m }}" {{ $m == date('n') ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $m)->format('F') }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-semibold">Triwulan <span class="text-danger">*</span></label>
                                        <select class="form-select" name="period_quarter" id="f_period_quarter" required>
                                            @php $curQ = ceil(date('n') / 3); @endphp
                                            @for($q = 1; $q <= 4; $q++)
                                                <option value="{{ $q }}" {{ $q == $curQ ? 'selected' : '' }}>Triwulan {{ $q }} (Q{{ $q }})</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-semibold">Capaian Fisik <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control" name="achieved_value" id="f_achieved_value" required>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-semibold">Serapan Anggaran (Rp)</label>
                                        <input type="number" step="1" class="form-control" name="budget_absorbed" id="f_budget_absorbed" value="0">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-semibold">Uraian Capaian / Output <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="achievement_notes" id="f_achievement_notes" rows="2" required></textarea>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-semibold">Kendala / Hambatan</label>
                                        <textarea class="form-control" name="obstacles" id="f_obstacles" rows="2"></textarea>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-semibold">Rencana Tindak Lanjut</label>
                                        <textarea class="form-control" name="follow_up_plan" id="f_follow_up_plan" rows="2"></textarea>
                                    </div>
                                </div>

                                {{-- Daftar Bukti Eksisting (Saat Mode Edit) --}}
                                <div id="existing-evidences-wrapper" class="mb-3 d-none">
                                    <label class="form-label fw-semibold text-dark">Dokumen Bukti Terunggah:</label>
                                    <div id="existing-evidences-list" class="d-flex flex-wrap gap-2"></div>
                                </div>

                                {{-- Tambah Lampiran Bukti Baru --}}
                                <div class="border rounded p-2 bg-white mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-semibold fs-2 text-primary"><i class="ti ti-paperclip me-1"></i>Tambah Dokumen Bukti / Portofolio Akreditasi</span>
                                        <button type="button" class="btn btn-xs btn-outline-primary" id="btn-add-ev-row">
                                            <i class="ti ti-plus"></i> Tambah Baris Bukti
                                        </button>
                                    </div>
                                    <div id="modal-evidences-container"></div>
                                </div>

                                <div class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-danger btn-cancel-realization">
                                            <i class="ti ti-x me-1"></i> Batal
                                        </button>
                                        <button type="submit" class="btn btn-primary" id="btn-save-modal-realization">
                                            <i class="ti ti-device-floppy me-1"></i> Simpan Laporan Realisasi
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- ========================================================= --}}
                {{-- KANBAN BOARD REALISASI & BUKTI (PER STATUS VERIFIKASI)    --}}
                {{-- ========================================================= --}}
                <div class="kanban-board-wrapper" id="realization-kanban-board">
                    {{-- Kolom 0: Menunggu Verifikasi (verification_status_id = null) --}}
                    <div class="kanban-column">
                        <div class="kanban-column-header d-flex align-items-center justify-content-between" style="border-top: 4px solid #ffae1f;">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle d-inline-block" style="width:10px; height:10px; background:#ffae1f;"></span>
                                <h6 class="fw-bold mb-0 text-dark">Menunggu Verifikasi</h6>
                            </div>
                            <span class="badge bg-warning-subtle text-warning rounded-pill r-kanban-count" data-verif-count="">0</span>
                        </div>
                        <div class="kanban-cards-container" data-verif-id=""></div>
                    </div>

                    {{-- Kolom Dinamis dari MasterReference (verification_status) --}}
                    @foreach($verificationStatuses as $vs)
                        <div class="kanban-column">
                            <div class="kanban-column-header d-flex align-items-center justify-content-between" style="border-top: 4px solid {{ $vs->color_hex ?? '#5d87ff' }};">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="rounded-circle d-inline-block" style="width:10px; height:10px; background:{{ $vs->color_hex ?? '#5d87ff' }};"></span>
                                    <h6 class="fw-bold mb-0 text-dark">{{ $vs->name }}</h6>
                                </div>
                                <span class="badge bg-primary-subtle text-primary rounded-pill r-kanban-count" data-verif-count="{{ $vs->id }}">0</span>
                            </div>
                            <div class="kanban-cards-container" data-verif-id="{{ $vs->id }}"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
$(document).ready(function() {
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
    const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2500 });

    // Hak akses Drag & Drop dari Backend (LPM / Super Admin / Permission)
    const CAN_VERIFY_LPM = @json($canVerifyLpm);
    

    if ($('#select-impersonate-user').length) {
        $('#select-impersonate-user').select2({
            theme: 'bootstrap-5',
            placeholder: '-- Bertindak Sebagai User --',
            width: '220px'
        });
    }
    
    $('#btn-cancel-form-realization, .btn-cancel-realization').on('click', function() {
        $('#form-modal-realization')[0].reset();
        $('#edit_realization_id').val('');
        $('#modal-evidences-container').empty();
        $('#existing-evidences-wrapper').addClass('d-none');
        $('#collapse-form-realization').collapse('hide');
    });

    // =========================================================================
    // 1. FITUR IMPERSONATE (BERTINDAK SEBAGAI USER & KEMBALI KE AKUN ASLI)
    // =========================================================================
    $('#btn-start-impersonate').on('click', function() {
        let targetUserId = $('#select-impersonate-user').val();
        if (!targetUserId) {
            Swal.fire('Pilih User', 'Silakan pilih pejabat/PIC unit terlebih dahulu.', 'info');
            return;
        }
        let targetName = $('#select-impersonate-user option:selected').text().trim();

        Swal.fire({
            title: 'Bertindak Sebagai User Lain?',
            html: `Anda akan melihat program kerja yang didelegasikan kepada:<br><strong>${targetName}</strong>`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ffae1f',
            confirmButtonText: 'Ya, Masuk',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                let url = "{{ route('rektor.impersonate.start', ':id') }}".replace(':id', targetUserId);
                $.post(url)
                    .done(res => window.location.href = res.data.redirect_url)
                    .fail(xhr => Swal.fire('Gagal', xhr.responseJSON?.message || 'Tidak dapat berpindah akun.', 'error'));
            }
        });
    });

    $('#btn-leave-impersonate').on('click', function() {
        let btn = $(this);
        btn.prop('disabled', true).text('Mengembalikan...');
        $.post("{{ route('rektor.impersonate.leave') }}")
            .done(res => window.location.href = res.data.redirect_url)
            .fail(() => btn.prop('disabled', false));
    });

    // =========================================================================
    // 2. LOAD & RENDER GRID CARD PROGRAM KERJA DELEGASI
    // =========================================================================
    function loadDelegatedProgramCards() {
        let container = $('#delegated-programs-container');
        container.html('<div class="col-12 text-center py-5 text-muted"><div class="spinner-border text-primary mb-2"></div><div>Memuat program kerja...</div></div>');

        $.get("{{ route('rektor.ajax.targets.index') }}", {
            unit_kerja_id: $('#filter_unit_id').val(),
            fiscal_year: $('#filter_fiscal_year').val()
        }, function(res) {
            let items = res.data || [];
            container.empty();

            if (items.length === 0) {
                container.html(`
                    <div class="col-12">
                        <div class="card border shadow-none text-center py-5">
                            <div class="card-body">
                                <i class="ti ti-folder-off fs-9 text-muted mb-2 d-block"></i>
                                <h5 class="fw-semibold text-muted">Belum Ada Program Kerja yang Didelegasikan</h5>
                                <p class="text-muted fs-3 mb-0">Tidak ditemukan target program kerja untuk unit dan tahun anggaran yang dipilih.</p>
                            </div>
                        </div>
                    </div>`);
                return;
            }

            items.forEach(item => {
                let targetVal = parseFloat(item.target_annual) || 0;
                let achievedVal = parseFloat(item.realizations_sum_achieved_value) || 0;
                let pct = targetVal > 0 ? Math.min(100, Math.round((achievedVal / targetVal) * 100)) : 0;
                let barColor = pct >= 80 ? 'bg-success' : (pct >= 50 ? 'bg-warning' : 'bg-danger');

                let statusBadge = item.status
                    ? `<span class="badge text-white" style="background-color:${item.status.color_hex || '#64748b'}">${item.status.name}</span>`
                    : `<span class="badge bg-secondary-subtle text-secondary">Belum Dinilai</span>`;

                let dispAlert = (item.pending_dispositions_count > 0)
                    ? `<span class="badge bg-danger text-white ms-1"><i class="ti ti-bell-ringing me-1"></i>${item.pending_dispositions_count} Disposisi</span>`
                    : '';

                let unitMeasure = item.measurement_unit?.name || '';
                let cardJson = encodeURIComponent(JSON.stringify(item));

                container.append(`
                <div class="col-xl-4 col-md-6">
                    <div class="card program-delegation-card shadow-sm h-100 mb-0 btn-open-modal-kerja" data-json="${cardJson}">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-primary-subtle text-primary fw-bold">${item.rector_program?.code || '-'}</span>
                                    <div>${statusBadge}${dispAlert}</div>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">${item.rector_program?.title || '-'}</h5>
                                <div class="fs-2 text-muted mb-3">
                                    <i class="ti ti-building me-1"></i>${item.unit_kerja?.nama_unit || '-'}
                                </div>
                            </div>

                            <div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between fs-2 mb-1">
                                        <span class="text-muted">Realisasi: <strong>${achievedVal.toLocaleString('id-ID')} / ${targetVal.toLocaleString('id-ID')}</strong> ${unitMeasure}</span>
                                        <span class="fw-bold text-dark">${pct}%</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar ${barColor}" style="width: ${pct}%"></div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <div class="fs-2 text-muted">
                                        Serapan: <strong class="text-dark">Rp ${Number(item.realizations_sum_budget_absorbed || 0).toLocaleString('id-ID')}</strong>
                                    </div>
                                    <span class="btn btn-sm btn-danger text-white fw-semibold">
                                        Buka Kanban <i class="ti ti-arrow-right ms-1"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`);
            });
        });
    }

    loadDelegatedProgramCards();
    $('#filter_unit_id, #filter_fiscal_year').change(() => loadDelegatedProgramCards());
    $('#btn-reload-cards').click(() => loadDelegatedProgramCards());

    // =========================================================================
    // 3. MODAL KERJA: KANBAN REALISASI & BUKTI + TAMBAH / EDIT
    // =========================================================================
    let evRowCounter = 0;
    const evidenceTypeOptions = `
        @foreach($evidenceTypes as $et)
            <option value="{{ $et->id }}">{{ $et->name }}</option>
        @endforeach
    `;

    function addEvidenceInputRow() {
        let idx = evRowCounter++;
        $('#modal-evidences-container').append(`
            <div class="row g-2 mb-2 pb-2 border-bottom ev-input-row">
                <div class="col-md-2">
                    <select class="form-select form-select-sm" name="evidences[${idx}][evidence_type_id]" required>${evidenceTypeOptions}</select>
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control form-control-sm" name="evidences[${idx}][document_title]" placeholder="Judul Dokumen *" required>
                </div>
                <div class="col-md-3">
                    <input type="file" class="form-control form-control-sm" name="evidences[${idx}][file]">
                </div>
                <div class="col-md-2">
                    <input type="url" class="form-control form-control-sm" name="evidences[${idx}][external_url]" placeholder="URL Link">
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <input type="text" class="form-control form-control-sm" name="evidences[${idx}][accreditation_standard_tag]" placeholder="Tag BAN-PT">
                    <button type="button" class="btn btn-sm btn-light-danger text-danger btn-del-ev-row"><i class="ti ti-x"></i></button>
                </div>
            </div>`);
    }

    $('#btn-add-ev-row').click(() => addEvidenceInputRow());
    $(document).on('click', '.btn-del-ev-row', function() { $(this).closest('.ev-input-row').remove(); });

    function updateRealizationKanbanCounters() {
        $('#realization-kanban-board .kanban-cards-container').each(function() {
            let verifId = $(this).data('verif-id');
            let count = $(this).find('.kanban-card').length;
            $(`.r-kanban-count[data-verif-count="${verifId}"]`).text(count);
        });
    }

    function renderRealizationCardHtml(r) {
        let dragClass = CAN_VERIFY_LPM ? 'draggable-card' : '';
        let rJson = encodeURIComponent(JSON.stringify(r));

        let evidencesHtml = '';
        if (r.evidences && r.evidences.length > 0) {
            evidencesHtml = `<div class="mt-2 pt-2 border-top">` + r.evidences.map(ev => {
                let href = ev.file_path ? `/storage/${ev.file_path}` : (ev.external_url || '#');
                let tag = ev.accreditation_standard_tag ? `<span class="badge bg-info-subtle text-info ms-1">${ev.accreditation_standard_tag}</span>` : '';
                return `<div class="fs-2 text-truncate mb-1">
                    <a href="${href}" target="_blank" class="text-primary text-decoration-underline">
                        <i class="ti ti-paperclip me-1"></i>${ev.document_title}
                    </a>${tag}
                </div>`;
            }).join('') + `</div>`;
        } else {
            evidencesHtml = `<div class="mt-2 pt-2 border-top fs-2 text-muted fst-italic">Belum ada lampiran bukti</div>`;
        }

        return `
        <div class="kanban-card ${dragClass}" data-id="${r.id}">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="badge bg-primary-subtle text-primary fw-semibold">Bulan ${r.period_month} &bull; Q${r.period_quarter}</span>
                <div class="d-flex gap-1">
                    <button type="button" class="btn btn-xs btn-light-warning text-warning btn-edit-realization" data-json="${rJson}" title="Edit Realisasi">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button type="button" class="btn btn-xs btn-light-danger text-danger btn-delete-realization" data-id="${r.id}" title="Hapus">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center bg-light rounded p-2 mb-2">
                <div>
                    <span class="fs-1 text-muted d-block">Capaian Fisik</span>
                    <strong class="fs-4 text-dark">${Number(r.achieved_value).toLocaleString('id-ID')}</strong>
                </div>
                <div class="text-end">
                    <span class="fs-1 text-muted d-block">Serapan</span>
                    <strong class="fs-3 text-success">Rp ${Number(r.budget_absorbed || 0).toLocaleString('id-ID')}</strong>
                </div>
            </div>

            <p class="fs-2 text-dark mb-1">${r.achievement_notes || '-'}</p>
            ${r.action_plan ? `<div class="mb-1"><span class="badge bg-info-subtle text-info fs-1"><i class="ti ti-clipboard-list me-1"></i>Rencana: ${r.action_plan.activity_name}${r.action_plan.pic_user ? ' (' + r.action_plan.pic_user.name + ')' : ''}</span></div>` : ''}
            ${r.obstacles ? `<div class="fs-2 text-danger"><strong>Kendala:</strong> ${r.obstacles}</div>` : ''}
            ${evidencesHtml}
            <div class="mt-2 fs-1 text-muted text-end">Oleh: ${r.reporter?.name || '-'}</div>
        </div>`;
    }

    function loadActionPlansForSelect(targetId, selectedPlanId = '') {
        let sel = $('#f_action_plan_id');
        sel.empty().append('<option value="">-- Tidak ditautkan ke rencana kerja tertentu --</option>');
        $.get("{{ route('rektor.ajax.action-plans.index') }}", { program_unit_target_id: targetId }, function(res) {
            (res.data || []).forEach(p => {
                let picLabel = p.pic_user ? ` [Pelaksana: ${p.pic_user.name}]` : '';
                sel.append(new Option(`${p.activity_name}${picLabel}`, p.id, false, String(p.id) === String(selectedPlanId)));
            });
        });
    }

    function loadRealizationKanban(targetId) {
        loadActionPlansForSelect(targetId);
        $('#realization-kanban-board .kanban-cards-container').html('<div class="text-center text-muted py-4 fs-2">Memuat...</div>');

        $.get("{{ route('rektor.ajax.realizations.index') }}", {
            program_unit_target_id: targetId
        }, function(res) {
            $('#realization-kanban-board .kanban-cards-container').empty();
            let items = res.data || [];

            items.forEach(r => {
                let verifKey = r.verification_status_id ? String(r.verification_status_id) : '';
                let col = $(`#realization-kanban-board .kanban-cards-container[data-verif-id="${verifKey}"]`);
                if (col.length === 0) {
                    col = $('#realization-kanban-board .kanban-cards-container[data-verif-id=""]');
                }
                col.append(renderRealizationCardHtml(r));
            });

            updateRealizationKanbanCounters();
        });
    }

    // Inisialisasi SortableJS HANYA JIKA user memiliki role LPM / Super Admin / Permission
    // Hanya aktifkan Drag & Drop jika user benar-benar memiliki hak akses verifikasi LPM
    if (CAN_VERIFY_LPM) {
        document.querySelectorAll('#realization-kanban-board .kanban-cards-container').forEach(colEl => {
            new Sortable(colEl, {
                group: 'realization-verif-kanban',
                animation: 180,
                ghostClass: 'kanban-ghost',
                onMove: function() {
                    return CAN_VERIFY_LPM;
                },
                onEnd: function(evt) {
                    let realizationId = evt.item.getAttribute('data-id');
                    let newVerifId = evt.to.getAttribute('data-verif-id');
                    let oldVerifId = evt.from.getAttribute('data-verif-id');

                    updateRealizationKanbanCounters();

                    if (newVerifId === oldVerifId) return;

                    let url = "{{ route('rektor.ajax.realizations.verify', ':id') }}".replace(':id', realizationId);
                    $.post(url, { verification_status_id: newVerifId || null })
                        .done(res => {
                            Toast.fire({ icon: 'success', title: res.message });
                            loadDelegatedProgramCards();
                        })
                        .fail(xhr => {
                            Swal.fire('Akses Ditolak', xhr.responseJSON?.message || 'Gagal memindahkan status.', 'error');
                            loadRealizationKanban($('#active_target_id').val());
                        });
                }
            });
        });
    }

    // Klik Card Program Kerja -> Buka Modal Kerja Kanban Realisasi
    $(document).on('click', '.btn-open-modal-kerja', function() {
        let data = JSON.parse(decodeURIComponent($(this).data('json')));

        $('#active_target_id').val(data.id);
        $('#form_target_id').val(data.id);
        $('#mk-prog-code').text(data.rector_program?.code || '-');
        $('#mk-unit-name').text(data.unit_kerja?.nama_unit || '-');
        $('#mk-prog-title').text(data.rector_program?.title || '-');
        $('#mk-target-summary').text(`Target Tahunan: ${Number(data.target_annual).toLocaleString('id-ID')} ${data.measurement_unit?.name || ''}`);

        $('#collapse-form-realization').collapse('hide');
        loadRealizationKanban(data.id);
        $('#modal-kerja-kanban').modal('show');
    });

    // Buka Form Tambah Realisasi Baru di Modal Kerja
    $('#btn-toggle-form-realization').click(function() {
        $('#form-modal-realization')[0].reset();
        $('#edit_realization_id').val('');
        $('#form_target_id').val($('#active_target_id').val());
        $('#form-realization-title').html('<i class="ti ti-file-plus me-1"></i>Tambah Laporan Realisasi Baru');
        $('#existing-evidences-wrapper').addClass('d-none');
        $('#existing-evidences-list').empty();
        $('#modal-evidences-container').empty();
        addEvidenceInputRow();
        $('#collapse-form-realization').collapse('show');
    });

    $('#btn-cancel-form-realization').click(() => $('#collapse-form-realization').collapse('hide'));

    // Klik Edit pada Kartu Realisasi di dalam Kanban
    $(document).on('click', '.btn-edit-realization', function(e) {
        e.stopPropagation();
        let r = JSON.parse(decodeURIComponent($(this).data('json')));

        $('#edit_realization_id').val(r.id);
        $('#form_target_id').val(r.program_unit_target_id);
        $('#form-realization-title').html(`<i class="ti ti-edit me-1"></i>Edit Laporan Realisasi (Bulan ${r.period_month} - Q${r.period_quarter})`);

        $('#f_period_month').val(r.period_month);
        $('#f_period_quarter').val(r.period_quarter);
        $('#f_achieved_value').val(r.achieved_value);
        $('#f_budget_absorbed').val(r.budget_absorbed);
        $('#f_achievement_notes').val(r.achievement_notes);
        $('#f_obstacles').val(r.obstacles || '');
        $('#f_follow_up_plan').val(r.follow_up_plan || '');

        // Tampilkan dokumen bukti yang sudah terunggah dengan tombol hapus satuan
        $('#modal-evidences-container').empty();
        if (r.evidences && r.evidences.length > 0) {
            $('#existing-evidences-wrapper').removeClass('d-none');
            let evBadges = r.evidences.map(ev => {
                let href = ev.file_path ? `/storage/${ev.file_path}` : (ev.external_url || '#');
                return `
                <div class="badge bg-white text-dark border p-2 d-flex align-items-center gap-2" id="ev-badge-${ev.id}">
                    <a href="${href}" target="_blank" class="text-primary text-decoration-underline">${ev.document_title}</a>
                    <button type="button" class="btn btn-xs btn-light-danger text-danger py-0 px-1 btn-del-existing-ev" data-id="${ev.id}" title="Hapus Bukti">
                        <i class="ti ti-x"></i>
                    </button>
                </div>`;
            }).join('');
            $('#existing-evidences-list').html(evBadges);
        } else {
            $('#existing-evidences-wrapper').addClass('d-none');
        }

        $('#collapse-form-realization').collapse('show');
    });

    // Hapus Bukti Eksisting saat Edit
    $(document).on('click', '.btn-del-existing-ev', function() {
        let evId = $(this).data('id');
        let targetId = $('#active_target_id').val();
        Swal.fire({
            title: 'Hapus Dokumen Bukti?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus'
        }).then(res => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "{{ route('rektor.ajax.evidences.destroy', ':id') }}".replace(':id', evId),
                    type: 'DELETE',
                    success: r => {
                        $(`#ev-badge-${evId}`).remove();
                        Toast.fire({ icon: 'success', title: r.message });
                        loadRealizationKanban(targetId);
                    }
                });
            }
        });
    });

    // Submit Simpan (Tambah / Edit) Realisasi di Modal Kerja
    $('#form-modal-realization').submit(function(e) {
        e.preventDefault();
        let editId = $('#edit_realization_id').val();
        let targetId = $('#active_target_id').val();
        let formData = new FormData(this);

        let url = editId
            ? "{{ route('rektor.ajax.realizations.update', ':id') }}".replace(':id', editId)
            : "{{ route('rektor.ajax.realizations.store') }}";

        if (editId) {
            formData.append('_method', 'PUT');
        }

        let btn = $('#btn-save-modal-realization');
        btn.prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: res => {
                $('#collapse-form-realization').collapse('hide');
                Toast.fire({ icon: 'success', title: res.message });
                loadRealizationKanban(targetId);
                loadDelegatedProgramCards();
            },
            error: xhr => {
                let msg = xhr.responseJSON?.message || 'Gagal menyimpan laporan realisasi.';
                if (xhr.responseJSON?.errors) {
                    msg = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                }
                Swal.fire({ title: 'Gagal', html: msg, icon: 'error' });
            },
            complete: () => btn.prop('disabled', false).html('<i class="ti ti-device-floppy me-1"></i> Simpan Laporan Realisasi')
        });
    });

    // Hapus Kartu Realisasi
    $(document).on('click', '.btn-delete-realization', function(e) {
        e.stopPropagation();
        let id = $(this).data('id');
        let targetId = $('#active_target_id').val();
        Swal.fire({
            title: 'Hapus Laporan Realisasi?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
        }).then(res => {
            if (res.isConfirmed) {
                $.ajax({
                    url: "{{ route('rektor.ajax.realizations.destroy', ':id') }}".replace(':id', id),
                    type: 'DELETE',
                    success: r => {
                        Toast.fire({ icon: 'success', title: r.message });
                        loadRealizationKanban(targetId);
                        loadDelegatedProgramCards();
                    }
                });
            }
        });
    });
});
</script>
@endpush