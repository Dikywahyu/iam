<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ApiClientController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ActivityFeed\ActivityFeedController;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\Admin\PassportClientController;

use App\Http\Controllers\Kanban\KanbanController;

use App\Http\Controllers\Kepegawaian\{
    AbsensiController,
    JabatanFungsionalController,
    KaryawanController,
    PortalSlipController,
    ProfilKaryawanController,
    CutiController,
    JenisCutiController,
    PerizinanController, 
    UnitKerjaController, 
    KomponenGajiController, 
    PeriodeGajiController, 
    GajiKaryawanPeriodeController, 
    RekapGajiController, 
}; 

use App\Http\Controllers\Apps\{
    ActivityTypeController, 
    ActivityController, 
    ActivitySessionController, 
    ActivityReportController, 
    AttendanceController,  
    ShortLinkController,  
    DocumentValidationController,  
};  

use App\Http\Controllers\Admin\{
    RoleController,
    PermissionController,
};

use App\Http\Controllers\Auth\{
    ForgotPasswordController,
    LoginController,
    LogoutController,
    ResetPasswordController,
    SocialiteController,
    TwoFactorAuthController,
    VerificationController,
};

use App\Http\Controllers\Rektor\RektorViewController;
use App\Http\Controllers\Rektor\ImpersonateController;
use App\Http\Controllers\Rektor\Ajax\{
    DashboardDataController,
    RenstraPeriodController,
    MasterReferenceController,
    StrategicPillarController,
    RectorProgramController,
    ProgramUnitTargetController,
    ProgramActionPlanController,
    ProgramRealizationController,
    ExecutiveDispositionController,
    AmiaAuditController,
    ObeOutcomeController,
    
}; 

use Illuminate\Support\Facades\DB;

use App\Models\Kepegawaian\Karyawan;
use App\Models\User;

Route::get('/kepegawaian/debug-rekap/{periode_id}/{id_user}', [RekapGajiController::class, 'debugRekap']); 

Route::middleware(['auth'])->get('/debug-role', function () {
    $user = Auth::user();
    $karyawanLogin = \App\Models\Kepegawaian\Karyawan::with('unitKerja.penanggungJawab')
        ->where('user_id_login', $user->id)
        ->first();

    // Cek role Spatie (aman jika trait HasRoles belum dipasang)
    $spatieRoles = method_exists($user, 'getRoleNames') 
        ? $user->getRoleNames() 
        : 'Trait HasRoles tidak ditemukan di Model User';

    return response()->json([
        'user_id'        => $user->id,
        'email'          => $user->email,
        'kolom_role_user'=> $user->role ?? $user->level ?? null, // Cek jika ada kolom role manual
        'spatie_roles'   => $spatieRoles,
        'karyawan_nama'  => $karyawanLogin->first_name ?? '-',
        'jabatan'        => $karyawanLogin->jabatan ?? '-',
        'unit_kerja'     => $karyawanLogin->unitKerja->nama_unit ?? '-',
    ]);
});


Route::middleware(['auth'])->get('/debug-permission', function () {
    $user = auth()->user();

    return response()->json([
        'user' => $user->name ?? $user->email,
        'roles' => $user->getRoleNames(), // Memastikan user benar-benar punya role dosen
        'all_permissions' => $user->getAllPermissions()->pluck('name'), // Memastikan permission menempel via role
        'has_portal_slip_list' => $user->can('portal-slip-list'), // Memastikan gate/fungsi can merespon true
    ]);
});

// PENCEGAT DARURAT: Mengintip data yang dilempar dari SIAKAD Lokal
// Route::get('/oauth/authorize', function(\Illuminate\Http\Request $request) {
//     dd([
//         'KETERANGAN' => 'Melihat data kiriman dari SIAKAD Lokal',
//         'CLIENT_ID_YANG_DIKIRIM' => $request->query('client_id'),
//         'REDIRECT_URI_TUTUAN'    => $request->query('redirect_uri'),
//         'RESPONSE_TYPE'          => $request->query('response_type'),
//         'STATE_OAUTH'            => $request->query('state'),
//         'SEMUA_PARAMETER_URL'    => $request->all()
//     ]);
// });

/*
|--------------------------------------------------------------------------
| Public Routes (Dapat Diakses Tanpa Login / Pihak Luar)
|--------------------------------------------------------------------------
*/
// Form Presensi via Scan QR Code (Peserta Internal & Tamu Eksternal)
Route::get('/presensi/{token}', [AttendanceController::class, 'publicForm'])->name('attendances.public_form');
Route::post('/presensi/{token}', [AttendanceController::class, 'publicSubmit'])->name('attendances.public_submit');

// Hal Verifikasi QR Tanda Tangan Digital Berita Acara
Route::get('/verify-report/{token}', [ActivityReportController::class, 'verifyDigitalSignature'])->name('activity-reports.verify');

