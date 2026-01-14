<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materielspecifique extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'num_serie',
        'nomMat',
    ];

        public function reintegrations()
    {
        return $this->hasMany(ReintegrerSpecifique::class);
    }
}
