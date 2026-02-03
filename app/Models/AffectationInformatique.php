<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffectationInformatique extends Model
{
    use HasFactory;

    protected $fillable = [
        'informatique_id',
        'nom',
        'prenom',
        'grade',
        'fonction',
        'service_id',
        'user_id',
        'date_affectation',
        'date_reintegration',
        'observation',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date_affectation' => 'date',
        'date_reintegration' => 'date',
        'is_active' => 'boolean',
    ];

    public function informatique()
    {
        return $this->belongsTo(Informatique::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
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
