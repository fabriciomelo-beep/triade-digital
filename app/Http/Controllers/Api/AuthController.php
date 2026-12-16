<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * @group Autenticação
     *
     * Autentica o usuário e devolve um token Bearer do Sanctum.
     *
     * @unauthenticated
     *
     * @bodyParam email string required E-mail cadastrado. Example: secretaria@triadedigital.local
     * @bodyParam password string required Senha da conta. Example: password
     *
     * @response 200 {"token":"1|token","token_type":"Bearer","user":{"id":1,"name":"Secretaria","email":"secretaria@triadedigital.local","role":"secretaria"}}
     * @response 401 {"message":"Credenciais inválidas."}
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (
            ! $user
            || ! $user->is_active
            || $user->must_change_password
            || ! Hash::check($credentials['password'], $user->password)
        ) {
            return response()->json(['message' => 'Credenciais inválidas.'], 401);
        }

        return response()->json([
            'token' => $user->createToken('triade-api')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => $user->only(['id', 'name', 'email', 'role']),
        ]);
    }

    /**
     * @group Autenticação
     *
     * Revoga o token usado na requisição.
     *
     * @authenticated
     *
     * @response 200 {"message":"Sessão encerrada."}
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sessão encerrada.']);
    }
}
