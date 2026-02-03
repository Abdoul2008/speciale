<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'libelle',
    ];
        public function informatique()
    {
        return $this->hasMany(Informatique::class);
    }
        public function munition()
    {
        return $this->hasMany(Munition::class);
    }
        public function bonarmema()
    {
        return $this->hasMany(BonArmema::class);
    }
    public function user()
    {
        return $this->hasMany(User::class);
    }
    public function vehicule()
    {
        return $this->hasMany(Vehicule::class);
    }
           public function maintenance()
    {
        return $this->hasMany(Maintenance::class);
    }

            public function conducteur()
    {
        return $this->hasMany(Conducteur::class);
    }
                    public function affectation()
    {
        return $this->hasMany(Affectation::class);
    }
                public function bon()
    {
        return $this->hasMany(Bon::class);
    }

    public function pannes()
    {
        return $this->hasMany(Panne::class);
    }

    public function besoins()
    {
        return $this->hasMany(Besoin::class);
    }
}
