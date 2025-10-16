<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'address', 'phone'];

    // Quan hệ ngược lại: Profile thuộc về 1 User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
