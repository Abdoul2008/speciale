<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReintegrerArme extends Model
{
    use HasFactory;
    protected $fillable = [
        'affectarme_id',
        'arme_id',
        'quantite', // Par défaut 1 si c’est individuel
        'date_reintegration',
        'observation',
        'created_by',
    ];

    public function arme()
    {
        return $this->belongsTo(Arme::class);
    }

    public function affectarme()
    {
        return $this->belongsTo(Affectarme::class);
    }
    public function affect_arm()
    {
        return $this->belongsTo(AffectArm::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
