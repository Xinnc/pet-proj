<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'photo',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function findOrCreateFromOAuth($socialUser, $provider)
    {
        $user = self::where('email', $socialUser->getEmail())->first();

        if(!$user){
            $user = self::create([
                'photo' => $socialUser->getAvatar(),
                'username' => $socialUser->getNickname() ?? $socialUser->getName(),
                'email' => $socialUser->getEmail(),
                'password' => Hash::make(Str::random(24))
            ]);
        }

        $user->update([$provider . '_id' => $socialUser->getId()]);

        return $user;
    }
}