Route::get('/approve-report/{token}', [ActivityReportController::class, 'publicApprovalView'])->name('activity_reports.public_approval');
Route::post('/approve-report/{token}', [ActivityReportController::class, 'publicApprovalSubmit'])->name('activity_reports.public_approval_submit');

/*
|--------------------------------------------------------------------------
| Authenticated App Routes (Prefix: /apps)
|--------------------------------------------------------------------------
*/

Route::prefix('apps')->name('apps.')->group(function () {
    Route::prefix('sessions')->name('sessions.')->group(function () { 
            // Menampilkan Layar QR Code Sesi untuk di-scan Peserta
            Route::get('/{session}/qr-display', [ActivitySessionController::class, 'qrDisplay'])->name('qr_display');
    });
});

Route::middleware(['auth'])->prefix('profil-saya')->name('profil_saya.')->group(function () {
    Route::get('/', [ProfilKaryawanController::class, 'index'])->name('index');
    Route::post('/update', [ProfilKaryawanController::class, 'update'])->name('update');
});



Route::middleware(['auth'])->prefix('rektor')->name('rektor.')->group(function () {
    
    Route::prefix('impersonate')->name('impersonate.')->controller(ImpersonateController::class)->group(function () {
        Route::post('/start/{userId}', 'impersonate')->name('start');
        Route::post('/leave', 'leave')->name('leave');
    });
    
    // =========================================================================
    // 1. ENDPOINT VIEW (MERENDER HALAMAN BLADE)
    // =========================================================================
    Route::controller(RektorViewController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/master/periode-renstra', 'renstraPeriods')->name('view.renstra');
        Route::get('/master/referensi/{category?}', 'masterReferences')->name('view.references');
        Route::get('/master/pilar-iku', 'strategicPillars')->name('view.pillars');
        Route::get('/program-kerja', 'rectorPrograms')->name('view.programs');
        Route::get('/program-kerja/{hashid}/target-unit', 'programTargets')->name('view.targets');
        Route::get('/monitoring/realisasi', 'realizations')->name('view.realizations');
        Route::get('/monitoring/disposisi', 'dispositions')->name('view.dispositions');
        Route::get('/monitoring/kanban-unit', 'kanbanUnit')->name('view.kanban');
        Route::get('/monitoring/rencana-kerja', 'actionPlans')->name('view.action_plans');

        // View Baru: AMIA & OBE
        Route::get('/amia/audit-mutu', 'amiaAudit')->name('view.amia');
        Route::get('/obe/ketercapaian-cpl', 'obeOutcomes')->name('view.obe');
    });

    // =========================================================================
    // 2. ENDPOINT AJAX CRUD & DATA (JSON RESPONSE MURNI)
    // =========================================================================
    Route::prefix('ajax')->name('ajax.')->group(function () {

        // Dashboard Agregat
        Route::get('/dashboard/summary', [DashboardDataController::class, 'summary'])->name('dashboard.summary');

        // Master & Program Kerja Rektor
        Route::post('/renstra/{id}/set-active', [RenstraPeriodController::class, 'setActive'])->name('renstra.activate');
        Route::apiResource('renstra', RenstraPeriodController::class);

        Route::get('/references/select2/{category}', [MasterReferenceController::class, 'select2'])->name('references.select2');
        Route::apiResource('references', MasterReferenceController::class);

        Route::get('/pillars/tree', [StrategicPillarController::class, 'tree'])->name('pillars.tree');
        Route::apiResource('pillars', StrategicPillarController::class);

        Route::apiResource('programs', RectorProgramController::class);
        Route::apiResource('targets', ProgramUnitTargetController::class);
        Route::apiResource('action-plans', ProgramActionPlanController::class);
        
        Route::post('/targets/{id}/update-status', [ProgramUnitTargetController::class, 'updateStatus'])->name('targets.update_status');

        Route::post('/realizations/{id}/verify', [ProgramRealizationController::class, 'verify'])->name('realizations.verify');
        Route::delete('/evidences/{id}', [ProgramRealizationController::class, 'destroyEvidence'])->name('evidences.destroy');
        Route::apiResource('realizations', ProgramRealizationController::class);

        Route::post('/dispositions/{id}/resolve', [ExecutiveDispositionController::class, 'resolve'])->name('dispositions.resolve');
        Route::apiResource('dispositions', ExecutiveDispositionController::class);

        // =====================================================================
        // AJAX BARU: MODUL AMIA (PPEPP, AUDITOR & PTK)
        // =====================================================================
        Route::prefix('amia')->name('amia.')->controller(AmiaAuditController::class)->group(function () {
            // Periode Audit & RTM
            Route::get('/periods', 'indexPeriods')->name('periods.index');
            Route::post('/periods', 'storePeriod')->name('periods.store');
            Route::put('/periods/{id}', 'updatePeriod')->name('periods.update');
            Route::delete('/periods/{id}', 'destroyPeriod')->name('periods.destroy');

            // Penugasan Auditor vs Auditee
            Route::get('/assignments', 'indexAssignments')->name('assignments.index');
            Route::post('/assignments', 'storeAssignment')->name('assignments.store');
            Route::delete('/assignments/{id}', 'destroyAssignment')->name('assignments.destroy');

            // Temuan Audit & PTK
            Route::get('/findings', 'indexFindings')->name('findings.index');
            Route::post('/findings', 'storeFinding')->name('findings.store');
            Route::post('/findings/{id}/respond-ptk', 'respondPtk')->name('findings.respond'); // Diisi Auditee (Akar Masalah & Koreksi)
            Route::post('/findings/{id}/close', 'closeFinding')->name('findings.close');       // Diverifikasi & Ditutup Auditor
            Route::delete('/findings/{id}', 'destroyFinding')->name('findings.destroy');
        });

        // =====================================================================
        // AJAX BARU: MODUL OBE (CPL PRODI & EVALUASI CQI)
        // =====================================================================
        Route::prefix('obe')->name('obe.')->controller(ObeOutcomeController::class)->group(function () {
            // Master CPL
            Route::get('/outcomes', 'indexOutcomes')->name('outcomes.index');
            Route::post('/outcomes', 'storeOutcome')->name('outcomes.store');
            Route::put('/outcomes/{id}', 'updateOutcome')->name('outcomes.update');
            Route::delete('/outcomes/{id}', 'destroyOutcome')->name('outcomes.destroy');

            // Pengukuran Skor CPL & CQI
            Route::get('/assessments', 'indexAssessments')->name('assessments.index');
            Route::post('/assessments', 'storeAssessment')->name('assessments.store');
            Route::delete('/assessments/{id}', 'destroyAssessment')->name('assessments.destroy');
        });
    });
});

