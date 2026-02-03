<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MissionDemande extends Model
{
    use HasFactory;

    protected $fillable = [
        'mission_id',
        'type_parc',
        'objet_demande',
        'quantite',
        'observation',
        'statut',
        'reponse_parc',
        'traite_par',
        'traite_le',
    ];

    protected $casts = [
        'traite_le' => 'datetime',
    ];

    /**
     * Relation avec la mission
     */
    public function mission()
    {
        return $this->belongsTo(Mission::class);
    }

    /**
     * Relation avec l'utilisateur qui a traité la demande
     */
    public function traitePar()
    {
        return $this->belongsTo(User::class, 'traite_par');
    }

    /**
     * Obtenir le libellé du type de parc
     */
    public function getTypeParcLibelleAttribute()
    {
        $labels = [
            'informatique' => 'Parc Informatique',
            'auto' => 'Parc Automobile',
            'armement' => 'Parc Armement',
            'transmission' => 'Parc Transmission',
            'casernement' => 'Parc Casernement',
        ];

        return $labels[$this->type_parc] ?? $this->type_parc;
    }

    /**
     * Obtenir le badge du statut
     */
    public function getStatutBadgeAttribute()
    {
        $badges = [
            'en_attente' => '<span class="badge bg-warning">En attente</span>',
            'traite' => '<span class="badge bg-info">Traité</span>',
            'livre' => '<span class="badge bg-success">Livré</span>',
            'refuse' => '<span class="badge bg-danger">Refusé</span>',
        ];

        return $badges[$this->statut] ?? $this->statut;
    }
}
