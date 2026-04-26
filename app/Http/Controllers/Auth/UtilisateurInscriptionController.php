<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

class UtilisateurInscriptionController extends Controller
{
    public function enregistrer(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',

            'sexe' => 'required',
            'quartier' => 'required',
            'commune' => 'required',
            'region' => 'required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),

            'sexe' => $request->sexe,
            'quartier' => $request->quartier,
            'commune' => $request->commune,
            'region' => $request->region,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect('/');
    }
}
