<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategorieMunition extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_cat_munition',
        'obs_cat_munition',
    ];
    public function munitions()
    {
        return $this->hasMany(Munition::class, 'cat_munition');
    }
}
