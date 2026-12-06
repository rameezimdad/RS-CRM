{{--
    Developed by Mohammad Rameez Imdad (Rameez Scripts)
    WhatsApp: https://wa.me/923435347417 (For Custom Projects)
    YouTube: https://www.youtube.com/@rameezimdad (Subscribe for more!)
--}}
@php
    // menu key -> fa icon / section look
    $rsIco = config('rs_icons');
    $rsSec = [
        'settings.user' => ['fa-users-gear', 'blue'], 'settings.lead' => ['fa-filter-circle-dollar', 'orange'],
        'settings.inventory' => ['fa-boxes-stacked', 'teal'], 'settings.automation' => ['fa-robot', 'cyan'],
        'settings.other_settings' => ['fa-sliders', 'slate'],
    ];

    $groups = [];

    foreach (menu()->getAdminMenuByKey('settings')->getChildren() as $setting) {
        [$icon, $tone] = $rsSec[$setting->getKey()] ?? ['fa-gear', 'slate'];

        $groups[] = [
            'id' => \Illuminate\Support\Str::slug($setting->getKey()),
            'title' => $setting->getName(),
            'info' => $setting->getInfo(),
            'icon' => $icon,
            'tone' => $tone,
            'items' => $setting->getChildren()->map(fn ($c) => [$rsIco[$c->getKey()] ?? 'fa-gear', $c->getName(), $c->getInfo(), $c->getUrl()])->values()->all(),
        ];
    }
@endphp

<x-admin::layouts>
    <!-- Title of the page. -->
    <x-slot:title>
        @lang('admin::app.settings.title')
    </x-slot>

    <!-- Heading of the page -->
    <div class="rs-hub-head">
        <div>
            <x-admin::breadcrumbs name="settings" />

            <h1>@lang('admin::app.settings.title')</h1>
            <p>Set up your team, your sales pipeline and the work that runs by itself.</p>
        </div>
    </div>

    @include('admin::rs-hub', ['groups' => $groups, 'filter' => true])
</x-admin::layouts>
