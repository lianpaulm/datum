<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

test('account settings require authentication', function () {
    $this->get('/settings/profile')->assertRedirect('/login');
    $this->patch('/settings/profile')->assertRedirect('/login');
    $this->put('/settings/password')->assertRedirect('/login');
});

test('owners can update their own name and email', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();
    $this->actingAs($user)->get('/settings/profile')->assertInertia(fn (Assert $page) => $page->component('settings/Account'));
    $this->patch('/settings/profile', ['name' => 'New name', 'email' => $other->email])->assertSessionHasErrors('email');
    $this->patch('/settings/profile', ['name' => 'New name', 'email' => 'NEW@example.test'])
        ->assertSessionHasNoErrors()->assertRedirect('/settings/profile');
    $user->refresh();
    expect($user->name)->toBe('New name')->and($user->email)->toBe('new@example.test')->and($user->email_verified_at)->toBeNull();
});

test('password changes require the current password and matching confirmation', function () {
    $user = User::factory()->create();
    $fields = ['password' => 'new-password', 'password_confirmation' => 'new-password'];
    $this->actingAs($user)->put('/settings/password', ['current_password' => 'wrong', ...$fields])->assertSessionHasErrors('current_password');
    $this->put('/settings/password', ['current_password' => 'password', ...$fields, 'password_confirmation' => 'different'])->assertSessionHasErrors('password');
    $this->put('/settings/password', ['current_password' => 'password', ...$fields])->assertSessionHasNoErrors()->assertRedirect('/settings/profile');
    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();
});
