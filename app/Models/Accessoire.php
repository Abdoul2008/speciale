<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Accessoire extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_access',
        'quantite_access',
        'type_access',
        'observation_access',
    ];

    public function bonAccessoires()
    {
        return $this->hasMany(BonAccessoire::class);
    }

    public function affectAccessoires()
    {
        return $this->hasMany(AffectAccessoire::class);
    }
}
