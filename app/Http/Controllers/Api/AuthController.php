<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);
        //$data = $request->validated();
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password'])//bcrypt($data['password'])
        ]);
        $token = $user->createToken('auth_token', ['user'])->plainTextToken;
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,

        ], Response::HTTP_CREATED); //codice http
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);
        //$data = $request->validated();
        //devo autenticare l'utente con i dati passati
        if(!Auth::attempt(['email' => $data['email'], 'password' => $data['password']]) || !Auth::user()){
            //throw ValidationException::withMessages([]);
            return response()->json([
                'error' => 'Unauthorized'
            ], Response::HTTP_UNAUTHORIZED); //codice http
        }
        $user = Auth::user();

        $token = $user->createToken('auth_token', ['user'])->plainTextToken;
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,

        ], Response::HTTP_OK); //codice http
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'message' => 'succesfully logged out'
        ], Response::HTTP_OK);
    }


}
