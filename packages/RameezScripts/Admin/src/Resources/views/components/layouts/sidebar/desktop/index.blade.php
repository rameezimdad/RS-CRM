{{--
    Developed by Mohammad Rameez Imdad (Rameez Scripts)
    WhatsApp: https://wa.me/923435347417 (For Custom Projects)
    YouTube: https://www.youtube.com/@rameezimdad (Subscribe for more!)

    icon rail + panel (name · page search · sections), same anatomy as the PHP template sidebar
--}}
@php
    // menu key -> fa icon
    $rsIcons = [
        'dashboard' => 'fa-gauge-high', 'leads' => 'fa-filter-circle-dollar', 'quotes' => 'fa-file-invoice-dollar',
        'mail' => 'fa-envelope', 'mail.inbox' => 'fa-inbox', 'mail.draft' => 'fa-file-pen', 'mail.outbox' => 'fa-share-from-square',
        'mail.sent' => 'fa-paper-plane', 'mail.trash' => 'fa-trash-can', 'activities' => 'fa-calendar-check',
        'contacts' => 'fa-address-book', 'contacts.persons' => 'fa-user', 'contacts.organizations' => 'fa-building',
        'products' => 'fa-box', 'settings' => 'fa-gear', 'configuration' => 'fa-sliders', 'help' => 'fa-book-open',
    ];
    $rsIco = fn ($i) => isset($rsIcons[$i->getKey()]) ? 'fa-solid ' . $rsIcons[$i->getKey()] : $i->getIcon();
    $rsSystem = ['settings', 'configuration', 'help'];
    $rsItems = menu()->getItems('admin');
    $rsSections = [
        'Menu' => $rsItems->filter(fn ($i) => ! in_array($i->getKey(), $rsSystem)),
        'System' => $rsItems->filter(fn ($i) => in_array($i->getKey(), $rsSystem)),
    ];
    $rsUser = auth()->guard('user')->user();
    $rsRail = $rsItems->filter(fn ($i) => in_array($i->getKey(), ['dashboard', 'leads', 'quotes', 'mail', 'contacts']));
@endphp

<aside
    id="admin-sidebar"
    class="rs-sb max-lg:hidden"
    aria-label="Main navigation"
