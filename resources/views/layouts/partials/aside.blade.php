<aside class="left-sidebar with-vertical">
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="{{ url('/dashboard') }}" class="text-nowrap logo-img">
                <img src="https://cwcu.ac.id/theme/assets/img/logo.png" class="dark-logo" height="50px" alt="Logo-Dark" />
                <img src="https://cwcu.ac.id/theme/assets/img/logo.png" class="light-logo" height="50px" alt="Logo-light" />
            </a>
            <a href="javascript:void(0)" class="sidebartoggler ms-auto text-decoration-none fs-5 d-block d-xl-none">
                <i class="ti ti-x"></i>
            </a>
        </div>

        {{-- Menggunakan collect() agar aman untuk Array maupun Collection --}}
        @php
            $menuCollection = collect($menus ?? []);
            $hasAnyActive = $menuCollection->contains(fn ($m) => !empty(((array) $m)['active']));
        @endphp

        @if($menuCollection->isNotEmpty())
        <div class="sidebar-search-wrapper">
            <div class="sidebar-search-box">
                <i class="ti ti-search sidebar-search-icon"></i>
                <input type="text"
                       id="sidebar-menu-search"
                       class="form-control form-control-sm"
                       placeholder="Cari menu... (Ctrl+K)"
                       aria-label="Cari menu navigasi"
                       autocomplete="off" />
                <button type="button"
                        id="sidebar-menu-search-clear"
                        class="sidebar-search-clear"
                        title="Hapus pencarian"
                        aria-label="Hapus pencarian">
                    <i class="ti ti-x fs-4"></i>
                </button>
            </div>
        </div>

        <nav class="sidebar-nav scroll-sidebar" id="sidebar-scroll-area" data-simplebar>
            <ul id="sidebarnav">
                @foreach($menuCollection->groupBy('category') as $category => $items)
                    @php
                        $categoryLabel = $category ?: 'General';
                        $catSlug = \Illuminate\Support\Str::slug($categoryLabel) . '-' . $loop->index;
                        $isCategoryActive = $items->contains(fn ($m) => !empty(((array) $m)['active']));
                        $isExpanded = !$hasAnyActive || $isCategoryActive || strtolower($categoryLabel) === 'home';
                    @endphp
                    <li class="nav-small-cap sidebar-category-toggle {{ $isCategoryActive ? 'is-active-category' : '' }}"
                        data-category-target="{{ $catSlug }}"
                        data-default-expanded="{{ $isExpanded ? '1' : '0' }}"
                        role="button"
                        tabindex="0"
                        aria-expanded="{{ $isExpanded ? 'true' : 'false' }}">
                        <span class="d-flex align-items-center gap-1 text-truncate">
                            <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                            <span class="hide-menu text-uppercase fw-bold fs-2">{{ $categoryLabel }}</span>
                        </span>
                        <span class="category-meta d-flex align-items-center gap-1 hide-menu">
                            <span class="badge rounded-pill {{ $isCategoryActive ? 'bg-primary-subtle text-primary' : 'bg-light text-muted' }} fs-1 px-2">{{ $items->count() }}</span>
                            <i class="ti ti-chevron-down category-chevron"></i>
                        </span>
                    </li>
                    
                    @foreach($items as $menu)
                    @php
                        $menu = (array) $menu;
                        $isActive = !empty($menu['active']);
                        $searchText = strtolower(($menu['title'] ?? '') . ' ' . $categoryLabel);
                    @endphp
                    <li class="sidebar-item {{ $isActive ? 'selected' : '' }} {{ $isExpanded ? '' : 'is-collapsed-item' }}"
                        data-category-group="{{ $catSlug }}"
                        data-search-text="{{ $searchText }}">
                        <a class="sidebar-link {{ $menu['class'] ?? '' }} {{ $isActive ? 'active' : '' }}" 
                           href="{{ $menu['url'] ?? '#' }}" 
                           aria-expanded="false">
                            <span>
                                @if(str_contains($menu['icon'] ?? '', ':'))
                                    <iconify-icon icon="{{ $menu['icon'] }}" class="fs-6"></iconify-icon>
                                @else
                                    <i class="{{ $menu['icon'] ?? 'ti ti-circle' }}"></i>
                                @endif
                            </span>
                            <span class="hide-menu">{{ $menu['title'] ?? 'Untitled' }}</span>
                        </a>
                    </li>
                    @endforeach
                @endforeach

                <li id="sidebar-search-empty" class="sidebar-search-empty">
                    <i class="ti ti-search-off fs-7 d-block mb-2"></i>
                    <div class="fs-2 fw-semibold mb-2">Menu tidak ditemukan</div>
                    <button type="button" id="sidebar-search-reset-btn" class="btn btn-xs btn-outline-primary">
                        Reset Pencarian
                    </button>
                </li>
            </ul>
        </nav>
        @else
        <div class="p-3 text-center text-muted fs-2">
            Tidak ada menu yang tersedia.
        </div>
        @endif
        

        <div class="fixed-profile p-3 mx-4 mb-2 bg-secondary-subtle rounded mt-3">
            <div class="hstack gap-3">
                <div class="john-img">
                    @if(Auth::user()?->avatar)
                        <img src="{{ Auth::user()->avatar }}" class="rounded-circle" width="40" height="40" alt="user-img" />
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=0085db&color=fff" class="rounded-circle" width="40" height="40" alt="user-img" />
                    @endif
                </div>
                <div class="john-title">
                    <h6 class="mb-0 fs-3 fw-semibold">{{ Auth::user()->name ?? 'User' }}</h6>
                    <span class="fs-2 text-muted">{{ Auth::user()?->getRoleNames()?->first() ?? 'User' }}</span>
                </div>
                <button class="border-0 bg-transparent text-primary ms-auto"
                    type="button"
                    aria-label="logout"
                    data-bs-toggle="tooltip"
                    data-bs-placement="top"
                    data-bs-title="Logout"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="ti ti-power fs-6"></i>
                </button>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</aside>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('sidebar-menu-search');
    const clearBtn = document.getElementById('sidebar-menu-search-clear');
    const resetBtn = document.getElementById('sidebar-search-reset-btn');
    const emptyState = document.getElementById('sidebar-search-empty');
    const scrollArea = document.getElementById('sidebar-scroll-area');
    const categoryToggles = document.querySelectorAll('.sidebar-category-toggle');
    const menuItems = document.querySelectorAll('#sidebarnav .sidebar-item[data-category-group]');

    if (!searchInput || !scrollArea) return;

    function refreshSimpleBar() {
        if (typeof SimpleBar !== 'undefined' && SimpleBar.instances) {
            const instance = SimpleBar.instances.get(scrollArea);
            if (instance) instance.recalculate();
        }
    }

    function scrollActiveIntoView() {
        const activeLink = scrollArea.querySelector('.sidebar-link.active');
        if (!activeLink) return;

        let scrollTarget = scrollArea;
        if (typeof SimpleBar !== 'undefined' && SimpleBar.instances) {
            const instance = SimpleBar.instances.get(scrollArea);
            if (instance && typeof instance.getScrollElement === 'function') {
                scrollTarget = instance.getScrollElement();
            }
        }

        const itemTop = activeLink.offsetTop;
        const containerHeight = scrollTarget.clientHeight;
        if (itemTop > containerHeight - 80 || itemTop < scrollTarget.scrollTop) {
            scrollTarget.scrollTo({
                top: Math.max(0, itemTop - Math.floor(containerHeight / 3)),
                behavior: 'smooth'
            });
        }
    }

    function setCategoryExpanded(catSlug, expanded) {
        const toggle = document.querySelector(`.sidebar-category-toggle[data-category-target="${catSlug}"]`);
        if (!toggle) return;
        toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        document.querySelectorAll(`#sidebarnav .sidebar-item[data-category-group="${catSlug}"]`).forEach(item => {
            item.classList.toggle('is-collapsed-item', !expanded);
        });
    }

    // Toggle kategori saat diklik atau ditekan Enter/Spasi
    categoryToggles.forEach(toggle => {
        const handleToggle = () => {
            if (searchInput.value.trim() !== '') return;
            const catSlug = toggle.getAttribute('data-category-target');
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
            setCategoryExpanded(catSlug, !isExpanded);
            refreshSimpleBar();
        };

        toggle.addEventListener('click', handleToggle);
        toggle.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                handleToggle();
            }
        });
    });

    function applyMenuFilter() {
        const keyword = searchInput.value.trim().toLowerCase();
        clearBtn.style.display = keyword ? 'inline-block' : 'none';

        if (!keyword) {
            // Kembalikan state sesuai halaman yang sedang dibuka
            if (emptyState) emptyState.style.display = 'none';

            categoryToggles.forEach(toggle => {
                toggle.classList.remove('is-search-hidden');
                const catSlug = toggle.getAttribute('data-category-target');
                const defaultExpanded = toggle.getAttribute('data-default-expanded') === '1';
                setCategoryExpanded(catSlug, defaultExpanded);
            });

            menuItems.forEach(item => item.classList.remove('is-search-hidden'));
            refreshSimpleBar();
            setTimeout(scrollActiveIntoView, 80);
            return;
        }

        let totalMatches = 0;
        const matchedCategories = new Set();

        menuItems.forEach(item => {
            const haystack = item.getAttribute('data-search-text') || '';
            const isMatch = haystack.includes(keyword);
            item.classList.toggle('is-search-hidden', !isMatch);
            item.classList.remove('is-collapsed-item');
            if (isMatch) {
                totalMatches++;
                matchedCategories.add(item.getAttribute('data-category-group'));
            }
        });

        categoryToggles.forEach(toggle => {
            const catSlug = toggle.getAttribute('data-category-target');
            const hasMatch = matchedCategories.has(catSlug);
            toggle.classList.toggle('is-search-hidden', !hasMatch);
            if (hasMatch) {
                toggle.setAttribute('aria-expanded', 'true');
            }
        });

        if (emptyState) {
            emptyState.style.display = totalMatches === 0 ? 'block' : 'none';
        }
        refreshSimpleBar();
    }

    function resetSearch(refocus = false) {
        searchInput.value = '';
        applyMenuFilter();
        if (refocus) searchInput.focus();
    }

    searchInput.addEventListener('input', applyMenuFilter);
    searchInput.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            resetSearch(false);
            searchInput.blur();
        }
    });

    if (clearBtn) clearBtn.addEventListener('click', () => resetSearch(true));
    if (resetBtn) resetBtn.addEventListener('click', () => resetSearch(true));

    // Shortcut Ctrl+K atau '/' untuk langsung fokus ke pencarian menu
    document.addEventListener('keydown', function (e) {
        const tag = (document.activeElement?.tagName || '').toLowerCase();
        const isTyping = ['input', 'textarea', 'select'].includes(tag) || document.activeElement?.isContentEditable;

        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            searchInput.focus();
            searchInput.select();
        } else if (e.key === '/' && !isTyping) {
            e.preventDefault();
            searchInput.focus();
        }
    });

    // Pastikan menu aktif terlihat saat halaman selesai dimuat
    setTimeout(scrollActiveIntoView, 150);
});
</script>
@endpush