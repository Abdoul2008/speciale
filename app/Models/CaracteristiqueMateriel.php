<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaracteristiqueMateriel extends Model
{
    use HasFactory;

    protected $fillable = [
        'informatique_id',
        'processeur',
        'ram',
        'disque',
        'taille_ecran',
        'systeme',
        'autres_details',
        'created_by',
        'updated_by',
    ];

    /**
     * Relation avec le matériel informatique
     */
    public function informatique()
    {
        return $this->belongsTo(Informatique::class, 'informatique_id');
    }

    /**
     * Relation avec l'utilisateur qui a créé
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relation avec l'utilisateur qui a modifié
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