Route::middleware(['auth'])->prefix('portal-gaji')->name('portal.slip.')->group(function () {
    Route::get('/', [PortalSlipController::class, 'index'])->name('index');
    Route::post('/klaim', [PortalSlipController::class, 'prosesKlaim'])->name('klaim');
    Route::get('/profil/edit', [PortalSlipController::class, 'editProfil'])->name('profil.edit');
    Route::post('/profil/update', [PortalSlipController::class, 'updateProfil'])->name('profil.update');
    Route::post('/keluarga/store', [PortalSlipController::class, 'storeKeluarga'])->name('keluarga.store');
    Route::post('/pendidikan/store', [PortalSlipController::class, 'storePendidikan'])->name('pendidikan.store');
    Route::post('/klaim/konfirmasi', [PortalSlipController::class, 'konfirmasiKlaim'])->name('klaim.konfirmasi');
    
    Route::post('/jabatan-fungsional/store', [PortalSlipController::class, 'storeJabatanFungsional'])->name('jabatan_fungsional.store');
    Route::put('/jabatan-fungsional/update/{id}', [PortalSlipController::class, 'updateJabatanFungsional'])->name('jabatan_fungsional.update');
    Route::delete('/jabatan-fungsional/delete/{id}', [PortalSlipController::class, 'destroyJabatanFungsional'])->name('jabatan_fungsional.destroy');
    
    // Keluarga Routes
    Route::post('/keluarga/store', [PortalSlipController::class, 'storeKeluarga'])->name('keluarga.store');
    Route::put('/keluarga/update/{id}', [PortalSlipController::class, 'updateKeluarga'])->name('keluarga.update');
    Route::delete('/keluarga/delete/{id}', [PortalSlipController::class, 'destroyKeluarga'])->name('keluarga.destroy');

    // Pendidikan Routes
    Route::post('/pendidikan/store', [PortalSlipController::class, 'storePendidikan'])->name('pendidikan.store');
    Route::put('/pendidikan/update/{id}', [PortalSlipController::class, 'updatePendidikan'])->name('pendidikan.update');
    Route::delete('/pendidikan/delete/{id}', [PortalSlipController::class, 'destroyPendidikan'])->name('pendidikan.destroy');
});

