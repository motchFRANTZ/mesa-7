<?php

use App\Models\Restaurant;
use App\Models\User;

test('a user try to delete my restaurant and cannot do this', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $restaurantA = Restaurant::factory()->for($userA)->create();

    $response = $this->actingAs($userB)->delete(route('restaurant.destroy', $restaurantA));

    $response->assertStatus(404);

    $this->assertModelExists($restaurantA);
});

test('I tries to delete my restaurants and this works', function () {
    $userA = User::factory()->create();

    $restaurantA = Restaurant::factory()->for($userA)->create();

    $response = $this->actingAs($userA)->delete(route('restaurant.destroy', $restaurantA));

    $response->assertRedirect(route('homepage'));

    $this->assertModelMissing($restaurantA);

});
