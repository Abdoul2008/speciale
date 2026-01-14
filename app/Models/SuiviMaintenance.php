<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuiviMaintenance extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'maintenance_id',
        'suivie',
        'date_reparation',
        'cout_reparation',
        'piece_echangee',
        'observation',
    ];

    /**
     * Relation avec la maintenance.
     */
    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class, 'maintenance_id');
    }
}