Route::middleware(['auth'])->group(function () {
    
    Route::get('/lampiran-izin/{filename}', function ($filename) {
        $path = 'lampiran_izin/' . $filename;

        // Cek apakah file ada di storage/app/public/lampiran_izin/
        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'File lampiran tidak ditemukan.');
        }

        // Ambil path fisik file dan tampilkan langsung di browser (gambar/PDF)
        $fullPath = Storage::disk('public')->path($path);
        return response()->file($fullPath);
    })->name('lampiran.izin.show');
    
    Route::prefix('kepegawaian')->name('kepegawaian.')->group(function () {
        
        Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
        Route::get('/absensi/data', [AbsensiController::class, 'getData'])->name('absensi.data');
        Route::get('/absensi/sync', [AbsensiController::class, 'syncAbsensi'])->name('absensi.sync');
        Route::post('/absensi/import-mesin', [AbsensiController::class, 'importMesin'])->name('absensi.import_mesin');
        
        Route::middleware(['auth'])->prefix('jabatan-fungsional')->name('jabatan_fungsional.')->group(function () {
            Route::get('/', [JabatanFungsionalController::class, 'index'])->name('index');
            Route::get('/data', [JabatanFungsionalController::class, 'getData'])->name('data');
            Route::post('/store', [JabatanFungsionalController::class, 'storeOrUpdate'])->name('store');
            Route::delete('/{id}', [JabatanFungsionalController::class, 'destroy'])->name('destroy');
        });
        
        // Halaman & Data Karyawan (AJAX)
       Route::prefix('karyawan')->name('karyawan.')->group(function () {
            Route::get('/', [KaryawanController::class, 'index'])->name('index');
            Route::get('/data', [KaryawanController::class, 'getData'])->name('data');
            Route::get('/statistik', [KaryawanController::class, 'getStatistik'])->name('statistik');
            Route::get('/export-excel', [KaryawanController::class, 'exportExcel'])->name('export'); // <--- TAMBAHKAN INI
            Route::post('/store', [KaryawanController::class, 'storeOrUpdate'])->name('store');
            Route::delete('/{id}', [KaryawanController::class, 'destroy'])->name('destroy');
            Route::get('/sync-api', [KaryawanController::class, 'syncKaryawan'])->name('sync');
            Route::post('/{id}/unlink-user', [KaryawanController::class, 'unlinkUser'])->name('unlink_user');
            
            Route::get('/{id}/detail-relasi', [KaryawanController::class, 'getDetailRelasi'])->name('detail_relasi');
            Route::post('/{id}/update-field', [KaryawanController::class, 'updateField'])->name('update_field');
            Route::post('/{id}/nip-mesin', [KaryawanController::class, 'updateNipMesin'])->name('update_nip_mesin');
        });
        
        // Route Pendidikan Karyawan
        Route::post('/pendidikan/store', [KaryawanDetailController::class, 'storePendidikan'])->name('pendidikan.store');
        Route::delete('/pendidikan/{id}', [KaryawanDetailController::class, 'destroyPendidikan'])->name('pendidikan.destroy');

        // Route Keluarga Karyawan
        Route::post('/keluarga/store', [KaryawanDetailController::class, 'storeKeluarga'])->name('keluarga.store');
        Route::delete('/keluarga/{id}', [KaryawanDetailController::class, 'destroyKeluarga'])->name('keluarga.destroy');
        
        // Routes Unit Kerja
        Route::prefix('unit-kerja')->name('unit_kerja.')->group(function () {
            Route::get('/', [UnitKerjaController::class, 'index'])->name('index');
            Route::get('/data', [UnitKerjaController::class, 'getData'])->name('data');
            Route::get('/users-list', [UnitKerjaController::class, 'getUsers'])->name('users'); // Untuk list select2 user/pj
            Route::get('/units-list', [UnitKerjaController::class, 'getUnitsList'])->name('units'); // Untuk relasi hubungan kerja antar unit
            Route::post('/store', [UnitKerjaController::class, 'storeOrUpdate'])->name('store');
            Route::delete('/{id}', [UnitKerjaController::class, 'destroy'])->name('destroy');
            
            // Endpoint untuk menampilkan daftar karyawan berdasarkan unit_kerja_id (Sesuai pembahasan sebelumnya)
            Route::get('/{id}/karyawan', [UnitKerjaController::class, 'getKaryawanByUnit'])->name('karyawan');
            Route::get('/{id}/cetak-sotk', [UnitKerjaController::class, 'cetakSotk'])->name('cetak_sotk');
        });
        
        Route::prefix('komponen-gaji')->name('komponen_gaji.')->group(function () {
            Route::get('/', [KomponenGajiController::class, 'index'])->name('index');
            Route::get('/data', [KomponenGajiController::class, 'getData'])->name('data');
            Route::post('/store', [KomponenGajiController::class, 'storeOrUpdate'])->name('store');
            Route::delete('/{id}', [KomponenGajiController::class, 'destroy'])->name('destroy');
        });
        
        Route::prefix('periode-gaji')->name('periode_gaji.')->group(function () {
            Route::get('/', [PeriodeGajiController::class, 'index'])->name('index');
            Route::get('/data', [PeriodeGajiController::class, 'getData'])->name('data');
            Route::post('/store', [PeriodeGajiController::class, 'storeOrUpdate'])->name('store');
            Route::delete('/{id}', [PeriodeGajiController::class, 'destroy'])->name('destroy');
        });
    
         
        Route::prefix('gaji-karyawan-periode')->name('gaji_karyawan_periode.')->group(function () {
            Route::get('/', [GajiKaryawanPeriodeController::class, 'index'])->name('index');
            Route::get('/data', [GajiKaryawanPeriodeController::class, 'getData'])->name('data');
            Route::post('/store', [GajiKaryawanPeriodeController::class, 'storeOrUpdate'])->name('store');
            Route::post('/import-excel', [GajiKaryawanPeriodeController::class, 'importExcel'])->name('import');
            Route::post('/copy-periode', [GajiKaryawanPeriodeController::class, 'copyPeriode'])->name('copy');
            Route::post('/destroy-periode', [GajiKaryawanPeriodeController::class, 'destroyByPeriode'])->name('destroy_periode');
            Route::delete('/{id}', [GajiKaryawanPeriodeController::class, 'destroy'])->name('destroy');
        });
    
        
        Route::prefix('rekap-gaji')->name('rekap_gaji.')->group(function () {
            Route::get('/', [RekapGajiController::class, 'index'])->name('index');
            Route::get('/data', [RekapGajiController::class, 'getData'])->name('data');
            Route::get('/statistik', [RekapGajiController::class, 'getStatistik'])->name('statistik');
            Route::post('/generate', [RekapGajiController::class, 'generateRekap'])->name('generate'); // Proses hitung otomatis
            Route::post('/send-wa-bulk', [RekapGajiController::class, 'sendWaBulk'])->name('send_wa_bulk');
            Route::post('/send-wa-manual', [RekapGajiController::class, 'sendWaManual'])->name('send_wa_manual');
            Route::post('/acc-bulk', [RekapGajiController::class, 'accBulk'])->name('acc_bulk');
            Route::post('/acc-periode', [RekapGajiController::class, 'accByPeriode'])->name('acc_periode');
            Route::post('/destroy-periode', [RekapGajiController::class, 'destroyByPeriode'])->name('destroy_periode');
            Route::get('/{id}/komponen', [RekapGajiController::class, 'getKomponen'])->name('komponen');
            Route::post('/{id}/komponen', [RekapGajiController::class, 'updateKomponen'])->name('komponen.update');
            Route::get('/{id}/slip', [RekapGajiController::class, 'cetakSlip'])->name('slip'); // Cetak slip gaji
            Route::delete('/{id}', [RekapGajiController::class, 'destroy'])->name('destroy');
        });

        // Route untuk Pengajuan Cuti
        Route::middleware(['auth'])->prefix('cuti')->name('cuti.')->group(function () {
            Route::get('/', [CutiController::class, 'index'])->name('index');
            Route::get('/data', [CutiController::class, 'getData'])->name('data');
            
            // CRUD Pegawai
            Route::post('/store', [CutiController::class, 'store'])->name('store');
            Route::put('/update/{id}', [CutiController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [CutiController::class, 'destroy'])->name('destroy');
            
            // Approval Admin
            Route::post('/status/{id}', [CutiController::class, 'updateStatus'])->name('status');
        });

        // Route Master Jenis Cuti (Khusus Super Admin & Kepegawaian)
        Route::middleware(['auth'])->prefix('jenis-cuti')->name('jenis_cuti.')->group(function () {
            Route::get('/', [JenisCutiController::class, 'index'])->name('index');
            Route::get('/data', [JenisCutiController::class, 'getData'])->name('data');
            Route::post('/store', [JenisCutiController::class, 'storeOrUpdate'])->name('store');
            Route::post('/{id}/toggle-active', [JenisCutiController::class, 'toggleActive'])->name('toggle');
            Route::delete('/{id}', [JenisCutiController::class, 'destroy'])->name('destroy');
        });
        
        // Route untuk Perizinan 
        Route::middleware(['auth'])->prefix('perizinan')->name('perizinan.')->group(function () {
            Route::get('/', [PerizinanController::class, 'index'])->name('index');
            Route::get('/data', [PerizinanController::class, 'getData'])->name('data');
            Route::post('/store', [PerizinanController::class, 'store'])->name('store');
            Route::put('/update/{id}', [PerizinanController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [PerizinanController::class, 'destroy'])->name('destroy');
            Route::post('/status/{id}', [PerizinanController::class, 'updateStatus'])->name('status');
        });

    });

});

