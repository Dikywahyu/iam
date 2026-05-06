<!-- View: layouts.menus -->

@role('Super Admin')
<li class="sidebar-item">
    <a class="sidebar-link has-arrow" href="javascript:void(0)" aria-expanded="false">
        <span class="rounded-3">
            <i class="ti ti-app-window"></i>
        </span>
        <span class="hide-menu">System</span>
    </a>
    <ul aria-expanded="false" class="collapse first-level">
    {{-- Cek akses untuk Manajemen User --}}
    @can('manage.user')
    <li class="sidebar-item">
        <a href="{{ route('system.user') }}" class="sidebar-link">
            <i class="ti ti-circle"></i>
            <span class="hide-menu">User</span>
        </a>
    </li>
    @endcan

    {{-- Cek akses untuk Manajemen Role --}}
    @can('manage.role')
    <li class="sidebar-item">
        <a href="{{ route('system.role') }}" class="sidebar-link">
            <i class="ti ti-circle"></i>
            <span class="hide-menu">Role</span>
        </a>
    </li>
    @endcan

    {{-- Cek akses untuk Manajemen Permission --}}
    @can('manage.permission')
    <li class="sidebar-item">
        <a href="{{ route('system.permission') }}" class="sidebar-link">
            <i class="ti ti-circle"></i>
            <span class="hide-menu">Permissions</span>
        </a>
    </li>
    @endcan

    {{-- Cek akses untuk Manajemen Feeder --}}
    @can('manage.feeder')
    <li class="sidebar-item">
        <a href="{{ route('feeder.manages.view') }}" class="sidebar-link">
            <i class="ti ti-circle"></i>
            <span class="hide-menu">Feeder</span>
        </a>
    </li>
    @endcan
</ul>
</li>
 
@endrole
 