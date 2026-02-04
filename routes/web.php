<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    ProfileController,
    RoleWebController,
    FeederController,
    UserController,
    NotificationController,
    PermissionController
};

use App\Http\Controllers\Liputan\{
    BeritaController,
};

use App\Http\Controllers\Gaji\{
    DepartmentController,
    PositionController,
    EmployeeController,
    SalaryComponentController,
    EmployeeSalaryDetailController,
    PayrollPeriodController,
    PayrollHistoryController,
    PayrollComponentHistoryController,
    EmployeeBankDetailController,
    EmployeeTaxDetailController,
    PayrollInputController,
};

use App\Http\Controllers\Sarpras\{
    JenisBarangController,
    AsetIndividualController,
    RuanganController,
    PengadaanController,
    PemusnahanController,
    PeminjamanController,
    PeminjamanRuanganController,
    StokHabisPakaiController,
    PerbaikanController
};

use App\Http\Controllers\Feeder\{
    ProfilPTController,
    DosenController,
    MahasiswaController,
    KurikumumController,
    ReferensiController,
    FakultasController,
    ProdiController
};


use App\Http\Controllers\Feeder\Kelas\{
    KelasKuliahController,
    KomponenEvaluasiKelasController,
    ListPerkuliahanMahasiswaController,
    PesertaKelaskuliahController,
};

use App\Http\Controllers\Feeder\Mahasiswa\{
    KRSMahasiswaController,
    ListAktivitasMahasiswaController,
    ListAnggotaAktivitasMahasiswaController,
    ListBimbingMahasiswaController,
    ListMahasiswaLulusDOController,
    ListPrestasiMahasiswaController,
    ListUjiMahasiswaController,
    RiwayatPendidikanMahasiswaController,
    TranskripMahasiswaController,
};

use App\Http\Controllers\Feeder\MataKuliah\{
    ListKurikulumController,
    ListMataKuliahController,
    MatkulKurikulumController,
};

use App\Http\Controllers\Feeder\Periode\{
    PeriodePerkuliahanController,
};

use App\Http\Controllers\Feeder\Referensi\{
    JenisAktivitasMahasiswaController,
};

use App\Http\Controllers\Feeder\Nilai\{
    DetailNilaiPerkuliahanKelasController,
    ListNilaiPerkuliahanKelasController,
    ListSkalaNilaiProdiController,
    RiwayatNilaiMahasiswaController,
    RiwayatNilaiMahasiswaKomponenEvaluasiController,
};

use App\Http\Controllers\Surat\{
    JenisSuratController,
    PengajuanSuratController,
};


Route::middleware(['auth'])->prefix('layanan-surat')->group(function () {

    // ======================================================================
    // 1. MASTER JENIS SURAT (CRUD Lengkap)
    // ======================================================================
    Route::middleware(['can:surat.manage-jenis'])->group(function () {

        Route::get('/jenis-surat/view', fn() => view('surat.jenis-surat.index', ['title' => 'Jenis Surat ']))->name('surat.jenis.view');

        Route::resource('jenis-surat', JenisSuratController::class)->names([
            'index'   => 'surat.jenis.index',
            'create'  => 'surat.jenis.create',
            'store'   => 'surat.jenis.store',
            'edit'    => 'surat.jenis.edit',
            'update'  => 'surat.jenis.update',
            'destroy' => 'surat.jenis.destroy',
        ]);
        // Toggle Aktif/Nonaktif Jenis Surat
        Route::patch('jenis-surat/{hashid}/toggle', [JenisSuratController::class, 'toggleActive'])
            ->name('surat.jenis.toggle');
    });

    // ======================================================================
    // 2. TRANSAKSI PENGAJUAN SURAT
    // ======================================================================

    Route::get('/pengajuan/view', fn() => view('surat.pengajuan-surat.index', ['title' => 'Pengajuan Surat ']))->name('surat.pengajuan.view');

    // Semua yang login bisa akses index & show (filter data milik sendiri di Controller)
    Route::resource('pengajuan', PengajuanSuratController::class)->only(['index', 'show']);

    // Khusus Mahasiswa (Akses mengajukan)
    Route::middleware(['can:surat.ajukan'])->group(function () {
        Route::get('pengajuan/buat/{hashid_jenis}', [PengajuanSuratController::class, 'create'])
            ->name('surat.pengajuan.create');
        Route::post('pengajuan/simpan', [PengajuanSuratController::class, 'store'])
            ->name('surat.pengajuan.store');
    });

    // Khusus Admin/Staff (Verifikasi & Penomoran)
    Route::middleware(['can:surat.verifikasi'])->group(function () {
        // Form untuk proses verifikasi (input nomor surat/catatan)
        Route::get('pengajuan/{hashid}/verifikasi', [PengajuanSuratController::class, 'edit'])
            ->name('surat.pengajuan.edit');

        // Update status ke 'diproses'
        Route::patch('pengajuan/{hashid}/proses', [PengajuanSuratController::class, 'proses'])
            ->name('surat.pengajuan.proses');

        // Finalisasi: Setujui & Generate Nomor
        Route::patch('pengajuan/{hashid}/setujui', [PengajuanSuratController::class, 'setujui'])
            ->name('surat.pengajuan.setujui');

        // Tolak Pengajuan
        Route::patch('pengajuan/{hashid}/tolak', [PengajuanSuratController::class, 'tolak'])
            ->name('surat.pengajuan.tolak');
    });

    // Download PDF (Bisa diakses mahasiswa jika sudah 'disetujui')
    Route::get('pengajuan/{hashid}/download', [PengajuanSuratController::class, 'download'])
        ->name('surat.pengajuan.download');
});


// Route::get('/', fn() => view('web.view.app', [
//     'title' => 'Home',
//     'WebMenu' => \App\Models\Web\WebMenu::whereNull('parent_id')->with('children')->orderBy('order')->get(),
//     'WebSlider' => \App\Models\Web\WebSlider::where('is_active', true)->orderBy('order')->get(),
//     'WebEmployee' => \App\Models\Web\WebEmployee::orderBy('position')->get(),
//     'WebRubric' => \App\Models\Web\WebRubric::orderBy('name')->get(),
//     'WebPost' => \App\Models\Web\WebPost::with(['user'])->latest()->limit(3)->get(),
//     'WebPage' => \App\Models\Web\WebPage::with(['user'])->latest()->get(),
//     'WebPeriode' => \App\Models\Web\WebPeriode::with('rubric', 'user')
//         ->whereDate('start_date', '<=', now())
//         ->whereDate('end_date', '>=', now())
//         ->orderBy('start_date', 'asc')
//         ->get()
// ]))->name('home');

// Route::get('/post/{slug}', [WebPostController::class, 'show'])->name('post.detail');

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');

    // 📌 🔐 Login & Google OAuth
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('login.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

    // 📌 Lupa Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    // 📌 Reset Password
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});


