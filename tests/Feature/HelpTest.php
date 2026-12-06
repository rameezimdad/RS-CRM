<?php

it('shows the user guide to an authenticated admin', function () {
    $admin = getDefaultAdmin();

    test()->actingAs($admin)
        ->get(route('admin.help.index'))
        ->assertOk()
        ->assertSee('The sales flow', false)
        ->assertSee('First-time setup', false)
        ->assertSee('Every page explained', false)
        ->assertSee('wa.me/923435347417', false);
});
