<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_a_visitor_can_register_as_a_regular_user(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Account aanmaken');

        $password = 'Een sterk wachtwoord';

        $this->post(route('register.store'), [
            'name' => 'Robin',
            'email' => 'robin@example.com',
            'password' => $password,
            'password_confirmation' => $password,
            'role_id' => 2,
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Je account is aangemaakt.');

        $this->get(route('login'))->assertSee('Je account is aangemaakt.');

        $user = User::where('email', 'robin@example.com')->sole();

        $this->assertSame('Robin', $user->name);
        $this->assertSame(1, $user->role_id);
        $this->assertNotSame($password, $user->password);
        $this->assertTrue(Hash::check($password, $user->password));
        $this->assertGuest();
    }

    public function test_registration_rejects_an_existing_email_and_a_mismatched_password(): void
    {
        $registeredUser = User::factory()->create();

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Robin',
            'email' => $registeredUser->email,
            'password' => 'Een sterk wachtwoord',
            'password_confirmation' => 'Een ander wachtwoord',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'email' => 'Dit e-mailadres is al geregistreerd.',
                'password' => 'De wachtwoorden komen niet overeen.',
            ])
            ->assertSessionMissing('_old_input.password')
            ->assertSessionMissing('_old_input.password_confirmation');

        $this->assertDatabaseCount('users', 1);
    }
}
