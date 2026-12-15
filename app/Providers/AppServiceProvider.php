<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Passport;
use Illuminate\Support\Facades\View;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        \Carbon\Carbon::setLocale('id');
        \App\Models\User::observe(\App\Observers\UserObserver::class);
        
        if ($this->app->runningInConsole()) {
            // Daftarkan folder migrasi tambahan (Kanban)
            $this->loadMigrationsFrom(database_path('migrations/kanban'));
            $this->loadMigrationsFrom(database_path('migrations/apps'));
            $this->loadMigrationsFrom(database_path('migrations/Kepegawaian'));
            $this->loadMigrationsFrom(database_path('migrations/activity'));
            $this->loadMigrationsFrom(database_path('migrations/Rektor'));
        }
        
        $this->loadViewsFrom(base_path('vendor/laravel/passport/resources/views'), 'passport');
        
        // 1. DAFTARKAN MODEL KUSTOM DI SINI (Cukup Satu Kali Saja)
        \Laravel\Passport\Passport::useClientModel(\App\Models\PassportClient::class);

        // 2. IKAT RESPONSE INTERFACE PASSPORT
        $this->app->bind(
            \Laravel\Passport\Contracts\AuthorizationViewResponse::class,
            \App\Http\Responses\SSOAuthorizeResponse::class
        );

        View::composer(['layouts.partials.*', 'layouts.parsial.*', 'layouts.partials.aside', 'layouts.partials.header'], function ($view) {
            $rawMenus = [
                [
                    'title' => 'Dashboard',
                    'icon' => 'solar:home-line-duotone',
                    'url' => url('/dashboard'),
                    'category' => 'Home',
                    'apps_menu' => true,
                    'active' => request()->is('/') || request()->is('dashboard*')
                ],
                [
                    'title' => 'Panduan Penggunaan',
                    'icon' => 'solar:book-bookmark-line-duotone',
                    'url' => route('tutorial.index'),
                    'category' => 'Home',
                    'apps_menu' => true,
                    'active' => request()->is('tutorial*')
                ],
                [
                    'title' => 'Campus Activity Feed',
                    'icon' => 'solar:chat-square-like-line-duotone',
                    'url' => route('activity_feed.index'),
                    'category' => 'Home',
                    'apps_menu' => true,
                    'active' => request()->is('campus-feed') || request()->is('campus-feed/posts*'),
                    'roles' => ['Tendik', 'Dosen', 'Super Admin']
                ],
                 
                // MENU MODUL PROGRAM KERJA REKTOR 
                [
                    'title' => 'Dashboard Rektorat',
                    'icon' => 'solar:pie-chart-2-line-duotone',
                    'url' => route('rektor.dashboard'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/dashboard*'),
                    'permission' => 'rektor-dashboard-list'
                ],
                [
                    'title' => 'Kanban Progres Unit',
                    'icon' => 'solar:kanban-line-duotone',
                    'url' => route('rektor.view.kanban'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/monitoring/kanban-unit*'),
                    'permission' => 'rektor-kanban-list'
                ],
                [
                    'title' => 'Program Kerja Rektor',
                    'icon' => 'solar:target-line-duotone',
                    'url' => route('rektor.view.programs'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/program-kerja*'),
                    'permission' => 'rektor-program-list'
                ],
                [
                    'title' => 'Rencana Kerja Unit',
                    'icon' => 'solar:clipboard-list-line-duotone',
                    'url' => route('rektor.view.action_plans'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/monitoring/rencana-kerja*'),
                    'roles' => ['Dosen', 'Tendik', 'Super Admin', 'Rektor', 'LPM', 'Dekan', 'Kaprodi', 'Kajur', 'Kadep'],
                    'permission' => 'rektor-kanban-list'
                ],
                [
                    'title' => 'Realisasi & Bukti',
                    'icon' => 'solar:file-check-line-duotone',
                    'url' => route('rektor.view.realizations'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/monitoring/realisasi*'),
                    'roles' => ['Dosen', 'Tendik', 'Super Admin', 'Rektor', 'LPM', 'Dekan', 'Kaprodi', 'Kajur', 'Kadep'],
                    'permission' => 'rektor-realisasi-list'
                ],
                [
                    'title' => 'Disposisi Pimpinan',
                    'icon' => 'solar:plain-line-duotone',
                    'url' => route('rektor.view.dispositions'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/monitoring/disposisi*'),
                    'permission' => 'rektor-disposisi-list'
                ],
                [
                    'title' => 'Pilar Strategis & IKU',
                    'icon' => 'solar:layers-minimalistic-line-duotone',
                    'url' => route('rektor.view.pillars'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/master/pilar-iku*'),
                    'permission' => 'rektor-pilar-list'
                ],
                [
                    'title' => 'Periode Renstra',
                    'icon' => 'solar:calendar-mark-line-duotone',
                    'url' => route('rektor.view.renstra'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/master/periode-renstra*'),
                    'permission' => 'rektor-renstra-list'
                ],
                [
                    'title' => 'Master Referensi',
                    'icon' => 'solar:tuning-2-line-duotone',
                    'url' => route('rektor.view.references'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/master/referensi*'),
                    'permission' => 'rektor-referensi-list'
                ],
                [
                    'title' => 'Audit Mutu (AMIA)',
                    'icon' => 'solar:shield-check-line-duotone',
                    'url' => route('rektor.view.amia'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/amia*'),
                    'permission' => 'rektor-amia-list'
                ],
                [
                    'title' => 'Ketercapaian OBE & CPL',
                    'icon' => 'solar:diploma-verified-line-duotone',
                    'url' => route('rektor.view.obe'),
                    'category' => 'Program Kerja Rektor',
                    'apps_menu' => true,
                    'active' => request()->is('rektor/obe*'),
                    'permission' => 'rektor-obe-list'
                ],
                
                // --- CATEGORY: KEPEGAWAIAN ---
                [
                    'title' => 'Monitoring Aktivitas',
                    'icon' => 'solar:chart-square-line-duotone',
                    'url' => route('activity_feed.executive'),
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('campus-feed/executive*'),
                    'roles' => ['Super Admin', 'Rektor', 'Kepegawaian', 'Dekan']
                ],
                [
                    'title' => 'Portal Slip Gaji',
                    'icon' => 'solar:file-text-line-duotone',
                    'url' => route('portal.slip.index'),
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('portal-gaji*'),
                    'permission' => 'portal-slip-list' // Sesuaikan jika menggunakan permission khusus, atau hapus baris ini jika bebas diakses
                ],
                [
                    'title' => 'Jabatan Fungsional',
                    'icon' => 'ti ti-award',
                    'url' => route('kepegawaian.jabatan_fungsional.index'),
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/jabatan-fungsional*'),
                    'permission' => 'jabatan-fungsional-list' // Sesuaikan dengan permission Anda
                ],
                [
                    'title' => 'Data Karyawan',
                    'icon' => 'solar:user-id-line-duotone',
                    'url' => route('kepegawaian.karyawan.index'), 
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/karyawan*'),
                    'permission' => 'karyawan-list'
                ],
                [
                    'title' => 'Data Absensi',
                    'icon' => 'solar:clock-circle-line-duotone',
                    'url' => route('kepegawaian.absensi.index'),
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/absensi*'),
                    'roles' => ['Super Admin', 'super-admin', 'Kepegawaian']
                ],
                [
                    'title' => 'Pengajuan Cuti',
                    'icon' => 'solar:suitcase-lines-line-duotone',
                    'url' => route('kepegawaian.cuti.index'),
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/cuti*'),
                    'permission' => 'cuti-list'
                ],
                [
                    'title' => 'Master Jenis Cuti',
                    'icon' => 'solar:calendar-add-line-duotone',
                    'url' => route('kepegawaian.jenis_cuti.index'),
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/jenis-cuti*'),
                    'roles' => ['Super Admin', 'super-admin', 'Kepegawaian']
                ],
                [
                    'title' => 'Perizinan',
                    'icon' => 'solar:document-text-line-duotone',
                    'url' => route('kepegawaian.perizinan.index'),
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/perizinan*'),
                    'permission' => 'perizinan-list'
                ],
                [
                    'title' => 'Unit Kerja',
                    'icon' => 'solar:buildings-line-duotone', // atau menggunakan ikon tabler: ti ti-building
                    'url' => route('kepegawaian.unit_kerja.index'),
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/unit-kerja*'),
                    'permission' => 'unit-kerja-list'
                ],
                [
                    'title' => 'Komponen Gaji',
                    'icon' => 'solar:calculator-line-duotone',
                    'url' => route('kepegawaian.komponen_gaji.index'), 
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/komponen-gaji*'),
                    'permission' => 'komponen-gaji-list'
                ],
                [
                    'title' => 'Periode Gaji',
                    'icon' => 'solar:calendar-date-line-duotone',
                    'url' => route('kepegawaian.periode_gaji.index'), 
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/periode-gaji*'),
                    'permission' => 'periode-gaji-list'
                ],
                [
                    'title' => 'Input Gaji Periode',
                    'icon' => 'solar:file-text-line-duotone',
                    'url' => route('kepegawaian.gaji_karyawan_periode.index'), 
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/gaji-karyawan-periode*'),
                    'permission' => 'gaji-karyawan-periode-list'
                ],
                [
                    'title' => 'Rekap & Slip Gaji',
                    'icon' => 'solar:wallet-money-line-duotone',
                    'url' => route('kepegawaian.rekap_gaji.index'), 
                    'category' => 'Kepegawaian',
                    'apps_menu' => true,
                    'active' => request()->is('kepegawaian/rekap-gaji*'),
                    'permission' => 'rekap-gaji-list'
                ],
                
                
                // --- CATEGORY: PRESENSI & KEGIATAN ---
                [
                    'title' => 'Kegiatan & Sesi',
                    'icon' => 'solar:calendar-mark-line-duotone',
                    'url' => route('apps.activities.index'), // Mengarah ke route name apps.activities.index
                    'category' => 'Presensi & Kegiatan',
                    'apps_menu' => true,
                    'active' => request()->is('apps/activities*')
                        || request()->is('apps/sessions*')
                        || request()->is('apps/activity-reports*')
                        || request()->is('apps/attendances*'),
                    'permission' => 'activity-list'
                ], 
            
                // --- CATEGORY: MASTER DATA ---
                [
                    'title' => 'Tipe Kegiatan',
                    'icon' => 'solar:widget-3-line-duotone',
                    'url' => route('apps.activity-types.index'),
                    'category' => 'Master Data',
                    'apps_menu' => true,
                    'active' => request()->is('apps/activity-types*'),
                    'permission' => 'activity-type-list'
                ],
                
                // --- CATEGORY: ADMINISTRATOR ---
                [
                    'title' => 'Manajemen User',
                    'icon' => 'solar:users-group-two-rounded-line-duotone',
                    'url' => route('admin.users.data'),
                    'category' => 'Administrator',
                    'apps_menu' => true,
                    'active' => request()->is('admin/users*'),
                    'permission' => 'user-list' // <-- Nama permission Spatie / Gate Anda
                ],
                [
                    'title' => 'User Roles',
                    'icon' => 'solar:user-speak-line-duotone',
                    'url' => url('/admin/roles'),
                    'category' => 'Administrator',
                    'apps_menu' => false,
                    'active' => request()->is('admin/roles*'),
                    'permission' => 'role-list' // <-- Hanya user dengan permission ini yang bisa melihat
                ],
                [
                    'title' => 'Permissions',
                    'icon' => 'solar:shield-keyhole-line-duotone',
                    'url' => url('/admin/permissions'),
                    'category' => 'Administrator',
                    'apps_menu' => false,
                    'active' => request()->is('admin/permissions*'),
                    'permission' => 'role-list'
                ],
                [
                    'title' => 'API Client',
                    'icon' => 'solar:code-square-line-duotone',
                    'url' => url('/admin/api-clients'),
                    'category' => 'Administrator',
                    'apps_menu' => false,
                    'active' => request()->is('admin/api-clients*'),
                    'permission' => 'api-list'
                ],
                [
                    'title' => 'Clear Cache',
                    'icon' => 'solar:refresh-square-line-duotone',
                    'url' => 'javascript:void(0)', // Di-set kosong agar tidak pindah halaman
                    'category' => 'Administrator',
                    'apps_menu' => false,
                    'active' => false,
                    'permission' => 'api-list', // Hanya bisa diakses oleh level Admin/Super Admin
                    'class' => 'btn-trigger-clear-cache' // Kita beri penanda class khusus untuk jQuery
                ],
            ];
        
            // FILTER MENU BERDASARKAN ROLE / PERMISSION USER LOGGED IN
            $menus = array_values(array_filter($rawMenus, function ($menu) {
                $hasRoleRule = isset($menu['roles']);
                $hasPermRule = isset($menu['permission']);

                if (!$hasRoleRule && !$hasPermRule) {
                    return true;
                }

                if (!auth()->check()) {
                    return false;
                }

                $user = auth()->user();

                if ($hasRoleRule) {
                    $allowedRoles = array_map(fn ($r) => strtolower((string) $r), (array) $menu['roles']);
                    $roleMatched = $user->getRoleNames()
                        ->contains(fn ($r) => in_array(strtolower((string) $r), $allowedRoles, true));
                    if ($roleMatched) {
                        return true;
                    }
                }

                if ($hasPermRule && $user->can($menu['permission'])) {
                    return true;
                }

                return false;
            }));

            // Fallback pencocokan URL jika belum ada menu yang ditandai aktif
            $hasActiveMenu = collect($menus)->contains(fn ($m) => !empty($m['active']));
            if (!$hasActiveMenu) {
                $currentPath = trim(request()->path(), '/');
                $menus = array_map(function ($menu) use ($currentPath) {
                    $menuPath = trim((string) parse_url($menu['url'] ?? '', PHP_URL_PATH), '/');
                    if ($menuPath !== '' && ($currentPath === $menuPath || str_starts_with($currentPath, $menuPath . '/'))) {
                        $menu['active'] = true;
                    }
                    return $menu;
                }, $menus);
            }
        
            // Kirim data menu yang sudah difilter ke view
            $view->with('menus', $menus);
        });

        View::composer('dashboard', function ($view) {
            $user = auth()->user();
            $dashboardNotice = \App\Services\Kepegawaian\CutiIzinService::getDashboardNoticeData($user);
            $absensiDashboard = \App\Services\Kepegawaian\AbsensiDashboardService::getDashboardData($user);
            $activityMentionNotice = \App\Services\ActivityFeed\ActivityFeedService::getDashboardMentionData($user);
            $view->with('dashboardNotice', $dashboardNotice)
                ->with('absensiDashboard', $absensiDashboard)
                ->with('activityMentionNotice', $activityMentionNotice);
        });


        config(['google2fa.view' => 'auth.2fa.index']);
        Passport::tokensExpireIn(now()->addDays(15));
        Passport::refreshTokensExpireIn(now()->addDays(30));
        Passport::personalAccessTokensExpireIn(now()->addMonths(6));

        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Login::class, function ($event) {
            $roleId = session()->pull('pending_claim_role_id');
            if ($roleId && $event->user) {
                $role = \Spatie\Permission\Models\Role::find($roleId);
                if ($role && !$event->user->hasRole($role->name)) {
                    $event->user->assignRole($role);
                    session()->flash('success', "Role {$role->name} berhasil ditambahkan ke akun Anda!");
                }
            }
        });
    }
}
