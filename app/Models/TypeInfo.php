<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeInfo extends Model
{
    use HasFactory;
     protected $fillable = [
        'nomtypeinfo',
        'obstypeinfo',
    ];
        public function informatique()
    {
        return $this->hasMany(Informatique::class);
    }
}
