<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PieceMaintenanceInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'maintenance_informatique_id',
        'designation_piece',
        'reference',
        'quantite',
        'prix_unitaire',
        'prix_total',
        'fournisseur',
        'observation'
    ];

    protected $casts = [
        'quantite' => 'integer',
        'prix_unitaire' => 'decimal:2',
        'prix_total' => 'decimal:2'
    ];

    public function maintenance()
    {
        return $this->belongsTo(MaintenanceInformatique::class, 'maintenance_informatique_id');
    }
}
