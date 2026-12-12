<?php

namespace App\Http\Controllers;

use App\Models\Gym;
use App\Models\User;
use App\Notifications\GymAlert;
use App\Support\Notifier;
use App\Support\TaclobanBarangays;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Wrong email or password.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();
        if ($user->isOwner()) {
            return redirect()->route('owner.dashboard');
        }
        if ($user->isSuperAdmin()) {
            return redirect()->route('admin.gyms.index');
        }

        return redirect()->intended(route('home'));
    }

    /** Client (player) registration */
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create($data); // role defaults to "client"

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Welcome! Your account has been created.');
    }

    /** Covered court owner (barangay / court owner) registration */
    public function showRegisterGym()
    {
        return view('auth.register-gym');
    }

    public function registerGym(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'gym_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'barangay' => ['required', Rule::in(TaclobanBarangays::all())],
            'contact_number' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:2000'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i', 'after:opening_time'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::forceCreate([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::OWNER,
            ]);

            $user->gym()->create([
                'name' => $data['gym_name'],
                'address' => $data['address'],
                'barangay' => $data['barangay'],
                'contact_number' => $data['contact_number'] ?? null,
                'description' => $data['description'] ?? null,
                'opening_time' => $data['opening_time'],
                'closing_time' => $data['closing_time'],
                'status' => Gym::PENDING,
            ]);

            return $user;
        });

        Notifier::send(
            User::where('role', User::SUPER_ADMIN)->get(),
            new GymAlert($user->gym, 'New covered court waiting for approval', $user->name . ' registered a new covered court.', route('admin.gyms.index'), 'Review covered courts')
        );

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('owner.dashboard')
            ->with('success', 'Your covered court was registered. It will appear to players after the platform admin approves it.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