Route::middleware(['auth'])->prefix('apps')->name('apps.')->group(function () {

    // 1. MASTER DATA: Tipe Kegiatan
    Route::resource('activity-types', ActivityTypeController::class);

    // 2. KEGIATAN & SESI
    Route::resource('activities', ActivityController::class);
    
    // Nested/Additional Route untuk Sesi Pertemuan di dalam Kegiatan
    Route::prefix('activities/{activity}')->name('activities.')->group(function () {
        Route::post('/sessions', [ActivitySessionController::class, 'store'])->name('sessions.store');
    });
    
    Route::prefix('sessions')->name('sessions.')->group(function () {
        Route::get('/{session}', [ActivitySessionController::class, 'show'])->name('show');
        Route::put('/{session}', [ActivitySessionController::class, 'update'])->name('update');
        Route::delete('/{session}', [ActivitySessionController::class, 'destroy'])->name('destroy');
        
        
    });

    // 3. BERITA ACARA & NOTULENSI
    Route::resource('activity-reports', ActivityReportController::class);
    Route::prefix('activity-reports')->name('activity-reports.')->group(function () {
        // Helper route untuk fetch data laporan berdasarkan activity_id
        Route::get('/by-activity/{activityId}', [ActivityReportController::class, 'getByActivity'])->name('by_activity');
    
        // Cetak Dokumen Berita Acara PDF
        Route::get('/{activityReport}/print-pdf', [ActivityReportController::class, 'printPdf'])->name('print_pdf');
        // Fitur Pengesahan Digital (Aprove/Reject)
        Route::post('/{activityReport}/approve', [ActivityReportController::class, 'approve'])->name('approve');
    });

    // 4. DATA PRESENSI (REKAP & MONITORING)
    Route::resource('attendances', AttendanceController::class)->only(['index', 'destroy']);
    Route::prefix('attendances')->name('attendances.')->group(function () {
        // Export Rekap Kehadiran (Excel/PDF)
        Route::get('/export/excel', [AttendanceController::class, 'exportExcel'])->name('export_excel');
        Route::get('/export/pdf', [AttendanceController::class, 'exportPdf'])->name('export_pdf');
        // Manual Input Presensi oleh Operator
        Route::post('/manual-store', [AttendanceController::class, 'manualStore'])->name('manual_store');
    });

});

