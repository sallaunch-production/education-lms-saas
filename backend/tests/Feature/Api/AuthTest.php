<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('issues a token for valid credentials', function () {
    $user = User::factory()->create();

    $token = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
        'device_name' => 'pixel',
    ])->assertOk()->json('data.token');

    $this->withToken($token)->getJson('/api/me')->assertOk();
});

it('rejects a wrong password', function () {
    $user = User::factory()->create();

    $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'wrong',
        'device_name' => 'pixel',
    ])->assertUnprocessable()->assertJsonValidationErrors('email');
});

it('revokes the current token on logout', function () {
    $user = User::factory()->create();
    $token = $user->createToken('pixel')->plainTextToken;

    $this->withToken($token)->postJson('/api/logout')->assertNoContent();

    expect($user->tokens()->count())->toBe(0);
});
