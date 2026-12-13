<?php

use App\Models\Restaurant;
use App\Models\User;

test('a user can create a category without sort_order', function () {
    $userA = User::factory()->create();
    $restaurantA = Restaurant::factory()->for($userA)->create();

    $response = $this->actingAs($userA)->from(route('categories.create', [$restaurantA]))->post(route('categories.store', [$restaurantA]), [
        'name' => 'Teste Categoria',
        'sort_order' => '',
    ]);

    $response->assertRedirect(route('categories.create', $restaurantA));

    $this->assertDatabaseHas('categories', [
        'restaurant_id' => $restaurantA->id,
        'name' => 'Teste Categoria',
    ]);
});