Route::prefix('auth')->group(function () {
    
    // Rute khusus GUEST (Hanya bisa diakses jika BELUM login)
    Route::middleware(['guest'])->group(function () {
        
        Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
        Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [LoginController::class, 'login']);

        // Socialite Google
        Route::get('google', [SocialiteController::class, 'redirectToGoogle'])->name('auth.google');
        Route::get('google/callback', [SocialiteController::class, 'handleGoogleCallback']);

        // Password Reset Request
        Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
        Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    });

    // Rute khusus AUTH (Hanya bisa diakses jika SUDAH login)
    Route::middleware(['auth'])->group(function () {
        Route::post('logout', [LogoutController::class, 'logout'])->name('logout');

        // Email Verification
        Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
        Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])
            ->name('verification.verify')->middleware(['signed']);
        Route::post('email/resend', [VerificationController::class, 'resend'])
            ->name('verification.resend')->middleware(['throttle:6,1']);
            
        Route::post('/2fa/toggle', [UserController::class, 'toggleSecured'])->name('2fa.toggle');
         
    });

    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('auth/2fa/setup', [TwoFactorAuthController::class, 'setup'])->name('2fa.setup');
        Route::post('auth/2fa/activate', [TwoFactorAuthController::class, 'activate'])->name('2fa.activate');
        Route::get('auth/2fa/verify', [TwoFactorAuthController::class, 'index'])->name('2fa.index');
        Route::post('auth/2fa/verify', [TwoFactorAuthController::class, 'verify'])->name('2fa.verify');
    });
    
    
});

Route::middleware(['auth'])->group(function () {
    
    Route::prefix('kanban')->name('kanban.')->group(function () { 
        // 1. Rute Utama & Manajemen Board (Query String)
        Route::get('/', [KanbanController::class, 'index'])->name('index'); 
        Route::post('/board/store', [KanbanController::class, 'storeBoard'])->name('board.store');
        Route::delete('/board/delete/{id}', [KanbanController::class, 'deleteBoard'])->name('board.delete');
        
        // 2. TAMBAHAN BARIS BARU: Rute Fitur Kolaborasi (Share Board)
        // Mengambil daftar user/dosen untuk dipilih di modal share
        Route::get('/board/{id}/users', [KanbanController::class, 'getAvailableUsers'])->name('board.users');
        // Menyimpan kolaborator baru ke tabel pivot
        Route::post('/board/share', [KanbanController::class, 'shareBoard'])->name('board.share');
        
        // Fitur Kolaborasi Lanjutan
        Route::get('/board/{id}/members', [KanbanController::class, 'getBoardMembers'])->name('board.members');
        
        // PERBAIKAN DI SINI: Tambahkan ->name('member.update')
        Route::post('/board/member/update', [KanbanController::class, 'updateMemberRole'])->name('member.update');
        
        // PERBAIKAN DI SINI: Tambahkan ->name('member.remove')
        Route::delete('/board/member/remove/{board_id}/{user_id}', [KanbanController::class, 'removeMember'])->name('member.remove');

        // 3. Rute AJAX Manajemen Data & Kartu Tugas (Tetap Sama)
        Route::get('/board-data/{id}', [KanbanController::class, 'getBoardData'])->name('data');
        Route::post('/task/store', [KanbanController::class, 'storeTask'])->name('task.store');
        Route::post('/task/update-position', [KanbanController::class, 'updateTaskPosition'])->name('task.updatePosition');
        Route::put('/task/update/{id}', [KanbanController::class, 'updateTask'])->name('task.update');
        Route::delete('/task/delete/{id}', [KanbanController::class, 'deleteTask'])->name('task.delete');
    });

});

