<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;
    protected $fillable = [
        'chassis_maint',
        'immat_maint',
        'inco',
        'panne',
        'observe_maint',
        'date_maint',
        'vehicule_id',
        'service_id',
        'user_id',
        'autre2',
    ];


    public function services()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
    public function vehicules()
    {
        return $this->belongsTo(Vehicule::class, 'vehicule_id');
    }
            public function suivies()
    {
        return $this->hasMany(SuiviMaintenance::class);
    }
    public function suivi()
{
    return $this->hasOne(SuiviMaintenance::class);
}
        public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
