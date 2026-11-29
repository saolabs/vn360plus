<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('"revision":', false);
    $response->assertSee('"component":"web.themes.default.views.modules.home.community"', false);
    $response->assertDontSee('"component":{', false);
});
