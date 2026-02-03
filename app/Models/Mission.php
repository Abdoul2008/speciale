<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Mission extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom_chef',
        'prenom_chef',
        'date_debut',
        'nombre_mois',
        'date_fin',
        'ordre_mission',
        'nombre_elements',
        'description',
        'statut',
        'created_by',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    /**
     * Boot method pour calculer automatiquement la date_fin
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($mission) {
            $mission->date_fin = Carbon::parse($mission->date_debut)->addMonths($mission->nombre_mois);
        });

        static::updating(function ($mission) {
            if ($mission->isDirty(['date_debut', 'nombre_mois'])) {
                $mission->date_fin = Carbon::parse($mission->date_debut)->addMonths($mission->nombre_mois);
            }
        });
    }

    /**
     * Relation avec les demandes aux parcs
     */
    public function demandes()
    {
        return $this->hasMany(MissionDemande::class);
    }

    /**
     * Relation avec l'utilisateur créateur
     */
    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Demandes pour un parc spécifique
     */
    public function demandesPourParc($typeParc)
    {
        return $this->demandes()->where('type_parc', $typeParc)->get();
    }

    /**
     * Vérifier si la mission concerne un parc
     */
    public function concerneParc($typeParc)
    {
        return $this->demandes()->where('type_parc', $typeParc)->exists();
    }

    /**
     * Scope pour filtrer les missions d'un parc
     */
    public function scopePourParc($query, $typeParc)
    {
        return $query->whereHas('demandes', function ($q) use ($typeParc) {
            $q->where('type_parc', $typeParc);
        });
    }
}
