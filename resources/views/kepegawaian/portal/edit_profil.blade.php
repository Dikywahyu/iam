@extends('layouts.app')

@section('title', 'Edit Profil Mandiri')

@push('styles')
<style>
    .custom-modern-tabs .nav-link {
        color: #64748b;
        transition: all 0.25s ease-in-out;
        border: none;
    }
    .custom-modern-tabs .nav-link:hover {
        color: var(--bs-primary);
        background-color: rgba(var(--bs-primary-rgb), 0.05);
    }
    .custom-modern-tabs .nav-link.active {
        background-color: var(--bs-primary) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(var(--bs-primary-rgb), 0.3);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <h4 class="fw-semibold mb-8">Pengaturan Profil & Data Pribadi</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-muted text-decoration-none" href="{{ route('portal.slip.index') }}">Portal Gaji</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Profil</li>
                </ol>
            </nav>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- TAB NAVIGASI MODERN -->
    <div class="d-flex justify-content-end mb-4">
        <div class="nav nav-pills custom-modern-tabs p-1 bg-white rounded-pill shadow-sm gap-1" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active d-flex align-items-center gap-2 px-4 py-2 rounded-pill fw-semibold" id="pills-biodata-tab" data-bs-toggle="pill" data-bs-target="#pills-biodata" type="button" role="tab">
                    <i class="ti ti-user fs-4"></i> <span>Biodata Diri</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link d-flex align-items-center gap-2 px-4 py-2 rounded-pill fw-semibold text-dark" id="pills-keluarga-tab" data-bs-toggle="pill" data-bs-target="#pills-keluarga" type="button" role="tab">
                    <i class="ti ti-users fs-4"></i> <span>Keluarga</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link d-flex align-items-center gap-2 px-4 py-2 rounded-pill fw-semibold text-dark" id="pills-pendidikan-tab" data-bs-toggle="pill" data-bs-target="#pills-pendidikan" type="button" role="tab">
                    <i class="ti ti-school fs-4"></i> <span>Pendidikan</span>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link d-flex align-items-center gap-2 px-4 py-2 rounded-pill fw-semibold text-dark" id="pills-jf-tab" data-bs-toggle="pill" data-bs-target="#pills-jf" type="button" role="tab">
                    <i class="ti ti-award fs-4"></i> <span>Jabatan Fungsional</span>
                </button>
            </li>
        </div>
    </div>

    <div class="tab-content" id="pills-tabContent">
        
        <!-- TAB 1: BIODATA DIRI -->
        <div class="tab-pane fade show active" id="pills-biodata" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-semibold mb-3">Informasi Biodata Pribadi</h5>
                    <form action="{{ route('portal.slip.profil.update') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Depan</label>
                                <input type="text" class="form-control" name="first_name" value="{{ $karyawan->first_name }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Nama Belakang</label>
                                <input type="text" class="form-control" name="last_name" value="{{ $karyawan->last_name }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Jenis Kelamin</label>
                                <select class="form-select" name="gender">
                                    <option value="L" {{ $karyawan->gender == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ $karyawan->gender == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Tempat Lahir</label>
                                <input type="text" class="form-control" name="tempat_lahir" value="{{ $karyawan->tempat_lahir }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label fw-semibold">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tanggal_lahir" value="{{ $karyawan->tanggal_lahir }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">NIDN (Nomor Induk Dosen Nasional)</label>
                                <input type="text" class="form-control" name="nidn" value="{{ $karyawan->nidn }}" placeholder="Masukkan NIDN jika ada" maxlength="20">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">NUPTK</label>
                                <input type="text" class="form-control" name="nuptk" value="{{ $karyawan->nuptk }}" placeholder="Masukkan NUPTK jika ada" maxlength="20">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">No. Telepon / WhatsApp</label>
                                <input type="text" class="form-control" name="phone" value="{{ $karyawan->phone }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Email Pribadi</label>
                                <input type="email" class="form-control" name="email" value="{{ $karyawan->email }}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Alamat Domisili</label>
                            <textarea class="form-control" name="alamat" rows="3">{{ $karyawan->alamat }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan Biodata</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TAB 2: KELUARGA -->
        <div class="tab-pane fade" id="pills-keluarga" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-semibold mb-3">Daftar Anggota Keluarga</h5>

                    <div class="table-responsive mb-4" id="tabel-keluarga-container">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Hubungan</th>
                                    <th>Pekerjaan</th>
                                    <th>No. Telepon</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($karyawan->keluargas as $keluarga)
                                    <tr>
                                        <td>{{ $keluarga->nama }}</td>
                                        <td><span class="badge bg-info-subtle text-info text-uppercase">{{ $keluarga->hubungan }}</span></td>
                                        <td>{{ $keluarga->pekerjaan ?? '-' }}</td>
                                        <td>{{ $keluarga->telepon ?? '-' }}</td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-warning text-white btn-edit-keluarga" 
                                                data-id="{{ $keluarga->id }}" data-nama="{{ $keluarga->nama }}" data-hubungan="{{ $keluarga->hubungan }}" data-pekerjaan="{{ $keluarga->pekerjaan }}" data-telepon="{{ $keluarga->telepon }}">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger btn-delete-keluarga" data-id="{{ $keluarga->id }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted fst-italic">Belum ada data keluarga tercatat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <hr>
                    <h6 class="fw-semibold mb-3">Tambah Anggota Keluarga Baru</h6>
                    <form id="form-tambah-keluarga" action="{{ route('portal.slip.keluarga.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Nama Anggota Keluarga</label>
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Hubungan</label>
                                <select class="form-select" name="hubungan" required>
                                    <option value="suami">Suami</option>
                                    <option value="istri">Istri</option>
                                    <option value="anak">Anak</option>
                                    <option value="ayah">Ayah</option>
                                    <option value="ibu">Ibu</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Pekerjaan</label>
                                <input type="text" class="form-control" name="pekerjaan">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">No Telepon</label>
                                <input type="text" class="form-control" name="telepon">
                            </div>
                        </div>
                        <button type="submit" id="btn-simpan-keluarga" class="btn btn-success">Tambah Keluarga</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TAB 3: PENDIDIKAN -->
        <div class="tab-pane fade" id="pills-pendidikan" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-semibold mb-3">Riwayat Pendidikan</h5>
                    
                    <div class="table-responsive mb-4" id="tabel-pendidikan-container">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Jenjang</th>
                                    <th>Nama Institusi / Sekolah</th>
                                    <th>Jurusan</th>
                                    <th>Tahun Lulus</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($karyawan->pendidikans as $pendidikan)
                                    <tr>
                                        <td><span class="badge bg-success-subtle text-success fw-bold">{{ $pendidikan->jenjang }}</span></td>
                                        <td>{{ $pendidikan->nama_institusi }}</td>
                                        <td>{{ $pendidikan->jurusan ?? '-' }}</td>
                                        <td>{{ $pendidikan->tahun_lulus ?? '-' }}</td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-warning text-white btn-edit-pendidikan" 
                                                data-id="{{ $pendidikan->id }}" data-jenjang="{{ $pendidikan->jenjang }}" data-institusi="{{ $pendidikan->nama_institusi }}" data-jurusan="{{ $pendidikan->jurusan }}" data-tahun="{{ $pendidikan->tahun_lulus }}">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger btn-delete-pendidikan" data-id="{{ $pendidikan->id }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted fst-italic">Belum ada riwayat pendidikan tercatat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <hr>
                    <h6 class="fw-semibold mb-3">Tambah Riwayat Pendidikan Baru</h6>
                    <form id="form-tambah-pendidikan" action="{{ route('portal.slip.pendidikan.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-2 mb-3">
                                <label class="form-label">Jenjang</label>
                                <select class="form-select" name="jenjang" required>
                                    <option value="SD">SD</option>
                                    <option value="SMP">SMP</option>
                                    <option value="SMA">SMA</option>
                                    <option value="D3">D3</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Nama Institusi / Kampus</label>
                                <input type="text" class="form-control" name="nama_institusi" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Jurusan / Program Studi</label>
                                <input type="text" class="form-control" name="jurusan">
                            </div>
                            <div class="col-md-2 mb-3">
                                <label class="form-label">Tahun Lulus</label>
                                <input type="number" class="form-control" name="tahun_lulus" placeholder="2020">
                            </div>
                        </div>
                        <button type="submit" id="btn-simpan-pendidikan" class="btn btn-success">Tambah Pendidikan</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TAB 4: JABATAN FUNGSIONAL -->
        <div class="tab-pane fade" id="pills-jf" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-semibold mb-3">Riwayat Jabatan Fungsional</h5>

                    <div class="table-responsive mb-4" id="tabel-jf-container">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Jabatan Fungsional</th>
                                    <th>Nomor SK</th>
                                    <th>TMT Jabatan</th>
                                    <th>Status</th>
                                    <th width="15%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($karyawan->riwayatJabatanFungsional as $riwayat)
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ $riwayat->jabatanFungsional->nama ?? '-' }}</span>
                                            <small class="d-block text-muted">({{ $riwayat->jabatanFungsional->kode ?? '-' }})</small>
                                        </td>
                                        <td>{{ $riwayat->nomor_sk ?? '-' }}</td>
                                        <td>{{ $riwayat->tmt_jabatan ? date('d-m-Y', strtotime($riwayat->tmt_jabatan)) : '-' }}</td>
                                        <td>
                                            @if($riwayat->is_aktif)
                                                <span class="badge bg-success-subtle text-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary">Non-Aktif</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-warning text-white btn-edit-jf" 
                                                data-id="{{ $riwayat->id }}"
                                                data-jf_id="{{ $riwayat->jabatan_fungsional_id }}"
                                                data-nomor_sk="{{ $riwayat->nomor_sk }}"
                                                data-tmt="{{ $riwayat->tmt_jabatan }}"
                                                data-aktif="{{ $riwayat->is_aktif }}">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger btn-delete-jf" data-id="{{ $riwayat->id }}">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted fst-italic">Belum ada riwayat jabatan fungsional tercatat.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <hr>
                    <h6 class="fw-semibold mb-3">Tambah Riwayat Jabatan Fungsional Baru</h6>
                    <form id="form-tambah-jf" action="{{ route('portal.slip.jabatan_fungsional.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pilih Jabatan Fungsional</label>
                                <select class="form-select" name="jabatan_fungsional_id" required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    @foreach($listMasterJF as $master)
                                        <option value="{{ $master->id }}">{{ $master->nama }} ({{ $master->kode }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor SK</label>
                                <input type="text" class="form-control" name="nomor_sk" placeholder="Contoh: SK/123/III/2026">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Terhitung Mulai Tanggal (TMT)</label>
                                <input type="date" class="form-control" name="tmt_jabatan">
                            </div>
                            <div class="col-md-6 mb-3 d-flex align-items-center">
                                <div class="form-check form-switch mt-4">
                                    <input class="form-check-input" type="checkbox" name="is_aktif" value="1" id="is_aktif_check" checked>
                                    <label class="form-check-label fw-semibold" for="is_aktif_check">Jadikan Jabatan Aktif Saat Ini</label>
                                </div>
                            </div>
                        </div>
                        <button type="submit" id="btn-simpan-jf" class="btn btn-success">Tambah Riwayat Jabatan</button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- MODAL EDIT KELUARGA -->
<div class="modal fade" id="modal-edit-keluarga" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-edit-keluarga">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold">Edit Data Keluarga</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label">Nama Anggota Keluarga</label>
                        <input type="text" class="form-control" name="nama" id="edit_keluarga_nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hubungan</label>
                        <select class="form-select" name="hubungan" id="edit_keluarga_hubungan" required>
                            <option value="suami">Suami</option>
                            <option value="istri">Istri</option>
                            <option value="anak">Anak</option>
                            <option value="ayah">Ayah</option>
                            <option value="ibu">Ibu</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pekerjaan</label>
                        <input type="text" class="form-control" name="pekerjaan" id="edit_keluarga_pekerjaan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No Telepon</label>
                        <input type="text" class="form-control" name="telepon" id="edit_keluarga_telepon">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-update-keluarga" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT PENDIDIKAN -->
<div class="modal fade" id="modal-edit-pendidikan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-edit-pendidikan">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold">Edit Riwayat Pendidikan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label">Jenjang</label>
                        <select class="form-select" name="jenjang" id="edit_pendidikan_jenjang" required>
                            <option value="SD">SD</option>
                            <option value="SMP">SMP</option>
                            <option value="SMA">SMA</option>
                            <option value="D3">D3</option>
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Institusi / Kampus</label>
                        <input type="text" class="form-control" name="nama_institusi" id="edit_pendidikan_institusi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan / Program Studi</label>
                        <input type="text" class="form-control" name="jurusan" id="edit_pendidikan_jurusan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tahun Lulus</label>
                        <input type="number" class="form-control" name="tahun_lulus" id="edit_pendidikan_tahun">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-update-pendidikan" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT JABATAN FUNGSIONAL -->
<div class="modal fade" id="modal-edit-jf" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="form-edit-jf">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-semibold">Edit Riwayat Jabatan Fungsional</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label">Pilih Jabatan Fungsional</label>
                        <select class="form-select" name="jabatan_fungsional_id" id="edit_jabatan_fungsional_id" required>
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach($listMasterJF as $master)
                                <option value="{{ $master->id }}">{{ $master->nama }} ({{ $master->kode }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor SK</label>
                        <input type="text" class="form-control" name="nomor_sk" id="edit_nomor_sk">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Terhitung Mulai Tanggal (TMT)</label>
                        <input type="date" class="form-control" name="tmt_jabatan" id="edit_tmt_jabatan">
                    </div>
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_aktif" value="1" id="edit_is_aktif">
                        <label class="form-check-label fw-semibold" for="edit_is_aktif">Jadikan Jabatan Aktif Saat Ini</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btn-update-jf" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        // ================= KELUARGA AJAX =================
        $('#form-tambah-keluarga').submit(function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: form.attr('action'), type: "POST", data: form.serialize(),
                success: function(res) {
                    form[0].reset();
                    Toast.fire({ icon: 'success', title: res.message });
                    $('#tabel-keluarga-container').load(location.href + ' #tabel-keluarga-container > *');
                }
            });
        });

        $(document).on('click', '.btn-edit-keluarga', function() {
            let id = $(this).data('id');
            $('#form-edit-keluarga').attr('action', '/portal-gaji/keluarga/update/' + id);
            $('#edit_keluarga_nama').val($(this).data('nama'));
            $('#edit_keluarga_hubungan').val($(this).data('hubungan'));
            $('#edit_keluarga_pekerjaan').val($(this).data('pekerjaan'));
            $('#edit_keluarga_telepon').val($(this).data('telepon'));
            $('#modal-edit-keluarga').modal('show');
        });

        $('#form-edit-keluarga').submit(function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: form.attr('action'), type: "POST", data: form.serialize(),
                success: function(res) {
                    $('#modal-edit-keluarga').modal('hide');
                    Toast.fire({ icon: 'success', title: res.message });
                    $('#tabel-keluarga-container').load(location.href + ' #tabel-keluarga-container > *');
                }
            });
        });

        $(document).on('click', '.btn-delete-keluarga', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Hapus Keluarga?', text: "Data akan dihapus permanen!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/portal-gaji/keluarga/delete/' + id, type: "DELETE", data: { "_token": "{{ csrf_token() }}" },
                        success: function(res) {
                            Toast.fire({ icon: 'success', title: res.message });
                            $('#tabel-keluarga-container').load(location.href + ' #tabel-keluarga-container > *');
                        }
                    });
                }
            });
        });

        // ================= PENDIDIKAN AJAX =================
        $('#form-tambah-pendidikan').submit(function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: form.attr('action'), type: "POST", data: form.serialize(),
                success: function(res) {
                    form[0].reset();
                    Toast.fire({ icon: 'success', title: res.message });
                    $('#tabel-pendidikan-container').load(location.href + ' #tabel-pendidikan-container > *');
                }
            });
        });

        $(document).on('click', '.btn-edit-pendidikan', function() {
            let id = $(this).data('id');
            $('#form-edit-pendidikan').attr('action', '/portal-gaji/pendidikan/update/' + id);
            $('#edit_pendidikan_jenjang').val($(this).data('jenjang'));
            $('#edit_pendidikan_institusi').val($(this).data('institusi'));
            $('#edit_pendidikan_jurusan').val($(this).data('jurusan'));
            $('#edit_pendidikan_tahun').val($(this).data('tahun'));
            $('#modal-edit-pendidikan').modal('show');
        });

        $('#form-edit-pendidikan').submit(function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: form.attr('action'), type: "POST", data: form.serialize(),
                success: function(res) {
                    $('#modal-edit-pendidikan').modal('hide');
                    Toast.fire({ icon: 'success', title: res.message });
                    $('#tabel-pendidikan-container').load(location.href + ' #tabel-pendidikan-container > *');
                }
            });
        });

        $(document).on('click', '.btn-delete-pendidikan', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Hapus Pendidikan?', text: "Data akan dihapus permanen!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/portal-gaji/pendidikan/delete/' + id, type: "DELETE", data: { "_token": "{{ csrf_token() }}" },
                        success: function(res) {
                            Toast.fire({ icon: 'success', title: res.message });
                            $('#tabel-pendidikan-container').load(location.href + ' #tabel-pendidikan-container > *');
                        }
                    });
                }
            });
        });

        // ================= JABATAN FUNGSIONAL AJAX =================
        $('#form-tambah-jf').submit(function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: form.attr('action'), type: "POST", data: form.serialize(),
                success: function(res) {
                    form[0].reset();
                    Toast.fire({ icon: 'success', title: res.message });
                    $('#tabel-jf-container').load(location.href + ' #tabel-jf-container > *');
                }
            });
        });

        $(document).on('click', '.btn-edit-jf', function() {
            let id = $(this).data('id');
            $('#form-edit-jf').attr('action', '/portal-gaji/jabatan-fungsional/update/' + id);
            $('#edit_jabatan_fungsional_id').val($(this).data('jf_id'));
            $('#edit_nomor_sk').val($(this).data('nomor_sk'));
            $('#edit_tmt_jabatan').val($(this).data('tmt'));
            $('#edit_is_aktif').prop('checked', $(this).data('aktif') == 1);
            $('#modal-edit-jf').modal('show');
        });

        $('#form-edit-jf').submit(function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: form.attr('action'), type: "POST", data: form.serialize(),
                success: function(res) {
                    $('#modal-edit-jf').modal('hide');
                    Toast.fire({ icon: 'success', title: res.message });
                    $('#tabel-jf-container').load(location.href + ' #tabel-jf-container > *');
                }
            });
        });

        $(document).on('click', '.btn-delete-jf', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Hapus Riwayat Jabatan?', text: "Data akan dihapus permanen!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/portal-gaji/jabatan-fungsional/delete/' + id, type: "DELETE", data: { "_token": "{{ csrf_token() }}" },
                        success: function(res) {
                            Toast.fire({ icon: 'success', title: res.message });
                            $('#tabel-jf-container').load(location.href + ' #tabel-jf-container > *');
                        }
                    });
                }
            });
        });
    });
</script>
@endpush