<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modele extends Model
{
    use HasFactory;
    protected $fillable = [
        'nomMod',
        'obsMod',
    ];

        public function vehicule()
    {
        return $this->hasMany(Vehicule::class);
    }
}
