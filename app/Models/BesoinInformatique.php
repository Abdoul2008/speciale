<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BesoinInformatique extends Model
{
    use HasFactory;

    protected $table = 'besoins_informatiques';

    protected $fillable = [
        'designation_info',
        'quantite_info',
        'etat',
        'statut',
        'motif_rejet',
        'libelle_etat_info',
        'libelle_etat_info_id',
        'user_id',
        'prix_unit_info',
        'prix_total_info',
        'numero_groupe_info',
        'observe_info',
        'autre_info',
        'vu_cdu',
        'paiement_valide',
        'date_paiement',
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
