<?php

use App\Models\Category;
use App\Models\Restaurant;
use App\Models\User;

test('a user try to edit (update) my category and cannot do this', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $restaurantA = Restaurant::factory()->for($userA)->create();
    $categoryA = Category::factory()->for($restaurantA)->create();

    $response = $this->actingAs($userB)->put(
        route('categories.update', [$restaurantA, $categoryA]),
        [
            'name' => 'Categoria alterada pelo usuário B',
        ]
    );

    $this->assertDatabaseHas('categories', [
        'id' => $categoryA->id,
        'name' => $categoryA->name,
    ]);

    $response->assertStatus(404);
});

test('a user try to edit (update) my category with the ID and cannot do this', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $restaurantA = Restaurant::factory()->for($userA)->create();
    $restaurantB = Restaurant::factory()->for($userB)->create();

    $categoryA = Category::factory()->for($restaurantA)->create();

    $response = $this->actingAs($userB)->put(
        route('categories.update', [$restaurantB, $categoryA]),
        [
            'name' => 'Categoria alterada pelo usuário B',
        ]
    );

    $this->assertDatabaseHas('categories', [
        'id' => $categoryA->id,
        'name' => $categoryA->name,
    ]);

    $response->assertStatus(404);
});
