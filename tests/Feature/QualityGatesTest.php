<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\LazyLoadingViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Tests\TestCase;

class QualityGatesTest extends TestCase
{
    use RefreshDatabase;

    public function test_prevent_lazy_loading_is_enabled_outside_production(): void
    {
        $this->assertTrue(Model::preventsLazyLoading());

        $u1 = User::factory()->create();
        $u2 = User::factory()->create();
        Guru::create(['user_id' => $u1->id, 'nip_nuptk' => '111111', 'nama' => 'Guru Satu']);
        Guru::create(['user_id' => $u2->id, 'nip_nuptk' => '222222', 'nama' => 'Guru Dua']);

        $gurus = Guru::all();

        $this->expectException(LazyLoadingViolationException::class);
        $gurus->first()->user;
    }

    public function test_eager_loaded_collection_does_not_violate_lazy_loading(): void
    {
        $u1 = User::factory()->create();
        $u2 = User::factory()->create();
        Guru::create(['user_id' => $u1->id, 'nip_nuptk' => '111111', 'nama' => 'Guru Satu']);
        Guru::create(['user_id' => $u2->id, 'nip_nuptk' => '222222', 'nama' => 'Guru Dua']);

        $gurus = Guru::with('user')->get();

        $this->assertSame($u1->email, $gurus->first()->user->email);
    }

    public function test_password_defaults_enforce_min_8_letters_and_numbers(): void
    {
        $validatorWeak = Validator::make(
            ['password' => 'abcdefgh'],
            ['password' => ['required', Password::defaults()]]
        );
        $this->assertTrue($validatorWeak->fails());

        $validatorStrong = Validator::make(
            ['password' => 'Abcdefg1'],
            ['password' => ['required', Password::defaults()]]
        );
        $this->assertFalse($validatorStrong->fails());
    }
}