Route::middleware(['auth'])->group(function () {
    Route::group(['prefix' => 'campus', 'as' => 'campus.'], function () {


        Route::get('/data-krs/get', [KRSMahasiswaController::class, 'krsmahasiswa'])->name('getkrsmahasiswa');
        Route::resource('data-krs', KRSMahasiswaController::class);

        Route::get('/ativitas-mahasiswa/get', [ListAktivitasMahasiswaController::class, 'listaktivitasmahasiswa'])->name('getlistaktivitasmahasiswa');
        Route::resource('ativitas-mahasiswa', ListAktivitasMahasiswaController::class);

        Route::get('/anggota-ativitas-mahasiswa/get', [ListAnggotaAktivitasMahasiswaController::class, 'listanggotaaktivitasmahasiswa'])->name('getlistanggotaaktivitasmahasiswa');
        Route::resource('anggota-ativitas-mahasiswa', ListAnggotaAktivitasMahasiswaController::class);

        Route::get('/bimbing-mahasiswa/get', [ListBimbingMahasiswaController::class, 'listbimbingmahasiswa'])->name('getlistbimbingmahasiswa');
        Route::resource('bimbing-mahasiswa', ListBimbingMahasiswaController::class);

        Route::get('/mahasiswa-lulus-do/get', [ListMahasiswaLulusDOController::class, 'listmahasiswalulusdo'])->name('getlistmahasiswalulusdo');
        Route::resource('mahasiswa-lulus-do', ListMahasiswaLulusDOController::class);

        Route::get('/prestasi-mahasiswa/get', [ListPrestasiMahasiswaController::class, 'prestasimahasiswa'])->name('getprestasimahasiswa');
        Route::resource('prestasi-mahasiswa', ListPrestasiMahasiswaController::class);

        Route::get('/uji-mahasiswa/get', [ListUjiMahasiswaController::class, 'listujimahasiswa'])->name('getlistujimahasiswa');
        Route::resource('uji-mahasiswa', ListUjiMahasiswaController::class);

        Route::get('/riwayat-pendidikan-mahasiswa/get', [RiwayatPendidikanMahasiswaController::class, 'riwayatpendidikanmahasiswa'])->name('getriwayatpendidikanmahasiswa');
        Route::resource('riwayat-pendidikan-mahasiswa', RiwayatPendidikanMahasiswaController::class);

        Route::get('/transkrip-mahasiswa/get', [TranskripMahasiswaController::class, 'transkripmahasiswa'])->name('gettranskripmahasiswa');
        Route::resource('transkrip-mahasiswa', TranskripMahasiswaController::class);



        Route::get('/kelasKuliah/get', [KelasKuliahController::class, 'kelaskuliah'])->name('getkelaskuliah');
        Route::resource('kelasKuliah', KelasKuliahController::class);

        Route::get('/komponen-evaluasiK-kelas/get', [KomponenEvaluasiKelasController::class, 'komponenevaluasikelas'])->name('getkomponenevaluasikelas');
        Route::resource('komponen-evaluasiK-kelas', KomponenEvaluasiKelasController::class);

        Route::get('/list-perkuliahan-mahasiswa/get', [ListPerkuliahanMahasiswaController::class, 'listperkuliahanmahasiswa'])->name('getlistperkuliahanmahasiswa');
        Route::resource('list-perkuliahan-mahasiswa', ListPerkuliahanMahasiswaController::class);

        Route::get('/peserta-kelas-kuliah/get', [PesertaKelaskuliahController::class, 'peserkelaskuliah'])->name('getpeserkelaskuliah');
        Route::resource('peserta-kelas-kuliah', PesertaKelaskuliahController::class);


        Route::get('/list-kurikulum/get', [ListKurikulumController::class, 'listkurikulum'])->name('getlistkurikulum');
        Route::resource('list-kurikulum', ListKurikulumController::class);

        Route::get('/list-mataKuliah/get', [ListMataKuliahController::class, 'listmataKuliah'])->name('getlistmataKuliah');
        Route::resource('list-mataKuliah', ListMataKuliahController::class);

        Route::get('/matkul-kurikulum/get', [MatkulKurikulumController::class, 'matkulkurikulum'])->name('getmatkulkurikulum');
        Route::resource('matkul-kurikulum', MatkulKurikulumController::class);

        Route::get('/periode-perkuliahan/get', [PeriodePerkuliahanController::class, 'periodeperkuliahan'])->name('getperiodeperkuliahan');
        Route::resource('periode-perkuliahan', PeriodePerkuliahanController::class);

        Route::get('/jenis-aktivitas-mahasiswa/get', [JenisAktivitasMahasiswaController::class, 'jenisaktivitasmahasiswa'])->name('getjenisaktivitasmahasiswa');
        Route::resource('jenis-aktivitas-mahasiswa', JenisAktivitasMahasiswaController::class);
    });
});

Route::middleware(['auth'])->group(function () {

    Route::name('notification.')->group(function () {
        Route::post('/notification/{id}/read', [NotificationController::class, 'markAsRead'])->name('markAsRead');
        Route::post('/all/read', [NotificationController::class, 'markAllAsRead'])->name('markAllAsRead');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    Route::get('/profiles', [ProfileController::class, 'index'])->name('profiles.index');
    Route::post('/profiles', [ProfileController::class, 'store'])->name('profiles.store');

    Route::get('/dashboard', function () {
        return view('dashboard', [
            'title' => 'Dashboard '
        ]);
    })->name('dashboard');
});

Route::middleware(['auth', 'role:Super Admin|HR Staff'])->group(function () {
    // user manage
    Route::get('/users/json', [UserController::class, 'getAll'])->name('users.json');
    Route::get('/users/{id}/roles', [UserController::class, 'getRoles']);
    Route::post('/users/{id}/roles', [UserController::class, 'updateRoles']);
    Route::post('/account/update', [UserController::class, 'updateAccount'])->name('account.update');
    Route::post('/account/credentials', [UserController::class, 'updateCredential'])->name('account.credential.update');
    Route::get('/users/{id}/decrypt-password', [UserController::class, 'decryptPassword'])->name('users.decrypt-password');

    // user permision
    Route::get('/permissions', [PermissionController::class, 'getAll'])->name('permissions.index');
    Route::get('/permissions/{id}', [PermissionController::class, 'show']);
    Route::post('/permissions', [PermissionController::class, 'store']);
    Route::put('/permissions/{id}', [PermissionController::class, 'update']);

    // role
    Route::get('/role', [RoleWebController::class, 'getAll'])->name('role.index');
    Route::get('/roles/{id}', [RoleWebController::class, 'show']);
    Route::post('/roles', [RoleWebController::class, 'store']);
    Route::put('/roles/{id}', [RoleWebController::class, 'update']);
    Route::get('/roles/{id}/permissions', [RoleWebController::class, 'getPermissions']);
    Route::post('/roles/{id}/permissions', [RoleWebController::class, 'updatePermissions']);

    Route::get('/systemuser', fn() => view('system.user', ['title' => 'Manajemen User ']))->name('system.user');
    Route::get('/systemrole', fn() => view('system.role', ['title' => 'Manajemen Role ']))->name('system.role');
    Route::get('/systempermission', fn() => view('system.permission', ['title' => 'Manajemen Permission ']))->name('system.permission');
});

Route::middleware(['auth', 'role:Super Admin'])->group(function () {
    // Rute Resource untuk API CRUD
    Route::group(['prefix' => 'feeder'], function () {
        Route::get('manages/view', [FeederController::class, 'view'])->name('feeder.manages.view');
        Route::post('{hashid}/token', [FeederController::class, 'token'])->name('feeder.token');
        Route::resource('manages', FeederController::class);
    });
});

Route::middleware(['auth', 'can:Universitas'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/universitas', fn() => view('feeder.profilpt', ['title' => 'Profile Perguruan Tinggi ']))->name('feeder.universitas');
        Route::get('profil', [ProfilPTController::class, 'profilpt'])->name('campus.profil');
        Route::resource('profilpt', ProfilPTController::class);
    });
});

