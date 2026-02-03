<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceArme extends Model
{
    use HasFactory;

    protected $fillable = [
        'arme_id',
        'numero_serie_arme',
        'numero_maintenance',
        'probleme_signale',
        'diagnostic',
        'actions_effectuees',
        'statut',
        'date_debut',
        'date_fin',
        'cout_total',
        'technicien',
        'observation',
        'piece_jointe',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'cout_total' => 'decimal:2',
    ];

    /**
     * Relation avec la table armes
     */
    public function arme()
    {
        return $this->belongsTo(Arme::class, 'arme_id');
    }

    /**
     * Relation avec l'utilisateur qui a créé la maintenance
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relation avec l'utilisateur qui a modifié la maintenance
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Obtenir le badge HTML du statut
     */
    public function getStatutBadgeAttribute()
    {
        $badges = [
            'en_attente' => '<span class="badge badge-secondary"><i class="fas fa-clock"></i> En attente</span>',
            'en_cours' => '<span class="badge badge-warning"><i class="fas fa-tools"></i> En cours</span>',
            'terminee' => '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Terminée</span>',
            'annulee' => '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Annulée</span>',
        ];

        return $badges[$this->statut] ?? $this->statut;
    }
}
