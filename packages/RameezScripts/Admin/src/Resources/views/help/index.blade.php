{{--
    Developed by Mohammad Rameez Imdad (Rameez Scripts)
    WhatsApp: https://wa.me/923435347417 (For Custom Projects)
    YouTube: https://www.youtube.com/@rameezimdad (Subscribe for more!)

    user guide — how the software works, page by page
--}}
@php
    $go = fn ($n, $p = []) => Route::has($n) ? route($n, $p) : null; // only real routes

    $flow = [
        ['fa-bullseye', 'Lead comes in', 'Added by hand, from a web form, an email or an import.'],
        ['fa-address-book', 'Contact linked', 'Every lead belongs to a person, and the person to an organization.'],
        ['fa-diagram-next', 'Moves through stages', 'Drag it along the pipeline as the deal grows: New, Follow up, Prospect, Negotiation.'],
        ['fa-file-invoice-dollar', 'Quote sent', 'Build a quote with products, quantity, price, discount and tax.'],
        ['fa-trophy', 'Won or Lost', 'Close the lead. Won adds to revenue, Lost keeps the reason for later.'],
    ];

    $setup = [
        ['fa-users', 'Add your team', 'Create users, give each one a role and put them in groups.', $go('admin.settings.users.index'), 'Settings › Users'],
        ['fa-user-shield', 'Set what each role can do', 'A role decides which pages a user may view, add, edit or delete.', $go('admin.settings.roles.index'), 'Settings › Roles'],
        ['fa-diagram-project', 'Shape your pipeline', 'Name the stages your deals pass through and the win chance of each.', $go('admin.settings.pipelines.index'), 'Settings › Pipelines'],
        ['fa-tags', 'Add sources and types', 'Sources say where a lead came from (Website, Referral). Types say what it is.', $go('admin.settings.sources.index'), 'Settings › Sources'],
        ['fa-box', 'Add your products', 'Products are picked inside leads and quotes, so prices stay the same everywhere.', $go('admin.products.index'), 'Products'],
    ];

    $pages = [
        [
            'icon' => 'fa-gauge-high', 'title' => 'Dashboard', 'url' => $go('admin.dashboard.index'),
            'what' => 'Your sales at a glance for the dates you pick.',
            'how' => [
                'Pick a date range at the top right; every box and chart follows it.',
                'Won and Lost revenue, average lead value, total leads, quotes, persons and organizations.',
                'Charts show open leads by stage, revenue by source and type, and top products and persons.',
                'Export PDF saves the dashboard as a report.',
            ],
        ], [
            'icon' => 'fa-filter-circle-dollar', 'title' => 'Leads', 'url' => $go('admin.leads.index'),
            'what' => 'Every deal you are working on, from first contact to close.',
            'how' => [
                'Create Lead: title, value, source, type, the person and the owner (sales person).',
                'Kanban view: drag a card from one stage to the next. List view: search, filter and bulk actions.',
                'Open a lead to add notes, calls, meetings, emails, files, products and quotes on one screen.',
                'Move it to Won or Lost to close it; Lost asks for a reason.',
            ],
        ], [
            'icon' => 'fa-file-invoice-dollar', 'title' => 'Quotes', 'url' => $go('admin.quotes.index'),
            'what' => 'Price offers you send to a customer.',
            'how' => [
                'Create Quote: subject, the person, the linked lead and the valid-until date.',
                'Add product lines with quantity, price, discount and tax; totals add up by themselves.',
                'Billing and shipping address are kept on the quote.',
                'Print or download the quote as a PDF to send it.',
            ],
        ], [
            'icon' => 'fa-envelope', 'title' => 'Mail', 'url' => $go('admin.mail.index', ['route' => 'inbox']),
            'what' => 'Your email inside the CRM, tied to leads and people.',
            'how' => [
                'Inbox, Draft, Outbox, Sent and Trash work like any mail box.',
                'Compose Mail sends from the CRM, with file attachments.',
                'Link an email to a lead or a person, so the whole conversation sits on that record.',
                'Incoming mail needs the IMAP account in Configuration › Email first.',
            ],
        ], [
            'icon' => 'fa-calendar-check', 'title' => 'Activities', 'url' => $go('admin.activities.index'),
            'what' => 'Calls, meetings and lunches: your to-do list for every deal.',
            'how' => [
                'Add an activity from a lead or here: type, title, date and time, and who takes part.',
                'Switch between the list and the calendar to plan your week.',
                'Mark an activity as done once it happens.',
            ],
        ], [
            'icon' => 'fa-address-book', 'title' => 'Contacts', 'url' => $go('admin.contacts.persons.index'),
            'what' => 'The people and companies you sell to.',
            'how' => [
                'Persons: name, emails, phone numbers, job title and their organization.',
                'Organizations: company name and address; all its people are listed under it.',
                'Open a person to see every lead, activity, email and quote linked to them.',
            ],
        ], [
            'icon' => 'fa-box', 'title' => 'Products', 'url' => $go('admin.products.index'),
            'what' => 'What you sell, with price and stock.',
            'how' => [
                'Add name, SKU, description, price and quantity.',
                'Stock can sit in several warehouses and locations (Settings › Warehouses).',
                'Products added to a lead or a quote take their price from here.',
            ],
        ], [
            'icon' => 'fa-gear', 'title' => 'Settings', 'url' => $go('admin.settings.index'),
            'what' => 'Everything the admin sets up once.',
            'how' => [
                'Users, Groups and Roles: who works in the CRM and what each person may do.',
                'Pipelines, Sources and Types: how leads are sorted.',
                'Attributes add your own fields to leads, persons, organizations, products and quotes.',
                'Email Templates, Workflows and Webhooks automate the repeat work; Web Forms put a lead form on your website; Tags label records.',
            ],
        ], [
            'icon' => 'fa-sliders', 'title' => 'Configuration', 'url' => $go('admin.configuration.index'),
            'what' => 'App-wide options.',
            'how' => [
                'General: language, logo and favicon, brand colour, menu, dashboard and notifications.',
                'Email: the IMAP account the CRM reads incoming mail from.',
                'Magic AI: the AI options (they need your own API key).',
                'Change a value and press Save; it applies to everyone.',
            ],
        ],
    ];

    $tips = [
        ['fa-magnifying-glass', 'Ctrl + K', 'Search leads, quotes, persons, organizations and products from anywhere.'],
        ['fa-plus', '+ button', 'Quick-add a lead, person, organization, product, quote or user without leaving the page.'],
        ['fa-keyboard', '/ key', 'Jumps to Search pages in the sidebar.'],
        ['fa-table-columns', 'Sidebar button', 'Folds the sidebar to icons for more room.'],
        ['fa-moon', 'Dark mode', 'The moon icon in the header or the sidebar switches the theme.'],
        ['fa-bell', 'Bell', 'Shows what changed on your leads and activities.'],
    ];
