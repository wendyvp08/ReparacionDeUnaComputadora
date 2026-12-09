    
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function login()
    {
        if (session('admin_autenticado')) {
            return redirect()->route('admin.consultas.index');
        }

        return view('admin.login');
    }

    public function autenticar(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (
            $email &&
            $password &&
            $request->email === $email &&
            $request->password === $password
        ) {
            $request->session()->regenerate();
            $request->session()->put('admin_autenticado', true);

            return redirect()->route('admin.consultas.index');
        }

        return back()->withErrors([
            'email' => 'Correo o contraseña incorrectos.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_autenticado');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