Route::get('/verify/{short_code}', [DocumentValidationController::class, 'verifyPublic'])->name('verify.document');
// Route Stream PDF khusus tanpa storage:link (Bisa diakses publik & admin)
Route::get('/document-validations/{id}/pdf', [DocumentValidationController::class, 'viewPdf'])->name('document-validations.pdf');

Route::middleware(['auth'])->group(function () {
    Route::get('/document-validations', [DocumentValidationController::class, 'index'])->name('document-validations.index');
    Route::post('/document-validations', [DocumentValidationController::class, 'store'])->name('document-validations.store');
    Route::get('/document-validations/{id}/qr-data', [DocumentValidationController::class, 'getQrData']);
    Route::post('/document-validations/{id}/upload', [DocumentValidationController::class, 'uploadSignedDocument']);  
    
    // Endpoint AJAX untuk mengambil data Base64 QR Code
    Route::get('/document-validations/{id}/qr-data', [DocumentValidationController::class, 'getQrData'])->name('document-validations.qr-data');
    
    // Upload manual dokumen PDF yang sudah ditempeli QR secara eksternal
    Route::post('/document-validations/{id}/upload', [DocumentValidationController::class, 'uploadSignedDocument'])->name('document-validations.upload');
    
    // Process Drag & Drop Stempel QR langsung ke PDF (Fitur Editor Interaktif)
    Route::post('/document-validations/{id}/stamp-qr', [DocumentValidationController::class, 'stampQrToPdf'])->name('document-validations.stamp-qr');
    
    // Menghapus data dokumen beserta file PDF terkait
    Route::delete('/document-validations/{id}', [DocumentValidationController::class, 'destroy'])->name('document-validations.destroy');
    
    
    Route::get('/test-save-qr/{id}', [DocumentValidationController::class, 'testSaveQrOnly']);
});

// Rute yang membutuhkan Login (Untuk Manajemen Pembuatan Link)
Route::middleware(['auth'])->group(function () {
    Route::resource('short-links', ShortLinkController::class); 
    Route::get('short-links/{id}/qr-data', [ShortLinkController::class, 'getQrData'])->name('short-links.qr');
    Route::post('/qr/generate-instant', [ShortLinkController::class, 'generateInstantQr'])->name('qr.generate-instant');
});

Route::prefix('apps')->name('apps.')->group(function () {
    // Resource route otomatis mencakup 7 method CRUD (index, create, store, show, edit, update, destroy)
    Route::resource('activity-types', ActivityTypeController::class);
});

// Rute Umum/Publik diletakkan di luar middleware auth (Taruh di baris paling bawah file web.php)
// Skema URL: iam.cwcu.ac.id/s/{kode}
Route::get('/s/{code}', [ShortLinkController::class, 'handleRedirect'])->name('shortlink.redirect');
 

Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', '2fa'])->name('dashboard');
    
// Halaman Utama setelah lolos semua gerbang keamanan
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', '2fa'])->name('dashboard');

Route::post('/dashboard/absensi', [\App\Http\Controllers\Kepegawaian\AbsensiController::class, 'tapDashboard'])
    ->middleware(['auth', 'verified', '2fa'])
    ->name('dashboard.absensi.tap');

Route::middleware(['auth'])->get('/tutorial', [TutorialController::class, 'index'])->name('tutorial.index');

