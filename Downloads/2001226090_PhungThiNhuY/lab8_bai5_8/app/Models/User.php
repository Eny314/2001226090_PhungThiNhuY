<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory;

    // Quan hệ One to One: User có 1 Profile
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }
}
