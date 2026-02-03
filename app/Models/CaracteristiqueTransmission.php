<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaracteristiqueTransmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'transmission_id',
        'frequence',
        'portee',
        'puissance',
        'bande',
        'canal',
        'autres_details',
        'created_by',
        'updated_by'
    ];

    public function transmission()
    {
        return $this->belongsTo(Transmission::class);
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
