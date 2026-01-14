<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Besoin extends Model
{
    use HasFactory;
    protected $fillable = [
        'designation',
        'quantite',
        'etat',
        'libelle_etat',
        'libelle_etat_id',
        'user_id',
        'prix_unit',
        'prix_total',
        'numero_groupe',
        'observeB',
        'autreB',
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

        public function initiales()
    {
        return $this->belongsTo(Initiale::class,'initiale_id');
    }
}
