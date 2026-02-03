<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Besoin extends Model
{
    use HasFactory;
    protected $fillable = [
        'type_besoin',
        'designation',
        'quantite',
        'statut',
        'motif_rejet',
        'libelle_etat',
        'libelle_etat_id',
        'user_id',
        'service_id',
        'panne_id',
        'prix_unit',
        'prix_total',
        'numero_groupe',
        'observeB',
        'autreB',
        'vu_cdu',
        'paiement_valide',
        'date_paiement',
    ];

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function panne()
    {
        return $this->belongsTo(Panne::class);
    }

    public function initiales()
    {
        return $this->belongsTo(Initiale::class,'initiale_id');
    }

    public function getStatutBadgeAttribute()
    {
        $badges = [
            'en_attente' => '<span class="badge badge-secondary">En attente</span>',
            'en_cours' => '<span class="badge badge-warning">En cours</span>',
            'valide' => '<span class="badge badge-success">Validé</span>',
            'rejete' => '<span class="badge badge-danger">Rejeté</span>',
        ];

        return $badges[$this->statut] ?? '<span class="badge badge-secondary">Non défini</span>';
    }
}
