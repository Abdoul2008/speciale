<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Initiale extends Model
{
    use HasFactory;
    protected $fillable = [
    'nom_cdt',
    'nom_buro',
    'devise',
    'minist1',
    'minist2',
    'corps',
    'legion',
    'pays',
    'decoration',
    'ville',
    'autre',
];

            public function besoin()
    {
        return $this->hasMany(Besoin::class);
    }
}