@endphp

<x-admin::layouts>
    <x-slot:title>
        User Guide
    </x-slot>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('rs/rs-guide.css') }}?v={{ filemtime(public_path('rs/rs-guide.css')) }}">
    @endpush

    {!! view_render_event('admin.help.index.before') !!}

    <div class="rs-guide">
        <!-- hero -->
        <section class="rg-hero">
            <span class="rg-hero-ico"><i class="fa-solid fa-book-open"></i></span>
            <div>
                <h1>How {{ config('app.name') }} works</h1>
                <p>A short guide to every page: what it is for, and how to use it from the first lead to the closed deal.</p>
            </div>
        </section>

        <!-- flow -->
        <section class="rg-sec">
            <h2><i class="fa-solid fa-route"></i> The sales flow</h2>
            <ol class="rg-flow">
                @foreach ($flow as $i => [$ico, $t, $d])
                    <li>
                        <span class="rg-flow-ico"><i class="fa-solid {{ $ico }}"></i></span>
                        <small>Step {{ $i + 1 }}</small>
                        <strong>{{ $t }}</strong>
                        <p>{{ $d }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        <!-- first-time setup -->
        <section class="rg-sec">
            <h2><i class="fa-solid fa-list-check"></i> First-time setup (admin)</h2>
            <div class="rg-steps">
                @foreach ($setup as $i => [$ico, $t, $d, $url, $where])
                    <div class="rg-step">
                        <span class="rg-num">{{ $i + 1 }}</span>
                        <div class="rg-step-body">
                            <strong><i class="fa-solid {{ $ico }}"></i> {{ $t }}</strong>
                            <p>{{ $d }}</p>
                        </div>
                        @if ($url)
                            <a class="rg-link" href="{{ $url }}"><i class="fa-solid fa-arrow-up-right-from-square"></i> {{ $where }}</a>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        <!-- every page -->
        <section class="rg-sec">
            <h2><i class="fa-solid fa-table-cells-large"></i> Every page explained</h2>
            <div class="rg-cards">
                @foreach ($pages as $pg)
                    <article class="rg-card">
                        <header>
                            <span class="rg-card-ico"><i class="fa-solid {{ $pg['icon'] }}"></i></span>
                            <div>
                                <h3>{{ $pg['title'] }}</h3>
                                <p>{{ $pg['what'] }}</p>
                            </div>
                        </header>
                        <ul>
                            @foreach ($pg['how'] as $h)
                                <li><i class="fa-solid fa-check"></i> {{ $h }}</li>
                            @endforeach
                        </ul>
                        @if ($pg['url'])
                            <a class="rg-open" href="{{ $pg['url'] }}">Open {{ $pg['title'] }} <i class="fa-solid fa-arrow-right"></i></a>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>

        <!-- access -->
        <section class="rg-sec">
            <h2><i class="fa-solid fa-user-shield"></i> Who sees what</h2>
            <div class="rg-access">
                <div><strong><i class="fa-solid fa-crown"></i> Role</strong><p>Decides the pages and buttons a user gets: view, create, edit, delete. Set it in Settings › Roles.</p></div>
                <div><strong><i class="fa-solid fa-earth-asia"></i> Global view</strong><p>The user sees every lead, contact and activity in the CRM.</p></div>
                <div><strong><i class="fa-solid fa-people-group"></i> Group view</strong><p>The user sees only records owned by people in the same groups.</p></div>
                <div><strong><i class="fa-solid fa-user"></i> Individual view</strong><p>The user sees only the records they own.</p></div>
            </div>
        </section>

        <!-- tips -->
        <section class="rg-sec">
            <h2><i class="fa-solid fa-lightbulb"></i> Handy shortcuts</h2>
            <div class="rg-tips">
                @foreach ($tips as [$ico, $k, $d])
                    <div class="rg-tip">
                        <span><i class="fa-solid {{ $ico }}"></i></span>
                        <div><strong>{{ $k }}</strong><p>{{ $d }}</p></div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- contact -->
        <section class="rg-contact">
            <div>
                <h2><i class="fa-solid fa-handshake"></i> Let's Work Together</h2>
                <p>Need a change, a new module or help with setup?</p>
            </div>
            <div class="rg-contact-links">
                <a href="https://wa.me/923435347417" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp: https://wa.me/923435347417</a>
                <a href="mailto:Contact@rameezscripts.com"><i class="fa-solid fa-envelope"></i> Email: Contact@rameezscripts.com</a>
            </div>
        </section>
    </div>

    {!! view_render_event('admin.help.index.after') !!}
</x-admin::layouts>
