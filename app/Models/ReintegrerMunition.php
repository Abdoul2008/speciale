<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReintegrerMunition extends Model
{
    use HasFactory;
     protected $fillable = [
        'affectarme_id',
        'munition_id',
        'munition_compte_id',
        'quantite',
        'date_reintegration',
        'observation',
        'created_by',
    ];

    public function munition()
    {
        return $this->belongsTo(Munition::class);
    }

    public function munitionCompte()
    {
        return $this->belongsTo(MunitionCompte::class);
    }

    public function affectarme()
    {
        return $this->belongsTo(Affectarme::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
