{{--
    Developed by Mohammad Rameez Imdad (Rameez Scripts)
    WhatsApp: https://wa.me/923435347417 (For Custom Projects)
    YouTube: https://www.youtube.com/@rameezimdad (Subscribe for more!)

    settings hub: section list left, section cards right
    $groups = [['id', 'title', 'info', 'icon', 'tone', 'items' => [['icon', 'name', 'info', 'url']]]]
    $filter = show the quick filter box
--}}
@push('styles')
    <link rel="stylesheet" href="{{ asset('rs/rs-hub.css') }}?v={{ filemtime(public_path('rs/rs-hub.css')) }}">
@endpush

<div class="rs-hub">
    <!-- section list -->
    <nav class="rs-hub-nav" aria-label="Sections">
        <small>Sections</small>

        @foreach ($groups as $g)
            <a href="#rs-sec-{{ $g['id'] }}" class="rs-tone-{{ $g['tone'] }}" data-sec="{{ $g['id'] }}">
                <i class="fa-solid {{ $g['icon'] }}"></i>
                <span>{{ $g['title'] }}</span>
                <em>{{ count($g['items']) }}</em>
            </a>
        @endforeach
    </nav>

    <div class="rs-hub-main">
        @if ($filter ?? false)
            <label class="rs-hub-find" for="rsHubQ">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="rsHubQ" placeholder="Find a setting: users, pipelines, tags…" autocomplete="off" aria-label="Find a setting">
            </label>
        @endif

        @foreach ($groups as $g)
            <section class="rs-hub-sec rs-tone-{{ $g['tone'] }}" id="rs-sec-{{ $g['id'] }}">
                <header>
                    <span class="rs-hub-sec-ico"><i class="fa-solid {{ $g['icon'] }}"></i></span>

                    <div>
                        <h2>{{ $g['title'] }}</h2>
                        @if ($g['info'])
                            <p>{{ $g['info'] }}</p>
                        @endif
                    </div>

                    <em>{{ count($g['items']) }} {{ count($g['items']) == 1 ? 'option' : 'options' }}</em>
                </header>

                <div class="rs-hub-grid">
                    @foreach ($g['items'] as [$ico, $name, $info, $url])
                        <a class="rs-hub-tile" href="{{ $url }}" data-find="{{ strtolower($name . ' ' . $info . ' ' . $g['title']) }}">
                            <span class="rs-hub-ico"><i class="{{ str_contains($ico, ' ') ? $ico : 'fa-solid ' . $ico }}"></i></span>

                            <span class="rs-hub-txt">
                                <strong>{{ $name }}</strong>
                                <small>{{ $info }}</small>
                            </span>

                            <i class="fa-solid fa-chevron-right rs-hub-go"></i>
                        </a>
                    @endforeach
                </div>
            </section>
        @endforeach

        <p class="rs-hub-nohit" hidden><i class="fa-solid fa-magnifying-glass"></i> No setting matches your search.</p>
    </div>
</div>

@pushOnce('scripts')
    <script>
        // filter tiles · active section in the list (delegated, survives the vue mount)
        (function () {
            var D = document;

            D.addEventListener('input', function (e) {
                if (e.target.id !== 'rsHubQ') return;
                var q = e.target.value.trim().toLowerCase(), hits = 0;
                D.querySelectorAll('.rs-hub-sec').forEach(function (sec) {
                    var n = 0;
                    sec.querySelectorAll('.rs-hub-tile').forEach(function (t) { var h = !q || t.dataset.find.indexOf(q) > -1; t.hidden = !h; n += h; });
                    sec.hidden = !n; hits += n;
                });
                D.querySelector('.rs-hub-nohit').hidden = hits > 0;
            });

            // highlight the section in view
            function spy() {
                var cur = null;
                D.querySelectorAll('.rs-hub-sec:not([hidden])').forEach(function (s) { if (s.getBoundingClientRect().top < 160) cur = s.id.replace('rs-sec-', ''); });
                cur = cur || (D.querySelector('.rs-hub-sec') || {}).id?.replace('rs-sec-', '');
                D.querySelectorAll('.rs-hub-nav a').forEach(function (a) { a.classList.toggle('active', a.dataset.sec === cur); });
            }
            addEventListener('scroll', spy, { passive: true });
            addEventListener('load', function () { setTimeout(spy, 300); });
        })();
    </script>
@endPushOnce
