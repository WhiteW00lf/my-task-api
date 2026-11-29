<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    //

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $findUser = User::where('email', $validated['email'])->first();
        if(!$findUser) {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

        $checkpassword = Hash::check($validated['password'], $findUser->password);

        if ($checkpassword) {
            $token = $findUser->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Login successful',
                'token' => $token,
            ]);
        } else {
            return response()->json([
                'message' => 'Invalid credentials',
            ], 401);
        }

    }

    public function logout(){
        $user = Auth::user();
        if($user){
            $user->currentAccessToken()->delete();
            return response()->json([
                'message' => 'Logout successful',
            ]);
        } else {
            return response()->json([
                'message' => 'User not authenticated',
            ], 401);
        }
    }
}