Route::middleware(['auth', 'can:Prodi'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/prodi', fn() => view('feeder.prodi', ['title' => 'Prodi Perguruan Tinggi ']))->name('campus.prodi');
        Route::get('getprodi', [ProdiController::class, 'getprodi'])->name('campus.getprodi');
        Route::resource('prodipt', ProdiController::class);
    });
});

Route::middleware(['auth', 'can:Fakultas'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/fakultas', fn() => view('feeder.fakultas', ['title' => 'Fakultas Perguruan Tinggi ']))->name('campus.fakultas');
        Route::get('getfakultas', [FakultasController::class, 'getfakultas'])->name('campus.getfakultas');
        Route::resource('fakultaspt', FakultasController::class);
    });
});

Route::middleware(['auth', 'can:Mahasiswa'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/mahasiswa', fn() => view('feeder.mahasiswa', ['title' => 'Mahasiswa Perguruan Tinggi ']))->name('campus.mahasiswa');
        Route::get('getmahasiswa', [MahasiswaController::class, 'getmahasiswa'])->name('campus.getmahasiswa');
        Route::get('getnilai', [MahasiswaController::class, 'getnilai'])->name('campus.getnilai');
        Route::resource('mahasiswapt', MahasiswaController::class);
    });
});

Route::middleware(['auth', 'can:mahasiswa.master'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/krs/{id}', fn() => view('feeder.akademik.krs', ['title' => 'KRS Mahasiswa ']))->name('campus.feeder.akademik.krs');
        Route::get('/khs/{id}', fn() => view('feeder.akademik.khs', ['title' => 'KHS Mahasiswa ']))->name('campus.feeder.akademik.khs');
        Route::get('/transkrip/{id}', fn() => view('feeder.akademik.transkrip', ['title' => 'Transkrip Mahasiswa ']))->name('campus.feeder.akademik.transkrip');
        Route::get('/prestasi/{id}', fn() => view('feeder.akademik.prestasi', ['title' => 'Prestasi Mahasiswa ']))->name('campus.feeder.akademik.prestasi');
        Route::get('/ktm/{id}', fn() => view('feeder.akademik.ktm', ['title' => 'KTM Mahasiswa ']))->name('campus.feeder.akademik.ktm');
    });
});

Route::middleware(['auth', 'can:Dosen'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/dosen', fn() => view('feeder.dosen', ['title' => 'Dosen Perguruan Tinggi ']))->name('campus.dosen');
        Route::get('/getdosen', [DosenController::class, 'getdosen'])->name('campus.getdosen');

        Route::get('/getaktivitasmengajardosen', [DosenController::class, 'getaktivitasmengajardosen'])->name('campus.getaktivitasmengajardosen');
        Route::get('/getdosenpembimbing', [DosenController::class, 'getdosenpembimbing'])->name('campus.getdosenpembimbing');
        Route::get('/getdosenpengajarkelaskuliah', [DosenController::class, 'getdosenpengajarkelaskuliah'])->name('campus.getdosenpengajarkelaskuliah');
        Route::get('/getmahasiswabimbingandosen', [DosenController::class, 'getmahasiswabimbingandosen'])->name('campus.getmahasiswabimbingandosen');
        Route::get('/detailpenugasandosen', [DosenController::class, 'detailpenugasandosen'])->name('campus.detailpenugasandosen');
        Route::get('/getriwayatfungsionaldosen', [DosenController::class, 'getriwayatfungsionaldosen'])->name('campus.getriwayatfungsionaldosen');
        Route::get('/getriwayatpangkatdosen', [DosenController::class, 'getriwayatpangkatdosen'])->name('campus.getriwayatpangkatdosen');
        Route::get('/getriwayatpendidikandosen', [DosenController::class, 'getriwayatpendidikandosen'])->name('campus.getriwayatpendidikandosen');
        Route::get('/getriwayatsertifikasidosen', [DosenController::class, 'getriwayatsertifikasidosen'])->name('campus.getriwayatsertifikasidosen');
        Route::get('/getriwayatpenelitiandosen', [DosenController::class, 'getriwayatpenelitiandosen'])->name('campus.getriwayatpenelitiandosen');

        Route::get('/idataaktivitasmengajardosen', [DosenController::class, 'idataaktivitasmengajardosen'])->name('campus.idataaktivitasmengajardosen');
        Route::get('/idatadosenpembimbing', [DosenController::class, 'idatadosenpembimbing'])->name('campus.idatadosenpembimbing');
        Route::get('/idatadosenpengajarkelaskuliah', [DosenController::class, 'idatadosenpengajarkelaskuliah'])->name('campus.idatadosenpengajarkelaskuliah');
        Route::get('/idatamahasiswabimbingandosen', [DosenController::class, 'idatamahasiswabimbingandosen'])->name('campus.idatamahasiswabimbingandosen');
        Route::get('/idatadetailpenugasandosen', [DosenController::class, 'idatadetailpenugasandosen'])->name('campus.idatadetailpenugasandosen');
        Route::get('/idatariwayatfungsionaldosen', [DosenController::class, 'idatariwayatfungsionaldosen'])->name('campus.idatariwayatfungsionaldosen');
        Route::get('/idatariwayatpangkatdosen', [DosenController::class, 'idatariwayatpangkatdosen'])->name('campus.idatariwayatpangkatdosen');
        Route::get('/idatariwayatpendidikandosen', [DosenController::class, 'idatariwayatpendidikandosen'])->name('campus.idatariwayatpendidikandosen');
        Route::get('/idatariwayatsertifikasidosen', [DosenController::class, 'idatariwayatsertifikasidosen'])->name('campus.idatariwayatsertifikasidosen');
        Route::get('/idatariwayatpenelitiandosen', [DosenController::class, 'idatariwayatpenelitiandosen'])->name('campus.idatariwayatpenelitiandosen');


        Route::get('/dataaktivitasmengajardosen/{id}', fn() => view('feeder.dosen.dataaktivitasmengajardosen', ['title' => 'Aktivitas Mengajar Dosen']))->name('campus.dataaktivitasmengajardosen');
        Route::get('/datadosenpembimbing/{id}', fn() => view('feeder.dosen.datadosenpembimbing', ['title' => 'Dosen Pembimbing']))->name('campus.datadosenpembimbing');
        Route::get('/datadosenpengajarkelaskuliah/{id}', fn() => view('feeder.dosen.datadosenpengajarkelaskuliah', ['title' => 'Dosen Pengajar Kelas Kuliah']))->name('campus.datadosenpengajarkelaskuliah');
        Route::get('/datamahasiswabimbingandosen/{id}', fn() => view('feeder.dosen.datamahasiswabimbingandosen', ['title' => 'Mahasiswa Bimbingan Dosen']))->name('campus.datamahasiswabimbingandosen');
        Route::get('/datadetailpenugasandosen/{id}', fn() => view('feeder.dosen.datadetailpenugasandosen', ['title' => 'Detail Penugasan Dosen']))->name('campus.datadetailpenugasandosen');
        Route::get('/datariwayatfungsionaldosen/{id}', fn() => view('feeder.dosen.datariwayatfungsionaldosen', ['title' => 'Riwayat Fungsional Dosen']))->name('campus.datariwayatfungsionaldosen');
        Route::get('/datariwayatpangkatdosen/{id}', fn() => view('feeder.dosen.datariwayatpangkatdosen', ['title' => 'Riwayat Pangkat Dosen']))->name('campus.datariwayatpangkatdosen');
        Route::get('/datariwayatpendidikandosen/{id}', fn() => view('feeder.dosen.datariwayatpendidikandosen', ['title' => 'Riwayat Pendidikan Dosen']))->name('campus.datariwayatpendidikandosen');
        Route::get('/datariwayatsertifikasidosen/{id}', fn() => view('feeder.dosen.datariwayatsertifikasidosen', ['title' => 'Riwayat Sertifikasi Dosen']))->name('campus.datariwayatsertifikasidosen');
        Route::get('/datariwayatpenelitiandosen/{id}', fn() => view('feeder.dosen.datariwayatpenelitiandosen', ['title' => 'Riwayat Penelitian Dosen']))->name('campus.datariwayatpenelitiandosen');
        Route::post('dosenpt/update-prodi', [DosenController::class, 'updateProdi'])->name('dosenpt.updateProdi');
        Route::resource('dosenpt', DosenController::class);
    });
});