>
    <!-- rail: shortcuts · dark mode · account -->
    <div class="rs-rail">
        <ul class="rs-rail-list">
            @foreach ($rsRail as $menuItem)
                <li>
                    <a href="{{ $menuItem->getUrl() }}" class="{{ $menuItem->isActive() ? 'active' : '' }}" title="{{ $menuItem->getName() }}" aria-label="{{ $menuItem->getName() }}">
                        <i class="{{ $rsIco($menuItem) }}"></i>
                    </a>
                </li>
            @endforeach

            <li>
                <button type="button" class="rs-find-open" title="Search pages" aria-label="Search pages"><i class="fa-solid fa-magnifying-glass"></i></button>
            </li>
        </ul>

        <ul class="rs-rail-list rs-rail-foot">
            <li>
                <button type="button" class="rs-mode" title="Dark mode" aria-label="Dark mode"><i class="fa-solid fa-moon"></i><i class="fa-solid fa-sun"></i></button>
            </li>

            <li>
                <a href="{{ route('admin.user.account.edit') }}" class="{{ request()->routeIs('admin.user.account.*') ? 'active' : '' }}" title="My Account" aria-label="My Account"><i class="fa-solid fa-circle-user"></i></a>
            </li>

            <li>
                <a href="{{ route('admin.session.destroy') }}" class="rs-logout" title="Logout" aria-label="Logout"><i class="fa-solid fa-right-from-bracket"></i></a>
            </li>

            <li class="rs-avatar" title="{{ $rsUser?->name }}">
                @if ($rsUser?->image)
                    <img src="{{ $rsUser->image_url }}" alt="" width="30" height="30">
                @else
                    <span>{{ strtoupper(substr($rsUser?->name ?? 'A', 0, 1)) }}</span>
                @endif
            </li>
        </ul>
    </div>

    <!-- panel -->
    <div class="rs-panel">
        <div class="rs-brand">
            <img class="rs-brand-mark rs-light-only" src="{{ asset('rs/rs-mark.svg') }}" alt="" width="26" height="24">
            <img class="rs-brand-mark rs-dark-only" src="{{ asset('rs/rs-mark-dark.svg') }}" alt="" width="26" height="24">
            <strong class="rs-name">{{ config('app.name') }}</strong>

            {!! view_render_event('admin.layout.sidebar.toggle.before') !!}

            <v-sidebar-collapse></v-sidebar-collapse>

            {!! view_render_event('admin.layout.sidebar.toggle.after') !!}
        </div>

        <div class="rs-search">
            <label class="rs-find" for="rsFindQ">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="rsFindQ" placeholder="Search pages" autocomplete="off" aria-label="Search pages">
                <kbd aria-hidden="true">/</kbd>
            </label>
        </div>

        <div class="rs-scroll">
            @foreach ($rsSections as $rsTitle => $rsList)
                @continue($rsList->isEmpty())

                <div class="rs-sec">
                    <div class="rs-head">{{ $rsTitle }}</div>

                    <ul class="rs-menu">
                        @foreach ($rsList as $menuItem)
                            @php($rsKids = ! in_array($menuItem->getKey(), ['settings', 'configuration']) && $menuItem->haveChildren())

                            {{-- settings: every option right in the sidebar, grouped under small headings --}}
                            @if ($menuItem->getKey() == 'settings' && $menuItem->haveChildren())
                                @php($rsSetOpen = $menuItem->isActive())
                                <li data-find="{{ strtolower($menuItem->getName() . ' ' . $menuItem->getChildren()->flatMap(fn ($g) => $g->getChildren()->map(fn ($c) => $c->getName()))->implode(' ')) }}">
                                    <a href="{{ $menuItem->getUrl() }}" class="rs-set-toggle {{ $rsSetOpen ? 'active' : '' }}" title="{{ $menuItem->getName() }}" aria-expanded="{{ $rsSetOpen ? 'true' : 'false' }}" aria-controls="rsSetSub">
                                        <i class="{{ $rsIco($menuItem) }}"></i>
                                        <span>{{ $menuItem->getName() }}</span>
                                        <i class="fa-solid fa-chevron-down rs-caret"></i>
                                    </a>

                                    <ul class="rs-sub rs-set-sub {{ $rsSetOpen ? 'open' : '' }}" id="rsSetSub">
                                        @foreach ($menuItem->getChildren() as $rsGroup)
                                            <li class="rs-sub-head" data-find="{{ strtolower($rsGroup->getName() . ' ' . $rsGroup->getChildren()->map(fn ($c) => $c->getName())->implode(' ')) }}">{{ $rsGroup->getName() }}</li>

                                            @foreach ($rsGroup->getChildren() as $subMenuItem)
                                                <li data-find="{{ strtolower($subMenuItem->getName() . ' ' . $rsGroup->getName()) }}">
                                                    <a href="{{ $subMenuItem->getUrl() }}" class="{{ $subMenuItem->isActive() ? 'active' : '' }}" title="{{ $subMenuItem->getName() }}">
                                                        @php($rsI = config('rs_icons')[$subMenuItem->getKey()] ?? 'fa-gear')
                                                        <i class="{{ str_contains($rsI, ' ') ? $rsI : 'fa-solid ' . $rsI }}"></i>
                                                        <span>{{ $subMenuItem->getName() }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        @endforeach
                                    </ul>
                                </li>

                                @continue
                            @endif

                            <li data-find="{{ strtolower($menuItem->getName() . ($rsKids ? ' ' . $menuItem->getChildren()->map(fn ($c) => $c->getName())->implode(' ') : '')) }}">
                                <a href="{{ $menuItem->getUrl() }}" class="{{ $menuItem->isActive() ? 'active' : '' }}" title="{{ $menuItem->getName() }}">
                                    <i class="{{ $rsIco($menuItem) }}"></i>
                                    <span>{{ $menuItem->getName() }}</span>
                                    @if ($rsKids)
                                        <i class="fa-solid fa-chevron-down rs-caret"></i>
                                    @endif
                                </a>

                                {{-- sub pages open under the active parent --}}
                                @if ($rsKids)
                                    <ul class="rs-sub {{ $menuItem->isActive() ? 'open' : '' }}">
                                        @foreach ($menuItem->getChildren() as $subMenuItem)
                                            <li data-find="{{ strtolower($subMenuItem->getName()) }}">
                                                <a href="{{ $subMenuItem->getUrl() }}" class="{{ $subMenuItem->isActive() ? 'active' : '' }}" title="{{ $subMenuItem->getName() }}">
                                                    <i class="{{ $rsIco($subMenuItem) }}"></i>
                                                    <span>{{ $subMenuItem->getName() }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <small class="rs-nohit" hidden><i class="fa-solid fa-magnifying-glass"></i> No pages match</small>
        </div>
    </div>
</aside>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-sidebar-collapse-template"
    >
        <button
            type="button"
            class="rs-icon-btn"
            :title="isCollapsed
                ? '@lang('admin::app.layouts.sidebar.expand')'
                : '@lang('admin::app.layouts.sidebar.collapse')'"
            :aria-label="isCollapsed
                ? '@lang('admin::app.layouts.sidebar.expand')'
                : '@lang('admin::app.layouts.sidebar.collapse')'"
            @click="toggle"
        >
            <i class="fa-solid fa-table-columns"></i>
        </button>
    </script>

    <script type="module">
        app.component('v-sidebar-collapse', {
            template: '#v-sidebar-collapse-template',

            data() {
                return {
                    isCollapsed: {{ request()->cookie('sidebar_collapsed') ?? 0 }},
                }
            },

            methods: {
                toggle() {
                    this.isCollapsed = parseInt(this.isCollapsedCookie()) ? 0 : 1;

                    var expiryDate = new Date();

                    expiryDate.setMonth(expiryDate.getMonth() + 1);

                    document.cookie = 'sidebar_collapsed=' + this.isCollapsed + '; path=/; expires=' + expiryDate.toGMTString();

                    this.$root.$refs.appLayout.classList.toggle('sidebar-collapsed');

                    this.$root.$refs.appLayout.classList.toggle('sidebar-not-collapsed');
                },

                isCollapsedCookie() {
                    const cookies = document.cookie.split(';');

                    for (const cookie of cookies) {
                        const [name, value] = cookie.trim().split('=');

                        if (name === 'sidebar_collapsed') {
                            return value;
                        }
                    }

                    return 0;
                },
            },
        });
    </script>

    <script>
        // page search · "/" shortcut · dark mode · logout (delegated, survives the vue mount)
        (function () {
            var D = document;
            var sb = function () { return D.getElementById('admin-sidebar'); };

            function find(q) {
                var s = sb(); if (!s) return;
                q = q.trim().toLowerCase();
                var hits = 0;
                s.classList.toggle('rs-filtering', !!q);
                s.querySelectorAll('.rs-menu > li').forEach(function (li) {
                    var kids = li.querySelectorAll('.rs-sub li'), kidHit = 0;
                    kids.forEach(function (k) { var h = !q || k.dataset.find.indexOf(q) > -1; k.hidden = !h; kidHit += h; });
                    var hit = !q || li.dataset.find.indexOf(q) > -1;
                    li.hidden = !hit; hits += hit;
                    if (q && hit && !kidHit) kids.forEach(function (k) { k.hidden = false; }); // parent matched: show all its pages
                });
                s.querySelectorAll('.rs-sec').forEach(function (sec) {
                    sec.hidden = !sec.querySelector('.rs-menu > li:not([hidden])');
                });
                s.querySelector('.rs-nohit').hidden = hits > 0;
            }

            function openFind() {
                var a = D.querySelector('#app .group\\/container');
                if (a && a.classList.contains('sidebar-collapsed')) a.querySelector('.rs-icon-btn')?.click();
                setTimeout(function () { D.getElementById('rsFindQ')?.focus(); }, 30);
            }

            D.addEventListener('input', function (e) { if (e.target.id === 'rsFindQ') find(e.target.value); });

            D.addEventListener('keydown', function (e) {
                if (e.target.id === 'rsFindQ') {
                    if (e.key === 'Escape') { e.target.value = ''; find(''); e.target.blur(); }
                    if (e.key === 'Enter') { var a = sb().querySelector('.rs-menu li:not([hidden]) > a'); a && (location.href = a.href); }
                    return;
                }
                if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test(e.target.tagName) && !e.target.isContentEditable) { e.preventDefault(); openFind(); }
            });

            // settings group: open / close in place, remembered
            try { if (localStorage.getItem('rsSetOpen') === '1') D.addEventListener('DOMContentLoaded', function () { var u = D.getElementById('rsSetSub'); u && setSet(true); }); } catch (e) {}
            function setSet(on) {
                var u = D.getElementById('rsSetSub'), t = D.querySelector('.rs-set-toggle'); if (!u || !t) return;
                u.classList.toggle('open', on); t.setAttribute('aria-expanded', on ? 'true' : 'false');
                try { localStorage.setItem('rsSetOpen', on ? '1' : '0'); } catch (e) {}
            }

            D.addEventListener('click', function (e) {
                var st = e.target.closest('.rs-set-toggle');
                if (st && !D.querySelector('#app .group\\/container.sidebar-collapsed')) {
                    e.preventDefault();
                    return setSet(!D.getElementById('rsSetSub').classList.contains('open'));
                }
                if (e.target.closest('.rs-find-open')) return openFind();
                if (e.target.closest('#admin-sidebar .rs-mode')) {
                    // reuse the header toggle so cookie + logo + charts stay in step
                    var t = D.querySelector('header .icon-dark, header .icon-light');
                    return t && t.click();
                }
                if (e.target.closest('#admin-sidebar .rs-logout')) {
                    e.preventDefault();
                    D.getElementById('adminLogout')?.submit();
                }
            });
        })();
    </script>
@endPushOnce
