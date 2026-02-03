<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EtatbesoinArmema extends Model
{
    use HasFactory;
        protected $fillable = [
        'designationarme',
        'quantitearme',
        'etat',
        'libelle_etatarme',
        'libelle_etatarme_id',
        'user_id',
        'prix_unitarme',
        'prix_totalarme',
        'numero_groupearme',
        'observeBarme',
        'autreBarme',
        'vu_cdu',
        'paiement_valide',
        'date_paiement',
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
