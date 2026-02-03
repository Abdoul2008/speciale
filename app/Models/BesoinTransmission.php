<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BesoinTransmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'designation',
        'quantite',
        'statut',
        'motif_rejet',
        'libelle_etat',
        'libelle_etat_id',
        'user_id',
        'prix_unit',
        'prix_total',
        'numero_groupe',
        'observe',
        'autre',
        'vu_cdu',
        'paiement_valide',
        'date_paiement',
    ];

    protected $casts = [
        'vu_cdu' => 'boolean',
        'paiement_valide' => 'boolean',
        'date_paiement' => 'date',
    ];

    /**
     * Relation avec l'utilisateur créateur
     */
    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Attribut pour afficher le badge du statut
     */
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

    /**
     * Attribut pour afficher le badge du CDU
     */
    public function getVuCduBadgeAttribute()
    {
        return $this->vu_cdu
            ? '<span class="badge badge-success"><i class="fas fa-check"></i> Vu CDU</span>'
            : '<span class="badge badge-secondary"><i class="fas fa-clock"></i> En attente CDU</span>';
    }

    /**
     * Attribut pour afficher le badge de la trésorerie
     */
    public function getPaiementValideBadgeAttribute()
    {
        return $this->paiement_valide
            ? '<span class="badge badge-success"><i class="fas fa-check"></i> Paiement validé</span>'
            : '<span class="badge badge-secondary"><i class="fas fa-clock"></i> En attente paiement</span>';
    }
}
