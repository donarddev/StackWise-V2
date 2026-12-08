<?php

use App\Models\User;

test('the home page hero uses the decision support landing layout', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('app-canvas', false)
        ->assertSee('Decision Support System', false)
        ->assertSee('Intelligence Overview', false)
        ->assertSee('Live rules', false)
        ->assertSee('rounded-[2rem]', false)
        ->assertSee('rounded-full', false)
        ->assertDontSee('m4 11 8-7 8 7', false)
        ->assertSee('ui-card', false)
        ->assertSee('sw-float', false)
        ->assertSee('sw-icon-float', false)
        ->assertSee('palette-backdrop', false);
});

test('the login page uses the shared field and action styles', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('app-canvas', false)
        ->assertSee('ui-input', false)
        ->assertSee('ui-label', false)
        ->assertSee('ui-button-primary', false)
        ->assertSee('ui-button-secondary', false);
});

test('the about page stays on the shared canvas', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertSee('app-canvas', false)
        ->assertSee('ui-card', false)
        ->assertDontSee('palette-backdrop', false)
        ->assertDontSee('blur-3xl', false);
});

test('documentation uses the shared card field and action styles', function () {
    $this->get(route('documentation.index'))
        ->assertOk()
        ->assertSee('ui-card', false)
        ->assertSee('ui-input', false)
        ->assertSee('ui-button-primary', false)
        ->assertSee('ui-nav-link', false)
        ->assertSee('sw-icon-float', false)
        ->assertSee('palette-backdrop', false);
});

test('workspace pages use the shared card field and action styles', function () {
    $user = User::factory()->create();

    $pages = [
        route('dashboard'),
        route('recommendation.create'),
        route('recommendation.history'),
        route('chatbot.index'),
    ];

    foreach ($pages as $page) {
        $this->actingAs($user)
            ->get($page)
            ->assertOk()
            ->assertSee('app-canvas', false)
            ->assertSee('ui-card', false)
            ->assertSee('ui-button-primary', false)
            ->assertSee('ui-button-secondary', false)
            ->assertSee('palette-backdrop', false);
    }
});

test('recommendation create and history forms use the shared field style', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('recommendation.create'))
        ->assertOk()
        ->assertSee('ui-input', false)
        ->assertSee('ui-label', false);

    $this->actingAs($user)
        ->get(route('recommendation.history'))
        ->assertOk()
        ->assertSee('ui-input', false)
        ->assertSee('ui-label', false);

    $this->actingAs($user)
        ->get(route('chatbot.index'))
        ->assertOk()
        ->assertSee('ui-input', false)
        ->assertSee('ui-label', false);
});
