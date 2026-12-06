<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Volt\Volt;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $component = Volt::test('profile.update-password-form')
            ->set('current_password', 'password')
            ->set('password', 'NewPassword123')
            ->set('password_confirmation', 'NewPassword123')
            ->call('updatePassword');

        $component
            ->assertHasNoErrors()
            ->assertNoRedirect();

        $this->assertTrue(Hash::check('NewPassword123', $user->refresh()->password));
    }

    public function test_correct_password_must_be_provided_to_update_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $component = Volt::test('profile.update-password-form')
            ->set('current_password', 'wrong-password')
            ->set('password', 'NewPassword123')
            ->set('password_confirmation', 'NewPassword123')
            ->call('updatePassword');

        $component
            ->assertHasErrors(['current_password'])
            ->assertNoRedirect();
    }

    public function test_weak_password_without_numbers_or_letters_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        Volt::test('profile.update-password-form')
            ->set('current_password', 'password')
            ->set('password', 'onlyletters')
            ->set('password_confirmation', 'onlyletters')
            ->call('updatePassword')
            ->assertHasErrors(['password']);

        Volt::test('profile.update-password-form')
            ->set('current_password', 'password')
            ->set('password', '12345678')
            ->set('password_confirmation', '12345678')
            ->call('updatePassword')
            ->assertHasErrors(['password']);
    }
}
