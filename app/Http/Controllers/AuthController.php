<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Database\Seeders\UserSeeder;

class AuthController extends Controller
{
    public function login()
    {
        // Agar petugas tidak perlu manual `php artisan db:seed`
        // Seeder akan dijalankan hanya jika user admin belum ada.
        $adminEmail = 'aura@gmail.com';
        if (!User::where('email', $adminEmail)->exists()) {
            (new UserSeeder())->run();
        }

        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('name', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            session([
                'login' => true,
                'user' => $user->name
            ]);

            return redirect('/dashboard')
                ->with('success', 'Login berhasil, selamat datang '.$user->name);
        }

        return back()->with('error', 'Username atau Password salah');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login')
            ->with('success', 'Berhasil logout');
    }
}