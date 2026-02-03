<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClotureAnnee extends Model
{
    use HasFactory;

    protected $table = 'clotures_annee';

    protected $fillable = [
        'annee',
        'date_cloture',
        'cloture_par',
        'stats_vehicules',
        'stats_armement',
        'stats_informatique',
        'stats_transmission',
        'besoins_mensuels',
        'commentaire'
    ];

    protected $casts = [
        'annee' => 'integer',
        'date_cloture' => 'date',
        'stats_vehicules' => 'array',
        'stats_armement' => 'array',
        'stats_informatique' => 'array',
        'stats_transmission' => 'array',
        'besoins_mensuels' => 'array',
    ];

    public function cloturePar()
    {
        return $this->belongsTo(User::class, 'cloture_par');
    }
}