Route::middleware(['auth', 'can:Kurikulum'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/kurikulum', fn() => view('feeder.perkuliahan.kurikulum', ['title' => 'Kurikulum Perguruan Tinggi ']))->name('campus.kurikulum');
        Route::get('getkurikulum', [KurikumumController::class, 'getkurikulum'])->name('campus.getkurikulum');
        Route::resource('kurikulumpt', KurikumumController::class);
    });
});

Route::middleware(['auth', 'can:Referensi'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/referensi', fn() => view('feeder.referensi', ['title' => 'Referensi Perguruan Tinggi ']))->name('campus.referensi');
    });
});

Route::middleware(['auth', 'can:Mata Kuliah'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/matakuliah', fn() => view('feeder.perkuliahan.matakuliah', ['title' => 'Mata Kuliah Perguruan Tinggi ']))->name('campus.matakuliah');
    });
});

Route::middleware(['auth', 'can:Kelas Perkuliahan'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/kelasperkuliahan', fn() => view('feeder.perkuliahan.kelasperkuliahan', ['title' => 'Kelas Perkuliahan Perguruan Tinggi ']))->name('campus.kelasperkuliahan');
    });
});

Route::middleware(['auth', 'can:Aktivitas Kuliah'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/aktivitaskuliah', fn() => view('feeder.perkuliahan.aktivitaskuliah ', ['title' => 'Aktivitas Kuliah Perguruan Tinggi ']))->name('campus.aktivitaskuliah');
    });
});

Route::middleware(['auth', 'can:Aktivitas Mahasiswa'])->group(function () {
    Route::group(['prefix' => 'campus'], function () {
        Route::get('/aktivitasmahasiswa', fn() => view('feeder.perkuliahan.aktivitasmahasiswa', ['title' => 'Aktivitas Mahasiswa Perguruan Tinggi ']))->name('campus.aktivitasmahasiswa');
    });
});

