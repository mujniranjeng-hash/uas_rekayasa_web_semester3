<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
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
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'nik' => ['nullable', 'string', 'max:20', 'unique:pasien,nik'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pasien',
        ]);

        // Buat data pasien otomatis
        Pasien::create([
            'user_id' => $user->id,
            'nik' => $request->nik ?? '320101010101' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
            'nama_lengkap' => $user->name,
            'tanggal_lahir' => $request->tanggal_lahir ?? '1990-01-01',
            'jenis_kelamin' => $request->jenis_kelamin ?? 'L',
            'alamat' => $request->alamat ?? '-',
            'no_telp' => $request->no_telp ?? '-',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect('/pasien/dashboard');
    }
}
