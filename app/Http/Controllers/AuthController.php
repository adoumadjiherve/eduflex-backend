<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request \)
    {
        \ = User::create([
            'name' => \->name,
            'email' => \->email,
            'password' => Hash::make(\->password)
        ]);
        return response()->json(['token' => \->createToken('eduflex')->plainTextToken]);
    }

    public function login(Request \)
    {
        \ = User::where('email', \->email)->first();
        if (!\ || !Hash::check(\->password, \->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }
        return response()->json(['token' => \->createToken('eduflex')->plainTextToken]);
    }
}
