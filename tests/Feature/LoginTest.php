<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['cache.limiter' => 'array']);
    }

    public function test_a_registered_user_can_log_in_and_log_out(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Inloggen')
            ->assertSee(route('register'))
            ->assertSee('Account aanmaken');

        $password = 'Een sterk wachtwoord';
        $account = ['email' => 'robin@example.com', 'password' => $password];

        $this->post(route('register.store'), [
            ...$account,
            'name' => 'Robin',
            'password_confirmation' => $password,
        ])->assertRedirect(route('login'));

        $this->post(route('login.store'), $account)->assertRedirect(route('home'));

        $this->app['auth']->forgetGuards();
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Je bent ingelogd als Robin.')
            ->assertSee('Uitloggen');

        $this->assertAuthenticatedAs(User::where('email', $account['email'])->sole());

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->app['auth']->forgetGuards();
        $this->assertGuest();
        $this->get(route('home'))->assertRedirect(route('login'));
    }

    public function test_an_incorrect_password_does_not_log_the_user_in(): void
    {
        $user = User::factory()->create();

        $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Verkeerd wachtwoord',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Het e-mailadres of wachtwoord is onjuist.'])
            ->assertSessionMissing('_old_input.password');

        $this->assertGuest();
    }

    public function test_repeated_failed_attempts_temporarily_block_login(): void
    {
        $password = 'Een sterk wachtwoord';
        $user = User::factory()->create(['password' => $password]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson(route('login.store'), [
                'email' => $user->email,
                'password' => 'Verkeerd wachtwoord',
            ])->assertUnprocessable();
        }

        $this->postJson(route('login.store'), [
            'email' => $user->email,
            'password' => $password,
        ])->assertUnprocessable()->assertJsonPath('errors.email.0', fn (string $message) => str_starts_with($message, 'Te veel inlogpogingen.'));

        $this->assertGuest();
    }
}
