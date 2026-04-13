<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{

   use HasApiTokens, HasFactory, Notifiable;
    /**
     * Fields li masmouh ytdakhlou f database
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Fields li ma kaybanouch f JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Types dyal data
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}