Route::group(['prefix' => 'campus'], function () {
    Route::get('/getagama', [ReferensiController::class, 'getagama'])->name('campus.getagama');
    Route::get('/getalattransportasi', [ReferensiController::class, 'alattransportasi'])->name('campus.getalattransportasi');
    Route::get('/getallprodi', [ReferensiController::class, 'allprodi'])->name('campus.getallprodi');
    Route::get('/getallpt', [ReferensiController::class, 'allpt'])->name('campus.getallpt');
    Route::get('/getbentukpendidikan', [ReferensiController::class, 'bentukpendidikan'])->name('campus.getbentukpendidikan');
    Route::get('/getikatankerjasdm', [ReferensiController::class, 'ikatankerjasdm'])->name('campus.getikatankerjasdm');
    Route::get('/getjabfung', [ReferensiController::class, 'jabfung'])->name('campus.getjabfung');
    Route::get('/getjalurmasuk', [ReferensiController::class, 'jalurmasuk'])->name('campus.getjalurmasuk');
    Route::get('/getjenisevaluasi', [ReferensiController::class, 'jenisevaluasi'])->name('campus.getjenisevaluasi');
    Route::get('/getjeniskeluar', [ReferensiController::class, 'jeniskeluar'])->name('campus.getjeniskeluar');
    Route::get('/getjenispendaftaran', [ReferensiController::class, 'jenispendaftaran'])->name('campus.getjenispendaftaran');
    Route::get('/getjenisprestasi', [ReferensiController::class, 'jenisprestasi'])->name('campus.getjenisprestasi');
    Route::get('/getjenissertifikasi', [ReferensiController::class, 'jenissertifikasi'])->name('campus.getjenissertifikasi');
    Route::get('/getjenissms', [ReferensiController::class, 'jenissms'])->name('campus.getjenissms');
    Route::get('/getjenissubstansi', [ReferensiController::class, 'jenissubstansi'])->name('campus.getjenissubstansi');
    Route::get('/getjenistinggal', [ReferensiController::class, 'jenistinggal'])->name('campus.getjenistinggal');
    Route::get('/getjenjangpendidikan', [ReferensiController::class, 'jenjangpendidikan'])->name('campus.getjenjangpendidikan');
    Route::get('/getkategorikegiatan', [ReferensiController::class, 'kategorikegiatan'])->name('campus.getkategorikegiatan');
    Route::get('/getkebutuhankhusus', [ReferensiController::class, 'kebutuhankhusus'])->name('campus.getkebutuhankhusus');
    Route::get('/getlembagapangkat', [ReferensiController::class, 'lembagapangkat'])->name('campus.getlembagapangkat');
    Route::get('/getlevelwilayah', [ReferensiController::class, 'levelwilayah'])->name('campus.getlevelwilayah');
    Route::get('/getnegara', [ReferensiController::class, 'negara'])->name('campus.getnegara');
    Route::get('/getpangkatgolongan', [ReferensiController::class, 'pangkatgolongan'])->name('campus.getpangkatgolongan');
    Route::get('/getpekerjaan', [ReferensiController::class, 'pekerjaan'])->name('campus.getpekerjaan');
    Route::get('/getpembiayaan', [ReferensiController::class, 'pembiayaan'])->name('campus.getpembiayaan');
    Route::get('/getpenghasilan', [ReferensiController::class, 'penghasilan'])->name('campus.getpenghasilan');
    Route::get('/getperiode', [ReferensiController::class, 'periode'])->name('campus.getperiode');
    Route::get('/getsemester', [ReferensiController::class, 'semester'])->name('campus.getsemester');
    Route::get('/getstatuskeaktifanpegawai', [ReferensiController::class, 'statuskeaktifanpegawai'])->name('campus.getstatuskeaktifanpegawai');
    Route::get('/getstatuskepegawaian', [ReferensiController::class, 'statuskepegawaian'])->name('campus.getstatuskepegawaian');
    Route::get('/getstatusmahasiswa', [ReferensiController::class, 'statusmahasiswa'])->name('campus.getstatusmahasiswa');
    Route::get('/gettahunajar', [ReferensiController::class, 'tahunajar'])->name('campus.gettahunajar');
    Route::get('/gettingkatprestasi', [ReferensiController::class, 'tingkatprestasi'])->name('campus.gettingkatprestasi');
    Route::get('/getwilayah', [ReferensiController::class, 'wilayah'])->name('campus.getwilayah');

    Route::get('/showagama', [ReferensiController::class, 'showgetagama'])->name('campus.showgetagama');
    Route::get('/showalattransportasi', [ReferensiController::class, 'showalattransportasi'])->name('campus.showalattransportasi');
    Route::get('/showallprodi', [ReferensiController::class, 'showallprodi'])->name('campus.showallprodi');
    Route::get('/showallpt', [ReferensiController::class, 'showallpt'])->name('campus.showallpt');
    Route::get('/showbentukpendidikan', [ReferensiController::class, 'showbentukpendidikan'])->name('campus.showbentukpendidikan');
    Route::get('/showikatankerjasdm', [ReferensiController::class, 'showikatankerjasdm'])->name('campus.showikatankerjasdm');
    Route::get('/showjabfung', [ReferensiController::class, 'showjabfung'])->name('campus.showjabfung');
    Route::get('/showjalurmasuk', [ReferensiController::class, 'showjalurmasuk'])->name('campus.showjalurmasuk');
    Route::get('/showjenisevaluasi', [ReferensiController::class, 'showjenisevaluasi'])->name('campus.showjenisevaluasi');
    Route::get('/showjeniskeluar', [ReferensiController::class, 'showjeniskeluar'])->name('campus.showjeniskeluar');
    Route::get('/showjenispendaftaran', [ReferensiController::class, 'showjenispendaftaran'])->name('campus.showjenispendaftaran');
    Route::get('/showjenisprestasi', [ReferensiController::class, 'showjenisprestasi'])->name('campus.showjenisprestasi');
    Route::get('/showjenissertifikasi', [ReferensiController::class, 'showjenissertifikasi'])->name('campus.showjenissertifikasi');
    Route::get('/showjenissms', [ReferensiController::class, 'showjenissms'])->name('campus.showjenissms');
    Route::get('/showjenissubstansi', [ReferensiController::class, 'showjenissubstansi'])->name('campus.showjenissubstansi');
    Route::get('/showjenistinggal', [ReferensiController::class, 'showjenistinggal'])->name('campus.showjenistinggal');
    Route::get('/showjenjangpendidikan', [ReferensiController::class, 'showjenjangpendidikan'])->name('campus.showjenjangpendidikan');
    Route::get('/showkategorikegiatan', [ReferensiController::class, 'showkategorikegiatan'])->name('campus.showkategorikegiatan');
    Route::get('/showkebutuhankhusus', [ReferensiController::class, 'showkebutuhankhusus'])->name('campus.showkebutuhankhusus');
    Route::get('/showlembagapangkat', [ReferensiController::class, 'showlembagapangkat'])->name('campus.showlembagapangkat');
    Route::get('/showlevelwilayah', [ReferensiController::class, 'showlevelwilayah'])->name('campus.showlevelwilayah');
    Route::get('/shownegara', [ReferensiController::class, 'shownegara'])->name('campus.shownegara');
    Route::get('/showpangkatgolongan', [ReferensiController::class, 'showpangkatgolongan'])->name('campus.showpangkatgolongan');
    Route::get('/showpekerjaan', [ReferensiController::class, 'showpekerjaan'])->name('campus.showpekerjaan');
    Route::get('/showpembiayaan', [ReferensiController::class, 'showpembiayaan'])->name('campus.showpembiayaan');
    Route::get('/showpenghasilan', [ReferensiController::class, 'showpenghasilan'])->name('campus.showpenghasilan');
    Route::get('/showperiode', [ReferensiController::class, 'showperiode'])->name('campus.showperiode');
    Route::get('/showsemester', [ReferensiController::class, 'showsemester'])->name('campus.showsemester');
    Route::get('/showstatuskeaktifanpegawai', [ReferensiController::class, 'showstatuskeaktifanpegawai'])->name('campus.showstatuskeaktifanpegawai');
    Route::get('/showstatuskepegawaian', [ReferensiController::class, 'showstatuskepegawaian'])->name('campus.showstatuskepegawaian');
    Route::get('/showstatusmahasiswa', [ReferensiController::class, 'showstatusmahasiswa'])->name('campus.showstatusmahasiswa');
    Route::get('/showtahunajar', [ReferensiController::class, 'showtahunajar'])->name('campus.showtahunajar');
    Route::get('/showtingkatprestasi', [ReferensiController::class, 'showtingkatprestasi'])->name('campus.showtingkatprestasi');
    Route::get('/showwilayah', [ReferensiController::class, 'showwilayah'])->name('campus.showwilayah');

    Route::get('/refgetagama', fn() => view('feeder.referensi.agama', ['title' => 'Referensi Agama']))->name('feeder.referensi.agama');
    Route::get('/refalattransportasi', fn() => view('feeder.referensi.alattransportasi', ['title' => 'Referensi Alat Transportasi']))->name('feeder.referensi.alattransportasi');
    Route::get('/refallprodi', fn() => view('feeder.referensi.allprodi', ['title' => 'Referensi Program Studi']))->name('feeder.referensi.allprodi');
    Route::get('/refallpt', fn() => view('feeder.referensi.allpt', ['title' => 'Referensi Perguruan Tinggi']))->name('feeder.referensi.allpt');
    Route::get('/refbentukpendidikan', fn() => view('feeder.referensi.bentukpendidikan', ['title' => 'Referensi Bentuk Pendidikan']))->name('feeder.referensi.bentukpendidikan');
    Route::get('/refikatankerjasdm', fn() => view('feeder.referensi.ikatankerjasdm', ['title' => 'Referensi Ikatan Kerja SDM']))->name('feeder.referensi.ikatankerjasdm');
    Route::get('/refjabfung', fn() => view('feeder.referensi.jabfung', ['title' => 'Referensi Jabatan Fungsional']))->name('feeder.referensi.jabfung');
    Route::get('/refjalurmasuk', fn() => view('feeder.referensi.jalurmasuk', ['title' => 'Referensi Jalur Masuk']))->name('feeder.referensi.jalurmasuk');
    Route::get('/refjenisevaluasi', fn() => view('feeder.referensi.jenisevaluasi', ['title' => 'Referensi Jenis Evaluasi']))->name('feeder.referensi.jenisevaluasi');
    Route::get('/refjeniskeluar', fn() => view('feeder.referensi.jeniskeluar', ['title' => 'Referensi Jenis Keluar']))->name('feeder.referensi.jeniskeluar');
    Route::get('/refjenispendaftaran', fn() => view('feeder.referensi.jenispendaftaran', ['title' => 'Referensi Jenis Pendaftaran']))->name('feeder.referensi.jenispendaftaran');
    Route::get('/refjenisprestasi', fn() => view('feeder.referensi.jenisprestasi', ['title' => 'Referensi Jenis Prestasi']))->name('feeder.referensi.jenisprestasi');
    Route::get('/refjenissertifikasi', fn() => view('feeder.referensi.jenissertifikasi', ['title' => 'Referensi Jenis Sertifikasi']))->name('feeder.referensi.jenissertifikasi');
    Route::get('/refjenissms', fn() => view('feeder.referensi.jenissms', ['title' => 'Referensi Jenis SMS (Prodi)']))->name('feeder.referensi.jenissms');
    Route::get('/refjenissubstansi', fn() => view('feeder.referensi.jenissubstansi', ['title' => 'Referensi Jenis Substansi']))->name('feeder.referensi.jenissubstansi');
    Route::get('/refjenistinggal', fn() => view('feeder.referensi.jenistinggal', ['title' => 'Referensi Jenis Tinggal']))->name('feeder.referensi.jenistinggal');
    Route::get('/refjenjangpendidikan', fn() => view('feeder.referensi.jenjangpendidikan', ['title' => 'Referensi Jenjang Pendidikan']))->name('feeder.referensi.jenjangpendidikan');
    Route::get('/refkategorikegiatan', fn() => view('feeder.referensi.kategorikegiatan', ['title' => 'Referensi Kategori Kegiatan']))->name('feeder.referensi.kategorikegiatan');
    Route::get('/refkebutuhankhusus', fn() => view('feeder.referensi.kebutuhankhusus', ['title' => 'Referensi Kebutuhan Khusus']))->name('feeder.referensi.kebutuhankhusus');
    Route::get('/reflembagapangkat', fn() => view('feeder.referensi.lembagapangkat', ['title' => 'Referensi Lembaga Pangkat']))->name('feeder.referensi.lembagapangkat');
    Route::get('/reflevelwilayah', fn() => view('feeder.referensi.levelwilayah', ['title' => 'Referensi Level Wilayah']))->name('feeder.referensi.levelwilayah');
    Route::get('/refnegara', fn() => view('feeder.referensi.negara', ['title' => 'Referensi Negara']))->name('feeder.referensi.negara');
    Route::get('/refpangkatgolongan', fn() => view('feeder.referensi.pangkatgolongan', ['title' => 'Referensi Pangkat Golongan']))->name('feeder.referensi.pangkatgolongan');
    Route::get('/refpekerjaan', fn() => view('feeder.referensi.pekerjaan', ['title' => 'Referensi Pekerjaan']))->name('feeder.referensi.pekerjaan');
    Route::get('/refpembiayaan', fn() => view('feeder.referensi.pembiayaan', ['title' => 'Referensi Pembiayaan']))->name('feeder.referensi.pembiayaan');
    Route::get('/refpenghasilan', fn() => view('feeder.referensi.penghasilan', ['title' => 'Referensi Penghasilan']))->name('feeder.referensi.penghasilan');
    Route::get('/refperiode', fn() => view('feeder.referensi.periode', ['title' => 'Referensi Periode Perkuliahan']))->name('feeder.referensi.periode');
    Route::get('/refsemester', fn() => view('feeder.referensi.semester', ['title' => 'Referensi Semester']))->name('feeder.referensi.semester');
    Route::get('/refstatuskeaktifanpegawai', fn() => view('feeder.referensi.statuskeaktifanpegawai', ['title' => 'Referensi Keaktifan Pegawai']))->name('feeder.referensi.statuskeaktifanpegawai');
    Route::get('/refstatuskepegawaian', fn() => view('feeder.referensi.statuskepegawaian', ['title' => 'Referensi Status Kepegawaian']))->name('feeder.referensi.statuskepegawaian');
    Route::get('/refstatusmahasiswa', fn() => view('feeder.referensi.statusmahasiswa', ['title' => 'Referensi Status Mahasiswa']))->name('feeder.referensi.statusmahasiswa');
    Route::get('/reftahunajar', fn() => view('feeder.referensi.tahunajar', ['title' => 'Referensi Tahun Ajaran']))->name('feeder.referensi.tahunajar');
    Route::get('/reftingkatprestasi', fn() => view('feeder.referensi.tingkatprestasi', ['title' => 'Referensi Tingkat Prestasi']))->name('feeder.referensi.tingkatprestasi');
    Route::get('/refwilayah', fn() => view('feeder.referensi.wilayah', ['title' => 'Referensi Wilayah/Daerah']))->name('feeder.referensi.wilayah');
    Route::get('/refgetagama', fn() => view('feeder.referensi.agama', ['title' => 'Referensi Agama']))->name('feeder.referensi.agama');
    Route::get('/refalattransportasi', fn() => view('feeder.referensi.alattransportasi', ['title' => 'Referensi Alat Transportasi']))->name('feeder.referensi.alattransportasi');
    Route::get('/refallprodi', fn() => view('feeder.referensi.allprodi', ['title' => 'Referensi Program Studi']))->name('feeder.referensi.allprodi');
    Route::get('/refallpt', fn() => view('feeder.referensi.allpt', ['title' => 'Referensi Perguruan Tinggi']))->name('feeder.referensi.allpt');
    Route::get('/refbentukpendidikan', fn() => view('feeder.referensi.bentukpendidikan', ['title' => 'Referensi Bentuk Pendidikan']))->name('feeder.referensi.bentukpendidikan');
    Route::get('/refikatankerjasdm', fn() => view('feeder.referensi.ikatankerjasdm', ['title' => 'Referensi Ikatan Kerja SDM']))->name('feeder.referensi.ikatankerjasdm');
    Route::get('/refjabfung', fn() => view('feeder.referensi.jabfung', ['title' => 'Referensi Jabatan Fungsional']))->name('feeder.referensi.jabfung');
    Route::get('/refjalurmasuk', fn() => view('feeder.referensi.jalurmasuk', ['title' => 'Referensi Jalur Masuk']))->name('feeder.referensi.jalurmasuk');
    Route::get('/refjenisevaluasi', fn() => view('feeder.referensi.jenisevaluasi', ['title' => 'Referensi Jenis Evaluasi']))->name('feeder.referensi.jenisevaluasi');
    Route::get('/refjeniskeluar', fn() => view('feeder.referensi.jeniskeluar', ['title' => 'Referensi Jenis Keluar']))->name('feeder.referensi.jeniskeluar');
    Route::get('/refjenispendaftaran', fn() => view('feeder.referensi.jenispendaftaran', ['title' => 'Referensi Jenis Pendaftaran']))->name('feeder.referensi.jenispendaftaran');
    Route::get('/refjenisprestasi', fn() => view('feeder.referensi.jenisprestasi', ['title' => 'Referensi Jenis Prestasi']))->name('feeder.referensi.jenisprestasi');
    Route::get('/refjenissertifikasi', fn() => view('feeder.referensi.jenissertifikasi', ['title' => 'Referensi Jenis Sertifikasi']))->name('feeder.referensi.jenissertifikasi');
    Route::get('/refjenissms', fn() => view('feeder.referensi.jenissms', ['title' => 'Referensi Jenis SMS (Prodi)']))->name('feeder.referensi.jenissms');
    Route::get('/refjenissubstansi', fn() => view('feeder.referensi.jenissubstansi', ['title' => 'Referensi Jenis Substansi']))->name('feeder.referensi.jenissubstansi');
    Route::get('/refjenistinggal', fn() => view('feeder.referensi.jenistinggal', ['title' => 'Referensi Jenis Tinggal']))->name('feeder.referensi.jenistinggal');
    Route::get('/refjenjangpendidikan', fn() => view('feeder.referensi.jenjangpendidikan', ['title' => 'Referensi Jenjang Pendidikan']))->name('feeder.referensi.jenjangpendidikan');
    Route::get('/refkategorikegiatan', fn() => view('feeder.referensi.kategorikegiatan', ['title' => 'Referensi Kategori Kegiatan']))->name('feeder.referensi.kategorikegiatan');
    Route::get('/refkebutuhankhusus', fn() => view('feeder.referensi.kebutuhankhusus', ['title' => 'Referensi Kebutuhan Khusus']))->name('feeder.referensi.kebutuhankhusus');
    Route::get('/reflembagapangkat', fn() => view('feeder.referensi.lembagapangkat', ['title' => 'Referensi Lembaga Pangkat']))->name('feeder.referensi.lembagapangkat');
    Route::get('/reflevelwilayah', fn() => view('feeder.referensi.levelwilayah', ['title' => 'Referensi Level Wilayah']))->name('feeder.referensi.levelwilayah');
    Route::get('/refnegara', fn() => view('feeder.referensi.negara', ['title' => 'Referensi Negara']))->name('feeder.referensi.negara');
    Route::get('/refpangkatgolongan', fn() => view('feeder.referensi.pangkatgolongan', ['title' => 'Referensi Pangkat Golongan']))->name('feeder.referensi.pangkatgolongan');
    Route::get('/refpekerjaan', fn() => view('feeder.referensi.pekerjaan', ['title' => 'Referensi Pekerjaan']))->name('feeder.referensi.pekerjaan');
    Route::get('/refpembiayaan', fn() => view('feeder.referensi.pembiayaan', ['title' => 'Referensi Pembiayaan']))->name('feeder.referensi.pembiayaan');
    Route::get('/refpenghasilan', fn() => view('feeder.referensi.penghasilan', ['title' => 'Referensi Penghasilan']))->name('feeder.referensi.penghasilan');
    Route::get('/refperiode', fn() => view('feeder.referensi.periode', ['title' => 'Referensi Periode Perkuliahan']))->name('feeder.referensi.periode');
    Route::get('/refsemester', fn() => view('feeder.referensi.semester', ['title' => 'Referensi Semester']))->name('feeder.referensi.semester');
    Route::get('/refstatuskeaktifanpegawai', fn() => view('feeder.referensi.statuskeaktifanpegawai', ['title' => 'Referensi Keaktifan Pegawai']))->name('feeder.referensi.statuskeaktifanpegawai');
    Route::get('/refstatuskepegawaian', fn() => view('feeder.referensi.statuskepegawaian', ['title' => 'Referensi Status Kepegawaian']))->name('feeder.referensi.statuskepegawaian');
    Route::get('/refstatusmahasiswa', fn() => view('feeder.referensi.statusmahasiswa', ['title' => 'Referensi Status Mahasiswa']))->name('feeder.referensi.statusmahasiswa');
    Route::get('/reftahunajar', fn() => view('feeder.referensi.tahunajar', ['title' => 'Referensi Tahun Ajaran']))->name('feeder.referensi.tahunajar');
    Route::get('/reftingkatprestasi', fn() => view('feeder.referensi.tingkatprestasi', ['title' => 'Referensi Tingkat Prestasi']))->name('feeder.referensi.tingkatprestasi');
    Route::get('/refwilayah', fn() => view('feeder.referensi.wilayah', ['title' => 'Referensi Wilayah/Daerah']))->name('feeder.referensi.wilayah');
});


