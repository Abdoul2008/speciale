<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Activity;
/**
 * @method \Illuminate\Support\Collection getAllPermissions()
 * @mixin \Spatie\Permission\Traits\HasRoles
 */

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'prename',
        'email',
        'password',
        'service',
        'photoUser',
        'fonction',
        'adresse',
        'ville',
        'secteur',
        'Npren',
        'phone1',
        'phone2',
        'phone',
        'sexe',
        'date',
        'statut',
        'service_id',
        'must_change_password',
        'created_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    protected static function booted()
    {
        static::updating(function ($model) {
            $model->updated_by = auth()->id();
        });
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function services()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

      public function besoin()
    {
        return $this->hasMany(Besoin::class);
    }
      public function affectation()
    {
        return $this->hasMany(Affectation::class);
    }
      public function maintenance()
    {
        return $this->hasMany(Maintenance::class);
    }
      public function informatique()
    {
        return $this->hasMany(Informatique::class);
    }
    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

        public function messagesEnvoyes()
    {
        return $this->hasMany(Message::class, 'expediteur_id');
    }

    public function messagesRecus()
    {
        return $this->hasMany(Message::class, 'destinataire_id');
    }
        public function unreadMessagesCount()
    {
        return $this->messagesRecus()
                    ->whereNull('lu_at')
                    ->count();
    }

}
