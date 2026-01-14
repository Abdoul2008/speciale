<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Calibre extends Model
{
    use HasFactory;
    protected $fillable = [
        'nomCalibrearme',
        'obsCalibrearme',
    ];

    public function armes()
    {
        return $this->hasMany(Arme::class);
    }

}