Route::group(['prefix' => 'liputan'], function () {
    Route::middleware(['auth'])->group(function () {
        Route::get('/berita', fn() => view('liputan.berita', ['title' => 'Berita ']))->name('liputan.berita');
        Route::resource('beritas', BeritaController::class);
    });
});




Route::group(['prefix' => 'gaji'], function () {
    Route::middleware(['auth', 'can:Department'])->group(function () {
        Route::get('/department', fn() => view('gaji.department', ['title' => 'Department ']))->name('gaji.department');
        Route::resource('departments', DepartmentController::class);
    });

    Route::middleware(['auth', 'can:Jabatan'])->group(function () {
        Route::get('/jabatan', fn() => view('gaji.position', ['title' => 'Jabatan ']))->name('gaji.jabatan');
        Route::resource('positions', PositionController::class);
    });

    Route::middleware(['auth', 'can:PayrollPeriod'])->group(function () {
        Route::get('/payrollperiod', fn() => view('gaji.payrollperiod', ['title' => 'Payroll Period ']))->name('gaji.payrollperiod');
        Route::resource('payroll-periods', PayrollPeriodController::class)->parameters([
            'payroll-periods' => 'period'
        ]);
    });

    Route::middleware(['auth', 'can:Komponen Gaji'])->group(function () {
        Route::get('/salarycomponent', fn() => view('gaji.salarycomponent', ['title' => 'Komponen Gaji ']))->name('gaji.salarycomponent');
        Route::resource('salary-components', SalaryComponentController::class)->parameters([
            'salary-components' => 'component'
        ]);
    });

    Route::middleware(['auth', 'can:Employee'])->group(function () {
        Route::get('/employee', fn() => view('gaji.employee', ['title' => 'Employee']))->name('gaji.employee');
        Route::resource('employees', EmployeeController::class);

        Route::post('send-salary-slips', [EmployeeController::class, 'sendSalarySlips'])
            ->name('gaji.send_salary_slips');

        Route::resource('employee-bank-details', EmployeeBankDetailController::class)->parameters([
            'employee-bank-details' => 'detail' // Mengubah nama parameter agar sesuai dengan variabel controller
        ]);

        Route::resource('employee-salary-details', EmployeeSalaryDetailController::class)->parameters([
            'employee-salary-details' => 'detail'
        ]);

        Route::resource('payroll-inputs', PayrollInputController::class)->parameters([
            'payroll-inputs' => 'input'
        ]);

        Route::get('/detalgajiindividu', fn() => view('gaji.detalgajiindividu', ['title' => 'Detal Gaji Individu ']))->name('gaji.detalgajiindividu');
        Route::post('input/import', [PayrollInputController::class, 'import'])->name('gaji.input.import');
    });

    Route::get('{period_id}/{employee_ids}/cetak', [EmployeeController::class, 'cetakSlip'])->name('gaji.cetak.slip');
});

