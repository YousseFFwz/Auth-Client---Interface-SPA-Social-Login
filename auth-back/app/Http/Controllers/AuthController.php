<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
        public function register(Request $request)
        {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            return response()->json($user);
        }

        public function login(Request $request)
        {
            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'message' => 'Email ou password incorrect'
                ], 401);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'token' => $token,
                'user' => $user
            ]);
        }



        public function updatePassword(Request $request)
        {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:6'
            ]);

            $user = $request->user();

            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'message' => 'Current password incorrect'
                ], 400);
            }

            $user->password = hash::make($request->new_password);
            $user->save();

            return response()->json([
                'message' => 'Password updated'
            ]);
        }

        public function deleteAccount(Request $request)
        {
            $user = $request->user();

            $user->tokens()->delete();

            $user->delete();

            return response()->json([
                'message' => 'Account deleted successfully'
            ]);
        }

        
}
