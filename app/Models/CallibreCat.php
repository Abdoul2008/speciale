<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CallibreCat extends Model
{
    use HasFactory;

    protected $fillable = [
        'categorie_munition_id',
        'calibre_cat',
        'obs_cat',
    ];

    public function categorieMunition()
    {
        return $this->belongsTo(CategorieMunition::class);
    }
        public function munitions()
    {
        return $this->hasMany(Munition::class, 'calibre_id');
    }
}