Route::middleware(['auth'])->prefix('sarpras')->group(function () {

    // ======================================================================
    // TRANSAKSI INVENTARIS (Akses oleh Admin/Petugas Sarpras)
    // ======================================================================
    Route::resource('jenis-barang', JenisBarangController::class);
    Route::resource('aset-individual', AsetIndividualController::class);
    Route::resource('ruangan', RuanganController::class);
    Route::resource('pengadaan', PengadaanController::class);
    Route::resource('pemusnahan', PemusnahanController::class);
    Route::post('pemusnahan/confirm-destroy/{hashid}', [PemusnahanController::class, 'confirmDestroy']);

    Route::resource('stok-habis-pakai', StokHabisPakaiController::class)->only(['index', 'show']);
    // ======================================================================
    // TRANSAKSI PELAYANAN (Akses oleh Semua Role)
    // ======================================================================
    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('peminjaman-ruangan', PeminjamanRuanganController::class);
    Route::resource('perbaikan', PerbaikanController::class);
});

Route::prefix('getsarpras')->group(function () {

    // ======================================================================
    // 1. ASET MASTER
    // ======================================================================

    // Route View untuk Master Jenis Barang
    Route::get('/jenis-barang', fn() => view('sarpras.jenis-barang', [
        'title' => 'Master Jenis Barang'
    ]))->name('sarpras.jenis-barang');

    // Route View untuk Unit Aset Individual
    Route::get('/aset-individual', fn() => view('sarpras.aset-individual', [
        'title' => 'Aset Individual'
    ]))->name('sarpras.aset-individual');

    // Route View untuk Unit Stok Habis Pakai
    Route::get('/stok-habis-pakai', fn() => view('sarpras.stok-habis-pakai', [
        'title' => 'Stok Habis Pakai'
    ]))->name('sarpras.stok-habis-pakai');

    // Route View untuk Ruangan
    Route::get('/ruangan', fn() => view('sarpras.ruangan', [
        'title' => 'Master Ruangan'
    ]))->name('sarpras.ruangan');

    // ======================================================================
    // 2. TRANSAKSI INVENTARIS
    // ======================================================================

    // Route View untuk Pengadaan Barang
    Route::get('/pengadaan', fn() => view('sarpras.pengadaan', [
        'title' => 'Transaksi Pengadaan'
    ]))->name('sarpras.pengadaan');

    // Route View untuk Pemusnahan Barang
    Route::get('/pemusnahan', fn() => view('sarpras.pemusnahan', [
        'title' => 'Transaksi Pemusnahan'
    ]))->name('sarpras.pemusnahan');

    // ======================================================================
    // 3. TRANSAKSI PELAYANAN
    // ======================================================================

    // Route View untuk Peminjaman Barang
    Route::get('/peminjaman', fn() => view('sarpras.peminjaman', [
        'title' => 'Peminjaman Aset'
    ]))->name('sarpras.peminjaman');

    // Route View untuk Peminjaman Ruangan
    Route::get('/peminjaman-ruangan', fn() => view('sarpras.peminjaman-ruangan', [
        'title' => 'Peminjaman Ruangan'
    ]))->name('sarpras.peminjaman-ruangan');

    // Route View untuk Permintaan Perbaikan
    Route::get('/perbaikan', fn() => view('sarpras.perbaikan', [
        'title' => 'Permintaan Perbaikan'
    ]))->name('sarpras.perbaikan');
});


