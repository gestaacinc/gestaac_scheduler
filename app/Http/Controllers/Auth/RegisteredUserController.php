<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Spatie\Permission\Models\Role;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Create user + ensure default role inside a transaction
        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => trim($data['name']),
                'email'    => strtolower($data['email']),
                'password' => Hash::make($data['password']),
            ]);

            // Ensure the STUDENT role exists, then assign
            Role::findOrCreate('STUDENT', 'web');
            $user->assignRole('STUDENT');

            return $user;
        });

        event(new Registered($user));

        // Auto-login the new user
        Auth::login($user);

        // Future-proof redirect: staff -> /admin, students -> /dashboard
        if ($user->hasAnyRole(['ADMIN', 'FINANCE_REVIEWER', 'REGISTRAR'])) {
            return redirect()->intended(route('admin.index'));
        }

        return redirect()->intended(route('dashboard'));
    }
}
