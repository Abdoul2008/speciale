<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffectAccessoire extends Model
{
    use HasFactory;

    protected $fillable = [
        'affectarme_id',
        'accessoire_id',
        'quant_affectaccessoire',
        'date_affectaccessoire',
    ];

    protected $casts = [
        'date_affectaccessoire' => 'datetime',
    ];

    // Relation avec le Affectarme
    public function affectarme()
    {
        return $this->belongsTo(Affectarme::class);
    }

    // Relation avec l'Accessoire
    public function accessoire()
    {
        return $this->belongsTo(Accessoire::class);
    }
}
