<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeTransmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomtype',
        'observation'
    ];

    public function transmissions()
    {
        return $this->hasMany(Transmission::class);
    }
}
