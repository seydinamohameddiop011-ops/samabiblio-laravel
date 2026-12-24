<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['name' => 'required', 'password' => 'required']);

        if (Auth::attempt($data, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['name' => 'Nom ou mot de passe incorrect.']);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|unique:users,name,' . $user->id,
            'current_password' => 'required|current_password',
            'password' => 'nullable|min:8|confirmed',
        ], [
            'name.unique' => 'Ce nom est déjà utilisé.',
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.min' => 'Le nouveau mot de passe doit avoir au moins 8 caractères.',
            'password.confirmed' => 'Les deux nouveaux mots de passe sont différents.',
        ]);

        $user->name = $request->name;
        if ($request->filled('password')) {
            $user->password = $request->password;
        }
        $user->save();

        return back()->with('success', 'Vos informations ont été modifiées.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}