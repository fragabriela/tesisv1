<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_change_own_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('Anterior123')]);

        $response = $this->actingAs($user)->put(route('perfil.password.update'), [
            'current_password' => 'Anterior123',
            'password' => 'NuevaClave456',
            'password_confirmation' => 'NuevaClave456',
        ]);

        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('NuevaClave456', $user->fresh()->password));
    }

    public function test_current_password_must_be_correct(): void
    {
        $user = User::factory()->create(['password' => Hash::make('Anterior123')]);

        $response = $this->actingAs($user)->from(route('perfil.password.edit'))->put(route('perfil.password.update'), [
            'current_password' => 'Equivocada123',
            'password' => 'NuevaClave456',
            'password_confirmation' => 'NuevaClave456',
        ]);

        $response->assertRedirect(route('perfil.password.edit'));
        $response->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('Anterior123', $user->fresh()->password));
    }
}