Route::group(['prefix' => 'detailnilaiperkuliahankelas'], function () {
    Route::get('/detailnilaiperkuliahankelas', fn() => view('feeder.nilai.detailnilaiperkuliahankelas', ['title' => 'Prodi Perguruan Tinggi ']))->name('campus.prodi');
    Route::get('getdetailnilaiperkuliahankelas', [DetailNilaiPerkuliahanKelasController::class, 'getdetailnilaiperkuliahankelas'])->name('campus.getprodi');
    Route::resource('detailnilaiperkuliahankelaspt', DetailNilaiPerkuliahanKelasController::class);
});

Route::group(['prefix' => 'listskalanilaiprodi'], function () {
    Route::get('/listskalanilaiprodi', fn() => view('feeder.nilai.listskalanilaiprodi', ['title' => 'Prodi Perguruan Tinggi ']))->name('campus.prodi');
    Route::get('getlistskalanilaiprodi', [ListSkalaNilaiProdiController::class, 'getlistskalanilaiprodi'])->name('campus.getprodi');
    Route::resource('listskalanilaiprodipt', ListSkalaNilaiProdiController::class);
});

Route::group(['prefix' => 'listnilaiperkuliahankelas'], function () {
    Route::get('/listnilaiperkuliahankelas', fn() => view('feeder.nilai.listnilaiperkuliahankelas', ['title' => 'Prodi Perguruan Tinggi ']))->name('campus.prodi');
    Route::get('getlistnilaiperkuliahankelas', [ListNilaiPerkuliahanKelasController::class, 'getlistnilaiperkuliahankelas'])->name('campus.getprodi');
    Route::resource('listnilaiperkuliahankelaspt', ListNilaiPerkuliahanKelasController::class);
});

// Route::group(['prefix' => 'riwayatnilaimahasiswakomponenevaluasi'], function () {
//     Route::get('/riwayatnilaimahasiswakomponenevaluasi', fn() => view('feeder.nilai.riwayatnilaimahasiswakomponenevaluasi', ['title' => 'Prodi Perguruan Tinggi ']))->name('campus.prodi');
//     Route::get('getriwayatnilaimahasiswakomponenevaluasi', [RiwayatNilaiMahasiswaKomponenEvaluasiController::class, 'getriwayatnilaimahasiswakomponenevaluasi'])->name('campus.getprodi');
//     Route::resource('riwayatnilaimahasiswakomponenevaluasipt', RiwayatNilaiMahasiswaKomponenEvaluasiController::class);
// });

Route::group(['prefix' => 'riwayatnilaimahasiswa'], function () {
    Route::get('/riwayatnilaimahasiswa', fn() => view('feeder.nilai.riwayatnilaimahasiswa', ['title' => 'Prodi Perguruan Tinggi ']))->name('campus.prodi');
    Route::get('getriwayatnilaimahasiswa', [RiwayatNilaiMahasiswaController::class, 'getriwayatnilaimahasiswa'])->name('campus.getprodi');
    Route::resource('riwayatnilaimahasiswapt', RiwayatNilaiMahasiswaController::class);
});
