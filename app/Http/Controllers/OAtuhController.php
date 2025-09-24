<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiException;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class OAtuhController extends Controller
{
    public function redirectToProvider($provider){
        $validated = $this->validateProvider($provider);
        if (!is_null($validated)){
            return $validated;
        }
        return Socialite::driver($provider)->stateless()->redirect();
    }

    public function handleProviderCallBack($provider){
        $validationResult = $this->validateProvider($provider);
        if ($validationResult) {
            return $validationResult;
        }

        try {
            $socialUser = Socialite::driver($provider)->stateless()->user();
        } catch (\Exception $e) {
            throw new ApiException(401, 'Ошибка аутентификации через ' . $provider);
        }

        $user = User::where('email', $socialUser->getEmail())->first();

        if (!$user){
            $user = User::create([
                'photo' => $socialUser->getAvatar(),
                'username' => $socialUser->getNickname() ?? $socialUser->getName(),
                'email' => $socialUser->getEmail(),
                'password' => Hash::make(Str::random(24))
            ]);
        }

        $token = $user->createToken('social_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
            'message' => 'Успешная авторизация через ' . $provider
        ]);
    }

    protected function validateProvider($provider)
    {
        if (!in_array($provider, ['vkontakte', 'yandex', 'google'])) {
            return response()->json([
                'error' => 'Провайдер не поддерживается'
            ], 400);
        }

        return null; // Все ок, провайдер валидный
    }

    public function getAuthUrls(){
        return response()->json([
            'vkontakte' => url('/api/oauth/vkontakte'),
            'yandex' => url('/api/oauth/yandex'),
            'google' => url('/api/oauth/google'),
        ]);
    }

}
