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

test('a user try to update the slug restaurant with a existing slug (from other resturant)', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $restaurantA = Restaurant::factory()->for($userA)->create([
        'slug' => 'restaurante-a',
    ]);
    $restaurantB = Restaurant::factory()->for($userB)->create([
        'slug' => 'restaurante-b',
    ]);

    $response = $this->actingAs($userB)->patch(route('restaurant.update', $restaurantB->slug), [
        'slug' => 'restaurante-a',
    ] + $restaurantB->toArray());

    $response->assertSessionHasErrors('slug');
    $this->assertDatabaseHas('restaurants', [
        'id' => $restaurantB->id,
        'slug' => 'restaurante-b',
    ]);
});

test('a user try to edit only the phone number of his restaurant an he can do it', function () {
    $userA = User::factory()->create();

    $restaurantA = Restaurant::factory()->for($userA)->create();

    $response = $this->actingAs($userA)->patch(route('restaurant.update', $restaurantA->slug), [
        'phone' => '51995237128',
    ] + $restaurantA->toArray());

    $this->assertDatabaseHas('restaurants', [
        'id' => $restaurantA->id,
        'slug' => $restaurantA->slug,
        'phone' => '51995237128',
    ]);
});

test('a user try to update a restaurant with capital letters in the slug and cannot update it', function () {
    $userA = User::factory()->create();

    $restaurantA = Restaurant::factory()->for($userA)->create([
        'slug' => 'restaurant-a',
    ]);

    $response = $this->actingAs($userA)->patch(route('restaurant.update', $restaurantA->slug), [
        'slug' => 'Restaurante-A',
    ] + $restaurantA->toArray());

    $response->assertSessionHasErrors('slug');
    $this->assertDatabaseHas('restaurants', [
        'id' => $restaurantA->id,
        'slug' => $restaurantA->slug,
    ]);
});
