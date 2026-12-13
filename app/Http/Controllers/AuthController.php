<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Registro, inicio y cierre de sesión. */
class AuthController extends Controller
{
    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users',
            'telefono' => 'required|digits:9',
            'rol' => 'required|in:trabajador,contratista',
            'password' => 'required|string|min:8|confirmed',
        ]);

        Auth::login(User::create($datos));
        $request->session()->regenerate();

        return redirect()->route('ofertas.index')->with('ok', 'Cuenta creada. ¡Bienvenido a LABORAWEB!');
    }

    public function ingresar(Request $request)
    {
        $credenciales = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($credenciales)) {
            return back()->withErrors(['email' => 'Correo o contraseña incorrectos.'])->onlyInput('email');
        }

        $request->session()->regenerate(); // evita la fijación de sesión

        return redirect()->intended(route('ofertas.index'));
    }

    public function salir(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('ofertas.index');
    }
}
