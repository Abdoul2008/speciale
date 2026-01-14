<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;
        protected $fillable = [
        'nomGrade',
        'libelleGrade',
    ];

            public function conducteur()
    {
        return $this->hasMany(Conducteur::class);
    }
            public function affectarme()
    {
        return $this->hasMany(Affectarme::class);
    }
            public function bonarmema()
    {
        return $this->hasMany(BonArmema::class);
    }
}
