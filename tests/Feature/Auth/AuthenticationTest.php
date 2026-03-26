<?php

use App\Models\User;

use function Pest\Laravel\get;
use function Pest\Laravel\post;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertGuest;
use function Pest\Laravel\assertAuthenticated;

test('La page de connexion peut être affichée', function () {
    $response = get(route('login'));

    $response->assertOk();
});

test('Les utilisateurs peuvent se connecter via la page de connexion', function () {
    $user = User::factory()->create();

    $response = post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertSessionHasNoErrors()->assertRedirect(route('home', absolute: false));

    assertAuthenticated();
});

test('Les utilisateurs ne peuvent pas se connecter avec un mot de passe invalide', function () {
    $user = User::factory()->create();

    $response = post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrorsIn('email');

    assertGuest();
});

test('Les utilisateurs peuvent se déconnecter', function () {
    $user = User::factory()->create();

    $response = actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));

    assertGuest();
});
