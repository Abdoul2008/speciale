<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @method \Illuminate\Support\Collection getAllPermissions()
 * @mixin \Spatie\Permission\Traits\HasRoles
 */

class UserLogin extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'logged_in_at'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
