<?php

use Illuminate\Support\Facades\Route;

test('server error response hides internal details and session tokens when debug is disabled', function () {
    config()->set('app.debug', false);

    Route::get('/_test/boom', function () {
        throw new RuntimeException('secret-internal-failure-xyz');
    });

    $htmlResponse = $this->get('/_test/boom');
    $htmlResponse->assertStatus(500);
    $htmlResponse->assertDontSee('secret-internal-failure-xyz');
    $htmlResponse->assertDontSee('Session Token');
    $htmlResponse->assertDontSee('Session ID');
    $htmlResponse->assertDontSee('Input Token');

    $jsonResponse = $this->getJson('/_test/boom');
    $jsonResponse->assertStatus(500);
    $jsonResponse->assertJsonMissing(['file', 'line']);
    $jsonResponse->assertDontSee('secret-internal-failure-xyz');
});
