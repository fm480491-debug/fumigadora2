<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Servicio;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credenciales = $request->only('email', 'password');

        if (Auth::attempt($credenciales)) {
            return redirect('/admin');
        }

        return back()->with('error', 'Datos incorrectos');
    }

    public function dashboard()
{
    $servicios = Servicio::all(); // trae datos de la BD

    return view('admin', compact('servicios'));
}

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}