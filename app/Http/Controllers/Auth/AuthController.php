<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as HTTP_RESPONSE;

class AuthController extends Controller
{
    private const REGISTER_MESSAGE = "Registration successful";
    private const LOGIN_ERROR = "Unable to login at this time, please check your login information";

    public function register(RegisterRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = new User();
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['password']);
        $user->consent = $data['consent'];
        $user->save();


        Auth::login($user);

        return response()->json([
            'message' => self::REGISTER_MESSAGE,
            'data' => new UserResource($user)
        ], HTTP_RESPONSE::HTTP_OK);
    }
    public function login(LoginRequest $request): JsonResponse
    {
        $data = $request->validated();
        $attempt = Auth::attempt(['email' => $data['email'], 'password' => $data['password']]);

        if(!$attempt){
            return response()->json([
                "errors" => [ self::LOGIN_ERROR ]
            ], HTTP_RESPONSE::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'message' => self::REGISTER_MESSAGE,
            'data' => new UserResource(auth()->user())
        ], HTTP_RESPONSE::HTTP_OK);
    }
    public function logout(Request $request): JsonResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Logged out'], HTTP_RESPONSE::HTTP_OK);
    }
    public function getAuthUser(): JsonResponse
    {
        return response()->json([
            'data' =>  new UserResource(auth()->user())
        ], HTTP_RESPONSE::HTTP_OK);
    }
}
