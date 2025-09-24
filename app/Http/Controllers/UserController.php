<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function register(RegisterRequest $request){
        $validatedData = $request->validated();

        if($request->hasFile('photo')){
            $imagePath = $validatedData['photo']->storeAs('items', $validatedData['photo']->getClientOriginalName(), 'public');
        }

        $user = User::create([
            'photo' => $imagePath,
            'username' => $validatedData['username'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
        ]);

        $token = $user->createToken('token')->plainTextToken;

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ];
    }

    public function login(LoginRequest $request){
        $validatedData = $request->validated();
        $user = User::where('email', $validatedData['email'])->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw new ApiException(
                401,
                'Неверные учетные данные',
                ['auth' => ['Неверный email или пароль']]
            );
        }

        $user->tokens()->delete();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ];
    }

    public function logout(Request $request){
        if(!$request->user()->currentAccessToken() || !$request->user()){
            throw new ApiException(
                401,
                'Токен отсутствует или недействителен',
                ['auth' => ['Для выхода требуется действительный токен авторизации']]
            );
        }
        $request->user()->currentAccessToken()->delete();
        return [
            'message' => 'Logged out'
        ];
    }

}
