<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceInformatique extends Model
{
    use HasFactory;

    protected $fillable = [
        'informatique_id',
        'materiel_non_stocke',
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
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'cout_total' => 'decimal:2'
    ];

    public function informatique()
    {
        return $this->belongsTo(Informatique::class);
    }

    public function pieces()
    {
        return $this->hasMany(PieceMaintenanceInfo::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getStatutBadgeAttribute()
    {
        $badges = [
            'en_cours' => '<span class="badge badge-warning">En cours</span>',
            'repare' => '<span class="badge badge-success">Réparé</span>',
            'declasse' => '<span class="badge badge-danger">Déclassé</span>',
        ];

        return $badges[$this->statut] ?? '<span class="badge badge-secondary">Inconnu</span>';
    }

    public function getMaterielDisplayAttribute()
    {
        if ($this->informatique_id) {
            return $this->informatique->type . ' - ' . $this->informatique->marque . ' ' . $this->informatique->modele;
        }

        return $this->materiel_non_stocke ?? 'Non spécifié';
    }
}
