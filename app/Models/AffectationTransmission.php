<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffectationTransmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'transmission_id',
        'nom',
        'prenom',
        'grade',
        'fonction',
        'service_id',
        'date_affectation',
        'date_retour',
        'observation',
        'is_active',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'date_affectation' => 'date',
        'date_retour' => 'date',
        'is_active' => 'boolean'
    ];

    public function transmission()
    {
        return $this->belongsTo(Transmission::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
