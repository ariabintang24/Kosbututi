<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Spatie\Permission\Models\Role; 

class RegisteredUserController extends Controller
{
    /**
     * Show registration form
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Store a new user after validation
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone_number'   => ['required', 'string', 'max:20'],
            'address'        => ['required', 'string', 'max:255'],
            'gender'         => ['required', 'in:male,female'],
            'marital_status' => ['required', 'in:single,married'],
            'password'       => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'phone_number'   => $request->phone_number,
            'address'        => $request->address,
            'gender'         => $request->gender,
            'marital_status' => $request->marital_status,
            'is_active'      => true, // default active after registration
            'password'       => Hash::make($request->password),
        ]);

        // $role = Role::firstOrCreate(['name' => 'customer']);
        // $user->assignRole($role);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('booking.index');
    }
}