// Campus Activity Feed (Laporan Kinerja & Aktivitas Harian Pegawai)
Route::prefix('campus-feed')->middleware(['auth', 'verified', '2fa'])->name('activity_feed.')->group(function () {
    Route::get('/', [ActivityFeedController::class, 'index'])->name('index');
    Route::post('/posts', [ActivityFeedController::class, 'store'])->name('posts.store');
    Route::put('/posts/{post}', [ActivityFeedController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}', [ActivityFeedController::class, 'destroy'])->name('posts.destroy');
    Route::post('/posts/{post}/react', [ActivityFeedController::class, 'toggleReaction'])->name('posts.react');
    Route::post('/posts/{post}/comments', [ActivityFeedController::class, 'storeComment'])->name('posts.comments.store');
    Route::delete('/comments/{comment}', [ActivityFeedController::class, 'destroyComment'])->name('comments.destroy');
    Route::get('/mentions/users', [ActivityFeedController::class, 'searchMentionUsers'])->name('mentions.users');
    Route::post('/mentions/read', [ActivityFeedController::class, 'markMentionNotificationsRead'])->name('mentions.read');
    Route::get('/executive', [ActivityFeedController::class, 'executive'])->name('executive');
    Route::get('/export', [ActivityFeedController::class, 'export'])->name('export');
});

// Route untuk Tampilan (Halaman Kosong)
Route::view('/admin/users/data', 'admin.users.index')->name('admin.users.data');

Route::get('/check-new-notifications', function () {
    $user = Auth::user();
    $unreadCount = $user->unreadNotifications->count();

    // Render view partial menjadi string HTML
    // Kita asumsikan file view list notifikasi ada di resources/views/partials/notification-list.blade.php
    $html = view('partials.notification-list')->render();

    return response()->json([
        'unread_count' => $unreadCount,
        'notification_html' => $html
    ]);
})->middleware('auth');

// Masukkan ke dalam middleware admin agar aman
Route::prefix('admin')->middleware(['auth', 'verified', '2fa'])->group(function () {
    Route::post('/users/clean-norole', [UserController::class, 'cleanNoRole'])->name('admin.users.clean_norole');
    // Resource Utama User
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');

    // Modul Kredensial (Brankas Password)
    Route::get('/users/{hashid}/credential', [UserController::class, 'showCredential'])->name('admin.user.credential');
    Route::post('/users/{hashid}/reset-password', [UserController::class, 'resetPassword'])->name('admin.users.reset');
    Route::post('/users/{hashid}/nip-mesin', [UserController::class, 'updateNipMesin'])->name('admin.users.update_nip_mesin');

    // Modul Role (Spatie)
    Route::get('/users/{hashid}/roles', [UserController::class, 'getRoles'])->name('admin.users.get_roles');
    Route::post('/users/{hashid}/roles', [UserController::class, 'updateRoles'])->name('admin.users.update_roles');

    // (Opsional) Modul Permission Spesifik
    Route::get('/users/{hashid}/permissions', [UserController::class, 'getPermissions'])->name('admin.users.get_permissions');
    Route::post('/users/{hashid}/permissions', [UserController::class, 'updatePermissions'])->name('admin.users.update_permissions');

    // logs Role (Spatie)
    Route::get('/users/{hashid}/logs', [UserController::class, 'getUserLogs'])->name('admin.users.logs');

    // Route untuk CRUD API Client
    // Route::resource('api-clients', ApiClientController::class);
    // // Route tambahan untuk toggle status aktif/nonaktif secara cepat
    // Route::post('api-clients/{id}/toggle', [ApiClientController::class, 'toggleStatus'])->name('api-clients.toggle');
    Route::post('system/clear-cache', [PassportClientController::class, 'clearSystemCache'])->name('admin.clear-cache');
    Route::post('api-clients/{id}/regenerate-secret', [PassportClientController::class, 'regenerateSecret']);
    Route::resource('api-clients', PassportClientController::class)->except(['create', 'edit']);
});

// Rute Pengaturan Akun Bersifat Universal
Route::middleware(['auth'])->prefix('account')->group(function () {
    Route::put('/update-profile', [AccountController::class, 'updateProfile']);
    Route::put('/update-password', [AccountController::class, 'updatePassword']);
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('roles/{role}/share-link', [RoleController::class, 'shareLink'])->name('roles.share_link');
    Route::resource('roles', RoleController::class);
});

Route::get('/claim-role/{role}', [RoleController::class, 'claimRole'])
    ->middleware('signed')
    ->name('roles.claim');

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::resource('permissions', PermissionController::class);
});

Route::get('/mark-notifications-read', function () {
    Auth::user()->unreadNotifications->markAsRead();
    return response()->json(['status' => 'success']);
})->name('notifications.readAll');

// Route fallback untuk menyajikan file dari storage/app/public tanpa perlu php artisan storage:link (shared hosting)
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = str_replace('\\', '/', ltrim($path, '/'));
    if ($cleanPath === '' || str_contains($cleanPath, '..') || str_contains($cleanPath, "\0")) {
        abort(404);
    }

    $ext = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));
    if (in_array($ext, ['php', 'phtml', 'phar', 'htaccess', 'env'], true) || str_starts_with(basename($cleanPath), '.')) {
        abort(403);
    }

    $baseDir = realpath(storage_path('app/public'));
    $fullPath = $baseDir ? realpath($baseDir . DIRECTORY_SEPARATOR . $cleanPath) : false;

    if (!$baseDir || !$fullPath || !str_starts_with($fullPath, $baseDir . DIRECTORY_SEPARATOR) || !is_file($fullPath)) {
        abort(404);
    }

    $headers = ['Cache-Control' => 'public, max-age=86400'];
    if ($ext === 'svg') {
        $headers['Content-Type'] = 'image/svg+xml';
    }

    return response()->file($fullPath, $headers);
})->where('path', '.*')->name('storage.fallback');
