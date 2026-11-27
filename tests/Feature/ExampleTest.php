<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('"revision":', false);
    $response->assertSee('"component":"web.themes.default.views.modules.home.landing"', false);
    $response->assertDontSee('"component":{', false);
});
