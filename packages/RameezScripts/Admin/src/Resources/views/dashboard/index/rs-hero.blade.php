{{--
    Developed by Mohammad Rameez Imdad (Rameez Scripts)
    WhatsApp: https://wa.me/923435347417 (For Custom Projects)
    YouTube: https://www.youtube.com/@rameezimdad (Subscribe for more!)

    hero card (won revenue for the picked dates) + quick-action tiles
--}}
@php
    $rsActs = array_filter([
        bouncer()->hasPermission('leads.create') ? ['fa-filter-circle-dollar', 'New Lead', route('admin.leads.create')] : null,
        bouncer()->hasPermission('quotes.create') ? ['fa-file-invoice-dollar', 'New Quote', route('admin.quotes.create')] : null,
        bouncer()->hasPermission('contacts.persons.create') ? ['fa-user-plus', 'Add Person', route('admin.contacts.persons.create')] : null,
        bouncer()->hasPermission('activities') ? ['fa-calendar-check', 'Activities', route('admin.activities.index')] : null,
    ]);
@endphp

<v-rs-dash-hero>
    <div class="rs-hero rs-hero-wait"></div>
</v-rs-dash-hero>

@if ($rsActs)
    <!-- quick actions -->
    <div class="rs-quick">
        @foreach ($rsActs as [$ico, $label, $url])
            <a href="{{ $url }}"><i class="fa-solid {{ $ico }}"></i><span>{{ $label }}</span></a>
        @endforeach
    </div>
@endif

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-rs-dash-hero-template"
    >
        <div class="rs-hero">
            <div class="rs-hero-top">
                <img src="{{ asset('rs/rs-mark-white.svg') }}" alt="" width="30" height="27">
                <i class="fa-solid fa-chart-line"></i>
            </div>

            <strong class="rs-hero-name">{{ config('app.name') }}</strong>

            <div class="rs-hero-foot">
                <div>
                    <small>Won revenue</small>
                    <b v-if="! isLoading">@{{ won }}</b>
                    <span class="rs-hero-skel" v-else></span>
                </div>

                <dl v-if="! isLoading">
                    <div><dt>Lost</dt><dd>@{{ lost }}</dd></div>
                    <div><dt>Change</dt><dd>@{{ change }}</dd></div>
                </dl>
            </div>
        </div>
    </script>

    <script type="module">
        app.component('v-rs-dash-hero', {
            template: '#v-rs-dash-hero-template',

            data() {
                return { isLoading: true, s: null };
            },

            computed: {
                won() { return this.s?.total_won_revenue?.formatted_total ?? '0'; },
                lost() { return this.s?.total_lost_revenue?.formatted_total ?? '0'; },
                change() {
                    const p = parseFloat(this.s?.total_won_revenue?.progress ?? 0);

                    return (p > 0 ? '+' : '') + p.toFixed(1) + '%';
                },
            },

            mounted() {
                this.getStats({});

                this.$emitter.on('reporting-filter-updated', this.getStats);
            },

            methods: {
                // same stats call as the revenue card
                getStats(filters) {
                    this.isLoading = true;

                    this.$axios.get("{{ route('admin.dashboard.stats') }}", { params: { ...filters, type: 'revenue-stats' } })
                        .then(r => { this.s = r.data.statistics; this.isLoading = false; })
                        .catch(() => { this.isLoading = false; });
                },
            },
        });
    </script>
@endPushOnce
