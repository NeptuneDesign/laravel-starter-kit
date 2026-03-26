<?php

use App\Models\User;

use function Pest\Laravel\get;
use function Pest\Laravel\post;

use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Notifications\ResetPassword;

test('La page de réinitialisation du mot de passe peut être affichée', function () {
    $response = get(route('password.request'));

    $response->assertOk();
});

test('Un lien de réinitialisation du mot de passe peut être demandé', function () {
    Notification::fake();

    $user = User::factory()->create();

    post(route('password.request'), ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class);
});

test('La page de nouveau mot de passe peut être affichée', function () {
    Notification::fake();

    $user = User::factory()->create();

    post(route('password.request'), ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
        $response = get(route('password.reset', $notification->token));

        $response->assertOk();

        return true;
    });
});

test('Le mot de passe peut être réinitialisé avec un token valide', function () {
    Notification::fake();

    $user = User::factory()->create();

    post(route('password.request'), ['email' => $user->email]);

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        $response = post(route('password.update'), [
            'token' => $notification->token,
            'email' => $user->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasNoErrors()->assertRedirect(route('login', absolute: false));

        return true;
    });
});
