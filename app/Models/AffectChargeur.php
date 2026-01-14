<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffectChargeur extends Model
{
    use HasFactory;
        protected $fillable = [
        'quant_affectchargeur',
        'chargeur_id',
        'affectarme_id',
        'date_affectchargeur',
    ];

    /**
     * Relations
     */

    // Relation avec le Affectarme
    public function affectarme()
    {
        return $this->belongsTo(Affectarme::class);
    }

        public function chargeur()
    {
        return $this->belongsTo(Chargeur::class, 'chargeur_id');
    }
}
