<?php

use App\Models\User;

test('a guest when opening the site redirecting to login url', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});

test('a logged-in user when opening the site redirecting to homepage url', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/');

    $response->assertRedirect(route('homepage'));
});
