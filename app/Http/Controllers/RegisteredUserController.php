<?php

namespace App\Http\Controllers;

use App\Models\User;
use Closure;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.registreren');
    }

    public function store(Request $request): RedirectResponse
    {
        $duplicateEmailMessage = 'Dit e-mailadres is al geregistreerd.';
        $validated = $request->validate([
            'name' => ['bail', 'required', 'string', 'max:100'],
            'email' => ['bail', 'required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'bail',
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
                function (string $attribute, string $value, Closure $fail): void {
                    if (config('hashing.driver') === 'bcrypt' && (strlen($value) > min(72, config('hashing.bcrypt.limit') ?? 72) || str_contains($value, "\0"))) {
                        $fail('Gebruik een wachtwoord van maximaal 72 bytes zonder nultekens.');
                    }
                },
            ],
        ], [
            'name.required' => 'Vul je naam in.',
            'name.max' => 'Gebruik maximaal 100 tekens voor je naam.',
            'email.required' => 'Vul je e-mailadres in.',
            'email.email' => 'Vul een geldig e-mailadres in.',
            'email.max' => 'Gebruik maximaal 255 tekens voor je e-mailadres.',
            'email.unique' => $duplicateEmailMessage,
            'password.required' => 'Vul een wachtwoord in.',
            'password.min' => 'Gebruik minimaal 8 tekens voor je wachtwoord.',
            'password.max' => 'Gebruik maximaal 255 tekens voor je wachtwoord.',
            'password.confirmed' => 'De wachtwoorden komen niet overeen.',
        ]);

        $roleId = DB::table('roles')->where('name', 'user')->value('id');
        abort_if($roleId === null, 503, 'Registreren is tijdelijk niet beschikbaar.');

        $user = new User($validated);
        $user->role_id = $roleId;

        try {
            $user->save();
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['email' => $duplicateEmailMessage]);
        }

        return to_route('login')->with('status', 'Je account is aangemaakt.');
    }
}
