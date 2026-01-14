<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permi extends Model
{
    use HasFactory;
        protected $fillable = [
        'nomPermi',
        'obsPermi',
    ];

            public function conducteur()
    {
        return $this->hasMany(Conducteur::class);
    }
}
