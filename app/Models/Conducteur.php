<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conducteur extends Model
{
    use HasFactory;
    protected $fillable = [
        'inco_conduc',
        'nom_conduc',
        'prenom_conduc',
        'grade_id',
        'service_id',
        'permi_id',
        'observe_conduc',
        'autre',
    ];

    public function grades()
    {
        return $this->belongsTo(Grade::class, 'grade_id');
    }

    public function services()
    {
        return $this->belongsTo(Service::class,'service_id');
    }

    public function permis()
    {
        return $this->belongsTo(Permi::class, 'permi_id');
    }
}
