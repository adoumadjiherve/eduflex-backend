<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // 1. On valide les données avec des messages en FRANÇAIS
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ], [
            'email.unique' => 'Désolé, cette adresse email est déjà utilisée.',
            'email.email'  => 'L\'adresse email n\'est pas valide.',
            'required'     => 'Le champ :attribute est obligatoire.',
            'min'          => 'Le mot de passe doit faire au moins 8 caractères.',
        ]);

        // 2. Si la validation échoue (ex: email déjà pris), on renvoie l'erreur proprement
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        // 3. Si tout est bon, on crée l'utilisateur
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'user'    => $user
        ], 201);
    }
}