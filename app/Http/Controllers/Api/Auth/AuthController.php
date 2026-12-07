<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Resources\Sistema\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    // ────────────────────────────────────────────────────────────
    // LOGIN
    // ────────────────────────────────────────────────────────────

    /**
     * Autentica o utilizador e devolve token Sanctum.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciais inválidas. Verifique o email e a palavra-passe.',
            ], 401);
        }

        $user  = Auth::user();

        // Revogar tokens anteriores se configurado

        $token = $user->createToken(
            'api-token',
            ['*'],
            now()->addDays(30)
        )->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login efectuado com sucesso',
            'token'   => $token,
            'user'    => new UserResource($user),
        ]);
    }

    // ────────────────────────────────────────────────────────────
    // LOGOUT
    // ────────────────────────────────────────────────────────────

    /**
     * Revoga o token actual do utilizador.
     */
    public function logout(): JsonResponse
    {
        Auth::user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sessão terminada com sucesso',
        ]);
    }

    // ────────────────────────────────────────────────────────────
    // ME
    // ────────────────────────────────────────────────────────────

    /**
     * Devolve os dados do utilizador autenticado.
     */
    public function me(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'user'    => new UserResource(Auth::user()),
        ]);
    }

    // ────────────────────────────────────────────────────────────
    // REFRESH
    // ────────────────────────────────────────────────────────────

    /**
     * Revoga o token actual e emite um novo.
     */
    public function refresh(): JsonResponse
    {
        $user = Auth::user();
        $user->currentAccessToken()->delete();

        $token = $user->createToken(
            'api-token',
            ['*'],
            now()->addDays(30)
        )->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Token renovado com sucesso',
            'token'   => $token,
        ]);
    }

    // ────────────────────────────────────────────────────────────
    // REGISTER
    // ────────────────────────────────────────────────────────────


    // ────────────────────────────────────────────────────────────
    // FORGOT PASSWORD
    // ────────────────────────────────────────────────────────────

    /**
     * Envia email de reset de palavra-passe.
     */
    public function forgotPassword(\Illuminate\Http\Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status !== Password::RESET_LINK_SENT) {
            return response()->json([
                'success' => false,
                'message' => __($status),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Email de recuperação enviado com sucesso',
        ]);
    }

    // ────────────────────────────────────────────────────────────
    // RESET PASSWORD
    // ────────────────────────────────────────────────────────────

    /**
     * Redefine a palavra-passe com o token recebido por email.
     */
    public function resetPassword(\Illuminate\Http\Request $request): JsonResponse
    {
        $request->validate([
            'token'    => ['required'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'vc_password' => Hash::make($password),
                ])->save();

                // Revogar todos os tokens após reset
                $user->tokens()->delete();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return response()->json([
                'success' => false,
                'message' => __($status),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Palavra-passe redefinida com sucesso',
        ]);
    }
}