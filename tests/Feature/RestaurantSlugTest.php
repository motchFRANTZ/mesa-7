<?php

use App\Models\Restaurant;
use App\Models\User;

test('a user try to create a restaurant with a existing slug and cannot create it', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $restaurantA = Restaurant::factory()->for($userA)->create([
        'slug' => 'restaurante-a',
    ]);

    $response = $this->actingAs($userB)->post('/restaurant', $restaurantA->toArray() + [
        'slug' => 'restaurante-a',
    ]);

    $response->assertSessionHasErrors('slug');
    $this->assertDatabaseCount('restaurants', 1);
});

test('a user try to create a restaurant with capital letters in the slug and cannot create it', function () {
    $userA = User::factory()->create();

    $restaurantA = Restaurant::factory()->for($userA)->make([
        'slug' => 'Restaurante-A',
    ]);

    $response = $this->actingAs($userA)->post('/restaurant', $restaurantA->toArray());

    $response->assertSessionHasErrors('slug');
    $response->assertStatus(302);
    $this->assertDatabaseCount('restaurants', 0);
});
