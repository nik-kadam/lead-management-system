<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\RefreshToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class AuthController extends Controller
{
    protected $tokenExpiration = 60 * 24; // 1 day
    protected $refreshTokenExpiration = 60 * 24 * 7; // 7 days

    public function login(Request $request) 
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if (!Auth::attempt($request->only('email', 'password'))) {
                throw ValidationException::withMessages([
                    'email' => ['Invalid credentials'],
                ]);
            }

            $user = User::where('email', $request->email)->firstOrFail();
            
            // Create access token
            $token = $user->createToken('auth_token', ['*'], now()->addMinutes($this->tokenExpiration))->plainTextToken;
            
            // Create refresh token
            $refreshToken = Str::random(80);
            
            // Store hashed refresh token in database
            RefreshToken::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'token' => hash('sha256', $refreshToken),
                    'expires_at' => now()->addMinutes($this->refreshTokenExpiration),
                ]
            );

            return response()->json([
                'status' => true,
                'access_token' => $token,
                'refresh_token' => $refreshToken,
                'token_type' => 'Bearer',
                'expires_in' => $this->tokenExpiration * 60, // in seconds
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong'
            ], 500);
        }
    }

    public function refreshToken(Request $request)
    {
        try {
            $request->validate([
                'refresh_token' => 'required|string',
            ]);

            $hashedToken = hash('sha256', $request->refresh_token);
            $refreshToken = RefreshToken::where('token', $hashedToken)
                ->where('expires_at', '>', now())
                ->first();

            if (!$refreshToken) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid or expired refresh token'
                ], 401);
            }

            $user = $refreshToken->user;
            
            // Revoke old tokens
            $user->tokens()->delete();
            
            // Create new access token
            $newToken = $user->createToken('auth_token', ['*'], now()->addMinutes($this->tokenExpiration))->plainTextToken;
            
            // Update refresh token
            $newRefreshToken = Str::random(80);
            $refreshToken->update([
                'token' => hash('sha256', $newRefreshToken),
                'expires_at' => now()->addMinutes($this->refreshTokenExpiration),
            ]);

            return response()->json([
                'status' => true,
                'access_token' => $newToken,
                'refresh_token' => $newRefreshToken,
                'token_type' => 'Bearer',
                'expires_in' => $this->tokenExpiration * 60, // in seconds
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to refresh token'
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        try {
            // Revoke the current access token
            $request->user()->currentAccessToken()->delete();
            
            // Revoke refresh token if exists
            RefreshToken::where('user_id', $request->user()->id)->delete();
            
            return response()->json([
                'status' => true,
                'message' => 'Successfully logged out'
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong'
            ], 500);
        }
    }
}
